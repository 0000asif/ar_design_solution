-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 11:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `asif_ar_design`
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
(2, 'HVAC design Manual J, Manual S and Manual D', 'hvac-design-manual-j-manual-s-and-manual-d', 'Asif Hossain', 'blog/1761675032_6901071858704.png', 'Manual JDS , Material Take off, Manual JS, manual D', '<p dir=\"auto\" style=\"white-space-collapse: preserve;\">\"Manual JDS\" typically refers to a set of three key technical manuals developed by the Air Conditioning Contractors of America (ACCA) for HVAC system design in residential buildings: Manual J, Manual D, and Manual S. These manuals provide standardized guidelines for professionals to ensure efficient, properly sized heating and cooling systems.</p><p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual J: This is the foundational manual focused on residential load calculations. It outlines procedures to determine a home\'s heating and cooling requirements based on factors like insulation, windows, orientation, climate, and occupancy, helping to avoid oversizing or under sizing equipmen</p><p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual D: Building on Manual J, this manual covers duct design. It specifies how to size and layout ductwork to distribute air effectively throughout the home, ensuring balanced airflow and optimal system performance</p><p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual S: This manual deals with equipment selection and sizing. Using data from Manual J load calculations, it guides the choice of HVAC units (like furnaces, air conditioners, or heat pumps) that match the home\'s needs without excess capacity, promoting energy efficiency.</p>', '2025-10-05 03:24:29', '2025-10-28 12:13:04'),
(3, 'Manual JDS', 'manual-jds', 'Manual J, Manual S and Manual D', 'blog/1761673365_6901009500972.png', 'HVAC Design Heat load calculation or Manual J Manual S and Manual D', '<p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual J, Manual D, and Manual S. These manuals provide standardized guidelines to ensure efficient, properly sized heating and cooling systems that meet building codes and homeowner comfort needs.</p>\r\n<h3 dir=\"auto\">Manual J: Residential Load Calculation</h3>\r\n<p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual J is the national ANSI-recognized standard for calculating the heating and cooling loads of single-family detached homes. It determines the required HVAC capacity by evaluating factors like the home\'s size, orientation, insulation, windows, local climate, and energy efficiency features through on-site measurements and inspections. This load calculation is crucial to avoid oversizing or undersizing equipment, which can lead to inefficiency, higher energy bills, or inadequate comfort.</p><h3 dir=\"auto\">Manual D: Residential Duct Systems</h3><p dir=\"auto\" style=\"white-space-collapse: preserve;\">\r\n</p><p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual D focuses on the design and installation of ductwork for air distribution. It uses data from Manual J to guide the creation of efficient duct systems, including proper sizing, sealing, and insulation to minimize air leaks, energy waste, and equipment strain. Well-designed ducts ensure balanced airflow, improved indoor air quality, and overall system performance.</p><h3 dir=\"auto\">Manual S: Residential Equipment Selection</h3><p dir=\"auto\" style=\"white-space-collapse: preserve;\">\r\n</p><p dir=\"auto\" style=\"white-space-collapse: preserve;\">Manual S provides specifications for selecting heating and cooling equipment based on the load calculations from Manual J. It covers aspects like equipment sizing, ventilation requirements, and air distribution to match the system\'s capacity precisely to the home\'s needs, promoting energy efficiency and longevity.</p><p><br></p>', '2025-10-16 03:01:35', '2025-10-28 11:55:32');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Rose', 'rose', '2025-10-15 00:16:18', '2025-10-15 00:16:18'),
(2, 'Modern', 'modern', '2025-10-15 00:18:09', '2025-10-15 00:18:09'),
(3, 'Traditional', 'traditional', '2025-10-15 00:18:27', '2025-10-15 00:18:27'),
(4, 'Venteze', 'venteze', '2025-10-20 00:33:53', '2025-10-20 00:33:53');

-- --------------------------------------------------------

--
-- Table structure for table `designs`
--

