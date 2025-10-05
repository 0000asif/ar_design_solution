-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2025 at 12:39 PM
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
-- Database: `db_ar_design_solution`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sub_title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `short_description` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `sub_title`, `image`, `short_description`, `description`, `created_at`, `updated_at`) VALUES
(2, 'Laravel Develoer', 'laravel-develoer', 'Asif Hossain', 'blog/1759656983_68e23c1788f7f.jpg', 'Join Our Team – TechGiant Pro-TGP is Hiring! TechGiant Pro-TGP, a leading web and software development company in Bangladesh, is looking for talented professionals to join our growing team.', '<h3>Introduction</h3>\r\n                <p>Selecting the right HVAC equipment is one of the most\r\n important decisions for your home\'s comfort and energy efficiency. With\r\n so many brands and models available, it can be challenging to determine\r\n which system offers the best value for your specific needs.</p>\r\n                <p>This guide categorizes HVAC equipment into tiers \r\nbased on performance, reliability, features, and overall value. We\'ve \r\nevaluated both central heat pump systems (ducted) and mini-split systems\r\n (ductless) to provide a comprehensive overview of the market.</p>\r\n                \r\n                <h3>CENTRAL HEAT PUMPS (DUCTED SYSTEMS)</h3><p><br></p>', '2025-10-05 03:24:29', '2025-10-05 03:36:23');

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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `type`, `created_at`, `updated_at`) VALUES
(1, 'who is this man??', 'asif', 'jds', '2025-10-04 05:56:09', '2025-10-04 06:01:51'),
(2, 'how do you do', 'Fine and You??', 'js', '2025-10-04 06:03:39', '2025-10-04 06:05:04');

-- --------------------------------------------------------

--
-- Table structure for table `heroes`
--

CREATE TABLE `heroes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `heroes`
--

INSERT INTO `heroes` (`id`, `title`, `description`, `button_text`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Cricketer', '<p>test</p>', 'clicked here', 'jds', '2025-10-04 04:53:26', '2025-10-04 04:53:26'),
(2, 'asif', '<p>js test</p>', 'get price', 'js', '2025-10-04 04:54:48', '2025-10-04 04:54:48'),
(3, 'This is a Blog Title Showing here', '<p>@foreach ($reviews as $review)<br>&nbsp; &nbsp; &lt;div class=\"review-card\"&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;div class=\"stars\" aria-label=\"Rating: {{ $review-&gt;star }} out of 5\"&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; @for ($i = 0; $i &lt; $review-&gt;star; $i++)<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &lt;span class=\"star\"&gt;★&lt;/span&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; @endfor<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;/div&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;p class=\"review-text\"&gt;{{ $review-&gt;review }}&lt;/p&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;div class=\"review-author\"&gt;&amp;lt;{{ $review-&gt;name }}&amp;gt;&lt;/div&gt;<br>&nbsp; &nbsp; &lt;/div&gt;<br>@endforeach<br><br></p>', 'go', 'radiant', '2025-10-05 04:11:12', '2025-10-05 04:11:12'),
(4, 'rescheck', 'rescheck', 'rescheck', 'rescheck', '2025-10-05 10:12:31', '2025-10-05 10:12:31'),
(5, 'plumbing', 'plumbing', 'plumbing', 'plumbing', '2025-10-05 10:12:31', '2025-10-05 10:12:31'),
(6, 'Electrical', '<p>Get a Electrical Compliance Certificate for $75 with 2-day guaranteed delivery. Electrical\r\n                        determines whether your home or addition meets the IECC energy codes.</p>\r\n                    <p><b>Electrical energy efficiency calculations</b> have emerged as a crucial tool for assessing and\r\n                        ensuring compliance with established energy codes. These calculations systematically determine a\r\n                        building’s thermal performance by evaluating insulation values, window efficiencies, and overall\r\n                        energy consumption. By effectively balancing energy expenditure with sustainability, Electrical\r\n                        calculations facilitate architects and builders in making informed decisions that enhance energy\r\n                        conservation practices. Understanding the significance and application of these calculations is\r\n                        vital, as they play a crucial role in guiding construction practices toward more\r\n                        energy-efficient outc</p><br>', 'Get Your Electrical Design', 'electrical', '2025-10-05 10:13:41', '2025-10-05 04:30:24'),
(7, 'architecture', 'architecture', 'architecture', 'architecture', '2025-10-05 10:14:27', '2025-10-05 10:14:27'),
(8, 'material', 'material', 'material', 'material', '2025-10-05 10:14:45', '2025-10-05 10:14:45');

-- --------------------------------------------------------

--
-- Table structure for table `hours`
--

CREATE TABLE `hours` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `day` varchar(255) NOT NULL,
  `time` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hours`
--

