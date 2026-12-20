USE `coredesk`;

-- 1. Missing columns add (MariaDB 10.4 safe)
ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `brand` VARCHAR(100) NULL DEFAULT NULL AFTER `name`;

ALTER TABLE `suppliers`
  ADD COLUMN IF NOT EXISTS `contact_person` VARCHAR(100) NULL DEFAULT NULL AFTER `name`;

-- 2. Settings table add
CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` VARCHAR(50) NOT NULL PRIMARY KEY,
  `setting_value` VARCHAR(255) NOT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
('low_stock_limit', '5');

-- 3. INV101 account update (Password: 123)
UPDATE `users`
SET
  `name` = 'Anik Ahmed',
  `email` = 'inventory@coredesk.com',
  `password` = '$2y$12$L.PVM/g/.gBLscq.QiExs.EJS0iqY.e/o6DkRVzC2pjUQVVrFr/jW'
WHERE `id` = 'INV101' AND `role` = 'Inventory Manager';

-- 4. Inventory Manager sample suppliers (skip if already added)
INSERT INTO `suppliers` (`name`, `contact_person`, `email`, `phone`, `address`)
SELECT 'Tech Source Ltd.', 'Rahim Uddin', 'info@techsource.com', '01700000001', 'Dhaka'
WHERE NOT EXISTS (SELECT 1 FROM `suppliers` WHERE `name` = 'Tech Source Ltd.');

INSERT INTO `suppliers` (`name`, `contact_person`, `email`, `phone`, `address`)
SELECT 'Digital Parts BD', 'Karim Hasan', 'sales@digitalparts.com', '01800000002', 'Dhaka'
WHERE NOT EXISTS (SELECT 1 FROM `suppliers` WHERE `name` = 'Digital Parts BD');

-- 5. Inventory Manager sample products (skip if already added)
INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT 'NVIDIA RTX 4070 12GB', 'ASUS',
  (SELECT `id` FROM `categories` WHERE `name` = 'Graphics Card' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Tech Source Ltd.' LIMIT 1),
  '', 72000.00, 3, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'NVIDIA RTX 4070 12GB');

INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT 'Ryzen 7 7800X3D', 'AMD',
  (SELECT `id` FROM `categories` WHERE `name` = 'Processor' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Tech Source Ltd.' LIMIT 1),
  '', 46500.00, 16, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Ryzen 7 7800X3D');

INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT 'Vengeance DDR5 32GB', 'Corsair',
  (SELECT `id` FROM `categories` WHERE `name` = 'RAM' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Digital Parts BD' LIMIT 1),
  '', 14000.00, 3, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'Vengeance DDR5 32GB');

INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT '990 Pro 2TB NVMe SSD', 'Samsung',
  (SELECT `id` FROM `categories` WHERE `name` = 'Storage' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Tech Source Ltd.' LIMIT 1),
  '', 21000.00, 21, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = '990 Pro 2TB NVMe SSD');

INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT 'MAG B650 Tomahawk WiFi', 'MSI',
  (SELECT `id` FROM `categories` WHERE `name` = 'Motherboard' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Digital Parts BD' LIMIT 1),
  '', 28500.00, 9, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'MAG B650 Tomahawk WiFi');

INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT 'RM850e 850W 80+ Gold', 'Corsair',
  (SELECT `id` FROM `categories` WHERE `name` = 'Power Supply' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Digital Parts BD' LIMIT 1),
  '', 15500.00, 0, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'RM850e 850W 80+ Gold');

INSERT INTO `products` (`name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`)
SELECT 'NVIDIA RTX 3060 12GB', 'MSI',
  (SELECT `id` FROM `categories` WHERE `name` = 'Graphics Card' LIMIT 1),
  (SELECT `id` FROM `suppliers` WHERE `name` = 'Digital Parts BD' LIMIT 1),
  '', 56000.00, 12, 'Active'
WHERE NOT EXISTS (SELECT 1 FROM `products` WHERE `name` = 'NVIDIA RTX 3060 12GB');
