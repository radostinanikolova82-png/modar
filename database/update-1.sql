-- =========================================================
--  MODAR — обновяване №1 (за база, която ВЕЧЕ е внесена)
--  Добавя таблицата за искания за изтриване на данни.
--  Workbench: отвори файла → натисни светкавицата (Execute).
--  phpMyAdmin: избери базата modar → Import → този файл → Go.
--  Данните ти (клиенти, поръчки) НЕ се трият.
-- =========================================================
USE modar;

-- ---------- Искания за изтриване на данни (от Facebook или от клиента) ----------
CREATE TABLE IF NOT EXISTS data_deletion_requests (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  confirmation_code VARCHAR(32) NOT NULL UNIQUE,
  source            ENUM('facebook','customer','admin') NOT NULL,
  provider_id_hash  CHAR(64) NULL,                 -- хеш на Facebook ID (не пазим самия ID)
  status            ENUM('completed','not_found') NOT NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
