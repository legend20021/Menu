<?php
declare(strict_types=1);

function platform_backup_tables(): array {
    return [
        'users',
        'categories',
        'dishes',
        'allergens',
        'restaurant_tables',
        'settings',
        'day_reports',
        'dish_photos',
        'dish_categories',
        'dish_allergens',
        'dish_options',
        'dish_addons',
        'dish_pairs',
        'table_orders',
        'reservations',
        'events',
    ];
}

function platform_backup_delete_order(): array {
    return [
        'dish_photos',
        'dish_categories',
        'dish_allergens',
        'dish_options',
        'dish_addons',
        'dish_pairs',
        'table_orders',
        'reservations',
        'events',
        'day_reports',
        'restaurant_tables',
        'dishes',
        'categories',
        'allergens',
        'settings',
        'users',
    ];
}

function platform_backup_columns(DatabaseConnection $db, string $table): array {
    if (!in_array($table, platform_backup_tables(), true)) {
        throw new RuntimeException('El respaldo contiene una tabla no reconocida.');
    }
    $result = $db->query('SHOW COLUMNS FROM `' . $table . '`');
    $columns = [];
    while ($row = $result->fetch_assoc()) $columns[] = (string)$row['Field'];
    if (!$columns) throw new RuntimeException('No se pudo leer la estructura de la tabla ' . $table . '.');
    return $columns;
}

function platform_backup_collect(DatabaseConnection $db): array {
    if (DB_DRIVER === 'pgsql') {
        $db->begin_transaction();
        $db->query('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ READ ONLY');
    } else {
        $db->query('START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY');
    }
    try {
        $tables = [];
        foreach (platform_backup_tables() as $table) {
            $result = $db->query('SELECT * FROM `' . $table . '`');
            $tables[$table] = [];
            while ($row = $result->fetch_assoc()) $tables[$table][] = $row;
        }
        $db->commit();
    } catch (Throwable $e) {
        $db->rollback();
        throw $e;
    }
    return [
        'format_version'=>1,
        'exported_at'=>gmdate(DATE_ATOM),
        'tables'=>$tables,
    ];
}