INSERT INTO `hours` (`id`, `day`, `time`, `created_at`, `updated_at`) VALUES
(2, 'Sunday', 'Closed', '2025-10-04 22:38:17', '2025-10-04 22:38:17');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2020_05_21_100000_create_teams_table', 1),
(7, '2020_05_21_200000_create_team_user_table', 1),
(8, '2020_05_21_300000_create_team_invitations_table', 1),
(9, '2023_09_20_095749_create_sessions_table', 1),
(10, '2025_10_01_102042_create_services_table', 2),
(11, '2025_10_04_084229_create_heroes_table', 3),
(12, '2025_10_04_084404_create_pricings_table', 3),
(13, '2025_10_04_084456_create_requirements_table', 3),
(14, '2025_10_04_084516_create_faqs_table', 3),
(15, '2025_10_04_130953_create_quote_orders_table', 4),
(16, '2025_10_05_040710_create_settings_table', 5),
(17, '2025_10_05_042100_create_hours_table', 5),
(18, '2025_10_05_053822_create_blogs_table', 6),
(19, '2025_10_05_095312_create_reviews_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_permissions`
--

INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 992),
(2, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 992),
(4, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 992),
(5, 'App\\Models\\User', 992),
(7, 'App\\Models\\User', 992),
(8, 'App\\Models\\User', 1),
(8, 'App\\Models\\User', 992),
(9, 'App\\Models\\User', 1),
(9, 'App\\Models\\User', 992),
(10, 'App\\Models\\User', 1),
(11, 'App\\Models\\User', 1),
(11, 'App\\Models\\User', 992),
(12, 'App\\Models\\User', 1),
(12, 'App\\Models\\User', 992),
(13, 'App\\Models\\User', 1),
(13, 'App\\Models\\User', 992),
(14, 'App\\Models\\User', 1),
(14, 'App\\Models\\User', 3),
(15, 'App\\Models\\User', 1),
(15, 'App\\Models\\User', 3),
(15, 'App\\Models\\User', 992),
(16, 'App\\Models\\User', 1),
(16, 'App\\Models\\User', 3),
(16, 'App\\Models\\User', 992),
(17, 'App\\Models\\User', 992),
(19, 'App\\Models\\User', 992),
(20, 'App\\Models\\User', 992),
(21, 'App\\Models\\User', 992),
(23, 'App\\Models\\User', 992),
(24, 'App\\Models\\User', 992),
(25, 'App\\Models\\User', 992),
(27, 'App\\Models\\User', 992),
(28, 'App\\Models\\User', 992),
(29, 'App\\Models\\User', 992),
(31, 'App\\Models\\User', 992),
(32, 'App\\Models\\User', 992),
(33, 'App\\Models\\User', 992),
(35, 'App\\Models\\User', 992),
(36, 'App\\Models\\User', 992),
(37, 'App\\Models\\User', 992),
(39, 'App\\Models\\User', 992),
(40, 'App\\Models\\User', 992),
(41, 'App\\Models\\User', 992),
(43, 'App\\Models\\User', 992),
(44, 'App\\Models\\User', 992),
(45, 'App\\Models\\User', 992),
(47, 'App\\Models\\User', 992),
(48, 'App\\Models\\User', 992),
(49, 'App\\Models\\User', 992),
(51, 'App\\Models\\User', 992),
(52, 'App\\Models\\User', 992),
(53, 'App\\Models\\User', 992),
(55, 'App\\Models\\User', 992),
(56, 'App\\Models\\User', 992),
(57, 'App\\Models\\User', 992),
(59, 'App\\Models\\User', 992),
(60, 'App\\Models\\User', 992),
(61, 'App\\Models\\User', 992),
(63, 'App\\Models\\User', 992),
(64, 'App\\Models\\User', 992),
(65, 'App\\Models\\User', 992),
(67, 'App\\Models\\User', 992),
(68, 'App\\Models\\User', 992),
(69, 'App\\Models\\User', 992),
(71, 'App\\Models\\User', 992),
(72, 'App\\Models\\User', 992),
(73, 'App\\Models\\User', 992),
(75, 'App\\Models\\User', 992),
(76, 'App\\Models\\User', 992),
(77, 'App\\Models\\User', 992),
(79, 'App\\Models\\User', 992),
(80, 'App\\Models\\User', 992),
(81, 'App\\Models\\User', 992),
(83, 'App\\Models\\User', 992),
(84, 'App\\Models\\User', 992),
(85, 'App\\Models\\User', 992),
(87, 'App\\Models\\User', 992),
(88, 'App\\Models\\User', 992),
(89, 'App\\Models\\User', 992),
(91, 'App\\Models\\User', 992),
(92, 'App\\Models\\User', 992),
(93, 'App\\Models\\User', 992),
(94, 'App\\Models\\User', 992),
(95, 'App\\Models\\User', 992),
(96, 'App\\Models\\User', 992),
(97, 'App\\Models\\User', 992),
(98, 'App\\Models\\User', 992),
(99, 'App\\Models\\User', 992),
(100, 'App\\Models\\User', 992),
(101, 'App\\Models\\User', 992),
(102, 'App\\Models\\User', 992),
(103, 'App\\Models\\User', 992),
(104, 'App\\Models\\User', 992),
(105, 'App\\Models\\User', 992),
(106, 'App\\Models\\User', 992),
(107, 'App\\Models\\User', 992),
(108, 'App\\Models\\User', 992),
(109, 'App\\Models\\User', 992),
(110, 'App\\Models\\User', 992),
(111, 'App\\Models\\User', 992),
(112, 'App\\Models\\User', 992),
(113, 'App\\Models\\User', 992),
(114, 'App\\Models\\User', 992),
(115, 'App\\Models\\User', 992),
(116, 'App\\Models\\User', 992),
(117, 'App\\Models\\User', 992),
(118, 'App\\Models\\User', 992),
(119, 'App\\Models\\User', 992),
(123, 'App\\Models\\User', 992),
(124, 'App\\Models\\User', 992),
(125, 'App\\Models\\User', 992),
(126, 'App\\Models\\User', 992),
(127, 'App\\Models\\User', 992),
(128, 'App\\Models\\User', 992),
(129, 'App\\Models\\User', 992),
(130, 'App\\Models\\User', 992),
(131, 'App\\Models\\User', 992),
(132, 'App\\Models\\User', 992),
(133, 'App\\Models\\User', 992),
(134, 'App\\Models\\User', 992),
(135, 'App\\Models\\User', 992),
(136, 'App\\Models\\User', 992),
(137, 'App\\Models\\User', 992),
(138, 'App\\Models\\User', 992),
(139, 'App\\Models\\User', 992),
(140, 'App\\Models\\User', 992),
(141, 'App\\Models\\User', 992),
(142, 'App\\Models\\User', 992),
(143, 'App\\Models\\User', 992),
(144, 'App\\Models\\User', 992),
(145, 'App\\Models\\User', 992),
(146, 'App\\Models\\User', 992),
(147, 'App\\Models\\User', 992),
(148, 'App\\Models\\User', 992),
(149, 'App\\Models\\User', 992),
(150, 'App\\Models\\User', 992),
(151, 'App\\Models\\User', 992),
(152, 'App\\Models\\User', 992),
(153, 'App\\Models\\User', 992),
(154, 'App\\Models\\User', 992),
(155, 'App\\Models\\User', 992),
(156, 'App\\Models\\User', 992),
(157, 'App\\Models\\User', 992),
(158, 'App\\Models\\User', 992),
(159, 'App\\Models\\User', 992),
(160, 'App\\Models\\User', 992),
(161, 'App\\Models\\User', 992),
(162, 'App\\Models\\User', 992),
(163, 'App\\Models\\User', 992),
(164, 'App\\Models\\User', 992),
(165, 'App\\Models\\User', 992),
(166, 'App\\Models\\User', 992),
(167, 'App\\Models\\User', 992),
(168, 'App\\Models\\User', 992),
(169, 'App\\Models\\User', 992),
(170, 'App\\Models\\User', 992),
(171, 'App\\Models\\User', 992),
(172, 'App\\Models\\User', 992),
(173, 'App\\Models\\User', 992),
(174, 'App\\Models\\User', 992),
(175, 'App\\Models\\User', 992),
(176, 'App\\Models\\User', 992),
(177, 'App\\Models\\User', 992),
(178, 'App\\Models\\User', 992),
(179, 'App\\Models\\User', 992),
(180, 'App\\Models\\User', 992),
(181, 'App\\Models\\User', 992),
(182, 'App\\Models\\User', 992),
(183, 'App\\Models\\User', 992),
(184, 'App\\Models\\User', 992),
(185, 'App\\Models\\User', 992),
(186, 'App\\Models\\User', 992),
(187, 'App\\Models\\User', 992),
(188, 'App\\Models\\User', 992),
(189, 'App\\Models\\User', 992),
(190, 'App\\Models\\User', 992),
(191, 'App\\Models\\User', 992),
(192, 'App\\Models\\User', 992),
(193, 'App\\Models\\User', 992),
(194, 'App\\Models\\User', 992),
(195, 'App\\Models\\User', 992),
(196, 'App\\Models\\User', 992),
(197, 'App\\Models\\User', 992),
(198, 'App\\Models\\User', 992),
(199, 'App\\Models\\User', 992),
(200, 'App\\Models\\User', 992),
(201, 'App\\Models\\User', 992),
(202, 'App\\Models\\User', 992),
(203, 'App\\Models\\User', 992),
(213, 'App\\Models\\User', 992),
(214, 'App\\Models\\User', 992),
(215, 'App\\Models\\User', 992),
(216, 'App\\Models\\User', 992),
(217, 'App\\Models\\User', 992),
(218, 'App\\Models\\User', 992),
(222, 'App\\Models\\User', 992),
(223, 'App\\Models\\User', 992),
(224, 'App\\Models\\User', 992),
(231, 'App\\Models\\User', 992),
(232, 'App\\Models\\User', 992),
(233, 'App\\Models\\User', 992),
(234, 'App\\Models\\User', 992),
(235, 'App\\Models\\User', 992),
(236, 'App\\Models\\User', 992),
(237, 'App\\Models\\User', 992),
(238, 'App\\Models\\User', 992),
(239, 'App\\Models\\User', 992),
(240, 'App\\Models\\User', 992),
(241, 'App\\Models\\User', 992),
(242, 'App\\Models\\User', 992),
(243, 'App\\Models\\User', 992),
(244, 'App\\Models\\User', 992),
(245, 'App\\Models\\User', 992),
(246, 'App\\Models\\User', 992),
(247, 'App\\Models\\User', 992),
(248, 'App\\Models\\User', 992),
(252, 'App\\Models\\User', 992),
(253, 'App\\Models\\User', 992),
(254, 'App\\Models\\User', 992);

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
(2, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 23);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'edit articles', 'web', '2023-09-22 21:38:03', '2023-09-22 21:38:03'),
(2, 'view user_management', 'web', '2023-09-22 22:18:33', '2023-09-22 22:18:33'),
(3, 'edit user_management', 'web', '2023-09-22 22:18:33', '2023-09-22 22:18:33'),
(4, 'delete user_management', 'web', '2023-09-22 22:18:33', '2023-09-22 22:18:33'),
(5, 'view category', 'web', '2023-09-23 02:14:32', '2023-09-23 02:14:32'),
(6, 'edit category', 'web', '2023-09-23 02:14:32', '2023-09-23 02:14:32'),
(7, 'delete category', 'web', '2023-09-23 02:14:32', '2023-09-23 02:14:32'),
(8, 'view sub_category', 'web', '2023-09-23 02:14:37', '2023-09-23 02:14:37'),
(9, 'edit sub_category', 'web', '2023-09-23 02:14:37', '2023-09-23 02:14:37'),
(10, 'delete sub_category', 'web', '2023-09-23 02:14:37', '2023-09-23 02:14:37'),
(11, 'view brand', 'web', '2023-09-23 02:14:41', '2023-09-23 02:14:41'),
(12, 'edit brand', 'web', '2023-09-23 02:14:41', '2023-09-23 02:14:41'),
(13, 'delete brand', 'web', '2023-09-23 02:14:41', '2023-09-23 02:14:41'),
(14, 'view service_name', 'web', '2023-11-28 23:23:25', '2023-11-28 23:23:25'),
(15, 'edit service_name', 'web', '2023-11-28 23:23:26', '2023-11-28 23:23:26'),
(16, 'delete service_name', 'web', '2023-11-28 23:23:26', '2023-11-28 23:23:26');

