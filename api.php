<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/backup-tools.php';
$secureCookie = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $jsonBody = json_decode(file_get_contents('php://input'), true);
    $body = is_array($jsonBody) ? array_merge($_POST, $jsonBody) : $_POST;
} else {
    $body = $_GET;
}

function catalog_categories(DatabaseConnection $db): array {
    $result = $db->query('SELECT c.id,c.slug,c.name,c.sort_order,COUNT(dc.dish_id) AS dish_count
        FROM categories c
        LEFT JOIN dish_categories dc ON dc.category_id=c.id
        WHERE c.active=1
        GROUP BY c.id,c.slug,c.name,c.sort_order
        ORDER BY c.sort_order,c.id');
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $row['sort_order'] = (int)$row['sort_order'];
        $row['dish_count'] = (int)$row['dish_count'];
        $categories[] = $row;
    }
    return $categories;
}

function catalog_data(DatabaseConnection $db, bool $includeHidden): array {
    $where = $includeHidden ? '' : ' WHERE hidden=0';
    $result = $db->query('SELECT id,name,description,price_cents,photo,recommended,hidden,sort_order,created_at
        FROM dishes' . $where . ' ORDER BY sort_order,id');
    $dishes = [];
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $row['price_cents'] = (int)$row['price_cents'];
        $row['recommended'] = (bool)$row['recommended'];
        $row['hidden'] = (bool)$row['hidden'];
        $row['photos'] = $row['photo'] ? [$row['photo']] : [];
        $row['categories'] = [];
        $row['allergens'] = [];
        $row['options'] = [];
        $row['addons'] = [];
        $row['pairs'] = [];
        $dishes[$row['id']] = $row;
    }

    if (!$dishes) {
        $categories = catalog_categories($db);
        $allergens = [];
        $result = $db->query('SELECT id,name,icon FROM allergens ORDER BY name');
        while ($row = $result->fetch_assoc()) $allergens[] = $row;
        return ['dishes'=>[], 'categories'=>$categories, 'allergens'=>$allergens];
    }

    $ids = implode(',', array_map('intval', array_keys($dishes)));
    $result = $db->query("SELECT dish_id,photo FROM dish_photos WHERE dish_id IN ($ids) ORDER BY sort_order,photo");
    while ($row = $result->fetch_assoc()) $dishes[(int)$row['dish_id']]['photos'][] = $row['photo'];
    $result = $db->query("SELECT dc.dish_id,c.slug FROM dish_categories dc JOIN categories c ON c.id=dc.category_id WHERE dc.dish_id IN ($ids) ORDER BY c.sort_order,c.id");
    while ($row = $result->fetch_assoc()) $dishes[(int)$row['dish_id']]['categories'][] = $row['slug'];
    $result = $db->query("SELECT da.dish_id,a.id,a.name,a.icon FROM dish_allergens da JOIN allergens a ON a.id=da.allergen_id WHERE da.dish_id IN ($ids) ORDER BY a.name");
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $dishes[(int)$row['dish_id']]['allergens'][] = $row;
    }
    $result = $db->query("SELECT dish_id,id,name,price_cents FROM dish_options WHERE dish_id IN ($ids) ORDER BY sort_order,id");
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $row['price_cents'] = (int)$row['price_cents'];
        $dishes[(int)$row['dish_id']]['options'][] = $row;
    }
    $result = $db->query("SELECT dish_id,id,name,price_cents FROM dish_addons WHERE dish_id IN ($ids) ORDER BY sort_order,id");
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $row['price_cents'] = (int)$row['price_cents'];
        $dishes[(int)$row['dish_id']]['addons'][] = $row;
    }
    $result = $db->query("SELECT dish_id,pair_dish_id FROM dish_pairs WHERE dish_id IN ($ids)");
    while ($row = $result->fetch_assoc()) $dishes[(int)$row['dish_id']]['pairs'][] = (int)$row['pair_dish_id'];

    $categories = catalog_categories($db);
    $allergens = [];
    $result = $db->query('SELECT id,name,icon FROM allergens ORDER BY name');
    while ($row = $result->fetch_assoc()) {
        $row['id'] = (int)$row['id'];
        $allergens[] = $row;
    }
    return ['dishes'=>array_values($dishes), 'categories'=>$categories, 'allergens'=>$allergens];
}

