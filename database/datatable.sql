-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 02, 2024 at 10:48 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `single_ecom_latest`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `image`, `title`, `description`, `video_url`, `website_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, '20240627083654-psfm.jpg', 'Welcome to Our E-Commerce Haven!', '<p>Discover a world of convenience, quality, and exceptional service at our e-commerce website, your ultimate destination for a wide range of products. From the latest tech gadgets and fashionable apparel to home essentials and unique gifts, we have something for everyone. Our commitment to excellence ensures that you receive only the best products, handpicked for their quality and value. Join us in transforming your shopping experience into an enjoyable and seamless journey.</p>\r\n<h3>Content:</h3>\r\n<p>Welcome to our e-commerce website, where your shopping dreams come to life! We are dedicated to bringing you an extensive collection of products that cater to your diverse needs and preferences. Whether you&rsquo;re a tech enthusiast, a fashion lover, a home decor aficionado, or someone looking for that perfect gift, we have it all.</p>\r\n<p><strong>Our Mission:</strong> At the heart of our business is a passion for providing top-notch products and unparalleled customer service. We believe in creating a shopping environment that is not only convenient but also enjoyable. Our mission is to make online shopping a breeze, offering you a wide selection of high-quality items at competitive prices.</p>\r\n<p><strong>Our Products:</strong> Our carefully curated inventory features a variety of categories, ensuring that you find exactly what you&rsquo;re looking for. From cutting-edge electronics and trendy clothing to essential household items and one-of-a-kind gifts, our product range is designed to meet the needs of every shopper. Each item is selected with care, guaranteeing that you receive only the best.</p>\r\n<p><strong>Why Choose Us:</strong></p>\r\n<ol>\r\n<li><strong>Quality Assurance:</strong> We prioritize quality above all else. Every product on our website is thoroughly vetted to ensure it meets our high standards.</li>\r\n<li><strong>Competitive Pricing:</strong> Enjoy great value for your money with our competitive pricing and regular discounts.</li>\r\n<li><strong>Customer-Centric Service:</strong> Our customer service team is always ready to assist you with any queries or concerns, ensuring a smooth shopping experience from start to finish.</li>\r\n<li><strong>Secure Shopping:</strong> Shop with confidence knowing that your personal information is protected with our advanced security measures.</li>\r\n<li><strong>Fast &amp; Reliable Shipping:</strong> We offer prompt and reliable shipping options to get your purchases to you as quickly as possible.</li>\r\n</ol>\r\n<p><strong>Join Our Community:</strong> We are more than just a shopping destination; we are a community of like-minded individuals who appreciate quality and value. Follow us on social media, subscribe to our newsletter, and stay updated with the latest product releases, exclusive offers, and more.</p>\r\n<p>Thank you for choosing us as your preferred shopping destination. We are excited to serve you and make your shopping experience truly exceptional!</p>', 'https://www.youtube.com/@PSFM', 'https://psfm.com/', '58', '1', '2024-04-20 00:07:54', '2024-06-28 03:41:56');

-- --------------------------------------------------------

--
-- Table structure for table `adbance_payments`
--

CREATE TABLE `adbance_payments` (
  `id` bigint UNSIGNED NOT NULL,
  `amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `adbance_payments`
--