-- --------------------------------------------------------

--
-- Table structure for table `permission_categories`
--

CREATE TABLE `permission_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) DEFAULT NULL,
  `name` varchar(191) DEFAULT NULL,
  `type` varchar(191) DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT NULL,
  `local` timestamp NULL DEFAULT NULL,
  `online` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_categories`
--

INSERT INTO `permission_categories` (`id`, `title`, `name`, `type`, `status`, `local`, `online`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'User Management', 'user_management', 'setting', 'Active', NULL, NULL, NULL, '2023-09-22 22:18:33', '2023-09-22 22:18:33'),
(2, 'Category', 'category', 'products', 'Active', NULL, NULL, NULL, '2023-09-23 02:14:31', '2023-09-23 02:14:31'),
(3, 'Sub Category', 'sub_category', 'products', 'Active', NULL, NULL, NULL, '2023-09-23 02:14:37', '2023-09-23 02:14:37'),
(4, 'Brand', 'brand', 'products', 'Active', NULL, NULL, NULL, '2023-09-23 02:14:41', '2023-09-23 02:14:41'),
(5, 'Service Name', 'service_name', 'products', 'Active', NULL, NULL, NULL, '2023-11-28 23:23:25', '2023-11-28 23:23:25');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pricings`
--

CREATE TABLE `pricings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `features` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `under_price` int(20) DEFAULT NULL,
  `over_price` int(20) DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pricings`
--

INSERT INTO `pricings` (`id`, `title`, `description`, `price`, `features`, `button_text`, `pdf_file`, `image`, `under_price`, `over_price`, `type`, `created_at`, `updated_at`) VALUES
(2, 'Pricing', '<p>description</p>', 120.00, NULL, 'download file', 'pdfs/1759576865_68e10321b3a22.pdf', 'gallery/1759576865_68e10321b40ff.png', 820, 750, 'js', '2025-10-04 05:14:19', '2025-10-04 05:21:41'),
(3, 'Test Blog', '<div style=\"color: #cccccc;background-color: #1f1f1f;font-family: Consolas, \'Courier New\', monospace;font-weight: normal;font-size: 16px;line-height: 22px;white-space: pre;\"><div><span style=\"color: #d4d4d4;\">&nbsp; </span><span style=\"color: #c586c0;\">if</span><span style=\"color: #d4d4d4;\"> (</span><span style=\"color: #9cdcfe;\">$request</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #dcdcaa;\">hasFile</span><span style=\"color: #d4d4d4;\">(</span><span style=\"color: #ce9178;\">\'pdf_file\'</span><span style=\"color: #d4d4d4;\">)) {</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$pdfPath</span><span style=\"color: #d4d4d4;\"> = </span><span style=\"color: #dcdcaa;\">time</span><span style=\"color: #d4d4d4;\">() </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #ce9178;\">\'_\'</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #dcdcaa;\">uniqid</span><span style=\"color: #d4d4d4;\">() </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #ce9178;\">\'.\'</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #9cdcfe;\">$request</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #9cdcfe;\">pdf_file</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #dcdcaa;\">extension</span><span style=\"color: #d4d4d4;\">();</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$request</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #9cdcfe;\">pdf_file</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #dcdcaa;\">move</span><span style=\"color: #d4d4d4;\">(</span><span style=\"color: #dcdcaa;\">public_path</span><span style=\"color: #d4d4d4;\">(</span><span style=\"color: #ce9178;\">\'pdfs\'</span><span style=\"color: #d4d4d4;\">), </span><span style=\"color: #9cdcfe;\">$pdfPath</span><span style=\"color: #d4d4d4;\">);</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$data</span><span style=\"color: #d4d4d4;\">[</span><span style=\"color: #ce9178;\">\'pdf_file\'</span><span style=\"color: #d4d4d4;\">] = </span><span style=\"color: #ce9178;\">\'pdfs/\'</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #9cdcfe;\">$pdfPath</span><span style=\"color: #d4d4d4;\">;</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; }</span></div><br><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$imagePath</span><span style=\"color: #d4d4d4;\"> = </span><span style=\"color: #569cd6;\">null</span><span style=\"color: #d4d4d4;\">;</span></div><br><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #c586c0;\">if</span><span style=\"color: #d4d4d4;\"> (</span><span style=\"color: #9cdcfe;\">$request</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #dcdcaa;\">hasFile</span><span style=\"color: #d4d4d4;\">(</span><span style=\"color: #ce9178;\">\'image\'</span><span style=\"color: #d4d4d4;\">)) {</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$imageName</span><span style=\"color: #d4d4d4;\"> = </span><span style=\"color: #dcdcaa;\">time</span><span style=\"color: #d4d4d4;\">() </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #ce9178;\">\'_\'</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #dcdcaa;\">uniqid</span><span style=\"color: #d4d4d4;\">() </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #ce9178;\">\'.\'</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #9cdcfe;\">$request</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #9cdcfe;\">image</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #dcdcaa;\">extension</span><span style=\"color: #d4d4d4;\">();</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$request</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #9cdcfe;\">image</span><span style=\"color: #d4d4d4;\">-&gt;</span><span style=\"color: #dcdcaa;\">move</span><span style=\"color: #d4d4d4;\">(</span><span style=\"color: #dcdcaa;\">public_path</span><span style=\"color: #d4d4d4;\">(</span><span style=\"color: #ce9178;\">\'gallery\'</span><span style=\"color: #d4d4d4;\">), </span><span style=\"color: #9cdcfe;\">$imageName</span><span style=\"color: #d4d4d4;\">);</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$imagePath</span><span style=\"color: #d4d4d4;\"> = </span><span style=\"color: #ce9178;\">\'gallery/\'</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #d4d4d4;\">.</span><span style=\"color: #d4d4d4;\"> </span><span style=\"color: #9cdcfe;\">$imageName</span><span style=\"color: #d4d4d4;\">;</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; }</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #c586c0;\">if</span><span style=\"color: #d4d4d4;\"> (</span><span style=\"color: #9cdcfe;\">$imagePath</span><span style=\"color: #d4d4d4;\">) {</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </span><span style=\"color: #9cdcfe;\">$data</span><span style=\"color: #d4d4d4;\">[</span><span style=\"color: #ce9178;\">\'image\'</span><span style=\"color: #d4d4d4;\">] = </span><span style=\"color: #9cdcfe;\">$imagePath</span><span style=\"color: #d4d4d4;\">;</span></div><div><span style=\"color: #d4d4d4;\">&nbsp; &nbsp; &nbsp; &nbsp; }</span></div><br><br></div><p><br></p>', 125.00, NULL, 'show more', 'pdfs/1759577020_68e103bc32989.pdf', 'gallery/1759577020_68e103bc33019.jpg', 100, 120, 'jds', '2025-10-04 05:23:40', '2025-10-04 05:23:40'),
(4, 'Pricing', '<p>@foreach ($reviews as $review)<br>&nbsp; &nbsp; &lt;div class=\"review-card\"&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;div class=\"stars\" aria-label=\"Rating: {{ $review-&gt;star }} out of 5\"&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; @for ($i = 0; $i &lt; $review-&gt;star; $i++)<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &lt;span class=\"star\"&gt;★&lt;/span&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; @endfor<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;/div&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;p class=\"review-text\"&gt;{{ $review-&gt;review }}&lt;/p&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;div class=\"review-author\"&gt;&amp;lt;{{ $review-&gt;name }}&amp;gt;&lt;/div&gt;<br>&nbsp; &nbsp; &lt;/div&gt;<br>@endforeach<br><br></p>', 120.00, NULL, 'wow', 'pdfs/1759659098_68e2445ae4fc1.pdf', 'gallery/1759659098_68e2445ae57f3.jpg', 20, 30, 'radiant', '2025-10-05 04:11:38', '2025-10-05 04:11:38'),
(5, 'rescheck', 'rescheck', 10.00, '', NULL, 'pdfs/1759659417_68e245999c8c6.pdf', 'gallery/1759659428_68e245a40b0ef.jpg', NULL, NULL, 'rescheck', NULL, '2025-10-05 04:17:08'),
(6, 'material', NULL, 50.00, NULL, NULL, NULL, NULL, NULL, NULL, 'material', NULL, NULL),
(7, 'architecture', NULL, 10.00, NULL, NULL, NULL, NULL, NULL, NULL, 'architecture', NULL, NULL),
(8, 'Electrical', '<div class=\"report-details\" style=\"opacity: 1; transform: translateY(0px); transition: opacity 0.5s, transform 0.5s;\">\r\n                    <h4>Report Includes</h4>\r\n                    <ul><li><b>Electrical</b></li><li>Residential Energy Compliance Certificate</li><li>Energy efficiency calculations</li></ul>\r\n\r\n                    <p class=\"note\">☆ Using Electrical<br>\r\n                        ☆List of states that accept Electrical <a>link</a><br>\r\n                        ☆ Accepted in all 50 US states*</p>\r\n\r\n                    <p>*The majority of the United States uses Electrical to show compliance. However, some states allow\r\n                        Electrical use by county or jurisdiction rather than statewide, so please confirm with your\r\n                        Local Municipality what their requirements are. <br><br>\r\n                        *As the only way to create a Electrical is to use the Government website, the delivery time may\r\n                        be extended in case their website isdown and they haven’t issued a warning, which is out of my\r\n                        control.\r\n\r\n                    </p>\r\n\r\n                    <div class=\"delivery\">\r\n                        <h4>Delivery Time</h4>\r\n                        <p>2 business days<br>\r\n                            24h Delivery Available</p>\r\n                    </div>\r\n                </div><p><br></p>', 10.00, NULL, 'Download Sample Report', 'pdfs/1759659887_68e2476f39f8a.pdf', 'gallery/1759659887_68e2476f3a551.png', NULL, NULL, 'electrical', NULL, '2025-10-05 04:24:47'),
(9, 'plumbing', NULL, 50.00, NULL, NULL, NULL, NULL, NULL, NULL, 'plumbing', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quote_orders`
--

