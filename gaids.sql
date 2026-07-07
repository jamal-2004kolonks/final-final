-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2026 at 11:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gaids`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `user_id`, `action`, `details`, `created_at`, `updated_at`) VALUES
(1, 11, 'تسجيل متبرع جديد', 'تم تسجيل متبرع جديد بعنوان البريد donor@donor.com', '2026-05-16 08:09:02', '2026-05-16 08:09:02'),
(2, 11, 'إضافة تبرع', 'تم التبرع بمبلغ 5000 ILS', '2026-05-16 19:21:53', '2026-05-16 19:21:53'),
(3, 11, 'إضافة تبرع', 'تم التبرع بمبلغ 20000 USD', '2026-05-16 19:27:30', '2026-05-16 19:27:30'),
(4, 11, 'إضافة تبرع', 'تم التبرع بمبلغ 12000 ILS', '2026-05-16 19:29:33', '2026-05-16 19:29:33'),
(5, 11, 'إضافة تبرع', 'تم التبرع بمبلغ 3000 EUR', '2026-05-16 19:29:46', '2026-05-16 19:29:46'),
(6, 10, 'تحديث البيانات', 'قام المستفيد بتحديث بياناته الشخصية', '2026-05-16 19:49:53', '2026-05-16 19:49:53'),
(7, 10, 'طلب مساعدة', 'قام المستفيد بتقديم طلب مساعدة جديد', '2026-05-16 19:50:06', '2026-05-16 19:50:06'),
(8, 1, 'تحديث حالة طلب المساعدة', 'تم قبول طلب مساعدة للمستفيد: Igor Nelson', '2026-05-16 19:53:57', '2026-05-16 19:53:57'),
(9, 10, 'طلب مساعدة', 'قام المستفيد بتقديم طلب مساعدة جديد', '2026-05-16 22:02:14', '2026-05-16 22:02:14'),
(10, 11, 'إضافة تبرع', 'تم التبرع بمبلغ 2000 ILS', '2026-05-17 08:18:56', '2026-05-17 08:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `aid_records`
--

CREATE TABLE `aid_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `beneficiary_id` bigint(20) UNSIGNED NOT NULL,
  `aid_type_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(12,2) DEFAULT NULL,
  `date` date NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `receipt_generated` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aid_records`
--

INSERT INTO `aid_records` (`id`, `beneficiary_id`, `aid_type_id`, `user_id`, `quantity`, `date`, `location`, `notes`, `receipt_generated`, `created_at`, `updated_at`) VALUES
(2, 6, 1, 1, 1.00, '2026-05-16', 'دير البلح', 'طرد غذائي', 0, '2026-05-16 05:23:52', '2026-05-16 05:23:52'),
(3, 6, 2, 1, 1.00, '2026-05-16', 'غزة', 'طرد صحي', 0, '2026-05-16 05:26:45', '2026-05-16 05:26:45'),
(4, 5, 3, 1, 500.00, '2026-05-16', 'غزة', 'مساعدة مالية بقيمة 500شيكل', 0, '2026-05-16 05:38:20', '2026-05-16 05:38:20'),
(5, 10, 1, 1, 1.00, '2026-05-16', 'تمت الموافقة من لوحة الإدارة', 'تم إنشاؤه تلقائياً من طلب المساعدة رقم #1. ', 0, '2026-05-16 19:53:57', '2026-05-16 19:53:57');

-- --------------------------------------------------------

--
-- Table structure for table `aid_requests`
--

CREATE TABLE `aid_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `aid_type_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aid_requests`
--

INSERT INTO `aid_requests` (`id`, `user_id`, `aid_type_id`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 10, 1, 'approved', NULL, '2026-05-16 19:50:06', '2026-05-16 19:53:57'),
(2, 10, 3, 'pending', NULL, '2026-05-16 22:02:14', '2026-05-16 22:02:14');

-- --------------------------------------------------------

--
-- Table structure for table `aid_types`
--

CREATE TABLE `aid_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aid_types`
--

INSERT INTO `aid_types` (`id`, `name`, `description`, `unit`, `created_at`, `updated_at`) VALUES
(1, 'مساعدات غذائية', NULL, NULL, '2026-05-16 07:54:09', '2026-05-16 07:54:09'),
(2, 'مساعدات صحية', NULL, NULL, '2026-05-16 07:54:09', '2026-05-16 07:54:09'),
(3, 'مساعدات مالية', NULL, NULL, '2026-05-16 07:55:52', '2026-05-16 07:55:52'),
(4, 'مساعدات اثاث منزلي', NULL, NULL, '2026-05-16 07:55:52', '2026-05-16 07:55:52');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(14,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'completed',
  `donated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `user_id`, `amount`, `currency`, `payment_method`, `status`, `donated_at`, `created_at`, `updated_at`) VALUES
