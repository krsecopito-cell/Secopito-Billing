-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 05:52 AM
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
-- Database: `billing`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `entity_type` varchar(255) NOT NULL,
  `entity_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED DEFAULT NULL,
  `payment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `entity_type`, `entity_id`, `invoice_id`, `payment_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 3, 'update', 'Invoice', 3, 3, NULL, '{\"id\":3,\"invoice_number\":\"INV-2025-000003\",\"customer_id\":1,\"billing_period\":\"Sep 2025\",\"amount\":\"4374.00\",\"due_date\":\"2026-02-14T00:00:00.000000Z\",\"status\":\"unpaid\",\"created_by\":3,\"issued_at\":\"2025-11-01T08:37:37.000000Z\",\"notes\":\"Invoice for services rendered in Sep 2025\",\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\",\"customer\":{\"id\":1,\"name\":\"Customer Finance - 1\",\"email\":\"customer-finance-1@example.com\",\"phone\":\"555-0000001\",\"department_id\":1,\"address\":\"1 Main St, Finance City\",\"city\":null,\"country\":null,\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\"}}', '{\"id\":3,\"invoice_number\":\"INV-2025-000003\",\"customer_id\":1,\"billing_period\":\"Sep 2025\",\"amount\":\"4374.00\",\"due_date\":\"2026-02-14T00:00:00.000000Z\",\"status\":\"unpaid\",\"created_by\":3,\"issued_at\":\"2025-11-01T08:37:37.000000Z\",\"notes\":\"Invoice for services rendered in Sep 2025\",\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\",\"customer\":{\"id\":1,\"name\":\"Customer Finance - 1\",\"email\":\"customer-finance-1@example.com\",\"phone\":\"555-0000001\",\"department_id\":1,\"address\":\"1 Main St, Finance City\",\"city\":null,\"country\":null,\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-17 07:27:23', '2025-12-17 07:27:23'),
(2, 3, 'create', 'Payment', 9, 5, 9, NULL, '{\"invoice_id\":\"5\",\"amount\":\"485.00\",\"payment_method\":\"cash\",\"payment_date\":\"2025-12-16T00:00:00.000000Z\",\"status\":\"pending\",\"reference_number\":null,\"notes\":null,\"recorded_by\":3,\"updated_at\":\"2025-12-16T23:30:48.000000Z\",\"created_at\":\"2025-12-16T23:30:48.000000Z\",\"id\":9}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-17 07:30:48', '2025-12-17 07:30:48'),
(3, 3, 'mark_completed', 'Payment', 9, 5, 9, '{\"status\":\"pending\"}', '{\"status\":\"completed\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-17 07:31:09', '2025-12-17 07:31:09'),
(4, 3, 'update', 'Invoice', 7, 7, NULL, '{\"id\":7,\"invoice_number\":\"INV-2025-000021\",\"customer_id\":3,\"billing_period\":\"Nov 2025\",\"amount\":\"2797.00\",\"due_date\":\"2026-01-25T00:00:00.000000Z\",\"status\":\"unpaid\",\"created_by\":3,\"issued_at\":\"2025-11-19T08:37:37.000000Z\",\"notes\":\"Invoice for services rendered in Nov 2025\",\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\",\"customer\":{\"id\":3,\"name\":\"Customer Finance - 3\",\"email\":\"customer-finance-3@example.com\",\"phone\":\"555-0000003\",\"department_id\":1,\"address\":\"3 Main St, Finance City\",\"city\":null,\"country\":null,\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\"}}', '{\"id\":7,\"invoice_number\":\"INV-2025-000021\",\"customer_id\":3,\"billing_period\":\"Nov 2025\",\"amount\":\"1852.00\",\"due_date\":\"2026-01-25T00:00:00.000000Z\",\"status\":\"unpaid\",\"created_by\":3,\"issued_at\":\"2025-11-19T08:37:37.000000Z\",\"notes\":\"Invoice for services rendered in Nov 2025\",\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T23:33:14.000000Z\",\"customer\":{\"id\":3,\"name\":\"Customer Finance - 3\",\"email\":\"customer-finance-3@example.com\",\"phone\":\"555-0000003\",\"department_id\":1,\"address\":\"3 Main St, Finance City\",\"city\":null,\"country\":null,\"created_at\":\"2025-12-16T08:37:37.000000Z\",\"updated_at\":\"2025-12-16T08:37:37.000000Z\"}}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-17 07:33:14', '2025-12-17 07:33:14'),
(5, 3, 'create', 'Payment', 10, 7, 10, NULL, '{\"invoice_id\":\"7\",\"amount\":\"1574.00\",\"payment_method\":\"transfer\",\"payment_date\":\"2025-12-16T00:00:00.000000Z\",\"status\":\"pending\",\"reference_number\":null,\"notes\":null,\"recorded_by\":3,\"updated_at\":\"2025-12-16T23:34:01.000000Z\",\"created_at\":\"2025-12-16T23:34:01.000000Z\",\"id\":10}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-17 07:34:01', '2025-12-17 07:34:01'),
(6, 3, 'mark_completed', 'Payment', 10, 7, 10, '{\"status\":\"pending\"}', '{\"status\":\"completed\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', '2025-12-17 07:34:12', '2025-12-17 07:34:12');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `department_id`, `address`, `city`, `country`, `created_at`, `updated_at`) VALUES
(1, 'Customer Finance - 1', 'customer-finance-1@example.com', '555-0000001', 1, '1 Main St, Finance City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(2, 'Customer Finance - 2', 'customer-finance-2@example.com', '555-0000002', 1, '2 Main St, Finance City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(3, 'Customer Finance - 3', 'customer-finance-3@example.com', '555-0000003', 1, '3 Main St, Finance City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(4, 'Customer Operations - 1', 'customer-operations-1@example.com', '555-0000001', 2, '1 Main St, Operations City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(5, 'Customer Operations - 2', 'customer-operations-2@example.com', '555-0000002', 2, '2 Main St, Operations City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(6, 'Customer Operations - 3', 'customer-operations-3@example.com', '555-0000003', 2, '3 Main St, Operations City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(7, 'Customer Sales - 1', 'customer-sales-1@example.com', '555-0000001', 3, '1 Main St, Sales City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(8, 'Customer Sales - 2', 'customer-sales-2@example.com', '555-0000002', 3, '2 Main St, Sales City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(9, 'Customer Sales - 3', 'customer-sales-3@example.com', '555-0000003', 3, '3 Main St, Sales City', NULL, NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Finance', 'Finance Department', '2025-12-16 16:37:34', '2025-12-16 16:37:34'),
(2, 'Operations', 'Operations Department', '2025-12-16 16:37:34', '2025-12-16 16:37:34'),
(3, 'Sales', 'Sales Department', '2025-12-16 16:37:34', '2025-12-16 16:37:34');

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
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `billing_period` varchar(255) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `due_date` date NOT NULL,
  `status` enum('unpaid','partially_paid','paid','overdue','cancelled') NOT NULL DEFAULT 'unpaid',
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `issued_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_number`, `customer_id`, `billing_period`, `amount`, `due_date`, `status`, `created_by`, `issued_at`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'INV-2025-000001', 1, 'Nov 2025', 4836.00, '2026-02-02', 'partially_paid', 3, '2025-09-20 15:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(2, 'INV-2025-000002', 1, 'Oct 2025', 1690.00, '2026-02-10', 'unpaid', 3, '2025-11-14 16:37:37', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(3, 'INV-2025-000003', 1, 'Sep 2025', 4374.00, '2026-02-14', 'unpaid', 3, '2025-11-01 15:37:37', 'Invoice for services rendered in Sep 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(4, 'INV-2025-000011', 2, 'Nov 2025', 2393.00, '2026-01-25', 'unpaid', 3, '2025-11-13 16:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(5, 'INV-2025-000012', 2, 'Oct 2025', 590.00, '2026-02-10', 'partially_paid', 3, '2025-09-30 15:37:37', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:37', '2025-12-17 07:31:09'),
(6, 'INV-2025-000013', 2, 'Sep 2025', 1850.00, '2025-12-21', 'unpaid', 3, '2025-12-08 16:37:37', 'Invoice for services rendered in Sep 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(7, 'INV-2025-000021', 3, 'Nov 2025', 1852.00, '2026-01-25', 'partially_paid', 3, '2025-11-19 16:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:37', '2025-12-17 07:34:12'),
(8, 'INV-2025-000022', 3, 'Oct 2025', 4674.00, '2026-02-08', 'unpaid', 3, '2025-11-13 16:37:37', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(9, 'INV-2025-000031', 4, 'Nov 2025', 4313.00, '2026-01-30', 'unpaid', 3, '2025-12-03 16:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(10, 'INV-2025-000032', 4, 'Oct 2025', 4476.00, '2026-01-10', 'partially_paid', 3, '2025-09-25 15:37:37', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(11, 'INV-2025-000041', 5, 'Nov 2025', 3384.00, '2026-02-14', 'partially_paid', 3, '2025-11-04 16:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(12, 'INV-2025-000042', 5, 'Oct 2025', 4472.00, '2026-02-14', 'unpaid', 3, '2025-10-31 15:37:37', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(13, 'INV-2025-000051', 6, 'Nov 2025', 1240.00, '2026-02-10', 'partially_paid', 3, '2025-10-23 15:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(14, 'INV-2025-000052', 6, 'Oct 2025', 3442.00, '2025-12-24', 'unpaid', 3, '2025-10-05 15:37:37', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(15, 'INV-2025-000061', 7, 'Nov 2025', 3227.00, '2026-01-11', 'unpaid', 3, '2025-10-15 15:37:37', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(16, 'INV-2025-000062', 7, 'Oct 2025', 3057.00, '2026-02-02', 'partially_paid', 3, '2025-12-03 16:37:38', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(17, 'INV-2025-000071', 8, 'Nov 2025', 2856.00, '2026-01-06', 'unpaid', 3, '2025-11-27 16:37:38', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(18, 'INV-2025-000072', 8, 'Oct 2025', 1590.00, '2026-02-13', 'unpaid', 3, '2025-11-16 16:37:38', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(19, 'INV-2025-000081', 9, 'Nov 2025', 4217.00, '2025-12-22', 'partially_paid', 3, '2025-10-15 15:37:38', 'Invoice for services rendered in Nov 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(20, 'INV-2025-000082', 9, 'Oct 2025', 3102.00, '2026-01-27', 'unpaid', 3, '2025-11-25 16:37:38', 'Invoice for services rendered in Oct 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(21, 'INV-2025-000083', 9, 'Sep 2025', 2322.00, '2026-01-07', 'unpaid', 3, '2025-10-09 15:37:38', 'Invoice for services rendered in Sep 2025', '2025-12-16 16:37:38', '2025-12-16 16:37:38');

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
(4, '2025_12_15_082328_create_departments_table', 1),
(5, '2025_12_15_082330_create_customers_table', 1),
(6, '2025_12_15_100004_add_role_and_department_to_users', 1),
(7, '2025_12_15_100100_create_invoices_table', 1),
(8, '2025_12_15_100101_create_payments_table', 1),
(9, '2025_12_15_100102_create_audit_logs_table', 1),
(10, '2025_12_15_100200_create_settings_table', 1);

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
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','check','transfer','card','online','other') NOT NULL DEFAULT 'cash',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('pending','completed','failed','cancelled') NOT NULL DEFAULT 'pending',
  `reference_number` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `recorded_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `amount`, `payment_method`, `payment_date`, `status`, `reference_number`, `notes`, `recorded_by`, `created_at`, `updated_at`) VALUES
