-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2026 at 04:43 PM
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
-- Database: `weba`
--

-- --------------------------------------------------------

--
-- Table structure for table `account_data`
--

CREATE TABLE `account_data` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `source_batch_code` varchar(100) DEFAULT NULL,
  `source_line_number` int(11) DEFAULT NULL,
  `delivery_file_name` varchar(255) DEFAULT NULL,
  `delivery_status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `delivered_at` timestamp NULL DEFAULT NULL,
  `additional_info` text DEFAULT NULL,
  `is_sold` tinyint(1) NOT NULL DEFAULT 0,
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `account_data`
--

INSERT INTO `account_data` (`id`, `product_id`, `source_batch_code`, `source_line_number`, `delivery_file_name`, `delivery_status`, `delivered_at`, `additional_info`, `is_sold`, `transaction_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, 'pending', NULL, NULL, 0, NULL, '2026-05-06 23:45:46', '2026-05-06 23:45:46'),
(2, 2, NULL, NULL, NULL, 'pending', NULL, NULL, 0, NULL, '2026-05-06 23:46:42', '2026-05-06 23:46:42');

-- --------------------------------------------------------

--
-- Table structure for table `api_tokens`
--

CREATE TABLE `api_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`abilities`)),
  `last_used_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `link_url`, `button_text`, `order`, `is_active`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(1, 'Promo UAS', '90%', 'banners/PrsfXcJ3FXKV0PIot7uHiEOyKqVSpfonknW870MG.webp', 'http://127.0.0.1:8000/product/akun-free-fire-sultan-Uy8jf', 'Lihat Promo', 0, 1, '2026-05-06 17:00:00', '2026-05-11 17:00:00', '2026-05-07 00:52:15', '2026-05-07 00:59:24');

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
('laravel-cache-banners_active', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:1:{i:0;O:17:\"App\\Models\\Banner\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:7:\"banners\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:12:{s:2:\"id\";i:1;s:5:\"title\";s:9:\"Promo UAS\";s:8:\"subtitle\";s:3:\"90%\";s:10:\"image_path\";s:53:\"banners/PrsfXcJ3FXKV0PIot7uHiEOyKqVSpfonknW870MG.webp\";s:8:\"link_url\";s:57:\"http://127.0.0.1:8000/product/akun-free-fire-sultan-Uy8jf\";s:11:\"button_text\";s:11:\"Lihat Promo\";s:5:\"order\";i:0;s:9:\"is_active\";i:1;s:9:\"starts_at\";s:19:\"2026-05-07 00:00:00\";s:7:\"ends_at\";s:19:\"2026-05-12 00:00:00\";s:10:\"created_at\";s:19:\"2026-05-07 07:52:15\";s:10:\"updated_at\";s:19:\"2026-05-07 07:59:24\";}s:11:\"\0*\0original\";a:12:{s:2:\"id\";i:1;s:5:\"title\";s:9:\"Promo UAS\";s:8:\"subtitle\";s:3:\"90%\";s:10:\"image_path\";s:53:\"banners/PrsfXcJ3FXKV0PIot7uHiEOyKqVSpfonknW870MG.webp\";s:8:\"link_url\";s:57:\"http://127.0.0.1:8000/product/akun-free-fire-sultan-Uy8jf\";s:11:\"button_text\";s:11:\"Lihat Promo\";s:5:\"order\";i:0;s:9:\"is_active\";i:1;s:9:\"starts_at\";s:19:\"2026-05-07 00:00:00\";s:7:\"ends_at\";s:19:\"2026-05-12 00:00:00\";s:10:\"created_at\";s:19:\"2026-05-07 07:52:15\";s:10:\"updated_at\";s:19:\"2026-05-07 07:59:24\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:3:{s:9:\"is_active\";s:7:\"boolean\";s:9:\"starts_at\";s:8:\"datetime\";s:7:\"ends_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:9:{i:0;s:5:\"title\";i:1;s:8:\"subtitle\";i:2;s:10:\"image_path\";i:3;s:8:\"link_url\";i:4;s:11:\"button_text\";i:5;s:5:\"order\";i:6;s:9:\"is_active\";i:7;s:9:\"starts_at\";i:8;s:7:\"ends_at\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1778167591),
('laravel-cache-d75959e93b10028ef88d60190ee5757e', 'i:1;', 1778135246),
('laravel-cache-d75959e93b10028ef88d60190ee5757e:timer', 'i:1778135246;', 1778135246),
('laravel-cache-dd988e01179def7acbb3617fa19a5a3a', 'i:1;', 1778162563),
('laravel-cache-dd988e01179def7acbb3617fa19a5a3a:timer', 'i:1778162563;', 1778162563),
('laravel-cache-muhammadakbarputra41@gmail.com|127.0.0.1', 'i:1;', 1778135246),
('laravel-cache-muhammadakbarputra41@gmail.com|127.0.0.1:timer', 'i:1778135246;', 1778135246),
('laravel-cache-web_configs_all', 'a:44:{s:8:\"app_name\";s:10:\"GamerStore\";s:11:\"app_tagline\";s:27:\"Marketplace Akun Terpercaya\";s:15:\"app_description\";s:77:\"Jual beli akun game premium dengan pengiriman otomatis, aman, dan bergaransi.\";s:8:\"app_logo\";N;s:11:\"app_favicon\";N;s:11:\"footer_text\";s:35:\"Marketplace Akun Premium Terpercaya\";s:13:\"primary_color\";s:7:\"#0004d6\";s:15:\"secondary_color\";s:7:\"#00619e\";s:12:\"accent_color\";s:7:\"#e1ff00\";s:8:\"bg_color\";s:7:\"#000000\";s:13:\"card_bg_color\";s:22:\"rgba(255,255,255,0.03)\";s:10:\"text_color\";s:7:\"#ffffff\";s:17:\"show_hero_section\";s:4:\"true\";s:15:\"show_search_bar\";s:4:\"true\";s:20:\"show_category_filter\";s:4:\"true\";s:18:\"show_banner_slider\";s:4:\"true\";s:21:\"show_features_section\";s:4:\"true\";s:15:\"show_flash_sale\";s:5:\"false\";s:10:\"hero_title\";s:27:\"CARI AKUN IMPIANMU\nSEKARANG\";s:13:\"hero_subtitle\";s:91:\"Pengiriman otomatis, aman, dan bergaransi. Dapatkan akun game premium dengan harga terbaik.\";s:17:\"products_per_page\";s:2:\"12\";s:15:\"social_whatsapp\";s:0:\"\";s:16:\"social_instagram\";s:0:\"\";s:13:\"social_tiktok\";s:0:\"\";s:14:\"social_discord\";s:0:\"\";s:14:\"social_youtube\";s:0:\"\";s:10:\"meta_title\";s:40:\"GamerStore - Marketplace Akun Terpercaya\";s:16:\"meta_description\";s:38:\"Jual beli akun game premium terpercaya\";s:13:\"meta_keywords\";s:43:\"jual akun game, marketplace akun, beli akun\";s:19:\"google_analytics_id\";s:0:\"\";s:12:\"payment_mode\";s:11:\"qris_static\";s:12:\"qris_enabled\";s:4:\"true\";s:10:\"qris_image\";s:53:\"settings/og4VM1wAOvIihMRNcjAoZ1nYymu7vCQC6ZWyvMdC.jpg\";s:9:\"qris_name\";s:12:\"QRIS Payment\";s:15:\"cashify_enabled\";s:4:\"true\";s:22:\"cashify_webhook_secret\";s:136:\"cashify_e89e445798c0001412e934b1ee1866d66e7f955189e44807fa5daf8016617431139b50c1393d12d3c165dac53da7124694088fe270013d7e6fd44bef26c36f3b\";s:14:\"footer_tagline\";s:91:\"Nikmati pengalaman pembelian Voucher dan Topup Game otomatis kapan pun di manapun kamu mau.\";s:12:\"footer_phone\";s:13:\"0897-1333-368\";s:12:\"footer_email\";s:21:\"support@pebletpay.com\";s:14:\"footer_address\";s:93:\"Jl. Rancamaya, RT.02/RW.02, Bitung Sari, Kec. Ciawi, Kota Bogor, Jawa Barat 16139, Indonesia.\";s:11:\"app_version\";s:7:\"1.0.382\";s:17:\"footer_col1_title\";s:28:\"Transaksi Tanpa Biaya Admin?\";s:22:\"show_footer_categories\";s:4:\"true\";s:16:\"show_footer_info\";s:4:\"true\";}', 1778167591);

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
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `icon_path` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `icon_path`, `description`, `image_path`, `is_active`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Mobile Legends', 'mobile-legends', 'icons/gp8lDTrkhhcZcr78ZAqUymefyYIaSCNk5NIzWvmd.jpg', NULL, NULL, NULL, 1, 0, '2026-05-06 23:29:33', '2026-05-06 23:29:33'),
(2, 'FREE FIRE', 'free-fire', 'categories/Uev1KIR76iWJD8ChwC1QNuGJyEX0j32GYEu2XclO.jpg', NULL, NULL, 'categories/Uev1KIR76iWJD8ChwC1QNuGJyEX0j32GYEu2XclO.jpg', 1, 1, '2026-05-06 23:43:41', '2026-05-07 01:09:09');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sender_type` enum('user','admin') NOT NULL DEFAULT 'user',
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `message` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `user_id`, `sender_type`, `admin_id`, `message`, `attachment`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 'user', NULL, 'p', NULL, 1, '2026-05-07 01:09:58', '2026-05-07 01:10:08'),
(2, 2, 'admin', 2, 'ya kak', NULL, 1, '2026-05-07 01:10:13', '2026-05-07 01:10:20'),
(3, 2, 'admin', 2, 'ya kak', NULL, 1, '2026-05-07 01:10:15', '2026-05-07 01:10:20'),
(4, 2, 'admin', 2, 'ya kak', NULL, 1, '2026-05-07 01:10:16', '2026-05-07 01:10:20');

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
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `sender_type` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2024_01_01_000001_create_users_table', 1),
(2, '2024_01_01_000002_create_products_table', 1),
(3, '2024_01_01_000003_create_transactions_table', 1),
(4, '2024_05_06_add_icon_path_to_categories', 1),
(5, '2025_08_14_170933_add_two_factor_columns_to_users_table', 1),
(6, '2026_02_05_181959_create_cache_table', 1),
(7, '2026_02_05_225911_create_jobs_table', 1),
(8, '2026_02_05_225912_create_notifications_table', 1),
(9, '2026_02_06_000001_create_vouchers_table', 1),
(10, '2026_02_06_000002_create_mutations_table', 1),
(11, '2026_02_06_000003_create_whatsapp_logs_table', 1),
(12, '2026_02_06_000004_create_vendor_products_table', 1),
(13, '2026_02_06_000005_add_phone_and_balance_to_users', 1),
(14, '2026_02_06_000006_create_api_tokens_table', 1),
(15, '2026_02_06_000007_create_web_configs_and_banners_tables', 1),
(16, '2026_02_06_100000_add_chat_status_to_users_table', 1),
(17, '2026_02_06_100001_add_qris_chat_and_profile_features', 1),
(18, '2026_02_07_000001_add_footer_settings_to_web_configs', 1),
(19, '2026_02_07_000002_update_account_data_table_structure', 1),
(20, '2026_02_07_000003_add_additional_fields_to_transactions', 1);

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
-- Table structure for table `payment_mutations`
--

CREATE TABLE `payment_mutations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `mutation_id` varchar(255) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `sender` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` enum('pending','matched','unmatched') NOT NULL DEFAULT 'pending',
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `mutation_date` datetime NOT NULL,
  `raw_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`raw_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `specifications` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specifications`)),
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `slug`, `description`, `specifications`, `price`, `stock`, `status`, `category_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Akun Mobile Legend Sultan', 'akun-mobile-legend-sultan-XAfsB', 'akun kece', NULL, 1000.00, 1, 'active', 1, '2026-05-06 23:45:46', '2026-05-06 23:45:46', NULL),
(2, 'Akun Free Fire Sultan', 'akun-free-fire-sultan-Uy8jf', 'akun ff old', NULL, 999.93, 1, 'active', 2, '2026-05-06 23:46:42', '2026-05-06 23:46:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `order`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 1, 'products/1/IxPKthIJ31OKyhexXEKDpb06kVVoSf0BoJr3bZEl.jpg', 1, 1, '2026-05-06 23:45:46', '2026-05-06 23:45:46'),
(2, 2, 'products/2/I019MLLS7r7l36cgo8SZgZFAa2g9BlORGB21D5L0.jpg', 1, 1, '2026-05-06 23:46:42', '2026-05-06 23:46:42');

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
('GZW8yYfpIqmh5KiXzb9Voi91tzYkbHIEXyppA16r', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidE5VSEhBeU5DbWN6ajZHZmtoU0JoTDIzaXhrdmhBQW92MnNobmx1dyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi92b3VjaGVycyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4udm91Y2hlcnMuaW5kZXgiO31zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1778153445),
('Yjh5lVplmteSEhq3QCZrsc3xwTz5HQvLytR0Q4Od', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjN6ZVZOTWNObkswc01oRVlLRU1ZYmY2YmNYZmszT1FLWU5iWUhqSiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mb3Jnb3QtcGFzc3dvcmQiO3M6NToicm91dGUiO3M6MTY6InBhc3N3b3JkLnJlcXVlc3QiO319', 1778164380);

-- --------------------------------------------------------

--
-- Table structure for table `sync_logs`
--

CREATE TABLE `sync_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_name` varchar(255) NOT NULL,
  `total_synced` int(11) NOT NULL DEFAULT 0,
  `total_updated` int(11) NOT NULL DEFAULT 0,
  `total_errors` int(11) NOT NULL DEFAULT 0,
  `status` enum('running','completed','failed') NOT NULL DEFAULT 'running',
  `error_message` text DEFAULT NULL,
  `details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_code` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','paid','failed','expired','refunded') NOT NULL DEFAULT 'pending',
  `delivery_status` enum('pending','auto_delivered','manual_processing','completed') NOT NULL DEFAULT 'pending',
  `tripay_reference` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_channel` varchar(255) DEFAULT NULL,
  `fee_merchant` decimal(12,2) NOT NULL DEFAULT 0.00,
  `fee_customer` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_fee` decimal(12,2) NOT NULL DEFAULT 0.00,
  `amount_received` decimal(12,2) DEFAULT NULL,
  `payment_url` text DEFAULT NULL,
  `checkout_url` text DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `confirmed_at` timestamp NULL DEFAULT NULL,
  `confirmed_by` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `voucher_code` varchar(255) DEFAULT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `unique_code` int(11) NOT NULL DEFAULT 0,
  `qris_proof` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `chat_status` enum('open','closed') NOT NULL DEFAULT 'open',
  `chat_closed_at` timestamp NULL DEFAULT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `google_id`, `avatar`, `role`, `chat_status`, `chat_closed_at`, `balance`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@example.com', NULL, '2026-05-06 17:50:15', '$2y$12$jSYMwWhV9X/KAs6DwuH1h.aKSvqDObkJpYa3/zoRqfk5T66Vx4eY.', NULL, NULL, NULL, NULL, NULL, 'user', 'open', NULL, 0.00, 'qsqlfcK9pW', '2026-05-06 17:50:16', '2026-05-06 17:50:16'),
(2, 'bar12', 'muhammadakbarputra40@gmail.com', NULL, NULL, '$2y$12$WRsghZDCd0xmyTo6GZ36h.rBkeuv/lnCKhA4fT9c3OytmErr66jJi', NULL, NULL, NULL, NULL, NULL, 'admin', 'open', NULL, 0.00, NULL, '2026-05-06 23:25:55', '2026-05-06 23:25:55');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_products`
--