(1, 11, 5000.00, 'ILS', 'Bank Transfer', 'completed', '2026-05-16 19:21:53', '2026-05-16 19:21:53', '2026-05-16 19:21:53'),
(2, 11, 20000.00, 'USD', 'PayPal', 'completed', '2026-05-16 19:27:30', '2026-05-16 19:27:30', '2026-05-16 19:27:30'),
(3, 11, 12000.00, 'ILS', 'Credit Card', 'completed', '2026-05-16 19:29:33', '2026-05-16 19:29:33', '2026-05-16 19:29:33'),
(4, 11, 3000.00, 'EUR', 'Cash', 'completed', '2026-05-16 19:29:46', '2026-05-16 19:29:46', '2026-05-16 19:29:46'),
(5, 11, 2000.00, 'ILS', 'Bank Transfer', 'completed', '2026-05-17 08:18:56', '2026-05-17 08:18:56', '2026-05-17 08:18:56');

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
(4, '2026_04_20_180520_create_personal_access_tokens_table', 1),
(5, '2026_04_20_181131_create_aid_types_table', 1),
(6, '2026_04_20_181131_create_donations_table', 1),
(7, '2026_04_20_181132_create_aid_records_table', 1),
(8, '2026_04_20_181134_create_activities_table', 1),
(9, '2026_04_20_181824_create_notifications_table', 1),
(10, '2026_05_16_224602_create_aid_requests_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('2d0e875e-ca9a-46e1-aaa0-1df115ac0a77', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"\\u062a\\u0633\\u062c\\u064a\\u0644 \\u062c\\u062f\\u064a\\u062f\",\"message\":\"\\u062a\\u0645 \\u062a\\u0633\\u062c\\u064a\\u0644 \\u0645\\u062a\\u0628\\u0631\\u0639 \\u062c\\u062f\\u064a\\u062f: donor@donor.com\",\"user_id\":11}', '2026-05-16 19:38:04', '2026-05-16 08:09:02', '2026-05-16 19:38:04'),
('ed6ffbab-4eb6-44ae-b04a-cff1c7843213', 'App\\Notifications\\SystemNotification', 'App\\Models\\User', 1, '{\"title\":\"\\u0645\\u0633\\u062a\\u062e\\u062f\\u0645 \\u062c\\u062f\\u064a\\u062f\",\"message\":\"\\u062a\\u0645 \\u062a\\u0633\\u062c\\u064a\\u0644 \\u0645\\u0633\\u062a\\u062e\\u062f\\u0645 \\u062c\\u062f\\u064a\\u062f: Igor Nelson\",\"user_id\":10}', '2026-05-16 05:57:02', '2026-05-16 05:56:51', '2026-05-16 05:57:02');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('1HdnkgxOlDHaN5bZtt3MvRGZlcwALymDfBdHWNEd', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMbFV4OFBlRnFxMExRWjhsNElwaEplb0ZLendoSzZrUHUwQm4zUW5EIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvYmVuZWZpY3RpYXJ5Iiwicm91dGUiOiJhZG1pbi5iZW5lZmljdGlhcnkuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJmbGFzaGVyOjplbnZlbG9wZXMiOltdLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1779016804),
('s1s26caJdborPQgmmsVeujmP0MHvofCgzHaKOgbg', 11, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJRcWZtMGhlTHZ1Zkl5VFA3d1dDdlFuc0JOUWVLMVByU3ZERWxSU0xIIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjExLCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImZsYXNoZXI6OmVudmVsb3BlcyI6W10sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvZG9ub3JcL2RvbmF0aW9uc1wvY3JlYXRlIiwicm91dGUiOiJkb25vci5kb25hdGlvbnMuY3JlYXRlIn19', 1779016681);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `second_name` varchar(255) DEFAULT NULL,
  `third_name` varchar(255) DEFAULT NULL,
  `fourth_name` varchar(255) DEFAULT NULL,
  `national_id` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `phone` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `family_members` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `area` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `second_name`, `third_name`, `fourth_name`, `national_id`, `email`, `birth_date`, `password`, `role`, `phone`, `status`, `family_members`, `area`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super', NULL, NULL, 'Admin', '404040404', 'admin@admin.com', '2026-05-13', '$2y$12$Tjb6BsvSn/h64DzTGJxgJ.OxjflXuMrub0VfjSgvDmo8NvFe382ki', 'admin', '0599999999', 'active', 1, NULL, NULL, NULL, '2026-05-13 12:25:04', '2026-05-16 06:05:53'),
(2, 'سيةسنى', 'نمكىيسمنى', 'كمنيىةمنسى', 'نمةيسمبن', '123456789', 'user@user.com', '2000-12-12', '$2y$12$mLwen6QCSqHyA6bZPHPfO.nkq5C5I0PADsCj.TbLb7lDYfntm6qKS', 'user', '0592702700', 'active', 5, 'gaza', 'gaza', NULL, '2026-05-15 10:35:25', '2026-05-15 10:35:25'),
(3, 'Ella Patel', 'Jayme Burris', 'Mikayla Miller', 'Cora Hernandez', '224174565', 'xapaf@mailinator.com', '2015-02-18', '$2y$12$mStinijX2aOhsIx9VXxO6.rRwQcrCExKvsNJMwbuQFDzu2NLtfIpi', 'user', '0598888888', 'active', 4, 'Ab obcaecati perfere', 'Laborum perspiciatis', NULL, '2026-05-15 10:40:57', '2026-05-15 10:40:57'),
(4, 'Burke Adams', 'Tallulah Kirk', 'Ruby Torres', 'Remedios Wilkins', '70262799', 'tovitefaga@mailinator.com', '1987-12-22', '$2y$12$AxvuMDWeuy8AdEsa3wNx.OLyhOFjH6z55tenUZ5x97z/kioebNIt6', 'user', '0597777777', 'active', 15, 'Sed placeat nulla q', 'Quisquam omnis commo', NULL, '2026-05-15 10:47:49', '2026-05-15 10:47:49'),
(5, 'Hadassah Wilkerson', 'Renee Pratt', 'Riley Gilbert', 'Rhona Lindsey', '86507660', 'vefyjef@mailinator.com', '1980-01-23', '$2y$12$D5Q18Is7Hg6MNRJ2EEwZr.jOlZHiLRoDCMXLghPqtL.v7WQsDJSbC', 'user', '0593333333', 'active', 9, 'Cupiditate perspicia', 'Placeat tempora quo', NULL, '2026-05-15 10:49:07', '2026-05-15 10:49:07'),
(6, 'Allen Frederick', 'Jamal Cooley', 'Clinton Williams', 'Holly Willis', '218209673', 'jegum@mailinator.com', '2009-11-05', '$2y$12$1Kb0.oCzJaSgv/TKnUSjkOyfe1i3rGuJaGh.8cEJ2MRsH.mY5WsGO', 'user', '96', 'active', 61, 'Autem a tenetur vel', 'Eiusmod veniam qui', NULL, '2026-05-15 10:49:25', '2026-05-15 10:49:25'),
(7, 'Virginia Houston', 'Madeline Rodriguez', 'Abbot Horne', 'Genevieve Franklin', '960160612', 'zytaxy@mailinator.com', '2011-12-15', '$2y$12$3lCX041btDTgJZTC4OoB4uYteN9CXVmSPdCpSNGJWR3MIAONYEyHi', 'user', '95', 'active', 45, 'Facere ex et molesti', 'Facere occaecat numq', NULL, '2026-05-15 10:51:04', '2026-05-15 10:51:04'),
(8, 'Xantha Nelson', 'Wallace Gamble', 'McKenzie Cantrell', 'Idona Garner', '198092845', 'ruvidujem@mailinator.com', '1993-09-17', '$2y$12$dfAHYLYooqAmJ7j4hJQZTOpQm1TKNQw91E4.KAnIEjhupiRiBKRrK', 'user', '36', 'active', 85, 'Aute est est volupta', 'Sunt suscipit modi q', NULL, '2026-05-15 10:51:39', '2026-05-15 10:51:39'),
(10, 'Igor Nelson', 'Ruby Carroll', 'Noelani Eaton', 'Sacha Rush', '627392610', 'potuhifi@mailinator.com', '1987-08-09', '$2y$12$Tjb6BsvSn/h64DzTGJxgJ.OxjflXuMrub0VfjSgvDmo8NvFe382ki', 'user', '0595656565', 'active', 12, 'دير البلح', 'دير البلح - دوار ال 17', NULL, '2026-05-16 05:56:51', '2026-05-16 19:49:53'),
(11, 'متبرع', NULL, NULL, '1', NULL, 'donor@donor.com', NULL, '$2y$12$4N897FwPrNZArtD5inkV/.1rbneTozDZst9URtQgnjoItwlaRw/km', 'donor', '0593132111', 'active', 1, NULL, NULL, NULL, '2026-05-16 08:09:02', '2026-05-16 08:09:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activities_user_id_foreign` (`user_id`);

--
-- Indexes for table `aid_records`
--
ALTER TABLE `aid_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aid_records_beneficiary_id_foreign` (`beneficiary_id`),
  ADD KEY `aid_records_aid_type_id_foreign` (`aid_type_id`),
  ADD KEY `aid_records_user_id_foreign` (`user_id`);

--
-- Indexes for table `aid_requests`
--
ALTER TABLE `aid_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aid_requests_user_id_foreign` (`user_id`),
  ADD KEY `aid_requests_aid_type_id_foreign` (`aid_type_id`);

--
-- Indexes for table `aid_types`
--
ALTER TABLE `aid_types`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donations_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_national_id_unique` (`national_id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `aid_records`
--
ALTER TABLE `aid_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `aid_requests`
--
ALTER TABLE `aid_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `aid_types`
--
ALTER TABLE `aid_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aid_records`
--
ALTER TABLE `aid_records`
  ADD CONSTRAINT `aid_records_aid_type_id_foreign` FOREIGN KEY (`aid_type_id`) REFERENCES `aid_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aid_records_beneficiary_id_foreign` FOREIGN KEY (`beneficiary_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aid_records_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `aid_requests`
--
ALTER TABLE `aid_requests`
  ADD CONSTRAINT `aid_requests_aid_type_id_foreign` FOREIGN KEY (`aid_type_id`) REFERENCES `aid_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aid_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
