-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 30 أبريل 2026 الساعة 21:23
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hail_quality_index`
--

-- --------------------------------------------------------

--
-- بنية الجدول `infrastructure`
--

CREATE TABLE `infrastructure` (
  `id` int(11) NOT NULL,
  `neighborhood_id` int(11) DEFAULT NULL,
  `total_poles` int(11) DEFAULT 0,
  `working_poles` int(11) DEFAULT 0,
  `total_roads_km` decimal(8,2) DEFAULT 0.00,
  `paved_roads_km` decimal(8,2) DEFAULT 0.00,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `infrastructure`
--

INSERT INTO `infrastructure` (`id`, `neighborhood_id`, `total_poles`, `working_poles`, `total_roads_km`, `paved_roads_km`, `last_updated`) VALUES
(1, 1, 45, 35, 5.20, 4.80, '2026-04-19 01:21:06'),
(2, 2, 60, 52, 6.50, 6.00, '2026-04-19 01:21:06'),
(3, 3, 80, 75, 7.80, 7.50, '2026-04-19 01:21:06'),
(4, 4, 100, 95, 9.20, 9.00, '2026-04-19 01:21:06'),
(5, 5, 85, 70, 8.00, 7.50, '2026-04-19 01:21:06'),
(6, 6, 30, 15, 3.50, 2.50, '2026-04-19 01:21:06');

-- --------------------------------------------------------

--
-- بنية الجدول `neighborhoods`
--

CREATE TABLE `neighborhoods` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `name_en` varchar(100) DEFAULT NULL,
  `area_km2` decimal(8,2) DEFAULT NULL,
  `population` int(11) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `neighborhoods`
--

INSERT INTO `neighborhoods` (`id`, `name`, `name_en`, `area_km2`, `population`, `latitude`, `longitude`, `description`, `created_at`) VALUES
(1, 'حي صبابىه', 'Sebabah', 2.50, 15000, 27.51180000, 41.72530000, 'حي سكني تاريخي في غرب حائل', '2026-04-19 01:21:06'),
(2, 'حي النقرة', 'Al-Naqrah', 3.20, 12000, 27.52340000, 41.74560000, 'حي سكني والتجاري في وسط حائل', '2026-04-19 01:21:06'),
(3, 'حي الشبيلي', 'Al-Shabili', 2.80, 18000, 27.48920000, 41.72340000, 'حي سكني حديث ', '2026-04-19 01:21:06'),
(4, 'حي الفجر', 'Al-Fagr', 4.10, 22000, 27.53450000, 41.75670000, 'حي سكني راقٍ مع مساحات خضراء', '2026-04-19 01:21:06'),
(5, 'حي الرصف', 'Al-Rasf', 3.50, 25000, 27.55670000, 41.78900000, 'حي سكني وتجاري رئيسي', '2026-04-19 01:21:06'),
(6, 'حي الشفا', 'Al-Shifa', 2.20, 8000, 27.47890000, 41.71230000, 'حي سكني في جنوب حائل', '2026-04-19 01:21:06');

-- --------------------------------------------------------

--
-- بنية الجدول `parks`
--

CREATE TABLE `parks` (
  `id` int(11) NOT NULL,
  `neighborhood_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `area_m2` decimal(10,2) DEFAULT NULL,
  `status` enum('active','maintenance','closed') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `parks`
--

INSERT INTO `parks` (`id`, `neighborhood_id`, `name`, `area_m2`, `status`, `created_at`) VALUES
(1, 1, 'حديقة صبابه', 2500.00, 'active', '2026-04-19 01:21:06'),
(2, 5, 'حديقة نجد', 1200.00, 'maintenance', '2026-04-19 01:21:06'),
(3, 4, 'حديقة البساتين', 3500.00, 'active', '2026-04-19 01:21:06'),
(4, 6, 'حديقة بلدية جنوب حايل', 800.00, 'active', '2026-04-19 01:21:06'),
(5, 2, 'حديقة الجوهرة', 4500.00, 'active', '2026-04-19 01:21:06'),
(16, 3, 'حديقة الشبيلي', 23000.00, 'active', '2026-04-30 19:14:09');

-- --------------------------------------------------------

--
-- بنية الجدول `quality_index`
--