CREATE TABLE `vendor_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `vendor_name` varchar(255) NOT NULL,
  `vendor_sku` varchar(255) NOT NULL,
  `vendor_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `vendor_status` varchar(255) NOT NULL DEFAULT 'active',
  `last_synced_at` datetime DEFAULT NULL,
  `vendor_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`vendor_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('balance','discount_fixed','discount_percent') NOT NULL DEFAULT 'balance',
  `amount` decimal(15,2) NOT NULL,
  `min_purchase` decimal(15,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(15,2) DEFAULT NULL,
  `max_usage` int(11) NOT NULL DEFAULT 1,
  `usage_count` int(11) NOT NULL DEFAULT 0,
  `per_user_limit` int(11) NOT NULL DEFAULT 1,
  `valid_from` datetime DEFAULT NULL,
  `valid_until` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `code`, `type`, `amount`, `min_purchase`, `max_discount`, `max_usage`, `usage_count`, `per_user_limit`, `valid_from`, `valid_until`, `is_active`, `description`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '12AK04BAR', 'discount_percent', 90.00, 1.00, 0.00, 10, 0, 1, '2026-05-07 00:00:00', '2026-05-12 00:00:00', 1, NULL, 2, '2026-05-06 23:42:59', '2026-05-06 23:42:59');