CREATE TABLE `designs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `short_description` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(20,2) NOT NULL,
  `dis_price` decimal(20,2) NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`features`)),
  `tag` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `designs`
--

INSERT INTO `designs` (`id`, `category_id`, `title`, `slug`, `image`, `short_description`, `description`, `price`, `dis_price`, `features`, `tag`, `created_at`, `updated_at`) VALUES
(2, 3, 'Architectural floor plan 2d and 3D for 1500 sft area', 'architectural-floor-plan-2d-and-3d-for-1500-sft-area', 'gallery/1763545905_691d9331eb5a7.png', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 1500.00, 1200.00, '[\"villa\",\"residence house\",\"twin house\"]', '2d ,3d architectural plan', '2025-10-15 03:44:02', '2025-11-28 18:22:42'),
(3, 2, 'Modern 3D Design', 'modern-3d-design', 'gallery/1763545721_691d9279d884b.png', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 1500.00, 1200.00, '[\"Twin house\",\"2d floor plan\",\"3d architectural plan\"]', 'Popular', '2025-10-15 04:56:59', '2025-11-26 16:07:39'),
(4, 3, 'Architectural 3D house', 'architectural-3d-house', 'gallery/1763545711_691d926f45405.png', 'We offer a variety of fast and reliable services, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 1600.00, 1500.00, '[\"Perfect Design\"]', '3D House', '2025-10-15 05:00:40', '2025-11-26 15:56:03'),
(5, 1, 'Floor Plan for 1500 sft area', 'floor-plan-for-1500-sft-area', 'gallery/1763545701_691d926551f1a.png', 'Architectural twin house plan', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 1500.00, 1200.00, '[\"Architectural plan\"]', 'Twin House', '2025-10-15 06:15:56', '2025-11-28 18:20:14'),
(6, 2, 'Floor plan for 1500 sft area', 'floor-plan-for-1500-sft-area-692a3c6609425', 'gallery/1763545689_691d9259439f2.png', 'Architectural 2D floor plan', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 1500.00, 1200.00, '[\"Modern\"]', '2D floor plan, floor plan, jep to cad floor plan', '2025-10-16 04:10:58', '2025-11-28 18:20:54');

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
(4, 'What need for Material Takeoff ?', 'for material need floor plan cad file, or pdf file', 'material', '2025-10-16 03:59:12', '2025-11-26 16:48:50'),
(5, 'Question 2? how many days need completed this materials take off.', 'Our regular package is 03 days. if you need in one 01 days delivery also i can delivery but price will be increase', 'material', '2025-10-16 04:05:23', '2025-11-26 16:52:23'),
(6, 'Question 1?', 'If you’re a business that relies on CrushFTP for secure file transfer and management, staying current with software updates is essential. Upgrading from CrushFTP 9 to CrushFTP 10 is not just about new features—it’s about improving security, performance, and future-proofing your infrastructure.', 'electrical', '2025-10-16 05:03:56', '2025-10-16 05:03:56'),
(7, 'Question 2', 'If you’re a business that relies on CrushFTP for secure file transfer and management, staying current with software updates is essential. Upgrading from CrushFTP 9 to CrushFTP 10 is not just about new features—it’s about improving security, performance, and future-proofing your infrastructure. In this blog, we’ll guide you through the key benefits of upgrading and provide a step-by-step outline to ensure a smooth transition', 'electrical', '2025-10-16 05:05:25', '2025-10-16 05:05:25'),
(8, 'Question 3', 'If you’re a business that relies on CrushFTP for secure file transfer and management, staying current with software updates is essential. Upgrading from CrushFTP 9 to CrushFTP 10 is not just about new features—it’s about improving security, performance, and future-proofing your infrastructure. In this blog, we’ll guide you through the key benefits of upgrading and provide a step-by-step outline to ensure a smooth transition.\r\nWhy Upgrade to CrushFTP 10?\r\n\r\nBefore diving into the upgrade process, let’s explore why upgrading from version 9 to 10 is a smart move.\r\n1. Enhanced Security\r\n\r\nCrushFTP 10 includes critical security improvements that protect your data from evolving threats. This version ensures better encryption standards, improved authentication methods, and compatibility with the latest security protocols like TLS 1.3. By upgrading, you help safeguard your data and meet stringent compliance requirements like GDPR and HIPAA.\r\n2. Improved Performance\r\n\r\nThe latest version comes with numerous performance upgrades. Whether you’re handling massive file transfers or running multiple simultaneous connections, CrushFTP 10 is designed to manage resources more efficiently, reducing load times and enhancing overall responsiveness.\r\n3. New Features and Functionality\r\n\r\nCrushFTP 10 offers more than just bug fixes—it comes with new automation tools, an improved user interface, and additional protocol support. These new features can streamline your workflows, giving you more control over scheduling, file handling, and automation.\r\n4. Future-Proofing Your Operations\r\n\r\nStaying up-to-date with the latest software ensures compatibility with future updates, integrations, and technical support. The jump from version 9 to 10 will set you up for smoother upgrades in the future.\r\nHow to Upgrade CrushFTP from Version 9 to 10: Step-by-Step Guide\r\n\r\nNow that you’re ready to upgrade, let’s walk through the process to ensure it’s seamless.\r\n1. Preparation is Key\r\n\r\nBefore making any changes, always start with thorough preparation:\r\n\r\n    Backup everything: Create a full backup of your CrushFTP 9 installation, including the prefs.XML, users, groups.XML, and any custom configurations. This step is critical for ensuring that you can revert to your previous state in case of any issues.\r\n    Review release notes: Read through the release notes for CrushFTP 10 to understand what’s new, what’s deprecated, and any potential compatibility issues with your environment.\r\n\r\n2. Check System Requirements\r\n\r\n    Java version: Ensure that your system is running a Java version compatible with CrushFTP 10 (Java 8 or newer is typically required).\r\n    Operating system: Confirm that your server’s OS meets the requirements for CrushFTP 10. For most Linux, Windows, and macOS systems, no major changes are required, but it’s always good to double-check.\r\n    Disk space: Verify that you have enough disk space to support the upgrade, especially if you’re running a high-volume server with large files.\r\n\r\nDownload And Extract CrushFTP Version 10\r\n\r\n#change to the directory you will install new crush\r\ncd /var/opt \r\nsudo wget https://www.crushftp.com/early10/CrushFTP10.zip \r\n\r\n#unzip downloaded file\r\nsudo unzip CrushFTP10.zip \r\n\r\nCopy Users, Preference file, Host keys, Stats DB And Temp Accounts To The New CrushFTP Folder\r\n\r\n#users\r\nsudo cp -a /var/opt/CrushFTP9/users/. /var/opt/CrushFTP10/users/ \r\n#preferences\r\nsudo cp -a /var/opt/CrushFTP9/prefs.XML /var/opt/CrushFTP10 \r\n#host keys\r\nsudo find /var/opt/CrushFTP9/ssh_host_* -exec cp \'{}\' /var/opt/CrushFTP10/ \\; \r\n#statsdb\r\nsudo cp -a /var/opt/CrushFTP9/statsDB /var/opt/CrushFTP10 \r\n\r\n$temp accounts\r\nsudo cp -a /var/opt/CrushFTP9/WebInterface/TempAccounts/. /var/opt/CrushFTP10/WebInterface/TempAccounts \r\n\r\nUninstall Old Version And Install Version 10\r\n\r\ncd /var/opt/CrushFTP10/ \r\n\r\nsudo chmod +x crushftp_init.sh \r\n#uninstall old version\r\nsudo ./crushftp_init.sh uninstall  \r\n#install new version\r\nsudo ./crushftp_init.sh install \r\n\r\n4. Post-Upgrade Configuration\r\n\r\n    Migrate configuration: Once CrushFTP 10 is installed, it should automatically migrate your settings and user configurations from version 9. However, it’s important to double-check your prefs.XML and other configuration files for any changes.\r\n    Test functionality: Run a few tests to ensure everything is functioning as expected. Test user logins, file uploads/downloads, and automation processes.\r\n    Update scripts: If you have custom scripts or plugins, ensure that they are compatible with version 10. You may need to update or tweak them depending on changes in the API or system behavior.\r\n\r\n5. Final Checks and Go Live\r\n\r\n    Review logs: Check your system logs for any warnings or errors that might have occurred during the upgrade process. CrushFTP generates logs that can help you troubleshoot any issues.\r\n    Start the CrushFTP service: Once everything is confirmed to be working correctly, restart the CrushFTP service to go live with the new version.\r\n\r\n#restart crushftp\r\nsudo systemctl restart crushftp\r\n\r\n    Monitor performance: Keep an eye on system performance in the hours and days following the upgrade. Watch for unusual CPU, memory, or disk usage, and address any bottlenecks that may appear.\r\n\r\nFinal Thoughts\r\n\r\nUpgrading from CrushFTP 9 to CrushFTP 10 is a necessary step to keep your file transfer operations secure, efficient, and future-ready. By following this guide, you can ensure a smooth upgrade with minimal disruption to your workflow. Once you’ve made the switch, you’ll benefit from the enhanced security, performance boosts, and powerful new features that CrushFTP 10 has to offer.', 'electrical', '2025-10-16 05:06:28', '2025-10-16 05:06:28'),
(9, 'Question 1?', 'Upgrading CrushFTP from Version 9 to 10: A Step-by-Step Guide', 'rescheck', '2025-10-16 06:07:03', '2025-10-16 06:07:03'),
(10, 'question 2?', 'Upgrading CrushFTP from Version 9 to 10: A Step-by-Step Guide', 'rescheck', '2025-10-16 06:07:16', '2025-10-16 06:07:16'),
(11, 'What’s included in the Radiant Design package?', 'A Radiant design with a Room-by-room load calculation and a list of tubbing and manifolds required for the loop installation.\r\n*If you’re purchasing a Material Takeoff, it will include a near-boiler piping diagram with the takeoff and material list required to go from the boiler to the loop manifolds.', 'radiant', '2025-10-17 23:00:45', '2025-10-17 23:00:45'),
(12, 'What\'s the delivery time?', 'The delivery time is most often between 3-4 days, depending on the size of the project. Once I review your file, I\'ll send you a price quote, which will include the delivery time, and it\'s guaranteed that I\'ll deliver on time or early. \r\n*The delivery time starts from the time the invoice is paid.', 'radiant', '2025-10-17 23:06:23', '2025-10-17 23:06:23'),
(13, 'What software do you use?', 'I use the ACCA-certified “RHVAC” program with the Right-Radiant module. I find it to be the most accurate and detailed program on the market.', 'radiant', '2025-10-17 23:06:58', '2025-11-18 17:59:04'),
(14, 'What information is needed to start?', 'A drawing of the house with the size of ALL walls and dimensions (WxH) of all windows and exterior doors, as well as a filled Price Quote form. The form will contain questions such as equipment preference, construction details, and so on.', 'radiant', '2025-10-17 23:07:10', '2025-10-17 23:07:10'),
(15, 'Can this be used to get a permit?', 'Yes, it can. Most jurisdictions require these calculations to obtain a Permit to start construction.', 'radiant', '2025-10-17 23:07:59', '2025-10-17 23:07:59'),
(16, 'Can a Blockload be upgraded to Radiant Design?', 'No, a Blockload can’t be upgraded to a Radiant Design, as Radiant needs the individual room load requirements. If you plan to add a Radiant design in the near future, please place an order for a Room-by-Room Manual JS.', 'radiant', '2025-10-17 23:08:23', '2025-10-17 23:08:23'),
(17, 'What’s included in the Manual JS package?', 'A Residential Blockload or Room by Room Manual J (Load calculations) and Manual S (Equipment selection) design. The manuals are performed using the ACCA-approved software “Wrightsoft” and follow ACCA Manual JS standards.', 'js', '2025-10-17 23:46:46', '2025-10-17 23:46:46'),
(18, 'What\'s the delivery time?', 'The delivery time is most often between 3-4 business days, depending on the size of the project. Once I review your file, I\'ll send you a price quote, which will include the delivery time, and it\'s guaranteed that I\'ll deliver on time or early. \r\n*The delivery time starts from the time the invoice is paid.', 'js', '2025-10-17 23:47:07', '2025-10-17 23:47:07'),
(19, 'What software do you use?', 'I use the ACCA-certified “Wrightsoft” program, which I find to be the most accurate and detailed on the market.', 'js', '2025-10-17 23:48:23', '2025-10-17 23:48:23'),
(20, 'What information is needed to start?', 'A drawing of the house with the size of ALL walls (just exterior if we’re doing a Blockload), and dimensions (WxH) of all windows, and exterior doors, as well as a filled Price Quote form. The form will contain questions such as equipment preference, construction details, and so on.', 'js', '2025-10-17 23:49:27', '2025-10-17 23:49:27'),
(21, 'Can this be used to get a permit?', 'Yes, it can. Most jurisdictions require these calculations to obtain a Permit to start construction.', 'js', '2025-10-17 23:49:49', '2025-10-17 23:49:49'),
(22, 'Can a Blockload be upgraded to Manual D (Duct design)?', 'No, a Blockload can’t be upgraded to a Manual D (duct design), as Manual D needs the individual room load requirements. If you plan to add a duct design in the near future, please place an order for a Room by Room Manual JS.', 'js', '2025-10-17 23:50:04', '2025-10-17 23:50:04'),
(23, 'What’s included in the Manual JDS package?', 'A Residential Room by Room Manual J (Load calculations), Manual S (Equipment selection), Manual D (Duct design). The manuals are performed using the ACCA-approved software “Elite RHVAC” and follow ACCA Manual JDS standards.', 'jds', '2025-10-18 00:06:13', '2025-10-27 17:46:04'),
(24, 'What\'s the delivery time?', 'The delivery time is most often between 3-4 days, depending on the size of the project. Once I review your file, I\'ll send you a price quote, which will include the delivery time, and it\'s guaranteed that I\'ll deliver on time or early. \r\n\r\n    The delivery time starts once the invoice is paid in full.\r\n\r\n    Express delivery is available for an extra charge!', 'jds', '2025-10-18 00:06:33', '2025-10-18 00:06:33'),
(25, 'What software do you use?', 'I use the ACCA-certified “Elite RHVAC” program, which I find to be the most accurate and detailed on the market.', 'jds', '2025-10-18 00:07:03', '2025-10-27 17:48:33'),
(26, 'Are you familiar with the most up-to-date mechanical codes?', 'Yes, I am a Master HVAC Contractor License holder for the state of New Jersey and must have code update classes to maintain my license. I have completed well over 5000 load calculations for various states.', 'jds', '2025-10-18 00:07:23', '2025-10-18 00:07:23'),
(27, 'What\'s not included in the Manual JDS?', 'Anything not covered by Manual JDS.', 'jds', '2025-10-18 00:07:40', '2025-10-18 00:07:40'),
(28, 'Services that can be added to Manual JDS.', 'ERV/HRV Design: $50 per ERV/HRV system Material takeoff: $150,  over 3500sqft.  Radiant design: $0.10/sqft if purchased together with a Manual JDS or Room-by-Room Manual JS.  if ordered with Manual JDS/JS - If ordered without a Manual JDS/JS it\'s $140 for a house under 2000sqft and $0.07/sqft for a house over 2000sqft. if ordered with Manual JDS/JS - If ordered without a Manual JDS/JS it\'s $140 for house under 2000sqft and $0.07/sqft for a house over 2000sqft. Express delivery: Varies based on the size of the house.', 'jds', '2025-10-18 00:08:09', '2025-10-27 18:00:06'),
(29, 'Can this be used to get a permit?', 'Yes, it can. Most jurisdictions require these calculations to obtain a Permit to start construction. The Manual JDS is accepted in all 50 states.*\r\n\r\n    Some states might require additional forms, such as Florida R405, or California Title 24, which can be purchased additionally.', 'jds', '2025-10-18 00:08:30', '2025-10-18 00:08:30'),
(31, 'residence hot and cold water design service', 'yes you will get residential plumbing design.', 'plumbing', '2025-11-17 02:55:43', '2025-11-17 02:55:43');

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
(1, 'Manual JDS', 'We offer Manual JDS Services for Permit with extra fast turnaround and 24h Delivery Available! about 20 years of experience ACCA approved this software using design and calculation.<br><br>Manual JDS provides technical information that HVAC users when choosing HVAC equipment for a residential application, confirm the system performance and energy efficiency value.<br><br>●Manual J provide perfect calculation the heating and cooling loads for the right capacity of HVAC equipment.<br>●Manual D provide perfect duct design and insure noise free airflow room-by-room and heating and cooling<br>●Manual S provide for accurate equipment selection.<br><br>Following these manual J Manual D and manual S helps avoid issues like system low performance, temperature disproportion and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'Get your Manual JDS', 'jds', '2025-10-04 04:53:26', '2025-12-19 19:55:19'),
(2, 'Manual J', '<div><span style=\"font-size: 14px;\">We offer Manual J Services for Permit with extra fast turnaround and 24h Delivery Available! about more than 20 years of experience ACCA approved this software using calculation.</span></div><div><span style=\"font-size: 14px;\"><br></span></div><div><span style=\"font-size: 14px;\">Manual J provides technical information that HVAC&nbsp; contractor and users when choosing HVAC equipment for a residential application, then confirm the system performance and energy efficiency value.</span></div><div><span style=\"font-size: 14px;\"><br></span></div><div><span style=\"font-size: 14px;\">●Manual J provide perfect calculation the heating and cooling loads for the right capacity of HVAC equipment.</span></div><div><span style=\"font-size: 14px;\">●Manual S provide for accurate equipment selection.</span></div><div><span style=\"font-size: 14px;\"><br></span></div><div><span style=\"font-size: 14px;\">Following these manual J ,manual S helps avoid issues like system low performance, temperature disproportion and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.</span></div>', 'Get your Manual JS', 'js', '2025-10-04 04:54:48', '2025-12-24 18:56:48'),
(3, 'Radiant Design', '<div class=\"text-box layout-element__component layout-element__component--GridTextBox\" id=\"zcSTi1\" data-v-862b8f16=\"\" style=\"--54285089:break-spaces;--6191828b:break-spaces;\" data-qa=\"gridtextbox:zcsti1\"><h5 dir=\"auto\" style=\"--lineHeightDesktop: 1.3; --fontSizeDesktop: 24px\"><font color=\"#9c9c94\"><span style=\"text-transform: none; letter-spacing: normal; font-family: &quot;Open Sans&quot;; font-weight: 400;\">We offer Radiant design services with fast turnaround and 24h Delivery Available!</span><span style=\"font-family: &quot;Open Sans&quot;; font-weight: 400;\"><br></span><span style=\"text-transform: none; letter-spacing: normal; font-family: &quot;Open Sans&quot;; font-weight: 400;\">Over 20 years of experience and ACCA approved software. </span><span style=\"font-family: &quot;Open Sans&quot;; font-weight: 400;\"><br></span></font><br><strong style=\"\"><font color=\"#0000ff\">Radiant underfloor heating</font></strong><font color=\"#9c9c94\"><span style=\"text-transform: none; letter-spacing: normal; font-family: &quot;Open Sans&quot;, sans-serif; font-weight: 400;\"> </span><span style=\"text-transform: none; letter-spacing: normal; font-family: &quot;Open Sans&quot;, sans-serif; font-weight: 400;\">operates by distributing heat evenly across the floor surface, creating a consistent warmth that rises gradually throughout the space. This eliminates cold spots and drafts commonly associated with traditional heating methods. Moreover, its remarkable design flexibility allows it to be integrated into various flooring materials, from tile to hardwood, making it an attractive option for renovations and new constructions alike.</span><br><br><span style=\"text-transform: none; letter-spacing: normal; font-family: &quot;Open Sans&quot;, sans-serif; font-weight: 400;\">Ultimately, as energy efficiency becomes increasingly crucial in our fight against climate change, the demand and relevance of radiant underfloor heating designs are likely to grow, shaping the future of comfortable living spaces.</span></font></h5></div>', 'Get Your Radiant Design', 'radiant', '2025-10-05 04:11:12', '2025-10-19 23:48:58'),
(4, 'rescheck', 'If you’re a business that relies on CrushFTP for secure file transfer and management, staying current with software updates is essential. Upgrading from CrushFTP 9 to CrushFTP 10 is not just about new features—it’s about improving security, performance, and future-proofing your infrastructure. In this blog, we’ll guide you through the key benefits of upgrading and provide a step-by-step outline to ensure a smooth transition', 'Get Your rescheck', 'rescheck', '2025-10-05 10:12:31', '2025-10-16 05:40:36'),
(5, 'plumbing', 'A residential plumbing system for hot and cold water and drainage fixtures is a crucial part of any home’s infrastructure. From delivering safe drinking water to efficiently removing waste, a well-designed system ensures comfort, hygiene, and sustainability. Understanding the basic components and their functions helps homeowners appreciate the importance of quality installation, regular maintenance, and smart fixture choices. With proper planning and professional implementation, residential plumbing can operate smoothly for decades, providing reliable service and peace of mind', 'Get Your plumbing', 'plumbing', '2025-10-05 10:12:31', '2025-11-26 18:22:22'),
(6, 'Electrical', 'Residential electrical design is one of the most important components of modern home construction. A well-planned electrical layout ensures comfort, safety, efficiency, and adaptability for future technological needs. Whether it is lighting, appliance power distribution, communication systems, or energy-saving solutions, proper electrical design forms the backbone of a functional home. This article provides a detailed overview of residential electrical design, covering planning, load calculations, wiring systems, safety measures, and modern smart-home integrations.', 'Download Your Electrical Design', 'electrical', '2025-10-05 10:13:41', '2025-12-24 20:00:41'),
(7, 'Architecture', 'We offer a variety of fast and reliable services, including ARCHITECTURAL floor plan,2D floor Design, 3D Architectural Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your Architectural design needs', 'Architecture', 'architecture', '2025-10-05 10:14:27', '2025-11-26 15:30:36'),
(8, 'Material Takeoff', 'We offer fast and reliable Material Takeoff services.<br><br>A material takeoff is a detailed list of materials and quantities that you can provide to your supplier to obtain an accurate job quote.<br><br>It is a crucial process that focuses on quantifying all materials required for a project based on its plans and specifications.<br><br>This approach helps project managers, estimators, and other stakeholders compile comprehensive lists of materials such as pipes, ducts, insulation, and fixtures related to HVAC systems.<br><br>By carefully identifying the necessary material types and quantities, professionals can develop more accurate budgets and timelines, reducing the risk of unexpected costs and delays during construction.', 'Get Your Material', 'material', '2025-10-05 10:14:45', '2025-11-26 16:29:13');

-- --------------------------------------------------------

--
-- Table structure for table `homepages`
--

CREATE TABLE `homepages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reffer_text` varchar(255) DEFAULT NULL,
  `price_quote_title` varchar(255) DEFAULT NULL,
  `price_quote_desc` varchar(255) DEFAULT NULL,
  `price_quote_button` varchar(255) DEFAULT NULL,
  `hero_title` varchar(255) DEFAULT NULL,
  `hero_desc` text DEFAULT NULL,
  `hero_button` varchar(255) DEFAULT NULL,
  `service_title` varchar(255) DEFAULT NULL,
  `service_desc` varchar(255) DEFAULT NULL,
  `service_end` varchar(255) DEFAULT NULL,
  `rush_title` varchar(255) DEFAULT NULL,
  `rush_desc` varchar(255) DEFAULT NULL,
  `review_title` varchar(255) DEFAULT NULL,
  `review_desc` varchar(255) DEFAULT NULL,
  `artical_title` varchar(255) DEFAULT NULL,
  `artical_desc` varchar(255) DEFAULT NULL,
  `faq_title` varchar(255) DEFAULT NULL,
  `faq_subtitle` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `homepages`
--

INSERT INTO `homepages` (`id`, `reffer_text`, `price_quote_title`, `price_quote_desc`, `price_quote_button`, `hero_title`, `hero_desc`, `hero_button`, `service_title`, `service_desc`, `service_end`, `rush_title`, `rush_desc`, `review_title`, `review_desc`, `artical_title`, `artical_desc`, `faq_title`, `faq_subtitle`, `created_at`, `updated_at`) VALUES
(1, 'Refer your friend and get 10% off your next order!', 'Price Quote', 'Ready to work with us? Send us your floor plans and we will review them and send you a price quote.', 'Price Quote', 'Expert HVAC Design and Load Calculations', 'We offer a variety of fast and reliable services, including Manual J, Manual S, Manual D, Radiant design, ERV Design, Material takeoff. Architectural Design, Electrical & Plumbing Design Whether you\'re a contractor or a DIY homeowner, we\'re here to take care of all your HVAC design needs.', 'Price Quote', 'HVAC Design Services', 'Fast and reliable HVAC design services for contractors and DIY homeowners. We\'ve got you covered.', 'ACCA Compliant HVAC Calculations Servicing all 50 US States', 'Are you in a rush?', 'Ask us about our 24h delivery.', 'Customer Reviews', 'What our clients say about our services', 'Articles', 'Learn what are the best HVAC practices and how to build a quality HVAC system with a long lifespan.  Manual JDS Show more', 'Questions & Answerer', 'Package and Project Requirements', '2025-11-16 06:01:04', '2025-12-13 10:59:54');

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
(8, 'Monday to Friday', '6.00 AM  to 10.00 PM UTC', '2025-10-27 01:35:44', '2025-10-27 01:35:44');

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
(19, '2025_10_05_095312_create_reviews_table', 7),
(20, '2025_10_15_054718_create_categories_table', 8),
(21, '2025_10_15_063806_create_designs_table', 9),
(22, '2025_10_16_041537_create_orders_table', 10),
(23, '2025_10_19_071234_create_service_settings_table', 11),
(24, '2025_11_16_053814_create_homepages_table', 12),
(25, '2025_11_16_101831_create_price_pages_table', 13);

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
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `design_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `design_id`, `name`, `email`, `phone`, `address`, `amount`, `transaction_id`, `status`, `order_status`, `created_at`, `updated_at`) VALUES
(1, 5, 'ASIF HOSSAIN', 'admin@gmail.com', '01758040074', 'Dhaka', 80.00, 'txn_68f0791c9f61a', 'failed', 'delivery', '2025-10-15 22:48:28', '2025-10-28 00:04:40'),
(2, 2, 'ASIF HOSSAIN', 'member@gmail.com', '01758040074', 'Dhaka', 1100.00, 'txn_68f079f548227', 'pending', 'cancel', '2025-10-15 22:52:05', '2025-10-18 03:41:18'),
(3, 2, 'ASIF HOSSAIN', 'asasif8899@gmail.com', '01775457009', 'sirajganj', 1100.00, 'txn_68f07c3c5a835', 'pending', 'success', '2025-10-15 23:01:48', '2025-10-18 03:49:40'),
(4, 2, 'ASIF HOSSAIN', 'asasif8899@gmail.com', '01775457009', 'sirajganj', 1100.00, 'txn_68f07c48403e9', 'pending', 'pending', '2025-10-15 23:02:00', '2025-10-15 23:02:00'),
(5, 2, 'ASIF HOSSAIN', 'admin@gmail.com', '01775457008', 'Dhaka', 1100.00, 'txn_68f07d69242e2', 'pending', 'pending', '2025-10-15 23:06:49', '2025-10-15 23:06:49'),
(6, 5, 'ASIF HOSSAIN', 'admin@gmail.com', '01775457009', 'New-york,Usa', 80.00, 'txn_68f07d8d89001', 'pending', 'pending', '2025-10-15 23:07:25', '2025-10-15 23:07:25'),
(7, 5, 'ASIF HOSSAIN', 'asasif8899@gmail.com', '01758040089', 'sirajganj', 80.00, 'txn_68f07dcdaba8e', 'pending', 'pending', '2025-10-15 23:08:29', '2025-10-15 23:08:29'),
(8, 3, 'ASIF HOSSAIN', 'membership@gmail.com', '01758040089', 'sirajganj', 1250.00, 'txn_68f07fa3b6ca7', 'paid', 'pending', '2025-10-15 23:16:19', '2025-10-15 23:16:35'),
(9, 5, 'MD Rahim', 'asif@gmail.com', '01717304870', 'Dhaka,Hatirjheel', 80.00, 'txn_68f0b9030504e', 'pending', 'pending', '2025-10-16 03:21:07', '2025-10-16 03:21:07'),
(10, 3, 'Rose', 'asif@gmail.com', '017569635474', 'Rampura Dhaka', 1250.00, 'txn_68f0bb0138a0b', 'paid', 'pending', '2025-10-16 03:29:37', '2025-10-16 03:31:02'),
(11, 5, 'TGP', 'tgp@gmail.com', '01758040074', 'Dhaka,Hatirjheel', 80.00, 'txn_68f0bbf40f50e', 'paid', 'pending', '2025-10-16 03:33:40', '2025-10-16 03:34:05'),
(12, 6, 'jk', 'pansheenterprice@gmail.com', '01677543390', 'BHOBANIPUR, RAJBARI', 800.00, 'txn_68f5d9e6b05c5', 'pending', 'success', '2025-10-20 00:42:46', '2025-10-28 00:07:57'),
(13, 5, 'test', 'test@gmail.com', '0345646545', 'test', 1200.00, 'txn_69afa00abf044', 'pending', 'pending', '2026-03-09 22:37:30', '2026-03-09 22:37:30');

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
-- Table structure for table `price_pages`
--

