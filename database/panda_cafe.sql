-- ============================================================
--  Panda Cafe  -  database schema + starter data
--  Import this file once (phpMyAdmin > Import, or the mysql CLI).
--  Table / column names match what the existing PHP pages use.
-- ============================================================

CREATE DATABASE IF NOT EXISTS `panda_cafe`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `panda_cafe`;

-- ------------------------------------------------------------
-- Users (used by register.php / login.php)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `register-table` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fname`           VARCHAR(60)  NOT NULL,
  `mname`           VARCHAR(60)  NOT NULL,
  `lname`           VARCHAR(60)  NOT NULL,
  `email`           VARCHAR(120) NOT NULL,
  `password`        VARCHAR(255) NOT NULL,              -- password_hash() output
  `date-registered` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Catalog: the single source of truth for item names + prices.
-- type 'menu'    -> dashboard.php items   (place_orders.php)
-- type 'product' -> products.php items    (place_products.php)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `catalog-table` (
  `id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `type`  ENUM('menu','product') NOT NULL,
  `item`  VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_catalog_item` (`type`, `item`)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Current "cart" for menu items (place_orders.php / my_orders.php)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order-table` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `user_email` VARCHAR(120)  NOT NULL,
  `item`       VARCHAR(100)  NOT NULL,
  `price`      DECIMAL(10,2) NOT NULL,
  `quantity`   INT UNSIGNED  NOT NULL DEFAULT 1,
  `ordered-at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_order_user_item` (`user_email`, `item`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_email`)
    REFERENCES `register-table` (`email`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Current "cart" for accessories (place_products.php / my_orders.php)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `product-table` (
  `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `user_email` VARCHAR(120)  NOT NULL,
  `item`       VARCHAR(100)  NOT NULL,
  `price`      DECIMAL(10,2) NOT NULL,
  `quantity`   INT UNSIGNED  NOT NULL DEFAULT 1,
  `ordered_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_product_user_item` (`user_email`, `item`),
  CONSTRAINT `fk_product_user` FOREIGN KEY (`user_email`)
    REFERENCES `register-table` (`email`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Permanent record of every submitted order.
-- The cart tables above are emptied on submit; this one is kept.
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `order-history` (
  `id`           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `batch_id`     CHAR(32)      NOT NULL,                 -- groups items submitted together
  `user_email`   VARCHAR(120)  NOT NULL,
  `type`         ENUM('menu','product') NOT NULL,
  `item`         VARCHAR(100)  NOT NULL,
  `price`        DECIMAL(10,2) NOT NULL,
  `quantity`     INT UNSIGNED  NOT NULL,
  `submitted_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_history_user` (`user_email`),
  KEY `idx_history_batch` (`batch_id`),
  CONSTRAINT `fk_history_user` FOREIGN KEY (`user_email`)
    REFERENCES `register-table` (`email`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Starter catalog (prices are the ones shown on the pages)
-- ------------------------------------------------------------
INSERT IGNORE INTO `catalog-table` (`type`, `item`, `price`) VALUES
  ('menu', 'Cappuccino Coffee', 100),
  ('menu', 'Iced Coffee',       150),
  ('menu', 'Matcha Coffee',     120),
  ('menu', 'Cold Brew',         140),
  ('menu', 'Croissant',          80),
  ('menu', 'Espresso',          210),
  ('menu', 'Iced Mocha',        110),
  ('menu', 'Americano',         130),
  ('menu', 'Bread Fish',         60),
  ('menu', 'Cupcake w/ Cherry',  90),
  ('menu', 'Red Velvet Cake',   100),
  ('menu', 'Cinnamon Roll',      70),
  ('product', 'Christmas Hat',  200),
  ('product', 'Baseball Cap',   150),
  ('product', 'Beanie',          95);
