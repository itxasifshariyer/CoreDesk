-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 20, 2026 at 09:23 PM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.3.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coredesk`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `customer_id`, `product_id`, `quantity`) VALUES
(1, 1, 104, 1),
(2, 1, 105, 2);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Accessories'),
(3, 'Audio'),
(10, 'Casing'),
(8, 'Graphics Card'),
(7, 'Monitor'),
(5, 'Motherboard'),
(9, 'Power Supply'),
(4, 'Processor'),
(6, 'RAM'),
(2, 'Storage');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `name`, `email`, `phone`, `address`) VALUES
(1, 'CUST101', 'Rahim Ahmed', 'rahim@example.com', NULL, NULL),
(2, NULL, 'Karim Hasan', 'karim@example.com', NULL, NULL),
(3, NULL, 'Nusrat Jahan', 'nusrat@example.com', NULL, NULL),
(4, NULL, 'Tanvir Islam', 'tanvir@example.com', NULL, NULL),
(5, NULL, 'Farhana Akter', 'farhana@example.com', NULL, NULL),
(6, NULL, 'Sakib Hossain', 'sakib@example.com', NULL, NULL),
(7, NULL, 'Arif Hossain', 'arif.h@example.com', '01711-223344', NULL),
(8, NULL, 'TechNova Solutions', 'orders@technova.bd', '01913-445566', NULL),
(9, NULL, 'Mehedi Hasan', 'mehedi.h@example.com', '01614-556677', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `emp_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `position` varchar(50) NOT NULL,
  `status` enum('Active','On Leave','Inactive') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `emp_code`, `full_name`, `position`, `status`, `created_at`) VALUES
(1, 'EMP101', 'Rahim Ahmed', 'Senior Technician', 'Active', '2026-12-20 10:03:56'),
(2, 'EMP102', 'Nusrat Jahan', 'Sales Manager', 'Active', '2026-12-20 10:03:56'),
(3, 'EMP103', 'Tanvir Hasan', 'Inventory Specialist', 'On Leave', '2026-12-20 10:03:56'),
(4, 'EMP104', 'Karim Ullah', 'Junior Technician', 'Inactive', '2026-12-20 10:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `invoice_number` varchar(30) NOT NULL,
  `invoice_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `order_id`, `invoice_number`, `invoice_date`) VALUES
(1, 1, 'INV-001', '2026-11-15 10:00:00'),
(2, 2, 'INV-002', '2026-11-16 11:00:00'),
(3, 3, 'INV-003', '2026-11-17 12:00:00'),
(4, 4, 'INV-004', '2026-11-18 13:00:00'),
(5, 5, 'INV-005', '2026-11-19 14:00:00'),
(6, 6, 'INV-006', '2026-11-20 15:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `salesperson_id` varchar(20) DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `discount` decimal(5,2) DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(30) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Unpaid',
  `order_status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_id`, `salesperson_id`, `order_date`, `discount`, `total_amount`, `payment_method`, `payment_status`, `order_status`) VALUES
(1, 1, 'SALES101', '2026-11-15 10:00:00', 0.00, 1700.00, 'Cash', 'Paid', 'Completed'),
(2, 2, 'SALES101', '2026-11-16 11:00:00', 0.00, 2500.00, 'bKash', 'Paid', 'Completed'),
(3, 3, 'SALES101', '2026-11-17 12:00:00', 0.00, 2250.00, 'Card', 'Paid', 'Completed'),
(4, 4, 'SALES101', '2026-11-18 13:00:00', 0.00, 1800.00, 'Cash', 'Paid', 'Completed'),
(5, 5, 'SALES101', '2026-11-19 14:00:00', 0.00, 5600.00, 'bKash', 'Paid', 'Completed'),
(6, 6, 'SALES101', '2026-11-20 15:00:00', 0.00, 2200.00, 'Card', 'Paid', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`) VALUES
(1, 1, 101, 2, 850.00),
(2, 2, 102, 1, 2500.00),
(3, 3, 103, 3, 750.00),
(4, 4, 104, 1, 1800.00),
(5, 5, 105, 2, 2800.00),
(6, 6, 106, 1, 2200.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `brand`, `category_id`, `supplier_id`, `description`, `price`, `stock`, `status`) VALUES
(101, 'Wireless Mouse', 'Logitech', 1, 3, '', 850.00, 6, 'Active'),
(102, 'Mechanical Keyboard', 'Monka', 1, 3, '', 2500.00, 15, 'Active'),
(103, 'USB Flash Drive 64GB', NULL, 2, 1, NULL, 750.00, 30, 'Active'),
(104, 'Gaming Headphone', NULL, 3, 3, NULL, 1800.00, 12, 'Active'),
(105, 'SSD 256GB', 'Samsung', 2, 1, '', 2800.00, 20, 'Active'),
(106, 'Webcam HD 1080p', NULL, 1, 3, NULL, 2200.00, 8, 'Active'),
(108, 'Intel Core i5 12400F', NULL, 4, 2, NULL, 16500.00, 8, 'Active'),
(111, 'Samsung 24 Inch Monitor', NULL, 7, 1, NULL, 14500.00, 7, 'Active'),
(112, 'RTX 4060 Graphics Card', NULL, 8, 2, NULL, 38000.00, 4, 'Active'),
(113, 'Corsair 650W PSU', NULL, 9, 2, NULL, 6500.00, 9, 'Active'),
(114, 'Gaming PC Casing', NULL, 10, 3, NULL, 3500.00, 12, 'Active'),
(117, 'Ryzen 7 7800X3D', 'AMD', 4, 4, '', 46500.00, 16, 'Active'),
(119, '990 Pro 2TB NVMe SSD', 'Samsung', 2, 4, '', 21000.00, 0, 'Active'),
(122, 'NVIDIA RTX 3060 12GB', 'MSI', 8, 5, '', 56000.00, 12, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `order_code` varchar(20) NOT NULL,
  `sale_date` date NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `product_name` varchar(120) NOT NULL,
  `category` varchar(50) NOT NULL,
  `qty` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('Paid','Pending','Refunded') DEFAULT 'Paid',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `order_code`, `sale_date`, `customer_name`, `product_name`, `category`, `qty`, `amount`, `status`, `created_at`) VALUES
