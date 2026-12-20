-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 05:07 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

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
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `cust_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `tier` enum('Regular','VIP','Corporate') DEFAULT 'Regular',
  `total_orders` int(11) DEFAULT 0,
  `status` enum('Active','Inactive','Blocked') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `cust_code`, `full_name`, `email`, `phone`, `tier`, `total_orders`, `status`, `created_at`) VALUES
(1, 'CUST101', 'Arif Hossain', 'arif.h@example.com', '01711-223344', 'VIP', 8, 'Active', '2026-12-20 16:03:56'),
(2, 'CUST102', 'Farhana Akter', 'farhana.a@example.com', '01812-334455', 'Regular', 3, 'Active', '2026-12-20 16:03:56'),
(3, 'CUST103', 'TechNova Solutions', 'orders@technova.bd', '01913-445566', 'Corporate', 15, 'Active', '2026-12-20 16:03:56'),
(4, 'CUST104', 'Mehedi Hasan', 'mehedi.h@example.com', '01614-556677', 'Regular', 1, 'Inactive', '2026-12-20 16:03:56');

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
(1, 'EMP101', 'Rahim Ahmed', 'Senior Technician', 'Active', '2026-12-20 16:03:56'),
(2, 'EMP102', 'Nusrat Jahan', 'Sales Manager', 'Active', '2026-12-20 16:03:56'),
(3, 'EMP103', 'Tanvir Hasan', 'Inventory Specialist', 'On Leave', '2026-12-20 16:03:56'),
(4, 'EMP104', 'Karim Ullah', 'Junior Technician', 'Inactive', '2026-12-20 16:03:56');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `prod_code` varchar(20) NOT NULL,
  `name` varchar(120) NOT NULL,
  `brand` varchar(60) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `prod_code`, `name`, `brand`, `category`, `price`, `stock`, `created_at`) VALUES
(1, 'PRD101', 'NVIDIA RTX 4070 12GB', 'ASUS', 'Graphics Card', 72000.00, 2, '2026-12-20 16:03:56'),
(2, 'PRD102', 'Ryzen 7 7800X3D', 'AMD', 'Processor', 46500.00, 12, '2026-12-20 16:03:56'),
(3, 'PRD103', 'Vengeance DDR5 32GB (2x16GB)', 'Corsair', 'RAM', 14000.00, 3, '2026-12-20 16:03:56'),
(4, 'PRD104', '990 Pro 2TB NVMe SSD', 'Samsung', 'SSD / Storage', 21000.00, 18, '2026-12-20 16:03:56'),
(5, 'PRD105', 'MAG B650 Tomahawk WiFi', 'MSI', 'Motherboard', 28500.00, 9, '2026-12-20 16:03:56'),
(6, 'PRD106', 'RM850e 850W 80+ Gold', 'Corsair', 'Power Supply', 15500.00, 0, '2026-12-20 16:03:56');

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
(1, 'ORD1001', '2026-11-18', 'Arif Hossain', 'NVIDIA RTX 4070 GPU', 'Graphics Card', 1, 72000.00, 'Paid', '2026-12-20 16:03:56'),
(2, 'ORD1002', '2026-11-18', 'Farhana Akter', 'DDR5 32GB RAM Kit', 'Memory', 2, 28000.00, 'Paid', '2026-12-20 16:03:56'),
(3, 'ORD1003', '2026-11-19', 'Sabbir Rahman', 'AMD Ryzen 7 7800X3D', 'Processor', 1, 46500.00, 'Pending', '2026-12-20 16:03:56'),
(4, 'ORD1004', '2026-11-19', 'Mehedi Hasan', 'Samsung 990 Pro 2TB SSD', 'Storage', 1, 21000.00, 'Refunded', '2026-12-20 16:03:56');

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
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_code` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','salesperson','inventory','customer') NOT NULL,
  `password` varchar(255) NOT NULL,
  `designation` varchar(100) DEFAULT 'Staff',
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `branch` varchar(100) DEFAULT 'Management - Agargaon Branch',
  `joined_date` date DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_code`, `full_name`, `role`, `password`, `designation`, `email`, `phone`, `branch`, `joined_date`, `status`) VALUES
(1, 'ADM101', 'Asif Shariyer', 'admin', '123', 'System Administrator', 'asif.admin@coredesk.com', '01711-000101', 'Management - Agargaon Branch', '2025-01-15', 'Active'),
(2, 'SALES101', 'Shahriar Sawon', 'salesperson', '123', 'Salesperson', 'sales@coredesk.com', '01711-000102', 'Management - Agargaon Branch', '2025-03-01', 'Active'),
(3, 'INV101', 'Tanvir Hasan', 'inventory', '123', 'Inventory Specialist', 'inventory@coredesk.com', '01711-000103', 'Management - Agargaon Branch', '2025-02-10', 'Active'),
(4, 'CUST101', 'Arif Hossain', 'customer', '123', 'Customer', 'arif.h@example.com', '01711-223344', 'Online / Retail', '2025-06-20', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cust_code` (`cust_code`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `emp_code` (`emp_code`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `prod_code` (`prod_code`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`);

--
-- Indexes for table `shop_settings`
--
ALTER TABLE `shop_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_code` (`user_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