function platform_backup_sql(DatabaseConnection $db, array $payload): string {
    $sql = "-- Respaldo de estructura y datos de MENU; incluye cuentas y reservas.\n";
    $sql .= "-- Guarda este archivo en un lugar privado.\n";
    if (DB_DRIVER === 'pgsql') {
        $schema = file_get_contents(__DIR__ . '/database.postgresql.sql');
        if (!is_string($schema)) throw new RuntimeException('No se pudo leer el esquema PostgreSQL para el respaldo.');
        foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) {
            if (preg_match('/^CREATE\s+(?:TABLE|INDEX)\b/i', $statement)) $sql .= $statement . ";\n";
        }
        $sql .= "CREATE OR REPLACE FUNCTION mesa_dorada_touch_updated_at() RETURNS trigger\n" .
            "LANGUAGE plpgsql AS \$\$ BEGIN NEW.updated_at = CURRENT_TIMESTAMP AT TIME ZONE 'UTC'; RETURN NEW; END; \$\$;\n";
        foreach (['dishes', 'reservations', 'settings'] as $table) {
            $sql .= 'DROP TRIGGER IF EXISTS ' . $table . '_touch_updated_at ON ' . $table . ";\n";
            $sql .= 'CREATE TRIGGER ' . $table . '_touch_updated_at BEFORE UPDATE ON ' . $table .
                ' FOR EACH ROW EXECUTE FUNCTION mesa_dorada_touch_updated_at();' . "\n";
        }
    } else {
        foreach (platform_backup_tables() as $table) {
            $result = $db->query('SHOW CREATE TABLE `' . $table . '`');
            $create = $result->fetch_row()[1] ?? '';
            $prefix = 'CREATE TABLE `' . $table . '`';
            if (!is_string($create) || !str_starts_with($create, $prefix)) {
                throw new RuntimeException('No se pudo incluir la estructura de la tabla ' . $table . '.');
            }
            $create = 'CREATE TABLE IF NOT EXISTS `' . $table . '`' . substr($create, strlen($prefix));
            $sql .= $create . ";\n";
        }
    }
    $sql .= DB_DRIVER === 'pgsql' ? "BEGIN;\n" : "SET FOREIGN_KEY_CHECKS=0;\nSTART TRANSACTION;\n";
    foreach (platform_backup_delete_order() as $table) {
        $sql .= 'DELETE FROM ' . (DB_DRIVER === 'pgsql' ? '"' . $table . '"' : '`' . $table . '`') . ";\n";
    }
    foreach (platform_backup_tables() as $table) {
        $columns = platform_backup_columns($db, $table);
        $quote = DB_DRIVER === 'pgsql' ? '"' : '`';
        $columnSql = implode(',', array_map(static fn($column) => $quote . $column . $quote, $columns));
        $tableSql = $quote . $table . $quote;
        foreach ($payload['tables'][$table] as $row) {
            $values = [];
            foreach ($columns as $column) {
                $value = $row[$column] ?? null;
                $values[] = $value === null ? 'NULL' : $db->quote_sql_literal((string)$value);
            }
            $sql .= 'INSERT INTO ' . $tableSql . ' (' . $columnSql . ') VALUES (' . implode(',', $values) . ");\n";
        }
    }
    if (DB_DRIVER === 'pgsql') {
        foreach (['users','categories','dishes','allergens','dish_options','dish_addons','restaurant_tables','reservations','table_orders','events'] as $table) {
            $sql .= "SELECT setval(pg_get_serial_sequence('" . $table . "','id'), COALESCE(MAX(id),1), MAX(id) IS NOT NULL) FROM \"" . $table . "\";\n";
        }
        $sql .= "COMMIT;\n";
    } else {
        $sql .= "COMMIT;\nSET FOREIGN_KEY_CHECKS=1;\n";
    }

    $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    if (!is_string($json)) throw new RuntimeException('No se pudo preparar el contenido del respaldo.');
    $compressed = gzdeflate($json, 6);
    if (!is_string($compressed)) throw new RuntimeException('No se pudo comprimir el contenido del respaldo.');
    $encoded = base64_encode($compressed);
    $sql .= "\n-- MENU_BACKUP_DATA_V1 sha256=" . hash('sha256', $compressed) . "\n";
    foreach (str_split($encoded, 76) as $chunk) $sql .= '-- DATA:' . $chunk . "\n";
    return $sql;
}

function platform_backup_image_path(string $archivePath): ?string {
    if (!str_starts_with($archivePath, 'media/imagenes/')) return null;
    $relative = substr($archivePath, strlen('media/'));
    if ($relative === '' || str_contains($relative, '\\') || str_contains($relative, ':')) return null;
    foreach (explode('/', $relative) as $segment) {
        if ($segment === '' || $segment === '.' || $segment === '..' || str_starts_with($segment, '.')) return null;
    }
    if (!preg_match('~^imagenes/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp|ico|gif)$~i', $relative)) return null;
    return $relative;
}

function platform_backup_media_files(): array {
    $root = __DIR__ . DIRECTORY_SEPARATOR . 'imagenes';
    if (!is_dir($root)) return [];
    $files = [];
    $totalBytes = 0;
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $entry) {
        if (!$entry->isFile() || $entry->isLink()) continue;
        $relative = 'imagenes/' . str_replace(DIRECTORY_SEPARATOR, '/', substr($entry->getPathname(), strlen($root) + 1));
        if (platform_backup_image_path('media/' . $relative) === null) continue;
        $size = $entry->getSize();
        if ($size > 20 * 1024 * 1024 || $totalBytes + $size > 100 * 1024 * 1024) {
            throw new RuntimeException('Las imágenes superan el límite admitido para un respaldo.');
        }
        $contents = file_get_contents($entry->getPathname());
        if (!is_string($contents)) throw new RuntimeException('No se pudo leer una imagen para el respaldo.');
        $files['media/' . $relative] = $contents;
        $totalBytes += strlen($contents);
    }
    return $files;
}

