-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 04:14 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `activity` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `category`, `content`, `featured_image`, `status`, `created_at`) VALUES
(1, 'fgg', 'fgg', 'df', 'rrg f', '1779569020_install 6.jfif', 1, '2026-05-23 20:43:40');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `brand_name` varchar(255) DEFAULT NULL,
  `brand_logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `brand_name`, `brand_logo`, `created_at`) VALUES
(1, 'Nike', NULL, '2026-05-14 11:22:48'),
(2, 'Samsung', NULL, '2026-05-14 11:22:48'),
(3, 'Apple', NULL, '2026-05-14 11:22:48');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(13, 9, 4, 1, '2026-05-17 18:11:31'),
(15, 11, 4, 1, '2026-05-17 18:22:41'),
(16, 11, 3, 1, '2026-05-17 18:22:49'),
(26, 13, 4, 1, '2026-05-20 10:44:07'),
(50, 27, 5, 1, '2026-06-10 19:59:36'),
(54, 27, 3, 1, '2026-06-10 21:20:20');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `created_at`) VALUES
(2, 'Fire Extinguishers', '2026-05-14 11:22:48'),
(3, 'Five Safety Equipments', '2026-05-14 11:22:48'),
(4, 'Fire Alarm', '2026-05-14 11:22:48');

-- --------------------------------------------------------

--
-- Table structure for table `client_logos`
--

CREATE TABLE `client_logos` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client_logos`
--

INSERT INTO `client_logos` (`id`, `company_name`, `logo`, `status`) VALUES
(4, 'Shell LTD', '1779489229_shell.png', 1),
(5, 'PZ Cusssons', '1779489262_pz.png', 1),
(6, 'Leadway Assurance', '1779489275_leadway.jfif', 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(11) NOT NULL,
  `coupon_code` varchar(100) DEFAULT NULL,
  `discount_percent` int(11) DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` int(11) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `coupon_code` varchar(100) DEFAULT NULL,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `payment_status` varchar(100) DEFAULT 'Pending',
  `payment_method` varchar(100) DEFAULT 'Paystack',
  `transaction_reference` varchar(255) DEFAULT NULL,
  `order_status` varchar(100) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivery_method` varchar(100) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `fullname`, `email`, `phone`, `address`, `total_amount`, `coupon_code`, `discount_amount`, `payment_status`, `payment_method`, `transaction_reference`, `order_status`, `created_at`, `delivery_method`, `delivery_fee`) VALUES
