-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 05:07 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lara_project_anika`
--

-- --------------------------------------------------------

--
-- Table structure for table `allocations`
--

CREATE TABLE `allocations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('suggested','approved','rejected') NOT NULL DEFAULT 'suggested',
  `score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `override_reason` text DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `allocations`
--

INSERT INTO `allocations` (`id`, `order_id`, `unit_id`, `status`, `score`, `approved_by`, `override_reason`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 'approved', 91.73, 3, NULL, '2026-11-24 22:20:26', '2026-11-24 22:11:21', '2026-11-24 22:20:26'),
(2, 2, 3, 'rejected', 90.19, NULL, NULL, NULL, '2026-11-24 22:11:22', '2026-11-24 22:20:26'),
(3, 2, 4, 'rejected', 88.87, NULL, NULL, NULL, '2026-11-24 22:11:22', '2026-11-24 22:20:26'),
(100, 1, 2, 'approved', 91.45, 3, NULL, '2026-11-25 22:34:24', '2026-11-25 00:21:46', '2026-11-25 22:34:24'),
(101, 1, 3, 'rejected', 89.92, NULL, NULL, NULL, '2026-11-25 00:21:46', '2026-11-25 22:34:25'),
(102, 1, 4, 'rejected', 88.60, NULL, NULL, NULL, '2026-11-25 00:21:47', '2026-11-25 22:34:25'),
(103, 3, 1, 'suggested', 80.25, NULL, NULL, NULL, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(104, 3, 2, 'suggested', 82.64, NULL, NULL, NULL, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(105, 3, 4, 'suggested', 80.25, NULL, NULL, NULL, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(106, 4, 2, 'rejected', 79.69, NULL, NULL, NULL, '2026-11-26 00:32:02', '2026-12-01 01:06:43'),
(107, 4, 3, 'approved', 95.25, 3, NULL, '2026-12-01 01:06:43', '2026-11-26 00:32:02', '2026-12-01 01:06:43'),
(108, 5, 1, 'rejected', 95.25, NULL, NULL, NULL, '2026-11-28 21:59:59', '2026-11-28 22:00:21'),
(109, 5, 2, 'rejected', 88.64, NULL, NULL, NULL, '2026-11-28 21:59:59', '2026-11-28 22:00:21'),
(110, 5, 4, 'approved', 95.25, 3, 'oy980o89yp0', '2026-11-28 22:00:21', '2026-11-28 22:00:00', '2026-11-28 22:00:21'),
(111, 6, 1, 'approved', 95.25, 3, NULL, '2026-11-28 23:02:09', '2026-11-28 23:02:02', '2026-11-28 23:02:09'),
(112, 6, 2, 'rejected', 88.64, NULL, NULL, NULL, '2026-11-28 23:02:03', '2026-11-28 23:02:09'),
(113, 6, 4, 'rejected', 93.02, NULL, NULL, NULL, '2026-11-28 23:02:03', '2026-11-28 23:02:09'),
(114, 8, 2, 'suggested', 91.61, NULL, NULL, NULL, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(115, 8, 3, 'suggested', 100.00, NULL, NULL, NULL, '2026-12-02 22:43:45', '2026-12-02 22:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `allocation_scores`
--

CREATE TABLE `allocation_scores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `allocation_id` bigint(20) UNSIGNED NOT NULL,
  `factor` varchar(50) NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `raw_score` decimal(5,2) NOT NULL,
  `weighted_score` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `allocation_scores`
--