function platform_backup_tar_entry(string $name, string $contents): string {
    if (strlen($name) > 100) throw new RuntimeException('La ruta de un archivo es demasiado larga para el respaldo.');
    $header = str_repeat("\0", 512);
    $set = static function (string &$target, int $offset, int $length, string $value): void {
        $target = substr_replace($target, str_pad(substr($value, 0, $length), $length, "\0"), $offset, $length);
    };
    $set($header, 0, 100, $name);
    $set($header, 100, 8, sprintf("%07o\0", 0644));
    $set($header, 108, 8, sprintf("%07o\0", 0));
    $set($header, 116, 8, sprintf("%07o\0", 0));
    $set($header, 124, 12, sprintf("%011o\0", strlen($contents)));
    $set($header, 136, 12, sprintf("%011o\0", time()));
    $set($header, 148, 8, '        ');
    $set($header, 156, 1, '0');
    $set($header, 257, 6, "ustar\0");
    $set($header, 263, 2, '00');
    $checksum = array_sum(unpack('C*', $header));
    $set($header, 148, 8, sprintf("%06o\0 ", $checksum));
    $padding = (512 - (strlen($contents) % 512)) % 512;
    return $header . $contents . str_repeat("\0", $padding);
}

function platform_backup_archive(array $files): string {
    $tar = '';
    foreach ($files as $name => $contents) $tar .= platform_backup_tar_entry($name, $contents);
    $tar .= str_repeat("\0", 1024);
    $archive = gzencode($tar, 6);
    if (!is_string($archive)) throw new RuntimeException('No se pudo crear el archivo comprimido.');
    return $archive;
}

function platform_backup_payload_from_sql(string $sql): array {
    $lines = preg_split('/\r\n|\r|\n/', $sql);
    $hash = null;
    $encoded = '';
    $reading = false;
    foreach ($lines as $line) {
        if (preg_match('/^-- MENU_BACKUP_DATA_V1 sha256=([a-f0-9]{64})$/', $line, $match)) {
            if ($reading || $hash !== null) throw new RuntimeException('El archivo tiene más de un bloque de respaldo.');
            $hash = $match[1];
            $reading = true;
            continue;
        }
        if (!$reading) continue;
        if (preg_match('/^-- DATA:([A-Za-z0-9+\/=]+)$/', $line, $match)) {
            $encoded .= $match[1];
            if (strlen($encoded) > 140 * 1024 * 1024) throw new RuntimeException('El contenido del respaldo supera el tamaño permitido.');
            continue;
        }
        if (trim($line) !== '') throw new RuntimeException('El bloque interno del respaldo está incompleto.');
    }
    if (!is_string($hash) || $encoded === '') {
        throw new RuntimeException('El SQL no contiene el bloque de respaldo de MENU necesario para restaurarlo desde la plataforma.');
    }
    $compressed = base64_decode($encoded, true);
    if (!is_string($compressed) || !hash_equals($hash, hash('sha256', $compressed))) {
        throw new RuntimeException('El bloque de respaldo no pasó la verificación de integridad.');
    }
    $json = gzinflate($compressed, 100 * 1024 * 1024);
    if (!is_string($json)) throw new RuntimeException('No se pudo descomprimir el bloque de respaldo.');
    try {
        $payload = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        throw new RuntimeException('El contenido del respaldo no es válido.', 0, $e);
    }
    if (!is_array($payload)) throw new RuntimeException('El contenido del respaldo no es válido.');
    return $payload;
}

function platform_backup_extract_tar(string $compressed): array {
    $tar = gzdecode($compressed, 150 * 1024 * 1024);
    if (!is_string($tar)) throw new RuntimeException('El archivo .tar.gz está dañado o supera el tamaño permitido.');
    $files = [];
    $offset = 0;
    $total = 0;
    $length = strlen($tar);
    while ($offset + 512 <= $length) {
        $header = substr($tar, $offset, 512);
        if ($header === str_repeat("\0", 512)) break;
        $storedChecksum = trim(substr($header, 148, 8), "\0 ");
        $checksumHeader = substr_replace($header, str_repeat(' ', 8), 148, 8);
        if (!preg_match('/^[0-7]+$/', $storedChecksum) || octdec($storedChecksum) !== array_sum(unpack('C*', $checksumHeader))) {
            throw new RuntimeException('El archivo .tar.gz no pasó la verificación de integridad.');
        }
        $name = rtrim(substr($header, 0, 100), "\0");
        $prefix = rtrim(substr($header, 345, 155), "\0");
        if ($prefix !== '') $name = $prefix . '/' . $name;
        $type = substr($header, 156, 1);
        $sizeText = trim(substr($header, 124, 12), "\0 ");
        if (!preg_match('/^[0-7]+$/', $sizeText) || !in_array($type, ["0", "\0"], true)) {
            throw new RuntimeException('El archivo contiene una entrada no admitida.');
        }
        $size = octdec($sizeText);
        $dataOffset = $offset + 512;
        if ($size > 100 * 1024 * 1024 || $dataOffset + $size > $length || $total + $size > 150 * 1024 * 1024) {
            throw new RuntimeException('El contenido del archivo supera el tamaño permitido o está incompleto.');
        }
        if (str_contains($name, '\\') || str_starts_with($name, '/') || str_contains($name, ':')) {
            throw new RuntimeException('El archivo contiene una ruta no permitida.');
        }
        $contents = substr($tar, $dataOffset, $size);
        if (isset($files[$name])) throw new RuntimeException('El archivo contiene rutas repetidas.');
        $files[$name] = $contents;
        $total += $size;
        $offset = $dataOffset + (int)(ceil($size / 512) * 512);
    }
    return $files;
}

