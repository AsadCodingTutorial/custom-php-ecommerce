-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2024 at 09:11 AM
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
-- Database: `general_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `role` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `image`, `role`, `status`, `created_at`) VALUES
(1, 'test', 'test@mail.com', '$2y$10$CkIyxO/xAC751lYS9cCKsuLZ8JCLv0Saye0Sdutx/wXemm/BDkVTm', '', 1, 1, '2024-02-19 08:34:15'),
(2, 'test2', 'test2@mail.com', '$2y$10$6AslzR9lRU9u./w1KBFAhOm7pd7YTAODAKcj/hOGpYR0scLaewcoC', 'icon.jpg', 0, 1, '2024-02-20 08:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `image`, `status`, `created_at`) VALUES
(2, 'mmmmmm', 'dummy.jpg', 1, '2024-02-14 11:37:10'),
(4, 'mmmmmm', 'dummy.jpg', 1, '2024-02-15 09:28:24'),
(5, 'mmmmmm', 'dummy.jpg', 1, '2024-02-15 09:28:38'),
(6, 'mmmmmm', 'dummy.jpg', 0, '2024-02-16 08:50:18'),
(7, 'Vegetables', '1708159580-tv.png', 1, '2024-02-16 09:14:49'),
(8, 'Fruits', '1708075187-Layer 7.png', 1, '2024-02-16 09:16:55'),
(9, 'tests', 'dummy.jpg', 1, '2024-02-17 08:44:30'),
(10, 'asasas', 'dummy.jpg', 1, '2024-02-17 08:58:41'),
(11, 'fruits', 'dummy.jpg', 1, '2024-02-17 08:58:54');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, '', '', '', '', '2024-02-28 11:21:55'),
(2, 'Ali', '', '', '', '2024-02-28 11:22:36'),
(3, '', '', '', '', '2024-02-28 11:26:32'),
(4, '', '', '', '', '2024-02-28 11:29:22'),
(5, 'asasas', '', '', '', '2024-02-28 11:30:16'),
(6, 'asasas', '', '', '', '2024-02-28 11:32:26'),
(7, 'asasas', '', '', '', '2024-02-28 11:33:45'),
(8, 'asasasas', '', '', '', '2024-02-28 11:34:22'),
(9, 'aaaaaa', 'asasasda@asasas', 'sdasdasd', 'asdadsasdasd', '2024-02-28 11:35:33'),
(10, 'asasas', 'asdas@asas', 'kjkkkkkkkkkkkk', 'lklkkkkkkkkkkk', '2024-02-28 11:36:37'),
(11, 'asdasdas', '', '', '', '2024-02-28 11:39:01'),
(12, 'asdasdasd', '', '', '', '2024-02-28 11:39:17'),
(13, 'asdasd', '', '', '', '2024-02-28 11:40:38'),
(14, 'asasasas', '', '', '', '2024-02-28 11:41:46'),
(15, 'asasasas', '', '', '', '2024-02-28 11:43:52'),
(16, 'asasas', '', '', '', '2024-02-28 11:46:16'),
(17, 'ali', 'ali@mail', 'ali-subject', 'this is a message', '2024-03-02 08:52:04'),
(18, 'ali', 'ali@mail', 'ali-subject', 'this is a message', '2024-03-02 08:52:36');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_status_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address1` text NOT NULL,
  `address2` text NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `total` float NOT NULL,
  `shipping` float NOT NULL,
  `payment_status` tinyint(4) NOT NULL DEFAULT 0,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cod',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_status_id`, `user_id`, `name`, `email`, `address1`, `address2`, `city`, `state`, `phone`, `total`, `shipping`, `payment_status`, `payment_method`, `created_at`) VALUES
