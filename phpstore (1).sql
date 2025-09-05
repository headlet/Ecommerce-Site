-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 18, 2025 at 10:13 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `phpstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(30) DEFAULT NULL,
  `password` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin123@gmail.com', 'admin456');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(27, 'T-shirts', '2025-06-15 14:43:14', '2025-06-15 14:43:14'),
(28, 'Shirts', '2025-06-15 14:43:23', '2025-06-15 14:43:23'),
(29, 'Hoodies', '2025-06-15 14:44:03', '2025-06-15 14:44:03'),
(30, 'Sweaters', '2025-06-15 14:44:10', '2025-06-15 14:44:10'),
(31, 'Sweatshirts', '2025-06-15 14:44:22', '2025-06-15 14:44:22'),
(32, 'Jeans', '2025-06-15 14:44:37', '2025-06-15 14:44:37'),
(33, 'Shorts', '2025-06-15 14:44:43', '2025-06-15 14:44:43'),
(34, 'Jackets', '2025-06-15 14:44:55', '2025-06-15 14:44:55'),
(35, 'Formal Wear', '2025-07-02 15:32:37', '2025-07-02 15:32:37'),
(36, 'Eyewear and Scarves', '2025-07-02 15:35:50', '2025-07-02 15:35:50'),
(37, 'HeadWear', '2025-07-02 15:40:00', '2025-07-02 15:40:00'),
(38, 'Casual', '2025-07-02 15:43:57', '2025-07-02 15:43:57'),
(39, 'Watches', '2025-07-02 15:47:48', '2025-07-02 15:47:48'),
(40, 'Top', '2025-07-02 15:53:10', '2025-07-02 15:53:10'),
(41, 'Bags and Backpacks', '2025-07-02 15:58:43', '2025-07-02 15:58:43'),
(44, 'Shoes', '2025-07-10 05:15:08', '2025-07-10 05:15:08');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive','blocked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `password`, `status`, `created_at`, `last_login`) VALUES
(4, 'Ajay Bhayadyo', 'abhayadyo@gmail.com', '9861287654', 'Adarsha,bkt', '$2y$10$oK1e9rZkp7WFWQ6ejN0N3eWF3a3/I0wTgrLoTmeJdEbi1iA8LkmaC', 'active', '2025-05-16 09:47:41', '2025-07-18 08:00:12'),
(5, 'Ajay Bhayadyo', 'professionalskill6@gmail.com', '9861287654', 'Adarsha', '$2y$10$wzZLecUdiri4VW4OskdF3eY3MXYaZGX4zjmFra6J8uD.3s/JvN482', 'active', '2025-05-16 11:51:49', NULL),
(6, 'User Name', 'user@gmail.com', '123456789', 'ktm', '$2y$10$ldMLRGmyJ3crqNjhWYlr6OMC5abIAZB59pwiakYUczh12e4qNzDni', 'active', '2025-05-17 13:40:03', NULL),
(7, 'Ajay Bhayadyo', 'abhayadyo2@gmail.com', '9861287654', 'Adk', '$2y$10$RWB.PwSZBY1daPJaw6HA.u0J7JWqw3MUkEvOef3tTkkVHdHL49as.', 'active', '2025-07-18 08:01:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `address` varchar(50) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `total` int(20) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(49, 31, 1, 1, '2025-05-16 09:58:27', '2025-05-16 09:58:27'),
(50, 32, 1, 4, '2025-05-18 11:50:38', '2025-05-18 11:50:38'),
(51, 33, 2, 1, '2025-05-18 11:51:04', '2025-05-18 11:51:04'),
(52, 34, 1, 1, '2025-05-18 12:05:53', '2025-05-18 12:05:53'),
(53, 35, 1, 1, '2025-05-18 12:12:01', '2025-05-18 12:12:01'),
(54, 36, 1, 1, '2025-05-18 12:12:09', '2025-05-18 12:12:09');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `picture` varchar(50) DEFAULT NULL,
  `description` mediumtext DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `total_views` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `picture`, `description`, `category_id`, `created_at`, `updated_at`, `total_views`) VALUES
(21, 'Classic Essential Denim Jeans', 3200, '../uploads/product_684ee367532647.52606201.jpg', 'Discover your perfect fit with our Classic Essential Denim Jeans, a timeless staple for any wardrobe. Made from durable and comfortable denim, these jeans are designed for everyday wear. Available in a variety of washes, from a light, sun-bleached blue to a deep and classic dark indigo, there\'s a pair to match any style or occasion. The traditional five-pocket design offers practicality, making these jeans as functional as they are fashionable.', 32, '2025-06-15 15:14:47', '2025-07-18 08:01:23', 28),
(23, 'Short-Sleeve Crop Top', 1500, '../uploads/product_684ef044333fd2.30088371.jpg', 'An absolute wardrobe essential, this black short-sleeve crop top is the perfect foundation for countless outfits. Made from a soft, form-fitting fabric, it features a classic crew neck and a cropped hem that pairs perfectly with high-waisted jeans, skirts, or shorts. Its simplicity makes it incredibly versatile for both casual day looks and dressier evening ensembles.', 27, '2025-06-15 16:09:40', '2025-07-14 08:53:57', 19),
(24, 'Cotton Hoodies', 2500, '../uploads/product_684ef2bb778749.83901000.jpg', 'Sink into supreme comfort with this ultra-soft hoodie. Crafted for warmth and a relaxed fit, it\'s the ultimate essential for chilly days and laid-back evenings. Featuring a spacious hood and a convenient kangaroo pocket, it\'s designed for both style and practicality.', 29, '2025-06-15 16:20:11', '2025-07-02 16:28:45', 12),
(25, 'Gentleman\'s Plaid Blazer', 8500, '../uploads/product_686551aa12b563.20777902.jpg', 'This sophisticated ensemble features a distinguished grey plaid blazer, perfect for adding a touch of classic style to any wardrobe. It\'s paired with a crisp white pleated shirt and a smart grey V-neck cardigan, offering a layered look suitable for semi-formal or business casual occasions. The model completes the look with a stylish black beret.', 35, '2025-07-02 15:35:06', '2025-07-02 16:32:40', 2),
(26, 'category', 2800, '../uploads/product_6865534594dac6.56166058.jpg', 'Elevate your everyday style with this chic accessory set. Featuring classic black aviator sunglasses and a trendy black and white patterned neck scarf, this combination adds a touch of sophistication and flair to any outfit.', 36, '2025-07-02 15:37:23', '2025-07-14 08:54:01', 2),
(27, 'category', 950, '../uploads/product_6865531b4a6d61.27945183.jpg', 'A versatile and timeless black baseball cap, ideal for casual wear, sports, or simply as a sun protector. Its minimalist design ensures it pairs well with any casual outfit.', 37, '2025-07-02 15:41:15', '2025-07-02 16:32:48', 1),
(28, 'Shirt & Olive Trousers', 6200, '../uploads/product_6865547a0b8254.03009990.jpg', 'A contemporary outfit for the modern man, featuring a clean white long-sleeve shirt with subtle black button detailing, paired with stylish slim-fit olive green trousers. This versatile look is perfect for daily wear, office settings, or casual outings.', 38, '2025-07-02 15:47:06', '2025-07-02 16:32:51', 1),
(29, 'Minimalist Analog Watch', 12000, '../uploads/product_686555b1273eb2.54621596.jpg', 'A sleek and elegant timepiece from SKAGEN, featuring a clean white dial with minimalist hour markers and a classic black leather strap. Perfect for those who appreciate understated sophistication.', 39, '2025-07-02 15:52:17', '2025-07-14 08:53:49', 1),
(30, 'V-Neck Wrap Dress', 7500, '../uploads/product_686556da400721.86158441.jpg', 'This flattering black wrap dress features a stylish V-neckline and long sleeves, designed to create an elegant and sophisticated silhouette. Ideal for evening events, semi-formal gatherings, or a chic dinner out.', 40, '2025-07-02 15:57:14', '2025-07-14 08:54:05', 2),
(31, 'Casual Grey Backpack', 5500, '../uploads/product_686557b3ef7e43.55687205.jpg', 'A functional and stylish grey backpack from Herschel Supply Co., perfect for daily commutes, school, or casual travel. Its simple design and ample storage make it a versatile essential.', 41, '2025-07-02 16:00:51', '2025-07-02 16:32:32', 3),
(32, 'T-Shirt & Ripped Jeans', 4800, '../uploads/product_686559cbb109f4.97934540.jpg', 'Embrace urban style with this vibrant orange t-shirt and trendy ripped light wash jeans combination. A comfortable and fashionable choice for a relaxed day out in the city.', 38, '2025-07-02 16:09:47', '2025-07-02 16:32:56', 1),
(33, 'Black Crop Top', 1200, '../uploads/product_68655be8122dd2.81007989.jpg', 'A versatile and stylish black crop top, perfect for casual wear, layering, or as a foundational piece for various outfits. Its simple design makes it a wardrobe staple.', 40, '2025-07-02 16:18:48', '2025-07-03 00:45:33', 3),
(34, 'category', 9500, '../uploads/product_68655d8f105630.23779827.jpg', 'A classic houndstooth blazer in muted tones, offering a sophisticated and timeless look. Paired with a contemporary double-ring belt, it\'s perfect for smart casual or business casual occasions.', 35, '2025-07-02 16:25:51', '2025-07-03 00:45:45', 5);

-- --------------------------------------------------------

--
-- Table structure for table `product_features`
--

CREATE TABLE `product_features` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `feature_name` varchar(50) NOT NULL,
  `feature_value` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_features`