(1, 3, 'paul', 'paul@gmail.com', '07039836786', 'umuahia', '12.00', NULL, '0.00', 'Pending', 'Paystack', NULL, 'Pending', '2026-05-14 13:25:37', NULL, '0.00'),
(2, 4, 'apple moses', 'apple@gmail.com', '070', '2e', '24.00', NULL, '0.00', 'Pending', 'Paystack', NULL, 'Processing', '2026-05-17 10:19:25', NULL, '0.00'),
(3, 4, 'apple moses', 'apple@gmail.com', '070', '2e', '0.00', NULL, '0.00', 'Pending', 'Paystack', NULL, 'Processing', '2026-05-17 10:22:51', NULL, '0.00'),
(4, 4, 'apple moses', 'apple@gmail.com', '070', '2e', '0.00', NULL, '0.00', 'Pending', 'Paystack', NULL, 'Processing', '2026-05-17 11:12:47', NULL, '0.00'),
(5, 4, 'apple moses', 'apple@gmail.com', '070', '2e', '45.00', NULL, '0.00', 'Pending', 'Paystack', 'T385488042498837', 'Processing', '2026-05-17 11:33:26', NULL, '0.00'),
(6, 4, 'apple moses', 'apple@gmail.com', '070', '2e', '45.00', NULL, '0.00', 'Pending', 'Paystack', 'T791916464426411', 'Processing', '2026-05-17 11:37:47', NULL, '0.00'),
(7, 5, 'ok', 'ok@gmail.com', 'dd', 'dsdd', '135.00', NULL, '0.00', 'Paid', 'Paystack', 'T888186292226971', 'Processing', '2026-05-17 11:44:28', NULL, '0.00'),
(8, 5, 'ok', 'ok@gmail.com', 'dd', 'dsdd', '79.00', NULL, '0.00', 'Paid', 'Paystack', 'T495188605600211', 'Shipped', '2026-05-17 11:47:57', NULL, '0.00'),
(9, 5, 'ok', 'ok@gmail.com', 'dd', 'dsdd', '67.00', NULL, '0.00', 'Paid', 'Paystack', 'T386711235294866', 'Processing', '2026-05-17 12:05:25', NULL, '0.00'),
(10, 6, 'ozioa', 'dioka0109@gmail.com', '07039836786', 'frg', '67.00', NULL, '0.00', 'Paid', 'Paystack', 'T106494899686927', 'Processing', '2026-05-17 13:57:08', NULL, '0.00'),
(11, 8, 'dioka', 'diokaprince85@gmail.com', '08162853931', 'fhtthh', '79.00', NULL, '0.00', 'Paid', 'Paystack', 'T788109424630713', 'Processing', '2026-05-17 17:55:37', NULL, '0.00'),
(12, 9, 'hj', 'diokaprince85@gmail.com', '07039836786', 'thyth fg', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T463714917780636', 'Processing', '2026-05-17 18:07:47', NULL, '0.00'),
(13, 10, 'kk', 'diokaprince85@gmail.com', '07039836786', 'thh', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T033312026133266', 'Processing', '2026-05-17 18:12:34', NULL, '0.00'),
(14, 11, 'fg', 'diokaprince85@gmail.com', '07039836786', 'yjjyjdt', '79.00', NULL, '0.00', 'Paid', 'Paystack', 'T979662151158083', 'Processing', '2026-05-17 18:23:09', NULL, '0.00'),
(15, 12, 't', 'diokaprince85@gmail.com', '07039836786', 'thys', '79.00', NULL, '0.00', 'Paid', 'Paystack', 'T113775412469237', 'Processing', '2026-05-17 18:29:29', NULL, '0.00'),
(16, 13, 'onyebuchi', 'diokaprince85@gmail.com', '07039836786', 'umuimo', '79.00', NULL, '0.00', 'Paid', 'Paystack', 'T519797870263464', 'Processing', '2026-05-17 18:35:56', NULL, '0.00'),
(17, 13, 'onyebuchi', 'diokaprince85@gmail.com', '07039836786', 'umuimo', '103.00', NULL, '0.00', 'Paid', 'Paystack', 'T106455059300910', 'Processing', '2026-05-17 19:21:40', NULL, '0.00'),
(18, 13, 'onyebuchi', 'diokaprince85@gmail.com', '07039836786', 'umuimo', '194.00', NULL, '0.00', 'Paid', 'Paystack', 'T875412284397803', 'Processing', '2026-05-20 10:16:17', NULL, '0.00'),
(19, 14, 'ibe', 'ibe@gmail.com', '07039836786', 'yuyu', '45.00', NULL, '0.00', 'Paid', 'Paystack', 'T059168278314038', 'Processing', '2026-05-21 21:12:35', NULL, '0.00'),
(20, 14, 'ibe', 'ibe@gmail.com', '07039836786', 'yuyu', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T891198734024653', 'Processing', '2026-05-21 21:14:49', NULL, '0.00'),
(21, 15, 'moses', 'moses@gmail.com', '07039836786', 'ewef', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T742629034431281', 'Processing', '2026-05-21 21:17:36', NULL, '0.00'),
(22, 16, 'ki', 'ki@gmail.com', '07039836786', 'edwd', '67.00', NULL, '0.00', 'Paid', 'Paystack', 'T974025434641966', 'Processing', '2026-05-21 21:24:09', NULL, '0.00'),
(23, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '45.00', NULL, '0.00', 'Paid', 'Paystack', 'T141494794782012', 'Processing', '2026-05-24 00:08:37', NULL, '0.00'),
(24, 23, 'monkey', 'monkey@gmail.com', '344', 'fgg', '470.00', NULL, '0.00', 'Paid', 'Paystack', 'T308684476572228', 'Delivered', '2026-06-04 21:36:33', NULL, '0.00'),
(25, 4, 'apple moses', 'apple@gmail.com', '070', '2e', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T489340674080018', 'Processing', '2026-06-05 23:40:25', NULL, '0.00'),
(26, 25, 'Job', 'job@gmail.com', '', '', '112.00', NULL, '0.00', 'Paid', 'Paystack', 'T623977678233792', 'Pending', '2026-06-06 10:01:05', NULL, '0.00'),
(27, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '45.00', NULL, '0.00', 'Paid', 'Paystack', 'T117192966823366', 'Processing', '2026-06-06 11:04:23', NULL, '0.00'),
(28, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T526311116722386', 'Processing', '2026-06-06 11:06:38', NULL, '0.00'),
(29, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '69.00', NULL, '0.00', 'Paid', 'Paystack', 'T372901831829310', 'Processing', '2026-06-06 11:34:21', NULL, '0.00'),
(30, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '202.00', NULL, '0.00', 'Paid', 'Paystack', 'T550675811399468', 'Processing', '2026-06-06 11:36:36', NULL, '0.00'),
(31, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '12.00', NULL, '0.00', 'Paid', 'Paystack', 'T793116575116430', 'Processing', '2026-06-07 20:28:00', NULL, '0.00'),
(32, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '45.00', NULL, '0.00', 'Paid', 'Paystack', 'T698505352094075', 'Processing', '2026-06-07 20:28:30', NULL, '0.00'),
(33, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '112.00', NULL, '0.00', 'Paid', 'Paystack', 'T908638495548446', 'Processing', '2026-06-07 20:36:32', NULL, '0.00'),
(34, 19, 'aku', 'aku@gmail.com', 'rt', 'e', '2045.00', NULL, '0.00', 'Paid', 'Paystack', 'T622613911416342', 'Processing', '2026-06-07 20:46:24', NULL, '0.00'),
(35, 26, 'Aji', 'aji@gmail.com', '', '', '2207.00', NULL, '0.00', 'Paid', 'Paystack', 'T295808566103313', 'Shipped', '2026-06-07 21:39:38', NULL, '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`) VALUES
(1, 1, 1, 1, '12.00', '2026-05-14 13:25:39'),
(2, 2, 1, 2, '12.00', '2026-05-17 10:19:46'),
(3, 0, 2, 1, '45.00', '2026-05-17 11:21:01'),
(4, 0, 1, 1, '12.00', '2026-05-17 11:21:01'),
(5, 5, 2, 1, '45.00', '2026-05-17 11:33:47'),
(6, 6, 2, 1, '45.00', '2026-05-17 11:38:08'),
(7, 7, 2, 3, '45.00', '2026-05-17 11:44:49'),
(8, 8, 3, 1, '67.00', '2026-05-17 11:48:18'),
(9, 8, 4, 1, '12.00', '2026-05-17 11:48:18'),
(10, 9, 3, 1, '67.00', '2026-05-17 12:05:46'),
(11, 10, 3, 1, '67.00', '2026-05-17 13:57:29'),
(12, 11, 4, 1, '12.00', '2026-05-17 17:55:40'),
(13, 11, 3, 1, '67.00', '2026-05-17 17:55:40'),
(14, 12, 4, 1, '12.00', '2026-05-17 18:07:49'),
(15, 13, 4, 1, '12.00', '2026-05-17 18:12:39'),
(16, 15, 4, 1, '12.00', '2026-05-17 18:29:33'),
(17, 15, 3, 1, '67.00', '2026-05-17 18:29:33'),
(18, 16, 4, 1, '12.00', '2026-05-17 18:35:59'),
(19, 16, 3, 1, '67.00', '2026-05-17 18:35:59'),
(20, 17, 4, 3, '12.00', '2026-05-17 19:21:43'),
(21, 17, 3, 1, '67.00', '2026-05-17 19:21:43'),
(22, 18, 4, 5, '12.00', '2026-05-20 10:16:19'),
(23, 18, 3, 2, '67.00', '2026-05-20 10:16:19'),
(24, 19, 5, 1, '45.00', '2026-05-21 21:12:56'),
(25, 20, 4, 1, '12.00', '2026-05-21 21:15:10'),
(26, 21, 4, 1, '12.00', '2026-05-21 21:17:57'),
(27, 22, 3, 1, '67.00', '2026-05-21 21:24:30'),
(28, 23, 5, 1, '45.00', '2026-05-24 00:08:40'),
(29, 24, 3, 5, '67.00', '2026-06-04 21:36:55'),
(30, 24, 5, 3, '45.00', '2026-06-04 21:36:55'),
(31, 25, 4, 1, '12.00', '2026-06-05 23:40:28'),
(32, 26, 3, 1, '67.00', '2026-06-06 10:01:08'),
(33, 26, 5, 1, '45.00', '2026-06-06 10:01:08'),
(34, 27, 5, 1, '45.00', '2026-06-06 11:04:25'),
(35, 28, 4, 1, '12.00', '2026-06-06 11:06:41'),
(36, 29, 4, 2, '12.00', '2026-06-06 11:34:27'),
(37, 29, 5, 1, '45.00', '2026-06-06 11:34:27'),
(38, 30, 5, 3, '45.00', '2026-06-06 11:36:42'),
(39, 30, 3, 1, '67.00', '2026-06-06 11:36:42'),
(40, 31, 4, 1, '12.00', '2026-06-07 20:28:04'),
(41, 32, 5, 1, '45.00', '2026-06-07 20:28:36'),
(42, 33, 5, 1, '45.00', '2026-06-07 20:36:35'),
(43, 33, 3, 1, '67.00', '2026-06-07 20:36:35'),
(44, 34, 5, 1, '45.00', '2026-06-07 20:46:28'),
(45, 35, 5, 3, '45.00', '2026-06-07 21:39:42'),
(46, 35, 4, 6, '12.00', '2026-06-07 21:39:42');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(100) DEFAULT NULL,
  `payment_status` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `product_image` varchar(255) DEFAULT NULL,
  `featured` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `recommendation_reason` text DEFAULT NULL,
  `recommendation_tags` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `product_name`, `description`, `price`, `old_price`, `stock`, `product_image`, `featured`, `created_at`, `recommendation_reason`, `recommendation_tags`) VALUES
(1, 2, NULL, 'oi', 'oi shja', '12.00', '10.00', 0, '1.png', 0, '2026-05-14 11:40:17', NULL, NULL),
(2, 3, NULL, 'mazi', 'fgaerh', '45.00', '5.00', -2, '1a.png', 0, '2026-05-16 23:03:35', NULL, NULL),
(3, 4, NULL, 'rgrw', 'rgtaer', '67.00', '4.00', 49, 'ChatGPT Image May 15, 2026, 12_41_13 PM.png', 0, '2026-05-17 11:46:33', NULL, NULL),
(4, 2, NULL, 'tdz', 'thry', '12.00', '5.00', 29, '3.png', 0, '2026-05-17 11:47:21', NULL, NULL),
(5, 4, NULL, 'alarm', 'alarms', '45.00', '34.00', 2, 'alarm.jfif', 0, '2026-05-21 20:43:54', NULL, NULL),
(7, 2, NULL, 'COR', 'Cor 2.5litres', '500.00', '300.00', 56, 'co22.avif', 0, '2026-06-10 21:02:41', 'Because its related', 'safety');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `created_at`) VALUES
(1, 1, '4.png', '2026-05-14 11:40:17'),
(2, 2, '1e.png', '2026-05-16 23:03:35'),
(3, 3, '1a.png', '2026-05-17 11:46:33'),
(4, 4, '11.png', '2026-05-17 11:47:21'),
(5, 5, 'installing fire.jfif', '2026-05-21 20:43:54'),
(6, 0, 'cor.avif', '2026-06-10 20:20:28'),
(7, 0, 'cor.avif', '2026-06-10 20:54:25'),
(8, 6, 'cor.avif', '2026-06-10 21:00:46'),
(9, 7, 'cor.avif', '2026-06-10 21:02:41');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `project_title` varchar(255) DEFAULT NULL,
  `project_category` varchar(255) DEFAULT NULL,
  `project_description` text DEFAULT NULL,
  `project_image` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `project_title`, `project_category`, `project_description`, `project_image`, `status`, `created_at`) VALUES
(1, 'Fire alarm intsalation', 'fire alram', 'alram', '1779523859_install 2.jfif', 1, '2026-05-23 08:10:59'),
(2, 'Company Deliver', 'Fire Extinguisher', '400 5.5lte cyliner Deliverd ', '1779524190_instaal.jfif', 1, '2026-05-23 08:16:30'),
(3, 'Staff trainings', 'Fire Extinguisher', 'Training staff after installtions', '1779524715_train me.jfif', 1, '2026-05-23 08:25:15');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) DEFAULT NULL,
  `service_icon` varchar(255) DEFAULT NULL,
  `service_description` text DEFAULT NULL,
  `service_image` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `service_icon`, `service_description`, `service_image`, `status`, `category_id`) VALUES
(1, 'Equipment settng', 'fa-fire-extinguisher', 'efefef', '1779351529_fire-bg.jpg', 1, NULL),
(2, 'Fire Alarm setup', 'fa fa-bell', 'Modern fire alarm installations\r\nfor complete protection.', '1779354284_alarm.jfif', 1, 4),
(3, 'Fire safety equipments', 'fa fa-shield-alt', 'Reliable safety tools and\r\nindustrial protection equipment.', '1779367160_safety.jfif', 1, NULL),
(4, 'Installation Services', 'fa fa-tools', 'Professional installation\r\nof fire safety systems and devices.', '1779370665_installing fire.jfif', 1, NULL),
(5, 'Book Services', 'fa fa-sync', 'Refilling & Maintenance', '1779390972_images (1).jfif', 1, NULL),
(6, 'Fire Safety Trainings', 'fa fa-user-shield', 'Staff fire safety orientation\r\nand emergency preparedness training.', '1779391164_train.jfif', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `service_messages`
--

CREATE TABLE `service_messages` (
  `id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `sender_type` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` int(11) DEFAULT 0,
  `attachment` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_messages`
--

INSERT INTO `service_messages` (`id`, `request_id`, `sender_type`, `message`, `created_at`, `is_read`, `attachment`) VALUES
(1, 13, 'admin', 'hello', '2026-05-26 11:06:14', 1, NULL),
(2, 13, 'customer', 'hi', '2026-05-26 11:13:08', 1, NULL),
(3, 13, 'customer', 'hi', '2026-05-26 11:53:37', 1, NULL),
(4, 13, 'customer', 'ok', '2026-05-26 11:59:23', 1, NULL),
(5, 13, 'customer', 'csan', '2026-05-26 12:19:49', 1, '1779797989_dfgh.PNG'),
(6, 13, 'admin', 'alright', '2026-05-26 12:20:39', 1, ''),
(7, 13, 'customer', 'csan', '2026-05-26 12:20:45', 1, '1779798045_dfgh.PNG'),
(8, 13, 'customer', 'csan', '2026-05-26 13:20:40', 1, '1779801640_dfgh.PNG'),
(9, 14, 'customer', 'hi', '2026-05-26 14:08:32', 1, ''),
(10, 14, 'admin', 'hello', '2026-05-26 14:31:02', 1, ''),
(11, 14, 'customer', 'hi', '2026-05-26 14:38:30', 1, ''),
(12, 14, 'admin', 'hello', '2026-05-26 14:40:39', 1, ''),
(13, 14, 'customer', 'ok', '2026-05-27 07:39:48', 1, ''),
(14, 14, 'admin', 'hj', '2026-05-27 07:42:32', 1, ''),
(15, 14, 'admin', 'hj', '2026-05-27 07:43:47', 1, ''),
(16, 14, 'admin', 'hj', '2026-05-27 07:50:18', 1, ''),
(17, 14, 'admin', 'hj', '2026-05-27 21:03:38', 1, ''),
(18, 14, 'customer', 'ok', '2026-05-27 21:39:12', 1, ''),
(19, 14, 'admin', 'hhh', '2026-05-27 21:40:20', 1, ''),
(20, 14, 'admin', 'gerg', '2026-05-27 21:40:59', 1, ''),
(21, 15, 'customer', 'ghj', '2026-05-29 13:18:55', 1, ''),
(22, 16, 'admin', 'hi', '2026-06-07 21:43:26', 1, ''),
(23, 16, 'customer', 'Hhhkk', '2026-06-07 21:44:01', 1, ''),
(24, 16, 'admin', 'bnbnbnbn', '2026-06-07 21:45:02', 1, ''),
(25, 16, 'admin', 'bnbnbnbn', '2026-06-07 21:49:32', 1, ''),
(26, 16, 'admin', 'bnbnbnbn', '2026-06-07 21:49:42', 1, ''),
(27, 16, 'admin', 'bnbnbnbn', '2026-06-07 21:49:45', 1, ''),
(28, 16, 'admin', 'bnbnbnbn', '2026-06-07 21:58:47', 1, ''),
(29, 16, 'admin', 'bnbnbnbn', '2026-06-07 22:01:36', 1, ''),
(30, 16, 'customer', 'Hhhhh', '2026-06-07 22:02:24', 1, ''),
(31, 16, 'admin', 'hjh', '2026-06-07 22:02:39', 1, ''),
(32, 16, 'customer', 'Hhhhh', '2026-06-07 22:03:02', 1, ''),
(33, 16, 'customer', 'Hhhhh', '2026-06-07 22:03:12', 1, ''),
(34, 16, 'customer', 'Hhhhh', '2026-06-07 22:03:23', 1, ''),
(35, 16, 'customer', 'Ghjj', '2026-06-07 22:03:38', 1, ''),
(36, 16, 'customer', 'hh', '2026-06-07 22:05:31', 1, ''),
(37, 16, 'customer', 'hh', '2026-06-07 22:10:13', 1, ''),
(38, 16, 'customer', 'hh', '2026-06-07 22:12:45', 1, ''),
(39, 16, 'customer', 'Ghjj', '2026-06-07 22:12:59', 1, ''),
(40, 16, 'customer', 'Hjjj', '2026-06-07 22:13:09', 1, ''),
(41, 16, 'customer', 'Fff', '2026-06-07 22:14:51', 1, '1780870491_IMG_20260508_120518_035.jpg'),
(42, 16, 'customer', 'hh', '2026-06-08 08:55:00', 1, ''),
(43, 16, 'admin', 'hi', '2026-06-10 19:37:41', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `service_needed` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_completed` int(11) DEFAULT 0,
  `technician_id` int(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `service_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`id`, `customer_id`, `full_name`, `email`, `phone`, `location`, `service_needed`, `message`, `admin_reply`, `status`, `created_at`, `is_completed`, `technician_id`, `appointment_date`, `appointment_time`, `service_amount`) VALUES
(1, NULL, 'Paul', 'p@gmail.com', '07039836786', 'aba', 'Fire Safety Inspection', 'rgaerg', NULL, 'Pending', '2026-05-25 08:43:56', 0, NULL, NULL, NULL, NULL),
(2, NULL, 'Paul', 'p@gmail.com', '07039836786', 'aba', 'Fire Safety Inspection', 'rgaerg', NULL, 'Pending', '2026-05-25 08:49:05', 0, NULL, NULL, NULL, NULL),
(3, NULL, 'Paule', 'pp@gmail.com', '07039836786t', 'aba', 'Fire Safety Inspection', 'rgaerg', NULL, 'Pending', '2026-05-25 08:51:18', 0, NULL, NULL, NULL, NULL),
(4, NULL, 'Paule', 'pp@gmail.com', '07039836786t', 'aba', 'Fire Safety Inspection', 'rgaerg', NULL, 'Pending', '2026-05-25 08:53:36', 0, NULL, NULL, NULL, NULL),
(5, NULL, 'tom', 'tom@gmail.com', '45q', 'ghh', 'Emergency Fire Support', 'hh', NULL, 'Pending', '2026-05-25 08:56:18', 0, NULL, NULL, NULL, NULL),
(6, NULL, 'tom', 'tom@gmail.com', '45q', 'ghh', 'Emergency Fire Support', 'hh', NULL, 'Pending', '2026-05-25 08:59:01', 0, NULL, NULL, NULL, NULL),
(7, NULL, 'tom', 'tom@gmail.com', '45q', 'ghh', 'Emergency Fire Support', 'hh', NULL, 'Pending', '2026-05-25 08:59:15', 0, NULL, NULL, NULL, NULL),
(8, NULL, 'tom', 'tom@gmail.com', '45q', 'ghh', 'Emergency Fire Support', 'hh', NULL, 'Pending', '2026-05-25 09:03:22', 0, NULL, NULL, NULL, NULL),
(9, NULL, 'tom', 'tom@gmail.com', '45q', 'ghh', 'Emergency Fire Support', 'hh', NULL, 'Pending', '2026-05-25 09:03:29', 0, NULL, NULL, NULL, NULL),
(10, NULL, 'gg', 'bottle@gmail.com', '789', 'lagos', 'Staff Fire Training', 'dvv', NULL, 'Pending', '2026-05-25 09:04:28', 0, NULL, NULL, NULL, NULL),
(11, NULL, 'gg', 'bottle@gmail.com', '789', 'lagos', 'Staff Fire Training', 'dvv', NULL, 'Pending', '2026-05-25 12:46:33', 0, NULL, NULL, NULL, NULL),
(12, 22, 'happiness', 'happines@gmail.com', '23445', 'aba', 'Fire Extinguisher Maintenance', 'dvrbh', NULL, 'Pending', '2026-05-25 14:43:30', 0, NULL, NULL, NULL, NULL),
(13, 23, 'monkey', 'monkey@gmail.com', '456', 'ghh', 'Fire Alarm Installation', 'monkey', 'ok', 'Pending', '2026-05-25 15:15:08', 0, 0, '2026-05-31', '14:14:00', '7859.00'),
(14, 24, 'prince', 'dioka0109@gmail.com', '08162853931', 'lagos', 'Fire Alarm Installation', 'can i have  fire extinguisher', NULL, 'Pending', '2026-05-26 14:00:20', 0, 2, '0000-00-00', '18:10:00', '56.00'),
(15, 23, 'hero', 'hero@gmail.com', '134634', 'aba', 'Fire Alarm Installation', 'fbzdf', NULL, 'Processing', '2026-05-29 13:17:03', 0, 2, '2026-05-20', '14:22:00', '45.00'),
(16, 26, 'Aji', 'aji@gmail.com', '07039836786', 'Lagos', 'Emergency Fire Support', 'Hell', NULL, 'Pending', '2026-06-07 21:42:36', 0, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `site_email` varchar(255) DEFAULT NULL,
  `site_phone` varchar(100) DEFAULT NULL,
  `site_address` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `about_image` varchar(255) DEFAULT NULL,
  `about_text` text DEFAULT NULL,
  `whatsapp_number` varchar(30) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `emergency_title` varchar(255) DEFAULT NULL,
  `emergency_description` text DEFAULT NULL,
  `gmail_username` varchar(255) DEFAULT NULL,
  `gmail_app_password` varchar(255) DEFAULT NULL,
  `paystack_public_key` text DEFAULT NULL,
  `paystack_secret_key` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `site_email`, `site_phone`, `site_address`, `logo`, `created_at`, `about_image`, `about_text`, `whatsapp_number`, `facebook_link`, `instagram_link`, `twitter_link`, `youtube_link`, `emergency_title`, `emergency_description`, `gmail_username`, `gmail_app_password`, `paystack_public_key`, `paystack_secret_key`) VALUES
(1, 'DEYOUNG FIRE SERVICE', 'admin@gmail.comjkj', '08162853931', 'No. 1 Adesanya street. Beside Eco bank', NULL, '2026-05-14 11:22:48', 'fire-bg.jpg', 'We provide premium quality sewing machines, industrial machines, embroidery systems, and sewing accessories at affordable prices. Our products are trusted by professionals, fashion designers, and tailoring businesse.', '2347039836786', 'https://www.facebook.com/share/1BSqDx627X/', 'https://instagram.com/', 'https://twitter.com/', 'https://youtube.com/', '🚨 Need Urgent Fire Protection?', 'Our emergency response team is available\r\n24/7 for fire safety support,\r\nequipment installation and rapid assistance.', 'princedioka@gmail.com', 'kntlbtynuporwxml', 'pk_test_ea1685256d9a86ebf7f5dd27a1604ac63d067bc6', 'sk_test_0279094f8a1ffe66454480ef61014cf11cf1c9f0');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_addresses`
--

CREATE TABLE `shipping_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shipping_locations`
--

CREATE TABLE `shipping_locations` (
  `id` int(11) NOT NULL,
  `state_name` varchar(150) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipping_locations`
--

INSERT INTO `shipping_locations` (`id`, `state_name`, `delivery_fee`, `status`) VALUES
(1, 'Lagos', '2000.00', 1),
(2, 'Abuja', '3500.00', 1),
(3, 'Port Harcourt', '4000.00', 1),
(4, 'Kano', '4500.00', 1),
(5, 'Ibadan', '2500.00', 1),
(7, 'Abia', '4500.00', 1),
(8, 'imo', '1200.00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `image`, `button_text`, `button_link`, `status`, `created_at`) VALUES
(4, 'latest Dear', 'good for your home', '2.png', 'lets shop', 'shop.php', 1, '2026-05-14 12:20:06'),
(5, 'mm', 'tghbrt', '1f.png', 'lets shop', 'shop.php', 1, '2026-05-16 22:42:55'),
(6, 'Fire Extinguisher', 'Fire exting\r\ndsggghg\r\ndhj', 'fire extin.png', 'Check it out', 'shop.php', 1, '2026-05-21 07:26:33'),
(7, 'Ext', 'rgrgrtn\r\nyhyht', 'fire-bg.jpg', 'Lets Shop', 'shop.php', 1, '2026-05-21 07:27:41');

-- --------------------------------------------------------

--
-- Table structure for table `stats`
--

CREATE TABLE `stats` (
  `id` int(11) NOT NULL,
  `stat_number` varchar(255) DEFAULT NULL,
  `stat_title` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stats`
--

INSERT INTO `stats` (`id`, `stat_number`, `stat_title`, `status`) VALUES
(1, '5000+', 'Protected clients', 1);

-- --------------------------------------------------------

--
-- Table structure for table `technicians`
--

CREATE TABLE `technicians` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `technicians`
--

INSERT INTO `technicians` (`id`, `full_name`, `email`, `phone`, `specialization`, `created_at`) VALUES
(1, 'Prince', 'dioka0109@gmail.com', '07039836786', 'fire alarm', '2026-05-27 21:38:38'),
(2, 'Paul', 'paul@gmail.com', '777', '', '2026-05-27 21:49:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(50) DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `address`, `password`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '08000000000', 'Nigeria', 'admin123', 'admin', '2026-05-14 11:22:48'),
(3, 'paul', 'paul@gmail.com', '07039836786', 'umuahia', '$2y$10$Q9T63x8WPCmsPi7zUTQqY.OW2e3fskN0ofnJ4nlIhY33v3VAnvIMu', 'customer', '2026-05-14 13:24:24'),
(4, 'apple moses', 'apple@gmail.com', '070', '2e', '$2y$10$KUSzxwOc/hz6chLTnb/TZ.rMwt4dapJL3OifMagujfv1WgOnlgDIO', 'customer', '2026-05-17 10:18:32'),
(5, 'ok', 'ok@gmail.com', 'dd', 'dsdd', '$2y$10$yNIYPe.Qf4StYQQ0ibNKcO.hvcnDJ5L0WeDbr/iFTbOsFc6/8tvAa', 'customer', '2026-05-17 11:43:06'),
(6, 'ozioa', 'dioka0109@gmail.com', '07039836786', 'frg', '$2y$10$1MNcLTv9gUHXWNn4/F5NpOJZ8CP87z2UQM6JFwWlv74V8Mlbgyzw6', 'customer', '2026-05-17 13:56:16'),
(13, 'onyebuchi', 'diokaprince85@gmail.com', '07039836786', 'umuimo', '$2y$10$cfuEFzhfsilN7Iox9R9Ss.lXCfbkpAc1QO9X5vD.IKiGBufGwQJva', 'customer', '2026-05-17 18:34:13'),
(14, 'ibe', 'ibe@gmail.com', '07039836786', 'yuyu', '$2y$10$YnKb7Oe2eq.Vtq4kkPvim.aYgt38i1MfXfXHeHMNzz0kicsnQnng2', 'customer', '2026-05-21 21:11:29'),
(15, 'moses', 'moses@gmail.com', '07039836786', 'ewef', '$2y$10$E8nC0wzPccXNLjeLh4e.0.rRYAym4dCjY7VUiTHHQVwtGuzREz3Mi', 'customer', '2026-05-21 21:16:47'),
(16, 'ki', 'ki@gmail.com', '07039836786', 'edwd', '$2y$10$vGprVvMxg21RYytnobdAvuEaB7qSvdrL2gI24tIQCoFZ4MUmlcvb2', 'customer', '2026-05-21 21:23:32'),
(17, 'amy', 'amy@gmail.com', '355', NULL, 'amy', 'customer', '2026-05-23 23:18:37'),
(18, 'udo', 'udo@gmail.com', NULL, NULL, '$2y$10$2tug.6X2k6/lHdu9ZWrOA.4FXkRUts27cavQPJgrmZpKePrP/edwC', 'customer', '2026-05-23 23:46:14'),
(19, 'aku', 'aku@gmail.com', 'rt', 'e', '$2y$10$NbYgoJTXETDXMEZ.BXoGCO0xYXnSfYGHm.PMFiCgFv2ofIrOPqjSa', 'customer', '2026-05-24 00:00:49'),
(20, 'epe rr', 'r@gmail.com', NULL, NULL, '$2y$10$8iLJv5Dw/ujV0ZUIYFQET.tdbqkU38SiX/Yaojqav6eBjsWLsf9b.', 'customer', '2026-05-24 00:06:52'),
(21, 'emma', 'tom@gmail.com', NULL, NULL, '$2y$10$U5GGr36O1VVSRjC7H05OLeyR24DhznHC3oz4dHahOGFwHnQHnUrZy', 'customer', '2026-05-25 08:56:57'),
(22, 'happiness', 'happiness@gmail.com', '12344', NULL, '$2y$10$Hqc5pQ8ldEadUS/NFQbbT.oVRwnVaMOVpj2yS0PQxh06rX.u7/GxG', 'customer', '2026-05-25 14:43:30'),
(23, 'monkey', 'monkey@gmail.com', '344', 'fgg', '$2y$10$KI9NQbTvxtBYpx.0xpw58eP0IYIxFQK4fi1yz/.pRLFtziWuwJ1UC', 'customer', '2026-05-25 15:15:07'),
(24, 'princess dioka', 'diokaprincess2016@gmail.com', '00087', NULL, '$2y$10$SblEi3X5n.KI3590zf8Qm.mlvOtoToz3dS0yK.2q.ZbilpS7jqO/O', 'customer', '2026-05-26 14:00:20'),
(25, 'Job', 'job@gmail.com', '', '', '$2y$10$gwUjKRy6pizqkvXztgWzcuX8FgBkpcKUVNwOmYuyS9F225xTMs29.', 'customer', '2026-06-06 09:52:19'),
(26, 'Aji', 'aji@gmail.com', '', '', '$2y$10$MoBEZB5NcSHj8Yqn1btekeqRyb5BLRTxH2xgFHlr4AiUxYPtNQLaa', 'customer', '2026-06-07 21:35:09'),
(27, 'dd', 'dd@gmail.com', NULL, NULL, '$2y$10$ioZj7C05PH3nSit73HbxhOdJneqIlO.qzRUCKgl3H1jf8RIr1/u5G', 'customer', '2026-06-10 19:59:11');

-- --------------------------------------------------------

--
-- Table structure for table `why_choose_us`
--

CREATE TABLE `why_choose_us` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(1, 16, 5, '2026-05-23 19:52:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_logos`
--
ALTER TABLE `client_logos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_messages`
--
ALTER TABLE `service_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shipping_locations`
--
ALTER TABLE `shipping_locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technicians`
--
ALTER TABLE `technicians`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `why_choose_us`
--
ALTER TABLE `why_choose_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `client_logos`
--
ALTER TABLE `client_logos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `service_messages`
--
ALTER TABLE `service_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shipping_locations`
--
ALTER TABLE `shipping_locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `technicians`
--
ALTER TABLE `technicians`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `why_choose_us`
--
ALTER TABLE `why_choose_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
