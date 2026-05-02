-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 02, 2026 at 02:51 PM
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
-- Database: `marketplace`
--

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
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1777724213),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1777724213;', 1777724213);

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Cars', 'cars', '69f5deca0f946.png', 'active', '2026-05-01 15:24:01', '2026-05-02 05:53:54', NULL),
(2, 'Electronics', 'electronics', '69f5debe03b62.png', 'active', '2026-05-01 15:24:01', '2026-05-02 05:53:42', NULL),
(3, 'Furniture', 'furniture', '69f5deb102ac5.png', 'active', '2026-05-01 15:24:01', '2026-05-02 05:53:29', NULL);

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
-- Table structure for table `listings`
--

CREATE TABLE `listings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('product','service') NOT NULL,
  `description` longtext DEFAULT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `area` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sub_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listings`
--

INSERT INTO `listings` (`id`, `name`, `slug`, `type`, `description`, `country`, `state`, `city`, `area`, `price`, `category_id`, `sub_category_id`, `user_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(7, 'OnePlus Nord CE 4 8GB RAM 128GB – Excellent Condition', 'oneplus-nord-ce-4-8gb-ram-128gb-excellent-condition', 'product', '<p>Mobile for sale in excellent condition.<br data-pasted=\"true\"><br>&bull; Age: 1 year old &nbsp;<br>&bull; Condition: Like new, no major scratches or damage &nbsp;<br>&bull; Original Bill &amp; Box available &nbsp;<br>&bull; Original Charger (100W) included &nbsp;<br>&bull; Original Cable included &nbsp;<br>&bull; Back Cover included &nbsp;<br><br>Phone is working perfectly with no issues. &nbsp;<br>Battery backup is good and performance is smooth.<br><br>सभी accessories original हैं &nbsp;<br>Properly maintained device &nbsp;<br><br>Exchange available with:<br>&bull; iPhone 12 &nbsp;<br>&bull; iPhone 12 Pro &nbsp;<br><br>Location: Delhi &nbsp;<br><br>Serious buyers only. Contact for more details.</p>', 'India', 'Delhi', 'Delhi', 'Area 7', 16999.00, 2, 3, 1, 'active', '2026-05-01 15:28:38', '2026-05-02 06:37:00', NULL),
(8, 'Dell Latitude E6520 i5 Good Condditon', 'dell-latitude-e6520-i5-good-condditon', 'product', '<ol><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 16px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\" data-pasted=\"true\">&bull; Dell Latitude E 6520</li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">Intel i5 2520 M (2.50Ghz)</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; 8GB DDR 3 Ram ( Memory )</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; 128 GB SSDSATA 3 3D NAND</li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">Drive ( New 1 Year Warranty *)</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; Battery New 1.5 Hour Backup</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; Dell Original power adapter</li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">( 1 year Warranty *)</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; WiFi , 3 USB Port , 1 HDMI Port DVD Drive</li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; Web Camera ,</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">&bull; Windows 10 Original , MS OFFICE, &amp; All Internet ready software Installed and ready</li><li style=\"height: 20px; color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\"><br></li><li style=\"color: rgb(2, 8, 18); font-size: 14px; line-height: 20px; margin-top: 0px; margin-right: 0px; margin-bottom: 0px; word-break: break-word; font-family: Roboto, A2rial, Helvetica, sans-serif; font-style: normal; font-variant-ligatures: normal; font-variant-caps: normal; font-weight: 400; letter-spacing: normal; orphans: 2; text-align: left; text-indent: 0px; text-transform: none; widows: 2; word-spacing: 0px; -webkit-text-stroke-width: 0px; white-space: normal; background-color: rgb(255, 255, 255); text-decoration-thickness: initial; text-decoration-style: initial; text-decoration-color: initial;\">Refurbished and in good working condition</li></ol>', 'India', 'Delhi', 'Delhi', 'Area 8', 10000.00, 2, 4, 1, 'active', '2026-05-01 15:28:38', '2026-05-02 06:28:21', NULL),
(9, 'Sedan Car – Single Owner, Excellent Condition, Low KM', 'sedan-car-single-owner-excellent-condition-low-km', 'product', '<p data-pasted=\"true\">Used Sedan Car for sale in very good condition.</p><p><br></p><p>&bull; Fuel Type: Petrol / Diesel &nbsp;</p><p>&bull; Transmission: Manual / Automatic &nbsp;</p><p>&bull; KM Driven: 55,000 (approx) &nbsp;</p><p>&bull; Ownership: Single Owner &nbsp;</p><p><br></p><p>Car is well maintained and regularly serviced. &nbsp;</p><p>Engine and performance are smooth. &nbsp;</p><p>No major accident history, clean condition.</p><p><br></p><p>Comfortable family car &nbsp;</p><p>Good mileage and low maintenance &nbsp;</p><p>Perfect for daily city use &nbsp;</p><p><br></p><p>Features:</p><p>&bull; Power Steering &nbsp;</p><p>&bull; Power Windows &nbsp;</p><p>&bull; AC / Heater &nbsp;</p><p>&bull; Music System &nbsp;</p><p>&bull; Central Locking &nbsp;</p><p><br></p><p>Location: Delhi &nbsp;</p><p><br></p><p>All documents are clear. Ready for transfer.</p><p><br></p><p>Serious buyers only. Contact for more details or test drive.</p>', 'India', 'Delhi', 'Delhi', 'Area 9', 349999.00, 1, 2, 1, 'active', '2026-05-01 15:28:38', '2026-05-02 06:19:47', NULL),
(10, 'Mitsubishi Montero Sport SUV – Excellent Condition', 'mitsubishi-montero-sport-suv-excellent-condition', 'product', '<p data-pasted=\"true\">Mitsubishi Montero Sport SUV for sale in excellent condition.</p><p><br></p><p>&bull; Fuel Type: Diesel &nbsp;</p><p>&bull; Transmission: Manual / Automatic (jo bhi hai tumhara) &nbsp;</p><p>&bull; KM Driven: 70,000 (edit kar lena) &nbsp;</p><p>&bull; Ownership: Single Owner &nbsp;</p><p><br></p><p>Car is very well maintained and regularly serviced. &nbsp;</p><p>Engine, gearbox, and suspension all working perfectly. &nbsp;</p><p>No major accident history, बिल्कुल clean condition.</p><p><br></p><p>Powerful SUV with strong road presence &nbsp;</p><p>Comfortable for long drives &nbsp;</p><p>अच्छी mileage and smooth driving &nbsp;</p><p><br></p><p>Features:</p><p>&bull; Power Steering &nbsp;</p><p>&bull; Power Windows &nbsp;</p><p>&bull; AC / Heater &nbsp;</p><p>&bull; Music System &nbsp;</p><p>&bull; Airbags &nbsp;</p><p>&bull; ABS &nbsp;</p><p><br></p><p>Location: Delhi &nbsp;</p><p><br></p><p>Serious buyers only. &nbsp;</p><p>Call or WhatsApp for more details and test drive.</p>', 'India', 'Delhi', 'Delhi', 'Area 10', 749999.00, 1, 1, 1, 'active', '2026-05-01 15:28:38', '2026-05-02 06:23:45', NULL),
(11, 'two-Seater Sofas – Excellent Condition', 'two-seater-sofas-excellent-condition', 'product', '<p>3-seater sofa for sale in excellent condition.<br data-pasted=\"true\"><br>&bull; अच्छी quality material &nbsp;<br>&bull; Comfortable and sturdy &nbsp;<br>&bull; No major damage or stains &nbsp;<br>&bull; Well maintained and साफ-सुथरा &nbsp;<br><br>Perfect for living room use.<br><br>Location: Delhi &nbsp;<br><br>Serious buyers only. Contact for more details.</p>', 'india', 'Delhi', 'Delhi', 'area 5', 35000.00, 3, 5, 1, 'active', '2026-05-02 06:47:57', '2026-05-02 06:47:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `listing_images`
--

CREATE TABLE `listing_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image_name` varchar(255) DEFAULT NULL,
  `listing_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `listing_images`
--

INSERT INTO `listing_images` (`id`, `image_name`, `listing_id`, `created_at`, `updated_at`) VALUES
(3, '1777721616_mitsubishi-montero-sport-suv-excellent-condition-diesel-single-owner_69f5e110a9713.jpg', 10, '2026-05-02 06:03:36', '2026-05-02 06:03:36'),
(4, '1777722538_demo-product-9_69f5e4aa88a5e.jpg', 9, '2026-05-02 06:18:58', '2026-05-02 06:18:58'),
(5, '1777723101_dell-latitude-e6520-i5-good-condditon_69f5e6dd3c55c.png', 8, '2026-05-02 06:28:21', '2026-05-02 06:28:21'),
(6, '1777723422_oneplus-nord-ce-4-8128_69f5e81ed7e59.png', 7, '2026-05-02 06:33:42', '2026-05-02 06:33:42'),
(7, '1777724277_two-seater-sofas-excellent-condition_69f5eb75764f3.jpg', 11, '2026-05-02 06:47:57', '2026-05-02 06:47:57');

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
(4, '2026_05_01_091747_add_two_factor_columns_to_users_table', 1),
(5, '2026_05_01_091900_create_personal_access_tokens_table', 1),
(6, '2026_05_01_110208_create_categories_table', 1),
(7, '2026_05_01_122522_create_sub_categories_table', 1),
(8, '2026_05_01_122951_create_listings_table', 1),
(9, '2026_05_01_134734_create_listing_images_table', 1);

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

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`id`, `name`, `slug`, `category_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'SUV', 'suv', 1, 'active', '2026-05-01 15:24:01', '2026-05-01 15:24:01', NULL),
(2, 'Sedan', 'sedan', 1, 'active', '2026-05-01 15:24:01', '2026-05-01 15:24:01', NULL),
(3, 'Mobile', 'mobile', 2, 'active', '2026-05-01 15:24:01', '2026-05-01 15:24:01', NULL),
(4, 'Laptop', 'laptop', 2, 'active', '2026-05-01 15:24:01', '2026-05-01 15:24:01', NULL),
(5, 'Sofa', 'sofa', 3, 'active', '2026-05-02 06:40:39', '2026-05-02 06:49:07', NULL);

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
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Ravi Kumar', 'ravi@gmail.com', NULL, '$2y$12$xxqEcwa9G0woL7nwhTQVd.fwKw926li/LV7vNyGaxp6FvwkLQp2.u', NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-01 15:20:40', '2026-05-01 15:20:40', NULL);

--
-- Indexes for dumped tables
--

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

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
-- Indexes for table `listings`
--
ALTER TABLE `listings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `listings_slug_unique` (`slug`),
  ADD KEY `listings_category_id_foreign` (`category_id`),
  ADD KEY `listings_sub_category_id_foreign` (`sub_category_id`),
  ADD KEY `listings_user_id_foreign` (`user_id`);

--
-- Indexes for table `listing_images`
--
ALTER TABLE `listing_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `listing_images_listing_id_foreign` (`listing_id`);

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
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sub_categories_slug_unique` (`slug`),
  ADD KEY `sub_categories_category_id_foreign` (`category_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
-- AUTO_INCREMENT for table `listings`
--
ALTER TABLE `listings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `listing_images`
--
ALTER TABLE `listing_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `listings`
--
ALTER TABLE `listings`
  ADD CONSTRAINT `listings_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `listings_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `listings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `listing_images`
--
ALTER TABLE `listing_images`
  ADD CONSTRAINT `listing_images_listing_id_foreign` FOREIGN KEY (`listing_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD CONSTRAINT `sub_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
