CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NULL,
  pin VARCHAR(6) NULL,
  password_hash VARCHAR(255) NULL,
  must_change_password TINYINT(1) NOT NULL DEFAULT 0,
  must_change_pin TINYINT(1) NOT NULL DEFAULT 0,
  role ENUM('superadmin','admin','waiter') NOT NULL DEFAULT 'waiter',
  color VARCHAR(7) NOT NULL DEFAULT '#2F6F8F',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_pin (pin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dishes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  description TEXT,
  price_cents INT UNSIGNED NOT NULL,
  photo VARCHAR(255) NULL,
  recommended TINYINT(1) NOT NULL DEFAULT 0,
  hidden TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dish_photos (
  dish_id INT UNSIGNED NOT NULL,
  photo VARCHAR(255) NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (dish_id, photo),
  KEY idx_dish_photos_order (dish_id, sort_order),
  FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dish_categories (
  dish_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (dish_id, category_id),
  FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS allergens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  icon VARCHAR(20) NOT NULL DEFAULT '●',
  description VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dish_allergens (
  dish_id INT UNSIGNED NOT NULL,
  allergen_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (dish_id, allergen_id),
  FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE,
  FOREIGN KEY (allergen_id) REFERENCES allergens(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dish_options (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dish_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  price_cents INT UNSIGNED NOT NULL,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dish_addons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dish_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  price_cents INT UNSIGNED NOT NULL DEFAULT 0,
  sort_order INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY uq_dish_addon_name (dish_id,name),
  FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dish_pairs (
  dish_id INT UNSIGNED NOT NULL,
  pair_dish_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (dish_id,pair_dish_id),
  FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE,
  FOREIGN KEY (pair_dish_id) REFERENCES dishes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS restaurant_tables (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  zone VARCHAR(100) NOT NULL,
  zone_letter VARCHAR(5) NOT NULL,
  status ENUM('free','occupied','new_order','waiter','bill','reserved') NOT NULL DEFAULT 'free',
  active TINYINT(1) NOT NULL DEFAULT 1,
  guests TINYINT UNSIGNED NULL,
  guest_name VARCHAR(100) NULL,
  opened_at DATETIME NULL,
  assigned_waiter_id INT UNSIGNED NULL,
  FOREIGN KEY (assigned_waiter_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reservations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  public_key VARCHAR(64) NULL UNIQUE,
  table_id INT UNSIGNED NULL,
  guest_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NULL,
  guests TINYINT UNSIGNED NOT NULL,
  reservation_at DATETIME NOT NULL,
  status ENUM('pending','arrived','noshow','cancelled') NOT NULL DEFAULT 'pending',
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  arrived_at DATETIME NULL,
  left_at DATETIME NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_reservations_time (reservation_at),
  FOREIGN KEY (table_id) REFERENCES restaurant_tables(id) ON DELETE SET NULL,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS table_orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  table_id INT UNSIGNED NOT NULL,
  items_json JSON NOT NULL,
  total_cents INT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('pending','served','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (table_id) REFERENCES restaurant_tables(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  table_id INT UNSIGNED NULL,
  user_id INT UNSIGNED NULL,
  type VARCHAR(30) NOT NULL,
  topic VARCHAR(100) NOT NULL DEFAULT '',
  client_event_id VARCHAR(64) NULL,
  payload_json JSON NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_events_client_event_id (client_event_id),
  KEY idx_events_topic_id (topic,id),
  FOREIGN KEY (table_id) REFERENCES restaurant_tables(id) ON DELETE SET NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS day_reports (
  record_id VARCHAR(64) NOT NULL PRIMARY KEY,
  started_at DATETIME NOT NULL,
  closed_at DATETIME NOT NULL,
  reset_at DATETIME NOT NULL,
  report_json LONGTEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_day_reports_closed_at (closed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('brand_config', '{"name":"","logo":"","tagline":"","welcomeMessage":"Bienvenidos a la mesa","welcomeTitle":"Mediterráneo frente al Mar de Cortés","welcomeDescription":"Confirma tu mesa y cuántos son. Al tocar Iniciar verás la carta completa."}'),
('table_layout', '{"zones":[{"letter":"A","name":"Terraza","count":3},{"letter":"B","name":"Salón","count":2},{"letter":"C","name":"Barra","count":2}]}'),
('reservation_rules', '{"maxDays":2,"leadMin":15,"graceMin":30}'),
('palette_config', '{"preset":"theme"}'),
('qr_config', '{"show":{"logo":true,"name":true,"tagline":false,"code":true,"zone":true,"text":true,"details":true},"text":"Escanea para ver la carta y pedir","details":"","colors":{"card":"#FFFFFF","qr":"#16343D","ink":"#16343D"}}');

INSERT IGNORE INTO restaurant_tables (code,zone,zone_letter) VALUES
('A1','Terraza','A'),('A2','Terraza','A'),('A3','Terraza','A'),
('B1','Salón','B'),('B2','Salón','B'),
('C1','Barra','C'),('C2','Barra','C');

INSERT INTO allergens (name,icon) SELECT 'Gluten','🌾' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Gluten');
INSERT INTO allergens (name,icon) SELECT 'Crustáceos','🦐' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Crustáceos');
INSERT INTO allergens (name,icon) SELECT 'Moluscos','🐙' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Moluscos');
INSERT INTO allergens (name,icon) SELECT 'Pescado','🐟' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Pescado');
INSERT INTO allergens (name,icon) SELECT 'Huevo','🥚' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Huevo');
INSERT INTO allergens (name,icon) SELECT 'Lácteos','🥛' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Lácteos');
INSERT INTO allergens (name,icon) SELECT 'Frutos secos','🌰' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Frutos secos');
INSERT INTO allergens (name,icon) SELECT 'Cacahuate','🥜' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Cacahuate');
INSERT INTO allergens (name,icon) SELECT 'Soya','🫘' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Soya');
INSERT INTO allergens (name,icon) SELECT 'Sésamo','⚪' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Sésamo');
INSERT INTO allergens (name,icon) SELECT 'Apio','🥬' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Apio');
INSERT INTO allergens (name,icon) SELECT 'Mostaza','🟡' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Mostaza');
INSERT INTO allergens (name,icon) SELECT 'Sulfitos','🍷' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Sulfitos');
INSERT INTO allergens (name,icon) SELECT 'Altramuces','🌼' WHERE NOT EXISTS (SELECT 1 FROM allergens WHERE name='Altramuces');