(1, 'ORD1001', '2026-11-18', 'Arif Hossain', 'NVIDIA RTX 4070 GPU', 'Graphics Card', 1, 72000.00, 'Paid', '2026-12-20 10:03:56'),
(2, 'ORD1002', '2026-11-18', 'Farhana Akter', 'DDR5 32GB RAM Kit', 'Memory', 2, 28000.00, 'Paid', '2026-12-20 10:03:56'),
(3, 'ORD1003', '2026-11-19', 'Sabbir Rahman', 'AMD Ryzen 7 7800X3D', 'Processor', 1, 46500.00, 'Pending', '2026-12-20 10:03:56'),
(4, 'ORD1004', '2026-11-19', 'Mehedi Hasan', 'Samsung 990 Pro 2TB SSD', 'Storage', 1, 21000.00, 'Refunded', '2026-12-20 10:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` varchar(255) NOT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`, `updated_at`) VALUES
('low_stock_limit', '10', '2026-12-20 20:12:08');

-- --------------------------------------------------------

--
-- Table structure for table `shop_settings`
--

CREATE TABLE `shop_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `shop_name` varchar(120) NOT NULL,
  `shop_email` varchar(100) NOT NULL,
  `shop_phone` varchar(30) NOT NULL,
  `shop_address` varchar(200) NOT NULL,
  `shop_currency` varchar(10) NOT NULL DEFAULT 'Tk',
  `shop_tax` decimal(5,2) NOT NULL DEFAULT 5.00,
  `low_stock_limit` int(11) NOT NULL DEFAULT 5,
  `warranty_period` int(11) NOT NULL DEFAULT 12,
  `low_stock_alert` tinyint(1) DEFAULT 1,
  `auto_invoice` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shop_settings`
--

INSERT INTO `shop_settings` (`id`, `shop_name`, `shop_email`, `shop_phone`, `shop_address`, `shop_currency`, `shop_tax`, `low_stock_limit`, `warranty_period`, `low_stock_alert`, `auto_invoice`) VALUES
(1, 'CoreDesk Computer Shop', 'support@coredesk.com', '+880 1700-000000', 'IDB Bhaban, Agargaon, Dhaka', 'Tk', 5.00, 5, 12, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `email`, `phone`, `address`) VALUES
(1, 'Star Tech', 'Rahim Hasan', 'rahim@startech.com', '01711223344', 'Dhaka'),
(2, 'Ryans Computer', 'Kabir Rahman', 'kabir@ryanscomputer.com', '01922113434', 'Dhaka'),
(3, 'PC Builder Bangladesh', 'Sakib Ahmed', 'sakib@pcb.com', '01722114433', 'Dhaka'),
(4, 'Tech Source Ltd.', 'Fahim Uddin', 'fahim@techsource.com', '01799887766', 'Dhaka'),
(5, 'Digital Parts BD', 'Mahin Hasan', 'mahin@digitalparts.com', '01877665544', 'Dhaka');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('Admin','Salesperson','Customer','Inventory Manager') NOT NULL,
  `status` varchar(20) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `phone`, `password`, `role`, `status`) VALUES
('ADMIN101', 'Admin', 'admin', NULL, NULL, NULL, 'Admin', 'Active'),
('CUST101', 'Rahim Ahmed', 'rahim', NULL, NULL, NULL, 'Customer', 'Active'),
('INV101', 'Anik Ahmed', 'inventory', 'anikahmed@coredesk.com', NULL, '$2y$12$L.PVM/g/.gBLscq.QiExs.EJS0iqY.e/o6DkRVzC2pjUQVVrFr/jW', 'Inventory Manager', 'Active'),
('SALES101', 'Sales Man', 'salesman', NULL, NULL, NULL, 'Salesperson', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_id` (`customer_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `emp_code` (`emp_code`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `salesperson_id` (`salesperson_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `shop_settings`
--
ALTER TABLE `shop_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`salesperson_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