function ensure_catalog_photo_schema(DatabaseConnection $db): void {
    $db->query('CREATE TABLE IF NOT EXISTS dish_photos (
        dish_id INT UNSIGNED NOT NULL,
        photo VARCHAR(255) NOT NULL,
        sort_order INT UNSIGNED NOT NULL DEFAULT 0,
        PRIMARY KEY (dish_id, photo),
        KEY idx_dish_photos_order (dish_id, sort_order),
        FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
}

function ensure_user_security_schema(DatabaseConnection $db): void {
    foreach ([
        'must_change_password' => 'ALTER TABLE users ADD must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER password_hash',
        'must_change_pin' => 'ALTER TABLE users ADD must_change_pin TINYINT(1) NOT NULL DEFAULT 0 AFTER must_change_password',
    ] as $name => $sql) {
        $column = $db->query("SHOW COLUMNS FROM users LIKE '" . $db->real_escape_string($name) . "'");
        if ($column->num_rows === 0) $db->query($sql);
    }
}

function ensure_live_event_schema(DatabaseConnection $db): void {
    $topic = $db->query("SHOW COLUMNS FROM events LIKE 'topic'");
    if ($topic->num_rows === 0) {
        $db->query("ALTER TABLE events ADD topic VARCHAR(100) NOT NULL DEFAULT '' AFTER type");
        $db->query("UPDATE events SET topic='mesa-dorada-250y0c4c5h29083z' WHERE topic=''");
    }
    $clientEventId = $db->query("SHOW COLUMNS FROM events LIKE 'client_event_id'");
    if ($clientEventId->num_rows === 0) {
        $db->query('ALTER TABLE events ADD client_event_id VARCHAR(64) NULL AFTER topic');
    }
    $index = $db->query("SHOW INDEX FROM events WHERE Key_name='uq_events_client_event_id'");
    if ($index->num_rows === 0) {
        $db->query('ALTER TABLE events ADD UNIQUE KEY uq_events_client_event_id (client_event_id)');
    }
    $topicIndex = $db->query("SHOW INDEX FROM events WHERE Key_name='idx_events_topic_id'");
    if ($topicIndex->num_rows === 0) {
        $db->query('ALTER TABLE events ADD KEY idx_events_topic_id (topic,id)');
    }
}

function ensure_operational_schema(DatabaseConnection $db): void {
    $column = $db->query("SHOW COLUMNS FROM restaurant_tables LIKE 'active'");
    if ($column->num_rows === 0) {
        $db->query("ALTER TABLE restaurant_tables ADD active TINYINT(1) NOT NULL DEFAULT 1 AFTER status");
    }

    $reservationColumns = [
        'public_key' => "ALTER TABLE reservations ADD public_key VARCHAR(64) NULL AFTER id",
        'arrived_at' => "ALTER TABLE reservations ADD arrived_at DATETIME NULL AFTER created_by",
        'left_at' => "ALTER TABLE reservations ADD left_at DATETIME NULL AFTER arrived_at",
        'updated_at' => "ALTER TABLE reservations ADD updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at",
    ];
    foreach ($reservationColumns as $name => $sql) {
        $column = $db->query("SHOW COLUMNS FROM reservations LIKE '" . $db->real_escape_string($name) . "'");
        if ($column->num_rows === 0) $db->query($sql);
    }
    $index = $db->query("SHOW INDEX FROM reservations WHERE Column_name='public_key' AND Non_unique=0");
    if ($index->num_rows === 0) {
        $db->query('ALTER TABLE reservations ADD UNIQUE KEY uq_reservations_public_key (public_key)');
    }
    $db->query("UPDATE reservations SET public_key=CONCAT('db-',id) WHERE public_key IS NULL OR public_key=''");

    $db->query('CREATE TABLE IF NOT EXISTS day_reports (
        record_id VARCHAR(64) NOT NULL PRIMARY KEY,
        started_at DATETIME NOT NULL,
        closed_at DATETIME NOT NULL,
        reset_at DATETIME NOT NULL,
        report_json LONGTEXT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_day_reports_closed_at (closed_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');

    $totalTables = (int)$db->query('SELECT COUNT(*) AS total FROM restaurant_tables')->fetch_assoc()['total'];
    if ($totalTables === 0) {
        $layoutResult = $db->query("SELECT setting_value FROM settings WHERE setting_key='table_layout' LIMIT 1");
        $savedLayout = $layoutResult->fetch_assoc();
        $layout = $savedLayout ? json_decode((string)$savedLayout['setting_value'], true) : null;
        if (!is_array($layout) || !is_array($layout['zones'] ?? null) || !$layout['zones']) {
            $layout = ['zones'=>[
                ['letter'=>'A','name'=>'Terraza','count'=>3],
                ['letter'=>'B','name'=>'Salón','count'=>2],
                ['letter'=>'C','name'=>'Barra','count'=>2],
            ]];
            $layoutJson = json_encode($layout, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $saveLayout = $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('table_layout',?)
                ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
            $saveLayout->bind_param('s', $layoutJson);
            $saveLayout->execute();
        }
        foreach ($layout['zones'] as $zone) {
            $letter = strtoupper(trim((string)($zone['letter'] ?? '')));
            $name = trim((string)($zone['name'] ?? ''));
            $count = max(0, min(60, (int)($zone['count'] ?? 0)));
            if (!preg_match('/^[A-Z]{1,2}$/', $letter)) continue;
            for ($number = 1; $number <= $count; $number++) {
                $code = $letter . $number;
                $stmt = $db->prepare('INSERT INTO restaurant_tables (code,zone,zone_letter,active) VALUES (?,?,?,1)
                    ON DUPLICATE KEY UPDATE zone=VALUES(zone),zone_letter=VALUES(zone_letter),active=1');
                $stmt->bind_param('sss', $code, $name, $letter);
                $stmt->execute();
            }
        }
    }
}

function ensure_api_schema_once(DatabaseConnection $db): void {
    $cacheKey = hash('sha256', implode("\0", [
        DB_DRIVER,
        DB_HOST,
        (string)DB_PORT,
        DB_NAME,
        DB_USER,
        (string)(filemtime(__FILE__) ?: 0),
    ]));
    $cachePath = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'menu-api-schema-' . $cacheKey;
    if (is_file($cachePath)) return;

    $lock = fopen($cachePath . '.lock', 'c');
    if ($lock === false) {
        throw new RuntimeException('No se pudo preparar la verificación del esquema de la base de datos.');
    }
    if (!flock($lock, LOCK_EX)) {
        fclose($lock);
        throw new RuntimeException('No se pudo bloquear la verificación del esquema de la base de datos.');
    }

    try {
        if (is_file($cachePath)) return;
        ensure_user_security_schema($db);
        ensure_live_event_schema($db);
        ensure_operational_schema($db);
        ensure_catalog_photo_schema($db);
        if (!touch($cachePath)) {
            error_log('MENU: no se pudo guardar el marcador de esquema; las siguientes solicitudes volverán a verificarlo.');
        }
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function database_datetime(string $value): string {
    try {
        return (new DateTimeImmutable($value))->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    } catch (Throwable $e) {
        json_response(['error'=>'La fecha recibida no es válida.'], 422);
    }
}

function database_iso_datetime(?string $value): ?string {
    if ($value === null || $value === '') return null;
    try {
        return (new DateTimeImmutable($value, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('UTC'))
            ->format(DATE_ATOM);
    } catch (Throwable $e) {
        throw new RuntimeException('La base de datos devolvió una fecha no válida.', 0, $e);
    }
}

function table_has_current_reservation(DatabaseConnection $db, int $tableId): bool {
    $leadMin = 15;
    $graceMin = 30;
    $setting = $db->query("SELECT setting_value FROM settings WHERE setting_key='reservation_rules' LIMIT 1")->fetch_assoc();
    if ($setting) {
        $rules = json_decode((string)$setting['setting_value'], true);
        if (is_array($rules)) {
            $leadMin = max(5, min(120, (int)($rules['leadMin'] ?? $leadMin)));
            $graceMin = max(5, min(120, (int)($rules['graceMin'] ?? $graceMin)));
        }
    }
    $stmt = $db->prepare("SELECT id FROM reservations WHERE table_id=? AND status='pending'
        AND reservation_at>=DATE_SUB(UTC_TIMESTAMP(), INTERVAL $graceMin MINUTE)
        AND reservation_at<=DATE_ADD(UTC_TIMESTAMP(), INTERVAL $leadMin MINUTE) LIMIT 1");
    $stmt->bind_param('i', $tableId);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_assoc();
}

function latest_table_activity(DatabaseConnection $db, int $tableId): ?array {
    $stmt = $db->prepare("SELECT type,created_at FROM events
        WHERE table_id=? AND type IN ('start','free') ORDER BY id DESC LIMIT 1");
    $stmt->bind_param('i', $tableId);
    $stmt->execute();
    $activity = $stmt->get_result()->fetch_assoc();
    return is_array($activity) ? $activity : null;
}

function table_has_active_service(DatabaseConnection $db, array $table): bool {
    $status = (string)($table['status'] ?? 'free');
    if (in_array($status, ['free', 'reserved'], true)) return false;
    $lastActivity = latest_table_activity($db, (int)$table['id']);
    if (($lastActivity['type'] ?? '') !== 'start') return false;
    $startedAt = (string)$lastActivity['created_at'];
    $stmt = $db->prepare('SELECT CASE WHEN ? >= DATE_SUB(UTC_TIMESTAMP(), INTERVAL 24 HOUR) AND ? <= UTC_TIMESTAMP() THEN 1 ELSE 0 END AS recent');
    $stmt->bind_param('ss', $startedAt, $startedAt);
    $stmt->execute();
    $recent = $stmt->get_result()->fetch_assoc();
    return (bool)($recent['recent'] ?? false);
}

function reservation_max_advance_minutes(DatabaseConnection $db): int {
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key='reservation_rules' LIMIT 1");
    $stmt->execute();
    $setting = $stmt->get_result()->fetch_assoc();
    if (!$setting) return 2880;

    $rules = json_decode((string)$setting['setting_value'], true);
    if (!is_array($rules)) {
        throw new RuntimeException('Las reglas de reservas guardadas en MySQL no tienen un formato válido.');
    }
    if (isset($rules['maxAdvanceMinutes']) && is_numeric($rules['maxAdvanceMinutes'])) {
        $minutes = (int)$rules['maxAdvanceMinutes'];
    } elseif (isset($rules['maxDays']) && is_numeric($rules['maxDays'])) {
        $minutes = max(60, (int)$rules['maxDays'] * 1440);
    } else {
        throw new RuntimeException('Las reglas de reservas no incluyen un límite de anticipación válido.');
    }
    if ($minutes < 60 || $minutes > 43200 || $minutes % 60 !== 0) {
        throw new RuntimeException('El límite de anticipación guardado debe estar entre 1 hora y 30 días.');
    }
    return $minutes;
}

function persist_reservation_event(DatabaseConnection $db, int $userId, ?int $tableId, array $event, string $type): void {
    $rid = trim((string)($event['rid'] ?? ''));
    if ($rid === '' || !preg_match('/^[a-zA-Z0-9_-]{1,64}$/', $rid)) {
        if (in_array($type, ['reserve','noshow','unreserve'], true)) {
            json_response(['error'=>'La reserva no tiene un identificador válido.'], 422);
        }
        if ($type !== 'free') return;
    }

    if ($type === 'reserve') {
        $tableCode = strtoupper(trim((string)($event['table'] ?? '')));
        $name = trim((string)($event['name'] ?? ''));
        $phone = trim((string)($event['phone'] ?? ''));
        $guests = max(0, min(255, (int)($event['guests'] ?? 0)));
        $time = database_datetime((string)($event['time'] ?? ''));
        $reservationMoment = new DateTimeImmutable($time, new DateTimeZone('UTC'));
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $currentMinute = $now->setTime((int)$now->format('H'), (int)$now->format('i'), 0);
        if ($reservationMoment < $currentMinute) {
            json_response(['error'=>'No puedes crear una reserva en el pasado. Elige una hora futura.'], 422);
        }
        $leadMin = 15;
        $rulesSetting = $db->query("SELECT setting_value FROM settings WHERE setting_key='reservation_rules' LIMIT 1")->fetch_assoc();
        if ($rulesSetting) {
            $savedRules = json_decode((string)$rulesSetting['setting_value'], true);
            if (is_array($savedRules) && isset($savedRules['leadMin']) && is_numeric($savedRules['leadMin'])) {
                $leadMin = max(5, min(120, (int)$savedRules['leadMin']));
            }
        }
        $earliest = $currentMinute->modify('+' . $leadMin . ' minutes');
        if ($reservationMoment < $earliest) {
            json_response(['error'=>'Debes crear la reserva con al menos ' . $leadMin . ' minutos de anticipación.'], 422);
        }
        $maximum = $currentMinute->modify('+' . reservation_max_advance_minutes($db) . ' minutes');
        if ($reservationMoment > $maximum) {
            json_response(['error'=>'La fecha supera el límite máximo de anticipación configurado por el administrador.'], 422);
        }
        if (!$tableId || $name === '' || mb_strlen($name) > 100 || mb_strlen($phone) > 30) {
            json_response(['error'=>'Revisa el nombre, teléfono, mesa y fecha de la reserva.'], 422);
        }
        $stmt = $db->prepare("INSERT INTO reservations (public_key,table_id,guest_name,phone,guests,reservation_at,status,created_by)
            VALUES (?,?,?,?,?,?,'pending',?)
            ON DUPLICATE KEY UPDATE table_id=VALUES(table_id),guest_name=VALUES(guest_name),phone=VALUES(phone),
                guests=VALUES(guests),reservation_at=VALUES(reservation_at),status='pending',arrived_at=NULL,left_at=NULL");
        $stmt->bind_param('sissisi', $rid, $tableId, $name, $phone, $guests, $time, $userId);
        $stmt->execute();
        return;
    }

    if ($type === 'noshow' || $type === 'unreserve') {
        $status = $type === 'noshow' ? 'noshow' : 'cancelled';
        $stmt = $db->prepare('UPDATE reservations SET status=? WHERE public_key=?');
        $stmt->bind_param('ss', $status, $rid);
        $stmt->execute();
        if ($stmt->affected_rows === 0) {
            $stmt = $db->prepare('SELECT id FROM reservations WHERE public_key=? LIMIT 1');
            $stmt->bind_param('s', $rid);
            $stmt->execute();
            if (!$stmt->get_result()->fetch_assoc()) json_response(['error'=>'La reserva ya no existe. Actualiza la lista.'], 404);
        }
        return;
    }

    if ($type === 'start' && !empty($event['reserved'])) {
        $stmt = $db->prepare("UPDATE reservations SET status='arrived',arrived_at=COALESCE(arrived_at,NOW())
            WHERE public_key=? AND status='pending'");
        $stmt->bind_param('s', $rid);
        $stmt->execute();
        return;
    }

    if ($type === 'free' && $tableId) {
        $stmt = $db->prepare("UPDATE reservations SET left_at=NOW()
            WHERE table_id=? AND status='arrived' AND left_at IS NULL ORDER BY reservation_at DESC LIMIT 1");
        $stmt->bind_param('i', $tableId);
        $stmt->execute();
    }
}

function save_day_report(DatabaseConnection $db, array $summary, string $resetAt): void {
    $recordId = trim((string)($summary['id'] ?? ''));
    if ($recordId === '' || !preg_match('/^[a-zA-Z0-9_-]{1,64}$/', $recordId)) {
        json_response(['error'=>'El resumen de cierre no tiene un identificador válido.'], 422);
    }
    $startedAt = database_datetime((string)($summary['startedAt'] ?? $summary['closedAt'] ?? ''));
    $closedAt = database_datetime((string)($summary['closedAt'] ?? ''));
    $resetAt = database_datetime($resetAt);
    $json = json_encode($summary, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($json)) json_response(['error'=>'No se pudo preparar el resumen de cierre.'], 422);
    $stmt = $db->prepare('INSERT INTO day_reports (record_id,started_at,closed_at,reset_at,report_json) VALUES (?,?,?,?,?)
        ON DUPLICATE KEY UPDATE started_at=VALUES(started_at),closed_at=VALUES(closed_at),reset_at=VALUES(reset_at),report_json=VALUES(report_json)');
    $stmt->bind_param('sssss', $recordId, $startedAt, $closedAt, $resetAt, $json);
    $stmt->execute();
}

function find_live_event(DatabaseConnection $db, string $clientEventId): ?array {
    if ($clientEventId === '') return null;
    $stmt = $db->prepare('SELECT id,payload_json FROM events WHERE client_event_id=? LIMIT 1');
    $stmt->bind_param('s', $clientEventId);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    return $event ?: null;
}

function live_event_topic(array $body): string {
    $topic = trim((string)($body['topic'] ?? 'legacy'));
    if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/', $topic)) {
        json_response(['error'=>'Canal de eventos no válido.'], 422);
    }
    return $topic;
}

function live_event_client_id(array $body): string {
    $clientEventId = trim((string)($body['event_id'] ?? ''));
    if ($clientEventId === '') $clientEventId = 'legacy-' . bin2hex(random_bytes(16));
    if (!preg_match('/^[a-zA-Z0-9_-]{12,64}$/', $clientEventId)) {
        json_response(['error'=>'Identificador de evento no válido.'], 422);
    }
    return $clientEventId;
}

function save_live_event(DatabaseConnection $db, string $topic, ?int $tableId, ?int $userId, string $type, array $payload, string $clientEventId): int {
    $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($payloadJson)) {
        json_response(['error'=>'No se pudo preparar el evento para guardarlo.'], 422);
    }
    $stmt = $db->prepare('INSERT INTO events (table_id,user_id,type,topic,client_event_id,payload_json)
        VALUES (?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)');
    $stmt->bind_param('iissss', $tableId, $userId, $type, $topic, $clientEventId, $payloadJson);
    $stmt->execute();
    return (int)$db->insert_id;
}

function require_json_request(): void {
    $contentType = strtolower(trim(explode(';', (string)($_SERVER['CONTENT_TYPE'] ?? ''))[0]));
    if ($contentType !== 'application/json') {
        json_response(['error'=>'Esta acción requiere una solicitud JSON del mismo sitio.'], 415);
    }
    $origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    if ($origin !== '') {
        $originParts = parse_url($origin);
        $hostParts = parse_url('http://' . (string)($_SERVER['HTTP_HOST'] ?? ''));
        if (!is_array($originParts) || !is_array($hostParts) ||
            strtolower((string)($originParts['host'] ?? '')) !== strtolower((string)($hostParts['host'] ?? ''))) {
            json_response(['error'=>'Origen de solicitud no permitido.'], 403);
        }
    }
}

function clear_managed_uploads(): array {
    $targets = [
        [__DIR__ . '/imagenes/platos/catalogo', '/^[a-f0-9]{32}\.(jpg|png|webp)$/'],
        [__DIR__ . '/imagenes/brand', '/^[a-f0-9]{32}\.(ico|png|jpg|webp)$/'],
    ];
    $removed = 0;
    $failed = [];
    foreach ($targets as [$directory, $pattern]) {
        foreach (glob($directory . DIRECTORY_SEPARATOR . '*', GLOB_NOSORT) ?: [] as $path) {
            if (!is_file($path) || !preg_match($pattern, basename($path))) continue;
            if (unlink($path)) $removed++;
            else $failed[] = basename($path);
        }
    }
    return ['removed'=>$removed, 'failed'=>$failed];
}

function catalog_photo_extension(array $file): ?string {
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) return null;
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        json_response(['error'=>'No se pudo recibir una de las imágenes. Intenta subirla nuevamente.'], 422);
    }
    if ((int)($file['size'] ?? 0) > 8 * 1024 * 1024) {
        json_response(['error'=>'Cada imagen debe pesar 8 MB o menos.'], 422);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!is_string($mime) || !isset($extensions[$mime])) {
        json_response(['error'=>'Usa imágenes JPG, PNG o WebP.'], 422);
    }
    return $extensions[$mime];
}

function save_catalog_photo(array $file): ?string {
    $extension = catalog_photo_extension($file);
    if ($extension === null) return null;
    $directory = __DIR__ . '/imagenes/platos/catalogo';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        json_response(['error'=>'No se pudo preparar la carpeta de imágenes del servidor.'], 500);
    }
    if (!is_writable($directory)) {
        json_response(['error'=>'La carpeta imagenes/platos/catalogo no tiene permisos de escritura.'], 500);
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        json_response(['error'=>'No se pudo guardar la imagen en el servidor. Verifica los permisos de la carpeta.'], 500);
    }
    return 'imagenes/platos/catalogo/' . $filename;
}

function catalog_photo_uploads(array $files): array {
    if (!isset($files['name']) || !is_array($files['name'])) return [];
    $uploads = [];
    foreach ($files['name'] as $key => $name) {
        $uploads[(string)$key] = [
            'name'=>$name,
            'type'=>$files['type'][$key] ?? '',
            'tmp_name'=>$files['tmp_name'][$key] ?? '',
            'error'=>$files['error'][$key] ?? UPLOAD_ERR_NO_FILE,
            'size'=>$files['size'][$key] ?? 0,
        ];
    }
    return $uploads;
}

function delete_catalog_photo(?string $photo): void {
    if (!$photo || !preg_match('~^imagenes/platos/catalogo/[a-f0-9]{32}\.(jpg|png|webp)$~', $photo)) return;
    $path = __DIR__ . '/' . $photo;
    if (is_file($path) && !unlink($path)) error_log('Mesa Dorada: no se pudo borrar la imagen ' . $photo);
}

function delete_catalog_photo_if_unused(DatabaseConnection $db, ?string $photo): void {
    if (!$photo || !preg_match('~^imagenes/platos/catalogo/[a-f0-9]{32}\.(jpg|png|webp)$~', $photo)) return;
    $check = $db->prepare('SELECT
        (SELECT COUNT(*) FROM dishes WHERE photo=?) +
        (SELECT COUNT(*) FROM dish_photos WHERE photo=?) AS references_count');
    $check->bind_param('ss', $photo, $photo);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();
    if ((int)($result['references_count'] ?? 0) === 0) delete_catalog_photo($photo);
}

function read_brand_config(DatabaseConnection $db): array {
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key='brand_config' LIMIT 1");
    $stmt->execute();
    $setting = $stmt->get_result()->fetch_assoc();
    $value = (string)($setting['setting_value'] ?? '');
    if ($value === '') return [];
    $brand = json_decode($value, true);
    if (!is_array($brand)) throw new RuntimeException('La configuración de marca guardada no tiene un formato válido.');
    return $brand;
}

function write_brand_config(DatabaseConnection $db, array $brand): void {
    $value = json_encode($brand, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($value)) throw new RuntimeException('No se pudo codificar la configuración de marca.');
    $stmt = $db->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('brand_config',?)
        ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
    $stmt->bind_param('s', $value);
    $stmt->execute();
}

function save_brand_logo_file(array $file): string {
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        json_response(['error'=>'No se pudo recibir el logo. Selecciona la imagen e inténtalo nuevamente.'], 422);
    }
    if ((int)($file['size'] ?? 0) > 5 * 1024 * 1024) {
        json_response(['error'=>'El logo debe pesar 5 MB o menos.'], 422);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    if (!is_string($mime) || !isset($extensions[$mime])) {
        json_response(['error'=>'Usa un logo en formato PNG, JPG o WebP.'], 422);
    }
    $directory = __DIR__ . '/imagenes/brand';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        json_response(['error'=>'No se pudo preparar la carpeta de logos del servidor.'], 500);
    }
    if (!is_writable($directory)) {
        json_response(['error'=>'La carpeta imagenes/brand no tiene permisos de escritura.'], 500);
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        json_response(['error'=>'No se pudo guardar el logo en el servidor. Verifica los permisos de la carpeta.'], 500);
    }
    return 'imagenes/brand/' . $filename;
}

function save_brand_favicon_file(array $file): string {
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        json_response(['error'=>'No se pudo recibir el favicon. Selecciona un archivo e inténtalo nuevamente.'], 422);
    }
    if ((int)($file['size'] ?? 0) > 1024 * 1024) {
        json_response(['error'=>'El favicon debe pesar 1 MB o menos.'], 422);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/png'=>'png', 'image/x-icon'=>'ico', 'image/vnd.microsoft.icon'=>'ico'];
    if (!is_string($mime) || !isset($extensions[$mime])) {
        json_response(['error'=>'Usa un favicon en formato PNG o ICO.'], 422);
    }
    $directory = __DIR__ . '/imagenes/brand';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        json_response(['error'=>'No se pudo preparar la carpeta de marca del servidor.'], 500);
    }
    if (!is_writable($directory)) {
        json_response(['error'=>'La carpeta imagenes/brand no tiene permisos de escritura.'], 500);
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        json_response(['error'=>'No se pudo guardar el favicon en el servidor. Verifica los permisos de la carpeta.'], 500);
    }
    return 'imagenes/brand/' . $filename;
}

function delete_brand_logo(?string $logo): void {
    if (!$logo || !preg_match('~^imagenes/brand/[a-f0-9]{32}\.(png|jpg|webp)$~', $logo)) return;
    $path = __DIR__ . '/' . $logo;
    if (is_file($path) && !unlink($path)) error_log('MENU: no se pudo borrar el logo ' . $logo);
}

function delete_brand_favicon(?string $favicon): void {
    if (!$favicon || !preg_match('~^imagenes/brand/[a-f0-9]{32}\.(ico|png)$~', $favicon)) return;
    $path = __DIR__ . '/' . $favicon;
    if (is_file($path) && !unlink($path)) error_log('MENU: no se pudo borrar el favicon ' . $favicon);
}

try {
    $mysqli = db();
    ensure_api_schema_once($mysqli);

    if (in_array($action, ['backup_export','backup_export_sql','backup_restore'], true)) {
        platform_backup_handle($mysqli, (string)$action, (string)$method);
    }

    if ($action === 'login') {
        $email = trim((string)($body['email'] ?? ''));
        $password = (string)($body['password'] ?? '');
        $pin = trim((string)($body['pin'] ?? ''));
        $role = (string)($body['role'] ?? '');

        if ($email !== '') {
            $stmt = $mysqli->prepare('SELECT id,name,email,password_hash,must_change_password,must_change_pin,role,color,active FROM users WHERE LOWER(email)=LOWER(?) AND role="superadmin" AND active=1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if (!$user || !password_verify($password, $user['password_hash'])) json_response(['error'=>'Correo o contraseña incorrectos'],401);
        } else {
            if (!preg_match('/^\d{4,6}$/', $pin) || !in_array($role, ['waiter','admin'], true)) {
                json_response(['error'=>'PIN o perfil incorrecto'], 401);
            }
            $profileId = filter_var($body['profile_id'] ?? null, FILTER_VALIDATE_INT);
            $rateKey = $profileId && $profileId > 0
                ? 'profile:' . $profileId
                : 'pin:' . hash('sha256', $pin . '|' . $role);
            $now = time();
            $attempts = array_values(array_filter(
                $_SESSION['pin_attempts'][$rateKey] ?? [],
                static fn($at) => is_int($at) && $at > $now - 900
            ));
            if (count($attempts) >= 5) {
                json_response(['error'=>'Demasiados intentos. Espera 15 minutos e inténtalo de nuevo.'], 429);
            }
            if ($profileId && $profileId > 0) {
                $stmt = $mysqli->prepare('SELECT id,name,email,pin,must_change_pin,role,color,active FROM users WHERE id=? AND pin=? AND role=? AND active=1');
                $stmt->bind_param('iss', $profileId, $pin, $role);
            } else {
                $stmt = $mysqli->prepare('SELECT id,name,email,pin,must_change_pin,role,color,active FROM users WHERE pin=? AND role=? AND active=1');
                $stmt->bind_param('ss', $pin, $role);
            }
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
            if (!$user) {
                $attempts[] = $now;
                $_SESSION['pin_attempts'][$rateKey] = $attempts;
                json_response(['error'=>'PIN o perfil incorrecto'],401);
            }
            unset($_SESSION['pin_attempts'][$rateKey]);
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'=>(int)$user['id'], 'name'=>$user['name'], 'role'=>$user['role'], 'color'=>$user['color'],
            'must_change_pin'=>(bool)($user['must_change_pin'] ?? false),
        ];
        $_SESSION['must_change_password'] = (bool)($user['must_change_password'] ?? false);
        json_response([
            'user'=>$_SESSION['user'],
            'password_change_required'=>$_SESSION['must_change_password'],
            'pin_change_required'=>$_SESSION['user']['must_change_pin'],
        ]);
    }

    if ($action === 'superadmin_info') {
        $user = require_role(['superadmin']);
        $stmt = $mysqli->prepare('SELECT email FROM users WHERE id=? AND role="superadmin" LIMIT 1');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();
        if (!$account || !filter_var($account['email'], FILTER_VALIDATE_EMAIL)) {
            json_response(['error'=>'No se encontró un correo válido para esta cuenta superadministradora.'], 404);
        }
        json_response(['email'=>$account['email']]);
    }

    if ($action === 'reset_superadmin_password') {
        require_json_request();
        $user = require_role(['superadmin']);
        $stmt = $mysqli->prepare('SELECT email FROM users WHERE id=? AND role="superadmin" LIMIT 1');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();
        if (!$account || !filter_var($account['email'], FILTER_VALIDATE_EMAIL)) {
            json_response(['error'=>'No se encontró un correo válido para esta cuenta superadministradora.'], 404);
        }
        $temporaryPassword = bin2hex(random_bytes(16));
        $passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('UPDATE users SET password_hash=?,must_change_password=1 WHERE id=? AND role="superadmin"');
        $stmt->bind_param('si', $passwordHash, $user['id']);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            json_response(['error'=>'No se pudo restablecer la contraseña de esta cuenta.'], 500);
        }
        json_response([
            'ok'=>true,
            'email'=>$account['email'],
            'temporary_password'=>$temporaryPassword,
            'message'=>'La contraseña se mostrará una sola vez y deberá cambiarse al próximo ingreso.',
        ]);
    }

    if ($action === 'change_superadmin_password') {
        require_json_request();
        $user = require_role(['superadmin']);
        $password = (string)($body['password'] ?? '');
        if (strlen($password) < 12 || strlen($password) > 128) {
            json_response(['error'=>'La nueva contraseña debe tener entre 12 y 128 caracteres.'], 422);
        }
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare('UPDATE users SET password_hash=?,must_change_password=0 WHERE id=? AND role="superadmin"');
        $stmt->bind_param('si', $passwordHash, $user['id']);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) {
            json_response(['error'=>'No se pudo actualizar la contraseña.'], 500);
        }
        $_SESSION['must_change_password'] = false;
        json_response(['ok'=>true, 'user'=>$_SESSION['user']]);
    }

    if ($action === 'reset_platform_data') {
        require_json_request();
        $user = require_role(['superadmin']);
        if ((string)($body['confirmation'] ?? '') !== 'BORRAR TODO') {
            json_response(['error'=>'Escribe BORRAR TODO para confirmar.'], 422);
        }
        $mysqli->begin_transaction();
        try {
            $mysqli->query('DELETE FROM day_reports');
            $mysqli->query('DELETE FROM reservations');
            $mysqli->query('DELETE FROM table_orders');
            $mysqli->query('DELETE FROM events');
            $mysqli->query('DELETE FROM restaurant_tables');
            $mysqli->query('DELETE FROM dishes');
            $mysqli->query('DELETE FROM categories');
            $mysqli->query('DELETE FROM allergens');
            $deleteUsers = $mysqli->prepare('DELETE FROM users WHERE id<>?');
            $deleteUsers->bind_param('i', $user['id']);
            $deleteUsers->execute();
            $mysqli->query('DELETE FROM settings');
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        $uploads = clear_managed_uploads();
        json_response([
            'ok'=>true,
            'removed_uploads'=>$uploads['removed'],
            'warnings'=>$uploads['failed'] ? ['No se pudieron eliminar algunos archivos subidos.'] : [],
        ]);
    }

    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        json_response(['ok'=>true]);
    }

    if ($action === 'me') {
        $currentUser = $_SESSION['user'] ?? null;
        if (is_array($currentUser) && in_array($currentUser['role'] ?? '', ['admin','waiter'], true)) {
            $stmt = $mysqli->prepare('SELECT must_change_pin FROM users WHERE id=? AND role=? AND active=1 LIMIT 1');
            $stmt->bind_param('is', $currentUser['id'], $currentUser['role']);
            $stmt->execute();
            $account = $stmt->get_result()->fetch_assoc();
            if ($account) $currentUser['must_change_pin'] = (bool)$account['must_change_pin'];
        }
        json_response(['user'=>$currentUser]);
    }

    if ($action === 'staff_profiles') {
        $role = (string)($_GET['role'] ?? '');
        if ($role !== '' && !in_array($role, ['waiter','admin'], true)) {
            json_response(['error'=>'El perfil solicitado no es válido.'],422);
        }
        $profiles = [];
        if ($role === '') {
            $result = $mysqli->query("SELECT id,name,role,color,CHAR_LENGTH(pin) AS pin_length
                FROM users WHERE active=1 AND pin IS NOT NULL AND role IN ('waiter','admin')
                ORDER BY role,name");
        } else {
            $stmt = $mysqli->prepare('SELECT id,name,role,color,CHAR_LENGTH(pin) AS pin_length
                FROM users WHERE active=1 AND pin IS NOT NULL AND role=? ORDER BY name');
            $stmt->bind_param('s', $role);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        while ($row = $result->fetch_assoc()) {
            $row['id'] = (int)$row['id'];
            $row['pin_length'] = (int)$row['pin_length'];
            $profiles[] = $row;
        }
        json_response(['profiles'=>$profiles]);
    }

    if ($action === 'setting') {
        $key = (string)($body['key'] ?? '');
        if (!in_array($key, ['qr_root_url','qr_config','business_hours','brand_config','reservation_rules','palette_config','offer_campaigns'], true)) json_response(['error'=>'Configuración no disponible.'], 404);
        if ($key === 'offer_campaigns') require_role(['superadmin','admin','waiter']);
        $stmt = $mysqli->prepare('SELECT setting_value FROM settings WHERE setting_key=?');
        $stmt->bind_param('s', $key);
        $stmt->execute();
        $setting = $stmt->get_result()->fetch_assoc();
        $defaults = [
            'reservation_rules'=>'{"maxDays":2,"maxAdvanceMinutes":2880,"leadMin":15,"graceMin":30,"longStayMin":90}',
            'palette_config'=>'{"preset":"theme"}',
            'qr_config'=>'{"show":{"logo":true,"name":true,"tagline":false,"code":true,"zone":true,"text":true,"details":true},"text":"Escanea para ver la carta y pedir","details":"","colors":{"card":"#FFFFFF","qr":"#16343D","ink":"#16343D"}}',
            'offer_campaigns'=>'[]',
        ];
        json_response(['key'=>$key, 'value'=>$setting['setting_value'] ?? ($defaults[$key] ?? '')]);
    }

    if ($action === 'save_brand_logo') {
        require_role(['superadmin','admin']);
        $brand = read_brand_config($mysqli);
        $oldLogo = (string)($brand['logo'] ?? '');
        if (!empty($body['remove'])) {
            $brand['logo'] = '';
            write_brand_config($mysqli, $brand);
            delete_brand_logo($oldLogo);
            json_response(['ok'=>true, 'brand'=>$brand]);
        }
        $file = $_FILES['logo'] ?? null;
        if (!is_array($file)) json_response(['error'=>'Selecciona un logo antes de guardar.'], 422);
        $newLogo = save_brand_logo_file($file);
        $brand['logo'] = $newLogo;
        try {
            write_brand_config($mysqli, $brand);
        } catch (Throwable $e) {
            delete_brand_logo($newLogo);
            throw $e;
        }
        if ($oldLogo !== $newLogo) delete_brand_logo($oldLogo);
        json_response(['ok'=>true, 'brand'=>$brand]);
    }

    if ($action === 'save_brand_favicon') {
        require_role(['superadmin','admin']);
        $brand = read_brand_config($mysqli);
        $oldFavicon = (string)($brand['favicon'] ?? '');
        if (!empty($body['remove'])) {
            $brand['favicon'] = '';
            write_brand_config($mysqli, $brand);
            delete_brand_favicon($oldFavicon);
            json_response(['ok'=>true, 'brand'=>$brand]);
        }
        $file = $_FILES['favicon'] ?? null;
        if (!is_array($file)) json_response(['error'=>'Selecciona un favicon antes de guardar.'], 422);
        $newFavicon = save_brand_favicon_file($file);
        $brand['favicon'] = $newFavicon;
        try {
            write_brand_config($mysqli, $brand);
        } catch (Throwable $e) {
            delete_brand_favicon($newFavicon);
            throw $e;
        }
        if ($oldFavicon !== $newFavicon) delete_brand_favicon($oldFavicon);
        json_response(['ok'=>true, 'brand'=>$brand]);
    }

    if ($action === 'save_setting') {
        require_role(['superadmin','admin']);
        $key = (string)($body['key'] ?? '');
        $value = trim((string)($body['value'] ?? ''));
        if ($key === 'qr_root_url') {
            if (mb_strlen($value) > 500) {
                json_response(['error'=>'La URL de la carta no es válida.'], 422);
            }
            if ($value !== '') {
                $parts = parse_url($value);
                if (!is_array($parts) || !in_array(strtolower((string)($parts['scheme'] ?? '')), ['http','https'], true) ||
                    empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
                    json_response(['error'=>'Escribe una URL completa que empiece con http:// o https://.'], 422);
                }
            }
        } elseif ($key === 'business_hours') {
            $hours = json_decode($value, true);
            $validTime = static fn($time) => is_string($time) && preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time) === 1;
            if (!is_array($hours) || !array_key_exists('open', $hours) || !array_key_exists('close', $hours) ||
                !is_string($hours['open']) || ($hours['open'] !== '' && !$validTime($hours['open'])) ||
                !$validTime($hours['close'])) {
                json_response(['error'=>'Indica un horario válido para apertura y cierre.'], 422);
            }
            $value = json_encode(['open'=>$hours['open'], 'close'=>$hours['close']], JSON_UNESCAPED_SLASHES);
        } elseif ($key === 'reservation_rules') {
            $rules = json_decode($value, true);
            if (!is_array($rules) || !isset($rules['leadMin'], $rules['graceMin']) ||
                !is_numeric($rules['leadMin']) || !is_numeric($rules['graceMin'])) {
                json_response(['error'=>'La configuración de reservas no es válida.'], 422);
            }
            if (isset($rules['maxAdvanceMinutes']) && is_numeric($rules['maxAdvanceMinutes'])) {
                $maxAdvanceMinutes = (int)$rules['maxAdvanceMinutes'];
                if ((float)$rules['maxAdvanceMinutes'] !== (float)$maxAdvanceMinutes) {
                    json_response(['error'=>'El límite de anticipación debe ser un número entero de minutos.'], 422);
                }
            } elseif (isset($rules['maxDays']) && is_numeric($rules['maxDays'])) {
                $legacyDays = (int)$rules['maxDays'];
                if ((float)$rules['maxDays'] !== (float)$legacyDays || $legacyDays < 0 || $legacyDays > 30) {
                    json_response(['error'=>'Los días máximos deben estar entre 0 y 30.'], 422);
                }
                $maxAdvanceMinutes = max(60, $legacyDays * 1440);
            } else {
                json_response(['error'=>'Indica el límite máximo de anticipación de las reservas.'], 422);
            }
            $leadMin = (int)$rules['leadMin'];
            $graceMin = (int)$rules['graceMin'];
            $longStayMin = isset($rules['longStayMin']) && is_numeric($rules['longStayMin'])
                ? (int)$rules['longStayMin'] : 90;
            if ($maxAdvanceMinutes < 60 || $maxAdvanceMinutes > 43200 || $maxAdvanceMinutes % 60 !== 0 ||
                $leadMin < 5 || $leadMin > 120 || $leadMin % 5 !== 0 ||
                $graceMin < 5 || $graceMin > 120 || $graceMin % 5 !== 0 ||
                $longStayMin < 5 || $longStayMin > 720 || $longStayMin % 5 !== 0) {
                json_response(['error'=>'El límite debe estar entre 1 hora y 30 días; la anticipación, tolerancia y permanencia deben estar dentro de sus rangos configurables.'], 422);
            }
            $maxDays = (int)ceil($maxAdvanceMinutes / 1440);
            $value = json_encode([
                'maxDays'=>$maxDays,
                'maxAdvanceMinutes'=>$maxAdvanceMinutes,
                'leadMin'=>$leadMin,
                'graceMin'=>$graceMin,
                'longStayMin'=>$longStayMin,
            ], JSON_UNESCAPED_SLASHES);
        } elseif ($key === 'offer_campaigns') {
            $campaigns = json_decode($value, true);
            if (!is_array($campaigns) || count($campaigns) > 20) {
                json_response(['error'=>'Guarda un máximo de 20 sugerencias.'], 422);
            }
            $cleanCampaigns = [];
            $ids = [];
            foreach ($campaigns as $campaign) {
                if (!is_array($campaign)) json_response(['error'=>'Una sugerencia tiene un formato no válido.'], 422);
                $id = trim((string)($campaign['id'] ?? ''));
                $dishId = filter_var($campaign['dish_id'] ?? null, FILTER_VALIDATE_INT);
                $message = trim((string)($campaign['message'] ?? ''));
                if (!preg_match('/^[a-zA-Z0-9_-]{12,64}$/', $id) || in_array($id, $ids, true) ||
                    !$dishId || $dishId < 1 || $message === '' || mb_strlen($message) > 160) {
                    json_response(['error'=>'Revisa el identificador, plato y mensaje de cada sugerencia.'], 422);
                }
                $dishCheck = $mysqli->prepare('SELECT id FROM dishes WHERE id=? AND hidden=0 LIMIT 1');
                $dishCheck->bind_param('i', $dishId);
                $dishCheck->execute();
                if (!$dishCheck->get_result()->fetch_assoc()) {
                    json_response(['error'=>'Todas las sugerencias deben usar platos visibles de la carta.'], 422);
                }
                $ids[] = $id;
                $cleanCampaigns[] = ['id'=>$id, 'dish_id'=>$dishId, 'message'=>$message];
            }
            $value = json_encode($cleanCampaigns, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!is_string($value)) json_response(['error'=>'No se pudieron preparar las sugerencias para guardarlas.'], 422);
        } elseif ($key === 'palette_config') {
            $palette = json_decode($value, true);
            $hex = static fn($color) => is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1;
            if (!is_array($palette) || !is_string($palette['preset'] ?? null) || mb_strlen($palette['preset']) > 30) {
                json_response(['error'=>'La paleta seleccionada no es válida.'], 422);
            }
            if ($palette['preset'] === 'custom' &&
                (!$hex($palette['surface'] ?? null) || !$hex($palette['ink'] ?? null) || !$hex($palette['accent'] ?? null))) {
                json_response(['error'=>'Los tres colores personalizados deben ser códigos hexadecimales válidos.'], 422);
            }
            $value = json_encode($palette, JSON_UNESCAPED_SLASHES);
        } elseif ($key === 'qr_config') {
            $qr = json_decode($value, true);
            $showKeys = ['logo','name','tagline','code','zone','text','details'];
            $colorKeys = ['card','qr','ink'];
            $hex = static fn($color) => is_string($color) && preg_match('/^#[0-9a-fA-F]{6}$/', $color) === 1;
            if (!is_array($qr) || !is_array($qr['show'] ?? null) || !is_array($qr['colors'] ?? null) ||
                !is_string($qr['text'] ?? null) || mb_strlen($qr['text']) > 60 ||
                !is_string($qr['details'] ?? null) || mb_strlen($qr['details']) > 160) {
                json_response(['error'=>'La configuración de los códigos QR no es válida.'], 422);
            }
            $show = [];
            foreach ($showKeys as $showKey) {
                if (!is_bool($qr['show'][$showKey] ?? null)) {
                    json_response(['error'=>'Revisa las opciones de contenido de los códigos QR.'], 422);
                }
                $show[$showKey] = $qr['show'][$showKey];
            }
            $colors = [];
            foreach ($colorKeys as $colorKey) {
                if (!$hex($qr['colors'][$colorKey] ?? null)) {
                    json_response(['error'=>'Los colores de los códigos QR deben usar formato hexadecimal.'], 422);
                }
                $colors[$colorKey] = strtoupper($qr['colors'][$colorKey]);
            }
            $value = json_encode([
                'show'=>$show,
                'text'=>trim($qr['text']),
                'details'=>trim($qr['details']),
                'colors'=>$colors,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } elseif ($key === 'brand_config') {
            $requested = json_decode($value, true);
            if (!is_array($requested)) json_response(['error'=>'La configuración de marca no es válida.'], 422);
            $limits = [
                'name'=>40,
                'tagline'=>60,
                'welcomeMessage'=>60,
                'welcomeTitle'=>100,
                'welcomeDescription'=>240,
                'pairTitle'=>60,
                'pairDescription'=>160,
            ];
            $currentBrand = read_brand_config($mysqli);
            $brand = [
                'logo'=>(string)($currentBrand['logo'] ?? ''),
                'favicon'=>(string)($currentBrand['favicon'] ?? ''),
            ];
            foreach ($limits as $field => $limit) {
                $text = $requested[$field] ?? ($currentBrand[$field] ?? '');
                if (!is_string($text) || mb_strlen($text) > $limit) {
                    json_response(['error'=>'Revisa el texto de marca: uno de los campos supera su límite permitido.'], 422);
                }
                $brand[$field] = trim($text);
            }
            $value = json_encode($brand, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!is_string($value)) json_response(['error'=>'No se pudo preparar la configuración de marca.'], 422);
        } else {
            json_response(['error'=>'Configuración no disponible.'], 404);
        }
        $stmt = $mysqli->prepare('INSERT INTO settings (setting_key,setting_value) VALUES (?,?)
            ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        $stmt->bind_param('ss', $key, $value);
        $stmt->execute();
        json_response(['ok'=>true, 'key'=>$key, 'value'=>$value]);
    }

    if ($action === 'public') {
        $tableCode = strtoupper(trim((string)($body['table'] ?? '')));
        $settings = [];
        $result = $mysqli->query('SELECT setting_key,setting_value FROM settings');
        while ($row = $result->fetch_assoc()) {
            if ($row['setting_key'] !== 'offer_campaigns') $settings[$row['setting_key']] = $row['setting_value'];
        }
        json_response(array_merge(catalog_data($mysqli, false), ['settings'=>$settings,'table'=>$tableCode]));
    }

    if ($action === 'public_tables') {
        $tables = [];
        $result = $mysqli->query('SELECT code,zone,zone_letter FROM restaurant_tables WHERE active=1');
        while ($row = $result->fetch_assoc()) $tables[] = $row;
        usort($tables, static function (array $a, array $b): int {
            return strnatcasecmp($a['zone_letter'], $b['zone_letter']) ?: strnatcasecmp($a['code'], $b['code']);
        });
        json_response(['tables'=>$tables]);
    }

    if ($action === 'table_status') {
        $code = strtoupper(trim((string)($_GET['table'] ?? '')));
        if ($code === '') json_response(['error'=>'Selecciona una mesa válida.'], 422);
        $mysqli->begin_transaction();
        try {
            $stmt = $mysqli->prepare('SELECT id,status,guests,opened_at FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1 FOR UPDATE');
            $stmt->bind_param('s', $code);
            $stmt->execute();
            $table = $stmt->get_result()->fetch_assoc();
            if (!$table) {
                $mysqli->rollback();
                json_response(['error'=>'Mesa no encontrada.'], 404);
            }
            $hasCurrentReservation = table_has_current_reservation($mysqli, (int)$table['id']);
            $openedAt = database_iso_datetime($table['opened_at']);
            $hasActiveService = table_has_active_service($mysqli, $table);
            $lastActivity = $hasActiveService ? latest_table_activity($mysqli, (int)$table['id']) : null;
            $recentlyStarted = $hasActiveService && ($lastActivity['type'] ?? '') === 'start'
                && new DateTimeImmutable((string)$lastActivity['created_at'], new DateTimeZone('UTC'))
                    >= (new DateTimeImmutable('now', new DateTimeZone('UTC')))->modify('-2 minutes');
            if ($hasActiveService) {
                if ($lastActivity && $lastActivity['type'] === 'start') {
                    $openedAt = database_iso_datetime((string)$lastActivity['created_at']);
                }
            } else {
                $openedAt = null;
                if (!in_array((string)$table['status'], ['free','reserved'], true)) {
                    $stmt = $mysqli->prepare('UPDATE restaurant_tables SET status="free",guests=NULL,guest_name=NULL,opened_at=NULL,assigned_waiter_id=NULL WHERE id=?');
                    $stmt->bind_param('i', $table['id']);
                    $stmt->execute();
                }
            }
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response([
            'active'=>$hasActiveService,
            'reserved'=>$hasCurrentReservation,
            'guests'=>(int)($table['guests'] ?? 0),
            'opened_at'=>$openedAt,
            'recently_started'=>$recentlyStarted,
        ]);
    }

    if ($action === 'tables') {
        require_role(['superadmin','admin','waiter']);
        $tables = [];
        $result = $mysqli->query('SELECT t.*,u.name waiter_name,u.color waiter_color
            FROM restaurant_tables t LEFT JOIN users u ON u.id=t.assigned_waiter_id
            WHERE t.active=1 ORDER BY t.zone_letter,t.code');
        while ($row = $result->fetch_assoc()) $tables[] = $row;
        $layoutResult = $mysqli->query("SELECT setting_value FROM settings WHERE setting_key='table_layout' LIMIT 1");
        $layoutRow = $layoutResult->fetch_assoc();
        $layout = $layoutRow ? json_decode((string)$layoutRow['setting_value'], true) : null;
        if (!is_array($layout) || !is_array($layout['zones'] ?? null)) {
            $zones = [];
            foreach ($tables as $table) {
                $letter = (string)$table['zone_letter'];
                if (!isset($zones[$letter])) $zones[$letter] = ['letter'=>$letter, 'name'=>(string)$table['zone'], 'count'=>0];
                $zones[$letter]['count']++;
            }
            $layout = ['zones'=>array_values($zones)];
        }
        json_response(['tables'=>$tables, 'layout'=>$layout]);
    }

    if ($action === 'save_layout') {
        require_json_request();
        require_role(['superadmin','admin']);
        $zones = $body['zones'] ?? null;
        if (!is_array($zones) || !$zones) json_response(['error'=>'Agrega al menos una zona con mesas.'], 422);
        $normalised = [];
        $codes = [];
        $total = 0;
        $letters = [];
        foreach ($zones as $zone) {
            if (!is_array($zone)) json_response(['error'=>'Una de las zonas no tiene un formato válido.'], 422);
            $letter = strtoupper(trim((string)($zone['letter'] ?? '')));
            $name = trim((string)($zone['name'] ?? ''));
            $count = filter_var($zone['count'] ?? null, FILTER_VALIDATE_INT);
            if (!preg_match('/^[A-Z]{1,2}$/', $letter) || mb_strlen($name) > 100 ||
                $count === false || $count < 1 || $count > 60 || isset($letters[$letter])) {
                json_response(['error'=>'Revisa las letras, nombres y cantidades de las zonas. Cada zona necesita de 1 a 60 mesas.'], 422);
            }
            $letters[$letter] = true;
            $normalised[] = ['letter'=>$letter, 'name'=>$name, 'count'=>$count];
            for ($number = 1; $number <= $count; $number++) $codes[] = $letter . $number;
            $total += $count;
        }
        if ($total > 120) json_response(['error'=>'El plano puede tener hasta 120 mesas.'], 422);

        $requestedCodes = array_fill_keys($codes, true);
        $existing = $mysqli->query("SELECT code FROM restaurant_tables WHERE active=1 AND status<>'free'");
        $busy = [];
        while ($row = $existing->fetch_assoc()) {
            if (!isset($requestedCodes[$row['code']])) $busy[] = $row['code'];
        }
        if ($busy) json_response(['error'=>'No puedes quitar mesas con un servicio activo: ' . implode(', ', $busy) . '. Libéralas primero.'], 409);

        $layout = ['zones'=>$normalised];
        $value = json_encode($layout, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!is_string($value)) json_response(['error'=>'No se pudo preparar el plano de mesas.'], 422);
        $mysqli->begin_transaction();
        try {
            $mysqli->query('UPDATE restaurant_tables SET active=0 WHERE active=1');
            $saveTable = $mysqli->prepare('INSERT INTO restaurant_tables (code,zone,zone_letter,active) VALUES (?,?,?,1)
                ON DUPLICATE KEY UPDATE zone=VALUES(zone),zone_letter=VALUES(zone_letter),active=1');
            foreach ($normalised as $zone) {
                for ($number = 1; $number <= $zone['count']; $number++) {
                    $code = $zone['letter'] . $number;
                    $saveTable->bind_param('sss', $code, $zone['name'], $zone['letter']);
                    $saveTable->execute();
                }
            }
            $stmt = $mysqli->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('table_layout',?)
                ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
            $stmt->bind_param('s', $value);
            $stmt->execute();
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response(['ok'=>true, 'layout'=>$layout]);
    }

    if ($action === 'events') {
        $topic = trim((string)($_GET['topic'] ?? ''));
        if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/', $topic)) {
            json_response(['error'=>'Canal de eventos no válido.'], 422);
        }
        $after = max(0, (int)($_GET['after'] ?? 0));
        $since = max(0, (int)($_GET['since'] ?? (time() - 43200)));
        $isStaff = isset($_SESSION['user']);
        $tableCode = strtoupper(trim((string)($_GET['table'] ?? '')));
        $isStaffTopic = substr($topic, -7) === '-equipo' || substr($topic, -6) === '-pulso';
        if ($isStaff) {
            require_role(['superadmin','admin','waiter']);
        } elseif ($isStaffTopic) {
            json_response(['error'=>'Inicia sesión para consultar este canal.'], 401);
        } elseif ($tableCode !== '') {
            $tableCheck = $mysqli->prepare('SELECT id FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1');
            $tableCheck->bind_param('s', $tableCode);
            $tableCheck->execute();
            if (!$tableCheck->get_result()->fetch_assoc()) {
                json_response(['error'=>'Mesa no encontrada.'], 404);
            }
        }

        if ($isStaff) {
            $stmt = $mysqli->prepare('SELECT e.id,e.type,e.payload_json,e.created_at,t.code
                FROM events e LEFT JOIN restaurant_tables t ON t.id=e.table_id
                WHERE e.topic=? AND e.id>? AND e.created_at>=FROM_UNIXTIME(?)
                ORDER BY e.id ASC LIMIT 500');
            $stmt->bind_param('sii', $topic, $after, $since);
        } elseif ($tableCode !== '') {
            $stmt = $mysqli->prepare("SELECT e.id,e.type,e.payload_json,e.created_at,t.code
                FROM events e LEFT JOIN restaurant_tables t ON t.id=e.table_id
                WHERE e.topic=? AND e.id>? AND e.created_at>=FROM_UNIXTIME(?)
                    AND (t.code=? OR (e.table_id IS NULL AND e.type='palette'))
                ORDER BY e.id ASC LIMIT 500");
            $stmt->bind_param('siis', $topic, $after, $since, $tableCode);
        } else {
            $stmt = $mysqli->prepare("SELECT e.id,e.type,e.payload_json,e.created_at,t.code
                FROM events e LEFT JOIN restaurant_tables t ON t.id=e.table_id
                WHERE e.topic=? AND e.id>? AND e.created_at>=FROM_UNIXTIME(?)
                    AND e.table_id IS NULL AND e.type='palette'
                ORDER BY e.id ASC LIMIT 500");
            $stmt->bind_param('sii', $topic, $after, $since);
        }
        $stmt->execute();
        $rows = $stmt->get_result();
        $events = [];
        $latestId = $after;
        while ($row = $rows->fetch_assoc()) {
            $payload = json_decode((string)($row['payload_json'] ?? ''), true);
            if (!is_array($payload)) $payload = [];
            $payload['t'] = (string)$row['type'];
            if (!empty($row['code'])) $payload['table'] = (string)$row['code'];
            $payload['id'] = 'db-' . (int)$row['id'];
            $payload['at'] = database_iso_datetime((string)$row['created_at']);
            $events[] = $payload;
            $latestId = (int)$row['id'];
        }
        json_response(['ok'=>true,'events'=>$events,'latest_id'=>$latestId]);
    }

    if ($action === 'table_action') {
        require_json_request();
        $user = require_role(['superadmin','admin','waiter']);
        $code = strtoupper(trim((string)($body['code'] ?? '')));
        $kind = trim((string)($body['kind'] ?? ''));
        if (!in_array($kind, ['start','free','served','bill'], true)) {
            json_response(['error'=>'Acción de mesa no válida.'], 422);
        }
        $guests = max(1,min(20,(int)($body['guests'] ?? 1)));
        $name = trim((string)($body['name'] ?? ''));
        $topic = live_event_topic($body);
        $clientEventId = live_event_client_id($body);

        $mysqli->begin_transaction();
        try {
            $stmt = $mysqli->prepare('SELECT id,status,guests,opened_at FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1 FOR UPDATE');
            $stmt->bind_param('s', $code);
            $stmt->execute();
            $table = $stmt->get_result()->fetch_assoc();
            if (!$table) {
                $mysqli->rollback();
                json_response(['error'=>'Mesa no encontrada'], 404);
            }
            $existing = find_live_event($mysqli, $clientEventId);
            if ($existing) {
                $mysqli->commit();
                json_response(['ok'=>true,'event_id'=>(int)$existing['id']]);
            }
            if ($kind === 'start') {
                $hasCurrentReservation = table_has_current_reservation($mysqli, (int)$table['id']);
                $confirmedReservation = !empty($body['reserved']) &&
                    ($table['status'] === 'reserved' || $hasCurrentReservation);
                if (table_has_active_service($mysqli, $table)) {
                    $mysqli->rollback();
                    json_response(['error'=>'La mesa ya tiene un servicio activo.'], 409);
                }
                if ($hasCurrentReservation && !$confirmedReservation) {
                    $mysqli->rollback();
                    json_response(['error'=>'La mesa está reservada en este momento.'], 409);
                }
            }
            if ($kind === 'start') {
                $stmt = $mysqli->prepare('UPDATE restaurant_tables SET status="occupied",guests=?,guest_name=?,opened_at=NOW(),assigned_waiter_id=? WHERE id=?');
                $waiterId = $user['id']; $stmt->bind_param('issi',$guests,$name,$waiterId,$table['id']); $stmt->execute();
            } elseif ($kind === 'free') {
                $stmt = $mysqli->prepare('UPDATE restaurant_tables SET status="free",guests=NULL,guest_name=NULL,opened_at=NULL,assigned_waiter_id=NULL WHERE id=?');
                $stmt->bind_param('i',$table['id']); $stmt->execute();
            } elseif ($kind === 'served') {
                $stmt = $mysqli->prepare('UPDATE restaurant_tables SET status="occupied" WHERE id=?');
                $stmt->bind_param('i',$table['id']); $stmt->execute();
            } elseif ($kind === 'bill') {
                $stmt = $mysqli->prepare('UPDATE restaurant_tables SET status="bill" WHERE id=?');
                $stmt->bind_param('i',$table['id']); $stmt->execute();
            }
            $payload = [
                't'=>$kind,
                'table'=>$code,
                'guests'=>$guests,
                'name'=>$name,
                'waiter'=>(string)($body['waiter'] ?? ''),
                'reserved'=>!empty($body['reserved']),
                'rid'=>(string)($body['rid'] ?? ''),
            ];
            if ($kind === 'free') persist_reservation_event($mysqli, (int)$user['id'], (int)$table['id'], $payload, 'free');
            $eventId = save_live_event($mysqli, $topic, (int)$table['id'], (int)$user['id'], $kind, $payload, $clientEventId);
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response(['ok'=>true,'event_id'=>$eventId]);
    }

    if ($action === 'order') {
        require_json_request();
        $code = strtoupper(trim((string)($body['table'] ?? '')));
        $items = $body['items'] ?? [];
        $total = (int)($body['total'] ?? 0);
        $topic = live_event_topic($body);
        $clientEventId = live_event_client_id($body);
        if (!is_array($items) || !$items || count($items) > 100 || $total < 0 ||
            $code === '') {
            json_response(['error'=>'El pedido recibido no es válido.'], 422);
        }
        $stmt = $mysqli->prepare('SELECT id FROM restaurant_tables WHERE code=? AND active=1');
        $stmt->bind_param('s',$code); $stmt->execute();
        $table = $stmt->get_result()->fetch_assoc();
        if (!$table) json_response(['error'=>'Mesa no encontrada'],404);
        $itemsJson = json_encode($items, JSON_UNESCAPED_UNICODE);
        if (!is_string($itemsJson)) json_response(['error'=>'No se pudieron preparar los artículos del pedido.'], 422);
        $mysqli->begin_transaction();
        try {
            $tableId = (int)$table['id'];
            $lock = $mysqli->prepare('SELECT id,status FROM restaurant_tables WHERE id=? AND active=1 FOR UPDATE');
            $lock->bind_param('i', $tableId);
            $lock->execute();
            $lockedTable = $lock->get_result()->fetch_assoc();
            if (!$lockedTable || !table_has_active_service($mysqli, $lockedTable)) {
                $mysqli->rollback();
                json_response(['error'=>'El servicio de esta mesa ya no está activo. Pide al personal que lo inicie antes de enviar un pedido.'], 409);
            }
            $existing = find_live_event($mysqli, $clientEventId);
            if ($existing) {
                $saved = json_decode((string)$existing['payload_json'], true);
                $mysqli->commit();
                json_response(['ok'=>true,'order_id'=>(int)($saved['order_id'] ?? 0),'event_id'=>(int)$existing['id']]);
            }
            $pending = 'pending';
            $stmt = $mysqli->prepare('INSERT INTO table_orders (table_id,items_json,total_cents,status) VALUES (?,?,?,?)');
            $stmt->bind_param('isis', $tableId, $itemsJson, $total, $pending);
            $stmt->execute();
            $orderId = (int)$mysqli->insert_id;
            $stmt = $mysqli->prepare('UPDATE restaurant_tables SET status="new_order" WHERE id=?');
            $stmt->bind_param('i', $tableId);
            $stmt->execute();
            $payload = ['t'=>'order','table'=>$code,'items'=>$items,'total'=>$total,'order_id'=>$orderId];
            $eventId = save_live_event($mysqli, $topic, $tableId, null, 'order', $payload, $clientEventId);
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response(['ok'=>true,'order_id'=>$orderId,'event_id'=>$eventId]);
    }

    if ($action === 'cart') {
        require_json_request();
        $code = strtoupper(trim((string)($body['table'] ?? '')));
        $items = $body['items'] ?? [];
        $topic = live_event_topic($body);
        $clientEventId = live_event_client_id($body);
        if (!is_array($items) || count($items) > 100 || $code === '') {
            json_response(['error'=>'El pre-carrito recibido no es válido.'], 422);
        }
        $stmt = $mysqli->prepare('SELECT id FROM restaurant_tables WHERE code=? AND active=1');
        $stmt->bind_param('s',$code); $stmt->execute();
        $table = $stmt->get_result()->fetch_assoc();
        if (!$table) json_response(['error'=>'Mesa no encontrada'],404);
        $mysqli->begin_transaction();
        try {
            $tableId = (int)$table['id'];
            $lock = $mysqli->prepare('SELECT id,status FROM restaurant_tables WHERE id=? AND active=1 FOR UPDATE');
            $lock->bind_param('i', $tableId);
            $lock->execute();
            $lockedTable = $lock->get_result()->fetch_assoc();
            if (!$lockedTable || !table_has_active_service($mysqli, $lockedTable)) {
                $mysqli->rollback();
                json_response(['error'=>'El servicio de esta mesa ya no está activo.'], 409);
            }
            $existing = find_live_event($mysqli, $clientEventId);
            if ($existing) {
                $mysqli->commit();
                json_response(['ok'=>true,'event_id'=>(int)$existing['id']]);
            }
            $payload = ['t'=>'cart','table'=>$code,'items'=>$items];
            $eventId = save_live_event($mysqli, $topic, $tableId, null, 'cart', $payload, $clientEventId);
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response(['ok'=>true,'event_id'=>$eventId]);
    }

    if ($action === 'live_event') {
        require_json_request();
        $event = is_array($body['event'] ?? null) ? $body['event'] : [];
        $type = trim((string)($event['t'] ?? ''));
        $topic = live_event_topic($body);
        $clientEventId = live_event_client_id($body);
        $allowedTypes = ['start','call','promotion','assign','reserve','noshow','unreserve','reset','settings','resume','newday','hello','ping','bye','kick','palette'];
        if (!in_array($type, $allowedTypes, true)) {
            json_response(['error'=>'Tipo de evento no permitido.'], 422);
        }
        if ($type === 'start') {
            if (substr($topic, -7) === '-equipo' || substr($topic, -6) === '-pulso') {
                json_response(['error'=>'No se puede iniciar una mesa en un canal interno.'], 403);
            }
            $guestStart = !empty($event['guest_start']);
            $user = $guestStart ? null : require_role(['superadmin','admin','waiter']);
            if ($guestStart) {
                unset($event['guest_start'], $event['reserved'], $event['rid'], $event['waiter']);
            }
            $code = strtoupper(trim((string)($event['table'] ?? '')));
            $guests = max(1, min(20, (int)($event['guests'] ?? 1)));
            $name = $guestStart ? '' : trim((string)($event['name'] ?? ''));
            if ($code === '' || mb_strlen($name) > 100) {
                json_response(['error'=>'Los datos de la mesa no son válidos.'], 422);
            }
            $mysqli->begin_transaction();
            $tableStmt = $mysqli->prepare('SELECT id,status FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1 FOR UPDATE');
            $tableStmt->bind_param('s', $code);
            $tableStmt->execute();
            $table = $tableStmt->get_result()->fetch_assoc();
            if (!$table) {
                $mysqli->rollback();
                json_response(['error'=>'Mesa no encontrada.'], 404);
            }
            $existing = find_live_event($mysqli, $clientEventId);
            if ($existing) {
                $mysqli->commit();
                json_response(['ok'=>true,'event_id'=>(int)$existing['id'],'started'=>true]);
            }
            $hasCurrentReservation = table_has_current_reservation($mysqli, (int)$table['id']);
            $confirmedReservation = $user && !empty($event['reserved']) &&
                ($table['status'] === 'reserved' || $hasCurrentReservation);
            $hasActiveService = table_has_active_service($mysqli, $table);
            if ($hasActiveService) {
                if ($guestStart) {
                    $mysqli->commit();
                    json_response(['ok'=>true,'started'=>false]);
                }
                $mysqli->rollback();
                json_response(['error'=>'La mesa ya tiene un servicio activo.'], 409);
            }
            if ($hasCurrentReservation && !$confirmedReservation) {
                $mysqli->rollback();
                json_response(['error'=>'La mesa está reservada en este momento.'], 409);
            }
            $waiterId = $user ? (int)$user['id'] : null;
            $update = $mysqli->prepare('UPDATE restaurant_tables SET status="occupied",guests=?,guest_name=?,opened_at=NOW(),assigned_waiter_id=? WHERE id=?');
            $update->bind_param('isii', $guests, $name, $waiterId, $table['id']);
            $update->execute();
            $event['t'] = 'start';
            $event['table'] = $code;
            $event['guests'] = $guests;
            $event['name'] = $name;
            if ($user) $event['waiter'] = (string)($event['waiter'] ?? $user['id']);
            if (!empty($event['reserved'])) persist_reservation_event($mysqli, (int)($user['id'] ?? 0), (int)$table['id'], $event, 'start');
            $eventId = save_live_event($mysqli, $topic, (int)$table['id'], $user ? (int)$user['id'] : null, 'start', $event, $clientEventId);
            $mysqli->commit();
            json_response(['ok'=>true,'event_id'=>$eventId,'started'=>true]);
        }
        if ($type === 'call') {
            if (substr($topic, -7) === '-equipo' || substr($topic, -6) === '-pulso') {
                json_response(['error'=>'No se puede enviar este aviso a un canal interno.'], 403);
            }
            $reason = (string)($event['reason'] ?? '');
            $code = strtoupper(trim((string)($event['table'] ?? '')));
            if (!in_array($reason, ['mesero','cuenta'], true)) {
                json_response(['error'=>'Tipo de aviso no válido.'], 422);
            }
            $mysqli->begin_transaction();
            try {
                $tableStmt = $mysqli->prepare('SELECT id,status FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1 FOR UPDATE');
                $tableStmt->bind_param('s', $code);
                $tableStmt->execute();
                $table = $tableStmt->get_result()->fetch_assoc();
                if (!$table) {
                    $mysqli->rollback();
                    json_response(['error'=>'Mesa no encontrada.'], 404);
                }
                if (!table_has_active_service($mysqli, $table)) {
                    $mysqli->rollback();
                    json_response(['error'=>'El servicio de esta mesa ya no está activo.'], 409);
                }
                $existing = find_live_event($mysqli, $clientEventId);
                if ($existing) {
                    $mysqli->commit();
                    json_response(['ok'=>true,'event_id'=>(int)$existing['id']]);
                }
                $status = $reason === 'cuenta' ? 'bill' : 'waiter';
                $update = $mysqli->prepare('UPDATE restaurant_tables SET status=? WHERE id=?');
                $update->bind_param('si', $status, $table['id']);
                $update->execute();
                $event['table'] = $code;
                $event['t'] = 'call';
                $eventId = save_live_event($mysqli, $topic, (int)$table['id'], null, 'call', $event, $clientEventId);
                $mysqli->commit();
            } catch (Throwable $e) {
                $mysqli->rollback();
                throw $e;
            }
            json_response(['ok'=>true,'event_id'=>$eventId]);
        }

        if ($type === 'promotion') {
            if (substr($topic, -7) === '-equipo' || substr($topic, -6) === '-pulso') {
                json_response(['error'=>'No se pueden enviar sugerencias a un canal interno.'], 403);
            }
            $user = require_role(['superadmin','admin','waiter']);
            $campaignId = trim((string)($event['campaign_id'] ?? ''));
            $code = strtoupper(trim((string)($event['table'] ?? '')));
            if (!preg_match('/^[a-zA-Z0-9_-]{12,64}$/', $campaignId) || $code === '') {
                json_response(['error'=>'Selecciona una sugerencia y una mesa válidas.'], 422);
            }
            $campaignSetting = $mysqli->query("SELECT setting_value FROM settings WHERE setting_key='offer_campaigns' LIMIT 1")->fetch_assoc();
            $campaigns = json_decode((string)($campaignSetting['setting_value'] ?? '[]'), true);
            $campaign = null;
            if (is_array($campaigns)) {
                foreach ($campaigns as $savedCampaign) {
                    if (is_array($savedCampaign) && (string)($savedCampaign['id'] ?? '') === $campaignId) {
                        $campaign = $savedCampaign;
                        break;
                    }
                }
            }
            if (!$campaign) json_response(['error'=>'La sugerencia ya no está disponible. Recarga la ficha de la mesa.'], 409);
            $dishId = filter_var($campaign['dish_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$dishId || $dishId < 1) json_response(['error'=>'El plato de esta sugerencia ya no está disponible.'], 409);
            $dishStmt = $mysqli->prepare('SELECT id,name,description,price_cents,photo FROM dishes WHERE id=? AND hidden=0 LIMIT 1');
            $dishStmt->bind_param('i', $dishId);
            $dishStmt->execute();
            $dish = $dishStmt->get_result()->fetch_assoc();
            if (!$dish) json_response(['error'=>'El plato de esta sugerencia ya no está disponible en la carta.'], 409);

            $mysqli->begin_transaction();
            try {
                $tableStmt = $mysqli->prepare('SELECT id,status FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1 FOR UPDATE');
                $tableStmt->bind_param('s', $code);
                $tableStmt->execute();
                $table = $tableStmt->get_result()->fetch_assoc();
                if (!$table) {
                    $mysqli->rollback();
                    json_response(['error'=>'Mesa no encontrada.'], 404);
                }
                if (!table_has_active_service($mysqli, $table)) {
                    $mysqli->rollback();
                    json_response(['error'=>'Solo se pueden enviar sugerencias a una mesa con servicio activo.'], 409);
                }
                $existing = find_live_event($mysqli, $clientEventId);
                if ($existing) {
                    $mysqli->commit();
                    json_response(['ok'=>true,'event_id'=>(int)$existing['id']]);
                }
                $event = [
                    't'=>'promotion',
                    'table'=>$code,
                    'campaign_id'=>$campaignId,
                    'message'=>(string)($campaign['message'] ?? ''),
                    'dish'=>[
                        'id'=>(int)$dish['id'],
                        'name'=>(string)$dish['name'],
                        'description'=>(string)$dish['description'],
                        'price_cents'=>(int)$dish['price_cents'],
                        'photo'=>(string)$dish['photo'],
                    ],
                ];
                $eventId = save_live_event($mysqli, $topic, (int)$table['id'], (int)$user['id'], 'promotion', $event, $clientEventId);
                $mysqli->commit();
            } catch (Throwable $e) {
                $mysqli->rollback();
                throw $e;
            }
            json_response(['ok'=>true,'event_id'=>$eventId]);
        }

        $roles = in_array($type, ['hello','ping','bye','reserve','noshow','unreserve'], true)
            ? ['superadmin','admin','waiter']
            : (in_array($type, ['assign','kick'], true) ? ['superadmin','admin','waiter'] : ['superadmin','admin']);
        $user = require_role($roles);
        $existing = find_live_event($mysqli, $clientEventId);
        if ($existing) json_response(['ok'=>true,'event_id'=>(int)$existing['id']]);
        $tableId = null;
        $tableCode = strtoupper(trim((string)($event['table'] ?? '')));
        if ($tableCode !== '') {
            $tableStmt = $mysqli->prepare('SELECT id FROM restaurant_tables WHERE code=? AND active=1 LIMIT 1');
            $tableStmt->bind_param('s', $tableCode);
            $tableStmt->execute();
            $table = $tableStmt->get_result()->fetch_assoc();
            if (!$table) json_response(['error'=>'Mesa no encontrada.'], 404);
            $tableId = (int)$table['id'];
            $event['table'] = $tableCode;
        }
        $event['t'] = $type;
        if ($type === 'reset') {
            if (!is_array($event['summary'] ?? null)) {
                json_response(['error'=>'El cierre no incluye el resumen de la jornada. Vuelve a intentarlo.'], 422);
            }
            $mysqli->begin_transaction();
            try {
                save_day_report($mysqli, $event['summary'], (string)($event['at'] ?? gmdate(DATE_ATOM)));
                $mysqli->query('UPDATE restaurant_tables SET status="free",guests=NULL,guest_name=NULL,opened_at=NULL,assigned_waiter_id=NULL');
                $eventId = save_live_event($mysqli, $topic, null, (int)$user['id'], $type, $event, $clientEventId);
                $mysqli->commit();
            } catch (Throwable $e) {
                $mysqli->rollback();
                throw $e;
            }
        } else {
            if (in_array($type, ['reserve','noshow','unreserve','resume'], true)) {
                $mysqli->begin_transaction();
                try {
                    if (in_array($type, ['reserve','noshow','unreserve'], true)) {
                        persist_reservation_event($mysqli, (int)$user['id'], $tableId, $event, $type);
                    }
                    if ($type === 'resume' && !empty($event['resetAt'])) {
                        $resetAt = database_datetime((string)$event['resetAt']);
                        $stmt = $mysqli->prepare('DELETE FROM day_reports WHERE reset_at=?');
                        $stmt->bind_param('s', $resetAt);
                        $stmt->execute();
                    }
                    $eventId = save_live_event($mysqli, $topic, $tableId, (int)$user['id'], $type, $event, $clientEventId);
                    $mysqli->commit();
                } catch (Throwable $e) {
                    $mysqli->rollback();
                    throw $e;
                }
            } else {
                $eventId = save_live_event($mysqli, $topic, $tableId, (int)$user['id'], $type, $event, $clientEventId);
            }
        }
        json_response(['ok'=>true,'event_id'=>$eventId]);
    }

    if ($action === 'day_reports') {
        require_role(['superadmin','admin']);
        $topic = trim((string)($_GET['topic'] ?? ''));
        if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/', $topic)) json_response(['error'=>'Canal de operación no válido.'], 422);
        $days = [];
        $result = $mysqli->query('SELECT report_json FROM day_reports ORDER BY closed_at DESC LIMIT 120');
        while ($row = $result->fetch_assoc()) {
            $report = json_decode((string)$row['report_json'], true);
            if (is_array($report)) $days[] = $report;
        }
        $stmt = $mysqli->prepare("SELECT type,payload_json,created_at FROM events
            WHERE topic=? AND type IN ('reset','resume','newday') ORDER BY id DESC LIMIT 1");
        $stmt->bind_param('s', $topic);
        $stmt->execute();
        $control = $stmt->get_result()->fetch_assoc();
        $closed = null;
        if ($control && $control['type'] === 'reset') {
            $payload = json_decode((string)$control['payload_json'], true);
            $at = (string)($payload['at'] ?? database_iso_datetime((string)$control['created_at']));
            if (strtotime($at) >= time() - 43200) {
                $closed = [
                    'at'=>$at,
                    'summary'=>is_array($payload['summary'] ?? null) ? $payload['summary'] : null,
                ];
            }
        }
        json_response(['days'=>$days, 'closed'=>$closed]);
    }

    if ($action === 'presence_history') {
        require_role(['superadmin','admin']);
        $topic = trim((string)($_GET['topic'] ?? ''));
        if (!preg_match('/^[a-zA-Z0-9_-]{1,90}$/', $topic)) json_response(['error'=>'Canal de operación no válido.'], 422);
        $teamTopic = $topic . '-equipo';
        $pulseTopic = $topic . '-pulso';
        $history = [];
        $stmt = $mysqli->prepare("SELECT type,payload_json,created_at FROM events
            WHERE topic=? AND type IN ('hello','bye','kick') AND created_at>=DATE_SUB(NOW(),INTERVAL 30 DAY)
            ORDER BY id ASC");
        $stmt->bind_param('s', $teamTopic);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $payload = json_decode((string)$row['payload_json'], true);
            if (!is_array($payload)) continue;
            $payload['t'] = (string)$row['type'];
            $payload['at'] = database_iso_datetime((string)$row['created_at']);
            $history[] = $payload;
        }
        $stmt = $mysqli->prepare("SELECT user_id,MAX(created_at) AS last_at FROM events
            WHERE topic=? AND type='ping' AND user_id IS NOT NULL
                AND created_at>=DATE_SUB(NOW(),INTERVAL 30 DAY)
            GROUP BY user_id");
        $stmt->bind_param('s', $pulseTopic);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $history[] = [
                't'=>'ping',
                'waiter'=>(string)$row['user_id'],
                'at'=>database_iso_datetime((string)$row['last_at']),
            ];
        }
        usort($history, static fn(array $a, array $b): int => (strtotime((string)($a['at'] ?? '')) ?: 0) <=> (strtotime((string)($b['at'] ?? '')) ?: 0));
        json_response(['events'=>$history]);
    }

    if ($action === 'users') {
        $actor = require_role(['superadmin','admin']);
        $users = [];
        $where = $actor['role'] === 'superadmin' ? '' : " WHERE role<>'superadmin'";
        $result = $mysqli->query('SELECT id,name,email,role,color,active,CASE WHEN pin IS NOT NULL THEN 1 ELSE 0 END AS has_pin,created_at FROM users' . $where . ' ORDER BY role DESC,name');
        while ($row=$result->fetch_assoc()) $users[]=$row;
        json_response(['users'=>$users]);
    }

    if ($action === 'change_own_pin') {
        require_json_request();
        $user = require_role(['admin','waiter']);
        $oldPin = trim((string)($body['old_pin'] ?? ''));
        $newPin = trim((string)($body['new_pin'] ?? ''));
        if (!preg_match('/^\d{4,6}$/', $oldPin) || !preg_match('/^\d{4,6}$/', $newPin)) {
            json_response(['error'=>'El PIN actual y el nuevo deben tener de 4 a 6 dígitos.'],422);
        }
        if ($oldPin === $newPin) json_response(['error'=>'El nuevo PIN debe ser diferente al actual.'],422);

        $now = time();
        $rateKey = 'user:' . (int)$user['id'];
        $attempts = array_values(array_filter(
            $_SESSION['pin_change_attempts'][$rateKey] ?? [],
            static fn($at) => is_int($at) && $at > $now - 900
        ));
        if (count($attempts) >= 5) {
            json_response(['error'=>'Demasiados intentos. Espera 15 minutos e inténtalo de nuevo.'],429);
        }

        $lookup = $mysqli->prepare('SELECT pin FROM users WHERE id=? AND role=? AND active=1 LIMIT 1');
        $lookup->bind_param('is', $user['id'], $user['role']);
        $lookup->execute();
        $account = $lookup->get_result()->fetch_assoc();
        if (!$account || !hash_equals((string)$account['pin'], $oldPin)) {
            $attempts[] = $now;
            $_SESSION['pin_change_attempts'][$rateKey] = $attempts;
            json_response(['error'=>'El PIN actual no coincide.'],403);
        }
        unset($_SESSION['pin_change_attempts'][$rateKey]);

        $check = $mysqli->prepare('SELECT id FROM users WHERE pin=? AND id<>? LIMIT 1');
        $check->bind_param('si', $newPin, $user['id']);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            json_response(['error'=>'Ese PIN ya está asignado. Elige otro.'],409);
        }

        $update = $mysqli->prepare('UPDATE users SET pin=?,must_change_pin=0 WHERE id=? AND role=? AND pin=? AND active=1');
        $update->bind_param('siss', $newPin, $user['id'], $user['role'], $oldPin);
        $update->execute();
        if ($update->affected_rows !== 1) json_response(['error'=>'No se pudo cambiar el PIN. Vuelve a intentarlo.'],409);
        $_SESSION['user']['must_change_pin'] = false;
        json_response(['ok'=>true]);
    }

    if ($action === 'save_user') {
        require_role(['superadmin','admin']);
        $name = trim((string)($body['name'] ?? ''));
        $pin = trim((string)($body['pin'] ?? ''));
        $role = (string)($body['role'] ?? 'waiter');
        if ($role === 'mesero') $role = 'waiter';
        $color = (string)($body['color'] ?? '#2F6F8F');
        $active = (int)($body['active'] ?? 1) === 1 ? 1 : 0;
        if ($name === '' || !preg_match('/^\d{4,6}$/', $pin) || !in_array($role, ['waiter','admin'], true)) {
            json_response(['error'=>'Nombre, PIN de 4 a 6 dígitos y rol válido son obligatorios'],422);
        }
        $stmt = $mysqli->prepare('SELECT id,email,role FROM users WHERE pin=? LIMIT 1');
        $stmt->bind_param('s', $pin);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        if ($existing) json_response(['error'=>'Ese PIN ya está asignado. Elige otro.'],409);
        $stmt = $mysqli->prepare('INSERT INTO users (name,pin,role,color,active) VALUES (?,?,?,?,?)');
        $stmt->bind_param('ssssi', $name, $pin, $role, $color, $active);
        $stmt->execute();
        json_response(['ok'=>true]);
    }

    if ($action === 'superadmin_user_action') {
        require_json_request();
        $actor = require_role(['superadmin','admin']);
        $id = filter_var($body['id'] ?? null, FILTER_VALIDATE_INT);
        $operation = (string)($body['operation'] ?? '');
        if (!$id || $id < 1) json_response(['error'=>'Selecciona un usuario válido.'],422);
        $lookup = $mysqli->prepare('SELECT role FROM users WHERE id=? LIMIT 1');
        $lookup->bind_param('i', $id);
        $lookup->execute();
        $target = $lookup->get_result()->fetch_assoc();
        if (!$target) json_response(['error'=>'El usuario ya no existe.'],404);
        if ($target['role'] === 'superadmin') {
            json_response(['error'=>'La cuenta superadministradora no se puede cambiar desde el listado de usuarios.'],403);
        }
        if ($actor['role'] !== 'superadmin' && $operation !== 'reset_pin') {
            json_response(['error'=>'El administrador solo puede restablecer PIN de cuentas del equipo.'],403);
        }

        if ($operation === 'update') {
            $role = (string)($body['role'] ?? '');
            $active = filter_var($body['active'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if (!in_array($role, ['admin','waiter'], true) || $active === null) {
                json_response(['error'=>'Selecciona un permiso y estado válidos.'],422);
            }
            $activeValue = $active ? 1 : 0;
            $update = $mysqli->prepare('UPDATE users SET role=?,active=? WHERE id=? AND role<>"superadmin"');
            $update->bind_param('sii', $role, $activeValue, $id);
            $update->execute();
            json_response(['ok'=>true]);
        }

        if ($operation === 'reset_pin') {
            $pin = '';
            for ($attempt = 0; $attempt < 20; $attempt++) {
                $candidate = (string)random_int(100000, 999999);
                $check = $mysqli->prepare('SELECT id FROM users WHERE pin=? LIMIT 1');
                $check->bind_param('s', $candidate);
                $check->execute();
                if (!$check->get_result()->fetch_assoc()) {
                    $pin = $candidate;
                    break;
                }
            }
            if ($pin === '') json_response(['error'=>'No se pudo generar un PIN único. Inténtalo nuevamente.'],503);
            $update = $mysqli->prepare('UPDATE users SET pin=?,must_change_pin=1 WHERE id=? AND role<>"superadmin"');
            $update->bind_param('si', $pin, $id);
            $update->execute();
            if ($update->affected_rows !== 1) json_response(['error'=>'No se pudo cambiar el PIN.'],500);
            json_response(['ok'=>true,'temporary_pin'=>$pin]);
        }

        if ($operation === 'delete') {
            $delete = $mysqli->prepare('DELETE FROM users WHERE id=? AND role<>"superadmin"');
            $delete->bind_param('i', $id);
            $delete->execute();
            if ($delete->affected_rows !== 1) json_response(['error'=>'No se pudo eliminar este usuario.'],500);
            json_response(['ok'=>true]);
        }

        json_response(['error'=>'Acción de usuario no disponible.'],422);
    }

    if ($action === 'sync_users') {
        require_role(['superadmin']);
        $profiles = $body['users'] ?? null;
        if (!is_array($profiles)) json_response(['error'=>'La lista de perfiles no es válida'],422);
        $mysqli->begin_transaction();
        try {
            $mysqli->query("UPDATE users SET active=0 WHERE pin IS NOT NULL AND role IN ('waiter','admin')");
            foreach ($profiles as $profile) {
                if (!is_array($profile)) continue;
                $name = trim((string)($profile['name'] ?? ''));
                $pin = trim((string)($profile['pin'] ?? ''));
                $role = (string)($profile['role'] ?? 'waiter');
                if ($role === 'mesero') $role = 'waiter';
                $color = (string)($profile['color'] ?? '#2F6F8F');
                $active = ($profile['active'] ?? true) === false ? 0 : 1;
                if ($name === '' || !preg_match('/^\d{4,6}$/', $pin) || !in_array($role, ['waiter','admin'], true)) continue;
                $lookup = $mysqli->prepare('SELECT id,email,role FROM users WHERE pin=? LIMIT 1');
                $lookup->bind_param('s', $pin);
                $lookup->execute();
                $existing = $lookup->get_result()->fetch_assoc();
                if ($existing && $existing['email'] !== null && $existing['role'] === 'superadmin') {
                    throw new RuntimeException('El PIN de un perfil no puede reemplazar la cuenta superadministradora.');
                }
                if ($existing) {
                    $save = $mysqli->prepare('UPDATE users SET name=?,role=?,color=?,active=? WHERE id=?');
                    $save->bind_param('sssii', $name, $role, $color, $active, $existing['id']);
                } else {
                    $save = $mysqli->prepare('INSERT INTO users (name,pin,role,color,active) VALUES (?,?,?,?,?)');
                    $save->bind_param('ssssi', $name, $pin, $role, $color, $active);
                }
                $save->execute();
            }
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response(['ok'=>true]);
    }

    if ($action === 'save_category') {
        require_role(['superadmin','admin']);
        $id = (int)($body['id'] ?? 0);
        $name = trim((string)($body['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100) {
            json_response(['error'=>'Escribe un nombre de categoría de hasta 100 caracteres.'], 422);
        }

        $duplicate = $mysqli->prepare('SELECT id FROM categories WHERE active=1 AND name=? AND id<>? LIMIT 1');
        $duplicate->bind_param('si', $name, $id);
        $duplicate->execute();
        if ($duplicate->get_result()->fetch_assoc()) {
            json_response(['error'=>'Ya existe una categoría con ese nombre.'], 409);
        }

        if ($id > 0) {
            $find = $mysqli->prepare('SELECT id FROM categories WHERE id=? AND active=1 LIMIT 1');
            $find->bind_param('i', $id);
            $find->execute();
            if (!$find->get_result()->fetch_assoc()) json_response(['error'=>'La categoría ya no existe. Actualiza el catálogo.'], 404);
            $save = $mysqli->prepare('UPDATE categories SET name=? WHERE id=?');
            $save->bind_param('si', $name, $id);
            $save->execute();
        } else {
            $slug = mb_strtolower($name, 'UTF-8');
            $slug = strtr($slug, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
            $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
            $baseSlug = substr(trim($slug, '-'), 0, 40);
            if ($baseSlug === '') $baseSlug = 'categoria';
            $suffix = 1;
            do {
                $candidate = $suffix === 1 ? $baseSlug : substr($baseSlug, 0, 50 - strlen((string)$suffix) - 1) . '-' . $suffix;
                $check = $mysqli->prepare('SELECT id FROM categories WHERE slug=? LIMIT 1');
                $check->bind_param('s', $candidate);
                $check->execute();
                $exists = (bool)$check->get_result()->fetch_assoc();
                $suffix++;
            } while ($exists);

            $orderResult = $mysqli->query('SELECT COALESCE(MAX(sort_order),0)+1 AS next_order FROM categories');
            $sortOrder = (int)$orderResult->fetch_assoc()['next_order'];
            $save = $mysqli->prepare('INSERT INTO categories (slug,name,sort_order,active) VALUES (?,?,?,1)');
            $save->bind_param('ssi', $candidate, $name, $sortOrder);
            $save->execute();
            $id = (int)$mysqli->insert_id;
        }

        json_response(['ok'=>true,'id'=>$id,'categories'=>catalog_categories($mysqli)]);
    }

    if ($action === 'delete_category') {
        require_role(['superadmin','admin']);
        $id = (int)($body['id'] ?? 0);
        if ($id < 1) json_response(['error'=>'Selecciona una categoría válida.'], 422);
        $mysqli->begin_transaction();
        try {
            $find = $mysqli->prepare('SELECT id FROM categories WHERE id=? AND active=1 FOR UPDATE');
            $find->bind_param('i', $id);
            $find->execute();
            if (!$find->get_result()->fetch_assoc()) {
                $mysqli->rollback();
                json_response(['error'=>'La categoría ya no existe. Actualiza el catálogo.'], 404);
            }
            $usage = $mysqli->prepare('SELECT COUNT(*) AS total FROM dish_categories WHERE category_id=?');
            $usage->bind_param('i', $id);
            $usage->execute();
            $dishCount = (int)$usage->get_result()->fetch_assoc()['total'];
            if ($dishCount > 0) {
                $mysqli->rollback();
                json_response(['error'=>"No se puede eliminar: está asignada a $dishCount platos. Puedes editar su nombre o reasignar esos platos primero."], 409);
            }
            $delete = $mysqli->prepare('DELETE FROM categories WHERE id=? AND active=1');
            $delete->bind_param('i', $id);
            $delete->execute();
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            throw $e;
        }
        json_response(['ok'=>true,'id'=>$id]);
    }

    if ($action === 'dishes') {
        require_role(['superadmin','admin','waiter']);
        json_response(catalog_data($mysqli, true));
    }

    if ($action === 'save_dish') {
        require_role(['superadmin','admin']);
        $id = (int)($body['id'] ?? 0);
        $name = trim((string)($body['name'] ?? ''));
        $description = trim((string)($body['description'] ?? ''));
        $price = filter_var($body['price_cents'] ?? null, FILTER_VALIDATE_INT);
        $recommended = !empty($body['recommended']) ? 1 : 0;
        $hidden = !empty($body['hidden']) ? 1 : 0;
        $categories = $body['categories'] ?? [];
        $allergens = $body['allergens'] ?? [];
        $pairs = $body['pairs'] ?? [];
        $options = $body['options'] ?? [];
        $addons = $body['addons'] ?? [];
        if (is_string($categories)) $categories = json_decode($categories, true);
        if (is_string($allergens)) $allergens = json_decode($allergens, true);
        if (is_string($pairs)) $pairs = json_decode($pairs, true);
        if (is_string($options)) $options = json_decode($options, true);
        if (is_string($addons)) $addons = json_decode($addons, true);
        if ($name === '' || mb_strlen($name) > 160 || $price === false || $price < 0 ||
            !is_array($categories) || !is_array($allergens) || !is_array($pairs) || !is_array($options) || !is_array($addons)) {
            json_response(['error'=>'Revisa el nombre, precio, categorías, extras y opciones del plato.'], 422);
        }
        $categories = array_values(array_unique(array_filter(array_map('intval', $categories), static fn($value) => $value > 0)));
        $allergens = array_values(array_unique(array_filter(array_map('intval', $allergens), static fn($value) => $value > 0)));
        $pairs = array_values(array_unique(array_filter(array_map('intval', $pairs), static fn($value) => $value > 0 && $value !== $id)));
        if (!$categories) json_response(['error'=>'Selecciona al menos una categoría.'], 422);
        foreach (['categories'=>$categories, 'allergens'=>$allergens] as $table => $ids) {
            $allowedTable = $table === 'categories' ? 'categories' : 'allergens';
            foreach ($ids as $relatedId) {
                $check = $mysqli->prepare("SELECT id FROM $allowedTable WHERE id=? LIMIT 1");
                $check->bind_param('i', $relatedId);
                $check->execute();
                if (!$check->get_result()->fetch_assoc()) json_response(['error'=>'Una categoría o alérgeno seleccionado ya no existe. Actualiza el catálogo.'], 422);
            }
            foreach ($pairs as $pairId) {
                $check = $mysqli->prepare('SELECT id FROM dishes WHERE id=? LIMIT 1');
                $check->bind_param('i', $pairId);
                $check->execute();
                if (!$check->get_result()->fetch_assoc()) json_response(['error'=>'Uno de los platos relacionados ya no existe. Actualiza el catálogo.'], 422);
            }
        }
        $normaliseRows = static function (array $rows, string $kind): array {
            $clean = [];
            foreach ($rows as $row) {
                if (!is_array($row)) continue;
                $label = trim((string)($row['name'] ?? ''));
                if ($label === '') continue;
                $amount = filter_var($row['price_cents'] ?? 0, FILTER_VALIDATE_INT);
                if (mb_strlen($label) > 100 || $amount === false || $amount < 0) {
                    json_response(['error'=>'Revisa el nombre y el precio de cada extra u opción.'], 422);
                }
                $clean[] = ['name'=>$label, 'price_cents'=>$amount];
            }
            if ($kind === 'options' && count($clean) === 1) {
                json_response(['error'=>'Agrega al menos dos opciones de precio o elimina la opción única.'], 422);
            }
            return $clean;
        };
        $options = $normaliseRows($options, 'options');
        $addons = $normaliseRows($addons, 'addons');
        $oldPhoto = null;
        $oldPhotos = [];
        if ($id > 0) {
            $find = $mysqli->prepare('SELECT photo FROM dishes WHERE id=? LIMIT 1');
            $find->bind_param('i', $id);
            $find->execute();
            $current = $find->get_result()->fetch_assoc();
            if (!$current) json_response(['error'=>'El plato ya no existe. Actualiza el catálogo.'], 404);
            $oldPhoto = $current['photo'];
            if ($oldPhoto) $oldPhotos[] = $oldPhoto;
            $findPhotos = $mysqli->prepare('SELECT photo FROM dish_photos WHERE dish_id=? ORDER BY sort_order,photo');
            $findPhotos->bind_param('i', $id);
            $findPhotos->execute();
            $photoRows = $findPhotos->get_result();
            while ($row = $photoRows->fetch_assoc()) $oldPhotos[] = $row['photo'];
        }
        $oldPhotos = array_values(array_unique($oldPhotos));
        $galleryManaged = array_key_exists('keep_photos', $body) || array_key_exists('cover_photo', $body);
        $keepPhotos = $body['keep_photos'] ?? [];
        if (is_string($keepPhotos)) $keepPhotos = json_decode($keepPhotos, true);
        if (!is_array($keepPhotos)) json_response(['error'=>'No se pudo leer la lista de fotos del plato.'], 422);
        foreach ($keepPhotos as $path) {
            if (!is_string($path) || !in_array($path, $oldPhotos, true)) {
                json_response(['error'=>'Una de las fotos seleccionadas ya no pertenece a este plato. Actualiza el catálogo.'], 422);
            }
        }
        $keepPhotos = array_values(array_unique($keepPhotos));
        if (count($keepPhotos) > 5) json_response(['error'=>'Cada plato puede tener máximo 5 fotos.'], 422);
        $uploads = catalog_photo_uploads($_FILES['new_photos'] ?? []);
        $legacyUpload = $_FILES['photo'] ?? [];
        if (!$galleryManaged && (int)($legacyUpload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $uploads['legacy'] = $legacyUpload;
        }
        $uploads = array_filter($uploads, static fn($file) => (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
        if (count($keepPhotos) + count($uploads) > 5) {
            json_response(['error'=>'Cada plato puede tener máximo 5 fotos. Quita alguna antes de agregar más.'], 422);
        }
        $uploadBytes = array_sum(array_map(static fn($file) => (int)($file['size'] ?? 0), $uploads));
        if ($uploadBytes > 15 * 1024 * 1024) {
            json_response(['error'=>'El total de las fotos seleccionadas no puede superar 15 MB por carga.'], 422);
        }
        $coverChoice = trim((string)($body['cover_photo'] ?? ''));
        if (!$galleryManaged) {
            if (isset($uploads['legacy'])) {
                $coverChoice = 'upload:legacy';
            } elseif (!empty($body['remove_photo'])) {
                $keepPhotos = array_values(array_filter($oldPhotos, static fn($path) => $path !== $oldPhoto));
                $coverChoice = $keepPhotos[0] ?? '';
            } else {
                $coverChoice = $oldPhoto ?: ($oldPhotos[0] ?? '');
            }
        }
        foreach ($uploads as $key => $file) {
            if ($galleryManaged && !preg_match('/^\d+$/', (string)$key)) {
                json_response(['error'=>'No se pudo identificar una de las fotos nuevas.'], 422);
            }
            catalog_photo_extension($file);
        }
        $coverUploadKey = str_starts_with($coverChoice, 'upload:') ? substr($coverChoice, 7) : null;
        if ($coverUploadKey !== null && !array_key_exists($coverUploadKey, $uploads)) {
            json_response(['error'=>'Selecciona una de las fotos cargadas como portada.'], 422);
        }
        if ($coverUploadKey === null && $coverChoice !== '' && !in_array($coverChoice, $keepPhotos, true)) {
            json_response(['error'=>'La portada debe ser una de las fotos conservadas.'], 422);
        }
        if ($coverChoice === '' && ($keepPhotos || $uploads)) {
            json_response(['error'=>'Elige una foto de portada.'], 422);
        }
        if ($coverChoice === '') {
            json_response(['error'=>'Cada plato debe conservar al menos una foto.'], 422);
        }
        $createdPhotos = [];
        $uploadedPaths = [];
        foreach ($uploads as $key => $file) {
            $path = save_catalog_photo($file);
            if ($path !== null) {
                $uploadedPaths[(string)$key] = $path;
                $createdPhotos[] = $path;
            }
        }
        $photo = $coverUploadKey !== null ? ($uploadedPaths[$coverUploadKey] ?? null) : ($coverChoice !== '' ? $coverChoice : null);
        $candidatePhotos = array_values(array_unique(array_merge($keepPhotos, array_values($uploadedPaths))));
        $finalPhotos = $photo
            ? array_merge([$photo], array_values(array_filter($candidatePhotos, static fn($path) => $path !== $photo)))
            : [];
        if (count($finalPhotos) > 5) {
            foreach ($createdPhotos as $createdPhoto) delete_catalog_photo($createdPhoto);
            json_response(['error'=>'Cada plato puede tener máximo 5 fotos.'], 422);
        }
        try {
            $mysqli->begin_transaction();
            if ($id > 0) {
                $save = $mysqli->prepare('UPDATE dishes SET name=?,description=?,price_cents=?,photo=?,recommended=?,hidden=? WHERE id=?');
                $save->bind_param('ssisiii', $name, $description, $price, $photo, $recommended, $hidden, $id);
                $save->execute();
            } else {
                $save = $mysqli->prepare('INSERT INTO dishes (name,description,price_cents,photo,recommended,hidden,sort_order) VALUES (?,?,?,?,?,?,0)');
                $save->bind_param('ssisii', $name, $description, $price, $photo, $recommended, $hidden);
                $save->execute();
                $id = (int)$mysqli->insert_id;
            }
            $clearPhotos = $mysqli->prepare('DELETE FROM dish_photos WHERE dish_id=?');
            $clearPhotos->bind_param('i', $id);
            $clearPhotos->execute();
            if (count($finalPhotos) > 1) {
                $insertPhoto = $mysqli->prepare('INSERT INTO dish_photos (dish_id,photo,sort_order) VALUES (?,?,?)');
                foreach (array_slice($finalPhotos, 1) as $sortOrder => $extraPhoto) {
                    $insertPhoto->bind_param('isi', $id, $extraPhoto, $sortOrder);
                    $insertPhoto->execute();
                }
            }
            foreach (['dish_categories'=>'category_id', 'dish_allergens'=>'allergen_id'] as $table => $column) {
                $clear = $mysqli->prepare("DELETE FROM $table WHERE dish_id=?");
                $clear->bind_param('i', $id);
                $clear->execute();
                $related = $table === 'dish_categories' ? $categories : $allergens;
                $insert = $mysqli->prepare("INSERT INTO $table (dish_id,$column) VALUES (?,?)");
                foreach ($related as $relatedId) {
                    $insert->bind_param('ii', $id, $relatedId);
                    $insert->execute();
                }
            }
            foreach (['dish_options'=>$options, 'dish_addons'=>$addons] as $table => $rows) {
                $clear = $mysqli->prepare("DELETE FROM $table WHERE dish_id=?");
                $clear->bind_param('i', $id);
                $clear->execute();
                $insert = $mysqli->prepare("INSERT INTO $table (dish_id,name,price_cents,sort_order) VALUES (?,?,?,?)");
                foreach ($rows as $sortOrder => $row) {
                    $insert->bind_param('isii', $id, $row['name'], $row['price_cents'], $sortOrder);
                    $insert->execute();
                }
            }
            $clearPairs = $mysqli->prepare('DELETE FROM dish_pairs WHERE dish_id=?');
            $clearPairs->bind_param('i', $id);
            $clearPairs->execute();
            $savePair = $mysqli->prepare('INSERT INTO dish_pairs (dish_id,pair_dish_id) VALUES (?,?)');
            foreach ($pairs as $pairId) {
                if ($pairId === $id) continue;
                $savePair->bind_param('ii', $id, $pairId);
                $savePair->execute();
            }
            $mysqli->commit();
        } catch (Throwable $e) {
            $mysqli->rollback();
            foreach ($createdPhotos as $createdPhoto) delete_catalog_photo($createdPhoto);
            throw $e;
        }
        foreach ($oldPhotos as $oldPath) {
            if (!in_array($oldPath, $finalPhotos, true)) delete_catalog_photo_if_unused($mysqli, $oldPath);
        }
        json_response(['ok'=>true,'id'=>$id,'photo'=>$photo,'photos'=>$finalPhotos]);
    }

    if ($action === 'delete_dish') {
        require_role(['superadmin','admin']);
        $id = (int)($body['id'] ?? 0);
        if ($id < 1) json_response(['error'=>'Selecciona un plato válido.'], 422);
        $find = $mysqli->prepare('SELECT photo FROM dishes WHERE id=? LIMIT 1');
        $find->bind_param('i', $id);
        $find->execute();
        $dish = $find->get_result()->fetch_assoc();
        if (!$dish) json_response(['error'=>'El plato ya no existe.'], 404);
        $photos = $dish['photo'] ? [$dish['photo']] : [];
        $findPhotos = $mysqli->prepare('SELECT photo FROM dish_photos WHERE dish_id=?');
        $findPhotos->bind_param('i', $id);
        $findPhotos->execute();
        $photoRows = $findPhotos->get_result();
        while ($row = $photoRows->fetch_assoc()) $photos[] = $row['photo'];
        $delete = $mysqli->prepare('DELETE FROM dishes WHERE id=?');
        $delete->bind_param('i', $id);
        $delete->execute();
        foreach (array_unique($photos) as $path) delete_catalog_photo_if_unused($mysqli, $path);
        json_response(['ok'=>true]);
    }

    if ($action === 'allergens') {
        require_role(['superadmin','admin']);
        $allergens = [];
        $result = $mysqli->query('SELECT a.id,a.name,a.icon,a.description,COUNT(da.dish_id) AS dish_count
            FROM allergens a LEFT JOIN dish_allergens da ON da.allergen_id=a.id
            GROUP BY a.id,a.name,a.icon,a.description ORDER BY a.name,a.id');
        while ($row = $result->fetch_assoc()) {
            $row['id'] = (int)$row['id'];
            $row['dish_count'] = (int)$row['dish_count'];
            $allergens[] = $row;
        }
        json_response(['allergens'=>$allergens]);
    }

    if ($action === 'save_allergen') {
        require_json_request();
        require_role(['superadmin','admin']);
        $id = max(0, (int)($body['id'] ?? 0));
        $name = trim((string)($body['name'] ?? ''));
        $icon = trim((string)($body['icon'] ?? '●'));
        if ($name === '' || mb_strlen($name) > 100 || mb_strlen($icon) > 20) {
            json_response(['error'=>'El nombre es obligatorio (máximo 100 caracteres) y el ícono no puede superar 20 caracteres.'], 422);
        }
        $duplicate = $mysqli->prepare('SELECT id FROM allergens WHERE name=? AND id<>? LIMIT 1');
        $duplicate->bind_param('si', $name, $id);
        $duplicate->execute();
        if ($duplicate->get_result()->fetch_assoc()) json_response(['error'=>'Ya existe un alérgeno con ese nombre.'], 409);
        if ($id > 0) {
            $stmt = $mysqli->prepare('UPDATE allergens SET name=?,icon=? WHERE id=?');
            $stmt->bind_param('ssi', $name, $icon, $id);
            $stmt->execute();
            if ($stmt->affected_rows === 0) {
                $stmt = $mysqli->prepare('SELECT id FROM allergens WHERE id=? LIMIT 1');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                if (!$stmt->get_result()->fetch_assoc()) json_response(['error'=>'El alérgeno ya no existe. Actualiza la lista.'], 404);
            }
        } else {
            $stmt = $mysqli->prepare('INSERT INTO allergens (name,icon) VALUES (?,?)');
            $stmt->bind_param('ss', $name, $icon);
            $stmt->execute();
            $id = (int)$mysqli->insert_id;
        }
        json_response(['ok'=>true,'id'=>$id]);
    }

    if ($action === 'delete_allergen') {
        require_json_request();
        require_role(['superadmin','admin']);
        $id = (int)($body['id'] ?? 0);
        if ($id < 1) json_response(['error'=>'Selecciona un alérgeno válido.'], 422);
        $usage = $mysqli->prepare('SELECT COUNT(*) AS total FROM dish_allergens WHERE allergen_id=?');
        $usage->bind_param('i', $id);
        $usage->execute();
        $dishCount = (int)$usage->get_result()->fetch_assoc()['total'];
        if ($dishCount > 0) json_response(['error'=>"No se puede eliminar: está asignado a $dishCount platos. Edita esos platos primero."], 409);
        $stmt = $mysqli->prepare('DELETE FROM allergens WHERE id=?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows !== 1) json_response(['error'=>'El alérgeno ya no existe. Actualiza la lista.'], 404);
        json_response(['ok'=>true]);
    }

    if ($action === 'restore_allergens') {
        require_json_request();
        require_role(['superadmin','admin']);
        $defaults = [
            ['Gluten','🌾'],['Crustáceos','🦐'],['Moluscos','🐙'],['Pescado','🐟'],['Huevo','🥚'],
            ['Lácteos','🥛'],['Frutos secos','🌰'],['Cacahuate','🥜'],['Soya','🫘'],['Sésamo','⚪'],
            ['Apio','🥬'],['Mostaza','🟡'],['Sulfitos','🍷'],['Altramuces','🌼'],
        ];
        $find = $mysqli->prepare('SELECT id FROM allergens WHERE name=? LIMIT 1');
        $insert = $mysqli->prepare('INSERT INTO allergens (name,icon) VALUES (?,?)');
        foreach ($defaults as [$name, $icon]) {
            $find->bind_param('s', $name);
            $find->execute();
            if ($find->get_result()->fetch_assoc()) continue;
            $insert->bind_param('ss', $name, $icon);
            $insert->execute();
        }
        json_response(['ok'=>true]);
    }

    if ($action === 'reservations') {
        require_role(['superadmin','admin','waiter']);
        $reservations = [];
        $result = $mysqli->query('SELECT r.*,t.code table_code,u.name created_by_name FROM reservations r
            LEFT JOIN restaurant_tables t ON t.id=r.table_id LEFT JOIN users u ON u.id=r.created_by
            WHERE reservation_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            ORDER BY reservation_at');
        $statuses = ['pending'=>'pendiente','arrived'=>'llego','noshow'=>'noshow','cancelled'=>'cancelada'];
        while ($row = $result->fetch_assoc()) {
            $reservations[] = [
                'rid'=>(string)$row['public_key'],
                'table'=>(string)($row['table_code'] ?? ''),
                'name'=>(string)$row['guest_name'],
                'phone'=>(string)($row['phone'] ?? ''),
                'guests'=>(int)$row['guests'],
                'time'=>database_iso_datetime((string)$row['reservation_at']),
                'by'=>(string)($row['created_by'] ?? ''),
                'status'=>$statuses[$row['status']] ?? 'pendiente',
                'createdAt'=>database_iso_datetime((string)$row['created_at']),
                'updatedAt'=>database_iso_datetime((string)$row['updated_at']),
                'arrivedAt'=>database_iso_datetime($row['arrived_at'] ? (string)$row['arrived_at'] : null),
                'leftAt'=>database_iso_datetime($row['left_at'] ? (string)$row['left_at'] : null),
            ];
        }
        json_response(['reservations'=>$reservations]);
    }

    if ($action === 'save_reservation') {
        require_json_request();
        $user = require_role(['superadmin','admin','waiter']);
        $tableCode = strtoupper(trim((string)($body['table'] ?? '')));
        $stmt = $mysqli->prepare('SELECT id FROM restaurant_tables WHERE code=? AND active=1');
        $stmt->bind_param('s', $tableCode);
        $stmt->execute();
        $table = $stmt->get_result()->fetch_assoc();
        if (!$table) json_response(['error'=>'Mesa no encontrada.'], 404);
        $event = [
            'rid'=>(string)($body['rid'] ?? ''),
            'table'=>$tableCode,
            'name'=>(string)($body['name'] ?? ''),
            'phone'=>(string)($body['phone'] ?? ''),
            'guests'=>$body['guests'] ?? 2,
            'time'=>(string)($body['time'] ?? $body['reservation_at'] ?? ''),
        ];
        persist_reservation_event($mysqli, (int)$user['id'], (int)$table['id'], $event, 'reserve');
        $stmt = $mysqli->prepare('SELECT id FROM reservations WHERE public_key=? LIMIT 1');
        $stmt->bind_param('s', $event['rid']);
        $stmt->execute();
        $saved = $stmt->get_result()->fetch_assoc();
        json_response(['ok'=>true,'id'=>(int)($saved['id'] ?? 0),'rid'=>$event['rid']]);
    }

    json_response(['error'=>'Acción no encontrada'],404);
} catch (Throwable $e) {
    json_response(['error'=>'Error del servidor','detail'=>$e->getMessage()],500);
}
