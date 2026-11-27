-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 06:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ggl_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role_id`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'GGL Super Admin', 'admin@gglproducts.com', '$2y$12$OXOmKga5DPi287ZFTX7NBuTX.RXDx/RgvvGcUUogoNnzbh6ZA6nUm', 1, 'active', NULL, '2026-11-26 09:58:57', '2026-11-26 10:18:06');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_reset_tokens`
--

CREATE TABLE `admin_password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` text DEFAULT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `mobile_image_path` varchar(255) DEFAULT NULL,
  `button_text` varchar(255) NOT NULL DEFAULT 'Explore Collection',
  `button_link` varchar(255) NOT NULL DEFAULT '/products',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `badge_text`, `image_path`, `mobile_image_path`, `button_text`, `button_link`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Pure Nilgiri Harvests & Aroma Teas', 'Handcrafted whole green leaves, aromatic fruit blends, and rich luxury CTC infusions directly from high-elevation estates.', '100% Organically Grown', NULL, NULL, 'Explore Tea Ranges', '/category/tea', 1, 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(2, 'Traditional Wood-Pressed Pure Oils', 'Slowly extracted in traditional wooden Vaagai chekku at room temperature. Zero chemical bleaching or heat degradation.', 'Wood-Pressed Tradition', NULL, NULL, 'Shop Pure Oils', '/category/wood-pressed-oils', 2, 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(3, 'Raw Forest Honey & Indigenous Ghee', 'Unpasteurized wildflower honey and cultured A2 country butter ghee packed with natural enzymes and aroma.', 'Farm to Table', NULL, NULL, 'Taste the Purity', '/category/honey-ghee-nattusarkarai', 3, 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00');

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
('setting_address', 's:67:\"63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001\";', 1795848174),
('setting_email', 's:30:\"sreekarkuvelagencies@gmail.com\";', 1795848174),
('setting_fssai_licence', 's:14:\"12423008000456\";', 1795843913),
('setting_gstin', 's:15:\"33FWSPS1961M1ZN\";', 1795843913),
('setting_logo_dark', 's:31:\"images/brand/ggl-logo-dark.jpeg\";', 1795843913),
('setting_logo_light', 's:32:\"images/brand/ggl-logo-light.jpeg\";', 1795843913),
('setting_owner_name', 's:5:\"Subha\";', 1795848174),
('setting_phone_1', 's:10:\"8089881225\";', 1795848174),
('setting_phone_2', 's:10:\"8189828844\";', 1795848174),
('setting_promo_video_title', 's:45:\"The Journey of Pure Leaves & Traditional Oils\";', 1795843946),
('setting_promo_video_url', 's:41:\"https://www.youtube.com/embed/ScMzIvxBSi4\";', 1795843946),
('setting_seo_home_description', 's:123:\"Golden Green Leaf (GGL™) - Premium, pure, wood-pressed oils, single-origin teas, filter coffee, honey, and natural foods.\";', 1795843913),
('setting_seo_home_title', 's:43:\"Golden Green Leaf - Luxury Nature Delivered\";', 1795843913),
('setting_seo_keywords', 's:94:\"Golden Green Leaf, GGL, pure honey, cold pressed oils, organic tea, natural foods, Pudukkottai\";', 1795843913),
('setting_support_email', 's:23:\"support@gglproducts.com\";', 1795848174),
('storefront_categories_showcase', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:10:{i:0;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:1;s:9:\"parent_id\";N;s:4:\"name\";s:3:\"Tea\";s:4:\"slug\";s:3:\"tea\";s:11:\"description\";s:98:\"Estate-grown hill teas, pure CTC blends, single-origin green leaves, and fragrant fruit infusions.\";s:5:\"image\";s:25:\"images/categories/tea.svg\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:1;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:1;s:9:\"parent_id\";N;s:4:\"name\";s:3:\"Tea\";s:4:\"slug\";s:3:\"tea\";s:11:\"description\";s:98:\"Estate-grown hill teas, pure CTC blends, single-origin green leaves, and fragrant fruit infusions.\";s:5:\"image\";s:25:\"images/categories/tea.svg\";s:10:\"sort_order\";i:1;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:9;s:9:\"parent_id\";N;s:4:\"name\";s:16:\"Flower Infusions\";s:4:\"slug\";s:16:\"flower-infusions\";s:11:\"description\";s:92:\"Gentle floral tisanes including wild blue pea, sun-dried hibiscus, and aromatic rose petals.\";s:5:\"image\";s:38:\"images/categories/flower-infusions.svg\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:9;s:9:\"parent_id\";N;s:4:\"name\";s:16:\"Flower Infusions\";s:4:\"slug\";s:16:\"flower-infusions\";s:11:\"description\";s:92:\"Gentle floral tisanes including wild blue pea, sun-dried hibiscus, and aromatic rose petals.\";s:5:\"image\";s:38:\"images/categories/flower-infusions.svg\";s:10:\"sort_order\";i:2;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:10;s:9:\"parent_id\";N;s:4:\"name\";s:6:\"Coffee\";s:4:\"slug\";s:6:\"coffee\";s:11:\"description\";s:88:\"Authentic South Indian chicory-roasted degree filter coffees and artisanal roast blends.\";s:5:\"image\";s:28:\"images/categories/coffee.svg\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:0;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:10;s:9:\"parent_id\";N;s:4:\"name\";s:6:\"Coffee\";s:4:\"slug\";s:6:\"coffee\";s:11:\"description\";s:88:\"Authentic South Indian chicory-roasted degree filter coffees and artisanal roast blends.\";s:5:\"image\";s:28:\"images/categories/coffee.svg\";s:10:\"sort_order\";i:3;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:13;s:9:\"parent_id\";N;s:4:\"name\";s:10:\"Chocolates\";s:4:\"slug\";s:10:\"chocolates\";s:11:\"description\";s:69:\"Handcrafted dark and botanical origin chocolates sweetened naturally.\";s:5:\"image\";s:32:\"images/categories/chocolates.svg\";s:10:\"sort_order\";i:4;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:1;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:13;s:9:\"parent_id\";N;s:4:\"name\";s:10:\"Chocolates\";s:4:\"slug\";s:10:\"chocolates\";s:11:\"description\";s:69:\"Handcrafted dark and botanical origin chocolates sweetened naturally.\";s:5:\"image\";s:32:\"images/categories/chocolates.svg\";s:10:\"sort_order\";i:4;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:14;s:9:\"parent_id\";N;s:4:\"name\";s:17:\"Wood-pressed Oils\";s:4:\"slug\";s:17:\"wood-pressed-oils\";s:11:\"description\";s:97:\"Traditional cold Vaagai marachekku oils. Unrefined, chemical-free, and rich in natural nutrients.\";s:5:\"image\";s:39:\"images/categories/wood-pressed-oils.svg\";s:10:\"sort_order\";i:5;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:5;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:14;s:9:\"parent_id\";N;s:4:\"name\";s:17:\"Wood-pressed Oils\";s:4:\"slug\";s:17:\"wood-pressed-oils\";s:11:\"description\";s:97:\"Traditional cold Vaagai marachekku oils. Unrefined, chemical-free, and rich in natural nutrients.\";s:5:\"image\";s:39:\"images/categories/wood-pressed-oils.svg\";s:10:\"sort_order\";i:5;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:5;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:15;s:9:\"parent_id\";N;s:4:\"name\";s:13:\"Aval / Flakes\";s:4:\"slug\";s:11:\"aval-flakes\";s:11:\"description\";s:94:\"Nutritious flattened flakes prepared from native red rice, barnyard millets, and whole pulses.\";s:5:\"image\";s:33:\"images/categories/aval-flakes.svg\";s:10:\"sort_order\";i:6;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:0;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:15;s:9:\"parent_id\";N;s:4:\"name\";s:13:\"Aval / Flakes\";s:4:\"slug\";s:11:\"aval-flakes\";s:11:\"description\";s:94:\"Nutritious flattened flakes prepared from native red rice, barnyard millets, and whole pulses.\";s:5:\"image\";s:33:\"images/categories/aval-flakes.svg\";s:10:\"sort_order\";i:6;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:0;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:20;s:9:\"parent_id\";N;s:4:\"name\";s:5:\"Seeds\";s:4:\"slug\";s:5:\"seeds\";s:11:\"description\";s:84:\"Cleaned, raw and roasted edible seeds packed with vital minerals and plant proteins.\";s:5:\"image\";s:27:\"images/categories/seeds.svg\";s:10:\"sort_order\";i:7;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:20;s:9:\"parent_id\";N;s:4:\"name\";s:5:\"Seeds\";s:4:\"slug\";s:5:\"seeds\";s:11:\"description\";s:84:\"Cleaned, raw and roasted edible seeds packed with vital minerals and plant proteins.\";s:5:\"image\";s:27:\"images/categories/seeds.svg\";s:10:\"sort_order\";i:7;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:21;s:9:\"parent_id\";N;s:4:\"name\";s:20:\"Dry Fruits & Raisins\";s:4:\"slug\";s:18:\"dry-fruits-raisins\";s:11:\"description\";s:79:\"Premium sun-dried raisins, cashews, almonds, and wholesome mountain dry fruits.\";s:5:\"image\";s:32:\"images/categories/dry-fruits.svg\";s:10:\"sort_order\";i:8;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:21;s:9:\"parent_id\";N;s:4:\"name\";s:20:\"Dry Fruits & Raisins\";s:4:\"slug\";s:18:\"dry-fruits-raisins\";s:11:\"description\";s:79:\"Premium sun-dried raisins, cashews, almonds, and wholesome mountain dry fruits.\";s:5:\"image\";s:32:\"images/categories/dry-fruits.svg\";s:10:\"sort_order\";i:8;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:22;s:9:\"parent_id\";N;s:4:\"name\";s:28:\"Honey / Ghee / Nattusarkarai\";s:4:\"slug\";s:24:\"honey-ghee-nattusarkarai\";s:11:\"description\";s:91:\"Wild forest honey, Vedic bilona cow ghee, and unrefined country cane sugar (nattusarkarai).\";s:5:\"image\";s:32:\"images/categories/honey-ghee.svg\";s:10:\"sort_order\";i:9;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:3;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:22;s:9:\"parent_id\";N;s:4:\"name\";s:28:\"Honey / Ghee / Nattusarkarai\";s:4:\"slug\";s:24:\"honey-ghee-nattusarkarai\";s:11:\"description\";s:91:\"Wild forest honey, Vedic bilona cow ghee, and unrefined country cane sugar (nattusarkarai).\";s:5:\"image\";s:32:\"images/categories/honey-ghee.svg\";s:10:\"sort_order\";i:9;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:3;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:9;O:26:\"App\\Models\\Shared\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:11:{s:2:\"id\";i:23;s:9:\"parent_id\";N;s:4:\"name\";s:15:\"Herbal Products\";s:4:\"slug\";s:15:\"herbal-products\";s:11:\"description\";s:85:\"Traditional Siddha and Ayurvedic botanical powders, herbal teas, and wellness blends.\";s:5:\"image\";s:37:\"images/categories/herbal-products.svg\";s:10:\"sort_order\";i:10;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:11:\"\0*\0original\";a:11:{s:2:\"id\";i:23;s:9:\"parent_id\";N;s:4:\"name\";s:15:\"Herbal Products\";s:4:\"slug\";s:15:\"herbal-products\";s:11:\"description\";s:85:\"Traditional Siddha and Ayurvedic botanical powders, herbal teas, and wellness blends.\";s:5:\"image\";s:37:\"images/categories/herbal-products.svg\";s:10:\"sort_order\";i:10;s:9:\"is_active\";i:1;s:10:\"created_at\";s:19:\"2026-11-26 15:48:06\";s:10:\"updated_at\";s:19:\"2026-11-26 15:48:06\";s:14:\"products_count\";i:2;}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:9:\"is_active\";s:7:\"boolean\";s:10:\"sort_order\";s:7:\"integer\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:7:{i:0;s:9:\"parent_id\";i:1;s:4:\"name\";i:2;s:4:\"slug\";i:3;s:11:\"description\";i:4;s:5:\"image\";i:5;s:10:\"sort_order\";i:6;s:9:\"is_active\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1795765319);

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `session_id`, `coupon_id`, `created_at`, `updated_at`) VALUES
(1, NULL, 'eyq7yc57jrHGASVYEjjdM8lQi98Xf7O9S1pr1NqZ', NULL, '2026-11-26 10:53:56', '2026-11-26 10:53:56'),
(2, NULL, 'ci67qVf8qDkvWuHPnnDlvPO4FaxnRsROmwHJGSGS', NULL, '2026-11-26 10:56:22', '2026-11-26 10:56:22'),
(3, NULL, 'F4P7vAIKRCTHrv9qCQcd40zJ2HCrUskfhoyo3iop', NULL, '2026-11-26 11:10:46', '2026-11-26 11:10:46'),
(4, NULL, 'drTIpR5f6HmZ5PFUexriDuMKsTSijaANLF7I6s4c', NULL, '2026-11-26 11:44:27', '2026-11-26 11:44:27'),
(5, NULL, 'lhsHXcHXFWbpsj7zVCQsKLczHuGI0FFt6EfAVJZC', NULL, '2026-11-26 23:40:33', '2026-11-26 23:40:33'),
(6, NULL, 'UtRWiqDkI1dudbjF8KMfltllX0EW4Hwyo6nK0fH7', NULL, '2026-11-26 23:44:39', '2026-11-26 23:44:39');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variant_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `variant_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 6, 27, 58, 1, '2026-11-27 00:02:16', '2026-11-27 00:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Tea', 'tea', 'Estate-grown hill teas, pure CTC blends, single-origin green leaves, and fragrant fruit infusions.', 'images/categories/tea.svg', 1, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(2, 1, 'CTC Leaf', 'tea-ctc-leaf', NULL, NULL, 1, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(3, 1, 'Green Leaf', 'tea-green-leaf', NULL, NULL, 2, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(4, 1, 'Black Leaf', 'tea-black-leaf', NULL, NULL, 3, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(5, 1, 'Flavour Tea', 'tea-flavour-tea', NULL, NULL, 4, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(6, 1, 'Luxury Tea', 'tea-luxury-tea', NULL, NULL, 5, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(7, 1, 'Aroma Tea', 'tea-aroma-tea', NULL, NULL, 6, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(8, 1, 'Fruit Tea', 'tea-fruit-tea', NULL, NULL, 7, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(9, NULL, 'Flower Infusions', 'flower-infusions', 'Gentle floral tisanes including wild blue pea, sun-dried hibiscus, and aromatic rose petals.', 'images/categories/flower-infusions.svg', 2, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(10, NULL, 'Coffee', 'coffee', 'Authentic South Indian chicory-roasted degree filter coffees and artisanal roast blends.', 'images/categories/coffee.svg', 3, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(11, 10, 'Filter Coffee', 'coffee-filter-coffee', NULL, NULL, 1, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(12, 10, 'Flavour Coffee', 'coffee-flavour-coffee', NULL, NULL, 2, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(13, NULL, 'Chocolates', 'chocolates', 'Handcrafted dark and botanical origin chocolates sweetened naturally.', 'images/categories/chocolates.svg', 4, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(14, NULL, 'Wood-pressed Oils', 'wood-pressed-oils', 'Traditional cold Vaagai marachekku oils. Unrefined, chemical-free, and rich in natural nutrients.', 'images/categories/wood-pressed-oils.svg', 5, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(15, NULL, 'Aval / Flakes', 'aval-flakes', 'Nutritious flattened flakes prepared from native red rice, barnyard millets, and whole pulses.', 'images/categories/aval-flakes.svg', 6, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(16, 15, 'Rice Flakes', 'aval-flakes-rice-flakes', NULL, NULL, 1, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(17, 15, 'Millet Flakes', 'aval-flakes-millet-flakes', NULL, NULL, 2, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(18, 15, 'Pulses Flakes', 'aval-flakes-pulses-flakes', NULL, NULL, 3, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(19, 15, 'Grain Flakes', 'aval-flakes-grain-flakes', NULL, NULL, 4, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(20, NULL, 'Seeds', 'seeds', 'Cleaned, raw and roasted edible seeds packed with vital minerals and plant proteins.', 'images/categories/seeds.svg', 7, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(21, NULL, 'Dry Fruits & Raisins', 'dry-fruits-raisins', 'Premium sun-dried raisins, cashews, almonds, and wholesome mountain dry fruits.', 'images/categories/dry-fruits.svg', 8, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(22, NULL, 'Honey / Ghee / Nattusarkarai', 'honey-ghee-nattusarkarai', 'Wild forest honey, Vedic bilona cow ghee, and unrefined country cane sugar (nattusarkarai).', 'images/categories/honey-ghee.svg', 9, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(23, NULL, 'Herbal Products', 'herbal-products', 'Traditional Siddha and Ayurvedic botanical powders, herbal teas, and wellness blends.', 'images/categories/herbal-products.svg', 10, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` enum('percentage','flat') NOT NULL DEFAULT 'percentage',
  `value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `starts_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `coupons`
--

INSERT INTO `coupons` (`id`, `code`, `type`, `value`, `min_order_value`, `max_discount`, `starts_at`, `expires_at`, `usage_limit`, `used_count`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WELCOME10', 'percentage', 10.00, 499.00, 150.00, '2026-11-25 10:30:14', '2027-05-26 10:30:14', 500, 0, 1, '2026-11-26 10:30:15', '2026-11-26 10:30:15'),
(2, 'GGLFLAT100', 'flat', 100.00, 999.00, NULL, '2026-11-25 10:30:14', '2027-05-26 10:30:14', 200, 0, 1, '2026-11-26 10:30:15', '2026-11-26 10:30:15'),
(3, 'FESTIVE20', 'percentage', 20.00, 1499.00, 400.00, '2026-11-25 10:30:14', '2027-02-26 10:30:14', 100, 0, 1, '2026-11-26 10:30:15', '2026-11-26 10:30:15');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2026_11_26_000001_create_roles_and_admins_tables', 1),
(5, '2026_11_26_000002_create_catalog_tables', 2),
(6, '2026_11_26_000003_create_cart_order_payment_tables', 3),
(7, '2026_11_26_000004_create_content_and_seo_tables', 4),
(8, '2026_11_27_000001_create_wishlists_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_guest` tinyint(1) NOT NULL DEFAULT 0,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `shipping_address_line1` varchar(255) NOT NULL,
  `shipping_address_line2` varchar(255) DEFAULT NULL,
  `shipping_city` varchar(255) NOT NULL,
  `shipping_state` varchar(255) NOT NULL,
  `shipping_pincode` varchar(10) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `coupon_code` varchar(255) DEFAULT NULL,
  `coupon_discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('Confirmed','Packed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Confirmed',
  `courier_name` varchar(255) DEFAULT NULL,
  `tracking_number` varchar(255) DEFAULT NULL,
  `tracking_url` varchar(255) DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `variant_label` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_status_histories`
--

CREATE TABLE `order_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `comment` text DEFAULT NULL,
  `changed_by_admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `meta_title`, `meta_description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'About Us', 'about-us', '<h2>Welcome to Golden Green Leaf (GGL&trade;)</h2><p>Golden Green Leaf is a premium natural food brand operated by <strong>Sree Karkuvel Agencies</strong>, under the proprietary leadership of <strong>Subha</strong> in Pudukkottai, Tamil Nadu.</p><p>We specialize in sourcing and processing unadulterated, wholesome food staples directly from certified agricultural growers. Our mission is to restore traditional purity to Indian dining tables by avoiding harmful synthetic preservatives, mineral oils, chemical refining, and artificial essences.</p><h3>Our Purity Commitment</h3><ul><li><strong>Traditional Wood-Pressed Chekku Oils:</strong> Groundnut, sesame, and coconut crushed slowly at cold temperatures.</li><li><strong>Nilgiri Mountain Teas:</strong> CTC, whole green leaf, aroma blends, and antioxidant-rich herbal infusions.</li><li><strong>Pure Forest Wild Honey & Ghee:</strong> Sourced ethically without heat pasteurization.</li><li><strong>Traditional Millets & Flakes (Aval):</strong> Nutrient-dense red rice, pulses, and grain flakes.</li></ul><p>Our registered facility is situated at 63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001. GSTIN: 33FWSPS1961M1ZN.</p>', 'About Us | Golden Green Leaf (GGL™) Pudukkottai', 'Discover the story of Golden Green Leaf and Sree Karkuvel Agencies, bringing pure natural products from Tamil Nadu farms.', 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(2, 'Privacy Policy', 'privacy-policy', '<h2>Privacy Policy</h2><p>At Golden Green Leaf (GGL&trade;), operated by Sree Karkuvel Agencies, we respect your privacy and are committed to protecting any personal identifiable information you share with us.</p><h3>Information We Collect</h3><p>When you purchase or register on our website, we collect your name, shipping address, mobile phone number, and email address to process orders and provide SMS delivery updates.</p><h3>Payment Security</h3><p>We do not store credit card or debit card numbers on our servers. All transactions are securely encrypted and processed directly by our PCI-DSS compliant payment partner, Razorpay.</p><h3>Contact Us</h3><p>For any privacy concerns, reach our data grievance officer at support@gglproducts.com or sreekarkuvelagencies@gmail.com.</p>', 'Privacy Policy | Golden Green Leaf', 'Our commitment to safeguarding your personal data, order records, and payment credentials.', 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(3, 'Terms & Conditions', 'terms-and-conditions', '<h2>Terms and Conditions of Sale</h2><p>By accessing or ordering from Golden Green Leaf (GGL&trade;), you agree to be bound by the following terms and conditions:</p><h3>Pricing & Maximum Retail Price (MRP)</h3><p>All prices displayed in our storefront are in Indian Rupees (INR) and represent the Maximum Retail Price (MRP) inclusive of applicable goods and services taxes (GST). We never display wholesale or distributor tariffs.</p><h3>Order Acceptance</h3><p>We reserve the right to refuse or cancel orders due to sudden harvest unavailability, pricing typographical errors, or delivery restrictions to specific PIN codes.</p><h3>Jurisdiction</h3><p>Any disputes arising from purchases shall be subject to the exclusive jurisdiction of the competent courts in Pudukkottai, Tamil Nadu.</p>', 'Terms & Conditions | Golden Green Leaf', 'Read our terms of service, customer ordering rules, and pricing policies.', 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(4, 'Shipping & Return Policy', 'shipping-and-returns', '<h2>Shipping & Return Policy</h2><h3>Packaging & Dispatch Standards</h3><p>All oils, teas, honey, and dry fruits are packed in food-grade, leak-proof materials and dispatched within 24 to 48 hours of order confirmation from our Pudukkottai depot.</p><h3>Delivery Timeline</h3><ul><li><strong>Tamil Nadu & South India:</strong> 2 to 4 business days.</li><li><strong>Rest of India:</strong> 4 to 7 business days via professional courier networks.</li></ul><h3>Damages & Replacements</h3><p>If your package arrives visibly damaged or tampered with, please take photos and notify us within 48 hours of delivery at <strong>support@gglproducts.com</strong> or call <strong>8089881225</strong>. We will arrange a free replacement promptly.</p>', 'Shipping & Return Policy | Golden Green Leaf', 'Details on our express courier dispatch, packaging standards, and return guidelines.', 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00');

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
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `payment_gateway` varchar(255) NOT NULL DEFAULT 'razorpay',
  `transaction_id` varchar(255) DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'INR',
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `ingredients` text DEFAULT NULL,
  `shelf_life` varchar(255) DEFAULT NULL,
  `hsn_code` varchar(255) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `is_best_seller` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `description`, `ingredients`, `shelf_life`, `hsn_code`, `mrp`, `sku`, `is_featured`, `is_new`, `is_best_seller`, `status`, `meta_title`, `meta_description`, `meta_keywords`, `created_at`, `updated_at`) VALUES
(1, 14, 'Traditional Wood-Pressed Groundnut Oil', 'traditional-wood-pressed-groundnut-oil', 'Cold-pressed in traditional Vaagai wooden chekku using superior Saurashtra groundnuts. Rich aroma and heart-healthy.', 'Our Traditional Wood-Pressed Groundnut Oil is extracted through ancestral Vaagai marachekku cold pressing at controlled low temperatures. Unrefined, unbleached, and 100% free from chemical preservatives or argemone contamination. Retains natural antioxidants, squalene, and vitamin E.', '100% Pure First-Grade Groundnut Seeds (Arachis hypogaea).', '9 Months from packaging', '15089091', 380.00, 'GGL-XVNFCB', 1, 0, 1, 'active', 'Traditional Wood-Pressed Groundnut Oil | Golden Green Leaf', 'Cold-pressed in traditional Vaagai wooden chekku using superior Saurashtra groundnuts. Rich aroma and heart-healthy.', 'pure, natural, Wood-pressed Oils, Traditional Wood-Pressed Groundnut Oil, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(2, 14, 'Traditional Cold-Pressed Sesame (Gingelly) Oil', 'traditional-cold-pressed-sesame-gingelly-oil', 'Cold-crushed with pure natural palm jaggery (karupatti) in wooden mortise for signature depth and traditional wellness.', 'Handcrafted using selected black sesame seeds seasoned with traditional palm jaggery in traditional wooden churns. Excellent for traditional South Indian culinary dishes, oil pulling (gandusha), and therapeutic body massages.', 'Cleaned Black Sesame Seeds (90%), Traditional Palm Jaggery (10%).', '12 Months', '15155091', 450.00, 'GGL-A68BGW', 1, 0, 1, 'active', 'Traditional Cold-Pressed Sesame (Gingelly) Oil | Golden Green Leaf', 'Cold-crushed with pure natural palm jaggery (karupatti) in wooden mortise for signature depth and traditional wellness.', 'pure, natural, Wood-pressed Oils, Traditional Cold-Pressed Sesame (Gingelly) Oil, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(3, 14, 'Virgin Wood-Pressed Coconut Oil', 'virgin-wood-pressed-coconut-oil', 'Sun-dried native Pollachi copra churned slowly. Water-clear, raw aroma, rich in lauric acid.', 'Cold wood-pressed from naturally sun-dried coconut copra from lush Pollachi plantations. Pure, unheated, free from sulphur smoking. Ideal for deep hair nourishment, infant skin massage, and South Indian delicacies.', '100% Naturally Sun-Dried Coconut Copra.', '12 Months', '15131900', 340.00, 'GGL-8IO6P7', 0, 1, 0, 'active', 'Virgin Wood-Pressed Coconut Oil | Golden Green Leaf', 'Sun-dried native Pollachi copra churned slowly. Water-clear, raw aroma, rich in lauric acid.', 'pure, natural, Wood-pressed Oils, Virgin Wood-Pressed Coconut Oil, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(4, 14, 'Wood-Pressed Black Mustard Oil', 'wood-pressed-black-mustard-oil', 'Cold extracted pungent mustard oil rich in omega-3 and allyl isothiocyanate.', 'Authentic cold-pressed pungent mustard oil crushed in wooden mills without chemical solvents. Features high smoke point and distinctive natural pungency.', '100% Native Black Mustard Seeds.', '9 Months', '15149100', 280.00, 'GGL-DXCOKN', 0, 0, 0, 'active', 'Wood-Pressed Black Mustard Oil | Golden Green Leaf', 'Cold extracted pungent mustard oil rich in omega-3 and allyl isothiocyanate.', 'pure, natural, Wood-pressed Oils, Wood-Pressed Black Mustard Oil, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(5, 2, 'Nilgiri Royal CTC Leaf Tea', 'nilgiri-royal-ctc-leaf-tea', 'Strong, aromatic CTC granules picked from high elevation Nilgiri slopes. Golden liquor with deep malt.', 'Specially curated from misty high-altitude Nilgiri tea estates. Yields a brisk, full-bodied amber cup that blends effortlessly with hot milk. The perfect morning cup.', '100% Pure Nilgiri CTC Black Tea Granules.', '18 Months', '09023020', 260.00, 'GGL-IFL3BM', 1, 0, 1, 'active', 'Nilgiri Royal CTC Leaf Tea | Golden Green Leaf', 'Strong, aromatic CTC granules picked from high elevation Nilgiri slopes. Golden liquor with deep malt.', 'pure, natural, CTC Leaf, Nilgiri Royal CTC Leaf Tea, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(6, 3, 'High Mountain Whole Leaf Green Tea', 'high-mountain-whole-leaf-green-tea', 'Handpicked two-leaves-and-a-bud green tea. Delicately steamed with sweet vegetal notes and catechins.', 'Non-fermented whole leaf green tea harvested at 6,500 feet elevation. Loaded with EGCG antioxidants and polyphenols. Crisp, clean palate with lingering sweetness.', '100% Whole Green Tea Leaves (Camellia sinensis).', '12 Months', '09021020', 320.00, 'GGL-Q8AYPY', 1, 1, 0, 'active', 'High Mountain Whole Leaf Green Tea | Golden Green Leaf', 'Handpicked two-leaves-and-a-bud green tea. Delicately steamed with sweet vegetal notes and catechins.', 'pure, natural, Green Leaf, High Mountain Whole Leaf Green Tea, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(7, 4, 'Ooty Golden Orange Pekoe Black Tea', 'ooty-golden-orange-pekoe-black-tea', 'Long wiry orthodox leaves with golden tips. Elegant muscatel aroma for refined afternoon brews.', 'Artisanal orthodox black tea made from gently rolled tender shoots. Produces an exquisite crimson liquor with notes of wild honey and dried fruit.', '100% Orthodox Orange Pekoe Black Tea.', '24 Months', '09024020', 360.00, 'GGL-WDXO5C', 0, 0, 0, 'active', 'Ooty Golden Orange Pekoe Black Tea | Golden Green Leaf', 'Long wiry orthodox leaves with golden tips. Elegant muscatel aroma for refined afternoon brews.', 'pure, natural, Black Leaf, Ooty Golden Orange Pekoe Black Tea, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(8, 5, 'Cardamom Imperial Spiced Chai', 'cardamom-imperial-spiced-chai', 'Nilgiri CTC blended with crushed green cardamom pods from Idukki hills.', 'Warm, comforting, and fragrant. High-grade CTC tea blended generously with hand-crushed green cardamom seeds for a luxurious spiced teatime.', 'Nilgiri CTC Black Tea (92%), Freshly Crushed Green Cardamom (8%).', '12 Months', '09024090', 290.00, 'GGL-MFLZ65', 0, 1, 1, 'active', 'Cardamom Imperial Spiced Chai | Golden Green Leaf', 'Nilgiri CTC blended with crushed green cardamom pods from Idukki hills.', 'pure, natural, Flavour Tea, Cardamom Imperial Spiced Chai, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(9, 6, 'Kashmiri Saffron Kahwa Royal Blend', 'kashmiri-saffron-kahwa-royal-blend', 'Precious whole-leaf green tea with pure Kashmiri saffron threads, slivered almonds, and cinnamon.', 'Fit for royalty. Rare green tea leaf hand-blended with authentic crimson Kashmiri saffron stigma, crushed green cardamom, and ceylon cinnamon quills.', 'Whole Leaf Green Tea, Kashmiri Saffron (Crocus sativus), Cardamom, Cinnamon, Crushed Almonds.', '12 Months', '09021090', 550.00, 'GGL-QSKMME', 1, 1, 0, 'active', 'Kashmiri Saffron Kahwa Royal Blend | Golden Green Leaf', 'Precious whole-leaf green tea with pure Kashmiri saffron threads, slivered almonds, and cinnamon.', 'pure, natural, Luxury Tea, Kashmiri Saffron Kahwa Royal Blend, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(10, 8, 'Wild Forest Hibiscus & Berry Tisane', 'wild-forest-hibiscus-berry-tisane', 'Caffeine-free tart infusion of whole dried hibiscus calyces, cranberries, and citrus peel.', 'Vibrant ruby red fruit tea packed with natural vitamin C. Tart, fruity, and immensely refreshing both hot and as an iced cooler.', 'Dried Hibiscus Calyces, Dried Cranberries, Orange Peel, Rosehips.', '12 Months', '09022090', 340.00, 'GGL-MJSDZA', 0, 0, 0, 'active', 'Wild Forest Hibiscus & Berry Tisane | Golden Green Leaf', 'Caffeine-free tart infusion of whole dried hibiscus calyces, cranberries, and citrus peel.', 'pure, natural, Fruit Tea, Wild Forest Hibiscus & Berry Tisane, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(11, 9, 'Butterfly Blue Pea Flower Herbal Tea', 'butterfly-blue-pea-flower-herbal-tea', 'Whole sun-dried Clitoria ternatea blossoms. Mesmerizing cobalt blue liquor that shifts to violet with lemon.', 'Organically harvested butterfly blue pea blossoms. Renowned in traditional folklore for soothing stress and enhancing cellular longevity. 100% caffeine-free.', '100% Pure Sun-Dried Blue Pea Flowers (Aparajita).', '12 Months', '12119029', 290.00, 'GGL-CARTDS', 1, 1, 0, 'active', 'Butterfly Blue Pea Flower Herbal Tea | Golden Green Leaf', 'Whole sun-dried Clitoria ternatea blossoms. Mesmerizing cobalt blue liquor that shifts to violet with lemon.', 'pure, natural, Flower Infusions, Butterfly Blue Pea Flower Herbal Tea, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(12, 9, 'Sun-Dried Crimson Hibiscus Petal Tea', 'sun-dried-crimson-hibiscus-petal-tea', 'Pure crimson hibiscus calyces. Natural cooling diuretic that supports healthy blood circulation.', 'Unadulterated whole hibiscus blossoms dried under shaded solar dryers to retain brilliant ruby color and organic acids.', '100% Whole Hibiscus Sabdariffa Flowers.', '12 Months', '12119029', 240.00, 'GGL-9HQXUA', 0, 0, 1, 'active', 'Sun-Dried Crimson Hibiscus Petal Tea | Golden Green Leaf', 'Pure crimson hibiscus calyces. Natural cooling diuretic that supports healthy blood circulation.', 'pure, natural, Flower Infusions, Sun-Dried Crimson Hibiscus Petal Tea, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(13, 11, 'Kumbakonam Traditional 80:20 Degree Filter Coffee', 'kumbakonam-traditional-8020-degree-filter-coffee', 'Plantation-A Arabica & Robusta beans slow-roasted with 20% French chicory for rich decoction crema.', 'The definitive South Indian filter coffee blend. Roasted in small batches to full medium-dark roast and micro-ground for optimum extraction in stainless steel brass drip filters.', 'Pure Coffee (80%), High-Grade Roasted Chicory (20%).', '9 Months', '09012210', 320.00, 'GGL-R0SWX6', 1, 0, 1, 'active', 'Kumbakonam Traditional 80:20 Degree Filter Coffee | Golden Green Leaf', 'Plantation-A Arabica & Robusta beans slow-roasted with 20% French chicory for rich decoction crema.', 'pure, natural, Filter Coffee, Kumbakonam Traditional 80:20 Degree Filter Coffee, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(14, 12, 'Hazelnut Infused Artisanal Roast Coffee', 'hazelnut-infused-artisanal-roast-coffee', '100% Arabica beans subtly infused with natural roasted hazelnut extract for a velvety nutty profile.', 'Smooth single-origin Arabica coffee gently infused with delicate toasted hazelnut essence. Delightful with warm frothy milk or black.', 'Pure Roasted Arabica Coffee (98%), Natural Hazelnut Essence (2%).', '9 Months', '09012290', 380.00, 'GGL-V9K6G5', 0, 1, 0, 'active', 'Hazelnut Infused Artisanal Roast Coffee | Golden Green Leaf', '100% Arabica beans subtly infused with natural roasted hazelnut extract for a velvety nutty profile.', 'pure, natural, Flavour Coffee, Hazelnut Infused Artisanal Roast Coffee, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(15, 13, '70% South Indian Single-Origin Dark Chocolate', '70-south-indian-single-origin-dark-chocolate', 'Handcrafted bean-to-bar dark chocolate sweetened with raw palmyra jaggery. Vegan and soy-free.', 'Made from fermented cocoa beans cultivated in the Western Ghats foothills. Stone-ground for 48 hours with mineral-rich palm jaggery. Deep cocoa notes with a subtle caramel finish.', 'Organic Cocoa Beans, Cocoa Butter, Unrefined Palm Jaggery (Karupatti).', '6 Months', '18063200', 280.00, 'GGL-XEGZTK', 1, 1, 0, 'active', '70% South Indian Single-Origin Dark Chocolate | Golden Green Leaf', 'Handcrafted bean-to-bar dark chocolate sweetened with raw palmyra jaggery. Vegan and soy-free.', 'pure, natural, Chocolates, 70% South Indian Single-Origin Dark Chocolate, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(16, 16, 'Traditional Red Rice Aval (Sigappu Arisi Aval)', 'traditional-red-rice-aval-sigappu-arisi-aval', 'Flattened indigenous red rice rich in iron, zinc, and dietary fiber. Light and easily digestible.', 'Prepared by parboiling and flattening unpolished native red rice grains. Absorbs coconut milk and jaggery delightfully for an authentic South Indian breakfast snack.', '100% Unpolished Native Red Rice (Oryza sativa).', '6 Months', '19041020', 140.00, 'GGL-PNXQHX', 0, 0, 1, 'active', 'Traditional Red Rice Aval (Sigappu Arisi Aval) | Golden Green Leaf', 'Flattened indigenous red rice rich in iron, zinc, and dietary fiber. Light and easily digestible.', 'pure, natural, Rice Flakes, Traditional Red Rice Aval (Sigappu Arisi Aval), Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(17, 17, 'Foxtail Millet Aval (Thinai Aval)', 'foxtail-millet-aval-thinai-aval', 'Gluten-free flattened foxtail millet. High in dietary fiber and essential B-vitamins.', 'Wholesome thinai millet flattened without bleaching or chemical soaking. Low glycemic index breakfast substitute for conscious living.', '100% Pure Foxtail Millet (Setaria italica).', '6 Months', '19041090', 160.00, 'GGL-6VML0O', 0, 1, 0, 'active', 'Foxtail Millet Aval (Thinai Aval) | Golden Green Leaf', 'Gluten-free flattened foxtail millet. High in dietary fiber and essential B-vitamins.', 'pure, natural, Millet Flakes, Foxtail Millet Aval (Thinai Aval), Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(18, 20, 'Raw Organic Black Chia Seeds', 'raw-organic-black-chia-seeds', 'High purity omega-3 rich chia seeds. Excellent hydration binder for juices, oats, and puddings.', 'Selected clean black chia seeds harvested under organic practices. Expands when soaked in liquid to form a gelatinous digestive aid.', '100% Whole Chia Seeds (Salvia hispanica).', '12 Months', '12079990', 250.00, 'GGL-R1ZFOB', 0, 0, 0, 'active', 'Raw Organic Black Chia Seeds | Golden Green Leaf', 'High purity omega-3 rich chia seeds. Excellent hydration binder for juices, oats, and puddings.', 'pure, natural, Seeds, Raw Organic Black Chia Seeds, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(19, 20, 'Roasted Pumpkin & Flax Seed Energy Mix', 'roasted-pumpkin-flax-seed-energy-mix', 'Dry roasted AAA-grade pumpkin kernels, flax seeds, and watermelon seeds seasoned lightly with pink salt.', 'Crunchy nutrient-dense seed snack rich in plant zinc, magnesium, and dietary lignans. Dry-roasted without any cooking oils.', 'Pumpkin Seeds (40%), Golden Flax Seeds (30%), Watermelon Kernels (28%), Himalayan Pink Salt (2%).', '6 Months', '20081990', 320.00, 'GGL-7ZPHA0', 0, 1, 0, 'active', 'Roasted Pumpkin & Flax Seed Energy Mix | Golden Green Leaf', 'Dry roasted AAA-grade pumpkin kernels, flax seeds, and watermelon seeds seasoned lightly with pink salt.', 'pure, natural, Seeds, Roasted Pumpkin & Flax Seed Energy Mix, Pudukkottai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(20, 21, 'Afghan Jumbo Golden Seedless Raisins', 'afghan-jumbo-golden-seedless-raisins', 'Naturally sun-cured long green-golden raisins with high natural sweetness and potassium.', 'Premium plump golden raisins cured slowly under gentle sunlight. Soft, chewy, free from added sugars or artificial glossing oils.', '100% Natural Sun-Dried Raisins (Vitis vinifera).', '9 Months', '08062010', 280.00, 'GGL-ZU7GYU', 0, 0, 1, 'active', 'Afghan Jumbo Golden Seedless Raisins | Golden Green Leaf', 'Naturally sun-cured long green-golden raisins with high natural sweetness and potassium.', 'pure, natural, Dry Fruits & Raisins, Afghan Jumbo Golden Seedless Raisins, Pudukkottai', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(21, 21, 'Kashmiri Mamra Whole Almonds', 'kashmiri-mamra-whole-almonds', 'Concave kernel Mamra almonds packed with up to 50% natural almond oil. Unpasteurized and raw.', 'Regarded as the gold standard of almonds. Originating from Kashmir valley orchards, these nonpareil kernels retain all natural monounsaturated oils.', '100% Raw Mamra Almonds.', '9 Months', '08021200', 690.00, 'GGL-MDIQUN', 1, 0, 0, 'active', 'Kashmiri Mamra Whole Almonds | Golden Green Leaf', 'Concave kernel Mamra almonds packed with up to 50% natural almond oil. Unpasteurized and raw.', 'pure, natural, Dry Fruits & Raisins, Kashmiri Mamra Whole Almonds, Pudukkottai', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(22, 22, 'Agamalai Raw Wild Forest Honey', 'agamalai-raw-wild-forest-honey', 'Unpasteurized honey collected by indigenous forest honey-hunters in the Western Ghats. Raw, enzymatically active.', 'Wild multi-flora honey sourced from cliffs and tree hollows of Agamalai hills. Never heated, micro-filtered or altered. Rich in natural bee pollen, propolis, and bio-active enzymes.', '100% Pure Raw Forest Honey.', '24 Months', '04090000', 480.00, 'GGL-YQRASI', 1, 0, 1, 'active', 'Agamalai Raw Wild Forest Honey | Golden Green Leaf', 'Unpasteurized honey collected by indigenous forest honey-hunters in the Western Ghats. Raw, enzymatically active.', 'pure, natural, Honey / Ghee / Nattusarkarai, Agamalai Raw Wild Forest Honey, Pudukkottai', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(23, 22, 'Traditional A2 Vedic Bilona Cow Ghee', 'traditional-a2-vedic-bilona-cow-ghee', 'Prepared through ancestral Vedic curd-churning (bilona) method from native indigenous cow milk.', 'Cultured whole curd hand-churned in wooden churns into makhan, then slowly simmered over wood firewood with curry leaves. Golden, granular texture with unforgettable aroma.', '100% Clarified Butterfat from Indigenous Native A2 Cow Milk.', '12 Months', '04059020', 850.00, 'GGL-XAKPTN', 1, 0, 1, 'active', 'Traditional A2 Vedic Bilona Cow Ghee | Golden Green Leaf', 'Prepared through ancestral Vedic curd-churning (bilona) method from native indigenous cow milk.', 'pure, natural, Honey / Ghee / Nattusarkarai, Traditional A2 Vedic Bilona Cow Ghee, Pudukkottai', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(24, 22, 'Organic Country Cane Sugar (Nattusarkarai)', 'organic-country-cane-sugar-nattusarkarai', 'Unrefined raw cane sugar made without chemical bleaching or sulphur clarifiers. Rich in iron.', 'Crushed sugarcane juice slowly boiled in wide iron vats and naturally crystallized with okra (vendakkai) botanical clarifying agent. The perfect wholesome alternative to refined white sugar.', '100% Natural Evaporated Sugarcane Juice.', '12 Months', '17011390', 120.00, 'GGL-B8VRLC', 0, 0, 1, 'active', 'Organic Country Cane Sugar (Nattusarkarai) | Golden Green Leaf', 'Unrefined raw cane sugar made without chemical bleaching or sulphur clarifiers. Rich in iron.', 'pure, natural, Honey / Ghee / Nattusarkarai, Organic Country Cane Sugar (Nattusarkarai), Pudukkottai', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(25, 23, 'Organic Wild Amla (Nellikkai) Powder', 'organic-wild-amla-nellikkai-powder', 'Sun-dried wild forest Indian gooseberries milled into fine botanical powder. Potent rejuvenator.', 'Pure seedless wild amla fruit dried in hygienic shaded solar driers. Known in Siddha literature as the prime rasayana for immune vigor and hair vitality.', '100% Pure Wild Indian Gooseberry (Phyllanthus emblica).', '18 Months', '12119022', 180.00, 'GGL-SHFDBI', 0, 1, 0, 'active', 'Organic Wild Amla (Nellikkai) Powder | Golden Green Leaf', 'Sun-dried wild forest Indian gooseberries milled into fine botanical powder. Potent rejuvenator.', 'pure, natural, Herbal Products, Organic Wild Amla (Nellikkai) Powder, Pudukkottai', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(26, 14, 'Cold-Pressed Castor Oil', 'cold-pressed-castor-oil', 'Pure cold pressed castor oil for hair and wellness.', 'Pure cold pressed castor oil for hair and wellness.', NULL, NULL, '15153090', 130.00, 'GGL-UY90L3', 0, 0, 0, 'active', 'Cold-Pressed Castor Oil | Golden Green Leaf', 'Pure cold pressed castor oil for hair and wellness.', NULL, '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(27, 23, 'Moringa Oleifera Leaf Powder', 'moringa-oleifera-leaf-powder', 'Organic drumstick tree leaf powder rich in iron.', 'Organic drumstick tree leaf powder rich in iron.', NULL, NULL, '12119029', 120.00, 'GGL-R72OYF', 0, 0, 0, 'active', 'Moringa Oleifera Leaf Powder | Golden Green Leaf', 'Organic drumstick tree leaf powder rich in iron.', NULL, '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(28, 1, 'Organic White Peony Tea', 'organic-white-peony-tea', 'Rare hand-plucked white tea buds from Nilgiri peaks.', 'Rare hand-plucked white tea buds from Nilgiri peaks.', NULL, NULL, '09021010', 390.00, 'GGL-Y54CC1', 0, 0, 0, 'active', 'Organic White Peony Tea | Golden Green Leaf', 'Rare hand-plucked white tea buds from Nilgiri peaks.', NULL, '2026-11-26 10:25:21', '2026-11-26 10:25:21');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `thumbnail_path` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `alt_text` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `thumbnail_path`, `sort_order`, `is_primary`, `alt_text`, `created_at`, `updated_at`) VALUES
(1, 1, 'images/products/placeholder.svg', NULL, 1, 1, 'Traditional Wood-Pressed Groundnut Oil', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(2, 2, 'images/products/placeholder.svg', NULL, 1, 1, 'Traditional Cold-Pressed Sesame (Gingelly) Oil', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(3, 3, 'images/products/placeholder.svg', NULL, 1, 1, 'Virgin Wood-Pressed Coconut Oil', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(4, 4, 'images/products/placeholder.svg', NULL, 1, 1, 'Wood-Pressed Black Mustard Oil', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(5, 5, 'images/products/placeholder.svg', NULL, 1, 1, 'Nilgiri Royal CTC Leaf Tea', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(6, 6, 'images/products/placeholder.svg', NULL, 1, 1, 'High Mountain Whole Leaf Green Tea', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(7, 7, 'images/products/placeholder.svg', NULL, 1, 1, 'Ooty Golden Orange Pekoe Black Tea', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(8, 8, 'images/products/placeholder.svg', NULL, 1, 1, 'Cardamom Imperial Spiced Chai', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(9, 9, 'images/products/placeholder.svg', NULL, 1, 1, 'Kashmiri Saffron Kahwa Royal Blend', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(10, 10, 'images/products/placeholder.svg', NULL, 1, 1, 'Wild Forest Hibiscus & Berry Tisane', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(11, 11, 'images/products/placeholder.svg', NULL, 1, 1, 'Butterfly Blue Pea Flower Herbal Tea', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(12, 12, 'images/products/placeholder.svg', NULL, 1, 1, 'Sun-Dried Crimson Hibiscus Petal Tea', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(13, 13, 'images/products/placeholder.svg', NULL, 1, 1, 'Kumbakonam Traditional 80:20 Degree Filter Coffee', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(14, 14, 'images/products/placeholder.svg', NULL, 1, 1, 'Hazelnut Infused Artisanal Roast Coffee', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(15, 15, 'images/products/placeholder.svg', NULL, 1, 1, '70% South Indian Single-Origin Dark Chocolate', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(16, 16, 'images/products/placeholder.svg', NULL, 1, 1, 'Traditional Red Rice Aval (Sigappu Arisi Aval)', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(17, 17, 'images/products/placeholder.svg', NULL, 1, 1, 'Foxtail Millet Aval (Thinai Aval)', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(18, 18, 'images/products/placeholder.svg', NULL, 1, 1, 'Raw Organic Black Chia Seeds', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(19, 19, 'images/products/placeholder.svg', NULL, 1, 1, 'Roasted Pumpkin & Flax Seed Energy Mix', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(20, 20, 'images/products/placeholder.svg', NULL, 1, 1, 'Afghan Jumbo Golden Seedless Raisins', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(21, 21, 'images/products/placeholder.svg', NULL, 1, 1, 'Kashmiri Mamra Whole Almonds', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(22, 22, 'images/products/placeholder.svg', NULL, 1, 1, 'Agamalai Raw Wild Forest Honey', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(23, 23, 'images/products/placeholder.svg', NULL, 1, 1, 'Traditional A2 Vedic Bilona Cow Ghee', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(24, 24, 'images/products/placeholder.svg', NULL, 1, 1, 'Organic Country Cane Sugar (Nattusarkarai)', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(25, 25, 'images/products/placeholder.svg', NULL, 1, 1, 'Organic Wild Amla (Nellikkai) Powder', '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(26, 26, 'images/products/placeholder.svg', NULL, 0, 1, 'Cold-Pressed Castor Oil', '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(27, 27, 'images/products/placeholder.svg', NULL, 0, 1, 'Moringa Oleifera Leaf Powder', '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(28, 28, 'images/products/placeholder.svg', NULL, 0, 1, 'Organic White Peony Tea', '2026-11-26 10:25:21', '2026-11-26 10:25:21');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `label`, `sku`, `price`, `stock`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, '500 ml', 'GGL-XVNFCB-500-ML', 210.00, 35, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(2, 1, '1000 ml', 'GGL-XVNFCB-1000-ML', 380.00, 50, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(3, 1, '5000 ml', 'GGL-XVNFCB-5000-ML', 1850.00, 12, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(4, 2, '500 ml', 'GGL-A68BGW-500-ML', 240.00, 25, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(5, 2, '1000 ml', 'GGL-A68BGW-1000-ML', 450.00, 40, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(6, 3, '500 ml', 'GGL-8IO6P7-500-ML', 185.00, 45, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(7, 3, '1000 ml', 'GGL-8IO6P7-1000-ML', 340.00, 30, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(8, 4, '500 ml', 'GGL-DXCOKN-500-ML', 150.00, 18, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(9, 4, '1000 ml', 'GGL-DXCOKN-1000-ML', 280.00, 0, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(10, 5, '250 g', 'GGL-IFL3BM-250-G', 140.00, 80, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(11, 5, '500 g', 'GGL-IFL3BM-500-G', 260.00, 60, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(12, 5, '1 kg', 'GGL-IFL3BM-1-KG', 490.00, 25, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(13, 6, '100 g', 'GGL-Q8AYPY-100-G', 180.00, 30, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(14, 6, '250 g', 'GGL-Q8AYPY-250-G', 320.00, 20, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(15, 7, '150 g', 'GGL-WDXO5C-150-G', 200.00, 15, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(16, 7, '300 g', 'GGL-WDXO5C-300-G', 360.00, 10, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(17, 8, '250 g', 'GGL-MFLZ65-250-G', 160.00, 40, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(18, 8, '500 g', 'GGL-MFLZ65-500-G', 290.00, 25, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(19, 9, '100 g', 'GGL-QSKMME-100-G', 320.00, 20, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(20, 9, '200 g', 'GGL-QSKMME-200-G', 550.00, 15, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(21, 10, '100 g', 'GGL-MJSDZA-100-G', 190.00, 22, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(22, 10, '200 g', 'GGL-MJSDZA-200-G', 340.00, 18, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(23, 11, '50 g', 'GGL-CARTDS-50-G', 160.00, 35, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(24, 11, '100 g', 'GGL-CARTDS-100-G', 290.00, 25, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(25, 12, '100 g', 'GGL-9HQXUA-100-G', 140.00, 45, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(26, 12, '250 g', 'GGL-9HQXUA-250-G', 240.00, 30, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(27, 13, '250 g', 'GGL-R0SWX6-250-G', 175.00, 70, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(28, 13, '500 g', 'GGL-R0SWX6-500-G', 320.00, 50, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(29, 13, '1 kg', 'GGL-R0SWX6-1-KG', 590.00, 20, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(30, 14, '200 g', 'GGL-V9K6G5-200-G', 220.00, 25, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(31, 14, '400 g', 'GGL-V9K6G5-400-G', 380.00, 15, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(32, 15, '80 g', 'GGL-XEGZTK-80-G', 160.00, 30, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(33, 15, '160 g', 'GGL-XEGZTK-160-G', 280.00, 20, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(34, 16, '500 g', 'GGL-PNXQHX-500-G', 80.00, 60, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(35, 16, '1 kg', 'GGL-PNXQHX-1-KG', 140.00, 45, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(36, 17, '500 g', 'GGL-6VML0O-500-G', 90.00, 40, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(37, 17, '1 kg', 'GGL-6VML0O-1-KG', 160.00, 25, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(38, 18, '250 g', 'GGL-R1ZFOB-250-G', 140.00, 35, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(39, 18, '500 g', 'GGL-R1ZFOB-500-G', 250.00, 20, 0, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(40, 19, '200 g', 'GGL-7ZPHA0-200-G', 180.00, 25, 1, '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(41, 19, '400 g', 'GGL-7ZPHA0-400-G', 320.00, 4, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(42, 20, '250 g', 'GGL-ZU7GYU-250-G', 150.00, 50, 1, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(43, 20, '500 g', 'GGL-ZU7GYU-500-G', 280.00, 35, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(44, 21, '250 g', 'GGL-MDIQUN-250-G', 380.00, 25, 1, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(45, 21, '500 g', 'GGL-MDIQUN-500-G', 690.00, 15, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(46, 22, '250 g', 'GGL-YQRASI-250-G', 260.00, 30, 1, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(47, 22, '500 g', 'GGL-YQRASI-500-G', 480.00, 40, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(48, 22, '1 kg', 'GGL-YQRASI-1-KG', 890.00, 15, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(49, 23, '250 ml', 'GGL-XAKPTN-250-ML', 450.00, 20, 1, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(50, 23, '500 ml', 'GGL-XAKPTN-500-ML', 850.00, 30, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(51, 23, '1000 ml', 'GGL-XAKPTN-1000-ML', 1650.00, 8, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(52, 24, '500 g', 'GGL-B8VRLC-500-G', 65.00, 60, 1, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(53, 24, '1 kg', 'GGL-B8VRLC-1-KG', 120.00, 45, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(54, 25, '100 g', 'GGL-SHFDBI-100-G', 100.00, 30, 1, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(55, 25, '250 g', 'GGL-SHFDBI-250-G', 180.00, 20, 0, '2026-11-26 10:18:07', '2026-11-26 10:18:07'),
(56, 26, '200 ml', 'GGL-UY90L3-200-ML', 130.00, 40, 1, '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(57, 26, '500 ml', 'GGL-UY90L3-500-ML', 290.00, 25, 0, '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(58, 27, '100 g', 'GGL-R72OYF-100-G', 120.00, 50, 1, '2026-11-26 10:25:21', '2026-11-26 10:25:21'),
(59, 28, '50 g', 'GGL-Y54CC1-50-G', 390.00, 15, 1, '2026-11-26 10:25:21', '2026-11-26 10:25:21');

-- --------------------------------------------------------

--
-- Table structure for table `promo_sections`
--

CREATE TABLE `promo_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'featured',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_sections`
--

INSERT INTO `promo_sections` (`id`, `title`, `slug`, `subtitle`, `type`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Best Selling Harvests', 'best-sellers', 'The most loved staples of Tamil Nadu households.', 'best_sellers', 1, 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(2, 'New Season Harvests', 'new-arrivals', 'Freshly harvested and packaged in Pudukkottai.', 'new_arrivals', 2, 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(3, 'Seasonal Special Offers', 'offers', 'Special bundled savings and festive combinations.', 'offers', 3, 1, '2026-11-26 10:53:00', '2026-11-26 10:53:00');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'super_admin', 'Full control over all store settings, catalogs, staff, and financial data.', '2026-11-26 09:58:57', '2026-11-26 09:58:57'),
(2, 'Store Manager', 'manager', 'Manages catalog, inventory, order processing, and promotions.', '2026-11-26 09:58:57', '2026-11-26 09:58:57'),
(3, 'Store Staff', 'staff', 'Assists with order fulfillment, tracking updates, and customer enquiries.', '2026-11-26 09:58:57', '2026-11-26 09:58:57');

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
('UtRWiqDkI1dudbjF8KMfltllX0EW4Hwyo6nK0fH7', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoibWE3djRBVUpYTW9jblBWZDZ4UzB0RFRET0ZqdTVsTERwQldFVzZ0NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3QvZ2dsX3N0b3JlL3B1YmxpYy9jb250YWN0IjtzOjU6InJvdXRlIjtzOjEyOiJzaXRlLmNvbnRhY3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YTowOnt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTk6InBhc3N3b3JkX2hhc2hfYWRtaW4iO3M6NjQ6IjVlMWEzODIwNmM4ZjJkODVhM2IyY2M3MTZkODNlZDlmNjhhZTA0MjJlNjYzNWNkYWVjYWU2ZWQ2Y2JhYTY1NzMiO30=', 1795761774);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
(1, 'low_stock_threshold', '5', 'general', '2026-11-26 10:18:06', '2026-11-26 10:52:59'),
(2, 'guest_checkout', '1', 'general', '2026-11-26 10:18:06', '2026-11-26 10:18:06'),
(3, 'brand_name', 'Golden Green Leaf', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(4, 'brand_tagline', 'Pure Natural Harvests of Tamil Nadu', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(5, 'company_name', 'Sree Karkuvel Agencies', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(6, 'owner_name', 'Subha', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(7, 'address', '63/31, Kamarajapuram 8th Street, Pudukkottai, Tamil Nadu – 622001', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(8, 'phone_1', '8089881225', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(9, 'phone_2', '8189828844', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(10, 'email', 'sreekarkuvelagencies@gmail.com', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(11, 'support_email', 'support@gglproducts.com', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(12, 'gstin', '33FWSPS1961M1ZN', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(13, 'fssai_licence', '12423008000456', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(14, 'sms_enabled', '1', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(15, 'promo_video_url', 'https://www.youtube.com/embed/ScMzIvxBSi4', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(16, 'promo_video_title', 'The Journey of Pure Leaves & Traditional Oils', 'general', '2026-11-26 10:52:59', '2026-11-26 10:52:59'),
(17, 'promo_video_poster', '', 'general', '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(18, 'instagram_url', 'https://instagram.com/goldengreenleaf', 'general', '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(19, 'facebook_url', 'https://facebook.com/goldengreenleaf', 'general', '2026-11-26 10:53:00', '2026-11-26 10:53:00'),
(20, 'whatsapp_number', '918089881225', 'general', '2026-11-26 10:53:00', '2026-11-26 10:53:00');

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
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'John Doe', 'customer@example.com', '9876543210', NULL, '$2y$12$qYYGX93Gfgx2sWlXTTCxlef9dVevcEwKv7JLVq0n1hCwOb1uTaBvK', NULL, '2026-11-26 09:58:57', '2026-11-26 09:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `session_id`, `product_id`, `created_at`, `updated_at`) VALUES
(2, NULL, 'UtRWiqDkI1dudbjF8KMfltllX0EW4Hwyo6nK0fH7', 26, '2026-11-27 00:02:09', '2026-11-27 00:02:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `admin_password_reset_tokens`
--
ALTER TABLE `admin_password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_coupon_id_foreign` (`coupon_id`),
  ADD KEY `carts_session_id_index` (`session_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`),
  ADD KEY `cart_items_variant_id_foreign` (`variant_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `coupons_code_unique` (`code`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_variant_id_foreign` (`variant_id`);

--
-- Indexes for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_status_histories_order_id_foreign` (`order_id`),
  ADD KEY `order_status_histories_changed_by_admin_id_foreign` (`changed_by_admin_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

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
  ADD KEY `payments_order_id_foreign` (`order_id`),
  ADD KEY `payments_razorpay_order_id_index` (`razorpay_order_id`),
  ADD KEY `payments_razorpay_payment_id_index` (`razorpay_payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_sku_unique` (`sku`),
  ADD KEY `product_variants_product_id_foreign` (`product_id`);

--
-- Indexes for table `promo_sections`
--
ALTER TABLE `promo_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promo_sections_slug_unique` (`slug`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`),
  ADD KEY `wishlists_user_id_product_id_index` (`user_id`,`product_id`),
  ADD KEY `wishlists_session_id_product_id_index` (`session_id`,`product_id`),
  ADD KEY `wishlists_session_id_index` (`session_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `promo_sections`
--
ALTER TABLE `promo_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_variant_id_foreign` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_status_histories`
--
ALTER TABLE `order_status_histories`
  ADD CONSTRAINT `order_status_histories_changed_by_admin_id_foreign` FOREIGN KEY (`changed_by_admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
