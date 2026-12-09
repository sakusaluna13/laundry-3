-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 06:53 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laundry_kita`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `admin_id`, `action`, `created_at`) VALUES
(1, 1, 'Login admin', '2026-12-08 15:32:54'),
(2, 1, 'Login admin', '2026-12-08 15:44:06'),
(3, 1, 'Login admin', '2026-12-08 16:08:56'),
(4, 1, 'Login admin', '2026-12-08 16:17:35'),
(5, 1, 'Memperbarui status pesanan #1', '2026-12-08 16:18:12'),
(6, 1, 'Mencatat pembayaran pesanan #1 sebesar 31500', '2026-12-08 16:19:48'),
(7, 1, 'Memperbarui status pesanan #1', '2026-12-08 16:20:07');

-- --------------------------------------------------------

--
-- Table structure for table `customer_game_plays`
--

CREATE TABLE `customer_game_plays` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `game_type` enum('spin','scratch','puzzle') NOT NULL,
  `prize_id` int(11) NOT NULL,
  `prize_title` varchar(100) NOT NULL,
  `played_on` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_game_plays`
--

INSERT INTO `customer_game_plays` (`id`, `customer_phone`, `game_type`, `prize_id`, `prize_title`, `played_on`, `created_at`) VALUES
(1, '087721172986', 'spin', 2, 'Voucher Diskon 10%', '2026-12-08', '2026-12-08 16:14:41');

-- --------------------------------------------------------

--
-- Table structure for table `game_plays`
--

