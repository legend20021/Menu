<?php
declare(strict_types=1);

require __DIR__ . '/config.php';
$mysql = db();

$schemaFile = DB_DRIVER === 'pgsql' ? 'database.postgresql.sql' : 'database.sql';
$sql = file_get_contents(__DIR__ . '/' . $schemaFile);
if (!is_string($sql)) throw new RuntimeException('No se pudo leer el esquema ' . $schemaFile . '.');
foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
    if (stripos($statement, 'CREATE DATABASE') === 0 || stripos($statement, 'USE ') === 0) continue;
    $mysql->query($statement);
}

if (DB_DRIVER === 'pgsql') {
    $mysql->query('CREATE OR REPLACE FUNCTION mesa_dorada_touch_updated_at() RETURNS trigger
        LANGUAGE plpgsql AS $$ BEGIN NEW.updated_at = CURRENT_TIMESTAMP AT TIME ZONE \'UTC\'; RETURN NEW; END; $$');
    foreach (['dishes', 'reservations', 'settings'] as $table) {
        $mysql->query('DROP TRIGGER IF EXISTS ' . $table . '_touch_updated_at ON ' . $table);
        $mysql->query('CREATE TRIGGER ' . $table . '_touch_updated_at BEFORE UPDATE ON ' . $table . '
            FOR EACH ROW EXECUTE FUNCTION mesa_dorada_touch_updated_at()');
    }
}

$hiddenColumn = $mysql->query("SHOW COLUMNS FROM dishes LIKE 'hidden'");
if ($hiddenColumn->num_rows === 0) {
    $mysql->query('ALTER TABLE dishes ADD hidden TINYINT(1) NOT NULL DEFAULT 0 AFTER recommended');
}
$passwordChangeColumn = $mysql->query("SHOW COLUMNS FROM users LIKE 'must_change_password'");
if ($passwordChangeColumn->num_rows === 0) {
    $mysql->query('ALTER TABLE users ADD must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER password_hash');
}

$check = $mysql->prepare('SELECT id FROM users WHERE LOWER(email) = LOWER(?)');
$email = SUPERADMIN_EMAIL;
$check->bind_param('s', $email);
$check->execute();
if (!$check->get_result()->fetch_assoc()) {
    if (SUPERADMIN_PASSWORD === '') {
        throw new RuntimeException('Configura SUPERADMIN_PASSWORD en config.local.php antes de crear el superadministrador.');
    }
    $hash = password_hash(SUPERADMIN_PASSWORD, PASSWORD_DEFAULT);
    $stmt = $mysql->prepare('INSERT INTO users (name,email,password_hash,role,color,active) VALUES (?,?,?,?,?,1)');
    $name = 'Jonathan';
    $role = 'superadmin';
    $color = '#16343D';
    $stmt->bind_param('sssss', $name, $email, $hash, $role, $color);
    $stmt->execute();
}

$categories = [
    ['sug','Sugerencias',1], ['entradas','Entradas',2], ['ceviches','Ceviches',3],
    ['mar','Del mar',4], ['carnes','Carnes',5], ['bebidas','Bebidas',6], ['vinos','Vinos',7]
];
$categoryIds = [];
foreach ($categories as [$slug,$name,$order]) {
    $stmt = $mysql->prepare('INSERT IGNORE INTO categories (slug,name,sort_order) VALUES (?,?,?)');
    $stmt->bind_param('ssi', $slug, $name, $order);
    $stmt->execute();
    $res = $mysql->query("SELECT id FROM categories WHERE slug = '" . $mysql->real_escape_string($slug) . "'");
    $categoryIds[$slug] = (int)$res->fetch_assoc()['id'];
}

$dishes = [
    ['Pulpo a la parrilla','Pulpo tierno al carbón con pimentón ahumado.',48000,'mar-pulpo-parrilla.jpg',1,['sug','mar']],
    ['Pesca del día entera','Pescado entero con limón, hierbas y vegetales.',52000,'mar-pesca-del-dia.jpg',1,['sug','mar']],
    ['Mezze mediterráneo','Selección de hummus, aceitunas y pan.',26000,'mar-mezze.jpg',0,['entradas']],
    ['Ensalada griega','Tomate, pepino, aceitunas y queso.',22000,'mar-ensalada-griega.jpg',0,['entradas']],
    ['Camarones al ajillo','Camarones en aceite de ajo y guindilla.',32000,'mar-camarones-ajillo.jpg',1,['entradas','sug']],
    ['Ceviche de la bahía','Pescado fresco, leche de tigre y cilantro.',29000,'mar-ceviche.jpg',0,['ceviches']],
    ['Crudo de callo de hacha','Callo de hacha, cítricos y chile seco.',34000,'mar-crudo-callo.jpg',1,['ceviches']],
    ['Paella marinera','Arroz, mariscos y azafrán.',68000,'mar-paella-marinera.jpg',1,['mar']],
    ['Rib eye al carbón','Corte Rib eye terminado a las brasas.',62000,'mar-rib-eye.jpg',0,['carnes']],
    ['Chuletas de cordero','Cordero al carbón con hierbas.',58000,'mar-cordero.jpg',0,['carnes']],
    ['Limonada de hierbabuena','Refrescante limonada con hierbabuena.',7500,'mar-limonada.jpg',0,['bebidas']],
    ['Spritz mediterráneo','Aperitivo cítrico mediterráneo.',16000,'mar-spritz.jpg',0,['bebidas']],
    ['Vino blanco de la casa','Blanco fresco y mineral.',14000,'mar-vino-blanco.jpg',0,['vinos']],
    ['Vino tinto de la casa','Tinto de cuerpo medio.',15000,'mar-vino-tinto.jpg',0,['vinos']]
];

$count = (int)$mysql->query('SELECT COUNT(*) AS c FROM dishes')->fetch_assoc()['c'];
if ($count === 0) {
    foreach ($dishes as $i => [$name,$desc,$price,$photo,$recommended,$cats]) {
        $stmt = $mysql->prepare('INSERT INTO dishes (name,description,price_cents,photo,recommended,sort_order) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param('ssisii', $name, $desc, $price, $photo, $recommended, $i);
        $stmt->execute();
        $dishId = $mysql->insert_id;
        foreach ($cats as $slug) {
            $stmt2 = $mysql->prepare('INSERT INTO dish_categories (dish_id,category_id) VALUES (?,?)');
            $catId = $categoryIds[$slug];
            $stmt2->bind_param('ii', $dishId, $catId);
            $stmt2->execute();
        }
    }
}

$photoLocations = [
    'mar-camarones-ajillo.jpg'=>'imagenes/platos/mariscos/mar-camarones-ajillo.jpg',
    'mar-ceviche.jpg'=>'imagenes/platos/ceviches/mar-ceviche.jpg',
    'mar-cordero.jpg'=>'imagenes/platos/carnes/mar-cordero.jpg',
    'mar-crudo-callo.jpg'=>'imagenes/platos/ceviches/mar-crudo-callo.jpg',
    'mar-ensalada-griega.jpg'=>'imagenes/platos/entradas/mar-ensalada-griega.jpg',
    'mar-limonada.jpg'=>'imagenes/platos/bebidas/mar-limonada.jpg',
    'mar-mezze.jpg'=>'imagenes/platos/entradas/mar-mezze.jpg',
    'mar-paella-marinera.jpg'=>'imagenes/platos/mariscos/mar-paella-marinera.jpg',
    'mar-pesca-del-dia.jpg'=>'imagenes/platos/mariscos/mar-pesca-del-dia.jpg',
    'mar-pulpo-parrilla.jpg'=>'imagenes/platos/mariscos/mar-pulpo-parrilla.jpg',
    'mar-rib-eye.jpg'=>'imagenes/platos/carnes/mar-rib-eye.jpg',
    'mar-spritz.jpg'=>'imagenes/platos/bebidas/mar-spritz.jpg',
    'mar-terraza-la-paz.jpg'=>'imagenes/restaurante/mar-terraza-la-paz.jpg',
    'mar-vino-blanco.jpg'=>'imagenes/platos/vinos/mar-vino-blanco.jpg',
    'mar-vino-tinto.jpg'=>'imagenes/platos/vinos/mar-vino-tinto.jpg'
];
$photoStmt = $mysql->prepare('UPDATE dishes SET photo=? WHERE id=?');
$result = $mysql->query('SELECT id,photo FROM dishes WHERE photo IS NOT NULL');
while ($row = $result->fetch_assoc()) {
    $currentPhoto = basename((string)$row['photo']);
    if (!isset($photoLocations[$currentPhoto])) continue;
    $photoPath = $photoLocations[$currentPhoto];
    $dishId = (int)$row['id'];
    $photoStmt->bind_param('si', $photoPath, $dishId);
    $photoStmt->execute();
}

$allergens = [
    ['Gluten','🌾'], ['Crustáceos','🦐'], ['Moluscos','🐙'], ['Pescado','🐟'],
    ['Huevo','🥚'], ['Lácteos','🥛'], ['Frutos secos','🌰'], ['Cacahuate','🥜'],
    ['Soya','🫘'], ['Sésamo','⚪'], ['Apio','🥬'], ['Mostaza','🟡'],
    ['Sulfitos','🍷'], ['Altramuces','🌼']
];
$allergenIds = [];
foreach ($allergens as [$name,$icon]) {
    $stmt = $mysql->prepare('SELECT id FROM allergens WHERE name=? LIMIT 1');
    $stmt->bind_param('s', $name);
    $stmt->execute();
    $allergen = $stmt->get_result()->fetch_assoc();
    if (!$allergen) {
        $stmt = $mysql->prepare('INSERT INTO allergens (name,icon) VALUES (?,?)');
        $stmt->bind_param('ss', $name, $icon);
        $stmt->execute();
        $allergenIds[$name] = $mysql->insert_id;
    } else {
        $allergenIds[$name] = (int)$allergen['id'];
    }
}

$dishIds = [];
$result = $mysql->query('SELECT id,name FROM dishes');
while ($row = $result->fetch_assoc()) $dishIds[$row['name']] = (int)$row['id'];

$dishAllergens = [
    'Pulpo a la parrilla' => ['Moluscos'],
    'Pesca del día entera' => ['Pescado'],
    'Mezze mediterráneo' => ['Gluten','Sésamo'],
    'Ensalada griega' => ['Lácteos'],
    'Camarones al ajillo' => ['Crustáceos','Gluten'],
    'Ceviche de la bahía' => ['Pescado'],
    'Crudo de callo de hacha' => ['Moluscos'],
    'Paella marinera' => ['Crustáceos','Moluscos','Pescado'],
    'Chuletas de cordero' => ['Lácteos'],
    'Spritz mediterráneo' => ['Sulfitos'],
    'Vino blanco de la casa' => ['Sulfitos'],
    'Vino tinto de la casa' => ['Sulfitos']
];
foreach ($dishAllergens as $dishName => $names) {
    if (!isset($dishIds[$dishName])) continue;
    foreach ($names as $name) {
        if (!isset($allergenIds[$name])) continue;
        $stmt = $mysql->prepare('INSERT IGNORE INTO dish_allergens (dish_id,allergen_id) VALUES (?,?)');
        $stmt->bind_param('ii', $dishIds[$dishName], $allergenIds[$name]);
        $stmt->execute();
    }
}

$options = [
    'Rib eye al carbón' => [['Término medio',62000],['Tres cuartos',62000],['Bien cocido',62000]],
    'Limonada de hierbabuena' => [['Vaso',7500],['Jarra',22000]],
    'Vino blanco de la casa' => [['Copa',14000],['Botella',62000]],
    'Vino tinto de la casa' => [['Copa',15000],['Botella',68000]]
];
foreach ($options as $dishName => $items) {
    if (!isset($dishIds[$dishName])) continue;
    foreach ($items as $order => [$name,$price]) {
        $stmt = $mysql->prepare('SELECT id FROM dish_options WHERE dish_id=? AND name=? LIMIT 1');
        $stmt->bind_param('is', $dishIds[$dishName], $name);
        $stmt->execute();
        if (!$stmt->get_result()->fetch_assoc()) {
            $stmt = $mysql->prepare('INSERT INTO dish_options (dish_id,name,price_cents,sort_order) VALUES (?,?,?,?)');
            $stmt->bind_param('isii', $dishIds[$dishName], $name, $price, $order);
            $stmt->execute();
        }
    }
}

$addons = [
    'Pesca del día entera' => ['Salsa verde','Mantequilla de limón','Alcaparras fritas'],
    'Mezze mediterráneo' => ['Pan pita extra','Aceite de oliva extra','Zaatar'],
    'Ensalada griega' => ['Vinagreta de limón','Vinagreta balsámica','Feta extra'],
    'Camarones al ajillo' => ['Pan extra','Más picante','Limón'],
    'Ceviche de la bahía' => ['Aguacate extra','Chile serrano','Tostadas extra'],
    'Crudo de callo de hacha' => ['Aguacate','Chile serrano','Pepino'],
    'Paella marinera' => ['Alioli','Limón extra'],
    'Rib eye al carbón' => ['Chimichurri','Salsa de pimienta','Ajo rostizado'],
    'Chuletas de cordero' => ['Salsa de yogur y menta','Chimichurri'],
    'Limonada de hierbabuena' => ['Sin azúcar','Con agua mineral'],
    'Pulpo a la parrilla' => ['Alioli de ajo','Chimichurri','Limón asado','Aceite de chile de árbol']
];
foreach ($addons as $dishName => $names) {
    if (!isset($dishIds[$dishName])) continue;
    foreach ($names as $order => $name) {
        $stmt = $mysql->prepare('INSERT IGNORE INTO dish_addons (dish_id,name,price_cents,sort_order) VALUES (?,?,0,?)');
        $stmt->bind_param('isi', $dishIds[$dishName], $name, $order);
        $stmt->execute();
    }
}

$pairs = [
    'Pulpo a la parrilla'=>['Vino tinto de la casa','Vino blanco de la casa'],
    'Pesca del día entera'=>['Vino blanco de la casa','Camarones al ajillo'],
    'Mezze mediterráneo'=>['Spritz mediterráneo','Limonada de hierbabuena'],
    'Ensalada griega'=>['Vino blanco de la casa','Limonada de hierbabuena'],
    'Camarones al ajillo'=>['Vino blanco de la casa','Spritz mediterráneo'],
    'Ceviche de la bahía'=>['Vino blanco de la casa','Limonada de hierbabuena'],
    'Crudo de callo de hacha'=>['Vino blanco de la casa','Spritz mediterráneo'],
    'Paella marinera'=>['Vino blanco de la casa','Spritz mediterráneo'],
    'Rib eye al carbón'=>['Vino tinto de la casa','Limonada de hierbabuena'],
    'Chuletas de cordero'=>['Vino tinto de la casa','Limonada de hierbabuena'],
    'Limonada de hierbabuena'=>['Ceviche de la bahía','Mezze mediterráneo'],
    'Spritz mediterráneo'=>['Mezze mediterráneo','Pulpo a la parrilla'],
    'Vino blanco de la casa'=>['Ceviche de la bahía','Paella marinera'],
    'Vino tinto de la casa'=>['Rib eye al carbón','Pulpo a la parrilla']
];
foreach ($pairs as $dishName => $pairNames) {
    if (!isset($dishIds[$dishName])) continue;
    foreach ($pairNames as $pairName) {
        if (!isset($dishIds[$pairName]) || $dishIds[$dishName] === $dishIds[$pairName]) continue;
        $stmt = $mysql->prepare('INSERT IGNORE INTO dish_pairs (dish_id,pair_dish_id) VALUES (?,?)');
        $stmt->bind_param('ii', $dishIds[$dishName], $dishIds[$pairName]);
        $stmt->execute();
    }
}

$plan = [
    ['A','Terraza',3], ['B','Salón',2], ['C','Barra',2]
];
foreach ($plan as [$letter,$zone,$total]) {
    for ($n=1; $n <= $total; $n++) {
        $code = $letter . $n;
        $stmt = $mysql->prepare('INSERT IGNORE INTO restaurant_tables (code,zone,zone_letter) VALUES (?,?,?)');
        $stmt->bind_param('sss', $code, $zone, $letter);
        $stmt->execute();
    }
}

$seedDemoUsers = getenv('MD_SEED_DEMO_USERS') === '1';
if ($seedDemoUsers) {
    $waiters = [
        ['Carlos','2468','#E2582B'], ['Lucía','1357','#2F6F8F'],
        ['Mateo','8024','#8A5A12'], ['Valentina','5791','#7A3B5C']
    ];
    foreach ($waiters as [$name,$pin,$color]) {
        $stmt = $mysql->prepare('INSERT IGNORE INTO users (name,pin,role,color,active) VALUES (?,?,"waiter",?,1)');
        $stmt->bind_param('sss', $name, $pin, $color);
        $stmt->execute();
    }

    $admin = $mysql->prepare('INSERT IGNORE INTO users (name,pin,role,color,active) VALUES ("Administrador","9090","admin","#16343D",1)');
    $admin->execute();
}

$settings = [
    'restaurant_name' => 'Mesa Dorada',
    'restaurant_tagline' => 'Cocina del mar · La Paz',
    'theme_accent' => '#E2582B'
];
foreach ($settings as $key => $value) {
    $stmt = $mysql->prepare('INSERT INTO settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    $stmt->bind_param('ss', $key, $value);
    $stmt->execute();
}

echo "Instalación completada. Superadministrador: Jonathan2014@gmail.com";