--

INSERT INTO `product_features` (`id`, `product_id`, `feature_name`, `feature_value`, `created_at`, `updated_at`) VALUES
(79, 21, 'Gender', 'Women', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(80, 21, 'Style', 'Travelwear', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(81, 21, 'Color Tone', 'Dark-colored', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(82, 21, 'Size', 'L / XL / XXL', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(83, 21, 'Material', 'Denim', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(84, 21, 'Season', 'All Season', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(85, 21, 'category', 'Jeans', '2025-06-15 15:14:47', '2025-06-15 15:14:47'),
(102, 23, 'Gender', 'Women', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(103, 23, 'Style', 'Casual', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(104, 23, 'Color Tone', 'Dark-colored', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(105, 23, 'Size', 'L / XL', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(106, 23, 'Material', 'Cotton', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(107, 23, 'Season', 'All Season', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(108, 23, 'category', 'T-shirts', '2025-06-15 16:09:40', '2025-06-15 16:09:40'),
(109, 24, 'Gender', 'Men', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(110, 24, 'Style', 'Casual', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(111, 24, 'Color Tone', 'Dark-colored', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(112, 24, 'Size', 'L / XL / XXL', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(113, 24, 'Material', 'Cotten', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(114, 24, 'Season', 'Winter', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(115, 24, 'category', 'Hoodies', '2025-06-15 16:20:11', '2025-06-15 16:20:11'),
(123, 25, 'Gender', 'Male', '2025-07-02 15:35:06', '2025-07-02 15:35:06'),
(124, 25, 'Style', 'Business Casual,', '2025-07-02 15:35:06', '2025-07-02 15:35:06'),
(125, 25, 'Color Tone', 'Grey', '2025-07-02 15:35:06', '2025-07-02 15:35:06'),
(126, 25, 'Size', 'S, M, L, XL', '2025-07-02 15:35:06', '2025-07-02 15:35:06'),
(127, 25, 'Material', 'Wool blend', '2025-07-02 15:35:06', '2025-07-02 15:35:06'),
(128, 25, 'category', 'Formal Wear', '2025-07-02 15:35:06', '2025-07-02 15:35:06'),
(140, 26, 'Gender', 'Women', '2025-07-02 15:41:57', '2025-07-02 15:41:57'),
(141, 26, 'Style', 'Casual Chic', '2025-07-02 15:41:57', '2025-07-02 15:41:57'),
(142, 26, 'Color Tone', 'Black', '2025-07-02 15:41:57', '2025-07-02 15:41:57'),
(143, 26, 'Size', 'One size', '2025-07-02 15:41:57', '2025-07-02 15:41:57'),
(144, 26, 'Material', 'Metal', '2025-07-02 15:41:57', '2025-07-02 15:41:57'),
(145, 26, 'category', 'Eyewear and Scarves', '2025-07-02 15:41:57', '2025-07-02 15:41:57'),
(146, 28, 'Gender', 'Male', '2025-07-02 15:47:06', '2025-07-02 15:47:06'),
(147, 28, 'Style', 'Casual', '2025-07-02 15:47:06', '2025-07-02 15:47:06'),
(148, 28, 'Color Tone', 'White', '2025-07-02 15:47:06', '2025-07-02 15:47:06'),
(149, 28, 'Size', 'S,M,L,XL', '2025-07-02 15:47:06', '2025-07-02 15:47:06'),
(150, 28, 'Material', 'Cotton blend', '2025-07-02 15:47:06', '2025-07-02 15:47:06'),
(151, 28, 'category', 'Casual', '2025-07-02 15:47:06', '2025-07-02 15:47:06'),
(152, 29, 'Gender', 'Unisex', '2025-07-02 15:52:17', '2025-07-02 15:52:17'),
(153, 29, 'Style', 'Classic', '2025-07-02 15:52:17', '2025-07-02 15:52:17'),
(154, 29, 'Color Tone', 'Silver', '2025-07-02 15:52:17', '2025-07-02 15:52:17'),
(155, 29, 'Size', '20-30mm', '2025-07-02 15:52:17', '2025-07-02 15:52:17'),
(156, 29, 'Material', 'Stainless Steel', '2025-07-02 15:52:17', '2025-07-02 15:52:17'),
(157, 29, 'category', 'Watches', '2025-07-02 15:52:17', '2025-07-02 15:52:17'),
(158, 30, 'Gender', 'Female', '2025-07-02 15:57:14', '2025-07-02 15:57:14'),
(159, 30, 'Style', 'Cocktail', '2025-07-02 15:57:14', '2025-07-02 15:57:14'),
(160, 30, 'Color Tone', 'Solid Black', '2025-07-02 15:57:14', '2025-07-02 15:57:14'),
(161, 30, 'Size', 'S,M,L,XL', '2025-07-02 15:57:14', '2025-07-02 15:57:14'),
(162, 30, 'Material', 'Polyester Blend', '2025-07-02 15:57:14', '2025-07-02 15:57:14'),
(163, 30, 'category', 'Top', '2025-07-02 15:57:14', '2025-07-02 15:57:14'),
(164, 31, 'Gender', 'Unisex', '2025-07-02 16:00:51', '2025-07-02 16:00:51'),
(165, 31, 'Style', 'Everyday', '2025-07-02 16:00:51', '2025-07-02 16:00:51'),
(166, 31, 'Color Tone', 'Heather Grey', '2025-07-02 16:00:51', '2025-07-02 16:00:51'),
(167, 31, 'Size', '15-20L', '2025-07-02 16:00:51', '2025-07-02 16:00:51'),
(168, 31, 'Material', 'Fabric', '2025-07-02 16:00:52', '2025-07-02 16:00:52'),
(169, 31, 'category', 'Bags and Backpacks', '2025-07-02 16:00:52', '2025-07-02 16:00:52'),
(170, 32, 'Gender', 'Female', '2025-07-02 16:09:47', '2025-07-02 16:09:47'),
(171, 32, 'Style', 'Streetwear', '2025-07-02 16:09:47', '2025-07-02 16:09:47'),
(172, 32, 'Color Tone', 'Orange', '2025-07-02 16:09:47', '2025-07-02 16:09:47'),
(173, 32, 'Size', 'S,M,L,XL', '2025-07-02 16:09:47', '2025-07-02 16:09:47'),
(174, 32, 'Material', 'Cotton', '2025-07-02 16:09:47', '2025-07-02 16:09:47'),
(175, 32, 'category', 'Casual', '2025-07-02 16:09:47', '2025-07-02 16:09:47'),
(176, 27, 'Gender', 'Unisex', '2025-07-02 16:14:28', '2025-07-02 16:14:28'),
(177, 27, 'Style', 'Casual', '2025-07-02 16:14:28', '2025-07-02 16:14:28'),
(178, 27, 'Color Tone', 'Solid Black', '2025-07-02 16:14:28', '2025-07-02 16:14:28'),
(179, 27, 'Material', 'Cotton Twill', '2025-07-02 16:14:28', '2025-07-02 16:14:28'),
(180, 27, 'category', 'Eyewear and Scarves', '2025-07-02 16:14:28', '2025-07-02 16:14:28'),
(181, 33, 'Gender', 'Female', '2025-07-02 16:18:48', '2025-07-02 16:18:48'),
(182, 33, 'Style', 'Casual', '2025-07-02 16:18:48', '2025-07-02 16:18:48'),
(183, 33, 'Color TOne', 'Solid Black', '2025-07-02 16:18:48', '2025-07-02 16:18:48'),
(184, 33, 'Size', 'S,M,L', '2025-07-02 16:18:48', '2025-07-02 16:18:48'),
(185, 33, 'Material', 'Cotton Blend', '2025-07-02 16:18:48', '2025-07-02 16:18:48'),
(186, 33, 'category', 'Top', '2025-07-02 16:18:48', '2025-07-02 16:18:48'),
(193, 34, 'Gender', 'Female', '2025-07-02 16:32:07', '2025-07-02 16:32:07'),
(194, 34, 'Style', 'Casual', '2025-07-02 16:32:07', '2025-07-02 16:32:07'),
(195, 34, 'Color Tone', 'White', '2025-07-02 16:32:07', '2025-07-02 16:32:07'),
(196, 34, 'Size', 'S, M, L', '2025-07-02 16:32:07', '2025-07-02 16:32:07'),
(197, 34, 'Material', 'Wool Blend', '2025-07-02 16:32:07', '2025-07-02 16:32:07'),
(198, 34, 'category', 'Bags and Backpacks', '2025-07-02 16:32:07', '2025-07-02 16:32:07');

-- --------------------------------------------------------

--
-- Table structure for table `product_views`
--

CREATE TABLE `product_views` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `view_count` int(11) NOT NULL DEFAULT 1,
  `last_viewed` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_views`
--

INSERT INTO `product_views` (`id`, `customer_id`, `product_id`, `view_count`, `last_viewed`) VALUES
(77, 4, 21, 27, '2025-07-03 02:41:37'),
(140, 4, 23, 19, '2025-07-14 08:53:57'),
(154, 4, 24, 12, '2025-07-02 16:28:45'),
(191, 4, 25, 2, '2025-07-02 16:32:40'),
(192, 4, 31, 3, '2025-07-02 16:32:32'),
(194, 4, 34, 5, '2025-07-03 00:45:45'),
(200, 4, 26, 2, '2025-07-14 08:54:01'),
(201, 4, 27, 1, '2025-07-02 16:32:48'),
(202, 4, 28, 1, '2025-07-02 16:32:51'),
(203, 4, 32, 1, '2025-07-02 16:32:56'),
(205, 4, 33, 3, '2025-07-03 00:45:33'),
(206, 4, 30, 2, '2025-07-14 08:54:05'),
(218, 4, 29, 1, '2025-07-14 08:53:49'),
(222, 7, 21, 1, '2025-07-18 08:01:22');

-- --------------------------------------------------------

--
-- Table structure for table `user_preferences`
--

CREATE TABLE `user_preferences` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `feature_name` varchar(50) NOT NULL,
  `feature_value` varchar(255) NOT NULL,
  `weight` float NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_preferences`
--

INSERT INTO `user_preferences` (`id`, `customer_id`, `feature_name`, `feature_value`, `weight`, `created_at`, `updated_at`) VALUES
(76, 4, 'name', 'Array', 0.1, '2025-05-18 11:25:24', '2025-05-18 11:25:24'),
(77, 4, 'value', 'Array', 0.1, '2025-05-18 11:25:24', '2025-05-18 11:25:24'),
(78, 4, 'category', 'pants', 0.1, '2025-05-18 11:25:24', '2025-05-18 11:25:24'),
(79, 4, 'type', 'product', 0.1, '2025-05-18 11:25:24', '2025-05-18 11:25:24'),
(80, 4, 'status', 'active', 0.1, '2025-05-18 11:25:24', '2025-05-18 11:25:24'),
(81, 4, 'price_range', 'premium', 0.1, '2025-05-18 11:25:24', '2025-05-18 11:25:24'),
(82, 4, 'name', 'Array', 0.1, '2025-05-18 11:25:28', '2025-05-18 11:25:28'),
(83, 4, 'value', 'Array', 0.1, '2025-05-18 11:25:28', '2025-05-18 11:25:28'),
(84, 4, 'category', 'shirts', 0.1, '2025-05-18 11:25:28', '2025-05-18 11:25:28'),
(85, 4, 'type', 'product', 0.1, '2025-05-18 11:25:28', '2025-05-18 11:25:28'),
(86, 4, 'status', 'active', 0.1, '2025-05-18 11:25:28', '2025-05-18 11:25:28'),
(87, 4, 'price_range', 'premium', 0.1, '2025-05-18 11:25:28', '2025-05-18 11:25:28'),
(88, 4, 'name', 'Array', 0.1, '2025-05-18 11:25:32', '2025-05-18 11:25:32'),
(89, 4, 'value', 'Array', 0.1, '2025-05-18 11:25:32', '2025-05-18 11:25:32'),
(90, 4, 'category', 'Hat', 0.1, '2025-05-18 11:25:32', '2025-05-18 11:25:32'),
(91, 4, 'type', 'product', 0.1, '2025-05-18 11:25:32', '2025-05-18 11:25:32'),
(92, 4, 'status', 'active', 0.1, '2025-05-18 11:25:32', '2025-05-18 11:25:32'),
(93, 4, 'price_range', 'premium', 0.1, '2025-05-18 11:25:32', '2025-05-18 11:25:32'),
(94, 4, 'Material', 'Cotten', 0.1, '2025-05-18 11:41:01', '2025-05-18 11:41:01'),
(95, 4, 'FIt', 'Full confi', 0.1, '2025-05-18 11:41:01', '2025-05-18 11:41:01'),
(96, 4, 'Material', 'Durable canvas or leather options', 0.1, '2025-05-18 11:41:06', '2025-05-18 11:41:06'),
(97, 4, 'Outsole', 'Vulcanized rubber for superior grip and flexibility', 0.1, '2025-05-18 11:41:06', '2025-05-18 11:41:06'),
(98, 4, 'Design', 'High-top or low-top silhouette with iconic star ankle patch', 0.1, '2025-05-18 11:41:06', '2025-05-18 11:41:06'),
(99, 4, 'Fit', 'Lace-up closure for adjustable, secure fit', 0.1, '2025-05-18 11:41:06', '2025-05-18 11:41:06'),
(100, 4, 'Material', 'Durable canvas or leather options', 0.1, '2025-05-18 11:42:08', '2025-05-18 11:42:08'),
(101, 4, 'Outsole', 'Vulcanized rubber for superior grip and flexibility', 0.1, '2025-05-18 11:42:08', '2025-05-18 11:42:08'),
(102, 4, 'Design', 'High-top or low-top silhouette with iconic star ankle patch', 0.1, '2025-05-18 11:42:08', '2025-05-18 11:42:08'),
(103, 4, 'Fit', 'Lace-up closure for adjustable, secure fit', 0.1, '2025-05-18 11:42:08', '2025-05-18 11:42:08'),
(104, 4, 'Material', 'Cotten', 0.1, '2025-05-18 11:48:35', '2025-05-18 11:48:35'),
(105, 4, 'FIt', 'Full confi', 0.1, '2025-05-18 11:48:35', '2025-05-18 11:48:35'),
(106, 4, 'FIt', 'dasaf', 0.1, '2025-05-18 12:10:55', '2025-05-18 12:10:55'),
(107, 4, 'category', 'Belt', 0.1, '2025-05-18 12:10:55', '2025-05-18 12:10:55'),
(108, 4, 'price_range', 'premium', 0.1, '2025-05-18 12:10:55', '2025-05-18 12:10:55'),
(109, 4, 'weqwer', 'ewrqwrew', 0.1, '2025-05-18 12:10:57', '2025-05-18 12:10:57'),
(110, 4, 'category', 'Belt', 0.1, '2025-05-18 12:10:57', '2025-05-18 12:10:57'),
(111, 4, 'price_range', 'premium', 0.1, '2025-05-18 12:10:57', '2025-05-18 12:10:57'),
(112, 4, 'Material', '100% genuine full-grain leather', 0.1, '2025-05-18 12:11:00', '2025-05-18 12:11:00'),
(113, 4, 'category', 'Hat', 0.1, '2025-05-18 12:11:00', '2025-05-18 12:11:00'),
(114, 4, 'price_range', 'premium', 0.1, '2025-05-18 12:11:00', '2025-05-18 12:11:00'),
(115, 4, 'FIt', 'dasaf', 0.1, '2025-05-18 12:11:03', '2025-05-18 12:11:03'),
(116, 4, 'category', 'Belt', 0.1, '2025-05-18 12:11:03', '2025-05-18 12:11:03'),
(117, 4, 'price_range', 'premium', 0.1, '2025-05-18 12:11:03', '2025-05-18 12:11:03'),
(118, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(119, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(120, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(121, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(122, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(123, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(124, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(125, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:26:19', '2025-06-15 15:26:19'),
(126, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(127, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(128, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(129, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(130, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(131, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(132, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(133, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:26:30', '2025-06-15 15:26:30'),
(134, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(135, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(136, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(137, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(138, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(139, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(140, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(141, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:26:35', '2025-06-15 15:26:35'),
(142, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(143, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(144, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(145, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(146, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(147, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(148, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(149, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:28:13', '2025-06-15 15:28:13'),
(150, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(151, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(152, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(153, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(154, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(155, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(156, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(157, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:30:06', '2025-06-15 15:30:06'),
(158, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(159, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(160, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(161, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(162, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(163, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(164, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(165, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:30:10', '2025-06-15 15:30:10'),
(166, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(167, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(168, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(169, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(170, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(171, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(172, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(173, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:30:57', '2025-06-15 15:30:57'),
(174, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(175, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(176, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(177, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(178, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(179, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(180, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(181, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(182, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(183, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(184, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(185, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(186, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(187, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(188, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(189, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:30:58', '2025-06-15 15:30:58'),
(190, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(191, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(192, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(193, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(194, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(195, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(196, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(197, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:31:39', '2025-06-15 15:31:39'),
(198, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(199, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(200, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(201, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(202, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(203, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(204, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(205, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:31:40', '2025-06-15 15:31:40'),
(206, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(207, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(208, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(209, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(210, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(211, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(212, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(213, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:31:47', '2025-06-15 15:31:47'),
(214, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(215, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(216, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(217, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(218, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(219, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(220, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(221, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:31:48', '2025-06-15 15:31:48'),
(222, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(223, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(224, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(225, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(226, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(227, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(228, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(229, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:31:52', '2025-06-15 15:31:52'),
(230, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(231, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(232, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(233, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(234, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(235, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(236, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(237, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:31:56', '2025-06-15 15:31:56'),
(238, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(239, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(240, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(241, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(242, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(243, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(244, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(245, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:32:45', '2025-06-15 15:32:45'),
(246, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(247, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(248, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(249, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(250, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(251, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(252, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(253, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:32:47', '2025-06-15 15:32:47'),
(254, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(255, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(256, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(257, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(258, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(259, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(260, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(261, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:33:17', '2025-06-15 15:33:17'),
(262, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(263, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(264, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(265, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(266, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(267, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(268, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(269, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:33:28', '2025-06-15 15:33:28'),
(270, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(271, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(272, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(273, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(274, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(275, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(276, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(277, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:33:52', '2025-06-15 15:33:52'),
(278, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(279, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(280, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(281, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(282, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(283, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(284, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(285, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:34:41', '2025-06-15 15:34:41'),
(286, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(287, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(288, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(289, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(290, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(291, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(292, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(293, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(294, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(295, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(296, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(297, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(298, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(299, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(300, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(301, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:34:49', '2025-06-15 15:34:49'),
(302, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(303, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(304, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(305, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(306, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(307, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(308, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(309, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:36:29', '2025-06-15 15:36:29'),
(310, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(311, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(312, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(313, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(314, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(315, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(316, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(317, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:36:31', '2025-06-15 15:36:31'),
(318, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(319, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(320, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(321, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(322, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(323, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(324, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(325, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(326, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(327, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(328, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(329, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(330, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(331, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(332, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(333, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(334, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(335, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:36:32', '2025-06-15 15:36:32'),
(336, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:36:33', '2025-06-15 15:36:33'),
(337, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:36:33', '2025-06-15 15:36:33'),
(338, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:36:33', '2025-06-15 15:36:33'),
(339, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:36:33', '2025-06-15 15:36:33'),
(340, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:36:33', '2025-06-15 15:36:33'),
(341, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:36:33', '2025-06-15 15:36:33'),
(342, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(343, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(344, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(345, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(346, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(347, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(348, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(349, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:37:37', '2025-06-15 15:37:37'),
(350, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(351, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(352, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(353, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(354, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(355, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(356, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(357, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:37:38', '2025-06-15 15:37:38'),
(358, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(359, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(360, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(361, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(362, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(363, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(364, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(365, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:37:41', '2025-06-15 15:37:41'),
(366, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(367, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(368, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(369, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(370, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(371, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(372, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(373, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:37:42', '2025-06-15 15:37:42'),
(374, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(375, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(376, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(377, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(378, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(379, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(380, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(381, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:37:43', '2025-06-15 15:37:43'),
(382, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(383, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(384, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(385, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(386, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(387, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(388, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(389, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:37:48', '2025-06-15 15:37:48'),
(390, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(391, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(392, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(393, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(394, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(395, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(396, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(397, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:51:45', '2025-06-15 15:51:45'),
(398, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(399, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(400, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(401, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(402, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(403, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(404, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(405, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:51:46', '2025-06-15 15:51:46'),
(406, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(407, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(408, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(409, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(410, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(411, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(412, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(413, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:56:34', '2025-06-15 15:56:34'),
(414, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(415, 4, 'Style', 'Casual', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(416, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(417, 4, 'Material', 'Polyester', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(418, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(419, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(420, 4, 'category', 'Jackets', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(421, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:56:40', '2025-06-15 15:56:40'),
(422, 4, 'Gender', 'Women', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(423, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(424, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(425, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(426, 4, 'Material', 'Denim', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(427, 4, 'Season', 'All Season', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(428, 4, 'category', 'Jeans', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(429, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:56:47', '2025-06-15 15:56:47'),
(430, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(431, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(432, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(433, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(434, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(435, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(436, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(437, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:56:59', '2025-06-15 15:56:59'),
(438, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(439, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(440, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(441, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(442, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(443, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(444, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(445, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:58:12', '2025-06-15 15:58:12'),
(446, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(447, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(448, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(449, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(450, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(451, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(452, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(453, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:58:13', '2025-06-15 15:58:13'),
(454, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(455, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(456, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(457, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(458, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(459, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(460, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(461, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:58:14', '2025-06-15 15:58:14'),
(462, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(463, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(464, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(465, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(466, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(467, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(468, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(469, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:58:15', '2025-06-15 15:58:15'),
(470, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(471, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(472, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(473, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(474, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(475, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(476, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(477, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:59:12', '2025-06-15 15:59:12'),
(478, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(479, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(480, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(481, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(482, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(483, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(484, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(485, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:59:18', '2025-06-15 15:59:18'),
(486, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(487, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(488, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(489, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(490, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(491, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(492, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(493, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:59:38', '2025-06-15 15:59:38'),
(494, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(495, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(496, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(497, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(498, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(499, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(500, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(501, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(502, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(503, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(504, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(505, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(506, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(507, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(508, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(509, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:59:40', '2025-06-15 15:59:40'),
(510, 4, 'Gender', 'Men', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(511, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(512, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(513, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(514, 4, 'Material', 'Cotton', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(515, 4, 'Season', 'Winter', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(516, 4, 'category', 'Hoodies', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(517, 4, 'price_range', 'premium', 0.1, '2025-06-15 15:59:41', '2025-06-15 15:59:41'),
(518, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(519, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(520, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(521, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(522, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(523, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(524, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(525, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:00:50', '2025-06-15 16:00:50'),
(526, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(527, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(528, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(529, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(530, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(531, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(532, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(533, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:00:53', '2025-06-15 16:00:53'),
(534, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(535, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(536, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(537, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(538, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(539, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(540, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(541, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:00:54', '2025-06-15 16:00:54'),
(542, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(543, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(544, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(545, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(546, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(547, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(548, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(549, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:02:04', '2025-06-15 16:02:04'),
(550, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(551, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(552, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(553, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(554, 4, 'Material', 'Denim', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(555, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(556, 4, 'category', 'Jeans', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(557, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:02:10', '2025-06-15 16:02:10'),
(558, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(559, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(560, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(561, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(562, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(563, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(564, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:02:26', '2025-06-15 16:02:26'),
(565, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(566, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(567, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(568, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(569, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(570, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(571, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:02:33', '2025-06-15 16:02:33'),
(572, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(573, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(574, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(575, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(576, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(577, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(578, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(579, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:02:34', '2025-06-15 16:02:34'),
(580, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(581, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(582, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(583, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(584, 4, 'Material', 'Denim', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(585, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(586, 4, 'category', 'Jeans', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(587, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:02:40', '2025-06-15 16:02:40'),
(588, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(589, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(590, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(591, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(592, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(593, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(594, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(595, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:06:40', '2025-06-15 16:06:40'),
(596, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(597, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(598, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(599, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(600, 4, 'Material', 'Denim', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(601, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(602, 4, 'category', 'Jeans', 0.1, '2025-06-15 16:06:45', '2025-06-15 16:06:45'),
(603, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(604, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(605, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(606, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(607, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(608, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(609, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(610, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:06:50', '2025-06-15 16:06:50'),
(611, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(612, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(613, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(614, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(615, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(616, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(617, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:06:55', '2025-06-15 16:06:55'),
(618, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(619, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(620, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(621, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(622, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(623, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(624, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:08:51', '2025-06-15 16:08:51'),
(625, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(626, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(627, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(628, 4, 'Size', 'L / XL', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(629, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(630, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(631, 4, 'category', 'T-shirts', 0.1, '2025-06-15 16:09:45', '2025-06-15 16:09:45'),
(632, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(633, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(634, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(635, 4, 'Size', 'L / XL', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(636, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(637, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(638, 4, 'category', 'T-shirts', 0.1, '2025-06-15 16:09:48', '2025-06-15 16:09:48'),
(639, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(640, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(641, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(642, 4, 'Size', 'L / XL', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(643, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(644, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(645, 4, 'category', 'T-shirts', 0.1, '2025-06-15 16:09:49', '2025-06-15 16:09:49'),
(646, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(647, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(648, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(649, 4, 'Size', 'L / XL', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(650, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(651, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(652, 4, 'category', 'T-shirts', 0.1, '2025-06-15 16:09:56', '2025-06-15 16:09:56'),
(653, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(654, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(655, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(656, 4, 'Size', 'L / XL', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(657, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(658, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(659, 4, 'category', 'T-shirts', 0.1, '2025-06-15 16:09:57', '2025-06-15 16:09:57'),
(660, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(661, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(662, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(663, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(664, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(665, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(666, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(667, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:11:15', '2025-06-15 16:11:15'),
(668, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(669, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(670, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(671, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(672, 4, 'Material', 'Denim', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(673, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(674, 4, 'category', 'Jeans', 0.1, '2025-06-15 16:11:28', '2025-06-15 16:11:28'),
(675, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31'),
(676, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31'),
(677, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31'),
(678, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31'),
(679, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31'),
(680, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31');
INSERT INTO `user_preferences` (`id`, `customer_id`, `feature_name`, `feature_value`, `weight`, `created_at`, `updated_at`) VALUES
(681, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:11:31', '2025-06-15 16:11:31'),
(682, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(683, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(684, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(685, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(686, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(687, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(688, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:11:38', '2025-06-15 16:11:38'),
(689, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(690, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(691, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(692, 4, 'Material', 'Polyester', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(693, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(694, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(695, 4, 'category', 'Jackets', 0.1, '2025-06-15 16:11:39', '2025-06-15 16:11:39'),
(696, 4, 'Gender', 'Women', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(697, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(698, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(699, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(700, 4, 'Material', 'Denim', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(701, 4, 'Season', 'All Season', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(702, 4, 'category', 'Jeans', 0.1, '2025-06-15 16:11:44', '2025-06-15 16:11:44'),
(703, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(704, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(705, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(706, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(707, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(708, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(709, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(710, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:11:46', '2025-06-15 16:11:46'),
(711, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(712, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(713, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(714, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(715, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(716, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(717, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(718, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:11:58', '2025-06-15 16:11:58'),
(719, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(720, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(721, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(722, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(723, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(724, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(725, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(726, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:12:32', '2025-06-15 16:12:32'),
(727, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(728, 4, 'Style', 'Casual', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(729, 4, 'Color Tone', 'Dark-colored', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(730, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(731, 4, 'Material', 'Cotten', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(732, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(733, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:20:25', '2025-06-15 16:20:25'),
(734, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(735, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(736, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(737, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(738, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(739, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(740, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(741, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:20:28', '2025-06-15 16:20:28'),
(742, 4, 'Gender', 'Men', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(743, 4, 'Style', 'Travelwear', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(744, 4, 'Color Tone', 'Multicolor', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(745, 4, 'Size', 'L / XL / XXL', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(746, 4, 'Material', 'Cotton', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(747, 4, 'Season', 'Winter', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(748, 4, 'category', 'Hoodies', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33'),
(749, 4, 'price_range', 'premium', 0.1, '2025-06-15 16:20:33', '2025-06-15 16:20:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_features`
--
ALTER TABLE `product_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_views`
--
ALTER TABLE `product_views`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_product` (`customer_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `user_preferences`
--
ALTER TABLE `user_preferences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `product_features`
--
ALTER TABLE `product_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=199;

--
-- AUTO_INCREMENT for table `product_views`
--
ALTER TABLE `product_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=223;

--
-- AUTO_INCREMENT for table `user_preferences`
--
ALTER TABLE `user_preferences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=750;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_features`
--
ALTER TABLE `product_features`
  ADD CONSTRAINT `product_features_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_views`
--
ALTER TABLE `product_views`
  ADD CONSTRAINT `product_views_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_views_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_preferences`
--
ALTER TABLE `user_preferences`
  ADD CONSTRAINT `user_preferences_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Normalize all feature names and values in the product_features table
UPDATE product_features SET feature_name = LOWER(TRIM(feature_name)), feature_value = LOWER(TRIM(feature_value));

-- Ensure all test products have a gender feature with value 'female' or 'male'
-- Example for product_id 32 (replace with your actual product IDs as needed)
UPDATE product_features SET feature_value = 'female' WHERE product_id = 32 AND feature_name = 'gender';
ALTER TABLE phpstore.orders ADD COLUMN payment_status VARCHAR(20) DEFAULT 'pending';
ALTER TABLE phpstore.orders ADD COLUMN reference_id VARCHAR(100) NULL;