CREATE TABLE `game_plays` (
  `id` bigint(20) NOT NULL,
  `customer_phone` varchar(30) DEFAULT NULL,
  `game_type` enum('spin','scratch') NOT NULL,
  `prize` varchar(120) NOT NULL,
  `played_on` date NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `game_prizes`
--

CREATE TABLE `game_prizes` (
  `id` int(11) NOT NULL,
  `game_type` enum('spin','scratch','puzzle') NOT NULL,
  `title` varchar(100) NOT NULL,
  `discount_type` enum('fixed','percent') NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `weight` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `game_prizes`
--

INSERT INTO `game_prizes` (`id`, `game_type`, `title`, `discount_type`, `discount_value`, `weight`, `active`, `created_at`) VALUES
(1, 'spin', 'Voucher Diskon 5%', 'percent', 5.00, 35, 1, '2026-12-08 16:08:12'),
(2, 'spin', 'Voucher Diskon 10%', 'percent', 10.00, 25, 1, '2026-12-08 16:08:12'),
(3, 'spin', 'Voucher Diskon 15%', 'percent', 15.00, 15, 1, '2026-12-08 16:08:12'),
(4, 'spin', 'Voucher Rp5.000', 'fixed', 5000.00, 25, 1, '2026-12-08 16:08:12'),
(5, 'scratch', 'Voucher Diskon 5%', 'percent', 5.00, 35, 1, '2026-12-08 16:08:12'),
(6, 'scratch', 'Voucher Diskon 10%', 'percent', 10.00, 25, 1, '2026-12-08 16:08:12'),
(7, 'scratch', 'Voucher Diskon 15%', 'percent', 15.00, 15, 1, '2026-12-08 16:08:12'),
(8, 'scratch', 'Voucher Rp5.000', 'fixed', 5000.00, 25, 1, '2026-12-08 16:08:12'),
(9, 'puzzle', 'Voucher Diskon 5%', 'percent', 5.00, 40, 1, '2026-12-09 12:41:34'),
(10, 'puzzle', 'Voucher Diskon 10%', 'percent', 10.00, 30, 1, '2026-12-09 12:41:34'),
(11, 'puzzle', 'Voucher Diskon 15%', 'percent', 15.00, 10, 1, '2026-12-09 12:41:34'),
(12, 'puzzle', 'Voucher Rp5.000', 'fixed', 5000.00, 20, 1, '2026-12-09 12:41:34');

-- --------------------------------------------------------

--
-- Table structure for table `game_vouchers`
--

CREATE TABLE `game_vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_play_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(24) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `discount_type` enum('fixed','percent') NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `status` enum('aktif','ditukar','kedaluwarsa') NOT NULL DEFAULT 'aktif',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `redeemed_at` datetime DEFAULT NULL,
  `redeemed_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `game_vouchers`
--

INSERT INTO `game_vouchers` (`id`, `game_play_id`, `code`, `customer_phone`, `discount_type`, `discount_value`, `status`, `created_at`, `redeemed_at`, `redeemed_by`) VALUES
(1, 1, 'LK0894AD16', '087721172986', 'percent', 10.00, 'ditukar', '2026-12-08 16:14:41', '2026-12-08 16:15:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `game_voucher_redemptions`
--

CREATE TABLE `game_voucher_redemptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_voucher_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL,
  `redeemed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `game_voucher_redemptions`
--

INSERT INTO `game_voucher_redemptions` (`id`, `game_voucher_id`, `order_id`, `discount_amount`, `redeemed_at`) VALUES
(1, 1, 1, 3500.00, '2026-12-08 16:15:55');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `address` text DEFAULT NULL,
  `service_id` int(11) NOT NULL,
  `estimated_weight` decimal(8,2) NOT NULL,
  `actual_weight` decimal(8,2) DEFAULT NULL,
  `price_per_kg` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('menunggu','diproses','dicuci','dikeringkan','disetrika','siap_diambil','selesai','dibatalkan') DEFAULT 'menunggu',
  `payment_status` enum('belum_bayar','sebagian','lunas') NOT NULL DEFAULT 'belum_bayar',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `customer_name`, `phone`, `address`, `service_id`, `estimated_weight`, `actual_weight`, `price_per_kg`, `subtotal`, `total`, `status`, `payment_status`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 'LK261208CBB2', 'luna', '087721172986', 'jln baru tembung', 1, 5.00, NULL, 7000.00, 35000.00, 31500.00, 'selesai', 'lunas', '2026-12-08 16:19:48', '2026-12-08 16:15:55', '2026-12-08 16:20:07');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` enum('tunai','transfer','qris') NOT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `proof_file` varchar(255) DEFAULT NULL,
  `notes` varchar(500) DEFAULT NULL,
  `received_by` int(11) DEFAULT NULL,
  `paid_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `amount`, `method`, `reference`, `proof_file`, `notes`, `received_by`, `paid_at`, `created_at`) VALUES
(1, 1, 31500.00, 'tunai', NULL, NULL, NULL, 1, '2026-12-08 16:19:48', '2026-12-08 16:19:48');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price_per_kg` decimal(12,2) NOT NULL,
  `description` text DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `price_per_kg`, `description`, `active`) VALUES
(1, 'Cuci Reguler', 7000.00, 'Selesai dalam 2–3 hari kerja.', 1),
(2, 'Cuci Express', 12000.00, 'Prioritas pengerjaan lebih cepat.', 1),
(3, 'Cuci + Setrika', 10000.00, 'Pakaian dicuci dan disetrika rapi.', 1),
(4, 'Cuci Springbed', 10000.00, 'selesai 1 minggu', 1);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_address', 'jln terusan tembung'),
('site_name', 'Laundry Kita'),
('site_phone', '085835822252'),
('whatsapp_api_token', ''),
('whatsapp_api_url', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `username` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `status`, `last_login`, `created_at`) VALUES
(1, 'Administrator', 'admin', '$2y$12$KqRj8F1sSiKQ03YbJy2SM.dmqbk2j7HKNxOioLgaWvAGO9iOVWiXK', 'aktif', '2026-12-08 16:17:35', '2026-12-08 08:32:03');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `code` varchar(40) NOT NULL,
  `discount_type` enum('fixed','percent') NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `customer_game_plays`
--
ALTER TABLE `customer_game_plays`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_customer_daily_game` (`customer_phone`,`game_type`,`played_on`),
  ADD KEY `idx_customer_game_created` (`created_at`),
  ADD KEY `fk_customer_game_prize` (`prize_id`);

--
-- Indexes for table `game_plays`
--
ALTER TABLE `game_plays`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `game_prizes`
--
ALTER TABLE `game_prizes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_game_prizes_active` (`game_type`,`active`);

--
-- Indexes for table `game_vouchers`
--
ALTER TABLE `game_vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `uq_game_voucher_play` (`game_play_id`),
  ADD KEY `idx_game_voucher_phone` (`customer_phone`,`status`);

--
-- Indexes for table `game_voucher_redemptions`
--
ALTER TABLE `game_voucher_redemptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_game_voucher_redemption` (`game_voucher_id`),
  ADD KEY `idx_game_voucher_redemption_order` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payments_order_id` (`order_id`),
  ADD KEY `idx_payments_paid_at` (`paid_at`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `customer_game_plays`
--
ALTER TABLE `customer_game_plays`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `game_plays`
--
ALTER TABLE `game_plays`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `game_prizes`
--
ALTER TABLE `game_prizes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `game_vouchers`
--
ALTER TABLE `game_vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `game_voucher_redemptions`
--
ALTER TABLE `game_voucher_redemptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `customer_game_plays`
--
ALTER TABLE `customer_game_plays`
  ADD CONSTRAINT `fk_customer_game_prize` FOREIGN KEY (`prize_id`) REFERENCES `game_prizes` (`id`);

--
-- Constraints for table `game_vouchers`
--
ALTER TABLE `game_vouchers`
  ADD CONSTRAINT `fk_game_voucher_play` FOREIGN KEY (`game_play_id`) REFERENCES `customer_game_plays` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `game_voucher_redemptions`
--
ALTER TABLE `game_voucher_redemptions`
  ADD CONSTRAINT `fk_game_redemption_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_game_redemption_voucher` FOREIGN KEY (`game_voucher_id`) REFERENCES `game_vouchers` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