INSERT INTO `allocation_scores` (`id`, `allocation_id`, `factor`, `weight`, `raw_score`, `weighted_score`, `created_at`, `updated_at`) VALUES
(1, 1, 'on_time', 30.00, 88.25, 26.48, '2026-11-24 22:11:21', '2026-11-24 22:11:21'),
(2, 1, 'workload', 25.00, 100.00, 25.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(3, 1, 'cost', 20.00, 100.00, 20.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(4, 1, 'history', 15.00, 75.00, 11.25, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(5, 1, 'quality', 10.00, 90.00, 9.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(6, 2, 'on_time', 30.00, 88.25, 26.48, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(7, 2, 'workload', 25.00, 100.00, 25.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(8, 2, 'cost', 20.00, 92.31, 18.46, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(9, 2, 'history', 15.00, 75.00, 11.25, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(10, 2, 'quality', 10.00, 90.00, 9.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(11, 3, 'on_time', 30.00, 88.25, 26.48, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(12, 3, 'workload', 25.00, 100.00, 25.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(13, 3, 'cost', 20.00, 85.71, 17.14, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(14, 3, 'history', 15.00, 75.00, 11.25, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(15, 3, 'quality', 10.00, 90.00, 9.00, '2026-11-24 22:11:22', '2026-11-24 22:11:22'),
(496, 100, 'on_time', 30.00, 87.35, 26.20, '2026-11-25 00:21:46', '2026-11-25 00:21:46'),
(497, 100, 'workload', 25.00, 100.00, 25.00, '2026-11-25 00:21:46', '2026-11-25 00:21:46'),
(498, 100, 'cost', 20.00, 100.00, 20.00, '2026-11-25 00:21:46', '2026-11-25 00:21:46'),
(499, 100, 'history', 15.00, 75.00, 11.25, '2026-11-25 00:21:46', '2026-11-25 00:21:46'),
(500, 100, 'quality', 10.00, 90.00, 9.00, '2026-11-25 00:21:46', '2026-11-25 00:21:46'),
(501, 101, 'on_time', 30.00, 87.35, 26.20, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(502, 101, 'workload', 25.00, 100.00, 25.00, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(503, 101, 'cost', 20.00, 92.31, 18.46, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(504, 101, 'history', 15.00, 75.00, 11.25, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(505, 101, 'quality', 10.00, 90.00, 9.00, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(506, 102, 'on_time', 30.00, 87.35, 26.20, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(507, 102, 'workload', 25.00, 100.00, 25.00, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(508, 102, 'cost', 20.00, 85.71, 17.14, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(509, 102, 'history', 15.00, 75.00, 11.25, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(510, 102, 'quality', 10.00, 90.00, 9.00, '2026-11-25 00:21:47', '2026-11-25 00:21:47'),
(511, 103, 'on_time', 30.00, 50.00, 15.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(512, 103, 'workload', 25.00, 100.00, 25.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(513, 103, 'cost', 20.00, 100.00, 20.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(514, 103, 'history', 15.00, 75.00, 11.25, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(515, 103, 'quality', 10.00, 90.00, 9.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(516, 104, 'on_time', 30.00, 80.00, 24.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(517, 104, 'workload', 25.00, 88.10, 22.02, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(518, 104, 'cost', 20.00, 81.82, 16.36, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(519, 104, 'history', 15.00, 75.00, 11.25, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(520, 104, 'quality', 10.00, 90.00, 9.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(521, 105, 'on_time', 30.00, 50.00, 15.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(522, 105, 'workload', 25.00, 100.00, 25.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(523, 105, 'cost', 20.00, 100.00, 20.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(524, 105, 'history', 15.00, 75.00, 11.25, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(525, 105, 'quality', 10.00, 90.00, 9.00, '2026-11-26 00:27:39', '2026-11-26 00:27:39'),
(526, 106, 'on_time', 30.00, 90.00, 27.00, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(527, 106, 'workload', 25.00, 64.29, 16.07, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(528, 106, 'cost', 20.00, 81.82, 16.36, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(529, 106, 'history', 15.00, 75.00, 11.25, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(530, 106, 'quality', 10.00, 90.00, 9.00, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(531, 107, 'on_time', 30.00, 100.00, 30.00, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(532, 107, 'workload', 25.00, 100.00, 25.00, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(533, 107, 'cost', 20.00, 100.00, 20.00, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(534, 107, 'history', 15.00, 75.00, 11.25, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(535, 107, 'quality', 10.00, 90.00, 9.00, '2026-11-26 00:32:02', '2026-11-26 00:32:02'),
(536, 108, 'on_time', 30.00, 100.00, 30.00, '2026-11-28 21:59:59', '2026-11-28 21:59:59'),
(537, 108, 'workload', 25.00, 100.00, 25.00, '2026-11-28 21:59:59', '2026-11-28 21:59:59'),
(538, 108, 'cost', 20.00, 100.00, 20.00, '2026-11-28 21:59:59', '2026-11-28 21:59:59'),
(539, 108, 'history', 15.00, 75.00, 11.25, '2026-11-28 21:59:59', '2026-11-28 21:59:59'),
(540, 108, 'quality', 10.00, 90.00, 9.00, '2026-11-28 21:59:59', '2026-11-28 21:59:59'),
(541, 109, 'on_time', 30.00, 100.00, 30.00, '2026-11-28 21:59:59', '2026-11-28 21:59:59'),
(542, 109, 'workload', 25.00, 88.10, 22.02, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(543, 109, 'cost', 20.00, 81.82, 16.36, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(544, 109, 'history', 15.00, 75.00, 11.25, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(545, 109, 'quality', 10.00, 90.00, 9.00, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(546, 110, 'on_time', 30.00, 100.00, 30.00, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(547, 110, 'workload', 25.00, 100.00, 25.00, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(548, 110, 'cost', 20.00, 100.00, 20.00, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(549, 110, 'history', 15.00, 75.00, 11.25, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(550, 110, 'quality', 10.00, 90.00, 9.00, '2026-11-28 22:00:00', '2026-11-28 22:00:00'),
(551, 111, 'on_time', 30.00, 100.00, 30.00, '2026-11-28 23:02:02', '2026-11-28 23:02:02'),
(552, 111, 'workload', 25.00, 100.00, 25.00, '2026-11-28 23:02:02', '2026-11-28 23:02:02'),
(553, 111, 'cost', 20.00, 100.00, 20.00, '2026-11-28 23:02:02', '2026-11-28 23:02:02'),
(554, 111, 'history', 15.00, 75.00, 11.25, '2026-11-28 23:02:02', '2026-11-28 23:02:02'),
(555, 111, 'quality', 10.00, 90.00, 9.00, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(556, 112, 'on_time', 30.00, 100.00, 30.00, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(557, 112, 'workload', 25.00, 88.10, 22.02, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(558, 112, 'cost', 20.00, 81.82, 16.36, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(559, 112, 'history', 15.00, 75.00, 11.25, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(560, 112, 'quality', 10.00, 90.00, 9.00, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(561, 113, 'on_time', 30.00, 100.00, 30.00, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(562, 113, 'workload', 25.00, 91.07, 22.77, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(563, 113, 'cost', 20.00, 100.00, 20.00, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(564, 113, 'history', 15.00, 75.00, 11.25, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(565, 113, 'quality', 10.00, 90.00, 9.00, '2026-11-28 23:02:03', '2026-11-28 23:02:03'),
(566, 114, 'on_time', 30.00, 100.00, 30.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(567, 114, 'workload', 25.00, 100.00, 25.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(568, 114, 'cost', 20.00, 81.82, 16.36, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(569, 114, 'history', 15.00, 75.00, 11.25, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(570, 114, 'quality', 10.00, 90.00, 9.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(571, 115, 'on_time', 30.00, 100.00, 30.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(572, 115, 'workload', 25.00, 100.00, 25.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(573, 115, 'cost', 20.00, 100.00, 20.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(574, 115, 'history', 15.00, 100.00, 15.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45'),
(575, 115, 'quality', 10.00, 100.00, 10.00, '2026-12-02 22:43:45', '2026-12-02 22:43:45');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `work_date` date NOT NULL,
  `status` varchar(20) NOT NULL,
  `overtime_hours` decimal(5,2) NOT NULL DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance_records`
--

INSERT INTO `attendance_records` (`id`, `tenant_id`, `employee_id`, `work_date`, `status`, `overtime_hours`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-11-30', 'half_day', 5.00, NULL, 4, '2026-11-29 23:12:57', '2026-11-29 23:12:57'),
(2, 1, 2, '2026-11-30', 'present', 1.00, NULL, 4, '2026-11-29 23:12:57', '2026-11-29 23:12:57'),
(3, 1, 1, '2026-12-01', 'paid_leave', 0.00, 'Leave request #1', 3, '2026-11-30 00:01:38', '2026-11-30 00:01:38'),
(4, 1, 1, '2026-12-02', 'paid_leave', 0.00, 'Leave request #1', 3, '2026-11-30 00:01:38', '2026-11-30 00:01:38'),
(5, 1, 1, '2026-12-03', 'paid_leave', 0.00, 'Leave request #1', 3, '2026-11-30 00:01:38', '2026-11-30 00:01:38'),
(6, 1, 1, '2026-12-04', 'paid_leave', 0.00, 'Leave request #1', 3, '2026-11-30 00:01:38', '2026-11-30 00:01:38'),
(7, 1, 3, '2026-12-04', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(8, 1, 3, '2026-12-05', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(9, 1, 3, '2026-12-06', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(10, 1, 3, '2026-12-07', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(11, 1, 3, '2026-12-08', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(12, 1, 3, '2026-12-09', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(13, 1, 3, '2026-12-10', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(14, 1, 3, '2026-12-11', 'unpaid_leave', 0.00, 'Leave request #2', 3, '2026-12-01 01:09:05', '2026-12-01 01:09:05'),
(15, 1, 1, '2026-12-11', 'unpaid_leave', 0.00, 'Leave request #3', 3, '2026-12-03 00:13:42', '2026-12-03 00:13:42'),
(16, 1, 1, '2026-12-12', 'unpaid_leave', 0.00, 'Leave request #3', 3, '2026-12-03 00:13:43', '2026-12-03 00:13:43'),
(17, 1, 1, '2026-12-13', 'unpaid_leave', 0.00, 'Leave request #3', 3, '2026-12-03 00:13:43', '2026-12-03 00:13:43'),
(18, 1, 3, '2026-12-19', 'paid_leave', 0.00, 'Leave request #4', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(19, 1, 3, '2026-12-20', 'paid_leave', 0.00, 'Leave request #4', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(20, 1, 3, '2026-12-21', 'paid_leave', 0.00, 'Leave request #4', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(21, 1, 3, '2026-12-18', 'unpaid_leave', 0.00, 'Leave request #4: not approved, counted as unpaid leave', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(22, 1, 3, '2026-12-22', 'unpaid_leave', 0.00, 'Leave request #4: not approved, counted as unpaid leave', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(23, 1, 3, '2026-12-23', 'unpaid_leave', 0.00, 'Leave request #4: not approved, counted as unpaid leave', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(24, 1, 3, '2026-12-24', 'unpaid_leave', 0.00, 'Leave request #4: not approved, counted as unpaid leave', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(25, 1, 3, '2026-12-25', 'unpaid_leave', 0.00, 'Leave request #4: not approved, counted as unpaid leave', 3, '2026-12-03 00:26:07', '2026-12-03 00:26:07'),
(26, 1, 3, '2026-12-03', 'present', 0.00, NULL, 4, '2026-12-03 00:36:34', '2026-12-03 00:36:34'),
(27, 1, 4, '2026-12-03', 'present', 0.00, NULL, 4, '2026-12-03 00:36:34', '2026-12-03 00:36:34'),
(28, 1, 2, '2026-12-03', 'present', 0.00, NULL, 4, '2026-12-03 00:36:34', '2026-12-03 00:36:34');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `subject_type` varchar(60) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `tenant_id`, `user_id`, `action`, `subject_type`, `subject_id`, `description`, `meta`, `ip_address`, `created_at`) VALUES
(1, 1, 3, 'auth.login', 'User', 3, 'User logged in', NULL, '127.0.0.1', '2026-12-01 07:02:37'),
(2, 1, 4, 'auth.login', 'User', 4, 'User logged in', NULL, '127.0.0.1', '2026-12-01 07:03:27'),
(3, 1, 12, 'auth.login', 'User', 12, 'User logged in', NULL, '127.0.0.1', '2026-12-01 07:03:55'),
(4, 1, 3, 'allocation.approved', 'Order', 4, 'Order ORD-2026-0004 allocated to unit #3', '{\"allocation_id\":107,\"unit_id\":3,\"score\":95.25,\"recommended_unit_id\":3,\"override_reason\":null}', '127.0.0.1', '2026-12-01 07:06:43'),
(5, 1, 12, 'auth.login', 'User', 12, 'User logged in', NULL, '127.0.0.1', '2026-12-01 07:11:15'),
(6, 1, 3, 'auth.login', 'User', 3, 'User logged in', NULL, '127.0.0.1', '2026-12-02 05:21:26'),
(7, 1, 3, 'employee.updated', 'Employee', 3, 'Employee EMP-0003 pay or status changed', '{\"before\":{\"basic_salary\":\"18000.00\",\"allowance\":\"1500.00\",\"overtime_rate\":\"90.00\",\"status\":\"active\",\"unit_id\":3},\"after\":{\"basic_salary\":\"18000.00\",\"allowance\":\"1500.00\",\"overtime_rate\":\"90.00\",\"status\":\"active\",\"unit_id\":2}}', '127.0.0.1', '2026-12-02 05:23:15'),
(8, 1, 3, 'employee.updated', 'Employee', 4, 'Employee EMP-0004 pay or status changed', '{\"before\":{\"basic_salary\":\"12000.00\",\"allowance\":\"3000.00\",\"overtime_rate\":\"90.00\",\"status\":\"active\",\"unit_id\":null},\"after\":{\"basic_salary\":\"12000.00\",\"allowance\":\"3000.00\",\"overtime_rate\":\"90.00\",\"status\":\"active\",\"unit_id\":2}}', '127.0.0.1', '2026-12-02 05:24:26'),
(9, 1, 3, 'auth.login', 'User', 3, 'User logged in', NULL, '127.0.0.1', '2026-12-03 04:33:28'),
(10, 1, 4, 'auth.login', 'User', 4, 'User logged in', NULL, '127.0.0.1', '2026-12-03 04:38:09'),
(11, 1, 12, 'auth.login', 'User', 12, 'User logged in', NULL, '127.0.0.1', '2026-12-03 04:38:32'),
(12, 1, 3, 'order.cancelled', 'Order', 7, 'Order ORD-2026-0007 cancelled: kijhuyiok', NULL, '127.0.0.1', '2026-12-03 04:41:09'),
(13, 1, 3, 'quotation.generated', 'Quotation', 3, 'Quotation v1 for ORD-2026-0008: ৳2,268.00', '{\"calculated_total\":2268,\"final_total\":2268,\"override_reason\":null}', '127.0.0.1', '2026-12-03 04:42:54'),
(14, 1, 3, 'quotation.accepted', 'Quotation', 3, 'Quotation v1 accepted for ORD-2026-0008', '{\"final_total\":2268}', '127.0.0.1', '2026-12-03 04:43:00'),
(15, 1, 3, 'leave.approved', 'LeaveRequest', 3, 'Leave #3: requested 3 day(s), approved 3', '{\"employee_id\":1,\"type\":\"unpaid\",\"approved_dates\":[\"2026-12-11\",\"2026-12-12\",\"2026-12-13\"],\"declined_dates\":[],\"rest_as_unpaid\":false,\"note\":null}', '127.0.0.1', '2026-12-03 06:13:43'),
(16, 1, 3, 'leave.partially_approved', 'LeaveRequest', 4, 'Leave #4: requested 8 day(s), approved 3', '{\"employee_id\":3,\"type\":\"paid\",\"approved_dates\":[\"2026-12-19\",\"2026-12-20\",\"2026-12-21\"],\"declined_dates\":[\"2026-12-18\",\"2026-12-22\",\"2026-12-23\",\"2026-12-24\",\"2026-12-25\"],\"rest_as_unpaid\":true,\"note\":\"kluikiuyt\"}', '127.0.0.1', '2026-12-03 06:26:07'),
(17, 1, 4, 'auth.login', 'User', 4, 'User logged in', NULL, '127.0.0.1', '2026-12-03 06:36:21'),
(18, 1, 5, 'auth.login', 'User', 5, 'User logged in', NULL, '127.0.0.1', '2026-12-03 06:38:39'),
(19, 1, 3, 'auth.login', 'User', 3, 'User logged in', NULL, '127.0.0.1', '2026-12-05 06:33:11'),
(20, 1, 3, 'auth.login_failed', NULL, NULL, 'Failed login attempt', '{\"email\":\"press@printnexus.test\"}', '127.0.0.1', '2026-12-05 06:53:57'),
(21, 1, 3, 'auth.login', 'User', 3, 'User logged in', NULL, '127.0.0.1', '2026-12-05 06:54:03'),
(22, 1, 3, 'auth.login', 'User', 3, 'User logged in', NULL, '127.0.0.1', '2026-12-05 07:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb', 'i:2;', 1796457344),
('laravel-cache-77de68daecd823babbb58edb1c8e14d7106e83bb:timer', 'i:1796457344;', 1796457344);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_code` varchar(30) NOT NULL,
  `name` varchar(150) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `joining_date` date NOT NULL,
  `basic_salary` decimal(12,2) NOT NULL,
  `allowance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `overtime_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid_leave_quota` smallint(5) UNSIGNED NOT NULL DEFAULT 14,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `tenant_id`, `unit_id`, `user_id`, `employee_code`, `name`, `designation`, `phone`, `joining_date`, `basic_salary`, `allowance`, `overtime_rate`, `paid_leave_quota`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 4, 'EMP-0001', 'Kamal Uddin', 'Manager', '01237924', '2021-06-03', 20000.00, 2000.00, 100.00, 14, 'active', '2026-11-29 23:07:26', '2026-11-29 23:07:26'),
(2, 1, 2, 6, 'EMP-0002', 'Riad Hasan', 'Operaor', '4543645767', '2023-11-15', 15000.00, 1000.00, 50.00, 14, 'active', '2026-11-29 23:08:50', '2026-11-29 23:08:50'),
(3, 1, 2, NULL, 'EMP-0003', 'Abdullah', 'Cutting Man', '343564', '2026-01-07', 18000.00, 1500.00, 90.00, 14, 'active', '2026-11-29 23:10:28', '2026-12-01 23:23:15'),
(4, 1, 2, NULL, 'EMP-0004', 'hassan', 'poster', '79853743985', '2023-06-13', 12000.00, 3000.00, 90.00, 14, 'active', '2026-12-01 23:24:16', '2026-12-01 23:24:26');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category` varchar(20) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `expense_date` date NOT NULL,
  `description` varchar(255) NOT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `payroll_run_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `tenant_id`, `unit_id`, `category`, `amount`, `expense_date`, `description`, `reference`, `payroll_run_id`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'payroll', 19500.00, '2026-11-30', 'Payroll 2026-11: 1 employee(s) (Unit 2)', 'PAYROLL-2026-11', 1, 5, '2026-11-30 00:05:32', '2026-11-30 00:05:32'),
(2, 1, 2, 'payroll', 38126.92, '2026-11-30', 'Payroll 2026-11: 2 employee(s) (Unit 1)', 'PAYROLL-2026-11', 1, 5, '2026-11-30 00:05:32', '2026-11-30 00:05:32');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_items`
--

CREATE TABLE `inventory_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(20) NOT NULL,
  `measure_unit` varchar(20) NOT NULL,
  `quantity` decimal(14,3) NOT NULL DEFAULT 0.000,
  `reorder_level` decimal(14,3) NOT NULL DEFAULT 0.000,
  `cost_per_unit` decimal(12,4) NOT NULL DEFAULT 0.0000,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_items`
--

INSERT INTO `inventory_items` (`id`, `tenant_id`, `sku`, `name`, `category`, `measure_unit`, `quantity`, `reorder_level`, `cost_per_unit`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'SKU PAP-A4', 'Paper01', 'paper', 'sheet', 1950.000, 500.000, 0.0166, 1, '2026-11-29 22:29:04', '2026-11-29 22:31:46');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'BDT',
  `status` enum('draft','sent','paid','overdue','cancelled') NOT NULL DEFAULT 'draft',
  `due_date` date NOT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `tenant_id`, `subscription_id`, `invoice_number`, `subtotal`, `tax`, `discount`, `amount`, `currency`, `status`, `due_date`, `paid_at`, `notes`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 'INV-2026-0001', 12000.00, 9.00, 15.00, 11994.00, 'BDT', 'paid', '2026-11-29', '2026-11-21 22:06:41', NULL, '2026-11-21 22:05:45', '2026-11-21 22:06:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_status_logs`
--

CREATE TABLE `job_status_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `production_job_id` bigint(20) UNSIGNED NOT NULL,
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `from_status` varchar(30) DEFAULT NULL,
  `to_status` varchar(30) NOT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_status_logs`
--

INSERT INTO `job_status_logs` (`id`, `production_job_id`, `actor_id`, `from_status`, `to_status`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, 'queued', 'Job created from approved allocation', '2026-11-25 22:34:25', '2026-11-25 22:34:25'),
(2, 1, 4, 'queued', 'printing', 'Stage advanced', '2026-11-25 23:15:38', '2026-11-25 23:15:38'),
(3, 2, 3, NULL, 'queued', 'Job created from approved allocation', '2026-11-28 22:00:22', '2026-11-28 22:00:22'),
(4, 3, 3, NULL, 'queued', 'Job created from approved allocation', '2026-11-28 23:02:09', '2026-11-28 23:02:09'),
(5, 3, 3, 'queued', 'printing', 'Stage advanced', '2026-11-28 23:02:35', '2026-11-28 23:02:35'),
(6, 3, 3, 'printing', 'qc', 'Stage advanced', '2026-11-28 23:02:37', '2026-11-28 23:02:37'),
(7, 3, 3, 'qc', 'ready', 'Stage advanced', '2026-11-28 23:02:39', '2026-11-28 23:02:39'),
(8, 3, 3, 'ready', 'delivered', 'Stage advanced', '2026-11-28 23:02:40', '2026-11-28 23:02:40'),
(9, 1, 4, 'printing', 'printing', 'Transfer #1 requested: Machine breakdown', '2026-11-29 22:04:50', '2026-11-29 22:04:50'),
(10, 1, 12, 'printing', 'printing', 'Transfer #1 approved', '2026-11-29 22:11:20', '2026-11-29 22:11:20'),
(11, 1, 4, 'printing', 'printing', 'Transfer #1 handed over (5000 pcs). Job is in transit', '2026-11-29 22:11:28', '2026-11-29 22:11:28'),
(12, 1, 12, 'printing', 'printing', 'Transfer #1 completed: Unit 1 to Offset Press 1 (5000 pcs)', '2026-11-29 22:11:34', '2026-11-29 22:11:34'),
(13, 4, 3, NULL, 'queued', 'Job created from approved allocation', '2026-12-01 01:06:43', '2026-12-01 01:06:43'),
(14, 4, 3, 'queued', 'printing', 'Stage advanced', '2026-12-01 01:06:54', '2026-12-01 01:06:54'),
(15, 4, 3, 'printing', 'qc', 'Stage advanced', '2026-12-01 01:06:56', '2026-12-01 01:06:56'),
(16, 4, 3, 'qc', 'ready', 'Stage advanced', '2026-12-01 01:06:58', '2026-12-01 01:06:58'),
(17, 4, 3, 'ready', 'delivered', 'Stage advanced', '2026-12-01 01:07:01', '2026-12-01 01:07:01');

-- --------------------------------------------------------

--
-- Table structure for table `job_transfers`
--

CREATE TABLE `job_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `production_job_id` bigint(20) UNSIGNED NOT NULL,
  `from_unit_id` bigint(20) UNSIGNED NOT NULL,
  `to_unit_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'requested',
  `reason` varchar(255) NOT NULL,
  `remaining_quantity` int(10) UNSIGNED NOT NULL,
  `requested_by` bigint(20) UNSIGNED DEFAULT NULL,
  `decided_by` bigint(20) UNSIGNED DEFAULT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `decision_note` varchar(255) DEFAULT NULL,
  `handover_by` bigint(20) UNSIGNED DEFAULT NULL,
  `handover_quantity` int(10) UNSIGNED DEFAULT NULL,
  `handover_note` varchar(255) DEFAULT NULL,
  `handed_over_at` timestamp NULL DEFAULT NULL,
  `received_by` bigint(20) UNSIGNED DEFAULT NULL,
  `received_quantity` int(10) UNSIGNED DEFAULT NULL,
  `receive_note` varchar(255) DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_transfers`
--

INSERT INTO `job_transfers` (`id`, `tenant_id`, `production_job_id`, `from_unit_id`, `to_unit_id`, `status`, `reason`, `remaining_quantity`, `requested_by`, `decided_by`, `decided_at`, `decision_note`, `handover_by`, `handover_quantity`, `handover_note`, `handed_over_at`, `received_by`, `received_quantity`, `receive_note`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 1, 'completed', 'Machine breakdown', 5000, 4, 12, '2026-11-29 22:11:20', NULL, 4, 5000, NULL, '2026-11-29 22:11:28', 12, 5000, NULL, '2026-11-29 22:11:34', '2026-11-29 22:04:50', '2026-11-29 22:11:34');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(10) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days` smallint(5) UNSIGNED NOT NULL,
  `approved_days` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `approved_dates` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`approved_dates`)),
  `rest_as_unpaid` tinyint(1) NOT NULL DEFAULT 0,
  `reason` varchar(255) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `requested_by` bigint(20) UNSIGNED DEFAULT NULL,
  `decided_by` bigint(20) UNSIGNED DEFAULT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `decision_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `tenant_id`, `employee_id`, `type`, `start_date`, `end_date`, `days`, `approved_days`, `approved_dates`, `rest_as_unpaid`, `reason`, `status`, `requested_by`, `decided_by`, `decided_at`, `decision_note`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'paid', '2026-12-01', '2026-12-04', 4, 4, NULL, 0, 'sedfrdeg', 'approved', 4, 3, '2026-11-30 00:01:38', NULL, '2026-11-30 00:01:18', '2026-11-30 00:01:38'),
(2, 1, 3, 'unpaid', '2026-12-04', '2026-12-11', 8, 8, NULL, 0, 'gfdfhg', 'approved', 3, 3, '2026-12-01 01:09:05', NULL, '2026-12-01 01:08:34', '2026-12-01 01:09:05'),
(3, 1, 1, 'unpaid', '2026-12-11', '2026-12-13', 3, 3, '[\"2026-12-11\",\"2026-12-12\",\"2026-12-13\"]', 0, 'frdrgdfrh', 'approved', 3, 3, '2026-12-03 00:13:42', NULL, '2026-12-02 23:08:29', '2026-12-03 00:13:42'),
(4, 1, 3, 'paid', '2026-12-18', '2026-12-25', 8, 3, '[\"2026-12-19\",\"2026-12-20\",\"2026-12-21\"]', 1, 'ytjytj', 'partially_approved', 3, 3, '2026-12-03 00:26:07', 'kluikiuyt', '2026-12-03 00:25:40', '2026-12-03 00:26:07');

-- --------------------------------------------------------

--
-- Table structure for table `machines`
--

CREATE TABLE `machines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `process_type` varchar(30) NOT NULL,
  `capacity_per_day` int(10) UNSIGNED NOT NULL,
  `cost_per_unit` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `status` enum('active','maintenance','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machines`
--

INSERT INTO `machines` (`id`, `tenant_id`, `unit_id`, `name`, `process_type`, `capacity_per_day`, `cost_per_unit`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Heidelberg SM74', 'offset', 8000, 0.4500, 'active', '2026-11-26 00:24:08', '2026-11-26 00:24:08'),
(2, 1, 2, 'Komori L40', 'offset', 6000, 0.5500, 'active', '2026-11-26 00:24:08', '2026-11-26 00:24:08'),
(3, 1, 2, 'HP Indigo', 'digital', 2000, 1.1000, 'active', '2026-11-26 00:24:08', '2026-11-26 00:24:08'),
(4, 1, 3, 'Ricoh Pro C9200', 'digital', 3000, 0.9000, 'active', '2026-11-26 00:24:08', '2026-11-26 00:24:08'),
(5, 1, 4, 'Heidelberg SM74', 'offset', 8000, 0.4500, 'active', '2026-11-26 00:24:08', '2026-11-26 00:24:08');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_14_065438_create_users_table', 2),
(5, '2026_11_15_034611_create_permission_tables', 3),
(6, '2026_11_16_064449_create_plans_table', 4),
(7, '2026_11_19_113715_create_tenants_table', 5),
(8, '2026_11_21_035809_create_units_table', 6),
(9, '2026_11_22_033621_create_subscriptions_table', 7),
(10, '2026_11_22_034658_create_invoices_table', 8),
(11, '2026_11_22_034737_create_payments_table', 9),
(12, '2026_11_24_043538_create_orders_table', 10),
(13, '2026_11_24_043737_create_order_items_table', 11),
(14, '2026_11_24_043801_create_allocations_table', 12),
(15, '2026_11_24_043830_create_allocation_scores_table', 13),
(16, '2026_11_25_040613_create_production_jobs_table', 14),
(17, '2026_11_26_041232_create_job_status_logs_table', 15),
(18, '2026_11_26_060927_create_machines_table', 16),
(19, '2026_11_26_060944_add_process_type_to_order_items_table', 16),
(20, '2026_11_29_033652_create_pricing_rules_table', 17),
(21, '2026_11_29_033702_create_quotations_table', 17),
(22, '2026_11_29_033715_add_cancel_columns_to_orders_table', 17),
(23, '2026_11_29_041952_add_customer_fields_to_users_table', 18),
(24, '2026_11_29_042002_create_order_files_table', 18),
(25, '2026_11_30_031625_create_order_invoices_table', 19),
(26, '2026_11_30_031646_create_order_payments_table', 19),
(27, '2026_11_30_034925_create_job_transfers_table', 20),
(28, '2026_11_30_041530_create_inventory_items_table', 21),
(29, '2026_11_30_041608_create_stock_movements_table', 21),
(30, '2026_11_30_044202_create_hr_tables', 22),
(31, '2026_11_30_064345_make_order_number_unique_per_tenant', 23),
(32, '2026_11_30_064517_create_audit_logs_table', 24),
(33, '2026_12_02_051253_add_partial_approval_to_leave_requests', 25),
(34, '2026_12_05_063349_add_tracking_code_to_orders_table', 26);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 10),
(3, 'App\\Models\\User', 4),
(3, 'App\\Models\\User', 12),
(4, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(6, 'App\\Models\\User', 7),
(6, 'App\\Models\\User', 8),
(6, 'App\\Models\\User', 9),
(6, 'App\\Models\\User', 11);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_number` varchar(50) NOT NULL,
  `tracking_code` varchar(12) DEFAULT NULL,
  `status` enum('draft','quoted','confirmed','allocated','in_production','qc','ready','delivered','cancelled') NOT NULL DEFAULT 'draft',
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `deadline` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `tenant_id`, `customer_id`, `order_number`, `tracking_code`, `status`, `total_amount`, `deadline`, `notes`, `cancelled_at`, `cancel_reason`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, NULL, 'ORD-2026-0001', 'PNMTE24E45', 'in_production', 50000.00, '2026-12-01', NULL, NULL, NULL, '2026-11-23 22:56:30', '2026-11-25 23:15:38', NULL),
(2, 1, NULL, 'ORD-2026-0002', 'P9L38S78V9', 'allocated', 50000.00, '2026-12-01', NULL, NULL, NULL, '2026-11-23 22:59:33', '2026-11-24 22:11:45', NULL),
(3, 1, NULL, 'ORD-2026-0003', 'TJZV2VDQYC', 'confirmed', 0.00, '2026-11-27', NULL, NULL, NULL, '2026-11-26 00:27:38', '2026-11-26 00:27:38', NULL),
(4, 1, NULL, 'ORD-2026-0004', 'JPPM6ZS4BJ', 'delivered', 0.00, '2026-12-03', NULL, NULL, NULL, '2026-11-26 00:32:01', '2026-12-01 01:07:01', NULL),
(5, 1, NULL, 'ORD-2026-0005', 'NJR5ZVMRFM', 'allocated', 5670.00, '2026-12-06', NULL, NULL, NULL, '2026-11-28 21:59:18', '2026-11-28 22:00:21', NULL),
(6, 1, 11, 'ORD-2026-0006', 'ASQV4K6BYT', 'delivered', 1134.00, '2026-12-09', NULL, NULL, NULL, '2026-11-28 22:59:35', '2026-11-28 23:02:40', NULL),
(7, 1, 7, 'ORD-2026-0007', 'WDL787SZER', 'cancelled', 0.00, '2026-12-15', NULL, '2026-12-02 22:41:09', 'kijhuyiok', '2026-12-02 22:36:44', '2026-12-02 22:41:09', NULL),
(8, 1, 11, 'ORD-2026-0008', '7J35KAHDBL', 'confirmed', 2268.00, '2026-12-18', '23e4r3w5r', NULL, NULL, '2026-12-02 22:41:42', '2026-12-02 22:43:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_files`
--

CREATE TABLE `order_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `object_key` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `size` bigint(20) UNSIGNED NOT NULL,
  `checksum` varchar(64) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_files`
--

INSERT INTO `order_files` (`id`, `tenant_id`, `order_id`, `uploaded_by`, `version`, `original_name`, `object_key`, `mime_type`, `size`, `checksum`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 11, 1, 'logo1.jpg', 'tenants/1/orders/6/H6BzrBTVfy7hBfUUwUJoZKp6WGbnoECilJkIU9OW.jpg', 'image/jpeg', 14202, '1f9f347d2f5b94f98d175de3c9b0d576cc39833033133ff8bcb61e179b058f1f', '2026-11-28 22:59:35', '2026-11-28 22:59:35'),
(2, 1, 7, 3, 1, 'logo1(1).jpg', 'tenants/1/orders/7/8Ip6MIsmJ3tC72mWFkd5zrCSgJgceJQB8HoiabDz.jpg', 'image/jpeg', 14202, '1f9f347d2f5b94f98d175de3c9b0d576cc39833033133ff8bcb61e179b058f1f', '2026-12-02 22:39:27', '2026-12-02 22:39:27');

-- --------------------------------------------------------

--
-- Table structure for table `order_invoices`
--

CREATE TABLE `order_invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `invoice_number` varchar(30) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `cost_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'issued',
  `lines` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`lines`)),
  `notes` text DEFAULT NULL,
  `void_reason` varchar(255) DEFAULT NULL,
  `voided_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_invoices`
--

INSERT INTO `order_invoices` (`id`, `tenant_id`, `order_id`, `customer_id`, `invoice_number`, `issue_date`, `due_date`, `subtotal`, `tax_amount`, `discount`, `total`, `paid_amount`, `cost_amount`, `status`, `lines`, `notes`, `void_reason`, `voided_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 11, 'INV-2026-0001', '2026-11-30', '2026-12-15', 1080.00, 54.00, 0.00, 1134.00, 1134.00, 900.00, 'paid', '[{\"product_name\":\"Business Cards\",\"quantity\":1000,\"unit_price\":1.13,\"total_price\":1134}]', NULL, NULL, NULL, 5, '2026-11-29 21:44:37', '2026-11-29 21:46:29');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `process_type` varchar(30) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `size` varchar(50) DEFAULT NULL,
  `paper_type` varchar(100) DEFAULT NULL,
  `finishing` varchar(100) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `process_type`, `quantity`, `size`, `paper_type`, `finishing`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 1, 'Poster 5000 pcs', NULL, 5000, 'A3', 'Art Paper 150gsm', NULL, 0.00, 0.00, '2026-11-23 22:56:30', '2026-11-23 22:56:30'),
(2, 3, 'efrewargt', 'offset', 7000, NULL, NULL, NULL, 0.00, 0.00, '2026-11-26 00:27:38', '2026-11-26 00:27:38'),
(3, 4, 'hjghj', 'digital', 1000, NULL, NULL, NULL, 0.00, 0.00, '2026-11-26 00:32:01', '2026-11-26 00:32:01'),
(4, 5, 'tyrtuy', 'offset', 5000, NULL, NULL, NULL, 1.13, 5670.00, '2026-11-28 21:59:18', '2026-11-28 21:59:48'),
(5, 6, 'Business Cards', 'offset', 1000, NULL, NULL, NULL, 1.13, 1134.00, '2026-11-28 22:59:35', '2026-11-28 23:01:08'),
(6, 7, 'efrewargt', 'offset', 1000, NULL, NULL, NULL, 0.00, 0.00, '2026-12-02 22:36:44', '2026-12-02 22:36:44'),
(7, 8, 'uyikfyuio87y', 'digital', 2000, NULL, NULL, NULL, 1.13, 2268.00, '2026-12-02 22:41:42', '2026-12-02 22:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

CREATE TABLE `order_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_invoice_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` varchar(20) NOT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `idempotency_key` varchar(64) NOT NULL,
  `paid_at` date NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`id`, `tenant_id`, `order_invoice_id`, `amount`, `method`, `reference`, `idempotency_key`, `paid_at`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 500.00, 'bkash', 'TXN-1001', '21af759d-9d1f-475c-8fc6-349ea3d7eafc', '2026-11-30', NULL, 5, '2026-11-29 21:45:55', '2026-11-29 21:45:55'),
(2, 1, 1, 634.00, 'cash', 'TXN-1001', 'c042207c-5fb3-46cd-9cd6-46294440f18d', '2026-11-30', NULL, 5, '2026-11-29 21:46:29', '2026-11-29 21:46:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'BDT',
  `payment_method` varchar(50) NOT NULL,
  `payment_reference` varchar(100) NOT NULL,
  `status` enum('pending','completed','failed','refunded') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `tenant_id`, `amount`, `currency`, `payment_method`, `payment_reference`, `status`, `paid_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 11994.00, 'BDT', 'bkash', 'rewtery5y', 'completed', '2026-11-21 22:06:41', NULL, '2026-11-21 22:06:41', '2026-11-21 22:06:41');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_items`
--

CREATE TABLE `payroll_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `payroll_run_id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_code` varchar(30) NOT NULL,
  `employee_name` varchar(150) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `basic` decimal(12,2) NOT NULL,
  `allowance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `overtime_hours` decimal(6,2) NOT NULL DEFAULT 0.00,
  `overtime_pay` decimal(12,2) NOT NULL DEFAULT 0.00,
  `bonus` decimal(12,2) NOT NULL DEFAULT 0.00,
  `absent_days` decimal(5,1) NOT NULL DEFAULT 0.0,
  `unpaid_leave_days` decimal(5,1) NOT NULL DEFAULT 0.0,
  `absence_deduction` decimal(12,2) NOT NULL DEFAULT 0.00,
  `other_deduction` decimal(12,2) NOT NULL DEFAULT 0.00,
  `other_deduction_note` varchar(255) DEFAULT NULL,
  `gross` decimal(12,2) NOT NULL,
  `total_deductions` decimal(12,2) NOT NULL,
  `net` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_items`
--

INSERT INTO `payroll_items` (`id`, `tenant_id`, `payroll_run_id`, `employee_id`, `unit_id`, `employee_code`, `employee_name`, `designation`, `basic`, `allowance`, `overtime_hours`, `overtime_pay`, `bonus`, `absent_days`, `unpaid_leave_days`, `absence_deduction`, `other_deduction`, `other_deduction_note`, `gross`, `total_deductions`, `net`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, 3, 'EMP-0003', 'Abdullah', 'Cutting Man', 18000.00, 1500.00, 0.00, 0.00, 0.00, 0.0, 0.0, 0.00, 0.00, NULL, 19500.00, 0.00, 19500.00, '2026-11-30 00:03:54', '2026-11-30 00:03:54'),
(2, 1, 1, 1, 2, 'EMP-0001', 'Kamal Uddin', 'Manager', 20000.00, 2000.00, 5.00, 500.00, 0.00, 0.5, 0.0, 423.08, 0.00, NULL, 22500.00, 423.08, 22076.92, '2026-11-30 00:03:54', '2026-11-30 00:03:54'),
(3, 1, 1, 2, 2, 'EMP-0002', 'Riad Hasan', 'Operaor', 15000.00, 1000.00, 1.00, 50.00, 0.00, 0.0, 0.0, 0.00, 0.00, NULL, 16050.00, 0.00, 16050.00, '2026-11-30 00:03:54', '2026-11-30 00:03:54'),
(4, 1, 2, 3, 2, 'EMP-0003', 'Abdullah', 'Cutting Man', 18000.00, 1500.00, 0.00, 0.00, 0.00, 0.0, 13.0, 9750.00, 0.00, NULL, 19500.00, 9750.00, 9750.00, '2026-12-03 00:39:02', '2026-12-03 00:40:50'),
(5, 1, 2, 4, 2, 'EMP-0004', 'hassan', 'poster', 12000.00, 3000.00, 0.00, 0.00, 0.00, 0.0, 0.0, 0.00, 0.00, NULL, 15000.00, 0.00, 15000.00, '2026-12-03 00:39:02', '2026-12-03 00:40:50'),
(6, 1, 2, 1, 2, 'EMP-0001', 'Kamal Uddin', 'Manager', 20000.00, 2000.00, 0.00, 0.00, 0.00, 0.0, 3.0, 2538.46, 0.00, NULL, 22000.00, 2538.46, 19461.54, '2026-12-03 00:39:02', '2026-12-03 00:40:50'),
(7, 1, 2, 2, 2, 'EMP-0002', 'Riad Hasan', 'Operaor', 15000.00, 1000.00, 0.00, 0.00, 0.00, 0.0, 0.0, 0.00, 0.00, NULL, 16000.00, 0.00, 16000.00, '2026-12-03 00:39:02', '2026-12-03 00:40:50');

-- --------------------------------------------------------

--
-- Table structure for table `payroll_runs`
--

CREATE TABLE `payroll_runs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `period` varchar(7) NOT NULL,
  `working_days` tinyint(3) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'draft',
  `total_gross` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_deductions` decimal(14,2) NOT NULL DEFAULT 0.00,
  `total_net` decimal(14,2) NOT NULL DEFAULT 0.00,
  `notes` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `paid_by` bigint(20) UNSIGNED DEFAULT NULL,
  `paid_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payroll_runs`
--

INSERT INTO `payroll_runs` (`id`, `tenant_id`, `period`, `working_days`, `status`, `total_gross`, `total_deductions`, `total_net`, `notes`, `created_by`, `approved_by`, `approved_at`, `paid_by`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11', 26, 'paid', 58050.00, 423.08, 57626.92, NULL, 5, 3, '2026-11-30 00:05:19', 5, '2026-11-30', '2026-11-30 00:03:54', '2026-11-30 00:05:32'),
(2, 1, '2026-12', 26, 'draft', 72500.00, 12288.46, 60211.54, NULL, 5, NULL, NULL, NULL, NULL, '2026-12-03 00:39:02', '2026-12-03 00:39:02');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'tenants.view', 'web', '2026-11-14 21:57:00', '2026-11-14 21:57:00'),
(2, 'tenants.create', 'web', '2026-11-14 21:57:00', '2026-11-14 21:57:00'),
(3, 'tenants.update', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(4, 'tenants.suspend', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(5, 'users.view', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(6, 'users.create', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(7, 'users.update', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(8, 'users.delete', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(9, 'units.view', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(10, 'units.create', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(11, 'units.update', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(12, 'orders.view', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(13, 'orders.create', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(14, 'orders.update', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(15, 'orders.confirm', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(16, 'orders.allocate', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(17, 'jobs.view', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(18, 'jobs.update', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(19, 'jobs.transfer', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(20, 'inventory.view', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(21, 'inventory.create', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(22, 'inventory.update', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(23, 'invoices.view', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(24, 'invoices.create', 'web', '2026-11-14 21:57:01', '2026-11-14 21:57:01'),
(25, 'payments.create', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(26, 'expenses.view', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(27, 'employees.view', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(28, 'employees.create', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(29, 'payroll.view', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(30, 'payroll.approve', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(31, 'reports.unit', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(32, 'reports.platform', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02');

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `currency` varchar(3) NOT NULL DEFAULT 'BDT',
  `billing_cycle` enum('monthly','yearly') NOT NULL DEFAULT 'monthly',
  `limits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`limits`)),
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `trial_days` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plans`
--

INSERT INTO `plans` (`id`, `code`, `name`, `description`, `price`, `currency`, `billing_cycle`, `limits`, `features`, `trial_days`, `is_active`, `sort_order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'starter', 'Starter', 'Perfect for small printing presses getting started.', 5000.00, 'BDT', 'monthly', '{\"units\":3,\"users\":20,\"storage_gb\":5,\"orders_per_month\":100}', '{\"reports\":true,\"api_access\":false,\"custom_domain\":false,\"priority_support\":false}', 14, 1, 1, '2026-11-16 00:53:15', '2026-11-16 00:53:15', NULL),
(2, 'business', 'Business', 'Full-featured plan for growing presses with 7 units.', 15000.00, 'BDT', 'monthly', '{\"units\":7,\"users\":50,\"storage_gb\":25,\"orders_per_month\":1000}', '{\"reports\":true,\"api_access\":true,\"custom_domain\":true,\"priority_support\":false}', 14, 1, 2, '2026-11-16 00:53:15', '2026-11-16 00:53:15', NULL),
(3, 'enterprise', 'Enterprise', 'Unlimited scale for large printing groups.', 50000.00, 'BDT', 'monthly', '{\"units\":20,\"users\":200,\"storage_gb\":100,\"orders_per_month\":10000}', '{\"reports\":true,\"api_access\":true,\"custom_domain\":true,\"priority_support\":true}', 30, 1, 3, '2026-11-16 00:53:15', '2026-11-16 00:53:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pricing_rules`
--

CREATE TABLE `pricing_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `process_type` varchar(30) NOT NULL,
  `material_cost` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `printing_cost` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `finishing_cost` decimal(10,4) NOT NULL DEFAULT 0.0000,
  `profit_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `tax_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pricing_rules`
--

INSERT INTO `pricing_rules` (`id`, `tenant_id`, `process_type`, `material_cost`, `printing_cost`, `finishing_cost`, `profit_percent`, `tax_percent`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'offset', 0.3000, 0.5000, 0.1000, 20.00, 5.00, 1, '2026-11-28 21:58:23', '2026-11-28 21:58:23'),
(2, 1, 'digital', 0.3000, 0.5000, 0.1000, 20.00, 5.00, 1, '2026-12-02 22:42:41', '2026-12-02 22:42:41');

-- --------------------------------------------------------

--
-- Table structure for table `production_jobs`
--

CREATE TABLE `production_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `job_number` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `status` enum('queued','printing','qc','ready','delivered') NOT NULL DEFAULT 'queued',
  `rework_count` int(11) NOT NULL DEFAULT 0,
  `completed_at` timestamp NULL DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_jobs`
--

INSERT INTO `production_jobs` (`id`, `unit_id`, `order_id`, `job_number`, `quantity`, `status`, `rework_count`, `completed_at`, `deadline`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'JOB-2026-0001', 5000, 'printing', 0, NULL, '2026-12-01', '2026-11-25 22:34:25', '2026-11-29 22:11:34'),
(2, 4, 5, 'JOB-2026-0002', 5000, 'queued', 0, NULL, '2026-12-06', '2026-11-28 22:00:22', '2026-11-28 22:00:22'),
(3, 1, 6, 'JOB-2026-0003', 1000, 'delivered', 0, '2026-11-28 23:02:40', '2026-12-09', '2026-11-28 23:02:09', '2026-11-28 23:02:40'),
(4, 3, 4, 'JOB-2026-0004', 1000, 'delivered', 0, '2026-12-01 01:07:01', '2026-12-03', '2026-12-01 01:06:43', '2026-12-01 01:07:01');

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'sent',
  `subtotal` decimal(12,2) NOT NULL,
  `profit_amount` decimal(12,2) NOT NULL,
  `tax_amount` decimal(12,2) NOT NULL,
  `calculated_total` decimal(12,2) NOT NULL,
  `final_total` decimal(12,2) NOT NULL,
  `override_reason` varchar(255) DEFAULT NULL,
  `breakdown` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`breakdown`)),
  `valid_until` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `accepted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `accepted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`id`, `tenant_id`, `order_id`, `version`, `status`, `subtotal`, `profit_amount`, `tax_amount`, `calculated_total`, `final_total`, `override_reason`, `breakdown`, `valid_until`, `notes`, `created_by`, `accepted_by`, `accepted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 1, 'accepted', 4500.00, 900.00, 270.00, 5670.00, 5670.00, NULL, '{\"lines\":[{\"item_id\":4,\"product_name\":\"tyrtuy\",\"process_type\":\"offset\",\"quantity\":5000,\"material\":1500,\"printing\":2500,\"finishing\":500,\"base\":4500,\"profit_percent\":20,\"profit\":900,\"tax_percent\":5,\"tax\":270,\"total\":5670}]}', '2026-12-06', NULL, 3, 3, '2026-11-28 21:59:48', '2026-11-28 21:59:24', '2026-11-28 21:59:48'),
(2, 1, 6, 1, 'accepted', 900.00, 180.00, 54.00, 1134.00, 1134.00, NULL, '{\"lines\":[{\"item_id\":5,\"product_name\":\"Business Cards\",\"process_type\":\"offset\",\"quantity\":1000,\"material\":300,\"printing\":500,\"finishing\":100,\"base\":900,\"profit_percent\":20,\"profit\":180,\"tax_percent\":5,\"tax\":54,\"total\":1134}]}', '2026-12-06', NULL, 3, 3, '2026-11-28 23:01:08', '2026-11-28 23:01:04', '2026-11-28 23:01:08'),
(3, 1, 8, 1, 'accepted', 1800.00, 360.00, 108.00, 2268.00, 2268.00, NULL, '{\"lines\":[{\"item_id\":7,\"product_name\":\"uyikfyuio87y\",\"process_type\":\"digital\",\"quantity\":2000,\"material\":600,\"printing\":1000,\"finishing\":200,\"base\":1800,\"profit_percent\":20,\"profit\":360,\"tax_percent\":5,\"tax\":108,\"total\":2268}]}', '2026-12-10', NULL, 3, 3, '2026-12-02 22:43:00', '2026-12-02 22:42:54', '2026-12-02 22:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'platform_admin', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(2, 'press_responsible', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(3, 'unit_manager', 'web', '2026-11-14 21:57:02', '2026-11-14 21:57:02'),
(4, 'accountant', 'web', '2026-11-14 21:57:03', '2026-11-14 21:57:03'),
(5, 'operator', 'web', '2026-11-14 21:57:03', '2026-11-14 21:57:03'),
(6, 'customer', 'web', '2026-11-14 21:57:03', '2026-11-14 21:57:03');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 2),
(9, 3),
(10, 2),
(11, 2),
(12, 2),
(12, 3),
(12, 4),
(12, 6),
(13, 2),
(13, 6),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(17, 3),
(17, 5),
(18, 2),
(18, 3),
(18, 5),
(19, 2),
(19, 3),
(20, 2),
(20, 3),
(20, 5),
(23, 2),
(23, 4),
(23, 6),
(24, 4),
(25, 4),
(26, 4),
(27, 2),
(27, 3),
(29, 4),
(30, 4),
(31, 2),
(31, 3),
(31, 4),
(32, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('uCM8q6VvdibPCfiSyE5VxQ4IwopeeixrosN0umna', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNDhTZTI0TUNzbDZGdVdpRmtYdW01cUs5RXRieHRBSjN1aWhyTVNzZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9kdWN0aW9uL2pvYnMvNC9jYXJkIjtzOjU6InJvdXRlIjtzOjk6ImpvYnMuY2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImRlNDBkZTRkNTg0YTE4NmI5ZDUzNjgyYmM5YjU2NTIwZjA4NjEwNzUzMTVkMjZjNjU0N2Y5MzczZjczMzExN2YiO30=', 1796457600);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `inventory_item_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(20) NOT NULL,
  `qty_delta` decimal(14,3) NOT NULL,
  `balance_after` decimal(14,3) NOT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `production_job_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reference` varchar(100) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `tenant_id`, `inventory_item_id`, `type`, `qty_delta`, `balance_after`, `unit_id`, `production_job_id`, `reference`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'receipt', 2000.000, 2000.000, NULL, NULL, 'Opening balance', NULL, 3, '2026-11-29 22:29:04', '2026-11-29 22:29:04'),
(2, 1, 1, 'issue', -1800.000, 200.000, 1, 1, 'JOB-2026-0001', NULL, 3, '2026-11-29 22:30:31', '2026-11-29 22:30:31'),
(3, 1, 1, 'receipt', 1800.000, 2000.000, NULL, 1, 'JOB-2026-0001', NULL, 3, '2026-11-29 22:31:07', '2026-11-29 22:31:07'),
(4, 1, 1, 'scrap', -50.000, 1950.000, 1, 1, 'JOB-2026-0001', NULL, 3, '2026-11-29 22:31:46', '2026-11-29 22:31:46');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('trial','active','past_due','cancelled','expired') NOT NULL DEFAULT 'trial',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'BDT',
  `billing_cycle` enum('monthly','yearly') NOT NULL DEFAULT 'monthly',
  `auto_renew` tinyint(1) NOT NULL DEFAULT 1,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `tenant_id`, `plan_id`, `status`, `starts_at`, `ends_at`, `cancelled_at`, `amount`, `currency`, `billing_cycle`, `auto_renew`, `payment_method`, `payment_reference`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 3, 'active', '2026-11-21 22:05:05', '2027-01-21 22:05:05', NULL, 50000.00, 'BDT', 'monthly', 1, NULL, NULL, '2026-11-21 22:05:05', '2026-11-21 22:06:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('trial','active','suspended','cancelled','expired') NOT NULL DEFAULT 'trial',
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `suspension_reason` text DEFAULT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `slug`, `name`, `email`, `phone`, `plan_id`, `status`, `trial_ends_at`, `suspended_at`, `suspension_reason`, `settings`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'sagarika-press', 'Sagarika Printing Press', 'owner@abcpress.com', '+8801711111111', 3, 'active', NULL, NULL, NULL, '{\"timezone\":\"Asia\\/Dhaka\",\"currency\":\"BDT\"}', '2026-11-19 05:42:07', '2026-11-21 22:05:05', NULL),
(2, 'tohura-print', 'Tohura Print House', 'owner@xyzprint.com', '+8801722222222', 1, 'trial', '2026-12-03 05:42:07', NULL, NULL, '{\"timezone\":\"Asia\\/Dhaka\",\"currency\":\"BDT\"}', '2026-11-19 05:42:07', '2026-11-19 05:42:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive','maintenance') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `tenant_id`, `name`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Offset Press 1', 'Main offset printing machine', 'active', '2026-11-21 00:12:53', '2026-11-25 22:51:48', NULL),
(2, 1, 'Unit 1', 'rktlrklgtr', 'active', '2026-11-23 22:57:09', '2026-11-23 23:04:27', NULL),
(3, 1, 'Unit 2', NULL, 'active', '2026-11-23 22:57:09', '2026-11-23 22:57:09', NULL),
(4, 1, 'Unit 3', NULL, 'active', '2026-11-23 22:57:09', '2026-11-23 22:57:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `company_name` varchar(150) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('platform_admin','press_responsible','unit_manager','accountant','operator','customer') NOT NULL DEFAULT 'customer',
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `tenant_id`, `name`, `email`, `phone`, `company_name`, `email_verified_at`, `password`, `role`, `status`, `unit_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Test', 'test@test.com', NULL, NULL, NULL, '$2y$12$LUO479qe8Xnn8Wew6KxCnu2sMUXexP1YLlzFny5qQaPwerz9a/oWm', 'operator', 'active', NULL, NULL, '2026-11-14 02:13:40', '2026-11-14 02:13:40'),
(2, NULL, 'Platform Admin', 'admin@printnexus.test', NULL, NULL, NULL, '$2y$12$EJCoioFeSylhqL.CdoXotePu05OWpqfc/.vrDAGWNyd2KyaOzvRLK', 'platform_admin', 'active', NULL, NULL, '2026-11-14 22:00:12', '2026-11-25 02:01:25'),
(3, 1, 'Press Responsible', 'press@printnexus.test', NULL, NULL, NULL, '$2y$12$0xCP2mq51pFe8aYQmN3yS.WnZqiDl698HVbB6uSG64InzaBlViiG6', 'press_responsible', 'active', NULL, NULL, '2026-11-14 22:00:12', '2026-11-25 02:01:26'),
(4, 1, 'Unit Manager', 'manager@printnexus.test', NULL, NULL, NULL, '$2y$12$.STos2e0U5pReLcDk9UffuXE6NatrEUElOhFgdSJloo09I94C2aXa', 'unit_manager', 'active', 2, NULL, '2026-11-14 22:00:12', '2026-11-25 23:11:57'),
(5, 1, 'Accountant', 'accountant@printnexus.test', NULL, NULL, NULL, '$2y$12$L4PrUYlDl7okKJE1bPvrEOwj4P/7vYAWLqUsVpCzilQ69l99dpZu.', 'accountant', 'active', NULL, NULL, '2026-11-14 22:00:13', '2026-11-25 02:01:27'),
(6, 1, 'Operator', 'operator@printnexus.test', NULL, NULL, NULL, '$2y$12$F4/YwLWl0N00hS5w4rc/ReZisjhKhv4YHcpcwq8XXZqFHKGvMURvG', 'operator', 'active', 2, NULL, '2026-11-14 22:00:13', '2026-11-25 23:11:57'),
(7, 1, 'Customer', 'customer@printnexus.test', NULL, NULL, NULL, '$2y$12$JhI1A3HI7Z3nt99/0KeOK.bzWHzVXEKpIyTsKYumEJ/7/PlVl0AqW', 'customer', 'active', NULL, NULL, '2026-11-14 22:00:13', '2026-11-25 02:01:27'),
(8, NULL, 'anika', 'anika@gmail.com', NULL, NULL, NULL, '$2y$12$itpKPYrdJblHZPmZwYCjgeoUurj7dOUtJbdf9pW4X/AkaiQIEC6d6', 'customer', 'active', NULL, NULL, '2026-11-15 00:16:15', '2026-11-15 00:16:15'),
(9, NULL, 'Azam Ali', 'nasrat.tafrin2000@gmail.com', NULL, NULL, NULL, '$2y$12$2qzXf0nIQ7I/m6E7vvyq0O9Bp3tLqPbvE/8UhwUEJyQymYgYriECe', 'customer', 'active', NULL, NULL, '2026-11-15 00:24:55', '2026-11-15 00:24:55'),
(10, 2, 'Tohura Press', 'press2@printnexus.test', NULL, NULL, NULL, '$2y$12$Y.c7X6ua2UgR10hcSpY2sOgnoq8Kbb9XqvN1ttM1CX0i0fZaaA6rm', 'press_responsible', 'active', NULL, NULL, '2026-11-25 02:01:28', '2026-11-25 02:01:28'),
(11, 1, 'Safat', 'safat2printnexus@gmail.com', NULL, 'ggddd', NULL, '$2y$12$p6LEkAUunUu3iBCf4tBYhOKALW8xLewvQZMqqZ1NV5m5WV.hWy7HO', 'customer', 'active', NULL, NULL, '2026-11-28 22:56:33', '2026-11-28 22:56:33'),
(12, 1, 'Unit Manager 2', 'manager2@printnexus.test', NULL, NULL, NULL, '$2y$12$gdhN7f1vAhdUgliC1i/lkusj.UHHEPG66FgChwUDQq6YiVDVJq3ne', 'unit_manager', 'active', 1, NULL, '2026-11-29 22:02:05', '2026-11-29 22:10:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `allocations`
--
ALTER TABLE `allocations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `allocations_approved_by_foreign` (`approved_by`),
  ADD KEY `allocations_order_id_status_index` (`order_id`,`status`),
  ADD KEY `allocations_unit_id_status_index` (`unit_id`,`status`);

--
-- Indexes for table `allocation_scores`
--
ALTER TABLE `allocation_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `allocation_scores_allocation_id_factor_index` (`allocation_id`,`factor`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attendance_records_employee_id_work_date_unique` (`employee_id`,`work_date`),
  ADD KEY `attendance_records_recorded_by_foreign` (`recorded_by`),
  ADD KEY `attendance_records_tenant_id_work_date_index` (`tenant_id`,`work_date`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_user_id_foreign` (`user_id`),
  ADD KEY `audit_logs_tenant_id_created_at_index` (`tenant_id`,`created_at`),
  ADD KEY `audit_logs_tenant_id_action_index` (`tenant_id`,`action`),
  ADD KEY `audit_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_tenant_id_employee_code_unique` (`tenant_id`,`employee_code`),
  ADD UNIQUE KEY `employees_user_id_unique` (`user_id`),
  ADD KEY `employees_unit_id_foreign` (`unit_id`),
  ADD KEY `employees_tenant_id_unit_id_status_index` (`tenant_id`,`unit_id`,`status`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_unit_id_foreign` (`unit_id`),
  ADD KEY `expenses_payroll_run_id_foreign` (`payroll_run_id`),
  ADD KEY `expenses_created_by_foreign` (`created_by`),
  ADD KEY `expenses_tenant_id_expense_date_index` (`tenant_id`,`expense_date`),
  ADD KEY `expenses_tenant_id_category_index` (`tenant_id`,`category`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inventory_items_tenant_id_sku_unique` (`tenant_id`,`sku`),
  ADD KEY `inventory_items_tenant_id_category_index` (`tenant_id`,`category`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_subscription_id_foreign` (`subscription_id`),
  ADD KEY `invoices_tenant_id_status_index` (`tenant_id`,`status`),
  ADD KEY `invoices_status_due_date_index` (`status`,`due_date`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job_status_logs`
--
ALTER TABLE `job_status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_status_logs_production_job_id_foreign` (`production_job_id`),
  ADD KEY `job_status_logs_actor_id_foreign` (`actor_id`);

--
-- Indexes for table `job_transfers`
--
ALTER TABLE `job_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_transfers_from_unit_id_foreign` (`from_unit_id`),
  ADD KEY `job_transfers_to_unit_id_foreign` (`to_unit_id`),
  ADD KEY `job_transfers_requested_by_foreign` (`requested_by`),
  ADD KEY `job_transfers_decided_by_foreign` (`decided_by`),
  ADD KEY `job_transfers_handover_by_foreign` (`handover_by`),
  ADD KEY `job_transfers_received_by_foreign` (`received_by`),
  ADD KEY `job_transfers_tenant_id_status_index` (`tenant_id`,`status`),
  ADD KEY `job_transfers_production_job_id_status_index` (`production_job_id`,`status`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leave_requests_requested_by_foreign` (`requested_by`),
  ADD KEY `leave_requests_decided_by_foreign` (`decided_by`),
  ADD KEY `leave_requests_tenant_id_status_index` (`tenant_id`,`status`),
  ADD KEY `leave_requests_employee_id_start_date_index` (`employee_id`,`start_date`);

--
-- Indexes for table `machines`
--
ALTER TABLE `machines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machines_unit_id_status_index` (`unit_id`,`status`),
  ADD KEY `machines_tenant_id_process_type_index` (`tenant_id`,`process_type`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_tenant_order_number_unique` (`tenant_id`,`order_number`),
  ADD UNIQUE KEY `orders_tracking_code_unique` (`tracking_code`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_tenant_id_status_index` (`tenant_id`,`status`),
  ADD KEY `orders_deadline_index` (`deadline`);

--
-- Indexes for table `order_files`
--
ALTER TABLE `order_files`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_files_order_id_version_unique` (`order_id`,`version`),
  ADD KEY `order_files_uploaded_by_foreign` (`uploaded_by`),
  ADD KEY `order_files_tenant_id_order_id_index` (`tenant_id`,`order_id`);

--
-- Indexes for table `order_invoices`
--
ALTER TABLE `order_invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_invoices_tenant_id_invoice_number_unique` (`tenant_id`,`invoice_number`),
  ADD KEY `order_invoices_customer_id_foreign` (`customer_id`),
  ADD KEY `order_invoices_created_by_foreign` (`created_by`),
  ADD KEY `order_invoices_tenant_id_status_index` (`tenant_id`,`status`),
  ADD KEY `order_invoices_tenant_id_due_date_index` (`tenant_id`,`due_date`),
  ADD KEY `order_invoices_order_id_index` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_index` (`order_id`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_payments_tenant_id_idempotency_key_unique` (`tenant_id`,`idempotency_key`),
  ADD UNIQUE KEY `order_payments_tenant_id_method_reference_unique` (`tenant_id`,`method`,`reference`),
  ADD KEY `order_payments_recorded_by_foreign` (`recorded_by`),
  ADD KEY `order_payments_order_invoice_id_index` (`order_invoice_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_payment_reference_unique` (`payment_reference`),
  ADD KEY `payments_invoice_id_status_index` (`invoice_id`,`status`),
  ADD KEY `payments_tenant_id_status_index` (`tenant_id`,`status`);

--
-- Indexes for table `payroll_items`
--
ALTER TABLE `payroll_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payroll_items_payroll_run_id_employee_id_unique` (`payroll_run_id`,`employee_id`),
  ADD KEY `payroll_items_tenant_id_foreign` (`tenant_id`),
  ADD KEY `payroll_items_employee_id_foreign` (`employee_id`),
  ADD KEY `payroll_items_unit_id_foreign` (`unit_id`);

--
-- Indexes for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payroll_runs_tenant_id_period_unique` (`tenant_id`,`period`),
  ADD KEY `payroll_runs_created_by_foreign` (`created_by`),
  ADD KEY `payroll_runs_approved_by_foreign` (`approved_by`),
  ADD KEY `payroll_runs_paid_by_foreign` (`paid_by`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `plans_code_unique` (`code`),
  ADD KEY `plans_is_active_sort_order_index` (`is_active`,`sort_order`),
  ADD KEY `plans_billing_cycle_index` (`billing_cycle`);

--
-- Indexes for table `pricing_rules`
--
ALTER TABLE `pricing_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pricing_rules_tenant_id_process_type_is_active_index` (`tenant_id`,`process_type`,`is_active`);

--
-- Indexes for table `production_jobs`
--
ALTER TABLE `production_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_jobs_job_number_unique` (`job_number`),
  ADD KEY `production_jobs_unit_id_status_index` (`unit_id`,`status`),
  ADD KEY `production_jobs_order_id_status_index` (`order_id`,`status`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `quotations_order_id_version_unique` (`order_id`,`version`),
  ADD KEY `quotations_created_by_foreign` (`created_by`),
  ADD KEY `quotations_accepted_by_foreign` (`accepted_by`),
  ADD KEY `quotations_tenant_id_status_index` (`tenant_id`,`status`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_unit_id_foreign` (`unit_id`),
  ADD KEY `stock_movements_production_job_id_foreign` (`production_job_id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `stock_movements_inventory_item_id_created_at_index` (`inventory_item_id`,`created_at`),
  ADD KEY `stock_movements_tenant_id_type_index` (`tenant_id`,`type`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_plan_id_foreign` (`plan_id`),
  ADD KEY `subscriptions_tenant_id_status_index` (`tenant_id`,`status`),
  ADD KEY `subscriptions_status_ends_at_index` (`status`,`ends_at`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenants_slug_unique` (`slug`),
  ADD KEY `tenants_plan_id_foreign` (`plan_id`),
  ADD KEY `tenants_status_plan_id_index` (`status`,`plan_id`),
  ADD KEY `tenants_trial_ends_at_index` (`trial_ends_at`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `units_tenant_id_name_unique` (`tenant_id`,`name`),
  ADD KEY `units_tenant_id_status_index` (`tenant_id`,`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `allocations`
--
ALTER TABLE `allocations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `allocation_scores`
--
ALTER TABLE `allocation_scores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=576;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_items`
--
ALTER TABLE `inventory_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `job_status_logs`
--
ALTER TABLE `job_status_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `job_transfers`
--
ALTER TABLE `job_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `machines`
--
ALTER TABLE `machines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_files`
--
ALTER TABLE `order_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_invoices`
--
ALTER TABLE `order_invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `order_payments`
--
ALTER TABLE `order_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payroll_items`
--
ALTER TABLE `payroll_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pricing_rules`
--
ALTER TABLE `pricing_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `production_jobs`
--
ALTER TABLE `production_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `allocations`
--
ALTER TABLE `allocations`
  ADD CONSTRAINT `allocations_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `allocations_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `allocations_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `allocation_scores`
--
ALTER TABLE `allocation_scores`
  ADD CONSTRAINT `allocation_scores_allocation_id_foreign` FOREIGN KEY (`allocation_id`) REFERENCES `allocations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_records_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_records_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employees_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_payroll_run_id_foreign` FOREIGN KEY (`payroll_run_id`) REFERENCES `payroll_runs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `expenses_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `inventory_items`
--
ALTER TABLE `inventory_items`
  ADD CONSTRAINT `inventory_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_subscription_id_foreign` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `invoices_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_status_logs`
--
ALTER TABLE `job_status_logs`
  ADD CONSTRAINT `job_status_logs_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `job_status_logs_production_job_id_foreign` FOREIGN KEY (`production_job_id`) REFERENCES `production_jobs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_transfers`
--
ALTER TABLE `job_transfers`
  ADD CONSTRAINT `job_transfers_decided_by_foreign` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `job_transfers_from_unit_id_foreign` FOREIGN KEY (`from_unit_id`) REFERENCES `units` (`id`),
  ADD CONSTRAINT `job_transfers_handover_by_foreign` FOREIGN KEY (`handover_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `job_transfers_production_job_id_foreign` FOREIGN KEY (`production_job_id`) REFERENCES `production_jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_transfers_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `job_transfers_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `job_transfers_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_transfers_to_unit_id_foreign` FOREIGN KEY (`to_unit_id`) REFERENCES `units` (`id`);

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_decided_by_foreign` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `leave_requests_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `leave_requests_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `leave_requests_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `machines`
--
ALTER TABLE `machines`
  ADD CONSTRAINT `machines_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machines_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_files`
--
ALTER TABLE `order_files`
  ADD CONSTRAINT `order_files_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_files_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_files_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_invoices`
--
ALTER TABLE `order_invoices`
  ADD CONSTRAINT `order_invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_invoices_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_invoices_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD CONSTRAINT `order_payments_order_invoice_id_foreign` FOREIGN KEY (`order_invoice_id`) REFERENCES `order_invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payroll_items`
--
ALTER TABLE `payroll_items`
  ADD CONSTRAINT `payroll_items_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payroll_items_payroll_run_id_foreign` FOREIGN KEY (`payroll_run_id`) REFERENCES `payroll_runs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payroll_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payroll_items_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payroll_runs`
--
ALTER TABLE `payroll_runs`
  ADD CONSTRAINT `payroll_runs_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payroll_runs_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payroll_runs_paid_by_foreign` FOREIGN KEY (`paid_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payroll_runs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pricing_rules`
--
ALTER TABLE `pricing_rules`
  ADD CONSTRAINT `pricing_rules_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `production_jobs`
--
ALTER TABLE `production_jobs`
  ADD CONSTRAINT `production_jobs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `production_jobs_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `quotations_accepted_by_foreign` FOREIGN KEY (`accepted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotations_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `quotations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_inventory_item_id_foreign` FOREIGN KEY (`inventory_item_id`) REFERENCES `inventory_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_production_job_id_foreign` FOREIGN KEY (`production_job_id`) REFERENCES `production_jobs` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `subscriptions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tenants`
--
ALTER TABLE `tenants`
  ADD CONSTRAINT `tenants_plan_id_foreign` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
