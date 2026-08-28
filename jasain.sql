-- ==========================================================
-- Database Schema: jasain
-- Project: Jasain - Platform Marketplace Jasa Layanan
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `jasain` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `jasain`;

-- --------------------------------------------------------
-- 1. Table: users
-- --------------------------------------------------------
DROP TABLE IF EXISTS `support_tickets`;
DROP TABLE IF EXISTS `payroll`;
DROP TABLE IF EXISTS `earnings`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `service_categories`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `user_id` INT PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `full_name` VARCHAR(100) NOT NULL,
    `phone_number` VARCHAR(20) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `role` ENUM('admin', 'provider', 'customer') NOT NULL DEFAULT 'customer',
    `status` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Table: service_categories
-- --------------------------------------------------------
CREATE TABLE `service_categories` (
    `category_id` INT PRIMARY KEY AUTO_INCREMENT,
    `category_name` VARCHAR(100) NOT NULL,
    `description` TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Table: services
-- --------------------------------------------------------
CREATE TABLE `services` (
    `service_id` INT PRIMARY KEY AUTO_INCREMENT,
    `category_id` INT DEFAULT NULL,
    `provider_id` INT NOT NULL,
    `service_name` VARCHAR(150) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    `status` ENUM('available', 'unavailable') NOT NULL DEFAULT 'available',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`) REFERENCES `service_categories` (`category_id`) ON DELETE SET NULL,
    CONSTRAINT `fk_services_provider` FOREIGN KEY (`provider_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Table: orders
-- --------------------------------------------------------
CREATE TABLE `orders` (
    `order_id` INT PRIMARY KEY AUTO_INCREMENT,
    `customer_id` INT NOT NULL,
    `service_id` INT NOT NULL,
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `service_date` DATE DEFAULT NULL,
    `status` ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `total_amount` DECIMAL(10,2) NOT NULL,
    `notes` TEXT DEFAULT NULL,
    CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
    CONSTRAINT `fk_orders_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Table: reviews
-- --------------------------------------------------------
CREATE TABLE `reviews` (
    `review_id` INT PRIMARY KEY AUTO_INCREMENT,
    `order_id` INT NOT NULL,
    `rating` INT NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
    `comment` TEXT DEFAULT NULL,
    `review_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_reviews_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Table: earnings
-- --------------------------------------------------------
CREATE TABLE `earnings` (
    `earning_id` INT PRIMARY KEY AUTO_INCREMENT,
    `order_id` INT NOT NULL UNIQUE,
    `provider_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `earning_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `status` ENUM('pending', 'paid') NOT NULL DEFAULT 'pending',
    CONSTRAINT `fk_earnings_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
    CONSTRAINT `fk_earnings_provider` FOREIGN KEY (`provider_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Table: payroll
-- --------------------------------------------------------
CREATE TABLE `payroll` (
    `payroll_id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL,
    `payment_date` DATE NOT NULL,
    `payment_period_start` DATE NOT NULL,
    `payment_period_end` DATE NOT NULL,
    `description` TEXT DEFAULT NULL,
    `status` ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_payroll_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Table: support_tickets
-- --------------------------------------------------------
CREATE TABLE `support_tickets` (
    `ticket_id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL DEFAULT 'medium',
    `message` TEXT NOT NULL,
    `attachment` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('open', 'in_progress', 'resolved', 'closed') NOT NULL DEFAULT 'open',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_tickets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================================
-- SEED DATA (Default Accounts & Initial Data)
-- Passwords for default accounts:
-- admin     -> admin123
-- provider1 -> provider123
-- customer1 -> customer123
-- ==========================================================

-- Insert Users
INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `full_name`, `phone_number`, `address`, `role`, `status`, `created_at`) VALUES
(1, 'admin', '$2y$10$.Pv980DlCGOtNKgUM7A4JOaiBfupyBvi9pkjqIGW.MHFsmMwMd2.K', 'admin@jasain.com', 'Administrator Jasain', '081234567890', 'Jakarta, Indonesia', 'admin', 1, NOW()),
(2, 'provider1', '$2y$10$.Pv980DlCGOtNKgUM7A4JOaiBfupyBvi9pkjqIGW.MHFsmMwMd2.K', 'provider@jasain.com', 'Budi Santoso (Provider)', '081234567891', 'Bandung, Jawa Barat', 'provider', 1, NOW()),
(3, 'customer1', '$2y$10$.Pv980DlCGOtNKgUM7A4JOaiBfupyBvi9pkjqIGW.MHFsmMwMd2.K', 'customer@jasain.com', 'Siti Rahma (Customer)', '081234567892', 'Surabaya, Jawa Timur', 'customer', 1, NOW());

-- Insert Categories
INSERT INTO `service_categories` (`category_id`, `category_name`, `description`) VALUES
(1, 'Kebersihan & Rumah Tangga', 'Layanan jasa pembersihan rumah, kantor, AC, sofa, dan perawatan hunian'),
(2, 'Teknologi & Desain', 'Jasa pengembangan website, desain grafis, editing video, dan konsultasi IT'),
(3, 'Reparasi & Pertukangan', 'Jasa servis alat elektronik, instalasi listrik, plumbing, dan perbaikan perabot'),
(4, 'Edukasi & Les Privat', 'Bimbingan belajar, kursus bahasa asing, musik, dan keahlian khusus');

-- Insert Sample Services
INSERT INTO `services` (`service_id`, `category_id`, `provider_id`, `service_name`, `description`, `price`, `status`, `created_at`) VALUES
(1, 1, 2, 'Jasa Cuci AC & Maintenance', 'Pembersihan unit AC split, cek freon, dan perbaikan ringan bergaransi.', 75000.00, 'available', NOW()),
(2, 2, 2, 'Desain Logo & Branding Usaha', 'Pembuatan logo profesional siap pakai termasuk source file AI, PNG, dan PDF.', 250000.00, 'available', NOW()),
(3, 3, 2, 'Servis Mesin Cuci & Kulkas', 'Pengecekan dan penggantian komponen elektronik rumah tangga langsung di lokasi.', 150000.00, 'available', NOW());

-- Insert Sample Order
INSERT INTO `orders` (`order_id`, `customer_id`, `service_id`, `order_date`, `service_date`, `status`, `total_amount`, `notes`) VALUES
(1, 3, 1, NOW(), DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY), 'completed', 75000.00, 'Tolong datang tepat waktu pukul 10:00 WIB.');

-- Insert Sample Review
INSERT INTO `reviews` (`review_id`, `order_id`, `rating`, `comment`, `review_date`) VALUES
(1, 1, 5, 'Pelayanan sangat memuaskan, AC langsung dingin dan teknisi ramah!', NOW());

-- Insert Sample Earnings
INSERT INTO `earnings` (`earning_id`, `order_id`, `provider_id`, `amount`, `earning_date`, `status`) VALUES
(1, 1, 2, 75000.00, NOW(), 'paid');