function platform_backup_validate_payload(DatabaseConnection $db, array $payload): array {
    if (($payload['format_version'] ?? null) !== 1 || !is_array($payload['tables'] ?? null)) {
        throw new RuntimeException('La versión de este respaldo no es compatible.');
    }
    $tables = $payload['tables'];
    $expectedTables = platform_backup_tables();
    if (array_diff($expectedTables, array_keys($tables)) || array_diff(array_keys($tables), $expectedTables)) {
        throw new RuntimeException('El respaldo no contiene todas las tablas requeridas por MENU.');
    }
    foreach ($expectedTables as $table) {
        if (!is_array($tables[$table])) throw new RuntimeException('El respaldo contiene datos inválidos en ' . $table . '.');
        $columns = platform_backup_columns($db, $table);
        foreach ($tables[$table] as $row) {
            if (!is_array($row) || array_keys($row) !== $columns) {
                throw new RuntimeException('La estructura de ' . $table . ' no coincide con esta versión de MENU.');
            }
            foreach ($row as $value) {
                if (!is_scalar($value) && $value !== null) {
                    throw new RuntimeException('El respaldo contiene un valor inválido en ' . $table . '.');
                }
            }
        }
    }
    return $tables;
}

function platform_backup_image_mime_is_valid(string $relative, string $contents): bool {
    $extension = strtolower(pathinfo($relative, PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->buffer($contents);
    $allowed = [
        'jpg'=>['image/jpeg'],
        'jpeg'=>['image/jpeg'],
        'png'=>['image/png'],
        'webp'=>['image/webp'],
        'gif'=>['image/gif'],
        'ico'=>['image/vnd.microsoft.icon','image/x-icon','application/octet-stream'],
    ];
    return is_string($mime) && in_array($mime, $allowed[$extension] ?? [], true);
}

function platform_backup_restore_media(array $media, array &$previousFiles): void {
    foreach ($media as $relative => $contents) {
        if (!is_string($contents) || strlen($contents) > 20 * 1024 * 1024 ||
            !platform_backup_image_mime_is_valid($relative, $contents)) {
            throw new RuntimeException('Una imagen del respaldo no es válida o supera 20 MB.');
        }
        $target = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
        $directory = dirname($target);
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('No se pudo crear una carpeta de imágenes para restaurar.');
        }
        if (!is_writable($directory)) throw new RuntimeException('La carpeta de imágenes no permite escribir el respaldo.');
        $previous = is_file($target) ? file_get_contents($target) : null;
        if ($previous !== null && !is_string($previous)) {
            throw new RuntimeException('No se pudo proteger una imagen existente antes de restaurar.');
        }
        $previousFiles[$target] = $previous;
        $temporary = tempnam($directory, '.restore-');
        if (!is_string($temporary) || file_put_contents($temporary, $contents, LOCK_EX) !== strlen($contents)) {
            if (is_string($temporary) && is_file($temporary)) unlink($temporary);
            throw new RuntimeException('No se pudo preparar una imagen restaurada.');
        }
        if (is_file($target) && !unlink($target)) {
            unlink($temporary);
            throw new RuntimeException('No se pudo reemplazar una imagen existente.');
        }
        if (!rename($temporary, $target)) {
            unlink($temporary);
            throw new RuntimeException('No se pudo guardar una imagen restaurada.');
        }
    }
}

function platform_backup_rollback_media(array $previousFiles): void {
    foreach ($previousFiles as $target => $previous) {
        if ($previous === null) {
            if (is_file($target) && !unlink($target)) error_log('MENU: no se pudo retirar una imagen de respaldo incompleta.');
        } elseif (file_put_contents($target, $previous, LOCK_EX) === false) {
            error_log('MENU: no se pudo restaurar una imagen previa tras cancelar el respaldo.');
        }
    }
}

function platform_backup_restore(DatabaseConnection $db, array $payload, array $media, int $currentUserId): array {
    $tables = platform_backup_validate_payload($db, $payload);
    $adminStmt = $db->prepare('SELECT * FROM users WHERE id=? AND role="superadmin" AND active=1 LIMIT 1');
    $adminStmt->bind_param('i', $currentUserId);
    $adminStmt->execute();
    $currentAdmin = $adminStmt->get_result()->fetch_assoc();
    if (!$currentAdmin) throw new RuntimeException('No se pudo conservar la cuenta superadministradora activa.');

    $sourceUserIds = [];
    $maxUserId = 0;
    foreach ($tables['users'] as $row) {
        $id = (int)$row['id'];
        if ($id < 1 || isset($sourceUserIds[$id])) throw new RuntimeException('El respaldo contiene identificadores de usuario repetidos o inválidos.');
        $sourceUserIds[$id] = true;
        $maxUserId = max($maxUserId, $id);
    }
    $userIdMap = [];
    $restoredUsers = [];
    foreach ($tables['users'] as $row) {
        $id = (int)$row['id'];
        if ($row['role'] === 'superadmin') {
            $userIdMap[$id] = $currentUserId;
            continue;
        }
        if ($id === $currentUserId) {
            $maxUserId++;
            $id = $maxUserId;
            $userIdMap[(int)$row['id']] = $id;
            $row['id'] = (string)$id;
        }
        $restoredUsers[] = $row;
    }
    foreach ($restoredUsers as $row) {
        if ($row['email'] !== null && strcasecmp((string)$row['email'], (string)$currentAdmin['email']) === 0) {
            throw new RuntimeException('El respaldo contiene otra cuenta con el correo del superadministrador actual; resuelve ese conflicto antes de restaurar.');
        }
    }
    foreach ($tables['users'] as $row) {
        $id = (int)$row['id'];
        if ($row['role'] !== 'superadmin' && !isset($userIdMap[$id])) $userIdMap[$id] = $id;
    }
    $restoredUsers[] = $currentAdmin;
    $tables['users'] = $restoredUsers;

    foreach ([
        'restaurant_tables'=>['assigned_waiter_id'],
        'reservations'=>['created_by'],
        'events'=>['user_id'],
    ] as $table => $columns) {
        foreach ($tables[$table] as &$row) {
            foreach ($columns as $column) {
                if ($row[$column] !== null && isset($userIdMap[(int)$row[$column]])) {
                    $row[$column] = (string)$userIdMap[(int)$row[$column]];
                }
            }
        }
        unset($row);
    }

    $previousFiles = [];
    $db->begin_transaction();
    try {
        foreach (platform_backup_delete_order() as $table) $db->query('DELETE FROM `' . $table . '`');
        foreach (platform_backup_tables() as $table) {
            $columns = platform_backup_columns($db, $table);
            if (!$tables[$table]) continue;
            $columnSql = implode(',', array_map(static fn($column) => '`' . $column . '`', $columns));
            $placeholders = implode(',', array_fill(0, count($columns), '?'));
            $stmt = $db->prepare('INSERT INTO `' . $table . '` (' . $columnSql . ') VALUES (' . $placeholders . ')');
            $types = str_repeat('s', count($columns));
            foreach ($tables[$table] as $row) {
                $values = [];
                foreach ($columns as $column) $values[] = $row[$column] ?? null;
                $params = [$types];
                foreach ($values as &$value) $params[] = &$value;
                call_user_func_array([$stmt, 'bind_param'], $params);
                unset($value);
                $stmt->execute();
            }
            $stmt->close();
        }
        if (DB_DRIVER === 'pgsql') {
            foreach (['users','categories','dishes','allergens','dish_options','dish_addons','restaurant_tables','reservations','table_orders','events'] as $table) {
                $db->query("SELECT setval(pg_get_serial_sequence('" . $table . "','id'), COALESCE(MAX(id),1), MAX(id) IS NOT NULL) FROM " . $table);
            }
        }
        platform_backup_restore_media($media, $previousFiles);
        $db->commit();
    } catch (Throwable $e) {
        try {
            $db->rollback();
        } catch (Throwable $rollbackError) {
            error_log('MENU backup rollback error: ' . $rollbackError->getMessage());
        }
        platform_backup_rollback_media($previousFiles);
        throw $e;
    }

    return [
        'restored_tables'=>count(platform_backup_tables()),
        'restored_images'=>count($media),
        'preserved_superadmin'=>true,
    ];
}

function platform_backup_same_origin(): void {
    $origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    if ($origin === '') return;
    $originParts = parse_url($origin);
    $hostParts = parse_url('http://' . (string)($_SERVER['HTTP_HOST'] ?? ''));
    if (!is_array($originParts) || !is_array($hostParts) ||
        strtolower((string)($originParts['host'] ?? '')) !== strtolower((string)($hostParts['host'] ?? ''))) {
        json_response(['error'=>'Origen de solicitud no permitido.'], 403);
    }
}

function platform_backup_ini_bytes(string $value): int {
    $value = trim($value);
    if ($value === '' || $value === '0') return 0;
    $unit = strtolower(substr($value, -1));
    $size = (float)$value;
    if ($unit === 'g') $size *= 1024;
    if ($unit === 'g' || $unit === 'm') $size *= 1024;
    if ($unit === 'g' || $unit === 'm' || $unit === 'k') $size *= 1024;
    return max(0, (int)$size);
}

function platform_backup_upload_limit(): int {
    $limit = 100 * 1024 * 1024;
    $uploadLimit = platform_backup_ini_bytes((string)ini_get('upload_max_filesize'));
    $postLimit = platform_backup_ini_bytes((string)ini_get('post_max_size'));
    if ($uploadLimit > 0) $limit = min($limit, $uploadLimit);
    if ($postLimit > 0) $limit = min($limit, max(0, $postLimit - 1024 * 1024));
    return $limit;
}

function platform_backup_handle(DatabaseConnection $db, string $action, string $method): void {
    $user = require_role(['superadmin']);
    $limits = [
        'max_upload'=>platform_backup_upload_limit(),
        'max_sql'=>100 * 1024 * 1024,
    ];
    try {
        if ($action === 'backup_export' || $action === 'backup_export_sql') {
            if ($method !== 'GET') json_response(['error'=>'Usa una solicitud GET para descargar el respaldo.'], 405);
            $payload = platform_backup_collect($db);
            $sql = platform_backup_sql($db, $payload);
            if (strlen($sql) > $limits['max_sql']) {
                throw new RuntimeException('El respaldo SQL supera el tamaño máximo de 100 MB.');
            }
            if ($action === 'backup_export_sql') {
                header('Content-Type: application/sql; charset=utf-8');
                header('Content-Disposition: attachment; filename="mesa-dorada-respaldo.sql"');
                header('Cache-Control: no-store');
                echo $sql;
                exit;
            }
            $files = ['database.sql'=>$sql];
            foreach (platform_backup_media_files() as $name => $contents) $files[$name] = $contents;
            $uncompressedBytes = array_sum(array_map('strlen', $files));
            if ($uncompressedBytes > 150 * 1024 * 1024) {
                throw new RuntimeException('El respaldo completo supera el tamaño máximo de 150 MB.');
            }
            $manifestFiles = [];
            foreach ($files as $name => $contents) $manifestFiles[$name] = hash('sha256', $contents);
            $manifest = json_encode([
                'format_version'=>1,
                'exported_at'=>$payload['exported_at'],
                'files'=>$manifestFiles,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            $files['manifest.json'] = $manifest;
            $archive = platform_backup_archive($files);
            if (strlen($archive) > $limits['max_upload']) {
                throw new RuntimeException('El paquete supera el límite de carga configurado en PHP.');
            }
            header('Content-Type: application/gzip');
            header('Content-Disposition: attachment; filename="mesa-dorada-respaldo-' . gmdate('Y-m-d') . '.tar.gz"');
            header('Content-Length: ' . strlen($archive));
            header('Cache-Control: no-store');
            echo $archive;
            exit;
        }

        if ($action !== 'backup_restore') json_response(['error'=>'Acción de respaldo no disponible.'], 404);
        if ($method !== 'POST') json_response(['error'=>'Usa una solicitud POST para restaurar el respaldo.'], 405);
        platform_backup_same_origin();
        if (!$_POST && !$_FILES && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            json_response(['error'=>'El servidor rechazó la carga por el límite de tamaño de post_max_size configurado en PHP.'], 413);
        }
        if ((string)($_POST['confirmation'] ?? '') !== 'REEMPLAZAR TODO') {
            json_response(['error'=>'Escribe exactamente REEMPLAZAR TODO para confirmar.'], 422);
        }
        $upload = $_FILES['backup'] ?? null;
        if (!is_array($upload)) json_response(['error'=>'Selecciona un archivo de respaldo.'], 422);
        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string)($upload['tmp_name'] ?? ''))) {
            $uploadError = (int)($upload['error'] ?? UPLOAD_ERR_NO_FILE);
            $message = $uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE
                ? 'El archivo supera el límite de carga configurado en PHP.'
                : 'No se pudo recibir el archivo. Selecciónalo de nuevo e inténtalo otra vez.';
            json_response(['error'=>$message], 422);
        }
        if ((int)($upload['size'] ?? 0) > $limits['max_upload']) {
            json_response(['error'=>'El respaldo supera el límite de carga configurado en PHP.'], 413);
        }
        $filename = strtolower((string)($upload['name'] ?? ''));
        $contents = file_get_contents((string)$upload['tmp_name']);
        if (!is_string($contents)) json_response(['error'=>'No se pudo leer el archivo seleccionado.'], 422);

        $media = [];
        if (str_ends_with($filename, '.tar.gz')) {
            $files = platform_backup_extract_tar($contents);
            $manifest = json_decode((string)($files['manifest.json'] ?? ''), true);
            $sql = $files['database.sql'] ?? null;
            if (!is_array($manifest) || ($manifest['format_version'] ?? null) !== 1 ||
                !is_array($manifest['files'] ?? null) || !is_string($sql)) {
                json_response(['error'=>'El paquete no contiene un respaldo completo válido de MENU.'], 422);
            }
            if (count($manifest['files']) !== count($files) - 1) {
                json_response(['error'=>'El paquete no coincide con su manifiesto de integridad.'], 422);
            }
            foreach ($manifest['files'] as $name => $hash) {
                if (!is_string($name) || !is_string($hash) || !isset($files[$name]) ||
                    !hash_equals($hash, hash('sha256', $files[$name]))) {
                    json_response(['error'=>'Un archivo del paquete no pasó la verificación de integridad.'], 422);
                }
                $relative = platform_backup_image_path($name);
                if ($relative !== null) $media[$relative] = $files[$name];
                elseif ($name !== 'database.sql') json_response(['error'=>'El paquete incluye un archivo no permitido.'], 422);
            }
            if (!isset($manifest['files']['database.sql'])) {
                json_response(['error'=>'El paquete no contiene el respaldo SQL requerido.'], 422);
            }
        } elseif (str_ends_with($filename, '.sql')) {
            if (strlen($contents) > $limits['max_sql']) json_response(['error'=>'El archivo SQL supera el tamaño permitido.'], 413);
            $sql = $contents;
        } else {
            json_response(['error'=>'Usa el respaldo completo .tar.gz o un archivo .sql de MENU.'], 415);
        }

        $payload = platform_backup_payload_from_sql($sql);
        $result = platform_backup_restore($db, $payload, $media, (int)$user['id']);
        json_response([
            'ok'=>true,
            'restored_tables'=>$result['restored_tables'],
            'restored_images'=>$result['restored_images'],
            'warnings'=>$media ? [] : ['El archivo SQL no incluye imágenes; usa el paquete .tar.gz para restaurarlas.'],
        ]);
    } catch (PDOException $e) {
        error_log('MENU backup database error: ' . $e->getMessage());
        json_response(['error'=>'No se pudo completar el respaldo por un error de base de datos.'], 500);
    } catch (RuntimeException $e) {
        json_response(['error'=>$e->getMessage()], 422);
    } catch (Throwable $e) {
        error_log('MENU backup error: ' . $e->getMessage());
        json_response(['error'=>'No se pudo completar la operación de respaldo.'], 500);
    }
}
