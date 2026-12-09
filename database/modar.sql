-- =========================================================
--  MODAR — база данни (MySQL / MariaDB)
--  Внасяне: phpMyAdmin → Import → избери този файл → Go
-- =========================================================
CREATE DATABASE IF NOT EXISTS modar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
ALTER DATABASE modar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;   -- ако базата вече е създадена с друга кодировка
USE modar;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS stock_notifications, newsletter_subscribers, reviews, wheel_spins, wheel_settings, wheel_prizes,
  promo_redemptions, order_items, orders, promo_codes, cart_items, favorites, product_sizes, products, categories, users, admins,
  data_deletion_requests;

-- ---------- Администратори ----------
CREATE TABLE admins (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  name          VARCHAR(100) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Клиенти (имейл, Google, Facebook, Apple) ----------
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name    VARCHAR(80)  NULL,
  last_name     VARCHAR(80)  NULL,
  name          VARCHAR(160) NOT NULL,
  email         VARCHAR(190) NULL UNIQUE,
  password_hash VARCHAR(255) NULL,              -- само при регистрация с имейл
  phone         VARCHAR(30)  NULL,
  city          VARCHAR(80)  NULL,
  address       VARCHAR(255) NULL,
  provider      ENUM('email','google','facebook','apple') NOT NULL DEFAULT 'email',
  provider_id   VARCHAR(100) NULL,              -- ID от Facebook / Google / Apple
  avatar_url    VARCHAR(500) NULL,
  newsletter    TINYINT(1) NOT NULL DEFAULT 0,
  status        ENUM('active','vip','blocked') NOT NULL DEFAULT 'active',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login_at DATETIME NULL,
  UNIQUE KEY uq_provider (provider, provider_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Каталог ----------
CREATE TABLE categories (
  id    TINYINT UNSIGNED PRIMARY KEY,
  name  VARCHAR(50) NOT NULL,
  slug  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku         VARCHAR(30)  NOT NULL UNIQUE,
  name        VARCHAR(160) NOT NULL,
  category_id TINYINT UNSIGNED NOT NULL,
  subcategory VARCHAR(60)  NOT NULL,
  description TEXT NULL,
  price       DECIMAL(10,2) NOT NULL,
  old_price   DECIMAL(10,2) NULL,               -- стара цена при промоция
  stock       INT NOT NULL DEFAULT 0,
  image_url   VARCHAR(500) NOT NULL,
  is_new      TINYINT(1) NOT NULL DEFAULT 0,
  is_active   TINYINT(1) NOT NULL DEFAULT 1,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  KEY idx_cat (category_id, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_sizes (
  product_id INT UNSIGNED NOT NULL,
  size       VARCHAR(10) NOT NULL,
  stock      INT NOT NULL DEFAULT 0,
  PRIMARY KEY (product_id, size),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Любими и количка ----------
CREATE TABLE favorites (
  user_id    INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, product_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cart_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,                 -- влязъл клиент
  session_id VARCHAR(128) NULL,                 -- гост
  product_id INT UNSIGNED NOT NULL,
  size       VARCHAR(10) NOT NULL,
  qty        INT UNSIGNED NOT NULL DEFAULT 1,
  added_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_line (user_id, session_id, product_id, size),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Промо кодове ----------
CREATE TABLE promo_codes (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code          VARCHAR(40) NOT NULL UNIQUE,
  type          ENUM('percent','fixed','free_shipping') NOT NULL,
  value         DECIMAL(10,2) NOT NULL DEFAULT 0,
  min_order     DECIMAL(10,2) NOT NULL DEFAULT 0,
  max_uses      INT UNSIGNED NULL,              -- NULL = без лимит
  uses          INT UNSIGNED NOT NULL DEFAULT 0,
  per_user_once TINYINT(1) NOT NULL DEFAULT 1,
  applies_to    ENUM('all','women','men','kids','non_sale') NOT NULL DEFAULT 'all',
  valid_from    DATE NULL,
  valid_to      DATE NULL,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Поръчки ----------
CREATE TABLE orders (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_no       VARCHAR(20) NOT NULL UNIQUE,    -- напр. MD-10001
  user_id        INT UNSIGNED NULL,
  customer_name  VARCHAR(160) NOT NULL,
  email          VARCHAR(190) NOT NULL,
  phone          VARCHAR(30)  NOT NULL,
  city           VARCHAR(80)  NOT NULL,
  address        VARCHAR(255) NOT NULL,
  payment_method ENUM('cod','card') NOT NULL,    -- наложен платеж / карта
  payment_status ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  status         ENUM('new','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'new',
  subtotal       DECIMAL(10,2) NOT NULL,
  discount       DECIMAL(10,2) NOT NULL DEFAULT 0,
  shipping       DECIMAL(10,2) NOT NULL DEFAULT 0,
  total          DECIMAL(10,2) NOT NULL,
  promo_code_id  INT UNSIGNED NULL,
  notes          TEXT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (promo_code_id) REFERENCES promo_codes(id) ON DELETE SET NULL,
  KEY idx_status (status), KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id     INT UNSIGNED NOT NULL,
  product_id   INT UNSIGNED NULL,
  product_name VARCHAR(160) NOT NULL,            -- пази се, ако продуктът бъде изтрит
  size         VARCHAR(10) NOT NULL,
  qty          INT UNSIGNED NOT NULL,
  unit_price   DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE promo_redemptions (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  promo_code_id INT UNSIGNED NOT NULL,
  user_id       INT UNSIGNED NULL,
  order_id      INT UNSIGNED NOT NULL,
  discount      DECIMAL(10,2) NOT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (promo_code_id) REFERENCES promo_codes(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Томбола (колело на късмета) ----------
CREATE TABLE wheel_prizes (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  label     VARCHAR(80) NOT NULL,
  type      ENUM('percent','fixed','free_shipping','gift','none') NOT NULL,
  value     DECIMAL(10,2) NOT NULL DEFAULT 0,
  chance    DECIMAL(5,2) NOT NULL,               -- шанс в %
  color     VARCHAR(7) NOT NULL DEFAULT '#ece7df',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort      INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wheel_settings (
  id               TINYINT UNSIGNED PRIMARY KEY,
  enabled          TINYINT(1) NOT NULL DEFAULT 1,
  spins_per_day    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  prize_valid_days SMALLINT UNSIGNED NOT NULL DEFAULT 7,
  registered_only  TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wheel_spins (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  prize_id   INT UNSIGNED NULL,
  code       VARCHAR(20) NULL UNIQUE,            -- генериран код, напр. SPIN-8K2Q
  ip_address VARCHAR(45) NOT NULL,
  is_used    TINYINT(1) NOT NULL DEFAULT 0,
  expires_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (prize_id) REFERENCES wheel_prizes(id) ON DELETE SET NULL,
  KEY idx_user_day (user_id, created_at), KEY idx_ip_day (ip_address, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Отзиви, известия, бюлетин ----------
CREATE TABLE reviews (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id  INT UNSIGNED NOT NULL,
  user_id     INT UNSIGNED NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment     TEXT NULL,
  is_approved TINYINT(1) NOT NULL DEFAULT 0,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_review (product_id, user_id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE stock_notifications (                -- „Извести ме при наличност“
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id  INT UNSIGNED NOT NULL,
  size        VARCHAR(10) NULL,
  email       VARCHAR(190) NOT NULL,
  user_id     INT UNSIGNED NULL,
  notified_at DATETIME NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE newsletter_subscribers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(190) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Искания за изтриване на данни (от Facebook или от клиента) ----------
CREATE TABLE IF NOT EXISTS data_deletion_requests (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  confirmation_code VARCHAR(32) NOT NULL UNIQUE,
  source            ENUM('facebook','customer','admin') NOT NULL,
  provider_id_hash  CHAR(64) NULL,                 -- хеш на Facebook ID (не пазим самия ID)
  status            ENUM('completed','not_found') NOT NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------- Начални данни ----------
INSERT INTO admins (username, name, password_hash) VALUES ('admin', 'Администратор', '$2y$10$aWaDAENccH09coCsARLifeiJX1.pM5lgZbhX2EVKKnANRg/drnmli');
INSERT INTO categories (id, name, slug) VALUES (1,'Дамско','women'),(2,'Мъжко','men'),(3,'Детско','kids');
INSERT INTO products (id, sku, name, category_id, subcategory, price, old_price, stock, image_url, is_new, is_active) VALUES
(1,'MD-W1001','Класическо черно сако',1,'Сака',129.00,NULL,24,'https://images.unsplash.com/photo-1612731486606-2614b4d74921?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(2,'MD-W1002','Костюм с широк панталон',1,'Костюми',189.00,NULL,8,'https://images.unsplash.com/photo-1613915617430-8ab0fd7c6baf?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(3,'MD-W1003','Жълта рокля с дълъг ръкав',1,'Рокли',89.00,119.00,3,'https://images.unsplash.com/photo-1562151270-c7d22ceb586a?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(4,'MD-W1004','Черно-бяла рокля',1,'Рокли',99.00,NULL,15,'https://images.unsplash.com/photo-1601597565151-70c4020dc0e1?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(5,'MD-W1005','Кожено яке байкър',1,'Якета',219.00,NULL,41,'https://images.unsplash.com/photo-1512068549487-5e79d74c7fc3?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(6,'MD-W1006','Спортен комплект Sunny',1,'Спортни',79.00,99.00,0,'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(7,'MD-W1007','Бял топ без ръкави',1,'Топове',39.00,NULL,12,'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(8,'MD-W1008','Кадифен костюм Navy',1,'Костюми',209.00,NULL,6,'https://images.unsplash.com/photo-1650092058245-659227057eb3?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(9,'MD-W1009','Синя рокля с дантела',1,'Рокли',119.00,NULL,19,'https://images.unsplash.com/photo-1650091903713-158ac1a43948?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(10,'MD-W1010','Риза на райе',1,'Ризи',59.00,NULL,33,'https://images.unsplash.com/photo-1650091903034-5f3bb37c35d2?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(11,'MD-W1011','Широк панталон и топ',1,'Панталони',95.00,119.00,2,'https://images.unsplash.com/photo-1650092034396-d12b29642cf5?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(12,'MD-W1012','Червен комплект Rouge',1,'Костюми',149.00,NULL,27,'https://images.unsplash.com/photo-1662532577856-e8ee8b138a8b?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(13,'MD-W1013','Светъл дамски костюм',1,'Костюми',199.00,NULL,11,'https://images.unsplash.com/photo-1764264829693-7418f9bd02a0?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(14,'MD-W1014','Зелен топ и дънки',1,'Дънки',85.00,NULL,9,'https://images.unsplash.com/photo-1773853430977-3d2cde21da7a?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(15,'MD-M1015','Черна тениска Essential',2,'Тениски',35.00,NULL,24,'https://images.unsplash.com/photo-1622519407650-3df9883f76a5?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(16,'MD-M1016','Велурено яке Camel',2,'Якета',189.00,NULL,8,'https://images.unsplash.com/photo-1776843370483-4f793bc14739?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(17,'MD-M1017','Черен костюм Slim Fit',2,'Костюми',289.00,NULL,3,'https://images.unsplash.com/photo-1618886614638-80e3c103d31a?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(18,'MD-M1018','Яке Tan Worker',2,'Якета',149.00,179.00,15,'https://images.unsplash.com/photo-1617114919297-3c8ddb01f599?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(19,'MD-M1019','Бяла риза с тиранти',2,'Ризи',69.00,NULL,41,'https://images.unsplash.com/photo-1618001789159-ffffe6f96ef2?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(20,'MD-M1020','Черно сако Evening',2,'Сака',179.00,NULL,0,'https://images.unsplash.com/photo-1617113930975-f9c7243ae527?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(21,'MD-M1021','Карирана риза Lino',2,'Ризи',59.00,NULL,12,'https://images.unsplash.com/photo-1626557981101-aae6f84aa6ff?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(22,'MD-M1022','Синя риза Oxford',2,'Ризи',65.00,79.00,6,'https://images.unsplash.com/photo-1622450180332-3da1126f10a4?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(23,'MD-M1023','Пухено яке Urban',2,'Якета',159.00,NULL,19,'https://images.unsplash.com/photo-1552168212-9ceb61083ba0?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(24,'MD-M1024','Бяла риза и дънки',2,'Дънки',89.00,NULL,33,'https://images.unsplash.com/photo-1552252059-9d77e4059ad1?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(25,'MD-M1025','Бяла поло тениска',2,'Тениски',45.00,NULL,2,'https://images.unsplash.com/photo-1537261131936-3cdff36a1ac9?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(26,'MD-M1026','Кафяво яке с цип',2,'Якета',135.00,NULL,27,'https://images.unsplash.com/photo-1620228922597-cca58f177310?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(27,'MD-M1027','Червен пуловер Merino',2,'Пуловери',89.00,109.00,11,'https://images.unsplash.com/photo-1642886512785-b5fee9faad7f?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(28,'MD-M1028','Сив костюм Classic',2,'Костюми',269.00,NULL,9,'https://images.unsplash.com/photo-1604822106141-d9dccd171fad?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(29,'MD-K1029','Дънково яке за момиче',3,'Якета',45.00,NULL,24,'https://images.unsplash.com/photo-1497881807663-38b9a95b7192?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(30,'MD-K1030','Лятна рокля Мента',3,'Рокли',35.00,NULL,8,'https://images.unsplash.com/photo-1599624427857-461fd60c23e5?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(31,'MD-K1031','Дънково яке за момче',3,'Якета',49.00,59.00,3,'https://images.unsplash.com/photo-1554889160-1f693e60f196?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(32,'MD-K1032','Тениска на райе',3,'Тениски',19.00,NULL,15,'https://images.unsplash.com/photo-1628345703968-6767aeea2728?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(33,'MD-K1033','Плетена шапка и пуловер',3,'Пуловери',39.00,NULL,41,'https://images.unsplash.com/photo-1715285091754-c7241fe113fc?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(34,'MD-K1034','Зимно яке с шапка',3,'Якета',69.00,NULL,0,'https://images.unsplash.com/photo-1715285091802-a651e9a55252?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(35,'MD-K1035','Син потник Summer',3,'Тениски',15.00,NULL,12,'https://images.unsplash.com/photo-1615874687225-e9562ecae7f6?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(36,'MD-K1036','Комплект за училище',3,'Комплекти',55.00,69.00,6,'https://images.unsplash.com/photo-1663892041803-ae1309ecb363?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(37,'MD-K1037','Бебешко боди Мече',3,'Бебета',22.00,NULL,19,'https://images.unsplash.com/photo-1622290291720-ac961c43ee30?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(38,'MD-K1038','Бебешко боди Синьо',3,'Бебета',22.00,NULL,33,'https://images.unsplash.com/photo-1622290319146-7b63df48a635?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(39,'MD-K1039','Бяла тениска Basic',3,'Тениски',15.00,NULL,2,'https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(40,'MD-K1040','Елегантен костюм за момче',3,'Костюми',79.00,NULL,27,'https://images.unsplash.com/photo-1758782213532-bbb5fd89885e?auto=format&fit=crop&w=600&h=800&q=75',1,1),
(41,'MD-K1041','Сламена шапка и рокля',3,'Рокли',42.00,NULL,11,'https://images.unsplash.com/photo-1554342321-0776d282ceac?auto=format&fit=crop&w=600&h=800&q=75',0,1),
(42,'MD-K1042','Ежедневен комплект',3,'Комплекти',39.00,49.00,9,'https://images.unsplash.com/photo-1642233471154-d9d423b6a8d5?auto=format&fit=crop&w=600&h=800&q=75',0,1);
INSERT INTO product_sizes (product_id, size, stock) VALUES
(1,'XS',5),
(1,'S',5),
(1,'M',5),
(1,'L',5),
(1,'XL',4),
(2,'XS',2),
(2,'S',2),
(2,'M',2),
(2,'L',1),
(2,'XL',1),
(3,'XS',1),
(3,'S',1),
(3,'M',1),
(3,'L',0),
(3,'XL',0),
(4,'XS',3),
(4,'S',3),
(4,'M',3),
(4,'L',3),
(4,'XL',3),
(5,'XS',9),
(5,'S',8),
(5,'M',8),
(5,'L',8),
(5,'XL',8),
(6,'XS',0),
(6,'S',0),
(6,'M',0),
(6,'L',0),
(6,'XL',0),
(7,'XS',3),
(7,'S',3),
(7,'M',2),
(7,'L',2),
(7,'XL',2),
(8,'XS',2),
(8,'S',1),
(8,'M',1),
(8,'L',1),
(8,'XL',1),
(9,'XS',4),
(9,'S',4),
(9,'M',4),
(9,'L',4),
(9,'XL',3),
(10,'XS',7),
(10,'S',7),
(10,'M',7),
(10,'L',6),
(10,'XL',6),
(11,'XS',1),
(11,'S',1),
(11,'M',0),
(11,'L',0),
(11,'XL',0),
(12,'XS',6),
(12,'S',6),
(12,'M',5),
(12,'L',5),
(12,'XL',5),
(13,'XS',3),
(13,'S',2),
(13,'M',2),
(13,'L',2),
(13,'XL',2),
(14,'XS',2),
(14,'S',2),
(14,'M',2),
(14,'L',2),
(14,'XL',1),
(15,'S',5),
(15,'M',5),
(15,'L',5),
(15,'XL',5),
(15,'XXL',4),
(16,'S',2),
(16,'M',2),
(16,'L',2),
(16,'XL',1),
(16,'XXL',1),
(17,'S',1),
(17,'M',1),
(17,'L',1),
(17,'XL',0),
(17,'XXL',0),
(18,'S',3),
(18,'M',3),
(18,'L',3),
(18,'XL',3),
(18,'XXL',3),
(19,'S',9),
(19,'M',8),
(19,'L',8),
(19,'XL',8),
(19,'XXL',8),
(20,'S',0),
(20,'M',0),
(20,'L',0),
(20,'XL',0),
(20,'XXL',0),
(21,'S',3),
(21,'M',3),
(21,'L',2),
(21,'XL',2),
(21,'XXL',2),
(22,'S',2),
(22,'M',1),
(22,'L',1),
(22,'XL',1),
(22,'XXL',1),
(23,'S',4),
(23,'M',4),
(23,'L',4),
(23,'XL',4),
(23,'XXL',3),
(24,'S',7),
(24,'M',7),
(24,'L',7),
(24,'XL',6),
(24,'XXL',6),
(25,'S',1),
(25,'M',1),
(25,'L',0),
(25,'XL',0),
(25,'XXL',0),
(26,'S',6),
(26,'M',6),
(26,'L',5),
(26,'XL',5),
(26,'XXL',5),
(27,'S',3),
(27,'M',2),
(27,'L',2),
(27,'XL',2),
(27,'XXL',2),
(28,'S',2),
(28,'M',2),
(28,'L',2),
(28,'XL',2),
(28,'XXL',1),
(29,'2г',4),
(29,'4г',4),
(29,'6г',4),
(29,'8г',4),
(29,'10г',4),
(29,'12г',4),
(30,'2г',2),
(30,'4г',2),
(30,'6г',1),
(30,'8г',1),
(30,'10г',1),
(30,'12г',1),
(31,'2г',1),
(31,'4г',1),
(31,'6г',1),
(31,'8г',0),
(31,'10г',0),
(31,'12г',0),
(32,'2г',3),
(32,'4г',3),
(32,'6г',3),
(32,'8г',2),
(32,'10г',2),
(32,'12г',2),
(33,'2г',7),
(33,'4г',7),
(33,'6г',7),
(33,'8г',7),
(33,'10г',7),
(33,'12г',6),
(34,'2г',0),
(34,'4г',0),
(34,'6г',0),
(34,'8г',0),
(34,'10г',0),
(34,'12г',0),
(35,'2г',2),
(35,'4г',2),
(35,'6г',2),
(35,'8г',2),
(35,'10г',2),
(35,'12г',2),
(36,'2г',1),
(36,'4г',1),
(36,'6г',1),
(36,'8г',1),
(36,'10г',1),
(36,'12г',1),
(37,'2г',4),
(37,'4г',3),
(37,'6г',3),
(37,'8г',3),
(37,'10г',3),
(37,'12г',3),
(38,'2г',6),
(38,'4г',6),
(38,'6г',6),
(38,'8г',5),
(38,'10г',5),
(38,'12г',5),
(39,'2г',1),
(39,'4г',1),
(39,'6г',0),
(39,'8г',0),
(39,'10г',0),
(39,'12г',0),
(40,'2г',5),
(40,'4г',5),
(40,'6г',5),
(40,'8г',4),
(40,'10г',4),
(40,'12г',4),
(41,'2г',2),
(41,'4г',2),
(41,'6г',2),
(41,'8г',2),
(41,'10г',2),
(41,'12г',1),
(42,'2г',2),
(42,'4г',2),
(42,'6г',2),
(42,'8г',1),
(42,'10г',1),
(42,'12г',1);
INSERT INTO wheel_prizes (label, type, value, chance, color, sort) VALUES
('5% отстъпка','percent',5,25,'#f1ede6',1),
('10% отстъпка','percent',10,20,'#b89f86',2),
('Безплатна доставка','free_shipping',0,18,'#f1ede6',3),
('15% отстъпка','percent',15,15,'#6d5c4d',4),
('Опитай пак утре','none',0,12,'#ece7df',5),
('20% отстъпка','percent',20,7,'#9a4a2e',6),
('30% отстъпка','percent',30,3,'#1b1a18',7);
INSERT INTO wheel_settings (id, enabled, spins_per_day, prize_valid_days, registered_only) VALUES (1,1,1,7,1);
INSERT INTO promo_codes (code, type, value, min_order, max_uses, per_user_once, applies_to, valid_from, valid_to) VALUES
('MODAR10','percent',10,0,NULL,1,'all','2026-01-01','2027-12-31');