(1, 1, 2620.00, 'check', '2025-11-27 16:37:37', 'completed', 'REF-N0nq2T8W', 'Payment received', 4, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(2, 10, 1657.00, 'cash', '2025-11-24 16:37:37', 'completed', 'REF-JWIpZYSZ', 'Payment received', 4, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(3, 11, 1448.00, 'online', '2025-12-13 16:37:37', 'completed', 'REF-ebv92ZlI', 'Payment received', 4, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(4, 12, 2634.00, 'cash', '2025-11-17 16:37:37', 'pending', 'REF-e6b7WPgk', 'Payment received', 4, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(5, 13, 815.00, 'online', '2025-12-02 16:37:37', 'completed', 'REF-mQ0vPqM9', 'Payment received', 4, '2025-12-16 16:37:37', '2025-12-16 16:37:37'),
(6, 16, 1320.00, 'check', '2025-12-05 16:37:38', 'completed', 'REF-yNAPUMHd', 'Payment received', 4, '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(7, 17, 755.00, 'transfer', '2025-12-01 16:37:38', 'pending', 'REF-S0WTOU1C', 'Payment received', 4, '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(8, 19, 3157.00, 'cash', '2025-11-30 16:37:38', 'completed', 'REF-ZUlzAMz4', 'Payment received', 4, '2025-12-16 16:37:38', '2025-12-16 16:37:38'),
(9, 5, 485.00, 'cash', '2025-12-16 23:31:09', 'completed', NULL, NULL, 3, '2025-12-17 07:30:48', '2025-12-17 07:31:09'),
(10, 7, 1574.00, 'transfer', '2025-12-16 23:34:12', 'completed', NULL, NULL, 3, '2025-12-17 07:34:01', '2025-12-17 07:34:12');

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
('QTieJfUHyVNmkUyDMcRqWZezH24OmYMrOWCwgRRl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNnZkS1JlYUJDVmtubVRJdFM2dksyekNGVWRpZ09BMmdkcXo2dFREdyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi91c2VycyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4udXNlcnMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1765874979),
('uaWtE58VWS4gR9X7gIVqOIEQaicoNkz3W32eg2EQ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUlFCQkpoY2o1NWlsbTlMQ09NV1VyakpoMlIwR2VLY2tjUUFkb1BzMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9pbnZvaWNlcy9jcmVhdGUiO3M6NToicm91dGUiO3M6MTU6Imludm9pY2VzLmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1765911454),
('W83pYXKHKzwq0ZnlCZMKquYX3NVoR8FonoqnU9Eb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWEpQWFFZRDM0RG8yMW1wczFQV21aYTJaaTlFcWJxZFJ2YUg0VGFuUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765926253);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('accepted_payment_methods', '[\"cash\",\"check\",\"transfer\",\"card\",\"online\"]', NULL, NULL),
('auto_send_payment_receipt', '0', NULL, NULL),
('company_address', '', NULL, NULL),
('company_email', '', NULL, NULL),
('company_name', 'Your Company Name', NULL, NULL),
('company_phone', '', NULL, NULL),
('default_payment_terms', '30', NULL, NULL),
('invoice_next_number', '1000', NULL, NULL),
('invoice_number_format', 'PREFIX-YYYY-NUMBER', NULL, NULL),
('invoice_prefix', 'INV', NULL, NULL),
('invoice_show_discount', '0', NULL, NULL),
('invoice_show_tax', '0', NULL, NULL),
('invoice_tax_rate', '0', NULL, NULL),
('invoice_template_footer', '', NULL, NULL),
('invoice_template_header', '', NULL, NULL),
('invoice_terms_conditions', '', NULL, NULL),
('late_payment_fee_enabled', '0', NULL, NULL),
('late_payment_fee_percentage', '0', NULL, NULL),
('minimum_payment_amount', '0.01', NULL, NULL),
('payment_receipt_format', 'text', NULL, NULL),
('refund_policy', '', NULL, NULL),
('reminder_days_before_due', '3', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','manager','billing_staff','cashier') NOT NULL DEFAULT 'billing_staff',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `department_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `department_id`) VALUES
(1, 'Admin User', 'admin@billing.com', NULL, '$2y$12$I1tw2dEIlwNIKjewFVRjiubjRr3zrVzcdGG1kENml6mzYTX8l1Lxa', 'admin', NULL, '2025-12-16 16:37:35', '2025-12-16 16:37:35', 1),
(2, 'Manager', 'manager@billing.com', NULL, '$2y$12$V0fPLUziR97yOYNCvwUgu.lS3Lrau4pFazeO2KlAv2Z5G9RduhdIy', 'manager', NULL, '2025-12-16 16:37:36', '2025-12-17 09:43:54', 1),
(3, 'Billing Staff', 'billing@billing.com', NULL, '$2y$12$dyKcFhjYHK8MKuQ5XZDvmeZ3zsXcTBT3MRZbBDAo5eO3Str/p2xjq', 'billing_staff', NULL, '2025-12-16 16:37:36', '2025-12-16 16:37:36', 1),
(4, 'Cashier User', 'cashier@billing.com', NULL, '$2y$12$MYXzHDfYnrCZG8ghD5MM.u85j5RU24Ndtmka3keXHINbOLkK4kRPC', 'cashier', NULL, '2025-12-16 16:37:37', '2025-12-16 16:37:37', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_entity_type_entity_id_index` (`entity_type`,`entity_id`),
  ADD KEY `audit_logs_user_id_index` (`user_id`),
  ADD KEY `audit_logs_action_index` (`action`),
  ADD KEY `audit_logs_created_at_index` (`created_at`),
  ADD KEY `audit_logs_invoice_id_index` (`invoice_id`),
  ADD KEY `audit_logs_payment_id_index` (`payment_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_email_unique` (`email`),
  ADD KEY `customers_department_id_foreign` (`department_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_customer_id_index` (`customer_id`),
  ADD KEY `invoices_status_index` (`status`),
  ADD KEY `invoices_due_date_index` (`due_date`),
  ADD KEY `invoices_created_by_index` (`created_by`),
  ADD KEY `invoices_issued_at_index` (`issued_at`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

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
  ADD UNIQUE KEY `payments_reference_number_unique` (`reference_number`),
  ADD KEY `payments_invoice_id_index` (`invoice_id`),
  ADD KEY `payments_payment_date_index` (`payment_date`),
  ADD KEY `payments_status_index` (`status`),
  ADD KEY `payments_recorded_by_index` (`recorded_by`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_department_id_foreign` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `audit_logs_payment_id_foreign` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
