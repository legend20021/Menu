<?php
declare(strict_types=1);

$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) require $localConfig;

$databaseUrl = getenv('MD_DB_URL') ?: (getenv('DATABASE_URL') ?: '');
$databaseUrlParts = $databaseUrl !== '' ? parse_url($databaseUrl) : false;
$databaseUrlQuery = [];
if ($databaseUrl !== '') {
    $scheme = is_array($databaseUrlParts) ? strtolower((string)($databaseUrlParts['scheme'] ?? '')) : '';
    if (!is_array($databaseUrlParts) || !in_array($scheme, ['mysql','mariadb'], true) ||
        empty($databaseUrlParts['host']) || empty($databaseUrlParts['path'])) {
        throw new RuntimeException('DATABASE_URL debe ser una URL MySQL/MariaDB con host y nombre de base de datos.');
    }
    parse_str((string)($databaseUrlParts['query'] ?? ''), $databaseUrlQuery);
}

$configuredDriver = defined('DB_DRIVER')
    ? strtolower((string)DB_DRIVER)
    : strtolower((string)(getenv('DB_DRIVER') ?: (getenv('MD_DB_DRIVER') ?: 'mysql')));
if (!in_array($configuredDriver, ['mysql', 'mariadb'], true)) {
    throw new RuntimeException('Esta instalación usa MySQL/MariaDB. Configura DB_DRIVER=mysql.');
}
if (!defined('DB_DRIVER')) define('DB_DRIVER', 'mysql');
$urlHost = is_array($databaseUrlParts) ? (string)($databaseUrlParts['host'] ?? '') : '';
$urlPort = is_array($databaseUrlParts) ? (int)($databaseUrlParts['port'] ?? 0) : 0;
$urlName = is_array($databaseUrlParts) ? ltrim(rawurldecode((string)($databaseUrlParts['path'] ?? '')), '/') : '';
$urlUser = is_array($databaseUrlParts) ? rawurldecode((string)($databaseUrlParts['user'] ?? '')) : '';
$urlPassword = is_array($databaseUrlParts) ? rawurldecode((string)($databaseUrlParts['pass'] ?? '')) : '';
if (!defined('DB_HOST')) define('DB_HOST', getenv('DB_HOST') ?: (getenv('MD_DB_HOST') ?: $urlHost));
if (!defined('DB_PORT')) define('DB_PORT', (int)(getenv('DB_PORT') ?: (getenv('MD_DB_PORT') ?: ($urlPort ?: 3306))));
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: (getenv('MD_DB_NAME') ?: $urlName));
if (!defined('DB_USER')) define('DB_USER', getenv('DB_USER') ?: (getenv('MD_DB_USER') ?: $urlUser));
$databasePassword = getenv('DB_PASSWORD');
if ($databasePassword === false) $databasePassword = getenv('MD_DB_PASSWORD');
if ($databasePassword === false) $databasePassword = getenv('MD_DB_PASS');
if ($databasePassword === false) $databasePassword = $urlPassword;
if (!defined('DB_PASS')) define('DB_PASS', $databasePassword === false ? '' : $databasePassword);
if (!defined('SUPERADMIN_EMAIL')) define('SUPERADMIN_EMAIL', getenv('MD_SUPERADMIN_EMAIL') ?: 'admin@example.com');
if (!defined('SUPERADMIN_PASSWORD')) define('SUPERADMIN_PASSWORD', getenv('MD_SUPERADMIN_PASSWORD') ?: '');

require_once __DIR__ . '/database-connection.php';

function db(): DatabaseConnection {
    static $db = null;
    if ($db instanceof DatabaseConnection) return $db;
    if (DB_HOST === '' || DB_NAME === '' || DB_USER === '' || DB_PASS === '') {
        throw new RuntimeException('Configura DB_HOST, DB_NAME, DB_USER y DB_PASSWORD para conectar MySQL/MariaDB del servidor.');
    }
    if (!in_array('mysql', PDO::getAvailableDrivers(), true)) {
        throw new RuntimeException('El controlador PDO mysql no está habilitado en PHP.');
    }
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $sslMode = strtoupper((string)(getenv('DB_SSL_MODE') ?: (getenv('MD_DB_SSL_MODE') ?: ($databaseUrlQuery['ssl-mode'] ?? ($databaseUrlQuery['sslmode'] ?? '')))));
    $sslCa = getenv('DB_SSL_CA') ?: (getenv('MD_DB_SSL_CA') ?: '');
    if ($sslMode === 'REQUIRE') $sslMode = 'REQUIRED';
    if ($sslMode !== '' && $sslMode !== 'REQUIRED') {
        throw new RuntimeException('DB_SSL_MODE solo admite REQUIRED en conexiones MySQL/MariaDB.');
    }
    if ($sslMode === 'REQUIRED') {
        if (!defined('PDO::MYSQL_ATTR_SSL_CA') || !defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
            throw new RuntimeException('La conexión TLS requiere pdo_mysql con soporte de verificación SSL.');
        }
        if ($sslCa === '' || !is_file($sslCa) || !is_readable($sslCa)) {
            throw new RuntimeException('La conexión MySQL/MariaDB requiere un archivo CA legible en DB_SSL_CA.');
        }
        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    $db = new DatabaseConnection($pdo);
    $db->query("SET time_zone = '+00:00'");
    return $db;
}

function json_response(mixed $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function require_role(array $roles): array {
    global $action;
    if (empty($_SESSION['user']) || !in_array($_SESSION['user']['role'], $roles, true)) {
        json_response(['error' => 'No autorizado'], 401);
    }
    $user = $_SESSION['user'];
    if (in_array($user['role'] ?? '', ['admin', 'waiter'], true) &&
        !in_array($action, ['change_own_pin', 'me', 'logout'], true)) {
        $db = db();
        $stmt = $db->prepare('SELECT must_change_pin FROM users WHERE id=? AND role=? AND active=1 LIMIT 1');
        $stmt->bind_param('is', $user['id'], $user['role']);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();
        if (!empty($account['must_change_pin'])) {
            json_response(['error'=>'Debes cambiar el PIN temporal antes de continuar.'], 428);
        }
    }
    if (!empty($_SESSION['must_change_password']) &&
        !in_array($action, ['change_superadmin_password', 'me', 'logout'], true)) {
        json_response(['error' => 'Debes cambiar tu contraseña antes de continuar.'], 428);
    }
    return $user;
}