CREATE TABLE `quality_index` (
  `id` int(11) NOT NULL,
  `neighborhood_id` int(11) DEFAULT NULL,
  `reports_score` decimal(5,2) DEFAULT 0.00,
  `parks_score` decimal(5,2) DEFAULT 0.00,
  `infrastructure_score` decimal(5,2) DEFAULT 0.00,
  `total_score` decimal(5,2) DEFAULT 0.00,
  `calculated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `quality_index`
--

INSERT INTO `quality_index` (`id`, `neighborhood_id`, `reports_score`, `parks_score`, `infrastructure_score`, `total_score`, `calculated_at`) VALUES
(1, 1, 60.00, 100.00, 77.78, 77.33, '2026-04-28 22:18:26'),
(2, 5, 50.00, 100.00, 82.35, 74.71, '2026-04-28 22:18:26'),
(4, 3, 50.00, 100.00, 93.75, 78.13, '2026-04-28 22:18:26'),
(5, 6, 0.00, 0.00, 50.00, 15.00, '2026-04-28 22:18:26'),
(7, 4, 80.00, 100.00, 95.00, 90.50, '2026-04-28 22:18:26'),
(8, 2, 60.00, 100.00, 86.67, 80.00, '2026-04-28 22:18:26');

-- --------------------------------------------------------

--
-- بنية الجدول `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `neighborhood_id` int(11) DEFAULT NULL,
  `report_type` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `reports`
--

INSERT INTO `reports` (`id`, `neighborhood_id`, `report_type`, `description`, `status`, `priority`, `created_at`, `completed_at`) VALUES
(1, 1, 'إنارة', 'عطل في أعمدة الإنارة', 'completed', 'high', '2026-04-19 01:21:06', NULL),
(2, 1, 'نظافة', 'تراكم نفايات', 'in_progress', 'medium', '2026-04-19 01:21:06', NULL),
(3, 1, 'حفر', 'حفرة في الشارع', 'pending', 'high', '2026-04-19 01:21:06', NULL),
(4, 1, 'إنارة', 'عمود إنارة معطل', 'completed', 'medium', '2026-04-19 01:21:06', NULL),
(5, 1, 'نظافة', 'حاويات ممتلئة', 'completed', 'low', '2026-04-19 01:21:06', NULL),
(6, 2, 'إنارة', 'أعمدة إنارة غير مضاءة', 'completed', 'high', '2026-04-19 01:21:06', NULL),
(7, 2, 'حفر', 'حفرة خطيرة', 'in_progress', 'high', '2026-04-19 01:21:06', NULL),
(8, 2, 'نظافة', 'موقع بناء مهمل', 'pending', 'medium', '2026-04-19 01:21:06', NULL),
(9, 2, 'حدائق', 'مطلوب صيانة', 'completed', 'low', '2026-04-19 01:21:06', NULL),
(10, 2, 'إنارة', 'كابل مكشوف', 'completed', 'high', '2026-04-19 01:21:06', NULL),
(11, 3, 'نظافة', 'موقع صحي', 'completed', 'medium', '2026-04-19 01:21:06', NULL),
(12, 3, 'إنارة', 'إضاءة ضعيفة', 'in_progress', 'medium', '2026-04-19 01:21:06', NULL),
(13, 3, 'حفر', 'حفرة في مدخل الحي', 'completed', 'high', '2026-04-19 01:21:06', NULL),
(14, 3, 'حدائق', 'طلب زراعة أشجار', 'pending', 'low', '2026-04-19 01:21:06', NULL),
(15, 4, 'إنارة', 'إضاءة ممتازة', 'completed', 'low', '2026-04-19 01:21:06', NULL),
(16, 4, 'حدائق', 'مطلوب مزيد من المقاعد', 'completed', 'low', '2026-04-19 01:21:06', NULL),
(17, 4, 'نظافة', 'حي نظيف', 'completed', 'low', '2026-04-19 01:21:06', NULL),
(18, 4, 'حفر', 'لا توجد', 'completed', 'low', '2026-04-19 01:21:06', NULL),
(19, 5, 'إنارة', 'عطل متكرر', 'in_progress', 'medium', '2026-04-19 01:21:06', NULL),
(20, 5, 'نظافة', 'منطقة تجارية', 'completed', 'medium', '2026-04-19 01:21:06', NULL),
(21, 5, 'حفر', 'حفرة صغيرة', 'pending', 'low', '2026-04-19 01:21:06', NULL),
(22, 5, 'حدائق', 'صيانة دورية', 'completed', 'medium', '2026-04-19 01:21:06', NULL),
(23, 6, 'إنارة', 'أعمدة كثيرة معطلة', 'pending', 'high', '2026-04-19 01:21:06', NULL),
(24, 6, 'حفر', 'حفرة كبيرة', 'in_progress', 'high', '2026-04-19 01:21:06', NULL),
(25, 6, 'نظافة', 'تراكم نفايات', 'pending', 'medium', '2026-04-19 01:21:06', NULL),
(26, 6, 'حدائق', 'لا توجد حدائق', 'pending', 'high', '2026-04-19 01:21:06', NULL),
(27, 4, 'نظافة', 'القمامه في الشارع', 'pending', 'high', '2026-04-19 01:40:54', NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','editor','viewer') DEFAULT 'viewer',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `status`, `created_at`, `last_login`) VALUES
(1, 'admin', 'admin@hail.gov.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير النظام', 'admin', 'active', '2026-04-19 01:21:06', '2026-04-30 19:14:53'),
(2, 'editor', 'editor@hail.gov.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'محرر البيانات', 'editor', 'active', '2026-04-19 01:21:06', '2026-04-19 01:57:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `infrastructure`
--
ALTER TABLE `infrastructure`
  ADD PRIMARY KEY (`id`),
  ADD KEY `neighborhood_id` (`neighborhood_id`);

--
-- Indexes for table `neighborhoods`
--
ALTER TABLE `neighborhoods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parks`
--
ALTER TABLE `parks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `neighborhood_id` (`neighborhood_id`);

--
-- Indexes for table `quality_index`
--
ALTER TABLE `quality_index`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `neighborhood_id` (`neighborhood_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `neighborhood_id` (`neighborhood_id`);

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
-- AUTO_INCREMENT for table `infrastructure`
--
ALTER TABLE `infrastructure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `neighborhoods`
--
ALTER TABLE `neighborhoods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `parks`
--
ALTER TABLE `parks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `quality_index`
--
ALTER TABLE `quality_index`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=135;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `infrastructure`
--
ALTER TABLE `infrastructure`
  ADD CONSTRAINT `infrastructure_ibfk_1` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `parks`
--
ALTER TABLE `parks`
  ADD CONSTRAINT `parks_ibfk_1` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `quality_index`
--
ALTER TABLE `quality_index`
  ADD CONSTRAINT `quality_index_ibfk_1` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
