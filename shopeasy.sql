-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2026 at 07:12 PM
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
-- Database: `shopeasy`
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
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', 'electronics', 'Latest electronic products and accessories.', 'categories/electronics.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(2, 'Clothing', 'clothing', 'Trendy and comfortable clothing.', 'categories/clothing.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(3, 'Home & Kitchen', 'home-kitchen', 'Useful products for your home and kitchen.', 'categories/home-kitchen.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(4, 'Sports', 'sports', 'Sports and fitness products.', 'categories/sports.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21');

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
(4, '2026_10_07_130736_create_categories_table', 2),
(5, '2026_10_07_132038_create_subcategories_table', 2),
(6, '2026_10_07_132221_create_products_table', 2),
(7, '2026_10_08_150236_create_carts_table', 3),
(8, '2026_10_08_172140_create_wishlists_table', 4),
(9, '2026_10_09_065315_create_orders_table', 5),
(10, '2026_10_09_065643_create_order_items_table', 5),
(11, '2026_10_09_065939_create_return_requests_table', 5),
(12, '2026_10_09_144740_add_is_admin_to_users_table', 6),
(13, '2026_10_13_071059_create_product_reviews_table', 7),
(14, '2026_10_13_132351_add_checkout_details_to_users_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(255) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL DEFAULT 'razorpay',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending',
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `country` varchar(255) NOT NULL DEFAULT 'India',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `subtotal`, `delivery_fee`, `total`, `status`, `payment_method`, `payment_status`, `razorpay_order_id`, `razorpay_payment_id`, `customer_name`, `customer_email`, `customer_phone`, `address_line`, `city`, `state`, `postal_code`, `country`, `notes`, `created_at`, `updated_at`) VALUES
(5, 1, 'SE-20261009110330-YDGYK', 1299.00, 0.00, 1299.00, 'cancelled', 'cod', 'pending', NULL, NULL, 'Palak', 'palak@gmail.com', '9876543210', '1', 'rajkot', 'gujarat', '360007', 'India', NULL, '2026-10-09 05:33:30', '2026-10-10 01:38:33'),
(6, 1, 'SE-20261012141803-B6KFD', 6999.00, 0.00, 6999.00, 'delivered', 'cod', 'pending', NULL, NULL, 'Palak', 'palak@gmail.com', '98754321', '1', 'rjt', 'guj', '360004', 'India', NULL, '2026-10-12 08:48:03', '2026-10-12 08:49:14'),
(7, 1, 'SE-20261013133254-VQHKP', 899.00, 0.00, 899.00, 'placed', 'cod', 'pending', NULL, NULL, 'Palak', 'palak@gmail.com', '9876543210', 'Street-13', 'rajkot', 'gujarat', '360007', 'India', NULL, '2026-10-13 08:02:54', '2026-10-13 08:02:54'),
(8, 1, 'SE-20261013140941-QUJGX', 3499.00, 0.00, 3499.00, 'placed', 'online', 'paid', NULL, NULL, 'Palak', 'palak@gmail.com', '9876543210', 'Street-13', 'rajkot', 'gujarat', '360007', 'India', NULL, '2026-10-13 08:39:41', '2026-10-13 08:39:57');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_image`, `brand`, `unit_price`, `quantity`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 5, 20, 'Premium Men Casual Shirt', 'products/men-casual-shirt.jpg', 'Roadster', 1299.00, 1, 1299.00, '2026-10-09 05:33:30', '2026-10-09 05:33:30'),
(2, 6, 11, 'JBL Tune 770NC', 'products/jbl-tune-770nc.jpg', 'JBL', 6999.00, 1, 6999.00, '2026-10-12 08:48:03', '2026-10-12 08:48:03'),
(3, 7, 25, 'Kids Casual Dress', 'products/kids-casual-dress.jpg', 'Mothercare', 899.00, 1, 899.00, '2026-10-13 08:02:54', '2026-10-13 08:02:54'),
(4, 8, 17, 'Prestige Mixer Grinder', 'products/prestige-mixer-grinder.jpg', 'Prestige', 3499.00, 1, 3499.00, '2026-10-13 08:39:41', '2026-10-13 08:39:41');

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `subcategory_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 0.0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `slug`, `brand`, `description`, `price`, `old_price`, `stock`, `image`, `rating`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'HP Pavilion 15', 'hp-pavilion-15', 'HP', 'Powerful laptop for work, study and entertainment.', 58999.00, 72999.00, 15, 'images/products/hp-pavilion-15.jpg', 4.5, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(2, 1, 1, 'Dell Inspiron 15', 'dell-inspiron-15', 'Dell', 'Reliable performance with modern design.', 62999.00, 67999.00, 12, 'images/products/dell-inspiron-15.jpg', 4.6, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(3, 1, 1, 'Lenovo IdeaPad Slim 3', 'lenovo-ideapad-slim-3', 'Lenovo', 'Slim and lightweight laptop for everyday use.', 47999.00, 61999.00, 18, 'images/products/lenovo-ideapad-slim-3.jpg', 4.4, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(4, 1, 1, 'ASUS VivoBook 15', 'asus-vivobook-15', 'ASUS', 'Stylish and powerful laptop for students and professionals.', 54999.00, 64999.00, 10, 'images/products/asus-vivobook-15.jpg', 4.5, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(5, 1, 1, 'Apple MacBook Air M3', 'apple-macbook-air-m3', 'Apple', 'Premium laptop with powerful Apple Silicon performance.', 99999.00, 114999.00, 8, 'images/products/apple-macbook-air-m3.jpg', 4.8, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(6, 1, 2, 'Samsung Galaxy S25', 'samsung-galaxy-s25', 'Samsung', 'Premium smartphone with powerful performance.', 74999.00, 84999.00, 20, 'images/products/samsung-galaxy-s25.jpg', 4.7, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(7, 1, 2, 'iPhone 17', 'iphone-17', 'Apple', 'Premium Apple smartphone with advanced features.', 79999.00, 99999.00, 10, 'images/products/iphone-17.jpg', 4.9, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(8, 1, 2, 'OnePlus 13', 'oneplus-13', 'OnePlus', 'Fast and smooth smartphone experience.', 64999.00, 79999.00, 14, 'images/products/oneplus-13.jpg', 4.6, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(9, 1, 2, 'Xiaomi 15', 'xiaomi-15', 'Xiaomi', 'Feature-rich smartphone at a competitive price.', 49999.00, 64999.00, 16, 'images/products/xiaomi-15.jpg', 4.4, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(10, 1, 3, 'Sony WH-1000XM6', 'sony-wh-1000xm6', 'Sony', 'Premium wireless headphones with noise cancellation.', 29999.00, 39999.00, 10, 'images/products/sony-wh-1000xm6.jpg', 4.8, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(11, 1, 3, 'JBL Tune 770NC', 'jbl-tune-770nc', 'JBL', 'Comfortable wireless headphones with deep bass.', 6999.00, 8999.00, 24, 'images/products/jbl-tune-770nc.jpg', 4.5, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(12, 1, 3, 'boAt Rockerz 550', 'boat-rockerz-550', 'boAt', 'Affordable wireless headphones for everyday entertainment.', 1999.00, 2999.00, 30, 'images/products/boat-rockerz-550.jpg', 4.3, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(13, 2, 4, 'Classic Cotton T-Shirt', 'classic-cotton-t-shirt', 'Roadster', 'Comfortable cotton T-shirt for everyday wear.', 799.00, 999.00, 40, 'images/products/classic-cotton-t-shirt.jpg', 4.3, 1, '2026-10-07 08:05:21', '2026-10-13 11:26:23'),
(14, 2, 4, 'Oversized Premium T-Shirt', 'oversized-premium-t-shirt', 'H&M', 'Modern oversized fit with premium fabric.', 999.00, 1499.00, 35, 'images/products/oversized-premium-t-shirt.jpg', 4.5, 1, '2026-10-07 08:05:21', '2026-10-13 11:26:23'),
(15, 2, 5, 'Slim Fit Blue Jeans', 'slim-fit-blue-jeans', 'Levis', 'Classic slim-fit jeans with comfortable fabric.', 1999.00, 2299.00, 25, 'images/products/slim-fit-blue-jeans.jpg', 4.4, 1, '2026-10-07 08:05:21', '2026-10-13 11:26:23'),
(16, 3, 6, 'Philips Air Fryer', 'philips-air-fryer', 'Philips', 'Modern air fryer for healthier cooking.', 5999.00, 9499.00, 15, 'images/products/philips-air-fryer.jpg', 4.6, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(17, 3, 6, 'Prestige Mixer Grinder', 'prestige-mixer-grinder', 'Prestige', 'Powerful mixer grinder for everyday kitchen needs.', 3499.00, 4999.00, 19, 'images/products/prestige-mixer-grinder.jpg', 4.4, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(18, 4, 7, 'Premium Yoga Mat', 'premium-yoga-mat', 'Boldfit', 'Comfortable non-slip yoga mat for workouts.', 899.00, 1199.00, 35, 'images/products/premium-yoga-mat.jpg', 4.5, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(19, 4, 7, 'Adjustable Dumbbells', 'adjustable-dumbbells', 'Lifelong', 'Adjustable dumbbells for home workouts.', 2499.00, 3999.00, 20, 'images/products/adjustable-dumbbells.jpg', 4.3, 1, '2026-10-07 08:05:21', '2026-10-13 11:29:57'),
(20, 2, 8, 'Premium Men Casual Shirt', 'premium-men-casual-shirt', 'Roadster', 'Comfortable premium casual shirt for men.', 1299.00, 1699.00, 24, 'images/products/men-casual-shirt.jpg', 4.4, 1, '2026-10-07 11:18:59', '2026-10-13 11:29:57'),
(21, 2, 8, 'Men Slim Fit Jeans', 'men-slim-fit-jeans', 'Levis', 'Modern slim fit jeans for men.', 1799.00, 2299.00, 20, 'images/products/men-slim-fit-jeans.jpg', 4.5, 1, '2026-10-07 11:18:59', '2026-10-13 11:29:57'),
(22, 2, 9, 'Women Floral Summer Dress', 'women-floral-summer-dress', 'H&M', 'Elegant floral summer dress for women.', 1499.00, 1999.00, 18, 'images/products/women-floral-dress.jpg', 4.6, 1, '2026-10-07 11:18:59', '2026-10-13 11:29:57'),
(23, 2, 9, 'Women Premium Kurti', 'women-premium-kurti', 'Libas', 'Comfortable and stylish premium kurti for women.', 999.00, 1299.00, 30, 'images/products/women-premium-kurti.jpg', 4.5, 1, '2026-10-07 11:19:00', '2026-10-13 11:29:57'),
(24, 2, 10, 'Kids Printed T-Shirt', 'kids-printed-t-shirt', 'Allen Solly Junior', 'Comfortable printed t-shirt for kids.', 599.00, 799.00, 35, 'images/products/kids-printed-tshirt.jpg', 4.3, 1, '2026-10-07 11:19:00', '2026-10-13 11:29:57'),
(25, 2, 10, 'Kids Casual Dress', 'kids-casual-dress', 'Mothercare', 'Cute and comfortable casual dress for kids.', 899.00, 1199.00, 21, 'images/products/kids-casual-dress.jpg', 4.4, 1, '2026-10-07 11:19:01', '2026-10-13 11:29:57');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_requests`
--

CREATE TABLE `return_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reason` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'requested',
  `admin_notes` text DEFAULT NULL,
  `refund_amount` decimal(10,2) DEFAULT NULL,
  `refund_status` varchar(255) NOT NULL DEFAULT 'not_processed',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_requests`
--

INSERT INTO `return_requests` (`id`, `user_id`, `order_id`, `order_item_id`, `reason`, `details`, `status`, `admin_notes`, `refund_amount`, `refund_status`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 1, 'Damaged product', NULL, 'approved', NULL, NULL, 'processed', '2026-10-09 08:56:42', '2026-10-13 11:00:19');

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
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `slug`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Laptops', 'laptops', 'subcategories/laptops.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(2, 1, 'Mobiles', 'mobiles', 'subcategories/mobiles.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(3, 1, 'Headphones', 'headphones', 'subcategories/headphones.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(4, 2, 'T-Shirts', 't-shirts', 'subcategories/t-shirts.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(5, 2, 'Jeans', 'jeans', 'subcategories/jeans.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(6, 3, 'Kitchen Appliances', 'kitchen-appliances', 'subcategories/kitchen-appliances.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(7, 4, 'Fitness', 'fitness', 'subcategories/fitness.jpg', 1, '2026-10-07 08:05:21', '2026-10-07 08:05:21'),
(8, 2, 'Men', 'men', NULL, 1, '2026-10-07 11:18:46', '2026-10-07 11:18:46'),
(9, 2, 'Women', 'women', NULL, 1, '2026-10-07 11:18:46', '2026-10-07 11:18:46'),
(10, 2, 'Kids', 'kids', NULL, 1, '2026-10-07 11:18:47', '2026-10-07 11:18:47');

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
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `customer_phone` varchar(10) DEFAULT NULL,
  `address_line` varchar(500) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(6) DEFAULT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'India'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`, `customer_phone`, `address_line`, `city`, `state`, `postal_code`, `country`) VALUES
(1, 'Palak', 'palak@gmail.com', NULL, '$2y$12$HFXu2DI5W20sQRQoEV4fqeIfLoWVDH/B.aqcIUU2ZSJljwywGSzTW', 0, 'hvipXu27TES4VlpMHBPQpJVtcXLaPwulSBb3ZPTWAWdIOaPZrqyZ8pCQKx1b', '2026-10-08 10:53:57', '2026-10-13 10:42:56', '9876543210', 'Street-13', 'Rajkot', 'gujarat', '360007', 'India'),
(2, 'Admin', 'admin@gmail.com', NULL, '$2y$12$cmOB9GWAuRr7vTt3YdtTTur2OvU0uR7juctaov4kje7TLdcP7wQ/6', 1, NULL, '2026-10-10 11:19:58', '2026-10-10 11:26:58', NULL, NULL, NULL, NULL, NULL, 'India');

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `carts_user_id_product_id_unique` (`user_id`,`product_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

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
  ADD UNIQUE KEY `orders_razorpay_order_id_unique` (`razorpay_order_id`),
  ADD UNIQUE KEY `orders_razorpay_payment_id_unique` (`razorpay_payment_id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_subcategory_id_foreign` (`subcategory_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_reviews_product_id_user_id_unique` (`product_id`,`user_id`),
  ADD KEY `product_reviews_user_id_foreign` (`user_id`);

--
-- Indexes for table `return_requests`
--
ALTER TABLE `return_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `return_requests_user_id_foreign` (`user_id`),
  ADD KEY `return_requests_order_id_foreign` (`order_id`),
  ADD KEY `return_requests_order_item_id_foreign` (`order_item_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subcategories_slug_unique` (`slug`),
  ADD KEY `subcategories_category_id_foreign` (`category_id`);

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
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `return_requests`
--
ALTER TABLE `return_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_subcategory_id_foreign` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_requests`
--
ALTER TABLE `return_requests`
  ADD CONSTRAINT `return_requests_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_requests_order_item_id_foreign` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `return_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