-- --------------------------------------------------------

--
-- Table structure for table `voucher_usages`
--

CREATE TABLE `voucher_usages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `voucher_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `web_configs`
--

CREATE TABLE `web_configs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `label` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `web_configs`
--

INSERT INTO `web_configs` (`id`, `key`, `value`, `type`, `group`, `label`, `description`, `order`, `created_at`, `updated_at`) VALUES
(1, 'app_name', 'GamerStore', 'text', 'general', 'Nama Website', NULL, 1, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(2, 'app_tagline', 'Marketplace Akun Terpercaya', 'text', 'general', 'Tagline', NULL, 2, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(3, 'app_description', 'Jual beli akun game premium dengan pengiriman otomatis, aman, dan bergaransi.', 'textarea', 'general', 'Deskripsi Website', NULL, 3, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(4, 'app_logo', NULL, 'image', 'general', 'Logo Website', NULL, 4, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(5, 'app_favicon', NULL, 'image', 'general', 'Favicon', NULL, 5, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(6, 'footer_text', 'Marketplace Akun Premium Terpercaya', 'text', 'general', 'Footer Text', NULL, 6, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(7, 'primary_color', '#0004d6', 'color', 'colors', 'Warna Primary', 'Warna utama tombol, link, dan aksen', 1, '2026-05-06 17:50:11', '2026-05-06 23:39:58'),
(8, 'secondary_color', '#00619e', 'color', 'colors', 'Warna Secondary', 'Warna gradient kedua', 2, '2026-05-06 17:50:11', '2026-05-06 23:39:58'),
(9, 'accent_color', '#e1ff00', 'color', 'colors', 'Warna Accent', 'Warna highlight/badge', 3, '2026-05-06 17:50:11', '2026-05-06 23:39:58'),
(10, 'bg_color', '#000000', 'color', 'colors', 'Background Color', NULL, 4, '2026-05-06 17:50:11', '2026-05-06 23:41:17'),
(11, 'card_bg_color', 'rgba(255,255,255,0.03)', 'text', 'colors', 'Card Background', NULL, 5, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(12, 'text_color', '#ffffff', 'color', 'colors', 'Text Color', NULL, 6, '2026-05-06 17:50:11', '2026-05-06 23:41:17'),
(13, 'show_hero_section', 'true', 'boolean', 'layout', 'Tampilkan Hero Section', NULL, 1, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(14, 'show_search_bar', 'true', 'boolean', 'layout', 'Tampilkan Search Bar', NULL, 2, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(15, 'show_category_filter', 'true', 'boolean', 'layout', 'Tampilkan Category Filter', NULL, 3, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(16, 'show_banner_slider', 'true', 'boolean', 'layout', 'Tampilkan Banner Slider', NULL, 4, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(17, 'show_features_section', 'true', 'boolean', 'layout', 'Tampilkan Features Section', 'Section Pengiriman Instant, Bergaransi, Support 24/7', 5, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(18, 'show_flash_sale', 'false', 'boolean', 'layout', 'Tampilkan Flash Sale', NULL, 6, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(19, 'hero_title', 'CARI AKUN IMPIANMU\nSEKARANG', 'textarea', 'layout', 'Hero Title', NULL, 7, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(20, 'hero_subtitle', 'Pengiriman otomatis, aman, dan bergaransi. Dapatkan akun game premium dengan harga terbaik.', 'textarea', 'layout', 'Hero Subtitle', NULL, 8, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(21, 'products_per_page', '12', 'number', 'layout', 'Produk Per Halaman', NULL, 9, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(22, 'social_whatsapp', '', 'text', 'social', 'WhatsApp Number', NULL, 1, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(23, 'social_instagram', '', 'text', 'social', 'Instagram', NULL, 2, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(24, 'social_tiktok', '', 'text', 'social', 'TikTok', NULL, 3, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(25, 'social_discord', '', 'text', 'social', 'Discord Server', NULL, 4, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(26, 'social_youtube', '', 'text', 'social', 'YouTube', NULL, 5, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(27, 'meta_title', 'GamerStore - Marketplace Akun Terpercaya', 'text', 'seo', 'Meta Title', NULL, 1, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(28, 'meta_description', 'Jual beli akun game premium terpercaya', 'textarea', 'seo', 'Meta Description', NULL, 2, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(29, 'meta_keywords', 'jual akun game, marketplace akun, beli akun', 'text', 'seo', 'Meta Keywords', NULL, 3, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(30, 'google_analytics_id', '', 'text', 'seo', 'Google Analytics ID', NULL, 4, '2026-05-06 17:50:11', '2026-05-06 17:50:11'),
(31, 'payment_mode', 'qris_static', 'select', 'payment', 'Mode Pembayaran', 'Pilih qris_static untuk QRIS manual, atau tripay untuk payment gateway', 1, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(32, 'qris_enabled', 'true', 'boolean', 'payment', 'Aktifkan QRIS Statis', 'Aktifkan/nonaktifkan pembayaran QRIS statis', 2, '2026-05-06 17:50:12', '2026-05-07 07:26:30'),
(33, 'qris_image', 'settings/og4VM1wAOvIihMRNcjAoZ1nYymu7vCQC6ZWyvMdC.jpg', 'image', 'payment', 'Gambar QR Code QRIS', 'Upload gambar QR code QRIS untuk ditampilkan ke pembeli', 3, '2026-05-06 17:50:12', '2026-05-07 07:26:30'),
(34, 'qris_name', 'QRIS Payment', 'text', 'payment', 'Nama Penerima QRIS', 'Nama yang muncul di halaman checkout (contoh: Toko Game Store)', 4, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(35, 'cashify_enabled', 'true', 'boolean', 'payment', 'Auto-confirm via Cashify', 'Otomatis konfirmasi pembayaran melalui webhook Cashify', 5, '2026-05-06 17:50:12', '2026-05-07 07:26:30'),
(36, 'cashify_webhook_secret', 'cashify_e89e445798c0001412e934b1ee1866d66e7f955189e44807fa5daf8016617431139b50c1393d12d3c165dac53da7124694088fe270013d7e6fd44bef26c36f3b', 'text', 'payment', 'Cashify Webhook Secret', 'Secret key untuk verifikasi webhook Cashify', 6, '2026-05-06 17:50:12', '2026-05-07 07:26:30'),
(37, 'footer_tagline', 'Nikmati pengalaman pembelian Voucher dan Topup Game otomatis kapan pun di manapun kamu mau.', 'textarea', 'footer', 'Footer Tagline', 'Deskripsi singkat di bawah logo footer', 1, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(38, 'footer_phone', '0897-1333-368', 'text', 'footer', 'Nomor Telepon', 'Ditampilkan di footer bagian kontak', 2, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(39, 'footer_email', 'support@pebletpay.com', 'text', 'footer', 'Email', 'Email kontak footer', 3, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(40, 'footer_address', 'Jl. Rancamaya, RT.02/RW.02, Bitung Sari, Kec. Ciawi, Kota Bogor, Jawa Barat 16139, Indonesia.', 'textarea', 'footer', 'Alamat', 'Alamat ditampilkan di footer', 4, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(41, 'app_version', '1.0.382', 'text', 'footer', 'Versi Aplikasi', 'Ditampilkan di footer', 5, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(42, 'footer_col1_title', 'Transaksi Tanpa Biaya Admin?', 'text', 'footer', 'Judul Kolom 1', 'Judul di atas logo footer', 6, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(43, 'show_footer_categories', 'true', 'boolean', 'footer', 'Tampilkan Kategori di Footer', 'Tampilkan daftar kategori di footer', 7, '2026-05-06 17:50:12', '2026-05-06 17:50:12'),
(44, 'show_footer_info', 'true', 'boolean', 'footer', 'Tampilkan Info di Footer', 'Tampilkan Ketentuan Layanan, Kebijakan, FAQ', 8, '2026-05-06 17:50:12', '2026-05-06 17:50:12');

-- --------------------------------------------------------

--
-- Table structure for table `whatsapp_logs`
--

CREATE TABLE `whatsapp_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','sent','failed') NOT NULL DEFAULT 'pending',
  `provider` varchar(255) NOT NULL DEFAULT 'fonnte',
  `reference_type` varchar(255) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `response_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`response_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account_data`
--
ALTER TABLE `account_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `account_data_product_id_foreign` (`product_id`),
  ADD KEY `account_data_transaction_id_foreign` (`transaction_id`);