(1, 5, 1, 'Ali', 'ali@mail', 'My Address 1', 'My Address 2', 'Sargodha', 'Punjab', '123456789', 2600, 200, 1, 'cod', '2024-03-01 11:31:40'),
(2, 1, 1, 'Raza', 'raza@mail', 'ADDRESS LINE 1', 'ADDRESS LINE 2', 'CITY', 'STATE', '34567890', 2500, 200, 1, 'cod', '2024-03-01 11:34:47'),
(3, 4, 1, 'aaaa', 'cccccc@ccccc', 'ccccccccc', 'ccccccccccccc', 'ccccccccccccc', 'cccccccccccc', '234567890', 1200, 200, 1, 'cod', '2024-03-12 10:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `orders_details`
--

CREATE TABLE `orders_details` (
  `id` bigint(20) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders_details`
--

INSERT INTO `orders_details` (`id`, `order_id`, `product_id`, `qty`, `price`, `created_at`) VALUES
(1, 1, 2, 4, 500, '2024-03-01 11:31:40'),
(2, 1, 1, 2, 300, '2024-03-01 11:31:40'),
(3, 2, 2, 5, 500, '2024-03-01 11:34:47'),
(4, 3, 1, 4, 300, '2024-03-12 10:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `orders_status`
--

CREATE TABLE `orders_status` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders_status`
--

INSERT INTO `orders_status` (`id`, `title`, `status`, `created_at`) VALUES
(1, 'Pending', 1, '2024-02-12 09:17:40'),
(2, 'Processed', 1, '2024-02-12 09:17:40'),
(3, 'Shipping', 1, '2024-02-12 09:17:40'),
(4, 'Completed', 1, '2024-02-12 09:17:40'),
(5, 'Cancelled', 1, '2024-02-12 09:17:40');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) NOT NULL,
  `category_id` int(11) NOT NULL DEFAULT 0,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `qty` int(11) NOT NULL,
  `mrp` float NOT NULL,
  `price` float NOT NULL,
  `short_description` text NOT NULL,
  `long_description` text NOT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `title`, `image`, `qty`, `mrp`, `price`, `short_description`, `long_description`, `rating`, `status`, `created_at`) VALUES
(1, 10, 'Product 2', '1708506586-12 Feb 2024 Post.jpg', 0, 450, 300, 'Product 2 Short', 'Product 2 Desc', 1, 1, '2024-02-21 09:09:46'),
(2, 10, 'Product 1', '1708506903-12 Feb 2024 Web.jpg', 20, 700, 500, 'aaaa aaa aaaa', 'aaa a aa aaa a aaa a', 1, 1, '2024-02-21 09:15:03');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL DEFAULT 0,
  `title` varchar(255) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `review` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `title`, `rating`, `review`, `image`, `date`, `status`, `created_at`) VALUES
(1, 2, 'Ali', 3, 'Best Product', '1708512436-12 Feb 2024 Web.jpg', '2024-02-29', 1, '2024-02-21 10:47:16');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `tagline` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `btn_title` varchar(255) NOT NULL,
  `btn_link` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `tagline`, `image`, `btn_title`, `btn_link`, `status`, `created_at`) VALUES
(1, 'title', 'this is tagline', '1708514805-12 Feb 2024 Web.jpg', 'button title', 'http://localhost/general-store/admin/manage-sliders', 1, '2024-02-21 11:26:45'),
(2, 'title2', 'tagline', '1708593510-Vantage Droid Pvt. Ltd..jpg', 'button Title', 'http://localhost/general-store/admin/manage-sliders', 1, '2024-02-22 09:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `status`, `created_at`) VALUES
(1, 'user', 'user@mail.com', '$2y$10$ffTGM0FCbxxyG9.BsRjwH.gtzCYiUS1AngwbHOEdWGXYGyGkq2uCW', 1, '2024-02-21 11:36:13'),
(2, 'ali', 'ali@mail.com', '$2y$10$PMOS20vnIfz.Aff7o7BbG.minw9R250EBkOn0FO/2uvIFl89Y3Hvm', 1, '2024-02-24 08:31:31');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(1, 1, 2, '2024-02-24 09:06:04'),
(2, 1, 2, '2024-02-28 20:53:33'),
(3, 1, 2, '2024-02-28 20:53:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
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
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_details`
--
ALTER TABLE `orders_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders_status`
--
ALTER TABLE `orders_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders_details`
--
ALTER TABLE `orders_details`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders_status`
--
ALTER TABLE `orders_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