INSERT INTO `adbance_payments` (`id`, `amount`, `status`, `created_at`, `updated_at`) VALUES
(5, '100', '1', '2024-05-06 04:15:24', '2024-05-06 04:15:24'),
(6, '200', '1', '2024-05-06 04:15:27', '2024-05-06 04:15:27'),
(7, '300', '1', '2024-05-06 04:15:30', '2024-05-06 04:15:30'),
(8, '400', '1', '2024-05-06 04:15:34', '2024-05-06 04:15:34'),
(9, '500', '1', '2024-05-06 04:15:37', '2024-05-06 04:15:37'),
(10, '1100', '1', '2024-05-20 01:18:56', '2024-05-20 01:18:56');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phonecode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` bigint DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_confirmation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'avatar.png',
  `status` tinyint DEFAULT '0',
  `drafts` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `username`, `type`, `country`, `phonecode`, `mobile`, `email`, `password`, `password_confirmation`, `avatar`, `status`, `drafts`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'mainadmin', 'admin', NULL, NULL, 9817068105, 'mainadmin@mainadmin.com', '$2y$12$iWvWZBuswtbt0mjladV3F.LBS/pt/tjYG3klXXp41eEBZN9DcT8A.', 'password1234', 'admin-psfm.jpg', 1, 0, NULL, '2024-06-26 07:33:18'),
(2, 'superadmin', 'superadmin', 'superadmin', 'Bangladesh', '+880', 9817068105, 'superadmin@superadmin.com', '$2y$12$ISBBLC03Lphv1bGlwMqjeuNUj5ABqzLI9bGFHkaOEPUTNc0BK0CBO', 'password1234', 'avatar.png', 1, 0, NULL, NULL),
(3, 'Admin', 'admin', 'visitor', 'Bangladesh', '+880', 9817068105, 'admin@admin.com', '$2y$12$DIhmOzIFhD/ZacDDCbkMXO14Dx8j09COe5OEPL7iW6nN6Krwhx5NK', '12345678', 'avatar.png', 1, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `account_logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banks`
--

INSERT INTO `banks` (`id`, `name`, `account_name`, `account_number`, `account_logo`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bkash', 'Bkash', '34636363634', 'bkash-psfm.', '1', '2024-05-06 00:33:25', '2024-05-06 00:35:56'),
(2, 'Admin', 'Admin', '346363263', 'default.png', '2', '2024-05-06 00:36:21', '2024-05-20 01:17:39'),
(5, 'Nagad', 'Nagad', '4235634634', 'default.png', '1', '2024-05-06 04:17:14', '2024-05-06 04:17:14');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categories` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `image`, `title`, `slug`, `description`, `sort_description`, `video_url`, `website_url`, `categories`, `meta_title`, `meta_keywords`, `meta_description`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, '20240420061341-psfm.jpg', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '2024-04-20 00:13:41', '2024-04-20 00:13:41'),
(2, '20240420061345-psfm.jpg', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '2024-04-20 00:13:45', '2024-04-20 00:13:45'),
(3, '20240420061348-psfm.jpg', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '2024-04-20 00:13:48', '2024-04-20 00:13:48'),
(4, '20240420061352-psfm.jpg', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '2024-04-20 00:13:52', '2024-04-20 00:13:52'),
(5, '20240420061356-psfm.jpg', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0', '1', '2024-04-20 00:13:56', '2024-04-20 00:13:56');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categories` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `image`, `title`, `slug`, `description`, `sort_description`, `video_url`, `website_url`, `categories`, `meta_title`, `meta_keywords`, `meta_description`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 'the-ultimate-guide-to-smart-home-devices-psfm.jpg', 'The Ultimate Guide to Smart Home Devices', 'the-ultimate-guide-to-smart-home-devices', '<p>In this guide, we explore the top smart home devices available today, from voice-activated assistants to automated lighting systems. Learn how these innovations can enhance your home&rsquo;s functionality and security while providing unparalleled convenience and comfort.</p>', 'Discover the latest smart home devices that can transform your living space into a futuristic haven.', NULL, NULL, NULL, 'The Ultimate Guide to Smart Home Devices', 'Discover the latest smart home devices that can transform your living space into a futuristic haven.', 'Discover the latest smart home devices that can transform your living space into a futuristic haven.', '0', '1', '2024-06-27 08:01:02', '2024-06-27 08:01:02'),
(2, 'top-fashion-trends-for-the-upcoming-season-psfm.jpg', 'Top Fashion Trends for the Upcoming Season', 'top-fashion-trends-for-the-upcoming-season', '<p>Fashion is ever-evolving, and staying stylish means keeping up with the latest trends. In this blog, we highlight the must-have pieces and styles that will dominate the fashion scene in the coming months. From bold colors to sustainable fabrics, find out what&rsquo;s in vogue.</p>', 'Stay ahead of the curve with our roundup of the top fashion trends for the next season.', NULL, NULL, NULL, 'Top Fashion Trends for the Upcoming Season', 'Stay ahead of the curve with our roundup of the top fashion trends for the next season.', 'Stay ahead of the curve with our roundup of the top fashion trends for the next season.', '0', '1', '2024-06-27 08:02:30', '2024-06-27 08:02:30'),
(3, 'essential-gadgets-for-a-productive-home-office-psfm.jpg', 'Essential Gadgets for a Productive Home Office', 'essential-gadgets-for-a-productive-home-office', '<p>Working from home requires the right tools to stay productive. We&rsquo;ve compiled a list of must-have gadgets that can improve your home office setup, including ergonomic chairs, advanced keyboards, and high-speed internet solutions. Create a workspace that inspires efficiency and creativity.</p>', 'Boost your productivity with these essential gadgets designed for the modern home office.', NULL, NULL, NULL, 'Essential Gadgets for a Productive Home Office', 'Boost your productivity with these essential gadgets designed for the modern home office.', 'Boost your productivity with these essential gadgets designed for the modern home office.', '0', '1', '2024-06-27 08:12:28', '2024-06-27 08:12:28'),
(4, 'how-to-choose-the-perfect-gift-for-any-occasion-psfm.jpg', 'How to Choose the Perfect Gift for Any Occasion', 'how-to-choose-the-perfect-gift-for-any-occasion', '<p>Gift-giving can be challenging, but with our tips, you&rsquo;ll always find the ideal present. Whether it&rsquo;s a birthday, anniversary, or holiday, we provide insights on selecting thoughtful and meaningful gifts that will be cherished by your loved ones.</p>', 'Find the perfect gift for any occasion with our comprehensive guide.', NULL, NULL, NULL, 'How to Choose the Perfect Gift for Any Occasion', 'Find the perfect gift for any occasion with our comprehensive guide.', 'Find the perfect gift for any occasion with our comprehensive guide.', '0', '1', '2024-06-27 08:12:55', '2024-06-27 08:12:55'),
(5, 'creating-a-cozy-home-tips-and-tricks-psfm.jpg', 'Creating a Cozy Home: Tips and Tricks', 'creating-a-cozy-home-tips-and-tricks', '<p>A cozy home is all about comfort and warmth. In this blog, we share easy and affordable ways to make your living space more inviting. From soft textiles to ambient lighting, discover how small changes can make a big difference in creating a cozy atmosphere.</p>', 'Transform your house into a cozy home with these simple tips and tricks.', NULL, NULL, NULL, 'Creating a Cozy Home: Tips and Tricks', 'Transform your house into a cozy home with these simple tips and tricks.', 'Transform your house into a cozy home with these simple tips and tricks.', '0', '1', '2024-06-27 08:13:15', '2024-06-27 08:13:15'),
(6, 'the-benefits-of-using-eco-friendly-products-psfm.jpg', 'The Benefits of Using Eco-Friendly Products', 'the-benefits-of-using-eco-friendly-products', '<p>Eco-friendly products are not only good for the environment but also for your health and well-being. This blog explores the advantages of using sustainable items, from reducing waste to supporting ethical brands. Make the switch to greener choices with our helpful guide.</p>', 'Learn about the benefits of incorporating eco-friendly products into your daily life.', NULL, NULL, NULL, 'The Benefits of Using Eco-Friendly Products', 'Learn about the benefits of incorporating eco-friendly products into your daily life.', 'Learn about the benefits of incorporating eco-friendly products into your daily life.', '0', '1', '2024-06-27 08:13:36', '2024-06-27 08:13:36'),
(7, 'organizing-your-home-storage-solutions-that-work-psfm.jpg', 'Organizing Your Home: Storage Solutions That Work', 'organizing-your-home-storage-solutions-that-work', '<p>A well-organized home can enhance your living experience. In this post, we present practical storage ideas for every room, from the kitchen to the bedroom. Discover innovative products and techniques that will help you keep your space neat and organized.</p>', 'Keep your home tidy and clutter-free with these effective storage solutions.', NULL, NULL, NULL, 'Organizing Your Home: Storage Solutions That Work', 'Keep your home tidy and clutter-free with these effective storage solutions.', 'Keep your home tidy and clutter-free with these effective storage solutions.', '0', '1', '2024-06-27 08:14:00', '2024-06-27 08:14:00'),
(8, 'upgrading-your-kitchen-appliances-what-to-consider-psfm.jpg', 'Upgrading Your Kitchen Appliances: What to Consider', 'upgrading-your-kitchen-appliances-what-to-consider', '<p>&nbsp;Investing in new kitchen appliances can significantly improve your cooking experience. This blog covers the essential aspects to consider when upgrading, such as energy efficiency, features, and design. Make informed choices to enhance your culinary adventures.</p>', 'Upgrade your kitchen with the latest appliances by considering these key factors.', NULL, NULL, NULL, 'Upgrading Your Kitchen Appliances: What to Consider', 'Upgrade your kitchen with the latest appliances by considering these key factors.', 'Upgrade your kitchen with the latest appliances by considering these key factors.', '0', '1', '2024-06-27 08:14:23', '2024-06-27 08:14:23'),
(9, 'exploring-the-latest-tech-gadgets-of-the-year-psfm.jpg', 'Exploring the Latest Tech Gadgets of the Year', 'exploring-the-latest-tech-gadgets-of-the-year', '<p>Technology is constantly advancing, bringing exciting new gadgets to the market. In this article, we review the most innovative tech products of the year, from wearable devices to smart home solutions. Stay updated with the cutting-edge technology that&rsquo;s shaping the future.</p>', 'Get to know the latest tech gadgets that are making waves this year.', NULL, NULL, NULL, 'Exploring the Latest Tech Gadgets of the Year', 'Get to know the latest tech gadgets that are making waves this year.', 'Get to know the latest tech gadgets that are making waves this year.', '0', '1', '2024-06-27 08:14:55', '2024-06-27 08:14:55'),
(10, 'decorating-your-home-on-a-budget-psfm.jpg', 'Decorating Your Home on a Budget', 'decorating-your-home-on-a-budget', '<p>Decorating your home doesn&rsquo;t have to be expensive. This blog provides tips and tricks for stylish and affordable home decor. From DIY projects to savvy shopping tips, discover how you can create a beautiful living space on a budget.</p>', 'Learn how to decorate your home stylishly without breaking the bank.', NULL, NULL, NULL, 'Decorating Your Home on a Budget', 'Learn how to decorate your home stylishly without breaking the bank.', 'Learn how to decorate your home stylishly without breaking the bank.', '0', '1', '2024-06-27 08:15:15', '2024-06-27 08:15:15'),
(11, 'health-and-wellness-products-that-enhance-your-life-psfm.jpg', 'Health and Wellness Products That Enhance Your Life', 'health-and-wellness-products-that-enhance-your-life', '<p>Your health and wellness are paramount. In this post, we highlight products that support a healthy lifestyle, from fitness equipment to organic supplements. Learn how these items can help you achieve your wellness goals and enhance your quality of life.</p>', 'Discover health and wellness products that can improve your overall well-being.', NULL, NULL, NULL, 'Health and Wellness Products That Enhance Your Life', 'Discover health and wellness products that can improve your overall well-being.', 'Discover health and wellness products that can improve your overall well-being.', '0', '1', '2024-06-27 08:15:35', '2024-06-27 08:15:35'),
(12, 'the-importance-of-ergonomic-furniture-psfm.jpg', 'The Importance of Ergonomic Furniture', 'the-importance-of-ergonomic-furniture', '<p>Ergonomic furniture is designed to support your body and promote good posture. This blog delves into the benefits of using ergonomic chairs, desks, and accessories, explaining how they can prevent discomfort and boost productivity, especially if you spend long hours sitting.</p>', 'Understand why ergonomic furniture is essential for your health and productivity.', NULL, NULL, NULL, 'The Importance of Ergonomic Furniture', 'Understand why ergonomic furniture is essential for your health and productivity.', 'Understand why ergonomic furniture is essential for your health and productivity.', '0', '1', '2024-06-27 08:15:55', '2024-06-27 08:15:55'),
(13, 'fashion-accessories-that-elevate-your-style-psfm.jpg', 'Fashion Accessories That Elevate Your Style', 'fashion-accessories-that-elevate-your-style', '<p>Accessories can make or break an outfit. In this blog, we showcase essential fashion accessories that can enhance your wardrobe, from statement jewelry to stylish handbags. Discover how to accessorize effectively to elevate your everyday style.</p>', 'Elevate your style with these must-have fashion accessories.', NULL, NULL, NULL, 'Fashion Accessories That Elevate Your Style', 'Elevate your style with these must-have fashion accessories.', 'Elevate your style with these must-have fashion accessories.', '0', '1', '2024-06-27 08:16:19', '2024-06-27 08:16:19'),
(14, 'home-workout-equipment-for-every-space-psfm.jpg', 'Home Workout Equipment for Every Space', 'home-workout-equipment-for-every-space', '<p>Exercising at home requires the right equipment. We review versatile workout gear that suits various spaces and fitness levels, from compact treadmills to adjustable dumbbells. Stay fit and healthy with the perfect home workout setup.</p>', 'Find the best home workout equipment to fit any space and fitness level.', NULL, NULL, NULL, 'Home Workout Equipment for Every Space', 'Find the best home workout equipment to fit any space and fitness level.', 'Find the best home workout equipment to fit any space and fitness level.', '0', '1', '2024-06-27 08:16:42', '2024-06-27 08:16:42'),
(15, 'tips-for-creating-a-relaxing-outdoor-space-psfm.jpg', 'Tips for Creating a Relaxing Outdoor Space', 'tips-for-creating-a-relaxing-outdoor-space', '<p>An inviting outdoor area can be a retreat from daily stress. This blog offers tips on designing a serene outdoor space, including furniture selection, lighting, and decor ideas. Enjoy your garden or patio as a peaceful haven for relaxation and entertaining.</p>', 'Create a relaxing outdoor space with these simple tips and ideas.', NULL, NULL, NULL, 'Tips for Creating a Relaxing Outdoor Space', 'Create a relaxing outdoor space with these simple tips and ideas.', 'Create a relaxing outdoor space with these simple tips and ideas.', '0', '1', '2024-06-27 08:17:01', '2024-06-27 08:26:54');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `checkout_settings`
--

CREATE TABLE `checkout_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `checkout_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_post_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_payment_method` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_adbance_payment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_bank_account` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_transaction_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_transaction_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `checkout_custom_message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `checkout_settings`
--

INSERT INTO `checkout_settings` (`id`, `checkout_name`, `checkout_email`, `checkout_number`, `checkout_address`, `checkout_country`, `checkout_city`, `checkout_post_code`, `checkout_state`, `checkout_payment_method`, `checkout_adbance_payment`, `checkout_bank_account`, `checkout_attachment`, `checkout_transaction_id`, `checkout_transaction_number`, `checkout_custom_message`, `created_at`, `updated_at`) VALUES
(1, '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '2024-05-18 12:11:37', '2024-05-20 01:29:52');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `id` bigint UNSIGNED NOT NULL,
  `short_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phonecode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `continent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`id`, `short_name`, `country_name`, `flag`, `slug`, `phonecode`, `continent`, `meta_title`, `meta_keywords`, `meta_description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'AF', 'Afghanistan', NULL, 'afghanistan', '+93', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(2, 'AL', 'Albania', NULL, 'albania', '+355', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(3, 'DZ', 'Algeria', NULL, 'algeria', '+213', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(4, 'AS', 'American Samoa', NULL, 'american-samoa', '+1-684', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(5, 'AD', 'Andorra', NULL, 'andorra', '+376', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(6, 'AO', 'Angola', NULL, 'angola', '+244', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(7, 'AI', 'Anguilla', NULL, 'anguilla', '+1-264', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(8, 'AQ', 'Antarctica', NULL, 'antarctica', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(9, 'AG', 'Antigua and Barbuda', NULL, 'antigua-and-barbuda', '+1-268', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(10, 'AR', 'Argentina', NULL, 'argentina', '+54', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(11, 'AM', 'Armenia', NULL, 'armenia', '+374', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(12, 'AW', 'Aruba', NULL, 'aruba', '+297', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(13, 'AU', 'Australia', NULL, 'australia', '+61', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(14, 'AT', 'Austria', NULL, 'austria', '+43', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(15, 'AZ', 'Azerbaijan', NULL, 'azerbaijan', '+994', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(16, 'BS', 'Bahamas', NULL, 'bahamas', '+1-242', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(17, 'BH', 'Bahrain', NULL, 'bahrain', '+973', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(18, 'BD', 'Bangladesh', NULL, 'bangladesh', '+880', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(19, 'BB', 'Barbados', NULL, 'barbados', '+1-246', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(20, 'BY', 'Belarus', NULL, 'belarus', '+375', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(21, 'BE', 'Belgium', NULL, 'belgium', '+32', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(22, 'BZ', 'Belize', NULL, 'belize', '+501', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(23, 'BJ', 'Benin', NULL, 'benin', '+229', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(24, 'BM', 'Bermuda', NULL, 'bermuda', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(25, 'BT', 'Bhutan', NULL, 'bhutan', '+975', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(26, 'BO', 'Bolivia', NULL, 'bolivia', '+591', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(27, 'BA', 'Bosnia and Herzegovina', NULL, 'bosnia-and-herzegovina', '+387', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(28, 'BW', 'Botswana', NULL, 'botswana', '+267', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(29, 'BV', 'Bouvet Island', NULL, 'bouvet-island', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(30, 'BR', 'Brazil', NULL, 'brazil', '+55', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(31, 'IO', 'British Indian Ocean Territory', NULL, 'british-indian-ocean-territory', '+246', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(32, 'BN', 'Brunei Darussalam', NULL, 'brunei-darussalam', '+673', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(33, 'BG', 'Bulgaria', NULL, 'bulgaria', '+359', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(34, 'BF', 'Burkina Faso', NULL, 'burkina-faso', '+226', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(35, 'BI', 'Burundi', NULL, 'burundi', '+257', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(36, 'KH', 'Cambodia', NULL, 'cambodia', '+855', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(37, 'CM', 'Cameroon', NULL, 'cameroon', '+237', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(38, 'CA', 'Canada', NULL, 'canada', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(39, 'CV', 'Cape Verde', NULL, 'cape-verde', '+238', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(40, 'KY', 'Cayman Islands', NULL, 'cayman-islands', '+1-345', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(41, 'CF', 'Central African Republic', NULL, 'central-african-republic', '+236', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(42, 'TD', 'Chad', NULL, 'chad', '+235', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(43, 'CL', 'Chile', NULL, 'chile', '+56', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(44, 'CN', 'China', NULL, 'china', '+86', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(45, 'CX', 'Christmas Island', NULL, 'christmas-island', '+61', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(46, 'CC', 'Cocos (Keeling) Islands', NULL, 'cocos-keeling-islands', '+61', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(47, 'CO', 'Colombia', NULL, 'colombia', '+57', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(48, 'KM', 'Comoros', NULL, 'comoros', '+269', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(49, 'CD', 'Democratic Republic of the Congo', NULL, 'democratic-republic-of-the-congo', '+243', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(50, 'CG', 'Republic of Congo', NULL, 'republic-of-congo', '+242', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(51, 'CK', 'Cook Islands', NULL, 'cook-islands', '+682', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(52, 'CR', 'Costa Rica', NULL, 'costa-rica', '+506', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(53, 'HR', 'Croatia (Hrvatska)', NULL, 'croatia-hrvatska', '+385', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(54, 'CU', 'Cuba', NULL, 'cuba', '+53', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(55, 'CY', 'Cyprus', NULL, 'cyprus', '+357', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(56, 'CZ', 'Czech Republic', NULL, 'czech-republic', '+420', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(57, 'DK', 'Denmark', NULL, 'denmark', '+45', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(58, 'DJ', 'Djibouti', NULL, 'djibouti', '+253', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(59, 'DM', 'Dominica', NULL, 'dominica', '+1767', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(60, 'DO', 'Dominican Republic', NULL, 'dominican-republic', '+1809', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(61, 'TL', 'East Timor', NULL, 'east-timor', '+670', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(62, 'EC', 'Ecuador', NULL, 'ecuador', '+593', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(63, 'EG', 'Egypt', NULL, 'egypt', '+20', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(64, 'SV', 'El Salvador', NULL, 'el-salvador', '+503', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(65, 'GQ', 'Equatorial Guinea', NULL, 'equatorial-guinea', '+240', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(66, 'ER', 'Eritrea', NULL, 'eritrea', '+291', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(67, 'EE', 'Estonia', NULL, 'estonia', '+372', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(68, 'ET', 'Ethiopia', NULL, 'ethiopia', '+251', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(69, 'FK', 'Falkland Islands (Malvinas)', NULL, 'falkland-islands-malvinas', '+500', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(70, 'FO', 'Faroe Islands', NULL, 'faroe-islands', '+298', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(71, 'FJ', 'Fiji', NULL, 'fiji', '+679', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(72, 'FI', 'Finland', NULL, 'finland', '+358', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(73, 'FR', 'France', NULL, 'france', '+33', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(74, 'FX', 'France, Metropolitan', NULL, 'france-metropolitan', '+33', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(75, 'GF', 'French Guiana', NULL, 'french-guiana', '+594', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(76, 'PF', 'French Polynesia', NULL, 'french-polynesia', '+689', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(77, 'TF', 'French Southern Territories', NULL, 'french-southern-territories', '+262', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(78, 'GA', 'Gabon', NULL, 'gabon', '+241', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(79, 'GM', 'Gambia', NULL, 'gambia', '+220', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(80, 'GE', 'Georgia', NULL, 'georgia', '+995', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(81, 'DE', 'Germany', NULL, 'germany', '+49', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(82, 'GH', 'Ghana', NULL, 'ghana', '+233', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(83, 'GI', 'Gibraltar', NULL, 'gibraltar', '+350', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(84, 'GG', 'Guernsey', NULL, 'guernsey', '+44', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(85, 'GR', 'Greece', NULL, 'greece', '+30', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(86, 'GL', 'Greenland', NULL, 'greenland', '+299', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(87, 'GD', 'Grenada', NULL, 'grenada', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(88, 'GP', 'Guadeloupe', NULL, 'guadeloupe', '+590', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(89, 'GU', 'Guam', NULL, 'guam', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(90, 'GT', 'Guatemala', NULL, 'guatemala', '+502', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(91, 'GN', 'Guinea', NULL, 'guinea', '+224', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(92, 'GW', 'Guinea-Bissau', NULL, 'guinea-bissau', '+245', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(93, 'GY', 'Guyana', NULL, 'guyana', '+592', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(94, 'HT', 'Haiti', NULL, 'haiti', '+509', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(95, 'HM', 'Heard and Mc Donald Islands', NULL, 'heard-and-mc-donald-islands', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(96, 'HN', 'Honduras', NULL, 'honduras', '+504', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(97, 'HK', 'Hong Kong', NULL, 'hong-kong', '+852', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(98, 'HU', 'Hungary', NULL, 'hungary', '+36', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(99, 'IS', 'Iceland', NULL, 'iceland', '+354', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(100, 'IN', 'India', NULL, 'india', '+91', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(101, 'IM', 'Isle of Man', NULL, 'isle-of-man', '+44', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(102, 'ID', 'Indonesia', NULL, 'indonesia', '+62', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(103, 'IR', 'Iran (Islamic Republic of)', NULL, 'iran-islamic-republic-of', '+98', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(104, 'IQ', 'Iraq', NULL, 'iraq', '+964', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(105, 'IE', 'Ireland', NULL, 'ireland', '+353', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(106, 'IL', 'Israel', NULL, 'israel', '+972', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(107, 'IT', 'Italy', NULL, 'italy', '+39', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(108, 'CI', 'Ivory Coast', NULL, 'ivory-coast', '+225', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(109, 'JE', 'Jersey', NULL, 'jersey', '+44', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(110, 'JM', 'Jamaica', NULL, 'jamaica', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(111, 'JP', 'Japan', NULL, 'japan', '+81', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(112, 'JO', 'Jordan', NULL, 'jordan', '+962', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(113, 'KZ', 'Kazakhstan', NULL, 'kazakhstan', '+7', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(114, 'KE', 'Kenya', NULL, 'kenya', '+254', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(115, 'KI', 'Kiribati', NULL, 'kiribati', '+686', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(116, 'KP', 'Korea, Democratic Peoples Republic of', NULL, 'korea-democratic-peoples-republic-of', '+850', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(117, 'KR', 'Korea, Republic of', NULL, 'korea-republic-of', '+82', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(118, 'XK', 'Kosovo', NULL, 'kosovo', '+383', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(119, 'KW', 'Kuwait', NULL, 'kuwait', '+965', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(120, 'KG', 'Kyrgyzstan', NULL, 'kyrgyzstan', '+996', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(121, 'LA', 'Lao Peoples Democratic Republic', NULL, 'lao-peoples-democratic-republic', '+856', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(122, 'LV', 'Latvia', NULL, 'latvia', '+371', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(123, 'LB', 'Lebanon', NULL, 'lebanon', '+961', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(124, 'LS', 'Lesotho', NULL, 'lesotho', '+266', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(125, 'LR', 'Liberia', NULL, 'liberia', '+231', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(126, 'LY', 'Libyan Arab Jamahiriya', NULL, 'libyan-arab-jamahiriya', '+218', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(127, 'LI', 'Liechtenstein', NULL, 'liechtenstein', '+423', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(128, 'LT', 'Lithuania', NULL, 'lithuania', '+370', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(129, 'LU', 'Luxembourg', NULL, 'luxembourg', '+352', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(130, 'MO', 'Macau', NULL, 'macau', '+853', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(131, 'MK', 'North Macedonia', NULL, 'north-macedonia', '+389', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(132, 'MG', 'Madagascar', NULL, 'madagascar', '+261', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(133, 'MW', 'Malawi', NULL, 'malawi', '+265', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(134, 'MY', 'Malaysia', NULL, 'malaysia', '+60', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(135, 'MV', 'Maldives', NULL, 'maldives', '+960', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(136, 'ML', 'Mali', NULL, 'mali', '+223', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(137, 'MT', 'Malta', NULL, 'malta', '+356', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(138, 'MH', 'Marshall Islands', NULL, 'marshall-islands', '+692', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(139, 'MQ', 'Martinique', NULL, 'martinique', '+596', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(140, 'MR', 'Mauritania', NULL, 'mauritania', '+222', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(141, 'MU', 'Mauritius', NULL, 'mauritius', '+230', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(142, 'YT', 'Mayotte', NULL, 'mayotte', '+262', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(143, 'MX', 'Mexico', NULL, 'mexico', '+52', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(144, 'FM', 'Micronesia, Federated States of', NULL, 'micronesia-federated-states-of', '+691', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(145, 'MD', 'Moldova, Republic of', NULL, 'moldova-republic-of', '+373', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(146, 'MC', 'Monaco', NULL, 'monaco', '+377', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(147, 'MN', 'Mongolia', NULL, 'mongolia', '+976', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(148, 'ME', 'Montenegro', NULL, 'montenegro', '+382', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(149, 'MS', 'Montserrat', NULL, 'montserrat', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(150, 'MA', 'Morocco', NULL, 'morocco', '+212', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(151, 'MZ', 'Mozambique', NULL, 'mozambique', '+258', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(152, 'MM', 'Myanmar', NULL, 'myanmar', '+95', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(153, 'NA', 'Namibia', NULL, 'namibia', '+264', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(154, 'NR', 'Nauru', NULL, 'nauru', '+674', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(155, 'NP', 'Nepal', NULL, 'nepal', '+977', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(156, 'NL', 'Netherlands', NULL, 'netherlands', '+31', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(157, 'AN', 'Netherlands Antilles', NULL, 'netherlands-antilles', '+599', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(158, 'NC', 'New Caledonia', NULL, 'new-caledonia', '+687', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(159, 'NZ', 'New Zealand', NULL, 'new-zealand', '+64', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(160, 'NI', 'Nicaragua', NULL, 'nicaragua', '+505', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(161, 'NE', 'Niger', NULL, 'niger', '+227', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(162, 'NG', 'Nigeria', NULL, 'nigeria', '+234', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(163, 'NU', 'Niue', NULL, 'niue', '+683', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(164, 'NF', 'Norfolk Island', NULL, 'norfolk-island', '+672', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(165, 'MP', 'Northern Mariana Islands', NULL, 'northern-mariana-islands', '+1-670', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(166, 'NO', 'Norway', NULL, 'norway', '+47', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(167, 'OM', 'Oman', NULL, 'oman', '+968', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(168, 'PK', 'Pakistan', NULL, 'pakistan', '+92', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(169, 'PW', 'Palau', NULL, 'palau', '+680', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(170, 'PS', 'Palestine', NULL, 'palestine', '+970', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(171, 'PA', 'Panama', NULL, 'panama', '+507', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(172, 'PG', 'Papua New Guinea', NULL, 'papua-new-guinea', '+675', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(173, 'PY', 'Paraguay', NULL, 'paraguay', '+595', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(174, 'PE', 'Peru', NULL, 'peru', '+51', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(175, 'PH', 'Philippines', NULL, 'philippines', '+63', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(176, 'PN', 'Pitcairn', NULL, 'pitcairn', '+870', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(177, 'PL', 'Poland', NULL, 'poland', '+48', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(178, 'PT', 'Portugal', NULL, 'portugal', '+351', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(179, 'PR', 'Puerto Rico', NULL, 'puerto-rico', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(180, 'QA', 'Qatar', NULL, 'qatar', '+974', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(181, 'RE', 'Reunion', NULL, 'reunion', '+262', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(182, 'RO', 'Romania', NULL, 'romania', '+40', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(183, 'RU', 'Russian Federation', NULL, 'russian-federation', '+7', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(184, 'RW', 'Rwanda', NULL, 'rwanda', '+250', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(185, 'KN', 'Saint Kitts and Nevis', NULL, 'saint-kitts-and-nevis', '+869', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(186, 'LC', 'Saint Lucia', NULL, 'saint-lucia', '+758', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(187, 'VC', 'Saint Vincent and the Grenadines', NULL, 'saint-vincent-and-the-grenadines', '+784', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(188, 'WS', 'Samoa', NULL, 'samoa', '+685', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(189, 'SM', 'San Marino', NULL, 'san-marino', '+378', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(190, 'ST', 'Sao Tome and Principe', NULL, 'sao-tome-and-principe', '+239', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(191, 'SA', 'Saudi Arabia', NULL, 'saudi-arabia', '+966', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(192, 'SN', 'Senegal', NULL, 'senegal', '+221', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(193, 'RS', 'Serbia', NULL, 'serbia', '+381', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(194, 'SC', 'Seychelles', NULL, 'seychelles', '+248', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(195, 'SL', 'Sierra Leone', NULL, 'sierra-leone', '+232', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(196, 'SG', 'Singapore', NULL, 'singapore', '+65', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(197, 'SK', 'Slovakia', NULL, 'slovakia', '+421', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(198, 'SI', 'Slovenia', NULL, 'slovenia', '+386', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(199, 'SB', 'Solomon Islands', NULL, 'solomon-islands', '+677', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(200, 'SO', 'Somalia', NULL, 'somalia', '+252', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(201, 'ZA', 'South Africa', NULL, 'south-africa', '+27', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(202, 'GS', 'South Georgia South Sandwich Islands', NULL, 'south-georgia-south-sandwich-islands', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(203, 'SS', 'South Sudan', NULL, 'south-sudan', '+211', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(204, 'ES', 'Spain', NULL, 'spain', '+34', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(205, 'LK', 'Sri Lanka', NULL, 'sri-lanka', '+94', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(206, 'SH', 'St. Helena', NULL, 'st-helena', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(207, 'PM', 'St. Pierre and Miquelon', NULL, 'st-pierre-and-miquelon', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(208, 'SD', 'Sudan', NULL, 'sudan', '+249', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(209, 'SJ', 'Svalbard and Jan Mayen Islands', NULL, 'svalbard-and-jan-mayen-islands', '+47', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(210, 'SZ', 'Eswatini', NULL, 'eswatini', '+268', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(211, 'SE', 'Sweden', NULL, 'sweden', '+46', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(212, 'CH', 'Switzerland', NULL, 'switzerland', '+41', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(213, 'SY', 'Syrian Arab Republic', NULL, 'syrian-arab-republic', '+963', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(214, 'TW', 'Taiwan', NULL, 'taiwan', '+886', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(215, 'TJ', 'Tajikistan', NULL, 'tajikistan', '+992', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(216, 'TZ', 'Tanzania, United Republic of', NULL, 'tanzania-united-republic-of', '+255', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(217, 'TH', 'Thailand', NULL, 'thailand', '+66', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(218, 'TG', 'Togo', NULL, 'togo', '+228', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(219, 'TK', 'Tokelau', NULL, 'tokelau', '+690', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(220, 'TO', 'Tonga', NULL, 'tonga', '+676', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(221, 'TT', 'Trinidad and Tobago', NULL, 'trinidad-and-tobago', '+1-868', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(222, 'TN', 'Tunisia', NULL, 'tunisia', '+216', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(223, 'TR', 'Turkey', NULL, 'turkey', '+90', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(224, 'TM', 'Turkmenistan', NULL, 'turkmenistan', '+993', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(225, 'TC', 'Turks and Caicos Islands', NULL, 'turks-and-caicos-islands', '+1-649', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(226, 'TV', 'Tuvalu', NULL, 'tuvalu', '+688', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(227, 'UG', 'Uganda', NULL, 'uganda', '+256', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(228, 'UA', 'Ukraine', NULL, 'ukraine', '+380', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(229, 'AE', 'United Arab Emirates', NULL, 'united-arab-emirates', '+971', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(230, 'GB', 'United Kingdom', NULL, 'united-kingdom', '+44', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(231, 'US', 'United States', NULL, 'united-states', '+1', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(232, 'UM', 'United States minor outlying islands', NULL, 'united-states-minor-outlying-islands', '', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(233, 'UY', 'Uruguay', NULL, 'uruguay', '+598', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(234, 'UZ', 'Uzbekistan', NULL, 'uzbekistan', '+998', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(235, 'VA', 'Vatican City State', NULL, 'vatican-city-state', '+379', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(236, 'VE', 'Venezuela', NULL, 'venezuela', '+58', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(237, 'VN', 'Vietnam', NULL, 'vietnam', '+84', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(238, 'VG', 'Virgin Islands (British)', NULL, 'virgin-islands-british', '+1284', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(239, 'VI', 'Virgin Islands (U.S.)', NULL, 'virgin-islands-us', '+1340', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(240, 'WF', 'Wallis and Futuna Islands', NULL, 'wallis-and-futuna-islands', '+681', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(241, 'EH', 'Western Sahara', NULL, 'western-sahara', '+212', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(242, 'YE', 'Yemen', NULL, 'yemen', '+967', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(243, 'ZM', 'Zambia', NULL, 'zambia', '+260', NULL, NULL, NULL, NULL, '1', NULL, NULL),
(244, 'ZW', 'Zimbabwe', NULL, 'zimbabwe', '+263', NULL, NULL, NULL, NULL, '1', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `id` bigint UNSIGNED NOT NULL,
  `currency_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`id`, `currency_name`, `currency_icon`, `currency_position`, `currency_status`, `created_at`, `updated_at`) VALUES
(1, 'BDT', '৳', 'Left', '2', '2024-05-04 08:05:55', '2024-05-20 01:12:43');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_charges`
--

CREATE TABLE `delivery_charges` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_charges`
--

INSERT INTO `delivery_charges` (`id`, `title`, `price`, `status`, `created_at`, `updated_at`) VALUES
(4, 'ঢাকার বাইরে: ৳ 110.00', '110', '1', '2024-07-05 09:34:41', '2024-07-05 09:34:41'),
(5, 'ঢাকার মধ্যে: ৳ 70.00', '70', '1', '2024-07-05 09:35:17', '2024-07-05 09:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `image`, `title`, `slug`, `description`, `meta_title`, `meta_keywords`, `meta_description`, `views`, `status`, `created_at`, `updated_at`) VALUES
(5, NULL, 'What is MarT?', 'what-is-mart', '<p>MarT is a premier e-commerce platform where you can find a variety of products ranging from electronics, fashion, home appliances, and more. We aim to provide a seamless shopping experience with a user-friendly interface, secure payment options, and efficient delivery services. Our mission is to bring quality products to your doorstep, making online shopping convenient and enjoyable. At MarT, customer satisfaction is our top priority, and we constantly strive to exceed your expectations with our extensive product range and excellent customer service.</p>', 'What is MarT?', NULL, NULL, '0', '1', '2024-06-28 02:40:36', '2024-06-28 02:40:36'),
(6, NULL, 'How do I create an account on MarT?', 'how-do-i-create-an-account-on-mart', '<p>Creating an account on MarT is simple and straightforward. Click on the \"Sign Up\" button on the top right corner of the homepage. You will be prompted to enter your personal details, including your name, email address, and a password. Once you have filled in the required information, click \"Submit.\" You will receive a confirmation email to verify your account. Click on the link in the email, and your account will be activated. Having an account allows you to track your orders, save your favorite items, and enjoy a personalized shopping experience.</p>', 'How do I create an account on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:40:48', '2024-06-28 02:40:48'),
(7, NULL, 'How do I place an order on MarT?', 'how-do-i-place-an-order-on-mart', '<p>Placing an order on MarT is easy. First, browse our categories or use the search bar to find the products you want. Once you have selected a product, choose the desired quantity and click \"Add to Cart.\" You can continue shopping or proceed to checkout. At checkout, review your order details, enter your shipping information, and select a payment method. After confirming your payment, you will receive an order confirmation email. You can track the status of your order in the \"My Orders\" section of your account.</p>', 'How do I place an order on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:40:59', '2024-06-28 02:40:59'),
(8, NULL, 'What payment methods are accepted on MarT?', 'what-payment-methods-are-accepted-on-mart', '<p>MarT accepts a variety of payment methods to provide you with a convenient shopping experience. You can pay using major credit and debit cards, including Visa, MasterCard, and American Express. We also accept payments through PayPal, which ensures secure and quick transactions. For local customers, we offer cash on delivery (COD) as an option. Additionally, we support digital wallet payments and bank transfers. All payment methods are processed securely to protect your personal and financial information.</p>', 'What payment methods are accepted on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:41:11', '2024-06-28 02:41:11'),
(9, NULL, 'How do I track my order on MarT?', 'how-do-i-track-my-order-on-mart', '<p>Tracking your order on MarT is simple. Once your order is shipped, you will receive a shipping confirmation email containing a tracking number and a link to the courier&rsquo;s tracking page. You can also log in to your MarT account and go to the \"My Orders\" section. Here, you will find all your orders along with their current status and tracking information. Enter the tracking number on the courier&rsquo;s website to get real-time updates on the location and estimated delivery time of your package.</p>', 'How do I track my order on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:41:22', '2024-06-28 02:41:22'),
(10, NULL, 'What is MarT\'s return policy?', 'what-is-marts-return-policy', '<p>At MarT, we want you to be completely satisfied with your purchase. If you are not happy with an item, you can return it within 30 days of delivery for a full refund or exchange, provided it is in its original condition and packaging. To initiate a return, log in to your account and go to the \"My Orders\" section. Select the order you want to return and follow the instructions. Once we receive the returned item, we will process your refund or exchange. Please note that some items, such as perishable goods and personalized products, may not be eligible for return.</p>', 'What is MarT\'s return policy?', NULL, NULL, '0', '1', '2024-06-28 02:41:33', '2024-06-28 02:41:33'),
(11, NULL, 'How do I contact MarT customer service?', 'how-do-i-contact-mart-customer-service', '<p>MarT\'s customer service team is here to help you with any questions or issues you may have. You can reach us through various channels. For immediate assistance, use our live chat feature on the website. You can also email us at <a rel=\"noreferrer\">support@mart.com</a> or call our customer service hotline at 1-800-MART-123. Our customer service representatives are available Monday to Friday from 9 AM to 6 PM. Additionally, you can reach out to us on social media platforms such as Facebook, Twitter, and Instagram. We strive to respond to all inquiries promptly.</p>', 'How do I contact MarT customer service?', NULL, NULL, '0', '1', '2024-06-28 02:41:43', '2024-06-28 02:41:43'),
(12, NULL, 'Does MarT offer international shipping?', 'does-mart-offer-international-shipping', '<p>Yes, MarT offers international shipping to many countries around the world. When placing an order, select your destination country during checkout, and the shipping cost will be calculated based on your location. Delivery times for international orders may vary depending on the destination and the shipping method selected. Please note that customs duties and taxes may apply and are the responsibility of the customer. We recommend checking with your local customs office for more information on applicable fees.</p>', 'Does MarT offer international shipping?', NULL, NULL, '0', '1', '2024-06-28 02:41:54', '2024-06-28 02:41:54'),
(13, NULL, 'How do I apply a discount code on MarT?', 'how-do-i-apply-a-discount-code-on-mart', '<p>Applying a discount code on MarT is easy. When you are ready to check out, go to your cart and look for the \"Discount Code\" field. Enter your discount code in the provided space and click \"Apply.\" The discount will be reflected in your total order amount. Make sure to check the terms and conditions of the discount code, as some codes may have restrictions or expiration dates. If you encounter any issues applying the discount code, please contact our customer service team for assistance.</p>', 'How do I apply a discount code on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:42:04', '2024-06-28 02:42:04'),
(14, NULL, 'What should I do if I forget my MarT account password?', 'what-should-i-do-if-i-forget-my-mart-account-password', '<p>If you forget your MarT account password, don\'t worry. Go to the login page and click on the \"Forgot Password?\" link. Enter the email address associated with your account, and we will send you an email with instructions on how to reset your password. Follow the link in the email to create a new password. Make sure your new password is strong and secure. If you do not receive the password reset email, check your spam or junk folder, or contact our customer service team for further assistance.</p>', 'What should I do if I forget my MarT account password?', NULL, NULL, '0', '1', '2024-06-28 02:42:21', '2024-06-28 02:42:21'),
(15, NULL, 'How do I cancel an order on MarT?', 'how-do-i-cancel-an-order-on-mart', '<p>If you need to cancel an order on MarT, you can do so before it has been shipped. Log in to your account and go to the \"My Orders\" section. Find the order you want to cancel and click on the \"Cancel Order\" button. If the cancel option is not available, it means your order has already been processed and shipped. In this case, you can return the item once you receive it. For further assistance with order cancellations, please contact our customer service team. We will do our best to accommodate your request.</p>', 'How do I cancel an order on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:42:33', '2024-06-28 02:42:33'),
(16, NULL, 'Are my personal details secure on MarT?', 'are-my-personal-details-secure-on-mart', '<p>At MarT, we take the security of your personal details very seriously. We use advanced encryption technologies to protect your information and ensure that your data is stored securely. Our website is SSL certified, meaning all transactions and communications between your browser and our servers are encrypted. We also adhere to strict privacy policies and do not share your personal information with third parties without your consent. You can shop with confidence, knowing that your personal details are safe with us.</p>', 'Are my personal details secure on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:42:45', '2024-06-28 02:42:45'),
(17, NULL, 'How do I subscribe to the MarT newsletter?', 'how-do-i-subscribe-to-the-mart-newsletter', '<p>Subscribing to the MarT newsletter is a great way to stay updated on our latest products, promotions, and exclusive offers. To subscribe, scroll to the bottom of our homepage and find the newsletter subscription box. Enter your email address and click \"Subscribe.\" You will receive a confirmation email to verify your subscription. Once confirmed, you will start receiving our newsletters. You can unsubscribe at any time by clicking the \"Unsubscribe\" link at the bottom of any newsletter email. We respect your privacy and will only use your email for newsletter communications.</p>', 'How do I subscribe to the MarT newsletter?', NULL, NULL, '0', '1', '2024-06-28 02:42:54', '2024-06-28 02:42:54'),
(18, NULL, 'What are MarT\'s shipping options and costs?', 'what-are-marts-shipping-options-and-costs', '<p>MarT offers various shipping options to suit your needs. We provide standard shipping, expedited shipping, and express shipping. The cost of shipping depends on the shipping method chosen and the destination of your order. During checkout, you will see the available shipping options and their respective costs. We also offer free standard shipping on orders over a certain amount, which will be clearly indicated on our website. Shipping times vary based on the method chosen and your location. You can track your order once it has been shipped.</p>', 'What are MarT\'s shipping options and costs?', NULL, NULL, '0', '1', '2024-06-28 02:43:10', '2024-06-28 02:43:10'),
(19, NULL, 'How do I update my account information on MarT?', 'how-do-i-update-my-account-information-on-mart', '<p>Keeping your account information up-to-date on MarT is important for a smooth shopping experience. To update your information, log in to your account and go to the \"Account Settings\" or \"Profile\" section. Here, you can update your personal details, including your name, email address, phone number, and shipping address. Make sure to save any changes you make. If you encounter any issues while updating your information, please contact our customer service team for assistance. Keeping your details current ensures you receive timely updates and accurate order deliveries.</p>', 'How do I update my account information on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:43:20', '2024-06-28 02:43:20'),
(20, NULL, 'Does MarT have a mobile app?', 'does-mart-have-a-mobile-app', '<p>Yes, MarT has a mobile app available for both iOS and Android devices. The MarT app provides a convenient way to shop on-the-go, offering the same great features as our website. You can browse products, place orders, track shipments, and manage your account all from your mobile device. The app also sends notifications about exclusive deals and promotions. To download the MarT app, visit the Apple App Store or Google Play Store and search for \"MarT E-commerce.\" Install the app and log in with your MarT account to start shopping.</p>', 'Does MarT have a mobile app?', NULL, NULL, '0', '1', '2024-06-28 02:43:30', '2024-06-28 02:43:30'),
(21, NULL, 'How do I leave a review for a product on MarT?', 'how-do-i-leave-a-review-for-a-product-on-mart', '<p>Leaving a review for a product on MarT helps other customers make informed decisions. To leave a review, log in to your account and go to the \"My Orders\" section. Find the order containing the product you want to review and click on the \"Write a Review\" button. You can rate the product using the star rating system and write your comments</p>', 'How do I leave a review for a product on MarT?', NULL, NULL, '0', '1', '2024-06-28 02:43:55', '2024-06-28 02:43:55');

-- --------------------------------------------------------

--
-- Table structure for table `header_links`
--

CREATE TABLE `header_links` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `header_links`
--

INSERT INTO `header_links` (`id`, `title`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, '234525', '<div class=\"col-md-12\">\r\n                                    <label for=\"description\" class=\"\">\r\n                                        Description <span class=\"text-danger\">*</span>\r\n                                    </label>\r\n                                    <textarea name=\"description\" value=\"\" class=\"form-control textarea\" id=\"description\" rows=\"20\"\r\n                                        placeholder=\"Write a Code\">{{ old(\'description\') ?? $headerLink->description }}</textarea>\r\n                                </div>', '1', '2024-07-10 23:27:43', '2024-07-10 23:27:43'),
(2, '3456346 okay mam', '<div class=\"col-md-12\">\r\n                                    <label for=\"description\" class=\"\">\r\n                                        Description <span class=\"text-danger\">*</span>\r\n                                    </label>\r\n                                    <textarea name=\"description\" value=\"\" class=\"form-control textarea\" id=\"description\" rows=\"20\"\r\n                                        placeholder=\"Write a Code\">{{ old(\'description\') ?? $headerLink->description }}</textarea>\r\n </div>', '1', '2024-07-10 23:27:48', '2024-07-10 23:28:08'),
(3, 'Veniam natus proide', '<div class=\"col-md-12\">\r\n                                    <label for=\"description\" class=\"\">\r\n                                        Description <span class=\"text-danger\">*</span>\r\n                                    </label>\r\n                                    <textarea name=\"description\" value=\"\" class=\"form-control textarea\" id=\"description\" rows=\"20\"\r\n                                        placeholder=\"Write a Code\">{{ old(\'description\') ?? $headerLink->description }}</textarea>\r\n                                </div>', '1', '2024-07-10 23:27:53', '2024-07-10 23:28:16');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logos`
--

CREATE TABLE `logos` (
  `id` bigint UNSIGNED NOT NULL,
  `favicon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'favicon.png',
  `frontlogo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'frontlogo.png',
  `backlogo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'backlogo.png',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logos`
--

INSERT INTO `logos` (`id`, `favicon`, `frontlogo`, `backlogo`, `created_at`, `updated_at`) VALUES
(1, '20240420162054-favicon-psfm.png', '20240420164435-frontlogo-psfm.png', '20240420163014-backlogo-psfm.png', '2024-04-20 00:07:54', '2024-04-20 10:44:35');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2023_10_02_210811_create_admins_table', 1),
(5, '2023_10_09_195249_create_services_table', 1),
(6, '2023_10_10_074319_create_blogs_table', 1),
(7, '2023_10_11_063926_create_abouts_table', 1),
(8, '2023_10_16_053654_create_teams_table', 1),
(9, '2023_10_27_210226_create_logos_table', 1),
(10, '2023_10_28_085904_create_countries_table', 1),
(11, '2023_10_29_190210_create_banks_table', 1),
(12, '2023_12_04_085822_create_products_table', 1),
(13, '2023_12_04_085823_create_product_settings_table', 1),
(14, '2023_12_04_085823_create_products_multiples_table', 1),
(15, '2023_12_04_085824_create_product_coupons_table', 1),
(16, '2023_12_04_085834_create_product_categories_table', 1),
(17, '2023_12_04_085835_create_product_sub_categories_table', 1),
(18, '2023_12_04_085836_create_product_sup_categories_table', 1),
(19, '2023_12_04_085845_create_product_colors_table', 1),
(20, '2023_12_04_085907_create_product_sizes_table', 1),
(21, '2023_12_04_085922_create_product_faqs_table', 1),
(22, '2023_12_04_090656_create_product_tags_table', 1),
(23, '2023_12_09_105552_create_product_brands_table', 1),
(24, '2023_12_21_174455_create_product_carts_table', 1),
(25, '2023_12_22_045510_create_product_wishlists_table', 1),
(26, '2023_12_23_072342_create_product_orders_table', 1),
(27, '2023_12_23_072355_create_product_order_items_table', 1),
(28, '2023_12_23_072356_create_visitors_table', 1),
(29, '2024_03_19_192832_create_personal_access_tokens_table', 1),
(30, '2024_03_21_064914_create_website_seos_table', 1),
(31, '2024_03_21_071050_create_website_views_table', 1),
(32, '2024_03_23_180336_create_website_infos_table', 1),
(33, '2024_04_01_174367_create_page_settings_table', 1),
(34, '2024_04_18_055846_create_banners_table', 1),
(35, '2024_04_19_054029_create_success_stories_table', 1),
(36, '2024_04_19_054658_create_personal_infos_table', 1),
(37, '2023_12_04_085811_create_currencies_table', 2),
(38, '2023_12_04_085812_create_taxes_table', 3),
(39, '2023_10_29_190210_create_adbance_payments_table', 4),
(40, '2024_04_01_174369_create_page_settings_table', 5),
(41, '2024_04_01_174368_create_page_settings_table', 6),
(42, '2024_04_01_174350_create_page_settings_table', 7),
(43, '2024_04_01_174340_create_page_settings_table', 8),
(44, '2024_04_01_174346_create_page_settings_table', 9),
(45, '2024_04_01_174342_create_page_settings_table', 10),
(46, '2024_04_01_174345_create_page_settings_table', 11),
(47, '2024_04_01_174349_create_page_settings_table', 12),
(48, '2024_04_01_174359_create_page_settings_table', 13),
(49, '2024_05_18_180406_create_checkout_settings_table', 14),
(50, '2024_05_18_194607_create_website_registrations_table', 15),
(51, '2024_05_18_194617_create_website_registrations_table', 16),
(52, '2024_04_01_174375_create_page_settings_table', 17),
(53, '2023_10_02_210804_create_admins_table', 18),
(54, '2024_06_15_054248_create_privacy_policies_table', 19),
(55, '2024_06_27_050829_create_return_refund_policies_table', 20),
(56, '2024_06_27_053654_create_terms_conditions_table', 21),
(57, '2024_06_27_063748_create_nav_menus_table', 22),
(58, '2024_06_27_063750_create_nav_menus_table', 23),
(59, '2024_04_01_174378_create_page_settings_table', 24),
(60, '2024_06_28_041819_create_payment_policies_table', 25),
(61, '2024_06_28_060936_create_faqs_table', 26),
(62, '2024_07_05_065403_create_delivery_charges_table', 27),
(63, '2024_07_05_065404_create_delivery_charges_table', 28),
(64, '2024_07_11_051114_create_header_links_table', 29),
(65, '2024_08_01_152432_create_product_reviews_table', 30);

-- --------------------------------------------------------

--
-- Table structure for table `nav_menus`
--

CREATE TABLE `nav_menus` (
  `id` bigint UNSIGNED NOT NULL,
  `nav_menu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `product` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `category_01` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `category_02` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `previous` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `more` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `about` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `contact` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `privacy_policy` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `return_refund_policy` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `terms_conditions` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `personal_info` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `success_story` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `faq` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `testimonial` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `newsletter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `customer_support` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shipping_nnformation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sitemap` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `blog` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `service` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `team` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `login_info` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `logo_icone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `dark_mood` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nav_menus`
--

INSERT INTO `nav_menus` (`id`, `nav_menu`, `home`, `brand`, `product`, `shop`, `category_01`, `category_02`, `previous`, `more`, `about`, `contact`, `privacy_policy`, `return_refund_policy`, `terms_conditions`, `personal_info`, `success_story`, `faq`, `testimonial`, `newsletter`, `customer_support`, `shipping_nnformation`, `sitemap`, `blog`, `service`, `team`, `login_info`, `logo_icone`, `dark_mood`, `created_at`, `updated_at`) VALUES
(1, '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '2024-06-27 01:34:09', '2024-06-27 01:40:14');

-- --------------------------------------------------------

--
-- Table structure for table `page_settings`
--

CREATE TABLE `page_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `home_pdt_size_xxl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_size_xl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_size_lg` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_size_md` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_size_sm` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_size_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_banner_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_welcome_message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_best_sell` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_best_sell_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_latest` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_latest_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_popular` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_popular_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_tranding` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_tranding_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_best_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_best_category_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_banner_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_ads` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_category_show_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_category_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_category_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_category_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_category_size_xxl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_category_size_xl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_category_size_lg` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_category_size_md` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_category_size_sm` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_category_size_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_blog` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_service` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_size_xxl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_size_xl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_size_lg` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_size_md` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_size_sm` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_size_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_sub_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_product_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_brands` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_rating` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_sales` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `shop_pdt_filter_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `home_pdt_height` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '260',
  `home_pdt_width` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '100',
  `shop_pdt_height` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '200',
  `shop_pdt_width` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '100',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_settings`
--

INSERT INTO `page_settings` (`id`, `home_pdt_size_xxl`, `home_pdt_size_xl`, `home_pdt_size_lg`, `home_pdt_size_md`, `home_pdt_size_sm`, `home_pdt_size_phone`, `home_banner`, `home_banner_quantity`, `home_welcome_message`, `home_pdt_best_sell`, `home_pdt_best_sell_quantity`, `home_pdt_latest`, `home_pdt_latest_quantity`, `home_pdt_popular`, `home_pdt_popular_quantity`, `home_pdt_tranding`, `home_pdt_tranding_quantity`, `home_pdt_best_category`, `home_pdt_best_category_quantity`, `home_pdt_banner`, `home_pdt_banner_quantity`, `home_pdt_ads`, `home_pdt_category`, `home_pdt_category_show_quantity`, `home_pdt_category_image`, `home_pdt_category_name`, `home_pdt_category_quantity`, `home_category_size_xxl`, `home_category_size_xl`, `home_category_size_lg`, `home_category_size_md`, `home_category_size_sm`, `home_category_size_phone`, `home_blog`, `home_service`, `shop_pdt_size_xxl`, `shop_pdt_size_xl`, `shop_pdt_size_lg`, `shop_pdt_size_md`, `shop_pdt_size_sm`, `shop_pdt_size_phone`, `shop_pdt_filter`, `shop_pdt_filter_category`, `shop_pdt_filter_sub_category`, `shop_pdt_filter_product_type`, `shop_pdt_filter_brands`, `shop_pdt_filter_rating`, `shop_pdt_filter_sales`, `shop_pdt_filter_color`, `home_pdt_height`, `home_pdt_width`, `shop_pdt_height`, `shop_pdt_width`, `created_at`, `updated_at`) VALUES
(1, '3', '3', '3', '4', '6', '6', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '1', '2', '2', '2', '3', '3', '4', '1', '1', '3', '3', '3', '4', '6', '6', '1', '1', '1', '1', '1', '1', '1', '1', '260', '100', '200', '100', '2024-06-27 01:46:50', '2024-07-02 02:54:14');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_policies`
--

CREATE TABLE `payment_policies` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_policies`
--

INSERT INTO `payment_policies` (`id`, `image`, `title`, `description`, `video_url`, `website_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 'default.png', NULL, '<p>At MaRT, we are committed to providing you with a seamless and secure shopping experience. This payment policy outlines the payment methods we accept, our procedures for processing payments, and how we handle payment-related issues. Please read this policy carefully to understand our practices regarding payments.</p>\r\n<h4>Accepted Payment Methods</h4>\r\n<p>MaRT offers a variety of payment methods to ensure you can choose the one that best suits your needs. We accept the following payment methods:</p>\r\n<ol>\r\n<li><strong>Credit/Debit Cards:</strong> We accept all major credit and debit cards, including Visa, MasterCard, American Express, and Discover.</li>\r\n<li><strong>PayPal:</strong> Pay securely using your PayPal account.</li>\r\n<li><strong>Bank Transfers:</strong> Direct bank transfers are available for larger purchases.</li>\r\n<li><strong>Digital Wallets:</strong> We accept payments through popular digital wallets like Apple Pay, Google Pay, and Samsung Pay.</li>\r\n<li><strong>Buy Now, Pay Later:</strong> We offer financing options through partners like Afterpay and Klarna, allowing you to spread the cost of your purchase over time.</li>\r\n</ol>\r\n<h4>Payment Security</h4>\r\n<p>Your security is our priority. MaRT uses advanced encryption technologies to protect your payment information. Our website is SSL certified, ensuring that all transactions are secure and your personal information is kept confidential. We do not store your credit card details on our servers. For added security, we use 3D Secure for card payments, requiring an additional verification step with your card issuer.</p>\r\n<h4>Payment Processing</h4>\r\n<p>Payments are processed at the point of sale. Once your payment has been successfully processed, you will receive an email confirmation with your order details. Please ensure that your email address is correct to receive this confirmation. In the event of a payment issue, our customer service team will contact you to resolve the matter.</p>\r\n<h4>Failed Transactions</h4>\r\n<p>If a payment fails, please check the following:</p>\r\n<ul>\r\n<li>Ensure that all card details are entered correctly.</li>\r\n<li>Check that your card has not expired.</li>\r\n<li>Make sure you have sufficient funds in your account.</li>\r\n<li>Contact your bank to ensure there are no restrictions on your card.</li>\r\n</ul>\r\n<p>If you continue to experience issues, please contact our customer service team for assistance.</p>\r\n<h4>Refunds and Returns</h4>\r\n<p>For information on refunds and returns, please refer to our <a href=\"#\" rel=\"noreferrer\">Return Policy</a>. Refunds will be processed using the original payment method. Please allow up to 7-10 business days for the refund to appear in your account.</p>\r\n<h4>Contact Us</h4>\r\n<p>If you have any questions or concerns about our payment policy, please contact our customer service team at <a rel=\"noreferrer\">support@mart.com</a>. We are here to assist you with any payment-related inquiries.</p>\r\n<h4>Conclusion</h4>\r\n<p>At MaRT, we strive to provide a secure and convenient payment experience for all our customers. Thank you for choosing MaRT for your shopping needs.</p>', NULL, NULL, '9', '0', '2024-06-27 22:25:02', '2024-06-28 03:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_infos`
--

CREATE TABLE `personal_infos` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wattsup_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_page_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fiverr_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkdin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `radit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiktok` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pintarest` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `skills` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_infos`
--

INSERT INTO `personal_infos` (`id`, `name`, `address`, `email`, `number`, `wattsup_number`, `facebook`, `facebook_page_url`, `fiverr_url`, `video_url`, `youtube`, `instagram`, `twitter`, `linkdin`, `radit`, `tiktok`, `pintarest`, `sort_description`, `description`, `skills`, `image`, `created_at`, `updated_at`) VALUES
(1, NULL, 'address', 'email.com', '01777777777777', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'avatar.png', '2024-04-20 00:07:59', '2024-04-20 00:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `privacy_policies`
--

CREATE TABLE `privacy_policies` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `privacy_policies`
--

INSERT INTO `privacy_policies` (`id`, `image`, `title`, `description`, `video_url`, `website_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 'default.png', NULL, '<p>Welcome to <strong>MaRT</strong>. We value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website .</p>\r\n<h3>**1. Information We Collect**</h3>\r\n<p>We may collect information about you in a variety of ways. The information we may collect on the Site includes:</p>\r\n<p>**Personal Data:** Personally identifiable information, such as your name, shipping address, email address, and telephone number, and demographic information, such as your age, gender, hometown, and interests, that you voluntarily give to us when you register with the Site or when you choose to participate in various activities related to the Site, such as online chat and message boards.</p>\r\n<p>**Derivative Data:** Information our servers automatically collect when you access the Site, such as your IP address, your browser type, your operating system, your access times, and the pages you have viewed directly before and after accessing the Site.</p>\r\n<p>**Financial Data:** Financial information, such as data related to your payment method (e.g., valid credit card number, card brand, expiration date) that we may collect when you purchase, order, return, exchange, or request information about our services from the Site.</p>\r\n<h3>**2. Use of Your Information**</h3>\r\n<p>We use the information we collect in the following ways:</p>\r\n<p>- To personalize your experience on our website.</p>\r\n<p>- To process your transactions quickly.</p>\r\n<p>- To send periodic emails regarding your order or other products and services.</p>\r\n<p>- To follow up with you after correspondence (live chat, email, or phone inquiries).</p>\r\n<h3>**3. Disclosure of Your Information**</h3>\r\n<p>We do not sell, trade, or otherwise transfer to outside parties your Personally Identifiable Information unless we provide users with advance notice. This does not include website hosting partners and other parties who assist us in operating our website, conducting our business, or serving our users, so long as those parties agree to keep this information confidential. We may also release information when it\'s release is appropriate to comply with the law, enforce our site policies, or protect ours or others\' rights, property, or safety.</p>\r\n<h3>**4. Security of Your Information**</h3>\r\n<p>We use administrative, technical, and physical security measures to help protect your personal information. While we have taken reasonable steps to secure the personal information you provide to us, please be aware that despite our efforts, no security measures are perfect or impenetrable, and no method of data transmission can be guaranteed against any interception or other type of misuse.</p>\r\n<h3>**5. Cookies and Tracking Technologies**</h3>\r\n<p>We may use cookies, web beacons, tracking pixels, and other tracking technologies on the Site to help customize the Site and improve your experience. For more information on how we use cookies, please refer to our Cookie Policy.</p>\r\n<h3>**6. Policy for Children**</h3>\r\n<p>We do not knowingly solicit information from or market to children under the age of 13. If we learn that we have collected personal information from a child under age 13 without verification of parental consent, we will delete that information as quickly as possible.</p>\r\n<h3>**7. Changes to This Privacy Policy**</h3>\r\n<p>We may update this Privacy Policy from time to time in order to reflect, for example, changes to our practices or for other operational, legal, or regulatory reasons. We will notify you of any changes by posting the new Privacy Policy on this page.</p>\r\n<h3>**8. Contact Us**</h3>\r\n<p>If you have questions or comments about this Privacy Policy, please contact us at:</p>\r\n<p>Thank you for visiting <strong>MaRT</strong>.</p>', NULL, NULL, '9', '0', '2024-06-26 07:31:03', '2024-06-30 00:36:33');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `images` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `seller_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `pdt_ctg_id` int DEFAULT NULL,
  `pdt_sub_ctg_id` int DEFAULT NULL,
  `pdt_sup_ctg_id` int DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_sell` bigint DEFAULT '0',
  `total_order` bigint DEFAULT '0',
  `advance_payment` bigint DEFAULT '0',
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buy_price` bigint DEFAULT '0',
  `old_price` bigint DEFAULT '0',
  `cost_price` bigint DEFAULT '0',
  `sell_price` bigint DEFAULT '0',
  `discount` bigint DEFAULT '0',
  `discount_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `item_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `is_popular` int DEFAULT '0',
  `is_trending` int DEFAULT '0',
  `is_banner` int DEFAULT '0',
  `stock_quantity` bigint DEFAULT '0',
  `purchase_quantity` bigint DEFAULT '0',
  `language` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `colors` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sizes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `coupon` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `store` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manage_stock` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `images`, `seller_id`, `pdt_ctg_id`, `pdt_sub_ctg_id`, `pdt_sup_ctg_id`, `title`, `slug`, `total_sell`, `total_order`, `advance_payment`, `brand`, `buy_price`, `old_price`, `cost_price`, `sell_price`, `discount`, `discount_type`, `item_type`, `is_popular`, `is_trending`, `is_banner`, `stock_quantity`, `purchase_quantity`, `language`, `country`, `stock_status`, `tags`, `colors`, `sizes`, `coupon`, `store`, `unit`, `end_date`, `manage_stock`, `sku`, `sort_description`, `description`, `code`, `uuid`, `views`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, '[\"2024042008191496818-isha-psfm.jpg\"]', '0', 11, 92, 1, 'Eco-Friendly Living: Simple Home Solutions', 'eco-friendly-living-simple-home-solutions', 0, 1, NULL, 'PSFM', 0, 0, 0, 0, 0, 'Percent', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"},{\"value\":\"Watches\"},{\"value\":\"Bags\"},{\"value\":\"Jewellery\"},{\"value\":\"Electronics Devices\"},{\"value\":\"TV &amp; Home Appliances\"},{\"value\":\"Electronic Accessories\"},{\"value\":\"Groceries\"},{\"value\":\"Home &amp; Lifestyle\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Explore practical, eco-conscious choices for a sustainable household.', '<p>Discover easy-to-implement solutions that make your home more environmentally friendly. This guide covers everything from using energy-efficient appliances and reducing waste to sourcing sustainable materials for home improvement projects. Learn how small changes can lead to significant environmental benefits and cost savings over time, helping you lead a greener lifestyle without sacrificing comfort or style.</p>', '2024042006183710962', 'cd372a023d65822c3bc4c6660f61d8c33f54ffbc2024042006183799250', '20', 1, NULL, NULL, NULL, '2024-04-20 00:18:37', '2024-07-11 15:10:25'),
(2, '[\"2024042008233675390-isha-psfm.jpg\"]', '0', 11, 93, 1, 'Modern Decor Trends for Urban Homes', 'modern-decor-trends-for-urban-homes', 0, 7, NULL, 'EleganceEssence', 0, 0, 0, 0, 0, 'Percent', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"Laborum Voluptas fu\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Stay updated with the latest in urban home decor.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Uncover the hottest trends shaping the interior design of urban homes today. From industrial aesthetics to biophilic designs, this detailed exploration dives into what makes modern urban interiors tick. Perfect for apartment dwellers or anyone looking to refresh their space with contemporary vibes, this resource offers creative ideas and inspiration to maximize both style and functionality in compact living areas.</span></p>', '2024042006241155616', '6b813f09795b88d53d49fee8996654e080ffb7162024042006241146498', '68', 1, 'Modern Decor Trends for Urban Homes', 'Uncover the hottest trends shaping the interior design of urban homes today. From industrial aesthetics to biophilic designs, this detailed exploration dives into what makes modern urban interiors tick. Perfect for apartment dwellers or anyone looking to refresh their space with contemporary vibes, this resource offers creative ideas and inspiration to maximize both style and functionality in compact living areas.', 'Uncover the hottest trends shaping the interior design of urban homes today. From industrial aesthetics to biophilic designs, this detailed exploration dives into what makes modern urban interiors tick. Perfect for apartment dwellers or anyone looking to refresh their space with contemporary vibes, this resource offers creative ideas and inspiration to maximize both style and functionality in compact living areas.', '2024-04-20 00:24:11', '2024-07-02 10:49:27'),
(3, '[\"2024042008273835603-isha-psfm.jpg\"]', '0', 11, 93, 1, 'Garden Spaces: Cultivating Personal Retreats', 'garden-spaces-cultivating-personal-retreats', 0, 0, NULL, 'PSFM', 0, 0, 0, 0, 0, 'Amount', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Transform your garden into a tranquil retreat.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Learn how to design a garden that serves as a personal sanctuary. Whether you have a small patio or a sprawling backyard, this guide provides step-by-step advice on creating peaceful, beautiful outdoor spaces. Explore various plant choices, layout designs, and decorative elements that contribute to a calming garden atmosphere, ideal for relaxation and rejuvenation away from the hustle and bustle of everyday life.</span></p>', '2024042008273858450', '7746d6ded5dcbb520cb0d6c4f8dbc8133cd75b162024042008273868755', '0', 1, NULL, NULL, NULL, '2024-04-20 02:27:38', '2024-04-20 02:27:38'),
(4, '[\"2024042008352963696-isha-psfm.jpg\"]', '0', 11, 100, 1, 'Smart Home Gadgets: Convenience Boosters', 'smart-home-gadgets-convenience-boosters', 0, 0, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Amount', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Enhance everyday life with smart home technology.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Step into the world of smart home gadgets and discover how they can increase convenience in your life. From smart thermostats and lighting systems to advanced security cameras and voice-activated devices, find out how integrating technology can make your home more efficient and responsive. This guide will help you choose the right gadgets to meet your needs and explain how to set them up for optimal functionality.</span></p>', '2024042008352983360', '112b05ea0b479ae607a4c95125470495d4d9149b2024042008352979952', '8', 1, NULL, NULL, NULL, '2024-04-20 02:35:29', '2024-05-05 00:37:00'),
(5, '[\"2024042008394487027-isha-psfm.jpg\"]', '0', 11, 93, 1, 'Minimalist Designs for Spacious Living', 'minimalist-designs-for-spacious-living', 0, 0, NULL, 'PSFM', 0, 0, 0, 0, 0, 'Percent', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Embrace simplicity with minimalist interior design.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Explore the principles of minimalist design that can help declutter your space and your mind. This comprehensive guide explains how to achieve a clean, uncluttered look in your home by choosing the right furniture, colors, and decorations that emphasize simplicity and space. Learn about the benefits of minimalist living, from reduced stress to enhanced aesthetic appeal, and how it can transform both small and large living environments.</span></p>', '2024042008394428009', 'dfc29837ce8badb8b87b6f4b9ada7485c4ad92002024042008394427336', '3', 1, NULL, NULL, NULL, '2024-04-20 02:39:44', '2024-06-05 06:10:10'),
(6, '[\"2024042008454044242-isha-psfm.jpg\"]', '0', 2, 1, 1, 'Elevating Everyday Style with Smart Accessories', 'elevating-everyday-style-with-smart-accessories', 0, 2, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Percent', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Accessorize smartly to upgrade your daily outfits.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Learn how the right accessories can transform ordinary outfits into eye-catching ensembles. This guide provides insights on selecting versatile pieces like scarves, jewelry, and bags that enhance both casual and formal wear. Discover tips on matching accessories with your wardrobe to create cohesive looks that express your personal style while keeping functionality in mind.</span></p>', '2024042008454046013', 'a6a7a46fa497057bb3fe3ab5025072cb35a79e502024042008454097433', '13', 1, NULL, NULL, NULL, '2024-04-20 02:45:40', '2024-08-02 12:43:27'),
(7, '[\"2024042008484463081-isha-psfm.jpg\"]', '0', 2, 8, 3, 'Sustainable Fashion Choices for Conscious Consumers', 'sustainable-fashion-choices-for-conscious-consumers', 0, 1, NULL, 'PSFM', 0, 0, 0, 0, 0, 'Amount', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Embrace eco-friendly fashion without sacrificing style.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Explore sustainable fashion practices that contribute to a greener planet. This detailed guide offers advice on choosing environmentally friendly materials, supporting ethical brands, and adopting a minimalist wardrobe. Learn how making conscious fashion choices can have a significant positive impact on the environment, all while keeping you stylish and trend-aware.</span></p>', '2024042008484480574', '883032be1b50b2bf6ec8962c15055116595a9d122024042008484479195', '2', 1, NULL, NULL, NULL, '2024-04-20 02:48:44', '2024-06-12 23:09:55'),
(8, '[\"2024042008540447901-isha-psfm.jpg\"]', '0', 2, 2, 4, 'Trendsetting Workwear for Professional Women', 'trendsetting-workwear-for-professional-women', 0, 1, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Amount', '0', 0, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Revamp your work wardrobe with the latest trends.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Stay ahead in the professional world with fashion tips that blend functionality with style. This guide covers the essentials of building a versatile work wardrobe that includes the latest trends in business attire. From tailored suits to sophisticated separates, learn how to make a powerful impression at the office and feel confident in your workwear.</span></p>', '2024042008540425685', '3e1a265876c19ac960c1da2d36e603572d589cbb2024042008540478833', '3', 1, NULL, NULL, NULL, '2024-04-20 02:54:04', '2024-06-12 23:09:55'),
(9, '[\"2024042008562952939-isha-psfm.jpg\"]', '0', 2, 4, 11, 'Vintage Fashion Revival: Timeless Looks Reimagined', 'vintage-fashion-revival-timeless-looks-reimagined', 0, 2, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Rediscover classic styles with a modern twist.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Dive into the world of vintage fashion and discover how to blend classic styles with contemporary trends. This comprehensive guide showcases ways to incorporate vintage pieces into modern outfits, ensuring your look remains unique yet fashionable. Learn about the history behind iconic styles and how to source and style vintage items to stand out in today\'s fashion scene.</span></p>', '2024042008562986075', 'a6110b5e23133561263dfc4d0fbb91bafe09258b2024042008562942904', '89', 1, NULL, NULL, NULL, '2024-04-20 02:56:29', '2024-06-12 23:09:55'),
(10, '[\"2024042008584916719-isha-psfm.jpg\"]', '0', 2, 2, 12, 'Casual Chic: Mastering the Art of Relaxed Dressing', 'casual-chic-mastering-the-art-of-relaxed-dressing', 0, 0, NULL, 'FusionPeak', 0, 0, 0, 0, 0, 'Percent', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Achieve effortless style with casual chic staples.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Master the art of casual dressing by mixing comfort with style. This guide teaches you how to select key pieces that are both stylish and comfortable, perfect for creating effortless everyday looks. Learn how to balance relaxed pieces with chic accessories to achieve a polished yet casual appearance that works for any casual occasion.</span></p>', '2024042008584913508', '3eee58cf668b9784e2578288e4d29eff3e06f9fe2024042008584958637', '3', 1, NULL, NULL, NULL, '2024-04-20 02:58:49', '2024-06-28 23:11:36'),
(11, '[\"2024042013511282197-isha-psfm.jpg\"]', '0', 3, 9, 53, 'Radiant Skin: Nourish Your Beauty Naturally', 'radiant-skin-nourish-your-beauty-naturally', 0, 2, NULL, 'VortexLoom', 0, 0, 0, 0, 0, 'Percent', '0', 1, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Achieve glowing skin with natural skincare rituals.', '<p style=\"border: 0px solid #e3e3e3; box-sizing: border-box; --tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-scroll-snap-strictness: proximity; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgba(69,89,164,.5); --tw-ring-offset-shadow: 0 0 transparent; --tw-ring-shadow: 0 0 transparent; --tw-shadow: 0 0 transparent; --tw-shadow-colored: 0 0 transparent; margin: 1.25em 0px; color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Discover the power of natural ingredients and holistic skincare practices to achieve radiant, healthy-looking skin. This comprehensive guide provides tips on creating a skincare routine tailored to your skin type and concerns, incorporating nourishing ingredients like botanical extracts and essential oils. Learn about the benefits of clean beauty products and how to enhance your skin\'s natural glow from the inside out, promoting overall well-being and confidence.</p>\r\n<p>&nbsp;</p>', '2024042013511293058', 'ad311f76a66659b202589c57456f51dfdf36c0252024042013511229470', '8', 1, NULL, NULL, NULL, '2024-04-20 07:51:12', '2024-07-11 14:04:32'),
(12, '[\"2024042013533389279-isha-psfm.jpg\"]', '0', 3, 12, 152, 'Fitness & Beauty Fusion: Enhance Your Glow', 'fitness-beauty-fusion-enhance-your-glow', 0, 0, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Combine fitness and beauty for a radiant glow.', '<p style=\"border: 0px solid #e3e3e3; box-sizing: border-box; --tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-scroll-snap-strictness: proximity; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgba(69,89,164,.5); --tw-ring-offset-shadow: 0 0 transparent; --tw-ring-shadow: 0 0 transparent; --tw-shadow: 0 0 transparent; --tw-shadow-colored: 0 0 transparent; margin: 1.25em 0px; color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Explore the intersection of fitness and beauty and how they synergize to enhance your overall appearance and well-being. This guide offers insights on incorporating exercise routines that promote healthy skin, hair, and nails, alongside beauty practices that support your fitness goals. From post-workout skincare to beauty-boosting superfoods, learn how to harness the power of this fusion for a radiant, youthful glow that emanates from within.</p>\r\n<p>&nbsp;</p>', '2024042013533331796', 'b66ba3a141470291bfdc6910cbb3f6dde3c8c5722024042013533371430', '1', 1, NULL, NULL, NULL, '2024-04-20 07:53:33', '2024-05-08 06:43:37'),
(13, '[\"2024042013555488055-isha-psfm.jpg\"]', '0', 3, 12, 11, 'Mindful Beauty Rituals: Cultivate Inner Radiance', 'mindful-beauty-rituals-cultivate-inner-radiance', 0, 0, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Percent', '0', 0, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Embrace mindfulness to enhance your beauty routine.', '<p style=\"border: 0px solid #e3e3e3; box-sizing: border-box; --tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-scroll-snap-strictness: proximity; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgba(69,89,164,.5); --tw-ring-offset-shadow: 0 0 transparent; --tw-ring-shadow: 0 0 transparent; --tw-shadow: 0 0 transparent; --tw-shadow-colored: 0 0 transparent; margin: 1.25em 0px; color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Integrate mindfulness practices into your beauty routine to nurture inner and outer beauty. This guide explores the transformative power of mindfulness in skincare, makeup application, and self-care rituals. Discover how mindfulness techniques such as meditation and deep breathing can promote relaxation, reduce stress-related skin issues, and enhance your natural radiance. Elevate your beauty routine to a holistic experience that nourishes both body and soul.</p>\r\n<p>&nbsp;</p>', '2024042013555448063', 'abdfb4a265f3f8b137670f882a9084d31d3c61342024042013555412095', '3', 1, NULL, NULL, NULL, '2024-04-20 07:55:54', '2024-07-10 21:25:57'),
(14, '[\"2024042013592748412-isha-psfm.jpg\"]', '0', 3, 16, 45, 'Wellness Wisdom: Holistic Beauty Secrets Revealed', 'wellness-wisdom-holistic-beauty-secrets-revealed', 0, 0, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Amount', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Unlock holistic beauty secrets for optimal well-being.', '<p style=\"border: 0px solid #e3e3e3; box-sizing: border-box; --tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-scroll-snap-strictness: proximity; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgba(69,89,164,.5); --tw-ring-offset-shadow: 0 0 transparent; --tw-ring-shadow: 0 0 transparent; --tw-shadow: 0 0 transparent; --tw-shadow-colored: 0 0 transparent; margin: 1.25em 0px; color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Delve into the world of holistic beauty and uncover ancient wisdom that promotes holistic well-being. This guide shares time-tested holistic practices, including Ayurveda, Traditional Chinese Medicine, and herbalism, that support radiant skin, luscious hair, and vibrant health. Learn how to incorporate natural remedies, adaptogens, and self-care rituals into your beauty routine to achieve a balanced mind, body, and spirit, resulting in a luminous glow that reflects your inner vitality.</p>\r\n<p>&nbsp;</p>', '2024042013592719031', 'a24d8211fb3b69b169ea837c78efbdcf6864b6302024042013592788900', '2', 1, NULL, NULL, NULL, '2024-04-20 07:59:27', '2024-08-02 11:04:16'),
(15, '[\"2024042014020332770-isha-psfm.jpg\"]', '0', 3, 16, 11, 'Ageless Beauty: Embrace Graceful Aging Gracefully', 'ageless-beauty-embrace-graceful-aging-gracefully', 0, 1, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Percent', '0', 0, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Embrace aging gracefully with timeless beauty practices.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Redefine beauty beyond age with empowering tips and strategies for graceful aging. This guide celebrates the beauty of maturity and offers insights on skincare, makeup, and self-care routines that support healthy aging. From nourishing anti-aging skincare ingredients to makeup techniques that enhance natural beauty, discover how to embrace your unique journey and radiate confidence at every stage of life. Embrace ageless beauty with grace, wisdom, and a radiant spirit that shines from within.</span></p>', '2024042014020351280', '4ca073182a1207b5fd150b576092fc1dea40328f2024042014020387638', '7', 1, NULL, NULL, NULL, '2024-04-20 08:02:03', '2024-07-11 14:21:22'),
(16, '[\"2024042014182786154-isha-psfm.jpg\"]', '0', 4, 25, 9, 'Timeless Elegance: Luxury Watches for Every Occasion', 'timeless-elegance-luxury-watches-for-every-occasion', 0, 0, NULL, 'VirtuosoBlend', 0, 0, 0, 0, 0, 'Amount', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Discover luxury watches perfect for any event.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Explore a curated selection of high-end watches that exude timeless elegance and sophistication. From classic designs to modern innovations, this guide showcases luxury timepieces suitable for every occasion, whether it\'s a formal event, business meeting, or casual outing. Learn about the craftsmanship, materials, and intricate details that make each watch a true work of art, and elevate your style with a statement piece that stands the test of time.</span></p>', '2024042014182747530', '37ce54e3c12298debdb9ee363225c59246ca632b2024042014182726147', '6', 1, NULL, NULL, NULL, '2024-04-20 08:18:27', '2024-05-10 12:05:49'),
(17, '[\"2024042014194974357-isha-psfm.jpg\"]', '0', 4, 23, 1, 'Chic Carryalls: Stylish Bags for Everyday Essentials', 'chic-carryalls-stylish-bags-for-everyday-essentials', 0, 0, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Amount', '0', 0, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Find stylish bags to carry your essentials.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Browse through a collection of chic and practical bags designed to complement your everyday style. From versatile totes to trendy crossbody bags, discover the perfect carryall for every occasion. Learn about the latest trends in bag design, materials, and functionality, and find the ideal balance between fashion and utility. Whether you\'re running errands, commuting to work, or going out with friends, these stylish bags will effortlessly elevate your ensemble while keeping your essentials organized and accessible.</span></p>', '2024042014194934699', 'd836ba93de26dce36ffc1b2688d160ff3d9c98332024042014194926374', '0', 1, NULL, NULL, NULL, '2024-04-20 08:19:49', '2024-04-20 08:19:49'),
(18, '[\"2024042014214888395-isha-psfm.jpg\"]', '0', 4, 26, 1, 'Sparkling Statements: Exquisite Jewelry for Every Look', 'sparkling-statements-exquisite-jewelry-for-every-look', 0, 4, NULL, 'RefinedHorizon', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Make a statement with exquisite jewelry pieces.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Adorn yourself with exquisite jewelry pieces that add a touch of sparkle and sophistication to any ensemble. From dazzling diamonds to lustrous pearls, explore a diverse range of necklaces, earrings, bracelets, and rings designed to make a statement. Learn about the craftsmanship and symbolism behind each piece, and discover how to mix and match different jewelry styles to create your signature look. Whether you\'re dressing up for a special occasion or adding flair to your everyday attire, these stunning jewelry pieces will elevate your style and leave a lasting impression.</span></p>', '2024042014214833383', 'e643cdcf0545f3be6e9c95e39054fa576437ee122024042014214894117', '20', 1, NULL, NULL, NULL, '2024-04-20 08:21:48', '2024-07-12 08:58:50'),
(19, '[\"2024042014230013247-isha-psfm.jpg\"]', '0', 4, 26, 34, 'Fashion Forward: Trendy Watches for the Modern Man', 'fashion-forward-trendy-watches-for-the-modern-man', 0, 1, NULL, 'QuantumTech', 0, 0, 0, 0, 0, 'Percent', '0', 0, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Stay on trend with stylish men\'s watches.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Stay ahead of the fashion curve with a selection of trendy watches designed for the modern man. From sleek minimalist designs to bold statement pieces, explore the latest trends in men\'s watches that combine style with functionality. Learn about the key features and innovations that set each watch apart, and discover how to incorporate these stylish timepieces into your everyday wardrobe. Whether you prefer a classic look or want to make a bold fashion statement, these trendy watches will add a touch of sophistication to any outfit.</span></p>', '2024042014230083011', 'a5dba3850d63f9fd09466dfd83944743b8ae95952024042014230095449', '67', 1, NULL, NULL, NULL, '2024-04-20 08:23:00', '2024-07-05 09:43:54'),
(20, '[\"2024042014242996197-isha-psfm.jpg\"]', '0', 4, 27, 1, 'Bag Essentials: Must-Have Styles for Every Woman', 'bag-essentials-must-have-styles-for-every-woman', 0, 0, NULL, 'VelocityCraft', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Discover essential bags for every woman\'s wardrobe.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Build a versatile wardrobe with essential bags that cater to your everyday needs and personal style. From spacious totes to compact clutches, explore a range of must-have bag styles that offer both fashion and function. Learn how to choose the right bag for every occasion, whether it\'s a casual day out, a formal event, or a weekend getaway. With practical tips on storage, maintenance, and styling, this guide will help you curate a timeless collection of bags that elevate your look and keep you organized on the go.</span></p>', '2024042014242920066', 'd614c6234259379c632d73ece44406401431443f2024042014242954469', '52', 1, NULL, NULL, NULL, '2024-04-20 08:24:29', '2024-07-01 00:24:42'),
(21, '[\"2024042014331433181-isha-psfm.jpg\"]', '0', 5, 35, 79, 'Classic Cool: Timeless Menswear Staples for Every Wardrobe', 'classic-cool-timeless-menswear-staples-for-every-wardrobe', 0, 2, NULL, 'No Brand', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Explore timeless menswear essentials for versatile style.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Discover classic menswear pieces that form the foundation of a stylish wardrobe. From tailored suits and crisp dress shirts to versatile denim and essential accessories, this guide showcases timeless staples that never go out of fashion. Learn how to mix and match these pieces to create versatile outfits suitable for any occasion, whether it\'s a formal event, a casual outing, or a day at the office. Elevate your style with classic cool pieces that exude sophistication and confidence.</span></p>', '2024042014331486273', 'a1d328f5ca61f051f5b55e2742180afff58c9f972024042014331479961', '10', 1, NULL, NULL, NULL, '2024-04-20 08:33:14', '2024-06-27 12:50:45'),
(22, '[\"2024042014344328901-isha-psfm.jpg\"]', '0', 5, 32, 48, 'Street Style Swagger: Urban Fashion Trends for Guys', 'street-style-swagger-urban-fashion-trends-for-guys', 0, 0, NULL, 'HarmonyCraft', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Stay ahead of the curve with urban fashion.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Dive into the world of urban fashion and discover the latest trends that define street style swagger. From edgy graphic tees and statement sneakers to oversized hoodies and distressed denim, this guide highlights key elements of urban fashion for guys. Learn how to incorporate these bold and expressive pieces into your wardrobe to create head-turning looks that reflect your individuality and confidence. Whether you\'re hitting the city streets or hanging out with friends, embrace urban fashion with swagger and attitude.</span></p>', '2024042014344370097', '4a512a9571d70dac0692f435686f413f80a5795d2024042014344394307', '20', 1, NULL, NULL, NULL, '2024-04-20 08:34:43', '2024-05-10 12:18:50'),
(23, '[\"2024042014355913809-isha-psfm.jpg\"]', '0', 5, 15, 43, 'Dapper Dudes: Sharp Looks for Special Occasions', 'dapper-dudes-sharp-looks-for-special-occasions', 0, 2, NULL, 'EssenceNectar', 0, 0, 0, 0, 0, 'Amount', '0', 0, 1, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Look sharp for special events and celebrations.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Get ready to impress with sharp and sophisticated looks designed for special occasions. From formal weddings and black-tie galas to holiday parties and graduations, this guide covers everything you need to know to dress to impress. Learn about classic suiting options, elegant accessories, and grooming tips that will elevate your style and confidence for any event. Whether you prefer a timeless tuxedo or a tailored suit with a modern twist, embrace your inner dapper dude and make a lasting impression at every celebration.</span></p>', '2024042014355949302', '3326934ec7f4bef8b6051107243db1087fb916e92024042014355915182', '26', 1, NULL, NULL, NULL, '2024-04-20 08:35:59', '2024-08-02 11:04:48'),
(24, '[\"2024042014375746255-isha-psfm.jpg\"]', '0', 5, 89, 11, 'Casual Cool: Effortless Style for Everyday Adventures', 'casual-cool-effortless-style-for-everyday-adventures', 0, 22, NULL, 'VirtuosoBlend', 0, 0, 0, 0, 0, 'Percent', '0', 0, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Achieve effortless style for everyday adventures.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Master the art of casual dressing with effortlessly cool looks that keep you comfortable and stylish for everyday adventures. From laid-back denim and cozy knitwear to versatile sneakers and practical accessories, this guide offers practical tips and outfit inspiration for creating casual yet polished ensembles. Learn how to strike the perfect balance between comfort and style, whether you\'re running errands, grabbing coffee with friends, or exploring the great outdoors. Embrace casual cool style and make a statement wherever you go.</span></p>', '2024042014375790069', '393123b74a1490db804e1fc667a74d3844754c022024042014375789704', '61', 1, NULL, NULL, NULL, '2024-04-20 08:37:57', '2024-07-05 12:30:04'),
(25, '[\"2024062706255266871-isha-psfm.jpg\"]', '0', 2, 2, 13, '1xSporty Vibes: Athletic-Inspired Fashion for Active Lifestyles', '1xsporty-vibes-athletic-inspired-fashion-for-active-lifestyles', 0, 49, 102, 'VortexLoom', 0, 0, 0, 0, 0, 'Percent', '0', 1, 0, 0, 0, 0, 'Bangla', 'None', 'In Stock', '[{\"value\":\"PSFM\"},{\"value\":\"ThemeWorlds\"}]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Channel athletic vibes with sporty fashion choices.', '<p><span style=\"color: #0d0d0d; font-family: S&ouml;hne, ui-sans-serif, system-ui, -apple-system, \'Segoe UI\', Roboto, Ubuntu, Cantarell, \'Noto Sans\', sans-serif, \'Helvetica Neue\', Arial, \'Apple Color Emoji\', \'Segoe UI Emoji\', \'Segoe UI Symbol\', \'Noto Color Emoji\'; font-size: 16px; white-space-collapse: preserve; background-color: #ffffff;\">Embrace a sporty aesthetic with fashion choices inspired by athletic lifestyles. From performance activewear and sporty sneakers to athleisure essentials and technical accessories, this guide showcases versatile pieces that blend style with functionality. Discover how to incorporate sporty elements into your everyday wardrobe to create dynamic and energetic looks that reflect your active lifestyle. Whether you\'re hitting the gym, going for a run, or simply running errands, channel sporty vibes with confidence and flair.</span></p>', '2024042014391514060', 'c23f33d9ed2d98a7cfea35310009b2d4596352e22024042014391523049', '263', 1, NULL, NULL, NULL, '2024-04-20 08:39:15', '2024-08-02 13:31:47');

-- --------------------------------------------------------

--
-- Table structure for table `products_multiples`
--

CREATE TABLE `products_multiples` (
  `id` bigint UNSIGNED NOT NULL,
  `app_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `seller_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `pdt_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pdt_buy_price` bigint DEFAULT '0',
  `pdt_old_price` bigint DEFAULT '0',
  `pdt_cost_price` bigint DEFAULT '0',
  `pdt_sell_price` bigint DEFAULT '0',
  `pdt_stock_quantity` bigint DEFAULT '0',
  `pdt_brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdt_color` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pdt_size` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `pdt_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `pdt_discount` bigint DEFAULT '0',
  `pdt_total_sell` bigint DEFAULT '0',
  `pdt_total_order` bigint DEFAULT '0',
  `pdt_status` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products_multiples`
--

INSERT INTO `products_multiples` (`id`, `app_id`, `seller_id`, `pdt_image`, `pdt_buy_price`, `pdt_old_price`, `pdt_cost_price`, `pdt_sell_price`, `pdt_stock_quantity`, `pdt_brand`, `pdt_color`, `pdt_size`, `pdt_code`, `pdt_discount`, `pdt_total_sell`, `pdt_total_order`, `pdt_status`, `created_at`, `updated_at`) VALUES
(3, '1', '0', '20240420081914585491713601154_Eco-Friendly Living Simple Home Solutions.png', 30000, 0, 40000, 35000, 100, NULL, 'None', 'None', '2024042006183710962', 0, 0, 0, 1, '2024-04-20 02:19:14', '2024-04-20 02:19:14'),
(4, '2', '0', '20240420082336765671713601416_Modern Decor Trends for Urban Homes2.png', 60000, 0, 75000, 65000, 100, NULL, 'None', 'None', '2024042006241155616', 0, 0, 0, 1, '2024-04-20 02:23:36', '2024-04-20 02:23:36'),
(5, '3', '0', '2024042008273836433-isha-psfm.jpg', 104000, 0, 1020000, 1010000, 100, NULL, 'None', 'None', '2024042008273858450', NULL, NULL, NULL, 1, '2024-04-20 02:27:38', '2024-04-20 02:27:38'),
(7, '4', '0', '2024042008352971201-isha-psfm.jpg', 89000, 0, 99000, 98565, 100, NULL, 'None', 'None', '2024042008352983360', 0, 0, 0, 1, '2024-04-20 02:35:47', '2024-04-20 02:35:47'),
(8, '5', '0', '2024042008394421110-isha-psfm.jpg', 55000, 0, 58000, 56000, 100, NULL, 'None', 'None', '2024042008394428009', NULL, NULL, NULL, 1, '2024-04-20 02:39:44', '2024-04-20 02:39:44'),
(9, '6', '0', '2024042008454060104-isha-psfm.jpg', 35000, 0, 39000, 36000, 100, NULL, 'None', 'None', '2024042008454046013', NULL, NULL, NULL, 1, '2024-04-20 02:45:40', '2024-04-20 02:45:40'),
(10, '7', '0', '2024042008484432906-isha-psfm.jpg', 44000, 0, 49000, 48000, 100, NULL, 'None', 'None', '2024042008484480574', NULL, NULL, NULL, 1, '2024-04-20 02:48:44', '2024-04-20 02:48:44'),
(11, '8', '0', '2024042008540475688-isha-psfm.jpg', 12000, 0, 16000, 14500, 1, NULL, 'None', 'None', '2024042008540425685', NULL, NULL, NULL, 1, '2024-04-20 02:54:04', '2024-04-20 02:54:04'),
(12, '9', '0', '2024042008562996270-isha-psfm.jpg', 33000, 0, 36000, 35000, 100, NULL, 'None', 'None', '2024042008562986075', NULL, NULL, NULL, 1, '2024-04-20 02:56:29', '2024-04-20 02:56:29'),
(13, '10', '0', '2024042008584956772-isha-psfm.jpg', 80000, 0, 86000, 81000, 1, NULL, 'None', 'None', '2024042008584913508', NULL, NULL, NULL, 1, '2024-04-20 02:58:49', '2024-04-20 02:58:49'),
(14, '11', '0', '2024042013511268600-isha-psfm.jpg', 67000, 0, 69000, 69000, 100, NULL, 'None', 'None', '2024042013511293058', NULL, NULL, NULL, 1, '2024-04-20 07:51:12', '2024-04-20 07:51:12'),
(15, '12', '0', '2024042013533363811-isha-psfm.jpg', 50000, 0, 56000, 56000, 100, NULL, 'None', 'None', '2024042013533331796', NULL, NULL, NULL, 1, '2024-04-20 07:53:33', '2024-04-20 07:53:33'),
(16, '13', '0', '2024042013555446487-isha-psfm.jpg', 54000, 0, 57000, 57000, 1, NULL, 'None', 'None', '2024042013555448063', NULL, NULL, NULL, 1, '2024-04-20 07:55:54', '2024-04-20 07:55:54'),
(17, '14', '0', '2024042013592745842-isha-psfm.jpg', 26000, 0, 28000, 27000, 1, NULL, 'None', 'None', '2024042013592719031', NULL, NULL, NULL, 1, '2024-04-20 07:59:27', '2024-04-20 07:59:27'),
(18, '15', '0', '2024042014020361777-isha-psfm.jpg', 55555, 0, 44444, 33333, 1, NULL, 'None', 'None', '2024042014020351280', NULL, NULL, NULL, 1, '2024-04-20 08:02:03', '2024-04-20 08:02:03'),
(19, '16', '0', '2024042014182784782-isha-psfm.jpg', 40000, 0, 50000, 47000, 1, NULL, 'None', 'None', '2024042014182747530', NULL, NULL, NULL, 1, '2024-04-20 08:18:27', '2024-04-20 08:18:27'),
(20, '17', '0', '2024042014194965699-isha-psfm.jpg', 80000, 0, 89000, 83000, 1, NULL, 'None', 'None', '2024042014194934699', NULL, NULL, NULL, 1, '2024-04-20 08:19:49', '2024-04-20 08:19:49'),
(21, '18', '0', '2024042014214977470-isha-psfm.jpg', 45000, 0, 55000, 55000, 100, NULL, 'None', 'None', '2024042014214833383', NULL, NULL, NULL, 1, '2024-04-20 08:21:49', '2024-04-20 08:21:49'),
(22, '19', '0', '2024042014230054531-isha-psfm.jpg', 34000, 0, 36000, 35000, 100, NULL, 'None', 'None', '2024042014230083011', NULL, NULL, NULL, 1, '2024-04-20 08:23:00', '2024-04-20 08:23:00'),
(23, '20', '0', '2024042014242913076-isha-psfm.jpg', 550000, 0, 650000, 650000, 100, NULL, 'None', 'None', '2024042014242920066', NULL, NULL, NULL, 1, '2024-04-20 08:24:29', '2024-04-20 08:24:29'),
(24, '21', '0', '2024042014331463422-isha-psfm.jpg', 45000, 0, 47000, 47000, 100, NULL, 'None', 'None', '2024042014331486273', NULL, NULL, NULL, 1, '2024-04-20 08:33:14', '2024-04-20 08:33:14'),
(25, '22', '0', '2024042014344320209-isha-psfm.jpg', 78000, 0, 79000, 79000, 100, NULL, 'None', 'None', '2024042014344370097', NULL, NULL, NULL, 1, '2024-04-20 08:34:43', '2024-04-20 08:34:43'),
(26, '23', '0', '2024042014355956595-isha-psfm.jpg', 78000, 0, 79000, 795555, 100, NULL, 'None', 'None', '2024042014355949302', NULL, NULL, NULL, 1, '2024-04-20 08:35:59', '2024-04-20 08:35:59'),
(27, '24', '0', '2024042014375739647-isha-psfm.jpg', 333333, 0, 383333, 313333, 1, NULL, 'None', 'None', '2024042014375790069', NULL, NULL, NULL, 1, '2024-04-20 08:37:57', '2024-04-20 08:37:57'),
(68, '25', '0', '2024042014391539285-isha-psfm.jpg', 40000, 0, 46000, 41000, 100, NULL, 'None', 'None', '2024042014391514060', 0, 0, 0, 1, '2024-07-11 00:51:52', '2024-07-11 00:51:52'),
(69, '25', '0', 'default.png', 0, 0, 675687, 68568, 1, NULL, 'Gray', '3kg', '2024042014391514060', 0, 0, 0, 1, '2024-07-11 00:51:52', '2024-07-11 00:51:52');

-- --------------------------------------------------------

--
-- Table structure for table `product_brands`
--

CREATE TABLE `product_brands` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_brands`
--

INSERT INTO `product_brands` (`id`, `title`, `slug`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'No Brand', 'none', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(2, 'PSFM', 'psfm', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(3, 'StellarGlide', 'stellarglide', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(4, 'LuxeFusion', 'luxefusion', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(5, 'VelocityCraft', 'velocitycraft', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(6, 'TerraWave', 'terrawave', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(7, 'EleganceEssence', 'eleganceessence', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(8, 'CelestialInnovate', 'celestialinnovate', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(9, 'PinnacleSelect', 'pinnacleselect', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(10, 'ZenithGrove', 'zenithgrove', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(11, 'NovaStyle', 'novastyle', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(12, 'PrimeCraft', 'primecraft', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(13, 'FusionPeak', 'fusionpeak', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(14, 'InfiniteLux', 'infinitelux', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(15, 'VirtuosoBlend', 'virtuosoblend', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(16, 'EssenceNectar', 'essencenectar', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(17, 'RadiantAura', 'radiantaura', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(18, 'VortexLoom', 'vortexloom', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(19, 'HarmonyCraft', 'harmonycraft', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(20, 'RefinedHorizon', 'refinedhorizon', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(21, 'ExquisiteEdge', 'exquisiteedge', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(22, 'QuantumTech', 'quantumtech', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57');

-- --------------------------------------------------------

--
-- Table structure for table `product_carts`
--

CREATE TABLE `product_carts` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variation_size` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variation_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_carts`
--

INSERT INTO `product_carts` (`id`, `name`, `user_id`, `product_id`, `phone`, `address`, `product_title`, `variation_size`, `variation_color`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(41, 'Admin01', '1', '1', '01777777777', NULL, 'Eco-Friendly Living: Simple Home Solutions', NULL, 'None', '6', '35000', '2024-07-11 15:10:25', '2024-08-02 11:04:55'),
(42, 'Admin01', '1', '25', '01777777777', NULL, '1xSporty Vibes: Athletic-Inspired Fashion for Active Lifestyles', NULL, 'None', '1', '41000', '2024-08-02 11:04:41', '2024-08-02 11:04:41'),
(43, 'Admin01', '1', '23', '01777777777', NULL, 'Dapper Dudes: Sharp Looks for Special Occasions', NULL, 'None', '1', '795555', '2024-08-02 11:04:48', '2024-08-02 11:04:48');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `image`, `title`, `slug`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'none-psfm.jpg', 'None', 'none', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-20 00:05:17'),
(2, 'womens-girls-fashion-psfm.jpg', 'Women\'s & Girls Fashion', 'womens-girls-fashion', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:26:54'),
(3, 'health-beauty-psfm.jpg', 'Health & Beauty', 'health-beauty', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:30:35'),
(4, 'watches-bags-jewellery-psfm.jpg', 'Watches & Bags, Jewellery', 'watches-bags-jewellery', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:36:58'),
(5, 'mens-boys-fashion-psfm.jpg', 'Mens & Boys Fashion', 'mens-boys-fashion', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:38:20'),
(6, 'mother-baby-psfm.jpg', 'Mother & Baby', 'mother-baby', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:39:19'),
(7, 'electronics-devices-psfm.jpg', 'Electronics Devices', 'electronics-devices', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:44:46'),
(8, 'tv-home-appliances-psfm.jpg', 'TV & Home Appliances', 'tv-home-appliances', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:46:13'),
(9, 'electronic-accessories-psfm.jpg', 'Electronic Accessories', 'electronic-accessories', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:48:57'),
(10, 'groceries-psfm.jpg', 'Groceries', 'groceries', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:51:05'),
(11, 'home-lifestyle-psfm.jpg', 'Home & Lifestyle', 'home-lifestyle', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:54:10'),
(12, 'sports-outdoors-psfm.jpg', 'Sports & Outdoors', 'sports-outdoors', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:55:20'),
(13, 'automotive-motorbike-psfm.jpg', 'Automotive & Motorbike', 'automotive-motorbike', 1, NULL, NULL, NULL, '2024-03-21 01:33:23', '2024-04-19 23:56:23');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enable_disable` bigint DEFAULT '0',
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `title`, `slug`, `code`, `enable_disable`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'None', 'none', 'none', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(2, 'White', 'white', '#FFFFFF', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(3, 'Black', 'black', '#000000', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(4, 'Yellow', 'yellow', '#FFFF00', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(5, 'Red', 'red', '#FF0000', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(6, 'Pink', 'pink', '#FFC0CB', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(7, 'Gray', 'gray', '#808080', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(8, 'Lime', 'lime', '#00FF00', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(9, 'Blue', 'blue', '#0000FF', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(10, 'Purple', 'purple', '#800080', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(11, 'Orange', 'orange', '#FFA500', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(12, 'Brown', 'brown', '#A52A2A', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(13, 'Cyan', 'cyan', '#00FFFF', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(14, 'Magenta', 'magenta', '#FF00FF', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(15, 'Teal', 'teal', '#008080', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(16, 'Navy', 'navy', '#000080', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(17, 'Olive', 'olive', '#808000', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(18, 'Maroon', 'maroon', '#800000', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(19, 'Silver', 'silver', '#C0C0C0', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(20, 'Gold', 'gold', '#FFD700', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(21, 'Turquoise', 'turquoise', '#40E0D0', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56');

-- --------------------------------------------------------

--
-- Table structure for table `product_coupons`
--

CREATE TABLE `product_coupons` (
  `id` bigint UNSIGNED NOT NULL,
  `app_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `coupon` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_faqs`
--

CREATE TABLE `product_faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_orders`
--

CREATE TABLE `product_orders` (
  `id` bigint UNSIGNED NOT NULL,
  `order_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seller_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_qty` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_fee` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_bank_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_adbance_amount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_transaction_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_transaction_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_transaction_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zip_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comments` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `attachment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_orders`
--

INSERT INTO `product_orders` (`id`, `order_no`, `transaction_no`, `customer_id`, `seller_id`, `order_status`, `total_qty`, `discount`, `tax`, `subtotal`, `total_amount`, `shipping_title`, `shipping_fee`, `payment_method_name`, `payment_bank_name`, `payment_adbance_amount`, `payment_transaction_id`, `payment_transaction_no`, `payment_transaction_image`, `payment_status`, `name`, `email`, `phone`, `country`, `state`, `zip_code`, `city`, `address`, `comments`, `attachment`, `status`, `created_at`, `updated_at`) VALUES
(59, '10001', 'TNX-20240711282004317273', '1', NULL, '2', '3', '0', '0', '905555', '905665', 'ঢাকার বাইরে: ৳ 110.00', '110', 'Cash on Delivery', '0', '0', '24352345', '53245', NULL, '2', 'Admin01', 'admin@admin.com', '01777777777', 'Afghanistan', 'North', '8200', 'Dhaka', 'Dhaka, Bangladesh', NULL, NULL, 0, '2024-07-11 14:04:31', '2024-07-11 14:04:31'),
(60, '10002', 'TNX-20240711282025532274', '1', NULL, '2', '1', '0', '0', '722', '832', 'ঢাকার বাইরে: ৳ 110.00', '110', 'Cash on Delivery', '0', '0', NULL, NULL, NULL, '2', 'Admin01', 'admin@admin.com', '01777777777', 'Afghanistan', 'North', '8200', 'Dhaka', 'Dhaka, Bangladesh', NULL, NULL, 0, '2024-07-11 14:25:53', '2024-07-11 14:25:53'),
(61, '10003', 'TNX-20240711282034323130', '1', NULL, '2', '1', '0', '0', '87', '197', 'ঢাকার বাইরে: ৳ 110.00', '110', 'Cash on Delivery', NULL, NULL, NULL, NULL, NULL, '2', 'Abdur Rahman Isha', NULL, '4325', NULL, NULL, NULL, NULL, '8200, barishal sodor , bangladesh', NULL, NULL, 0, '2024-07-11 14:34:32', '2024-07-11 14:34:32'),
(62, '10004', 'TNX-20240802311524089516', '1', NULL, '1', '1', '0', '0', '41000', '41110', 'ঢাকার বাইরে: ৳ 110.00', '110', 'Cash on Delivery', NULL, NULL, NULL, NULL, NULL, '2', 'Abdur Rahman Isha', NULL, '43254365346', NULL, NULL, NULL, NULL, '8200, barishal sodor , bangladesh', NULL, NULL, 0, '2024-08-02 09:24:08', '2024-08-02 09:24:45');

-- --------------------------------------------------------

--
-- Table structure for table `product_order_items`
--

CREATE TABLE `product_order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `product_order_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seller_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variation_size` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variation_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `total_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `tax` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `discount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_order_items`
--

INSERT INTO `product_order_items` (`id`, `product_order_id`, `customer_id`, `seller_id`, `product_id`, `variation_size`, `variation_color`, `quantity`, `price`, `total_price`, `tax`, `discount`, `created_at`, `updated_at`) VALUES
(70, '59', '1', NULL, '25', NULL, 'None', '1', '41000', '41000', NULL, NULL, '2024-07-11 14:04:31', '2024-07-11 14:04:31'),
(71, '59', '1', NULL, '23', NULL, 'None', '1', '795555', '795555', NULL, NULL, '2024-07-11 14:04:32', '2024-07-11 14:04:32'),
(72, '59', '1', NULL, '11', NULL, 'None', '1', '69000', '69000', NULL, NULL, '2024-07-11 14:04:32', '2024-07-11 14:04:32'),
(73, '60', '1', NULL, '27', NULL, 'Lime', '1', '722', '722', NULL, NULL, '2024-07-11 14:25:53', '2024-07-11 14:25:53'),
(74, '61', NULL, NULL, '28', NULL, 'Olive', '1', '87', '87', NULL, NULL, '2024-07-11 14:34:32', '2024-07-11 14:34:32'),
(75, '62', NULL, NULL, '25', NULL, 'None', '1', '41000', '41000', NULL, NULL, '2024-08-02 09:24:08', '2024-08-02 09:24:08');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shop_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `admin_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `user_id`, `shop_id`, `product_id`, `name`, `rating`, `review`, `status`, `admin_status`, `created_at`, `updated_at`) VALUES
(3, '1', '0', '25', 'Admin01', '3', 'Embrace a sporty aesthetic with fashion choices inspired by athletic lifestyles. From performance activewear and sporty sneakers to athleisure essentials and technical accessories, this guide showcases versatile pieces that blend style with functionality. Discover how to incorporate sporty elements into your everyday wardrobe to create dynamic and energetic looks that reflect your active lifestyle. Whether you\'re hitting the gym, going for a run, or simply running errands, channel sporty vibes with confidence and flair.', '1', '0', '2024-08-02 12:52:44', '2024-08-02 12:55:47');

-- --------------------------------------------------------

--
-- Table structure for table `product_settings`
--

CREATE TABLE `product_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `multiproduct` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `images` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sub_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sup_category` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `brand` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `buy_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `old_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `cost_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sell_price` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `discount` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `discount_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `is_popular` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `is_trending` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `is_banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `stock_quantity` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `language` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `stock_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `tag` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `colors` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sizes` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `coupon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `store` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `unit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `end_date` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `manage_stock` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sku` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `sort_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `meta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `meta_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `meta_keywords` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `meta_description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_settings`
--

INSERT INTO `product_settings` (`id`, `multiproduct`, `images`, `category`, `sub_category`, `sup_category`, `views`, `title`, `brand`, `buy_price`, `old_price`, `cost_price`, `sell_price`, `discount`, `discount_type`, `is_popular`, `is_trending`, `is_banner`, `stock_quantity`, `language`, `country`, `stock_status`, `tag`, `colors`, `sizes`, `coupon`, `store`, `unit`, `end_date`, `manage_stock`, `sku`, `sort_description`, `description`, `status`, `meta`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, '1', '1', '1', '1', '1', '0', '1', '1', '1', '0', '1', '1', '0', '1', '1', '1', '0', '1', '1', '1', '1', '1', '1', '1', '1', '0', '0', '0', '0', '0', '1', '1', '1', '1', '1', '1', '1', '2024-04-20 00:07:55', '2024-06-07 07:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `product_sizes`
--

CREATE TABLE `product_sizes` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `enable_disable` bigint DEFAULT '0',
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sizes`
--

INSERT INTO `product_sizes` (`id`, `title`, `slug`, `enable_disable`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'None', 'none', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(2, 'XS', 'xs', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(3, 'S', 's', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(4, 'M', 'm', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(5, 'L', 'l', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(6, 'XL', 'xl', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(7, 'XXL', 'xxl', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(8, '3XL', '3xl', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(9, '4XL', '4xl', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(10, '5XL', '5xl', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(11, 'One Size', 'one-size', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(12, '1kg', '1kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(13, '2kg', '2kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(14, '3kg', '3kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(15, '4kg', '4kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(16, '5kg', '5kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(17, '6kg', '6kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(18, '7kg', '7kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(19, '8kg', '8kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(20, '9kg', '9kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(21, '10kg', '10kg', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(22, 'Box', 'box', 1, 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-05-20 01:04:52');

-- --------------------------------------------------------

--
-- Table structure for table `product_sub_categories`
--

CREATE TABLE `product_sub_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `pdt_ctg_id` bigint DEFAULT '1',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sub_categories`
--

INSERT INTO `product_sub_categories` (`id`, `pdt_ctg_id`, `image`, `title`, `slug`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 1, 'default.png', 'None', 'none', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(2, 2, 'default.png', 'Traditional Wear', 'traditional-wear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(3, 2, 'default.png', 'Muslim Wear', 'muslim-wear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(4, 2, 'default.png', 'Western Wear', 'western-wear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(5, 2, 'default.png', 'Innerwear', 'innerwear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(6, 2, 'default.png', 'Shoes', 'shoes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(7, 2, 'default.png', 'Bags', 'bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(8, 2, 'default.png', 'Watches', 'watches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(9, 3, 'default.png', 'Skin Care', 'skin-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(10, 3, 'default.png', 'Hair Care', 'hair-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(11, 3, 'default.png', 'Makeup', 'makeup', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(12, 3, 'default.png', 'Fragrances', 'fragrances', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(13, 3, 'default.png', 'Beauty Tools', 'beauty-tools', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(14, 3, 'default.png', 'Bath & Body', 'bath-body', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(15, 3, 'default.png', 'Personal Care', 'personal-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(16, 3, 'default.png', 'Men\'s Care', 'mens-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(17, 3, 'default.png', 'Sexual Wellness', 'sexual-wellness', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(18, 4, 'default.png', 'Kids Bags', 'kids-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(19, 4, 'default.png', 'Laptop Bags & Cases', 'laptop-bags-cases', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(20, 4, 'default.png', 'Luggage', 'luggage', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(21, 4, 'default.png', 'Travel Bags', 'travel-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(22, 4, 'default.png', 'Men\'s Bags', 'mens-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(23, 4, 'default.png', 'Women\'s Bags', 'womens-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(24, 4, 'default.png', 'Men\'s Watches', 'mens-watches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(25, 4, 'default.png', 'Women\'s Watches', 'womens-watches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(26, 4, 'default.png', 'Kids Watches', 'kids-watches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(27, 4, 'default.png', 'Women\'s Jewellery', 'womens-jewellery', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(28, 4, 'default.png', 'Men\'s Jewellery', 'mens-jewellery', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(29, 4, 'default.png', 'Sunglasses', 'sunglasses', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(30, 5, 'default.png', 'Clothing', 'clothing', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(31, 5, 'default.png', 'Shoes', 'shoes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(32, 5, 'default.png', 'Muslim Wear', 'muslim-wear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(33, 5, 'default.png', 'Accessories', 'accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(34, 5, 'default.png', 'Bags', 'bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(35, 5, 'default.png', 'Watches', 'watches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(36, 5, 'default.png', 'Eyewear', 'eyewear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(37, 5, 'default.png', 'Jewellery', 'jewellery', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(38, 6, 'default.png', 'Diapering & Potty', 'diapering-potty', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(39, 6, 'default.png', 'Feeding', 'feeding', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(40, 6, 'default.png', 'Baby Personal Care', 'baby-personal-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(41, 6, 'default.png', 'Baby Gear', 'baby-gear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(42, 6, 'default.png', 'Nursery', 'nursery', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(43, 6, 'default.png', 'Maternity Care', 'maternity-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(44, 6, 'default.png', 'Baby Care & Gifts', 'baby-care-gifts', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(45, 6, 'default.png', 'Kids Toys', 'kids-toys', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(46, 6, 'default.png', 'Baby & Toddler Toys', 'baby-toddler-toys', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(47, 6, 'default.png', 'Remote Control & Vehicles', 'remote-control-vehicles', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(48, 6, 'default.png', 'Sports & Outdoor Play', 'sports-outdoor-play', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(49, 6, 'default.png', 'Traditional Games', 'traditional-games', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(50, 7, 'default.png', 'Smartphones', 'smartphones', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(51, 7, 'default.png', 'Feature Phone', 'feature-phone', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(52, 7, 'default.png', 'Tablets', 'tablets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(53, 7, 'default.png', 'Cameras', 'cameras', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(54, 7, 'default.png', 'Trendy Mobile Accessories', 'trendy-mobile-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(55, 7, 'default.png', 'Projectors', 'projectors', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(56, 7, 'default.png', 'Gaming Console', 'gaming-console', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(57, 7, 'default.png', 'Audio', 'audio', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(58, 7, 'default.png', 'Wearable', 'wearable', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(59, 7, 'default.png', 'Laptops', 'laptops', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(60, 7, 'default.png', 'Desktops', 'desktops', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(61, 7, 'default.png', 'Like New', 'like-new', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(62, 8, 'default.png', 'Television', 'television', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(63, 8, 'default.png', 'Home Audio', 'home-audio', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(64, 8, 'default.png', 'TV & Video Device', 'tv-video-device', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(65, 8, 'default.png', 'Cooling & Heating', 'cooling-heating', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(66, 8, 'default.png', 'Kitchen Appliances', 'kitchen-appliances', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(67, 8, 'default.png', 'Refrigerators', 'refrigerators', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(68, 8, 'default.png', 'Washing Machines', 'washing-machines', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(69, 8, 'default.png', 'Microwaves', 'microwaves', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(70, 8, 'default.png', 'Air Conditioners', 'air-conditioners', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(71, 8, 'default.png', 'Fans', 'fans', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(72, 8, 'default.png', 'Small Appliances', 'small-appliances', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(73, 8, 'default.png', 'Water Purifiers', 'water-purifiers', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(74, 9, 'default.png', 'Audio', 'audio', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(75, 9, 'default.png', 'Wearable', 'wearable', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(76, 9, 'default.png', 'Gadgets', 'gadgets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(77, 9, 'default.png', 'Computer Accessories', 'computer-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(78, 9, 'default.png', 'Storage', 'storage', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(79, 9, 'default.png', 'Printer', 'printer', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(80, 9, 'default.png', 'Computer Components', 'computer-components', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(81, 9, 'default.png', 'Network Components', 'network-components', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(82, 9, 'default.png', 'Software', 'software', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(83, 9, 'default.png', 'Camera Accessories', 'camera-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(84, 10, 'default.png', 'Fruits, Meat & Frozen', 'fruits-meat-frozen', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(85, 10, 'default.png', 'Breakfast', 'breakfast', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(86, 10, 'default.png', 'Cooking Ingredients', 'cooking-ingredients', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(87, 10, 'default.png', 'Snacks & Beverages', 'snacks-beverages', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(88, 10, 'default.png', 'Dairy & Eggs', 'dairy-eggs', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(89, 10, 'default.png', 'Herbs, Spices & Sauces', 'herbs-spices-sauces', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(90, 10, 'default.png', 'Chocolates & Candy', 'chocolates-candy', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(91, 10, 'default.png', 'Laundry & Household', 'laundry-household', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(92, 11, 'default.png', 'Bath', 'bath', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(93, 11, 'default.png', 'Bedding', 'bedding', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(94, 11, 'default.png', 'Furniture', 'furniture', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(95, 11, 'default.png', 'Cleaning', 'cleaning', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(96, 11, 'default.png', 'Laundry', 'laundry', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(97, 11, 'default.png', 'Bakeware', 'bakeware', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(98, 11, 'default.png', 'Coffee & Tea', 'coffee-tea', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(99, 11, 'default.png', 'Cookware', 'cookware', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(100, 11, 'default.png', 'Tools, DIY & Outdoor', 'tools-diy-outdoor', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(101, 11, 'default.png', 'Stationery & Craft', 'stationery-craft', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(102, 11, 'default.png', 'Media & Music', 'media-music', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(103, 11, 'default.png', 'Books', 'books', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(104, 12, 'default.png', 'Exercise & Fitness', 'exercise-fitness', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(105, 12, 'default.png', 'Treadmills', 'treadmills', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(106, 12, 'default.png', 'Exercise Bikes', 'exercise-bikes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(107, 12, 'default.png', 'Dumbbells', 'dumbbells', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(108, 12, 'default.png', 'Cycling', 'cycling', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(109, 12, 'default.png', 'Boxing & Martial Arts', 'boxing-martial-arts', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(110, 12, 'default.png', 'Shoes & Clothing', 'shoes-clothing', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(111, 12, 'default.png', 'Outdoor Recreation', 'outdoor-recreation', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(112, 12, 'default.png', 'Camping & Hiking', 'camping-hiking', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(113, 12, 'default.png', 'Team Sports', 'team-sports', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(114, 12, 'default.png', 'Fan Shop', 'fan-shop', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(115, 13, 'default.png', 'Oil & Fluids', 'oil-fluids', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(116, 13, 'default.png', 'Car Interior Accessories', 'car-interior-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(117, 13, 'default.png', 'Car Exterior Accessories', 'car-exterior-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(118, 13, 'default.png', 'Car Parts & Spares', 'car-parts-spares', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(119, 13, 'default.png', 'Motorcycle Riding Gear', 'motorcycle-riding-gear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(120, 13, 'default.png', 'Motorcylce Parts & Spares', 'motorcylce-parts-spares', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(121, 13, 'default.png', 'Vehicle Care', 'vehicle-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56');

-- --------------------------------------------------------

--
-- Table structure for table `product_sup_categories`
--

CREATE TABLE `product_sup_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `pdt_ctg_id` bigint DEFAULT '1',
  `pdt_sub_ctg_id` bigint DEFAULT '1',
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sup_categories`
--

INSERT INTO `product_sup_categories` (`id`, `pdt_ctg_id`, `pdt_sub_ctg_id`, `image`, `title`, `slug`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'default.png', 'None', 'none', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(2, 2, 2, 'default.png', 'Shalwar Kameez', 'shalwar-kameez', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(3, 2, 2, 'default.png', 'Sarees', 'sarees', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(4, 2, 2, 'default.png', 'Kurtis', 'kurtis', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(5, 2, 2, 'default.png', 'Unstitched Fabric', 'unstitched-fabric', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(6, 2, 2, 'default.png', 'Party Kameez & Gowns', 'party-kameez-gowns', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(7, 2, 2, 'default.png', 'Palazzo Pants & Culottes', 'palazzo-pants-culottes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(8, 2, 3, 'default.png', 'Abayas & Long Dresses', 'abayas-long-dresses', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(9, 2, 3, 'default.png', 'Hijabs', 'hijabs', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(10, 2, 3, 'default.png', 'Brooches', 'brooches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(11, 2, 4, 'default.png', 'Dresses', 'dresses', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(12, 2, 4, 'default.png', 'Tunics', 'tunics', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(13, 2, 4, 'default.png', 'T-Shirts', 't-shirts', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(14, 2, 4, 'default.png', 'Tops', 'tops', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(15, 2, 4, 'default.png', 'Skirts', 'skirts', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(16, 2, 5, 'default.png', 'Bras', 'bras', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(17, 2, 5, 'default.png', 'Lingerie Sets', 'lingerie-sets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(18, 2, 5, 'default.png', 'Panties', 'panties', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(19, 2, 5, 'default.png', 'Robes & Bodysuits', 'robes-bodysuits', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(20, 2, 5, 'default.png', 'Sleep & Loungewear', 'sleep-loungewear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(21, 2, 5, 'default.png', 'Tank Tops', 'tank-tops', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(22, 2, 5, 'default.png', 'Shapewear', 'shapewear', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(23, 2, 6, 'default.png', 'Heels', 'heels', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(24, 2, 6, 'default.png', 'Flats', 'flats', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(25, 2, 6, 'default.png', 'Sneakers', 'sneakers', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(26, 2, 6, 'default.png', 'Pump Shoes', 'pump-shoes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(27, 2, 7, 'default.png', 'Crossbody & Shoulder Bags', 'crossbody-shoulder-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(28, 2, 7, 'default.png', 'Backpacks', 'backpacks', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(29, 2, 7, 'default.png', 'Wallets', 'wallets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(30, 2, 7, 'default.png', 'Top Handle Bags', 'top-handle-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(31, 2, 8, 'default.png', 'Casual', 'casual', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(32, 2, 8, 'default.png', 'Fashion', 'fashion', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(33, 2, 8, 'default.png', 'Business', 'business', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(34, 2, 8, 'default.png', 'Sports', 'sports', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(35, 2, 8, 'default.png', 'Accessories', 'accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(36, 3, 9, 'default.png', 'Face Mask & Packs', 'face-mask-packs', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(37, 3, 9, 'default.png', 'Face Wash & Cleansers', 'face-wash-cleansers', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(38, 3, 9, 'default.png', 'Toner & Mists', 'toner-mists', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(39, 3, 9, 'default.png', 'Serum & Essence', 'serum-essence', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(40, 3, 9, 'default.png', 'Moisturizers and Cream', 'moisturizers-and-cream', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(41, 3, 9, 'default.png', 'Sunscreen and Aftersun', 'sunscreen-and-aftersun', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(42, 3, 9, 'default.png', 'Lip Balm and Treatment', 'lip-balm-and-treatment', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(43, 3, 9, 'default.png', 'Night Cream', 'night-cream', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(44, 3, 9, 'default.png', 'Laikou', 'laikou', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(45, 3, 9, 'default.png', 'Bioaqua', 'bioaqua', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(46, 3, 9, 'default.png', 'Mamaearth', 'mamaearth', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(47, 3, 9, 'default.png', 'Simple', 'simple', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(48, 3, 10, 'default.png', 'Hair Oils', 'hair-oils', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(49, 3, 10, 'default.png', 'Hair Treatments', 'hair-treatments', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(50, 3, 10, 'default.png', 'Hair Coloring', 'hair-coloring', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(51, 3, 10, 'default.png', 'Shampoo', 'shampoo', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(52, 3, 10, 'default.png', 'Conditioner', 'conditioner', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(53, 3, 10, 'default.png', 'Hair Care Accessories', 'hair-care-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(54, 3, 10, 'default.png', 'Wow Skin Science', 'wow-skin-science', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(55, 3, 10, 'default.png', 'Sunsilk', 'sunsilk', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(56, 3, 10, 'default.png', 'RiBANA', 'ribana', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(57, 3, 10, 'default.png', 'Parachute', 'parachute', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(58, 3, 10, 'default.png', 'Tresemme', 'tresemme', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(59, 3, 10, 'default.png', 'Dove', 'dove', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(60, 3, 11, 'default.png', 'Face', 'face', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(61, 3, 11, 'default.png', 'Eyes', 'eyes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(62, 3, 11, 'default.png', 'Lips', 'lips', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(63, 3, 11, 'default.png', 'Nails', 'nails', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(64, 3, 11, 'default.png', 'Makeup Palettes & Sets', 'makeup-palettes-sets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(65, 3, 11, 'default.png', 'Makeup Accessories', 'makeup-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(66, 3, 11, 'default.png', 'Makeup Removers', 'makeup-removers', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(67, 3, 11, 'default.png', 'M.A.C', 'mac', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(68, 3, 11, 'default.png', 'Maybelline', 'maybelline', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(69, 3, 11, 'default.png', 'Makeup Revolution', 'makeup-revolution', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(70, 3, 11, 'default.png', 'Fenty Beauty', 'fenty-beauty', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(71, 3, 11, 'default.png', 'Morphe', 'morphe', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(72, 3, 12, 'default.png', 'Women\'s Perfume', 'womens-perfume', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(73, 3, 12, 'default.png', 'Women\'s Body Spray', 'womens-body-spray', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(74, 3, 12, 'default.png', 'Roll-on & Deo', 'roll-on-deo', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(75, 3, 12, 'default.png', 'Men\'s Perfume', 'mens-perfume', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(76, 3, 12, 'default.png', 'Men\'s Body Spray', 'mens-body-spray', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(77, 3, 12, 'default.png', 'Attar', 'attar', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(78, 3, 12, 'default.png', 'My Perfumes', 'my-perfumes', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(79, 3, 12, 'default.png', 'Al Haramain', 'al-haramain', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(80, 3, 12, 'default.png', 'Aris', 'aris', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(81, 3, 12, 'default.png', 'Hugo Boss', 'hugo-boss', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(82, 3, 12, 'default.png', 'Calvin Klein', 'calvin-klein', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(83, 3, 12, 'default.png', 'Versace', 'versace', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(84, 3, 13, 'default.png', 'Skin Care Tools', 'skin-care-tools', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(85, 3, 13, 'default.png', 'Hair Styling Appliances', 'hair-styling-appliances', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(86, 3, 13, 'default.png', 'Electric Massagers', 'electric-massagers', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(87, 3, 13, 'default.png', 'Hair Removal Accessories', 'hair-removal-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(88, 3, 13, 'default.png', 'Eyelash Extension Tools', 'eyelash-extension-tools', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(89, 3, 13, 'default.png', 'Nail Extension Tools', 'nail-extension-tools', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(90, 3, 13, 'default.png', 'Foot Care', 'foot-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(91, 3, 13, 'default.png', 'Kemei', 'kemei', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(92, 3, 13, 'default.png', 'Philips', 'philips', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(93, 3, 13, 'default.png', 'Panasonic', 'panasonic', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(94, 3, 13, 'default.png', 'Nova', 'nova', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(95, 3, 13, 'default.png', 'Venus', 'venus', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(96, 3, 14, 'default.png', 'Body & Massage Oils', 'body-massage-oils', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(97, 3, 14, 'default.png', 'Body Scrubs', 'body-scrubs', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(98, 3, 14, 'default.png', 'Soaps & Body Wash', 'soaps-body-wash', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(99, 3, 14, 'default.png', 'Hair Removal', 'hair-removal', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(100, 3, 14, 'default.png', 'Talcum Powder', 'talcum-powder', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(101, 3, 14, 'default.png', 'Hand Care', 'hand-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(102, 3, 14, 'default.png', 'Bath & Body Accessories', 'bath-body-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(103, 3, 14, 'default.png', 'Dettol', 'dettol', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(104, 3, 14, 'default.png', 'The Body Shop', 'the-body-shop', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(105, 3, 14, 'default.png', 'Godrej NO 1', 'godrej-no-1', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(106, 3, 14, 'default.png', 'Lux', 'lux', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(107, 3, 14, 'default.png', 'Mollywaiz', 'mollywaiz', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(108, 3, 15, 'default.png', 'Toothpaste', 'toothpaste', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(109, 3, 15, 'default.png', 'Toothbrush', 'toothbrush', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(110, 3, 15, 'default.png', 'Electric Toothbrush', 'electric-toothbrush', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(111, 3, 15, 'default.png', 'Dental Floss', 'dental-floss', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(112, 3, 15, 'default.png', 'Mouthwash', 'mouthwash', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(113, 3, 15, 'default.png', 'Teeth Whitening', 'teeth-whitening', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(114, 3, 15, 'default.png', 'Sanitary Napkins', 'sanitary-napkins', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(115, 3, 15, 'default.png', 'Ear Care', 'ear-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(116, 3, 15, 'default.png', 'Contact Lens', 'contact-lens', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(117, 3, 15, 'default.png', 'Freedom', 'freedom', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(118, 3, 15, 'default.png', 'Senora', 'senora', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(119, 3, 15, 'default.png', 'Whisper', 'whisper', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(120, 3, 16, 'default.png', 'Shaving & Grooming', 'shaving-grooming', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(121, 3, 16, 'default.png', 'Body and Skin Care', 'body-and-skin-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(122, 3, 16, 'default.png', 'Hair Care', 'hair-care', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(123, 3, 16, 'default.png', 'Aftershave & Foam', 'aftershave-foam', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(124, 3, 16, 'default.png', 'Men\'s Perfume', 'mens-perfume', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(125, 3, 16, 'default.png', 'Men\'s Body Spray', 'mens-body-spray', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(126, 3, 16, 'default.png', 'Sports Nutrition', 'sports-nutrition', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(127, 3, 16, 'default.png', 'Beardo', 'beardo', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(128, 3, 16, 'default.png', 'Nivea', 'nivea', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(129, 3, 16, 'default.png', 'Gillette', 'gillette', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(130, 3, 16, 'default.png', 'Muuchstac', 'muuchstac', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(131, 3, 16, 'default.png', 'Urban Gabru', 'urban-gabru', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(132, 3, 17, 'default.png', 'Condoms', 'condoms', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(133, 3, 17, 'default.png', 'Lubricants', 'lubricants', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(134, 3, 17, 'default.png', 'Durex', 'durex', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(135, 3, 17, 'default.png', 'Coral', 'coral', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(136, 3, 17, 'default.png', 'Sensation', 'sensation', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(137, 3, 17, 'default.png', 'Manforce', 'manforce', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(138, 3, 17, 'default.png', 'Grip Unlimited', 'grip-unlimited', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(139, 3, 17, 'default.png', 'Panther', 'panther', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(140, 3, 17, 'default.png', 'Skore', 'skore', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(141, 3, 17, 'default.png', 'Nottyboy', 'nottyboy', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(142, 3, 17, 'default.png', 'Kamasutra', 'kamasutra', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(143, 3, 17, 'default.png', 'Romantic', 'romantic', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(144, 4, 18, 'default.png', 'Backpacks', 'backpacks', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(145, 4, 18, 'default.png', 'Bags', 'bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(146, 4, 18, 'default.png', 'School Bags & Backpack', 'school-bags-backpack', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(147, 4, 19, 'default.png', 'Backpacks', 'backpacks', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(148, 4, 19, 'default.png', 'Briefcases', 'briefcases', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(149, 4, 19, 'default.png', 'Laptop cases', 'laptop-cases', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(150, 4, 19, 'default.png', 'Shoulder & Messenger Bags', 'shoulder-messenger-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(151, 4, 20, 'default.png', 'Carry-Ons', 'carry-ons', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(152, 4, 20, 'default.png', 'Kids Luggage', 'kids-luggage', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(153, 4, 20, 'default.png', 'Luggage Sets', 'luggage-sets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(154, 4, 20, 'default.png', 'Suitcases', 'suitcases', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(155, 4, 20, 'default.png', 'Travel Duffels', 'travel-duffels', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(156, 4, 21, 'default.png', 'Waist Packs', 'waist-packs', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(157, 4, 22, 'default.png', 'Backpacks', 'backpacks', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(158, 4, 22, 'default.png', 'Business Bags', 'business-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(159, 4, 22, 'default.png', 'Crossbody Bags', 'crossbody-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(160, 4, 22, 'default.png', 'Messenger Bags', 'messenger-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(161, 4, 22, 'default.png', 'Tote Bags', 'tote-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(162, 4, 22, 'default.png', 'Wallets & Accessories', 'wallets-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(163, 4, 23, 'default.png', 'Backpacks', 'backpacks', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(164, 4, 23, 'default.png', 'Cross Body & Shoulder Bags', 'cross-body-shoulder-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(165, 4, 23, 'default.png', 'Bag Charms & Accessories', 'bag-charms-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(166, 4, 23, 'default.png', 'Clutches', 'clutches', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(167, 4, 23, 'default.png', 'Top-Handle Bags', 'top-handle-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(168, 4, 23, 'default.png', 'Tote Bags', 'tote-bags', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(169, 4, 23, 'default.png', 'Wallets', 'wallets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(170, 4, 23, 'default.png', 'Wristlets', 'wristlets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(171, 4, 24, 'default.png', 'Business', 'business', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(172, 4, 24, 'default.png', 'Casual', 'casual', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(173, 4, 24, 'default.png', 'Fashion', 'fashion', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(174, 4, 24, 'default.png', 'Sports', 'sports', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(175, 4, 24, 'default.png', 'Accessories', 'accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(176, 4, 25, 'default.png', 'Fashion', 'fashion', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(177, 4, 25, 'default.png', 'Casual', 'casual', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(178, 4, 25, 'default.png', 'Business', 'business', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(179, 4, 25, 'default.png', 'Sports', 'sports', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(180, 4, 25, 'default.png', 'Accessories', 'accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(181, 4, 26, 'default.png', 'Boys', 'boys', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(182, 4, 26, 'default.png', 'Girls', 'girls', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(183, 4, 27, 'default.png', 'Nose Pin & Body Piercings', 'nose-pin-body-piercings', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(184, 4, 27, 'default.png', 'Bracelets', 'bracelets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(185, 4, 27, 'default.png', 'Necklaces', 'necklaces', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(186, 4, 27, 'default.png', 'Earrings', 'earrings', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(187, 4, 27, 'default.png', 'Rings', 'rings', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(188, 4, 27, 'default.png', 'Jewellery Storage', 'jewellery-storage', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(189, 4, 28, 'default.png', 'Bracelets', 'bracelets', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(190, 4, 28, 'default.png', 'Earrings', 'earrings', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(191, 4, 28, 'default.png', 'Necklaces', 'necklaces', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(192, 4, 28, 'default.png', 'Pendants', 'pendants', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(193, 4, 28, 'default.png', 'Rings', 'rings', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(194, 4, 28, 'default.png', 'Tie clips', 'tie-clips', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(195, 4, 29, 'default.png', 'Men\'s Sunglasses', 'mens-sunglasses', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56'),
(196, 4, 29, 'default.png', 'Women\'s Sunglasses', 'womens-sunglasses', 1, NULL, NULL, NULL, '2024-04-20 00:07:56', '2024-04-20 00:07:56');

-- --------------------------------------------------------

--
-- Table structure for table `product_tags`
--

CREATE TABLE `product_tags` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT '0',
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_tags`
--

INSERT INTO `product_tags` (`id`, `title`, `slug`, `status`, `meta_title`, `meta_keywords`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'None', 'none', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(2, 'Women\'s & Girls Fashion', 'womens-girls-fashion', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(3, 'Health & Beauty', 'health-beauty', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(4, 'Watches, Bags, Jewellery', 'watches-bags-jewellery', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(5, 'Mens & Boys Fashion', 'mens-boys-fashion', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(6, 'Mother & Baby', 'mother-baby', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(7, 'Electronics Devices', 'electronics-devices', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(8, 'TV & Home Appliances', 'tv-home-appliances', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(9, 'Electronic Accessories', 'electronic-accessories', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(10, 'Groceries', 'groceries', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(11, 'Home & Lifestyle', 'home-lifestyle', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(12, 'Sports & Outdoors', 'sports-outdoors', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57'),
(13, 'Automotive & Motorbike', 'automotive-motorbike', 1, NULL, NULL, NULL, '2024-04-20 00:07:57', '2024-04-20 00:07:57');

-- --------------------------------------------------------

--
-- Table structure for table `product_wishlists`
--

CREATE TABLE `product_wishlists` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_wishlists`
--

INSERT INTO `product_wishlists` (`id`, `name`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(3, NULL, '1', '25', '2024-04-26 23:56:48', '2024-07-11 14:21:12'),
(4, 'Admin', '1', '1', '2024-05-12 10:00:03', '2024-05-12 10:00:03'),
(5, 'Admin', '1', '20', '2024-05-20 00:55:27', '2024-05-20 00:55:27'),
(6, 'Admin01', '1', '15', '2024-07-11 14:21:21', '2024-07-11 14:21:21'),
(7, 'Admin01', '1', '6', '2024-07-11 14:21:27', '2024-07-11 14:21:27');

-- --------------------------------------------------------

--
-- Table structure for table `return_refund_policies`
--

CREATE TABLE `return_refund_policies` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `return_refund_policies`
--

INSERT INTO `return_refund_policies` (`id`, `image`, `title`, `description`, `video_url`, `website_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 'default.png', NULL, '<p>Thank you for shopping at <strong>MaRT</strong>. We appreciate your business and aim to ensure your satisfaction with every purchase. If you are not entirely satisfied with your purchase, we&rsquo;re here to help.</p>\r\n<h3>**1. Returns**</h3>\r\n<p>You have [X] days to return an item from the date you received it. To be eligible for a return, your item must be unused and in the same condition that you received it. Your item must be in the original packaging. You must have the receipt or proof of purchase.</p>\r\n<h3>**2. Refunds**</h3>\r\n<p>Once we receive your item, we will inspect it and notify you that we have received your returned item. We will immediately notify you of the status of your refund after inspecting the item. If your return is approved, we will initiate a refund to your original method of payment. You will receive the credit within a certain number of days, depending on your card issuer&rsquo;s policies.</p>\r\n<h3>**3. Shipping**</h3>\r\n<p>You will be responsible for paying for your own shipping costs for returning your item. Shipping costs are non-refundable. If you receive a refund, the cost of return shipping will be deducted from your refund.</p>\r\n<h3>**4. Non-returnable Items**</h3>\r\n<p>Several types of goods are exempt from being returned. Perishable goods such as food, flowers, newspapers, or magazines cannot be returned. We also do not accept products that are intimate or sanitary goods, hazardous materials, or flammable liquids or gases.</p>\r\n<h3>**5. Exchanges**</h3>\r\n<p>We only replace items if they are defective or damaged. If you need to exchange it for the same item, send us an email at [Your Email Address] and send your item to: [Your Return Address].</p>\r\n<h3>**6. Sale Items**</h3>\r\n<p>Only regular-priced items may be refunded. Sale items are non-refundable.</p>\r\n<h3>**7. Contact Us**</h3>\r\n<p>If you have any questions on how to return your item to us, contact us at <strong>01736264465</strong>.</p>\r\n<h3>**8. Gifts**</h3>\r\n<p>If the item was marked as a gift when purchased and shipped directly to you, you&rsquo;ll receive a gift credit for the value of your return. Once the returned item is received, a gift certificate will be mailed to you.</p>\r\n<h3>**9. Policy Updates**</h3>\r\n<p>We may update this Return and Refund Policy from time to time in order to reflect changes to our practices or for other operational, legal, or regulatory reasons. We will notify you of any changes by posting the new policy on this page.</p>\r\n<p>Thank you for shopping at&nbsp;<strong>MaRT</strong>. Your satisfaction is our priority.</p>', NULL, NULL, '18', '0', '2024-06-26 23:11:54', '2024-06-28 03:40:29');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categories` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `image`, `title`, `slug`, `sort_description`, `description`, `categories`, `video_url`, `website_url`, `meta_title`, `meta_keywords`, `meta_description`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 'temporibus-quis-veli-psfm.jpg', 'Temporibus quis veli', 'temporibus-quis-veli', 'Vero aliqua Laborum', '<p>234235V253 32</p>', 'Perspiciatis nostru', 'https://www.ralac.in', NULL, 'Lorem a est repellen', 'Sunt distinctio Lab', 'Nesciunt voluptatem', '0', '1', '2024-06-28 06:53:53', '2024-06-28 06:53:53');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('09VTNJ0lImu021Qi9IEGhZ21jvCcysT7yR9YaKgZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQzFISlh0cVJiM0ZseFJwNUpNSlNpWDJhc05IdmpucnlQRG5VMTZMRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9iYXNvbnRvLXBocC1sYXJhdmVsLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1719939688),
('0Bri6uNwzLmr1JhTTu41z9CAcKJnFOd4tl5nwVbG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZU1wZmpkOFFxQUNLRUlOWUlmRTRHZzZ5WDVocVlzaHFaUHFZNzVOcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjI6Imh0dHA6Ly9qb3lzdGVlbGJkLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1720425655),
('1l6jRaD6IdgOJu71CcsqTXvXWnUHr0cljX0ubAUr', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV1RrQ1FVUVhVUXJmRXJMM25xODFVeEhna0ZVUWNFSjJvUzNjYXowcCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255684),
('2a9SgoVZLymQFsKNYjt4wJiUCUj8WZoZ5LMzaC50', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTHl1bnM3ZVdiV0ZTb2VSdENFekliOWNtYWthd3JVNHJ2UXhvd1NIVSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255731),
('3IB1MYpQXhoLBzGy0C8FtUHitZw9taoilY4q0IVi', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36 Edg/126.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaG1LOWpDNTFKekk3cW9hSlVCVHBvRjRaQUt0V3hFb1B6ZXhuZG15ZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1721385897),
('51NY0gk8eID88pvaWbCtfawdSVpb45m9vrsmHDZW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHdEazJlRGdjdXZBUEFYbkxKMWtvdXhJZ0h5NXR3YVJZY1F6dU5lWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1719512277),
('9ak9YmA2qrNsOtXkhyZRavIT11hFOTye2Uforswu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTk2d0c3VmxpVmNabXFCbUUzQTh3OExNZHZnY1FOaXZ5SkUyUnpWUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly9zaW5nbGVjb20tbGF0ZXN0LnRlc3QvcmVnaXN0ZXItd2Vic2l0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1717523021),
('EATtWuMtP3cU0HwEwUSMYUsfvxhtdRrXMIljUFVS', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiazEwWkNzeXlqcFpQbDNyd3hLU25OcHVxMHV0aklXSkxqMVFtb2s2eiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDQ6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QvYWRtaW4vZGFzaGJvYXJkIjt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1720448082),
('fL7D8d07oIBht9RLcOcSZeF6puQoz30q51F5ZGvY', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1h1cVR2ZkFicWptN0xPSXZTa3NaUGhSN0pFZWdTcE5ISkVpQzRsUCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255612),
('fZ49RX5vjvGO32hMQzdvSGxc6hXnZ072N96rXUqc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiM0Zia0lJbnBlNW9jaUxsUWFxMU81dzY3WGNVZ2E3SWJ1MTVDeDJhTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTA6Imh0dHA6Ly9iYXNvbnRvLXBocC1sYXJhdmVsLnRlc3QvdXNlci9teS1vcmRlci1saXN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1720204258),
('hLcFjhokLFc4ls5N0Ap6VEfDGlATO4qC9cahmXbV', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidThuNUNtRWNXdUpaOWZEN1dabEJFb3k0UG9SU1ROQmV1aUtTUjkwNSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255415),
('IaP1XD5bGeet9v5VZFN8VoEddpapcDpmHHeRskKD', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOTVtQ1k0Yzh1ekw5c0dzUnJlNkFlQ3V3R2ljem51ZU9EMjhVMFN5SCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly9lY29tLWRvY3Rvci50ZXN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1719730487),
('iNE3Bg2Ix78h1S2gsQp0nvnaISzdm5rdh74ArXGs', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWmNBa2JNbXVxY2NnS3MwUWlQaEFITzJ2amh6OUJST3dmWWdGekdIdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255486),
('ipadCg7Tubm1NE4F5tnE2tVaLDdrPGp7ZQlWJkLY', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ0FnUHdqQTQza0hGdWdhanJ4SUpnQ3dqa2VNMXpjVFZlRGhoandQaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255447),
('JnwlwWyRB206nOpxcUpkF3r4Z4wfheFgM9UovpUr', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaG1UUGRWZ1R2RUtrRE5CNmFKUEN5STJOZ0FNOE5oempadUpSRVJueCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly9lY29tLXBvcnRmb2xpby50ZXN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1720862966),
('LJtGEklMf3MislDIxxtoFQrUT1HDmzUbFEjmAmH2', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMnpLYlVFZjJDMVZiaHRkd1dpT0tNQ3FGQ21BcVBqUGExMjhTS2sxeiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255479),
('nWzcaxekXEao3CnPCveLyYgAxk2LgDEvyIQy7kwb', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiR3l1TXMzaFJCVnhsQkE4ODFEMzc1aldDQ2pwVHFnMW1lcWJuR3RpdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255349),
('O3XuZ78BcOPEBovZBEtNC22hvM3z4hCqqObtqu5X', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNEJQOWlCdUtJYkhhN3k2SWgwRExibGFyR2Fhb3FyZEs1YXFzSTR5eiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255547),
('OS58DyQth0uaKQSLuX2fkjR5RvwCgTrrIm7taXse', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoienR0TkZySmhqeGkxdVA1TUVxNEcyWUd3dXNSUkQ4TWEzMThUakFITiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3Qvc2hvcCI7fXM6NDoiY2FydCI7YToxOntpOjMwO2E6Njp7czoxMDoicHJvZHVjdF9pZCI7aTozMDtzOjEzOiJwcm9kdWN0X3RpdGxlIjtzOjEwOiJBdmEgTmV3bWFuIjtzOjE0OiJ2YXJpYXRpb25fc2l6ZSI7TjtzOjE1OiJ2YXJpYXRpb25fY29sb3IiO3M6NDoiQmx1ZSI7czo4OiJxdWFudGl0eSI7czoxOiI0IjtzOjU6InByaWNlIjtzOjM6IjEzMCI7fX1zOjM6InVybCI7YTowOnt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1722627135),
('yBgNWMqBG9Q26iIdvyDBPGJWkw7Nuw3tKLdLgqeZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWk14TFhnRkdMS2RtS1k2eEh1aWFnMTF0aUlxYTRocWpuVGZHUXRFTSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMjoiaHR0cDovL2Vjb20tZG9jdG9yLnRlc3Qvd2lzaGxpc3QiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czozMjoiaHR0cDovL2Vjb20tZG9jdG9yLnRlc3Qvd2lzaGxpc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1719730485),
('YQ9J9AgdetlXf8YXjVzuiuoZLIgsEhA0utLiFg7i', NULL, '127.0.0.1', 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:108.0) Gecko/20100101 Firefox/108.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN2xJRm15VTBjTHBsMmRBQ2JmODFYRGZpY0R4c29qcTVzaWlrVnZ0ZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9zaW5nbGVjb20tdXBkYXRlLnRlc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1718255660);

-- --------------------------------------------------------

--
-- Table structure for table `success_stories`
--

CREATE TABLE `success_stories` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `success_stories`
--

INSERT INTO `success_stories` (`id`, `image`, `title`, `sort_title`, `description`, `video_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, '20240627085340-psfm.jpg', 'Success Stories at MaRT', 'Inspiring Success Stories - MaRT E-Commerce', '<p>At MaRT, we are proud of the positive impact we have made on our customers\' lives through our wide range of quality products and exceptional service. Our Success Story page highlights real experiences from our valued customers who have found convenience, satisfaction, and happiness with their purchases. Join us in celebrating these stories and see how MaRT is transforming the way people shop online.</p>\r\n<h3>Content:</h3>\r\n<p>Welcome to the Success Story page of MaRT, where we celebrate the experiences and journeys of our cherished customers. Each story is a testament to our commitment to providing excellent products and unmatched customer service. We are thrilled to share these inspiring tales of how MaRT has made a difference in the lives of our shoppers.</p>\r\n<p><strong>Emma&rsquo;s Home Makeover:</strong> Emma, a busy mother of two, was looking to revamp her home on a budget. With MaRT&rsquo;s extensive range of home decor and furniture, she found everything she needed to transform her living space. From chic curtains and cozy rugs to stylish furniture pieces, Emma&rsquo;s home now reflects her personality and creativity. She credits MaRT&rsquo;s affordable prices and fast shipping for making her dream home a reality.</p>\r\n<p><strong>James&rsquo; Tech Upgrade:</strong> James, a tech enthusiast, was on the hunt for the latest gadgets to enhance his home office setup. At MaRT, he discovered a wide selection of cutting-edge electronics that met his needs perfectly. James was particularly impressed with the detailed product descriptions and customer reviews, which helped him make informed decisions. Thanks to MaRT, his home office is now equipped with the best technology, boosting his productivity and enjoyment.</p>\r\n<p><strong>Sophia&rsquo;s Fashion Find:</strong> Sophia, a fashion lover, was in search of trendy outfits for the upcoming season. MaRT&rsquo;s fashion section offered her a plethora of options, from casual wear to elegant evening dresses. She appreciated the high-quality images and size guides that ensured a perfect fit. Sophia&rsquo;s wardrobe is now filled with stylish pieces that make her feel confident and chic, all thanks to MaRT&rsquo;s excellent selection and service.</p>\r\n<p><strong>David&rsquo;s Gift-Giving Success:</strong> David was struggling to find the perfect gift for his wife&rsquo;s birthday. He turned to MaRT&rsquo;s gift section and was delighted by the variety of unique and thoughtful presents available. With the help of MaRT&rsquo;s gift guides and customer service recommendations, David chose a beautiful piece of jewelry that his wife adored. His experience with MaRT&rsquo;s easy ordering process and reliable delivery made the occasion truly special.</p>\r\n<p><strong>Why These Stories Matter:</strong> These success stories are more than just testimonials; they are reflections of our dedication to enhancing our customers&rsquo; lives. At MaRT, we believe in building lasting relationships with our shoppers by offering high-quality products, competitive prices, and exceptional customer service. Each story is a reminder of why we do what we do and inspires us to continue striving for excellence.</p>\r\n<p><strong>Share Your Story:</strong> We invite you to share your own success story with MaRT. Whether you&rsquo;ve found the perfect product, enjoyed outstanding service, or experienced a memorable shopping journey, we want to hear from you. Your stories inspire us and help us grow as a community.</p>\r\n<p>Thank you for being a part of the MaRT family. We look forward to creating many more success stories together!</p>', 'https://psfm.com/', '14', '1', '2024-04-20 00:07:59', '2024-06-28 03:40:37');

-- --------------------------------------------------------

--
-- Table structure for table `taxes`
--

CREATE TABLE `taxes` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `percentage` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `taxes`
--

INSERT INTO `taxes` (`id`, `title`, `percentage`, `status`, `created_at`, `updated_at`) VALUES
(1, 'VAT', '5', '1', '2024-05-05 02:00:58', '2024-05-05 02:23:08');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sort_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `meta_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `terms_conditions`
--

CREATE TABLE `terms_conditions` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `video_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `website_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `views` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `terms_conditions`
--

INSERT INTO `terms_conditions` (`id`, `image`, `title`, `description`, `video_url`, `website_url`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 'default.png', NULL, '<p>Welcome to&nbsp;<strong>MaRT</strong>! These terms and conditions outline the rules and regulations for the use of&nbsp;<strong>MaRT</strong>&rsquo;s Website, located at&nbsp;<strong>MaRT</strong>.</p>\r\n<p>By accessing this website, we assume you accept these terms and conditions. Do not continue to use&nbsp;<strong>MaRT</strong>&nbsp;if you do not agree to take all of the terms and conditions stated on this page.</p>\r\n<h3>**1. Definitions**</h3>\r\n<p>- **Client, You, Your:** refers to you, the person who logs on to this website and is compliant with the Company&rsquo;s terms and conditions.</p>\r\n<p>- **The Company, Ourselves, We, Our, Us:** refers to our Company.</p>\r\n<p>- **Party, Parties, Us:** refers to both the Client and ourselves.</p>\r\n<h3>**2. Cookies**</h3>\r\n<p>We employ the use of cookies. By accessing <strong>MaRT </strong>, you agreed to use cookies in agreement with the [Your Website Name]&rsquo;s Privacy Policy.</p>\r\n<h3>**3. License**</h3>\r\n<p>Unless otherwise stated,&nbsp;<strong>MaRT</strong>&nbsp;and/or its licensors own the intellectual property rights for all material on&nbsp;<strong>MaRT</strong>. All intellectual property rights are reserved. You may access this from&nbsp;<strong>MaRT</strong>&nbsp;for your own personal use subjected to restrictions set in these terms and conditions.</p>\r\n<p>You must not:</p>\r\n<p>- Republish material from&nbsp;<strong>MaRT&nbsp;</strong></p>\r\n<p>- Sell, rent, or sub-license material from&nbsp;<strong>MaRT&nbsp;</strong></p>\r\n<p>- Reproduce, duplicate, or copy material from&nbsp;<strong>MaRT&nbsp;</strong></p>\r\n<p>- Redistribute content from&nbsp;<strong>MaRT&nbsp;</strong></p>\r\n<h4>**4. User Comments**</h4>\r\n<p>- Parts of this website offer an opportunity for users to post and exchange opinions and information in certain areas of the website.&nbsp;<strong>MaRT</strong>&nbsp;does not filter, edit, publish or review Comments prior to their presence on the website. Comments do not reflect the views and opinions of&nbsp;<strong>MaRT</strong>, its agents, and/or affiliates. Comments reflect the views and opinions of the person who post their views and opinions.</p>\r\n<p>-<strong>MaRT </strong>reserves the right to monitor all Comments and to remove any Comments which can be considered inappropriate, offensive, or causes a breach of these Terms and Conditions.</p>', NULL, NULL, '14', '0', '2024-06-26 23:44:48', '2024-06-28 03:40:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'avatar.png',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_confirmation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zipcode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `avatar`, `email`, `number`, `email_verified_at`, `password`, `password_confirmation`, `description`, `country`, `address`, `state`, `zipcode`, `city`, `gender`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin01', 'admin', 'admin01-psfm.jpg', 'admin@admin.com', '01777777777', NULL, '$2y$12$VQZq/HqHDqXS4JX7ajGUJ.xvrSW5AjIa1Nvczfu.jGhB4mkHpNYY2', 'password', 'Im Web Programmer', 'Bangladesh', 'Dhaka, Bangladesh', 'North', '8200', 'Dhaka', 'Male', '1', NULL, '2024-04-20 00:07:51', '2024-07-01 00:44:12'),
(2, 'EKRAMUL HOQUE', NULL, 'ekramul-hoque-psfm.png', 'ekramulhoque803@gmail.com', '01703771759', NULL, '$2y$12$RQz05Btu2r8AqkS3rs56y.yI.ylnxTwsh7nj6182VY0/eyy7IoDZq', NULL, NULL, 'Bangladesh', NULL, NULL, NULL, NULL, NULL, '1', NULL, '2024-04-25 20:54:35', '2024-04-25 20:55:00'),
(3, 'Sopno Sarkar', NULL, 'avatar.png', 'shartinebrruitjhe@gmail.com', NULL, NULL, '$2y$12$sclV/RiSmaKDHugAMP/kJ.ECorKnVNDnCRo9U4mOgi9Qv0bXKm9.W', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2024-04-26 02:53:58', '2024-04-26 02:53:58'),
(4, 'Hasan', NULL, 'hasan-psfm.png', 'fuadmiu1629@gmail.com', NULL, NULL, '$2y$12$miG6UV4nUOgEFnOFh8ub9ulC2IEtm/hbkaHQRP2r8ZmACyIBqIc/y', NULL, NULL, 'Afghanistan', NULL, NULL, NULL, NULL, NULL, '1', NULL, '2024-04-26 04:37:31', '2024-04-26 04:39:40'),
(5, '12354141541', NULL, 'avatar.png', NULL, '12354141541', NULL, '$2y$12$Arjm6zXuxWu7itcsViO1y.zML3AwijSfRlPn/WLvmSQXSVER4IUva', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2024-04-30 02:15:08', '2024-04-30 02:15:08'),
(6, 'Tanisha Hunter', NULL, 'avatar.png', 'nuvygegiw@mailinator.com', '374', NULL, '$2y$12$tgi.7hHJ/5xlqeGNzuZ3nOlCQxGM.nelE3jr4WtkQhw0Kc3rM6hBm', 'Pa$$w0rd!', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1', NULL, '2024-05-14 08:01:15', '2024-05-14 08:01:15'),
(8, 'Hyatt Rojas', 'bodeq', 'avatar.png', 'piwube@mailinator.com', '196', NULL, '$2y$12$CPHO4rnpr.xN/99CAnr/3OrUJFXp1aKR8Apq18A3vnXMmtgi.jlQq', 'Quod magni provident', NULL, 'Madagascar', NULL, NULL, NULL, NULL, NULL, '0', NULL, '2024-05-14 08:38:05', '2024-05-14 08:38:05'),
(9, 'Laurel Ayers', 'laurel-ayers', 'laurel-ayers20240514144633-psfm.jpg', 'pyjosaz@mailinator.com', '418', NULL, '$2y$12$APH9smpObdwgS9486.Z.3e73QOpRqyMivH1gPHkx0EDJ5qcxkc.zm', '23525435', NULL, 'Mauritania', NULL, NULL, NULL, NULL, NULL, '1', NULL, '2024-05-14 08:38:09', '2024-05-18 01:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` bigint UNSIGNED NOT NULL,
  `ip_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `browser` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `ip_address`, `device`, `browser`, `country`, `status`, `created_at`, `updated_at`) VALUES
(1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-20 00:09:16', '2024-04-20 00:09:16'),
(2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-21 05:52:17', '2024-04-21 05:52:17'),
(3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-24 21:51:50', '2024-04-24 21:51:50'),
(4, '45.127.246.49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-25 05:45:43', '2024-04-25 05:45:43'),
(5, '144.48.163.72', 'Mozilla/5.0 (Linux; Android 14; moto g54 5G Build/U1TD34.94-12-7; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.74 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/461.0.0.48.85;]', 'Chrome', 'Unknown', '1', '2024-04-25 06:58:37', '2024-04-25 06:58:37'),
(6, '37.111.222.227', 'Mozilla/5.0 (Linux; Android 11; CPH2269 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-25 09:25:01', '2024-04-25 09:25:01'),
(7, '103.187.98.4', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-25 09:32:09', '2024-04-25 09:32:09'),
(8, '27.147.186.233', 'Mozilla/5.0 (Linux; Android 11; RMX2195 Build/RKQ1.201217.002; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/123.0.6312.114 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/459.1.0.42.84;]', 'Chrome', 'Unknown', '1', '2024-04-25 11:30:14', '2024-04-25 11:30:14'),
(9, '202.181.4.137', 'Mozilla/5.0 (Linux; Android 11; Infinix X688B Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-25 11:47:57', '2024-04-25 11:47:57'),
(10, '118.179.190.240', 'Mozilla/5.0 (Linux; Android 14; Pixel 6a Build/AP1A.240405.002; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-25 15:51:01', '2024-04-25 15:51:01'),
(11, '45.127.246.49', 'WhatsApp/2.24.8.77 i', '0', 'Unknown', '1', '2024-04-25 19:54:55', '2024-04-25 19:54:55'),
(12, '37.111.243.122', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-25 20:54:08', '2024-04-25 20:54:08'),
(13, '103.242.22.239', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 00:04:06', '2024-04-26 00:04:06'),
(14, '103.187.98.4', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 00:28:32', '2024-04-26 00:28:32'),
(15, '58.145.187.130', 'Mozilla/5.0 (Linux; Android 13; M2101K6I Build/TKQ1.221013.002; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-26 00:42:20', '2024-04-26 00:42:20'),
(16, '69.171.231.1', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 00:48:12', '2024-04-26 00:48:12'),
(17, '69.171.231.118', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 00:48:13', '2024-04-26 00:48:13'),
(18, '69.171.231.4', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 00:48:16', '2024-04-26 00:48:16'),
(19, '69.171.231.116', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 00:48:33', '2024-04-26 00:48:33'),
(20, '202.134.11.246', 'Mozilla/5.0 (Linux; Android 14; SM-E236B Build/UP1A.231005.007; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-26 01:57:55', '2024-04-26 01:57:55'),
(21, '42.0.7.233', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 02:11:05', '2024-04-26 02:11:05'),
(22, '103.112.149.112', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 02:42:15', '2024-04-26 02:42:15'),
(23, '103.106.35.142', 'Mozilla/5.0 (Linux; Android 8.1.0; vivo 1811 Build/OPM1.171019.026; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-26 02:57:23', '2024-04-26 02:57:23'),
(24, '103.55.146.90', 'Mozilla/5.0 (Linux; Android 13; SM-N770F Build/TP1A.220624.014; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/123.0.6312.118 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/454.0.0.37.109;]', 'Chrome', 'Unknown', '1', '2024-04-26 03:32:36', '2024-04-26 03:32:36'),
(25, '103.147.163.93', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 05:07:39', '2024-04-26 05:07:39'),
(26, '173.252.87.116', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 05:07:39', '2024-04-26 05:07:39'),
(27, '173.252.87.2', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 05:07:40', '2024-04-26 05:07:40'),
(28, '173.252.87.119', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 05:07:42', '2024-04-26 05:07:42'),
(29, '173.252.87.10', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 05:07:42', '2024-04-26 05:07:42'),
(30, '103.121.105.8', 'Mozilla/5.0 (Linux; Android 12; V2061 Build/SP1A.210812.003; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.74 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/461.0.0.22.85;]', 'Chrome', 'Unknown', '1', '2024-04-26 05:14:50', '2024-04-26 05:14:50'),
(31, '31.13.103.6', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 09:45:42', '2024-04-26 09:45:42'),
(32, '31.13.103.116', 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', '0', 'Unknown', '1', '2024-04-26 09:45:42', '2024-04-26 09:45:42'),
(33, '103.25.248.250', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/123.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 12:40:23', '2024-04-26 12:40:23'),
(34, '103.133.203.241', 'Mozilla/5.0 (Linux; Android 14; 23021RAAEG Build/UKQ1.230917.001; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-26 18:12:58', '2024-04-26 18:12:58'),
(35, '42.0.7.241', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 18:22:31', '2024-04-26 18:22:31'),
(36, '103.25.250.128', 'Mozilla/5.0 (Linux; Android 13; V2207 Build/TP1A.220624.014_NONFC; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.64 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/460.0.0.34.89;]', 'Chrome', 'Unknown', '1', '2024-04-26 21:36:58', '2024-04-26 21:36:58'),
(37, '45.127.246.49', 'WhatsApp/2.24.8.77 i', '0', 'Unknown', '1', '2024-04-26 22:34:29', '2024-04-26 22:34:29'),
(38, '103.187.66.13', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Mobile Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-26 22:34:47', '2024-04-26 22:34:47'),
(39, '92.97.32.153', 'Mozilla/5.0 (Linux; Android 11; Mi A3 Build/RKQ1.200903.002; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/124.0.6367.74 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/461.0.0.47.85;]', 'Chrome', 'Unknown', '1', '2024-04-26 23:58:11', '2024-04-26 23:58:11'),
(40, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-27 00:04:12', '2024-04-27 00:04:12'),
(41, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-30 00:48:27', '2024-04-30 00:48:27'),
(42, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-04-30 23:02:29', '2024-04-30 23:02:29'),
(43, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-04 07:59:17', '2024-05-04 07:59:17'),
(44, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-04 23:34:44', '2024-05-04 23:34:44'),
(45, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-05 22:43:17', '2024-05-05 22:43:17'),
(46, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-06 22:48:48', '2024-05-06 22:48:48'),
(47, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-06 22:48:48', '2024-05-06 22:48:48'),
(48, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-07 22:49:55', '2024-05-07 22:49:55'),
(49, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-10 12:04:10', '2024-05-10 12:04:10'),
(50, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-12 01:22:15', '2024-05-12 01:22:15'),
(51, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-14 06:45:22', '2024-05-14 06:45:22'),
(52, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-16 23:29:50', '2024-05-16 23:29:50'),
(53, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-17 23:52:20', '2024-05-17 23:52:20'),
(54, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-17 23:52:20', '2024-05-17 23:52:20'),
(55, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-18 23:53:09', '2024-05-18 23:53:09'),
(56, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-20 00:32:06', '2024-05-20 00:32:06'),
(57, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-22 02:29:42', '2024-05-22 02:29:42'),
(58, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-23 00:16:30', '2024-05-23 00:16:30'),
(59, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-24 12:12:04', '2024-05-24 12:12:04'),
(60, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-24 12:12:04', '2024-05-24 12:12:04'),
(61, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-25 12:17:35', '2024-05-25 12:17:35'),
(62, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-27 01:03:12', '2024-05-27 01:03:12'),
(63, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-27 23:56:09', '2024-05-27 23:56:09'),
(64, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-29 12:55:18', '2024-05-29 12:55:18'),
(65, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-29 12:55:18', '2024-05-29 12:55:18'),
(66, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-30 13:57:02', '2024-05-30 13:57:02'),
(67, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-05-31 10:52:42', '2024-05-31 10:52:42'),
(68, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-02 10:45:36', '2024-06-02 10:45:36'),
(69, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-04 00:04:10', '2024-06-04 00:04:10'),
(70, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-05 06:10:10', '2024-06-05 06:10:10'),
(71, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-07 06:16:56', '2024-06-07 06:16:56'),
(72, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-10 01:54:27', '2024-06-10 01:54:27'),
(73, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-12 21:17:12', '2024-06-12 21:17:12'),
(74, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/125.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-26 03:34:56', '2024-06-26 03:34:56'),
(75, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-26 22:35:47', '2024-06-26 22:35:47'),
(76, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-27 21:49:48', '2024-06-27 21:49:48'),
(77, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-27 21:49:48', '2024-06-27 21:49:48'),
(78, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-28 21:31:20', '2024-06-28 21:31:20'),
(79, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-30 00:26:09', '2024-06-30 00:26:09'),
(80, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-06-30 23:48:33', '2024-06-30 23:48:33'),
(81, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-01 23:56:52', '2024-07-01 23:56:52'),
(82, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-03 12:23:00', '2024-07-03 12:23:00'),
(83, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-05 00:25:08', '2024-07-05 00:25:08'),
(84, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-05 00:25:08', '2024-07-05 00:25:08'),
(85, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-05 22:20:16', '2024-07-05 22:20:16'),
(86, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-08 01:38:01', '2024-07-08 01:38:01'),
(87, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-08 01:38:01', '2024-07-08 01:38:01'),
(88, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-10 21:25:51', '2024-07-10 21:25:51'),
(89, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-11 22:49:23', '2024-07-11 22:49:23'),
(90, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-13 03:29:22', '2024-07-13 03:29:22'),
(91, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-16 01:08:48', '2024-07-16 01:08:48'),
(92, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-16 01:08:48', '2024-07-16 01:08:48'),
(93, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-16 01:08:48', '2024-07-16 01:08:48'),
(94, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-07-19 04:41:48', '2024-07-19 04:41:48'),
(95, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-08-01 09:21:54', '2024-08-01 09:21:54'),
(96, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/127.0.0.0 Safari/537.36', 'Chrome', 'Unknown', '1', '2024-08-02 08:41:16', '2024-08-02 08:41:16');

-- --------------------------------------------------------

--
-- Table structure for table `website_infos`
--

CREATE TABLE `website_infos` (
  `id` bigint UNSIGNED NOT NULL,
  `view` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `website_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'MaRT',
  `welcome_message` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `homepage_variation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_page_variation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand_page_variation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_page_variation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seller_page_variation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_about` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_copyright` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_copyright_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_payment_icon` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_payment_icon_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `language_switcher` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `white_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `black_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_bg_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wattsup_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wattsup_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wattsup_position` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wattsup_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `custom_css` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `custom_js` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `messenger` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkdin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `radit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tiktok` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pintarest` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tumblr` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ok_ru` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dribbble` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fiverr` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upwork` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `freelancer` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peopleperhour` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_descroption` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_infos`
--

INSERT INTO `website_infos` (`id`, `view`, `website_name`, `welcome_message`, `image`, `homepage_variation`, `category_page_variation`, `brand_page_variation`, `product_page_variation`, `seller_page_variation`, `address`, `phone_number`, `footer_logo`, `footer_about`, `footer_status`, `footer_email`, `footer_phone`, `footer_copyright`, `footer_copyright_status`, `footer_payment_icon`, `footer_payment_icon_status`, `language_switcher`, `theme_color`, `white_color`, `black_color`, `primary_color`, `button_color`, `button_bg_color`, `wattsup_number`, `wattsup_text`, `wattsup_position`, `wattsup_status`, `custom_css`, `custom_js`, `email`, `number`, `facebook`, `messenger`, `instagram`, `twitter`, `linkdin`, `radit`, `tiktok`, `pintarest`, `tumblr`, `ok_ru`, `dribbble`, `fiverr`, `upwork`, `freelancer`, `peopleperhour`, `youtube`, `sort_descroption`, `created_at`, `updated_at`) VALUES
(1, '0', 'MaRT', 'Welcome to our online store! Discover the best deals and quality products tailored just for you. Happy shopping!', '20240702103720-psfm.', NULL, NULL, NULL, NULL, NULL, 'Dhaka, Dhaka Division, Bangladesh 1207', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '+8801772413272', NULL, NULL, NULL, NULL, NULL, 'themeworlds@mart.com', '+8801772413272', 'https://www.facebook.com/psfm', 'psfm', 'https://www.bicelirafyz.tv', 'https://www.jiq.cc', 'https://www.sawojocof.biz', 'https://www.kiwixuqatamojyp.co.uk', 'https://www.gefawimacufigun.co', 'https://www.cydo.ca', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'https://www.fafevisemi.co.uk', 'By clicking “Yes, I agree”, you agree to store cookies on your device and disclose information in accordance with our Cookie Policy.', '2024-04-20 00:07:58', '2024-07-02 04:37:20');

-- --------------------------------------------------------

--
-- Table structure for table `website_registrations`
--

CREATE TABLE `website_registrations` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `purcache_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_registrations`
--

INSERT INTO `website_registrations` (`id`, `name`, `email`, `number`, `purcache_code`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, NULL, 'THEME2024055331165153QYDPK409328ADM720406THEMEWORLDS', '1', '2024-05-18 13:53:56', '2024-06-02 11:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `website_seos`
--

CREATE TABLE `website_seos` (
  `id` bigint UNSIGNED NOT NULL,
  `title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `slug` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `keywords` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_seos`
--

INSERT INTO `website_seos` (`id`, `title`, `slug`, `description`, `keywords`, `url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'title', 'slug', 'description', 'keywords', 'url', '1', '2024-04-20 00:07:58', '2024-04-20 00:07:58');

-- --------------------------------------------------------

--
-- Table structure for table `website_views`
--

CREATE TABLE `website_views` (
  `id` bigint UNSIGNED NOT NULL,
  `view` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `1days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `2days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `3days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `4days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `5days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `6days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `7days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `8days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `9days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `10days` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_views`
--

INSERT INTO `website_views` (`id`, `view`, `1days`, `2days`, `3days`, `4days`, `5days`, `6days`, `7days`, `8days`, `9days`, `10days`, `created_at`, `updated_at`) VALUES
(1, '11441', '0', '0', '0', '0', '0', '0', '0', '0', '0', '0', '2022-12-31 19:01:01', '2024-08-02 13:32:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adbance_payments`
--
ALTER TABLE `adbance_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_username_unique` (`username`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `checkout_settings`
--
ALTER TABLE `checkout_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_charges`
--
ALTER TABLE `delivery_charges`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `header_links`
--
ALTER TABLE `header_links`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `logos`
--
ALTER TABLE `logos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nav_menus`
--
ALTER TABLE `nav_menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_settings`
--
ALTER TABLE `page_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_policies`
--
ALTER TABLE `payment_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `personal_infos`
--
ALTER TABLE `personal_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `privacy_policies`
--
ALTER TABLE `privacy_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products_multiples`
--
ALTER TABLE `products_multiples`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_brands`
--
ALTER TABLE `product_brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_carts`
--
ALTER TABLE `product_carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_coupons`
--
ALTER TABLE `product_coupons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_faqs`
--
ALTER TABLE `product_faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_orders`
--
ALTER TABLE `product_orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_order_items`
--
ALTER TABLE `product_order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_settings`
--
ALTER TABLE `product_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_sizes`
--
ALTER TABLE `product_sizes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_sub_categories`
--
ALTER TABLE `product_sub_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_sup_categories`
--
ALTER TABLE `product_sup_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_tags`
--
ALTER TABLE `product_tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_wishlists`
--
ALTER TABLE `product_wishlists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `return_refund_policies`
--
ALTER TABLE `return_refund_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `success_stories`
--
ALTER TABLE `success_stories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `terms_conditions`
--
ALTER TABLE `terms_conditions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_infos`
--
ALTER TABLE `website_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_registrations`
--
ALTER TABLE `website_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_seos`
--
ALTER TABLE `website_seos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_views`
--
ALTER TABLE `website_views`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `adbance_payments`
--
ALTER TABLE `adbance_payments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `checkout_settings`
--
ALTER TABLE `checkout_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=245;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `delivery_charges`
--
ALTER TABLE `delivery_charges`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `header_links`
--
ALTER TABLE `header_links`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logos`
--
ALTER TABLE `logos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `nav_menus`
--
ALTER TABLE `nav_menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `page_settings`
--
ALTER TABLE `page_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_policies`
--
ALTER TABLE `payment_policies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_infos`
--
ALTER TABLE `personal_infos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `privacy_policies`
--
ALTER TABLE `privacy_policies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `products_multiples`
--
ALTER TABLE `products_multiples`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `product_brands`
--
ALTER TABLE `product_brands`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `product_carts`
--
ALTER TABLE `product_carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `product_coupons`
--
ALTER TABLE `product_coupons`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_faqs`
--
ALTER TABLE `product_faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_orders`
--
ALTER TABLE `product_orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `product_order_items`
--
ALTER TABLE `product_order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_settings`
--
ALTER TABLE `product_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_sizes`
--
ALTER TABLE `product_sizes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `product_sub_categories`
--
ALTER TABLE `product_sub_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `product_sup_categories`
--
ALTER TABLE `product_sup_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=198;

--
-- AUTO_INCREMENT for table `product_tags`
--
ALTER TABLE `product_tags`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `product_wishlists`
--
ALTER TABLE `product_wishlists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `return_refund_policies`
--
ALTER TABLE `return_refund_policies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `success_stories`
--
ALTER TABLE `success_stories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `terms_conditions`
--
ALTER TABLE `terms_conditions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `website_infos`
--
ALTER TABLE `website_infos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `website_registrations`
--
ALTER TABLE `website_registrations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `website_seos`
--
ALTER TABLE `website_seos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `website_views`
--
ALTER TABLE `website_views`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