--
-- Indexes for table `api_tokens`
--
ALTER TABLE `api_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `api_tokens_token_unique` (`token`),
  ADD KEY `api_tokens_user_id_foreign` (`user_id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chats_user_id_foreign` (`user_id`),
  ADD KEY `chats_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_transaction_id_foreign` (`transaction_id`),
  ADD KEY `messages_user_id_foreign` (`user_id`);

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
-- Indexes for table `payment_mutations`
--
ALTER TABLE `payment_mutations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_mutations_mutation_id_unique` (`mutation_id`),
  ADD KEY `payment_mutations_transaction_id_foreign` (`transaction_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sync_logs`
--
ALTER TABLE `sync_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_transaction_code_unique` (`transaction_code`),
  ADD UNIQUE KEY `transactions_tripay_reference_unique` (`tripay_reference`),
  ADD KEY `transactions_user_id_foreign` (`user_id`),
  ADD KEY `transactions_product_id_foreign` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`);

--
-- Indexes for table `vendor_products`
--
ALTER TABLE `vendor_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_products_product_id_vendor_name_unique` (`product_id`,`vendor_name`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vouchers_code_unique` (`code`),
  ADD KEY `vouchers_created_by_foreign` (`created_by`);

--
-- Indexes for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voucher_usages_voucher_id_foreign` (`voucher_id`),
  ADD KEY `voucher_usages_user_id_foreign` (`user_id`),
  ADD KEY `voucher_usages_transaction_id_foreign` (`transaction_id`);

--
-- Indexes for table `web_configs`
--
ALTER TABLE `web_configs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `web_configs_key_unique` (`key`);

--
-- Indexes for table `whatsapp_logs`
--
ALTER TABLE `whatsapp_logs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account_data`
--
ALTER TABLE `account_data`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `api_tokens`
--
ALTER TABLE `api_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `payment_mutations`
--
ALTER TABLE `payment_mutations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sync_logs`
--
ALTER TABLE `sync_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vendor_products`
--
ALTER TABLE `vendor_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `web_configs`
--
ALTER TABLE `web_configs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `whatsapp_logs`
--
ALTER TABLE `whatsapp_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `account_data`
--
ALTER TABLE `account_data`
  ADD CONSTRAINT `account_data_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `account_data_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `api_tokens`
--
ALTER TABLE `api_tokens`
  ADD CONSTRAINT `api_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `chats_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `chats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_mutations`
--
ALTER TABLE `payment_mutations`
  ADD CONSTRAINT `payment_mutations_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vendor_products`
--
ALTER TABLE `vendor_products`
  ADD CONSTRAINT `vendor_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD CONSTRAINT `vouchers_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `voucher_usages`
--
ALTER TABLE `voucher_usages`
  ADD CONSTRAINT `voucher_usages_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `voucher_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voucher_usages_voucher_id_foreign` FOREIGN KEY (`voucher_id`) REFERENCES `vouchers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