CREATE TABLE `price_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hero_title` varchar(255) DEFAULT NULL,
  `hero_desc` varchar(255) DEFAULT NULL,
  `pricing_title` varchar(255) DEFAULT NULL,
  `pricing_subtitle` varchar(255) DEFAULT NULL,
  `project_details_text` varchar(255) DEFAULT NULL,
  `project_details_subtitle` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `price_pages`
--

INSERT INTO `price_pages` (`id`, `hero_title`, `hero_desc`, `pricing_title`, `pricing_subtitle`, `project_details_text`, `project_details_subtitle`, `created_at`, `updated_at`) VALUES
(1, 'Price Quote', 'Once you fill out the form we will review the plans, answer all your questions and provide you with an invoice. The order is placed once the invoice is paid.', 'Pricing', 'Our transparent pricing structure caters to homeowners and businesses of all sizes.', 'Project Details', 'Complete all fields to proceed to payment', '2025-11-16 10:37:49', '2025-11-27 19:49:25');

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
  `under_price` decimal(20,2) DEFAULT NULL,
  `over_price` decimal(20,2) DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `status` tinyint(4) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `main_price_text` varchar(255) DEFAULT NULL,
  `main_price_desc` varchar(255) DEFAULT NULL,
  `sqft_number` decimal(20,2) DEFAULT NULL,
  `days` int(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pricings`
--

INSERT INTO `pricings` (`id`, `title`, `description`, `price`, `features`, `button_text`, `pdf_file`, `image`, `under_price`, `over_price`, `type`, `status`, `created_at`, `updated_at`, `main_price_text`, `main_price_desc`, `sqft_number`, `days`) VALUES
(2, 'Room by room Manual J&S', '●Manual J (Room by room Load Calculations)<br>●Manual S (Equipment Selection)<br><br>☆ ACCA Approved Manual JS<br>☆ ACCA Approved Software “Elite RHVAC”<br>☆ Accepted in all 50 US states*<br><br>Please confirm with your Local city what their requirements are.<br>Shorter form available upon request.<br><br>Delivery Time<br>3-4 business days (depending on the size of the project)<br>24h Delivery Available<br><br><br>', 100.00, NULL, 'Download (Room by room) Sample Report', 'pdfs/1760937586_68f5c6725ec9a.pdf', 'gallery/1760938670_68f5caae2c207.png', 100.00, 0.05, 'js', 0, '2025-10-04 05:14:19', '2026-04-16 14:11:42', 'Pricing Title', 'description', 2000.00, NULL),
(3, 'Manual JDS', '●Manual D (Duct design)<br><br>-Duct layout<br>-Duct sizing<br>-Grille and Register sizing<br>-Static pressure report<br>-Register and Grille CFM<br><br>☆ ACCA Approved Manual JDS<br>☆ ACCA Approved Software “ Elite RHVAC”<br>☆ Accepted in all 50 US states*<br><br>Please confirm with your Local Municipality what their requirements are.<br>Shorter form available upon request.<br><br>Delivery Time<br>3-4 days (depending on the size of the project)<br>Express Delivery for 24h Available', 100.00, NULL, 'Download Manual JDS Sample Report', 'pdfs/1763549851_691da29b40717.pdf', 'gallery/1761619112_69002ca8dfa48.png', 100.00, 0.05, 'jds', 0, '2025-10-04 05:23:40', '2026-04-16 14:09:52', 'HVAC DESIGN ASHRAE', 'HVAC DESIGN', 2000.00, NULL),
(4, 'Pricing', 'Report Includes<br><b>●&nbsp;</b>Radiant Heating Design-Room by room Load Calculations-Equipment selection-Piping layout for radiant tubing-List of tubbing and manifolds☆ACCA Approved Radiant Design☆ACCA Approved Software “Wrightsoft”☆Accepted in all 50 US states**Please confirm with your Local Municipality what their requirements are.*Shorter form available upon request.Delivery Time4-5 business days (depending on the size of the project)24h Delivery AvailableExtrasExtra System: $50/eachExpress Delivery, Material Takeoff &amp; Near boiler piping diagram, Manual JDS, Rescheck', 100.00, NULL, 'Download Radint Design Sample Report', 'pdfs/1760884221_68f4f5fd7eaf0.pdf', 'gallery/1760884223_68f4f5ff96370.png', 100.00, 0.05, 'radiant', 0, '2025-10-05 04:11:38', '2026-04-16 14:12:13', 'Radiant Design', 'Radiant', 2000.00, NULL),
(5, 'rescheck', 'If you’re a business that relies on <strong>CrushFTP</strong> for secure file transfer and management, staying current with software updates is essential. Upgrading from <strong>CrushFTP 9</strong> to <strong>CrushFTP 10</strong>\r\n is not just about new features—it’s about improving security, \r\nperformance, and future-proofing your infrastructure. In this blog, \r\nwe’ll guide you through the key benefits of upgrading and provide a \r\nstep-by-step outline to ensure a smooth transition', 200.00, '', 'Download rescheck sample report', 'pdfs/1760940300_68f5d10c104e0.pdf', 'gallery/1760940303_68f5d10f1218b.png', NULL, NULL, 'rescheck', 0, NULL, '2025-11-16 00:32:50', 'Pricing Title', 'this is a description', NULL, 10),
(6, 'material Takeoffs for MEP project', '<p>● Comprehensive Material Takeoff<br>– Detailed material list (including brand &amp; model numbers)<br>– Accurate material quantities<br><br>● HVAC, MANUAL JDS<br>– Tailored specifically for radiant heating system designs<br><br>⭐ Manually crafted report for maximum precision<br>⭐ Created using ACCA-approved Wrightsoft software<br><br>Important Note:<br>This report can only be purchased if we are currently performing—or have previously completed—your Manual J, D, S, or Radiant Design. This ensures full accuracy, as we cannot rely on calculations or documentation prepared elsewhere.</p>', 150.00, NULL, 'Download Your Material Takeoff', 'pdfs/1760944712_68f5e248908e0.pdf', 'gallery/1760944712_68f5e24890ed7.png', NULL, NULL, 'material', 0, NULL, '2025-11-26 16:36:50', 'HVAC DESIGN MANUAL J DS', 'Project HVAC Manual JDS', NULL, NULL),
(7, 'architecture', NULL, 10.00, NULL, NULL, NULL, NULL, NULL, NULL, 'architecture', 0, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 'Electrical', '<div class=\"report-details\" style=\"opacity: 1; transform: translateY(0px); transition: opacity 0.5s, transform 0.5s;\">\r\n                    <h4>Report Includes</h4>\r\n                    <ul><li><b>Electricals</b></li><li>Residential Energy Compliance Certificate</li><li>Energy efficiency calculations</li></ul>\r\n\r\n                    <p class=\"note\">☆ Using Electrical<br>\r\n                        ☆List of states that accept Electrical <a>link</a><br>\r\n                        ☆ Accepted in all 50 US states*</p>\r\n\r\n                    <p>*The majority of the United States uses Electrical to show compliance. However, some states allow\r\n                        Electrical use by county or jurisdiction rather than statewide, so please confirm with your\r\n                        Local Municipality what their requirements are. <br><br>\r\n                        *As the only way to create a Electrical is to use the Government website, the delivery time may\r\n                        be extended in case their website isdown and they haven’t issued a warning, which is out of my\r\n                        control.\r\n\r\n                    </p>\r\n\r\n                    <div class=\"delivery\">\r\n                        <h4>Delivery Time</h4>\r\n                        <p>2 business days<br>\r\n                            24h Delivery Available</p>\r\n                    </div>\r\n                </div><p><br></p>', 250.00, NULL, 'Download Sample Electrical Report', 'pdfs/1764251594_692857ca035c8.pdf', 'gallery/1764252074_692859aa1b206.png', NULL, NULL, 'electrical', 0, NULL, '2025-12-22 20:42:45', 'electrical', 'Power and Light layout and diagram', NULL, 3),
(9, 'plumbing design', '<p>Residential plumbing design is one of the most critical components of constructing or renovating a home. A well-planned plumbing layout ensures reliable water supply, safe wastewater removal, balanced pressure, and long-term durability. Proper design prevents future problems such as leaks, low water pressure, drain blockages, cross-contamination, and costly repairs. This article explains the fundamentals, components, and professional design principles involved in residential plumbing design, with a focus on hot and cold water distribution and drainage planning.</p>', 200.00, NULL, 'Download Sample Plumbing design', 'pdfs/1764209783_6927b47744be2.pdf', 'gallery/1764207514_6927ab9a9a4a8.png', NULL, NULL, 'plumbing', 0, NULL, '2025-11-26 20:16:23', 'Residential Plumbing', 'pricing on plumbing', NULL, NULL),
(10, 'Blockload Manual J&S', '<p>What information is needed for Manual JS?<br><br>&nbsp;<br><br>Room-by-room design</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Floor plans that include the following information:<br style=\"margin: 0px; padding: 0px;\">All interior wall R value<br style=\"margin: 0px; padding: 0px;\">Floor R value<br style=\"margin: 0px; padding: 0px;\">Celling/Roof-R Valu and height<br style=\"margin: 0px; padding: 0px;\">Window , Glass size U value and SHGC value<br style=\"margin: 0px; padding: 0px;\">All&nbsp; condition area room name<br style=\"margin: 0px; padding: 0px;\"><br style=\"margin: 0px; padding: 0px;\">we need floor plan for all measurement. if you don\'t have the floor plan, you can creat a hand sketch drawing in shows all measurement<br style=\"margin: 0px; padding: 0px;\">Basement floor crawl space heated/cooled and included in the calculations?</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">What type of HVAC system are you installing? Heat pump/mini split /gas furcace/ package roof top/chiller,pump,FCU, AHU, FAHU/ VRF/ VAV System</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">What type of duct system are you looking to get designed?</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Square metal trunk round branches</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Round metal trunk round branches</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Flex trunk &amp; branch</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Flex trunk Y joint</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Brand of preferred equipment and preferred equipment series?</p><p><br><br><br><br><br>Blockload design<br></p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Floor plans that include the following information:<br style=\"margin: 0px; padding: 0px;\">All interior wall R value<br style=\"margin: 0px; padding: 0px;\">Floor R value<br style=\"margin: 0px; padding: 0px;\">Celling/Roof-R Valu and height<br style=\"margin: 0px; padding: 0px;\">Window , Glass size U value and SHGC value<br style=\"margin: 0px; padding: 0px;\">All&nbsp; condition area room name<br style=\"margin: 0px; padding: 0px;\"><br style=\"margin: 0px; padding: 0px;\">we need floor plan for all measurement. if you don\'t have the floor plan, you can creat a hand sketch drawing in shows all measurement<br style=\"margin: 0px; padding: 0px;\">Basement floor crawl space heated/cooled and included in the calculations?</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">What type of HVAC system are you installing? Heat pump/mini split /gas furcace/ package roof top/chiller,pump,FCU, AHU, FAHU/ VRF/ VAV System</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">What type of duct system are you looking to get designed?</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Square metal trunk round branches</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Round metal trunk round branches</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Flex trunk &amp; branch</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Flex trunk Y joint</p><p style=\"margin-right: 0px; margin-bottom: 0px; margin-left: 0px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(1, 2, 10, 0.8);\">Brand of preferred equipment and preferred equipment series?</p><p><br>f you don’t have o floor plans, you can create a hand drawing or hand sketch (as shown on this drawing), but insure double-check all measurements will be here, . In this case, Graph paper will be your best helping hand.<br><br>If you don’t know something or don’t have a partiality, I’ll make an educated guess or give you a better suggestion.<br><br>I</p>', 150.00, 'Blockload Manual J&S', 'Download (Blockload) Sample Report', 'pdfs/1763366031_691ad48f0c648.pdf', 'gallery/1760938871_68f5cb779ac02.png', 100.00, 0.05, 'js', 1, '2025-10-16 08:54:48', '2025-12-19 20:20:01', 'Pricing Title', 'this is a description', 2000.00, NULL);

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
  `floor_plan` varchar(255) DEFAULT NULL,
  `others` varchar(255) DEFAULT NULL,
  `services` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`services`)),
  `amount` decimal(10,2) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `order_status` varchar(255) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quote_orders`
--

INSERT INTO `quote_orders` (`id`, `first_name`, `last_name`, `email`, `phone`, `address`, `square_footage`, `floor_plan`, `others`, `services`, `amount`, `transaction_id`, `status`, `order_status`, `created_at`, `updated_at`) VALUES
(1, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e123057ce62', 'pending', 'pending', '2025-10-04 07:37:09', '2025-10-18 00:58:31'),
(2, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e12333da794', 'pending', 'success', '2025-10-04 07:37:55', '2025-10-18 00:59:56'),
(3, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e1236422a3a', 'paid', 'failed', '2025-10-04 07:38:44', '2025-10-16 00:45:51'),
(4, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e123949e49c', 'pending', 'pending', '2025-10-04 07:39:32', '2025-10-04 07:39:32'),
(5, 'asif', 'hossain', 'developerasif75@gmail.com', '017123456878', 'Dhaka', 10, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e123a05bb41', 'pending', 'pending', '2025-10-04 07:39:44', '2025-10-04 07:39:44'),
(6, 'asif', 'hossain', 'asif@gmail.com', '01758040000', 'Dhaka', 6, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 120.00, 'txn_68e126b15837a', 'paid', 'pending', '2025-10-04 07:52:49', '2025-10-04 07:56:42'),
(7, 'asif', 'hossain', 'asif@gmail.com', '01758040082', 'Dhaka', 100, NULL, NULL, '\"[\\\"manual-js-blockload\\\"]\"', 125.00, 'txn_68f07a42171eb', 'pending', 'pending', '2025-10-15 22:53:22', '2025-10-15 22:53:22'),
(8, 'asif', 'hossain', 'membership@gmail.com', '01758040074', 'dhaka', 125, NULL, NULL, '\"[\\\"manual-js-blockload,manual-js-blockload,manual-js-blockload,manual-js-blockload\\\"]\"', 195.00, 'txn_68f07a6e090eb', 'paid', 'pending', '2025-10-15 22:54:06', '2025-10-15 22:54:51'),
(9, 'asif', 'hossain', 'admin@gmail.com', '01775457008', 'dhaka', 120, NULL, NULL, '\"[\\\"manual-js-blockload,manual-js-blockload\\\"]\"', 245.00, 'txn_68f083e9029cd', 'paid', 'pending', '2025-10-15 23:34:33', '2025-10-15 23:34:49'),
(10, 'Fuad', 'asif', 'asif@gmail.com', '01758040074', 'Rampura', 50, NULL, NULL, '[\"Pricing,Pricing\"]', 8.00, 'txn_68f0b82368c9a', 'paid', 'pending', '2025-10-16 03:17:23', '2025-10-16 03:17:56'),
(11, 'Rahim', 'hossain', 'rahim@gmail.com', '01772509966', 'Dhaka', 30, NULL, NULL, '[\"material,architecture,plumbing,Blockload Manual J&S\"]', 9.60, 'txn_68f0b8ab155d2', 'failed', 'success', '2025-10-16 03:19:39', '2025-10-18 00:48:02'),
(12, 'Md Abdur', 'Rahaman', 'pansheenterprice@gmail.com', '01677543390', 'BHOBANIPUR, RAJBARI', 1200, NULL, NULL, '[\"Room by room Manual J&S,Manual JDS,Pricing,rescheck,material Takeoffs,architecture,Electrical,plumbing,Blockload Manual J&S\"]', 864.00, 'txn_68f5e3a519468', 'pending', 'pending', '2025-10-20 01:24:21', '2025-10-20 01:24:21'),
(13, 'TGP', 'INFO', 'rafsan@gmail.com', '01913236542', 'Mohanogor.Rampura,Dhaka', 4, 'uploads/floor_plans/1760963875_68f62d233b2a9.pdf', 'uploads/others/1760963871_68f62d1f313c8.pdf', '[\"Room by room Manual J&S,Manual JDS,Pricing,rescheck,material Takeoffs\"]', 1.60, 'txn_68f62d27538d3', 'pending', 'pending', '2025-10-20 06:37:59', '2025-10-20 06:37:59'),
(14, 'tgp', 'INFO', 'techgiant@gmail.com', '01900000001', 'Mohanogor.Rampura,Dhaka', 0, 'uploads/floor_plans/1760964295_68f62ec7cea5c.pdf', 'uploads/others/1760964291_68f62ec3b88a2.pdf', '[\"Room by room Manual J&S,Manual JDS,Pricing,rescheck,architecture\"]', 1710.00, 'txn_68f62ecd96343', 'pending', 'pending', '2025-10-20 06:45:01', '2025-10-20 06:45:01'),
(15, 'Test', 'Purpose', 'akas@gmail.com', '01758040074', 'Rampura Dhaka', 100, 'uploads/floor_plans/1761022399_68f711bf7cf4a.png', 'uploads/others/1761022395_68f711bb63457.pdf', '[\"Room by room Manual J&S,Manual JDS,Pricing,rescheck,material Takeoffs,architecture,Electrical,plumbing,Blockload Manual J&S\"]', 72.00, 'txn_68f711bf7d541', 'paid', 'pending', '2025-10-20 22:53:19', '2025-10-20 22:53:28'),
(16, 'Abu Sufian', 'Shadi', 'ceo.techgiant.pro@gmail.com', '01791053247', '357/12,A/c,Modhubag,Mogbazar,Dhaka\r\n357/12,A/c,Modhubag,Mogbazar,Dhaka', 10000, 'uploads/floor_plans/1761208690_68f9e9725fef9.png', 'uploads/others/1761208689_68f9e97170ed0.png', '[\"Pricing\"]', 800.00, 'txn_68f9e972ed038', 'pending', 'pending', '2025-10-23 02:38:10', '2025-10-23 02:38:10'),
(17, 'Md Abdur', 'Rahaman', 'pansheenterprice@gmail.com', '01719117818', 'hghghghgjhgfvg', 2000, 'uploads/floor_plans/1761210117_68f9ef05bb9f5.png', 'uploads/others/1761210117_68f9ef05ba331.png', '[\"Room by room Manual J&S,Manual JDS,Pricing\"]', 480.00, 'txn_68f9ef05bc3a3', 'pending', 'success', '2025-10-23 03:01:57', '2025-10-23 03:34:36'),
(18, 'Md Abdur', 'Rahaman', 'pansheenterprice@gmail.com', '01719117818', 'jhjh', 2000, 'uploads/floor_plans/1761210263_68f9ef970c36f.png', NULL, '[\"material Takeoffs\"]', 160.00, 'txn_68f9ef970d39f', 'pending', 'pending', '2025-10-23 03:04:23', '2025-10-23 03:04:23'),
(19, 'Md Abdur', 'Rahaman', 'pansheenterprice@gmail.com', '01719117818', 'jhhjh', 2000, 'uploads/floor_plans/1761218573_68fa100d7b777.png', NULL, '[\"Room by room Manual J&S,Manual JDS\"]', 320.00, 'txn_68fa100d7d3a9', 'pending', 'pending', '2025-10-23 05:22:53', '2025-10-23 05:22:53'),
(20, 'hasan', 'khan', 'hk2685020@gmail.com', '01677543390', 'lklklkk', 5001, 'uploads/floor_plans/1763633207_691ee837af3fd.pdf', NULL, '[\"Room by room Manual J&S,Manual JDS,material Takeoffs,Blockload Manual J&S\"]', 1600.32, 'txn_691ee837b16ab', 'pending', 'pending', '2025-11-20 04:06:47', '2025-11-20 04:06:47'),
(21, 'Asif', 'hossain', 'asif@gmail.com', '01758040074', 'Uttar Badda', 120, 'uploads/floor_plans/1773045837_69ae884d4fdc7.pdf', NULL, '[\"Room by room Manual J&S,Manual JDS,Pricing,rescheck,material Takeoffs for MEP project,architecture,Electrical,plumbing design,Blockload Manual J&S\"]', 86.40, 'txn_69ae884d51bfb', 'paid', 'pending', '2026-03-09 02:43:57', '2026-03-09 02:45:19'),
(22, 'test', 'test', 'test@gmail.com', '5457875421', 'test', 700, 'uploads/floor_plans/1773117294_69af9f6e8cc1b.png', 'uploads/others/1773117294_69af9f6e8b753.png', '[\"Room by room Manual J&S\"]', 56.00, 'txn_69af9f6e8d01b', 'pending', 'pending', '2026-03-09 22:34:54', '2026-03-09 22:34:54'),
(23, 'brian', 'cass', 'acfromb@aol.com', '2253244599', '23070 hernandez rd.', 650, 'uploads/floor_plans/1784035255_6a5637b7cad05.jpg', NULL, '[\"Manual JDS\"]', 52.00, 'txn_6a5637b7cdbc9', 'pending', 'pending', '2026-07-14 13:20:55', '2026-07-14 13:20:55'),
(24, 'brian', 'cass', 'acfromb@aol.com', '2253244599', '15794 Riverdale, Baton Rouge La.70816', 651, 'uploads/floor_plans/1784035775_6a5639bf6f92e.jpg', NULL, '[\"Manual JDS\"]', 52.08, 'txn_6a5639bfb2698', 'pending', 'pending', '2026-07-14 13:29:35', '2026-07-14 13:29:35'),
(25, 'brian', 'cass', 'acfromb@aol.com', '2253244599', '23070 hernandez rd.', 625, 'uploads/floor_plans/1784060625_6a569ad18f3dd.jpg', NULL, '[\"Manual JDS\"]', 50.00, 'txn_6a569ad19244c', 'pending', 'pending', '2026-07-14 20:23:45', '2026-07-14 20:23:45'),
(26, 'Jeffrey', 'Elder', 'jeffe@bestcoloradohvac.com', '7202183407', '10750 Highland View CT\r\nLittleton CO 80124', 1050, 'uploads/floor_plans/1784580158_6a5e883ec7984.pdf', 'uploads/others/1784580158_6a5e883e86932.pdf', '[\"Manual JDS\"]', 84.00, 'txn_6a5e883ed4c79', 'pending', 'pending', '2026-07-20 20:42:38', '2026-07-20 20:42:38'),
(27, 'Jeffrey', 'Elder', 'jeffe@bestcoloradohvac.com', '7202183407', '10750 Highland view CT\r\nLittleton CO 80124', 1050, 'uploads/floor_plans/1784580450_6a5e8962ba14f.pdf', 'uploads/others/1784580450_6a5e8962b8dc5.pdf', '[\"Manual JDS\"]', 84.00, 'txn_6a5e8962bb4a1', 'pending', 'pending', '2026-07-20 20:47:30', '2026-07-20 20:47:30');

-- --------------------------------------------------------

--
-- Table structure for table `requirements`
--

CREATE TABLE `requirements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `pdf_file` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requirements`
--

INSERT INTO `requirements` (`id`, `title`, `sub_title`, `description`, `button_text`, `pdf_file`, `image`, `type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'What\'s needed?', 'Get familiar with the Requirements.', '<h3>What information is needed for Radiant Design</h3>\r\n        <h4>Floor plans information is needed for Radiant Design</h4><p>Project name and Address</p>All interior wall R value<br>Floor R value<br>Celling/Roof-R Valu and height<br>Window , Glass size U value and SHGC value<br>All calculated area room name<br><br>we need floor plan for all measurement. if you don\'t have the floor plan, you can creat a hand sketch drawing in shows all measurement<br><h4><span style=\"font-size: 1rem;\">Basement floor crawl space heated/cooled and included in the calculations?</span></h4>', 'Download Example Drawing (Room by room)', 'pdfs/1760937696_68f5c6e0c460d.pdf', 'gallery/1760884049_68f4f55105d0c.png', 'js', 0, '2025-10-04 05:34:44', '2025-11-16 05:40:52'),
(2, 'HVAC Design Manual JSD', 'MANUAL J,S,D', '<p>Floor plans that include the following information:<br>All interior wall R value<br>Floor R value<br>Celling/Roof-R Valu and height<br>Window , Glass size U value and SHGC value<br>All&nbsp; condition area room name<br><br>we need floor plan for all measurement. if you don\'t have the floor plan, you can creat a hand sketch drawing in shows all measurement<br>Basement floor crawl space heated/cooled and included in the calculations?</p><p>What type of HVAC system are you installing? Heat pump/mini split /gas furcace/ package roof top/chiller,pump,FCU, AHU, FAHU/ VRF/ VAV System</p><p>What type of duct system are you looking to get designed?</p><p>Square metal trunk round branches</p><p>Round metal trunk round branches</p><p>Flex trunk &amp; branch</p><p>Flex trunk Y joint</p><p>Brand of preferred equipment and preferred equipment series?</p>', 'Download the example drawing', 'pdfs/1760937480_68f5c60807c81.pdf', 'gallery/1764060928_69256f004f8a1.png', 'jds', 0, '2025-10-04 05:37:34', '2025-11-25 02:55:28'),
(3, 'What\'s needed?', 'Requirements', '<p><span style=\"--fontSizeDesktop: 24px\"><strong>What information is needed for Radiant Design</strong></span></p><p><br>Floor plans that include the following information:<br>-Measurements (in feet) of all interior walls, including hallways and closets.<br>-Windows, skylights, and exterior doors marked on the drawing and their size (WxH).<br>-Marked bathtubs and stairs.<br>-Room names.<br>-Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).<br>-Insulation values of the ceiling, walls, and floors.<br>-Type of windows and their U value, if known.<br>-Preferred brand of equipment.<br><br>If\r\n you don’t have official floor plans, you can always create a hand \r\ndrawing (as shown on this drawing), but I urge you to double-check all \r\nmeasurements as people often miscalculate the measurements. In this \r\ncase, Graph paper will be your best friend.<br><br>I’ll also need to \r\nknow the Insulation values of the ceiling, walls, and floors, ceiling \r\nheight, what type of system you’re installing, and the type of tubbing.<br><br>If you don’t know this information or don’t have a preference, I’ll make an educated guess or give you a recommendation.</p>', 'Download Example Radiant Drawing', 'pdfs/1760884266_68f4f62a8bc42.pdf', 'gallery/1760884268_68f4f62cb316d.png', 'radiant', 0, '2025-10-05 04:12:01', '2025-11-16 08:12:07'),
(4, 'What required for rescheck ?', 'Get familiar with the Requirements.', 'If you’re a business that relies on <strong>CrushFTP</strong> for secure file transfer and management, staying current with software updates is essential. Upgrading from <strong>CrushFTP 9</strong> to <strong>CrushFTP 10</strong>\r\n is not just about new features—it’s about improving security, \r\nperformance, and future-proofing your infrastructure. In this blog, \r\nwe’ll guide you through the key benefits of upgrading and provide a \r\nstep-by-step outline to ensure a smooth transition', 'Download rescheck requirment', 'pdfs/1760940493_68f5d1cd719ba.pdf', 'gallery/1760940466_68f5d1b217495.png', 'rescheck', 0, NULL, '2025-11-16 03:29:06'),
(5, 'Requirement for material Takeoff', 'Material Takeoff', '<p>To prepare an accurate Material Takeoff, I’ll need a detailed floor plan of the home. This should include precise measurements of every wall, along with the exact size and placement of all windows and exterior doors.<br><br>If official floor plans aren’t available, you may provide a hand-drawn sketch—similar to the example shown—but please make sure all dimensions are verified. Measurement errors are very common, so double-checking is essential. Using graph paper will make the drawing clearer and much easier to interpret.<br><br>I’ll also need the insulation ratings for the ceiling, walls, and floors, the ceiling height, the type of HVAC system you plan to install, the style of windows, and your preferred equipment brand.<br><br>If you’re unsure about any of these details or don’t have a specific preference, I can offer recommendations or make informed assumptions based on common standards.</p>', 'Download your Requirement for material Takeoff', 'pdfs/1760944756_68f5e2741baad.pdf', 'gallery/1760944756_68f5e2741bce5.png', 'material', 0, NULL, '2025-11-26 16:45:04'),
(6, 'architecture', '', 'architecture', NULL, NULL, NULL, 'architecture', 0, NULL, NULL),
(7, 'Electrical design', 'lighting plan', '<h3>What information is needed for Electricals?</h3>\r\n                    <h4>Floor plans that include the following information:</h4>\r\n                    <ul><li>Each Room Electrical Power</li><li>each room electrical equipment list.</li><li>location for power DB</li><li>substation room</li><li><br></li><li>IECC year.</li></ul>\r\n\r\n                    <p>If you don’t have official floor plans, you can always create a hand drawing (as shown on this\r\n                        drawing), but I urge you to double-check all measurements, as people often miscalculate the\r\n                        measurements. In this case, Graph paper will be your best frien</p><br>', 'Download electrical Sample Report', 'pdfs/1764254543_6928634f9a531.pdf', 'gallery/1764253154_69285de21a14a.png', 'electrical', 0, NULL, '2025-11-27 08:42:23'),
(8, 'plumbing', 'Residential Plumbing', '<h3 style=\"font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-size-adjust: none; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-variant-emoji: normal; font-stretch: normal; line-height: 30px; margin: 32px 0px 16px;\"><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b style=\"\">1. The Basics of Residential Plumbing Systems</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>A home’s plumbing structure is divided into three major parts:</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Cold Water Supply System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Hot Water Supply System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Drainage and Wastewater Disposal System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>These systems interconnect through fixtures such as sinks, faucets, toilets, showers, bathtubs, washing machines, and kitchen plumbing installations. The quality of plumbing design determines water pressure, flow rate, and the overall performance of household water usage.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>2. Cold Water Supply System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>The cold water supply system brings fresh, potable water into the home. This water can come from:</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Municipal water supply</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Deep tube well</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Surface water treatment systems</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>2.1 Main Components of Cold Water Supply</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>The cold water distribution is typically made of PVC, CPVC, PEX, or GI pipes and includes the following parts:</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Main Shutoff Valve – The control point for the entire home’s water supply.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Pressure Regulator – Ensures safe water pressure to prevent pipe or fixture damage.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Branch Lines – Smaller pipes that distribute water to fixtures such as faucets, toilets, and outdoor taps.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Service Valves – Individual shutoff valves at sinks, toilets, etc., allowing maintenance without shutting off the whole house.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>2.2 How Cold Water Distribution Works</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Cold water enters the house under pressure. It is directed through a network of pipes and reaches all fixtures. Some of the cold water is supplied directly to:</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Toilets (for flushing)</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Kitchen sinks</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Outdoor hose bibs</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Water heater (to be heated for the hot water system)</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Cold water lines must be designed to maintain consistent pressure and avoid contamination. Backflow prevention devices are used to keep drinking water safe.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>3. Hot Water Supply System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Hot water systems ensure that kitchens, bathrooms, and laundry areas receive warm or hot water at the desired temperature. This system is fueled by a water heater, which can be:</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Gas water heater</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Electric water heater</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Solar water heater</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Instant/tankless heater</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>3.1 How the Hot Water System Works</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Cold water enters the heater and is warmed to a preset temperature. From there, it is distributed through a separate set of pipes to fixtures that require hot water.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>3.2 Key Components of Hot Water Supply System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Water Heater – An insulated tank that heats and stores hot water.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Hot Water Outlet Line – Carries heated water to faucets and appliances.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Mixing Valves – Regulate temperature and prevent scalding.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Pressure Relief Valve – Protects the heater from dangerous pressure buildup.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>3.3 Hot Water Plumbing Considerations</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Hot water expands; therefore, expansion tanks may be necessary.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Insulated hot water pipes retain heat better, improving energy efficiency.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>The length of hot water lines should be minimized to reduce heat loss and wait time.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>4. Drainage and Wastewater System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>The drainage system removes used water, sewage, and waste from the home through a network of drainpipes and vent pipes. Unlike water supply lines, drainage pipes rely on gravity rather than pressure.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>4.1 Components of a Drainage System</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>a. Drain Pipes</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Carry wastewater away from fixtures to the sewer line or septic tank.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>b. P-Traps</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>U-shaped pipes under sinks, showers, and tubs that trap water to prevent sewer gases from entering the house.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>c. Vent Pipes</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Allow air to enter the drainage system, ensuring proper flow and preventing vacuum formation.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>d. Cleanouts</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>Access points for clearing blockages and performing maintenance.</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b>e. Sewer Line</b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b><br></b></span></font></p><p data-start=\"912\" data-end=\"1078\" style=\"\"><font face=\"quote-cjk-patch, Inter, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Oxygen, Ubuntu, Cantarell, Open Sans, Helvetica Neue, sans-serif\" color=\"#cec6ce\"><span style=\"font-size: 20px;\"><b style=\"\">The main pipe that carries all wastewater to the local sewer or septic tank.</b></span></font></p></h3>', 'plumbing  design Download', 'pdfs/1764211000_6927b938275bd.pdf', 'gallery/1764207422_6927ab3ed39a0.png', 'plumbing', 0, NULL, '2025-11-26 20:36:40'),
(9, 'blockload', '', '<h3 style=\"margin-right: 0px; margin-bottom: 20px; margin-left: 0px; padding: 0px; font-family: Poppins, sans-serif; color: rgb(14, 165, 233); font-size: 1.8rem; background-color: rgba(0, 0, 0, 0.8);\">What information is needed for Radiant Design</h3><h4 style=\"margin: 20px 0px 10px; padding: 0px; font-family: Poppins, sans-serif; color: rgb(241, 245, 249); font-size: 1.3rem; background-color: rgba(0, 0, 0, 0.8);\">Floor plans that include the following information:</h4><ul style=\"margin-right: 0px; margin-bottom: 20px; margin-left: 20px; padding: 0px; color: rgb(241, 245, 249); font-size: medium; background-color: rgba(0, 0, 0, 0.8);\"><li style=\"margin: 0px 0px 10px; padding: 0px; color: rgb(255, 255, 255);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">Floor plans that include the following information:</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">All interior wall R value</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">Floor R value</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">Celling/Roof-R Valu and height</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">Window , Glass size U value and SHGC value</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">All&nbsp; condition area room name</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">we need floor plan for all measurement. if you don\'t have the floor plan, you can creat a hand sketch drawing in shows all measurement</span><br style=\"margin: 0px; padding: 0px; color: rgb(241, 245, 249);\"><span style=\"color: rgb(241, 245, 249); background-color: rgba(1, 2, 10, 0.8);\">Basement floor crawl space heated/cooled and included in the calculations?</span></li></ul>', 'What\'s needed?', 'pdfs/1760938750_68f5cafe7722b.pdf', 'gallery/1760938717_68f5cadde0f70.png', 'js', 1, '2025-10-18 09:21:22', '2025-10-28 09:39:16');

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
(4, 'Asif Ahamed fuad', 'It\'s very nice to have a meeting with them.', '4', '2025-10-16 02:55:09', '2025-10-16 02:55:09'),
(6, 'Danish', 'nice design and calculation', '5', '2025-10-20 23:42:47', '2025-10-20 23:42:47'),
(7, 'Andrew', 'One has consistently exhibited an outstanding level of quality in her work. Thank you so much.', '5', '2025-10-27 01:12:39', '2025-10-27 01:12:39'),
(8, 'Mikl', 'Wel done. Excellent design and calculation.', '5', '2025-10-27 01:15:06', '2025-10-27 01:15:06');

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
  `is_active` int(20) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `image`, `type`, `is_active`, `created_at`, `updated_at`) VALUES
(2, 'Manual J D S Calculations', 'manual-j-d-s-calculations', 'We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20 years of experience and using ACCA approved software.\r\n\r\nManual JDS provides essential technical information that HVAC contractors use when choosing HVAC equipment for a residential application, ensuring effective system performance and energy efficiency.\r\n\r\n●Manual J calculates the heating and cooling loads for the right capacity of the area.\r\n●Manual D focuses on duct system design for optimal airflow based on a room-by-room need to ensure an evenly heated and cooled home.\r\n●Manual S specifies equipment selection to match calculated loads and duct designs.\r\n\r\nFollowing these manuals helps avoid issues like system underperformance, temperature imbalances, and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'service/1761625151_6900443f8a05c.png', 'jds', 1, '2025-10-04 08:10:05', '2026-04-26 04:35:57'),
(3, 'Manual J and Manual S', 'manual-j-and-manual-s', 'We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20 years of experience and using ACCA approved software.\r\n\r\nManual JDS provides essential technical information that HVAC contractors use when choosing HVAC equipment for a residential application, ensuring effective system performance and energy efficiency.\r\n\r\n●Manual J calculates the heating and cooling loads for the right capacity of HVAC equipment.\r\n●Manual D focuses on duct system design for optimal airflow based on a room-by-room need to ensure an evenly heated and cooled home.\r\n●Manual S specifies equipment selection to match calculated loads and duct designs.\r\n\r\nFollowing these manuals helps avoid issues like system underperformance, temperature imbalances, and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'service/1761625197_6900446ded4b4.png', 'js', 1, '2025-10-04 08:10:29', '2025-10-27 22:19:57'),
(4, 'Radiant Design', 'radiant-design', 'We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20 years of experience and using ACCA approved software.\r\n\r\nManual JDS provides essential technical information that HVAC contractors use when choosing HVAC equipment for a residential application, ensuring effective system performance and energy efficiency.\r\n\r\n●Manual J calculates the heating and cooling loads for the right capacity of HVAC equipment.\r\n●Manual D focuses on duct system design for optimal airflow based on a room-by-room need to ensure an evenly heated and cooled home.\r\n●Manual S specifies equipment selection to match calculated loads and duct designs.\r\n\r\nFollowing these manuals helps avoid issues like system underperformance, temperature imbalances, and excess energy use, leading to enhanced indoor comfort, sustainability, and cost-effectiveness.', 'service/1761625358_6900450e490c6.png', 'radiant', 0, '2025-10-04 08:10:53', '2025-11-19 18:50:39'),
(5, 'Rescheck-1', 'rescheck-1', 'Rescheck - Compliance Certificate, determines if your home or addition meets the IECC energy codes.', 'service/1760768194_68f330c2bf094.jpg', 'rescheck', 0, '2025-10-18 00:16:34', '2025-11-19 18:50:27'),
(6, 'HVAC', 'hvac', 'Heating, Ventilation, and Air Conditioning (HVAC) systems are the backbone of modern buildings, ensuring comfortable indoor environments while managing energy consumption and air quality. HVAC design refers to the detailed planning and engineering of these systems, which regulate temperature, humidity, and airflow in residential, commercial, and industrial spaces. This process involves selecting appropriate components like furnaces for heating, ventilation mechanisms to circulate fresh air, and cooling units to dehumidify spaces during warmer periods. As buildings become more complex and sustainability demands grow, HVAC design providers—specialized engineering firms and companies—play a crucial role in creating efficient, compliant, and innovative solutions.', 'service/1761625626_6900461acafbb.png', 'jds', 1, '2025-10-21 00:05:40', '2025-10-27 22:42:28'),
(7, 'HVAC DESIGN SERVICE', 'hvac-design-service', 'we are provide Manual JDS HVAC Design service', 'service/1764053491_692551f374ccc.png', 'jds', 1, '2025-11-14 23:42:32', '2025-11-25 00:51:31'),
(8, 'ARCHITECTURAL FLOOR PLAN 2D,3D WITH RANDER', 'architectural-floor-plan-2d3d-with-rander', 'We are providing Architectural floor plan, 2D ,3D section and rendering', 'service/1764375284_692a3af405f03.png', 'architecture', 1, '2025-11-28 18:14:44', '2025-11-28 18:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `service_settings`
--

CREATE TABLE `service_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_settings`
--

INSERT INTO `service_settings` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Manual JDS', 1, '2025-10-19 03:03:16', '2025-11-19 18:42:45'),
(2, 'Manual JS', 1, '2025-10-19 03:03:16', '2026-08-11 17:29:03'),
(3, 'Radiant Design', 0, '2025-10-19 03:03:16', '2026-08-11 16:52:21'),
(4, 'Rescheck', 0, '2025-10-19 03:03:16', '2026-04-14 01:09:45'),
(5, 'Plumbing', 0, '2025-10-19 03:03:16', '2026-08-11 16:52:26'),
(6, 'Electrical', 0, '2025-10-19 03:03:16', '2026-08-11 16:52:29'),
(7, 'Architecture', 0, '2025-10-19 03:03:16', '2026-08-11 16:52:17'),
(8, 'Material Takeoff', 1, '2025-10-19 03:03:16', '2026-08-11 17:58:28');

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
(1, 'uploads/settings/logo_1765635725.png', 'uploads/settings/favicon_1765636017.png', 'Professional HVAC & Architectural Design Services | AR Design Solution', 'AR Design Solution provides professional HVAC design services, including Manual J, Manual D, and Manual S load calculations, and compliance with the VA HVAC Design Manual. We specialise in radiant heating design, ERV design, and material takeoff, delivering accurate, efficient, and code-compliant solutions for residential and commercial projects across all 50 U.S. states and worldwide.', '2025 Air Design Solution. All Rights Reserved', 'Dhaka. Bangladesh', '+8801719117818', '+8801719117818', 'ardesignsolution4@gmail.com', 'https://www.facebook.com/profile.php?id=61593325440751', 'https://www.facebook.com/profile.php?id=61572267834362', 'https://www.linkedin.com/feed/', 'https://www.facebook.com/profile.php?id=61572267834362', '<p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:2\"><b><span style=\"font-size:18.0pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">About\r\nAR Design Solution<o:p></o:p></span></b></p><p class=\"MsoNormal\" style=\"line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-size: 10.5pt; font-family: Poppins;\"><a href=\"https://ardesignsolution.com/\" target=\"_blank\"><b>AR Design Solution</b></a> is an expert <a href=\"https://ardesignsolution.com/\" target=\"_blank\"><b>HVAC </b></a>design\r\nand engineering firm that provides accurate, energy-efficient, and\r\ncode-compliant solutions for residential and commercial projects in the US and\r\nthroughout the world.<o:p></o:p></span></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:2\">\r\n\r\n</p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;\r\nmso-fareast-font-family:&quot;Times New Roman&quot;\">The company is led by <b>Abdur\r\nRahaman</b>, a <b>Master HVACR License holder</b> with over <b>20 years of\r\nexperience in the U.S. HVAC industry</b> and more than 20<b>&nbsp;years specializing\r\nas an <a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVAC System</a> Designer</b>. With <b>thousands of completed projects</b>, he\r\nbrings extensive field knowledge, technical expertise, and proven industry\r\npractices to every design.<o:p></o:p></span></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:3\"><b><span style=\"font-size:13.5pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">&nbsp;</span></b></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:3\"><b><span style=\"font-size:13.5pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">Who\r\nWe Are<o:p></o:p></span></b></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\">\r\n\r\n</p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;\r\nmso-fareast-font-family:&quot;Times New Roman&quot;\"><b><a href=\"https://ardesignsolution.com/\" target=\"_blank\">AR Design Solution</a></b> specialises\r\nexclusively in <b><a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVAC design</a>, load calculations, and engineering support</b>.\r\nOur goal is to support contractors, builders, architects, and homeowners with\r\nreliable, efficient, and fully code-compliant HVAC system designs.<o:p></o:p></span></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;\r\nmso-fareast-font-family:&quot;Times New Roman&quot;\"><br></span></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:3\"><b><span style=\"font-size:13.5pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">What\r\nWe Do<o:p></o:p></span></b></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\">\r\n\r\n</p><p class=\"MsoNormal\" style=\"line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-size: 10.5pt; font-family: Poppins;\">We offer comprehensive <b><a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVAC</a></b><a href=\"https://ardesignsolution.com/\" target=\"_blank\"> </a>engineering and\r\ndesign services, such as:<o:p></o:p></span></p><ul type=\"disc\">\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">HVAC Load Calculations (Manual J)<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Duct Design &amp; Air Distribution (Manual D)<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Equipment Selection (Manual S)<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Radiant Heating System Design<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">ERV / HRV System Design<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">HVAC Material Takeoff<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Architectural, Plumbing &amp; Electrical Coordination</span></li></ul><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;\r\nmso-fareast-font-family:&quot;Times New Roman&quot;\">All designs are prepared in\r\naccordance with <b>ACCA</b>&nbsp;<b>U.S. Building Codes Manual JDS</b>, <b>ASHRAE Standards</b>, and <b>VA\r\nHVAC Design Manual guidelines</b>, ensuring permit-ready and approval-compliant\r\ndocumentation.<o:p></o:p></span></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:3\"><b><span style=\"font-size:13.5pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">Why\r\nChoose AR Design Solution<o:p></o:p></span></b></p><ul type=\"disc\">\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Master <a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVACR</a> Licensed Expertise&nbsp;<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">20+ Years of U.S. HVAC Industry Experience<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">15+ Years Dedicated to <a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVAC</a> System Design<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Thousands of Proven Residential &amp; Commercial\r\n     Projects<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Accurate, Energy-Efficient &amp; Code-Compliant Designs<o:p></o:p></span></li>\r\n <li class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\n     line-height:normal;mso-list:l0 level1 lfo1;tab-stops:list 36.0pt\"><span style=\"font-size:12.0pt;font-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:\r\n     &quot;Times New Roman&quot;\">Fast Turnaround and Professional Support<o:p></o:p></span></li>\r\n</ul><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\">\r\n\r\n\r\n\r\n</p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal;mso-outline-level:3\"><b><span style=\"font-size:13.5pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">&nbsp;</span></b><b style=\"font-size: 1rem;\"><span style=\"font-size:13.5pt;\r\nfont-family:&quot;Times New Roman&quot;,serif;mso-fareast-font-family:&quot;Times New Roman&quot;\">Our\r\nCommitment</span></b></p>\r\n\r\n<p class=\"MsoNormal\" style=\"line-height: normal; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><span style=\"font-size: 12pt; font-family: &quot;Times New Roman&quot;, serif;\">We are committed to\r\ndelivering&nbsp;<b>precise calculations</b>,&nbsp;<b>practical system layouts</b>,\r\nand&nbsp;<b>high-performance <a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVAC designs</a></b>&nbsp;that work reliably in\r\nreal-world conditions.</span><span style=\"font-size: 10.5pt; font-family: Poppins;\"><o:p></o:p></span></p><p class=\"MsoNormal\" style=\"mso-margin-top-alt:auto;mso-margin-bottom-alt:auto;\r\nline-height:normal\">\r\n\r\n</p><p class=\"MsoNormal\"><span style=\"font-size: 12pt; line-height: 107%; font-family: &quot;Times New Roman&quot;, serif; background-image: initial; background-position: initial; background-size: initial; background-repeat: initial; background-attachment: initial; background-origin: initial; background-clip: initial;\"><b><a href=\"https://ardesignsolution.com/\" target=\"_blank\">AR Design Solution</a> </b>is your go-to source for\r\nexpert<b> <a href=\"https://ardesignsolution.com/\" target=\"_blank\">HVAC </a></b>design and superior engineering.</span><o:p></o:p></p><ul type=\"disc\">\r\n</ul>', 'https://www.facebook.com/share/v/1FqBMR7M6p/', 'Professional HVAC & Architectural Design Services | AR Design Solution', 'AR Design Solution offers expert HVAC design, Manual J, Manual D, Manual S, Manual JDS, radiant & ERV design, material takeoff at worldwide.', 'hvac hvac design manual jds hvac manual jds va hvac design manual hvac calculations manual d manual s manual j radiant design erv design material takeoff architectural design plumbing electrical design 2nd floor plan', 'uploads/settings/meta_image_1765635725.png', '2025-10-05 04:29:37', '2026-08-14 14:44:50');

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
(2, 'Admin', 'admin@gmail.com', NULL, '$2a$12$RMSdnlNoRdqaodfqmyWC2OKRKbPLxgoRoLEfgLIhvzb0LoV0EyLbO', 'admin', NULL, NULL, NULL, NULL, NULL, '2023-09-23 00:08:01', '2026-03-08 18:07:24', NULL),
(24, 'adminxps', 'budaklzcrew@gmail.com', NULL, '$2y$10$96HjEbNqcRb619Dc6jK2hur2rBEgZmWrS5H6L3wjj///5Ykjfs6tK', NULL, NULL, NULL, NULL, NULL, NULL, '2026-01-10 23:57:43', '2026-01-10 23:57:43', NULL),
(25, 'asdasd', 'escanadem@gmail.com', NULL, '$2y$10$zHY7.L5hgYyBsISbAo5/rOhZxGvfddH3846GKKngU52PM9Y/Pm.VC', NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-14 15:11:03', '2026-04-14 15:11:03', NULL);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `designs`
--
ALTER TABLE `designs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `designs_slug_unique` (`slug`),
  ADD KEY `designs_category_id_foreign` (`category_id`);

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
-- Indexes for table `homepages`
--
ALTER TABLE `homepages`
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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_design_id_foreign` (`design_id`);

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
-- Indexes for table `price_pages`
--
ALTER TABLE `price_pages`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `service_settings`
--
ALTER TABLE `service_settings`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `designs`
--
ALTER TABLE `designs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `heroes`
--
ALTER TABLE `heroes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `homepages`
--
ALTER TABLE `homepages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hours`
--
ALTER TABLE `hours`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
-- AUTO_INCREMENT for table `price_pages`
--
ALTER TABLE `price_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pricings`
--
ALTER TABLE `pricings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `quote_orders`
--
ALTER TABLE `quote_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `requirements`
--
ALTER TABLE `requirements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `service_settings`
--
ALTER TABLE `service_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `designs`
--
ALTER TABLE `designs`
  ADD CONSTRAINT `designs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_design_id_foreign` FOREIGN KEY (`design_id`) REFERENCES `designs` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