CREATE TABLE `quote_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `square_footage` int(11) NOT NULL,
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`services`)),
  `amount` decimal(10,2) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quote_orders`
--

INSERT INTO `quote_orders` (`id`, `first_name`, `last_name`, `email`, `phone`, `address`, `square_footage`, `services`, `amount`, `transaction_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e123057ce62', 'pending', '2025-10-04 07:37:09', '2025-10-04 07:37:09'),
(2, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e12333da794', 'pending', '2025-10-04 07:37:55', '2025-10-04 07:37:55'),
(3, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e1236422a3a', 'pending', '2025-10-04 07:38:44', '2025-10-04 07:38:44'),
(4, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e123949e49c', 'pending', '2025-10-04 07:39:32', '2025-10-04 07:39:32'),
(5, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e123a05bb41', 'pending', '2025-10-04 07:39:44', '2025-10-04 07:39:44'),
(6, 'asif', 'hossain', 'asif@gmail.com', '01758040000', 'Dhaka', 6, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e126b15837a', 'paid', '2025-10-04 07:52:49', '2025-10-04 07:56:42');

-- --------------------------------------------------------

--
-- Table structure for table `requirements`
--

CREATE TABLE `requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requirements`
--

INSERT INTO `requirements` (`id`, `title`, `description`, `button_text`, `pdf_file`, `image`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Laravel Develoerasif', '<h3>What information is needed for Radiant Design</h3>\r\n        <h4>Floor plans that include the following information:</h4>\r\n        <ul><li>Measurements (in feet) of all interior walls, including hallways and closets.</li><li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li><li>Marked bathtubs and stairs.</li><li>Room names</li><li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).\r\n          </li><li>Insulation values of the ceiling, walls, and floors.</li><li>Type of windows and their U value, if known.</li><li>Preferred brand of equipment.</li></ul>\r\n\r\n        <p>If you don\'t have official floor plans, you can always create a hand drawing (as shown on this\r\n          drawing), but I urge you to double-check all measurements, as people often miscalculate the\r\n          measurements. In this case, Graph paper will be your best friend.</p>\r\n        <p><br></p>', 'download file', 'pdfs/1759577684_68e10654a5898.pdf', 'gallery/1759577684_68e10654a5e44.jpg', 'js', '2025-10-04 05:34:44', '2025-10-04 05:37:03'),
(2, 'requirement', '<p>asif khan</p>', 'this is button', 'pdfs/1759577892_68e10724766e8.pdf', 'gallery/1759577892_68e1072476ea7.jpg', 'jds', '2025-10-04 05:37:34', '2025-10-04 05:38:12'),
(3, 'Accounts Manager', '<p>@foreach ($reviews as $review)<br>&nbsp; &nbsp; &lt;div class=\"review-card\"&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;div class=\"stars\" aria-label=\"Rating: {{ $review-&gt;star }} out of 5\"&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; @for ($i = 0; $i &lt; $review-&gt;star; $i++)<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &lt;span class=\"star\"&gt;★&lt;/span&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; @endfor<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;/div&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;p class=\"review-text\"&gt;{{ $review-&gt;review }}&lt;/p&gt;<br>&nbsp; &nbsp; &nbsp; &nbsp; &lt;div class=\"review-author\"&gt;&amp;lt;{{ $review-&gt;name }}&amp;gt;&lt;/div&gt;<br>&nbsp; &nbsp; &lt;/div&gt;<br>@endforeach<br><br></p>', 'nicw', 'pdfs/1759659121_68e2447146228.pdf', 'gallery/1759659121_68e2447146711.jpg', 'radiant', '2025-10-05 04:12:01', '2025-10-05 04:12:01'),
(4, 'rescheck', 'rescheck', NULL, NULL, NULL, 'rescheck', NULL, NULL),
(5, 'material', 'material', NULL, NULL, NULL, 'material', NULL, NULL),
(6, 'architecture', 'architecture', NULL, NULL, NULL, 'architecture', NULL, NULL),
(7, 'What\'s needed?', '<h3>What information is needed for Electrical?</h3>\r\n                    <h4>Floor plans that include the following information:</h4>\r\n                    <ul><li>Measurements (in feet) of all interior walls, including hallways and closets.</li><li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li><li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).\r\n                        </li><li>Insulation values of the ceiling, walls, and floors.</li><li>Type of windows and their U value, if known.</li><li>IECC year.</li></ul>\r\n\r\n                    <p>If you don’t have official floor plans, you can always create a hand drawing (as shown on this\r\n                        drawing), but I urge you to double-check all measurements, as people often miscalculate the\r\n                        measurements. In this case, Graph paper will be your best frien</p><br>', 'Download Sample Report', 'pdfs/1759659933_68e2479d32d4e.pdf', 'gallery/1759659933_68e2479d33511.jpg', 'electrical', NULL, '2025-10-05 04:29:32'),
(8, 'plumbing', 'plumbing', 'plumbing', NULL, NULL, 'plumbing', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `review` text NOT NULL,
  `star` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `review`, `star`, `created_at`, `updated_at`) VALUES
(2, 'Nisshan Vhai', 'Outstanding service and attention to detail! Bobby provided comprehensive HVAC design that exceeded our expectations. The communication was excellent throughout the process, and the final deliverable was professional and easy to understand. Highly recommended for anyone needing precise HVAC calculations.', '1', '2025-10-05 04:04:41', '2025-10-05 04:04:41'),
(3, 'ASIF HOSSAIN', '@foreach ($reviews as $review)\r\n    <div class=\"review-card\">\r\n        <div class=\"stars\" aria-label=\"Rating: {{ $review->star }} out of 5\">\r\n            @for ($i = 0; $i < $review->star; $i++)\r\n                <span class=\"star\">★</span>\r\n            @endfor\r\n        </div>\r\n        <p class=\"review-text\">{{ $review->review }}</p>\r\n        <div class=\"review-author\">&lt;{{ $review->name }}&gt;</div>\r\n    </div>\r\n@endforeach', '3', '2025-10-05 04:09:27', '2025-10-05 04:09:27');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `guard_name` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'web', '2020-03-12 14:19:59', '2020-03-12 14:19:59'),
(2, 'admin', 'web', '2020-03-12 14:19:59', '2020-03-12 14:19:59'),
(3, 'user', 'web', '2020-03-12 14:19:59', '2020-03-12 14:19:59'),
(4, 'agent', 'web', '2020-03-12 14:19:59', '2020-03-12 14:19:59'),
(5, 'support', 'web', '2020-03-12 14:19:59', '2020-03-12 14:19:59'),
(6, 'member', 'web', '2020-03-12 14:19:59', '2020-03-12 14:19:59'),
(7, 'Employee', 'web', '2023-09-09 11:52:30', '2023-09-09 11:52:30');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(2, 2),
(2, 3),
(3, 2),
(3, 3),
(4, 2),
(4, 3),
(5, 2),
(5, 3),
(6, 2),
(6, 3),
(7, 2),
(7, 3),
(8, 2),
(8, 3),
(9, 2),
(9, 3),
(10, 2),
(10, 3),
(11, 2),
(11, 3),
(12, 2),
(12, 3),
(13, 2),
(13, 3),
(14, 2),
(14, 3),
(15, 2),
(15, 3),
(16, 2),
(16, 3);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `image`, `type`, `created_at`, `updated_at`) VALUES
(2, 'Manual J D S Calculations', 'manual-j-d-s-calculations', 'We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20 years of experience and using ACCA approved software.\r\n\r\nManual JDS provides essential technical information that HVAC contractors use when choosing HVAC equipment for a residential application, ensuring effective system performance and energy efficiency.\r\n\r\n●Manual J calculates the heating and cooling loads for the right capacity of HVAC equipment.\r\n●Manual D focuses on duct system design for optimal airflow based on a room-by-room need to ensure an evenly heated and cooled home.\r\n●Manual S specifies equipment selection to match calculated loads and duct designs.\r\n\r\nFollowing these manuals helps avoid issues like system underperformance, temperature imbalances, and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'service/1759587005_68e12abd5dc77.jpg', 'jds', '2025-10-04 08:10:05', '2025-10-04 08:10:05'),
(3, 'Manual J and Manual S', 'manual-j-and-manual-s', 'We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20 years of experience and using ACCA approved software.\r\n\r\nManual JDS provides essential technical information that HVAC contractors use when choosing HVAC equipment for a residential application, ensuring effective system performance and energy efficiency.\r\n\r\n●Manual J calculates the heating and cooling loads for the right capacity of HVAC equipment.\r\n●Manual D focuses on duct system design for optimal airflow based on a room-by-room need to ensure an evenly heated and cooled home.\r\n●Manual S specifies equipment selection to match calculated loads and duct designs.\r\n\r\nFollowing these manuals helps avoid issues like system underperformance, temperature imbalances, and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'service/1759587029_68e12ad523c05.jpg', 'js', '2025-10-04 08:10:29', '2025-10-04 08:10:29'),
(4, 'Radiant Design', 'radiant-design', 'We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20 years of experience and using ACCA approved software.\r\n\r\nManual JDS provides essential technical information that HVAC contractors use when choosing HVAC equipment for a residential application, ensuring effective system performance and energy efficiency.\r\n\r\n●Manual J calculates the heating and cooling loads for the right capacity of HVAC equipment.\r\n●Manual D focuses on duct system design for optimal airflow based on a room-by-room need to ensure an evenly heated and cooled home.\r\n●Manual S specifies equipment selection to match calculated loads and duct designs.\r\n\r\nFollowing these manuals helps avoid issues like system underperformance, temperature imbalances, and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'service/1759587053_68e12aed44a15.jpg', 'radiant', '2025-10-04 08:10:53', '2025-10-04 08:10:53');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('I5IHyDM2h6psFA4rH1bth71WbCV5DjwysLNWentO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:120.0) Gecko/20100101 Firefox/120.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicGMxYTE3ZnR1elk0eFdIMnBhRXByT2JDUGdpOVZZSnlJbDdsRzNTVCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1698552730);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `site_title` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `copyright_text` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `about_site` text DEFAULT NULL,
  `video_link` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `logo`, `favicon`, `site_title`, `short_description`, `copyright_text`, `address`, `phone`, `whatsapp`, `email`, `facebook`, `twitter`, `linkedin`, `youtube`, `about_site`, `video_link`, `meta_title`, `meta_description`, `meta_keywords`, `meta_image`, `created_at`, `updated_at`) VALUES
(1, 'uploads/settings/logo_1759638734.jpg', 'uploads/settings/favicon_1759638734.jpg', 'AIR Design Solution', 'Join Our Team – TechGiant Pro-TGP is Hiring! TechGiant Pro-TGP, a leading web and software development company in Bangladesh, is looking for talented professionals to join our growing team.', '2025 Air Design Solution. All Rights Reserved', '123 Design Ave, Engineering City', '01866658542', '+8801758040074', 'asif@gmail.com', 'https://www.facebook.com/mdasifraj.moyna/', 'https://www.facebook.com/mdasifraj.moyna/', 'https://www.facebook.com/mdasifraj.moyna/', 'https://youtu.be/t9MJ1gxcJ4w?si=1mYMmgTP2WXGBIgv', '<h3>Asif hossain I\'m a Master HVACR license holder with over 20 years of experience in the US HVAC industry, 15 years as an\r\n          HVAC System Designer, and thousands of projects under my belt.</h3>\r\n        <p>Many engineers know how to design a system on paper, but they often overlook the real-world challenges\r\n          installers face, which is where my unique background allows me to provide you with the best of both worlds.\r\n        </p>\r\n        <p>I offer various services, including Manual JS, Manual JDS, Radiant design, ERV/HRV design, Rescheck,\r\n          Florida R405, Title 24, and Material takeoff.</p>\r\n        <p>Whether you\'re a contractor or a DIY homeowner, I\'m here to help you with all your HVAC design needs.</p><p><br></p>', 'https://youtu.be/t9MJ1gxcJ4w?si=1mYMmgTP2WXGBIgv', NULL, NULL, NULL, NULL, '2025-10-05 04:29:37', '2025-10-04 23:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `personal_team` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `user_id`, `name`, `personal_team`, `created_at`, `updated_at`) VALUES
(1, 1, 'Avijit\'s Team', 1, '2023-09-21 02:34:04', '2023-09-21 02:34:04'),
(2, 2, 'Admin\'s Team', 1, '2023-09-23 00:08:01', '2023-09-23 00:08:01');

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
  `type` varchar(255) DEFAULT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `type`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `profile_photo_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 'Admin', 'admin@gmail.com', NULL, '$2y$10$xAKfG4nGD0u5D8T2dRP5Iu6PHzw.t8sxjY9CBF3vYbGQuXO1L/Ioq', 'admin', NULL, NULL, NULL, NULL, NULL, '2023-09-23 00:08:01', '2024-01-20 09:31:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_has_permissions`
--

CREATE TABLE `user_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_has_permissions`
--

INSERT INTO `user_has_permissions` (`permission_id`, `model_type`, `user_id`) VALUES
(2, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_has_roles`
--

CREATE TABLE `user_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(191) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `heroes`
--
ALTER TABLE `heroes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hours`
--
ALTER TABLE `hours`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permission_categories`
--
ALTER TABLE `permission_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pricings`
--
ALTER TABLE `pricings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quote_orders`
--
ALTER TABLE `quote_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requirements`
--
ALTER TABLE `requirements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_user_id_index` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_has_permissions`
--
ALTER TABLE `user_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`user_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`user_id`,`model_type`);

--
-- Indexes for table `user_has_roles`
--
ALTER TABLE `user_has_roles`
  ADD PRIMARY KEY (`role_id`,`user_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`user_id`,`model_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `heroes`
--
ALTER TABLE `heroes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `hours`
--
ALTER TABLE `hours`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `permission_categories`
--
ALTER TABLE `permission_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pricings`
--
ALTER TABLE `pricings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `quote_orders`
--
ALTER TABLE `quote_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `requirements`
--
ALTER TABLE `requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
