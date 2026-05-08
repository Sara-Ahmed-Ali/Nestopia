-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2025 at 11:29 AM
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
-- Database: `nestopia`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_ID` int(255) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `pwd` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Admin_ID`, `Name`, `Email`, `pwd`) VALUES
(1, 'Sara Ahmed', 'sara-ahmed@gmail.com', '$2y$10$Ct0ldEVANsWK9b2K0iSPw.UgH0N2oQel6OQz5EZy5yN0ahqf7QqP.');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `img`) VALUES
(1, 'Sofas', '13.avif'),
(2, 'Tables&Chairs', '14.avif'),
(3, 'Beds', '15.avif'),
(4, 'Kids', '16.webp'),
(8, 'Office', '23.avif');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `replied` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `user_id`, `replied`) VALUES
(1, 'Sara Ahmed', 'sara@gmail.com', 'this a comment', 1, 0),
(2, 'Mohamed Ahmed', 'mohamed@gmail.com', 'this is a comment', 4, 0),
(3, 'Ahmed Ali', 'ahmed@gmail.com', 'this is a comment', 2, 0),
(4, 'Fatma Abd El Aziz', 'fatma@gmail.com', 'this is a comment', 3, 0),
(5, 'Sara-Ahmed', 'sa0570040@gmail.com', 'This is a Comment', 6, 1),
(6, 'Sara-Ahmed', 'sa0570040@gmail.com', 'this is a message', 6, 1),
(7, 'sds', 'sa0570040@gmail.com', 'dssss', 6, 0),
(8, 'Sara-Ahmed', 'sa0570040@gmail.com', 'this is a message', 6, 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','credit card') NOT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_name`, `email`, `phone`, `shipping_address`, `total_amount`, `payment_method`, `payment_status`, `created_at`) VALUES
(1, 'Ahmed Ali', 'ahmed@gmail.com', '01248975392', '13 Maadi Street, Cairo, Egypt', 189290.00, 'cash', 'paid', '2025-08-22 09:01:06'),
(2, 'Fatma Abd El Aziz', 'fatma@gmail.com', '01174903562', '12 Helwan Street, Cairo, Egypt', 75970.00, 'credit card', 'paid', '2025-08-22 09:02:22'),
(3, 'Sara Ahmed', 'sara34@gmail.com', '01198759384', '12 Helwan Street, Cairo, Egypt', 89290.00, 'cash', 'paid', '2025-08-22 17:04:08'),
(4, 'Mohamed Ahmed', 'mohamed@gmail.com', '01574808563', '3 Helwan Street, Cairo, Egypt', 86970.00, 'cash', 'paid', '2025-08-22 17:16:55'),
(5, 'Sara Ahmed Ali', 'saraahmed@gmail.com', '01248975392', '13 Maadi Street, Cairo, Egypt', 36000.00, 'credit card', 'paid', '2025-08-22 17:24:58'),
(6, 'Mona Alaa', 'mona@hotmail.com', '01248975392', '3 Helwan Street, Cairo, Egypt', 1000.00, 'cash', 'paid', '2025-08-22 18:06:23'),
(7, 'Sara Ahmed', 'sara-ahmed@gmail.com', '01248975392', '12 Helwan Street, Cairo, Egypt', 80000.00, 'cash', 'paid', '2025-08-24 20:08:33'),
(8, 'Sara Ahmed', 'sara-ahmed@gmail.com', '01248975392', '12 Helwan Street, Cairo, Egypt', 124490.00, 'cash', 'pending', '2025-08-27 06:02:45'),
(9, 'Sara Ahmed', 'sa0570040@gmail.com', '01156423782', '12 Helwan Street, Cairo, Egypt', 13500.00, 'cash', 'pending', '2025-09-12 03:26:04'),
(10, 'Sara Ahmed', 'sa0570040@gmail.com', '01156382536', '12 Helwan Street, Cairo, Egypt', 80000.00, 'cash', 'pending', '2025-09-12 05:30:08');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 1, 'Leather & Coated', 80.00, 1, 80.00),
(2, 1, 'Sofa-bed', 89.29, 1, 89.00),
(3, 1, 'Armchair', 20.00, 1, 20.00),
(4, 2, 'Fabric Sofa', 9.00, 1, 9.00),
(5, 2, 'Dining Sets', 66.97, 1, 66.00),
(6, 3, 'Sofa-bed', 89.29, 1, 89.00),
(7, 4, 'Armchair', 20.00, 1, 20.00),
(8, 4, 'Dining Sets', 66.97, 1, 66.00),
(9, 5, 'Bed with storage', 36.00, 1, 36.00),
(10, 6, 'Kids chair', 1.00, 1, 1.00),
(11, 7, 'Leather & Coated', 80.00, 1, 80.00),
(12, 8, 'Modular sofa', 124.49, 1, 124.00),
(13, 9, 'Office chairs', 13.50, 1, 13.00),
(14, 10, 'Leather & Coated', 80.00, 1, 80.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,3) NOT NULL,
  `image` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category_id`) VALUES
(1, 'Fabric Sofa', '2-seat sofa, Knisa medium blue', 9.000, '17.webp', 1),
(2, 'Leather & Coated', 'Three-seat sofa, Seglora natural', 80.000, '18.avif', 1),
(3, 'Sofa-bed', '3-seat sofa-bed light blue', 89.290, '19.avif', 1),
(4, 'Modular sofa', '7-seat, U-shaped sofa', 124.490, '20.avif', 1),
(5, 'Dining Sets', 'Table and 6 chairs, antique stain', 66.970, '21.avif', 2),
(6, 'Armchair', 'High-back armchair', 20.000, '22.avif', 2),
(7, 'Office chairs', 'Conference chair with castors', 13.500, '23.avif', 2),
(8, 'Living Room Table', 'anthracite marble effect', 12.500, '24.avif', 2),
(9, 'Guest bed', 'Bed frame with corner', 15.000, '27.avif', 3),
(10, 'Bed with storage', 'Ottoman bed, white', 36.000, '25.avif', 3),
(11, 'Bunk bed', 'Bunk bed frame', 21.000, '28.avif', 3),
(12, 'Upholstered bed', 'Upholstered storage bed', 25.000, '26.avif', 3),
(13, 'Kids bed', 'Extendable bed, white', 14.700, '29.avif', 4),
(14, 'Kids chair', 'Kids chair, outdoor-white', 1.000, '30.avif', 4),
(15, 'Kids benches', 'Bench pad, blue/green', 1.000, '31.avif', 4),
(16, 'Study furniture', 'Desk, tiltable', 7.000, '32.avif', 4),
(27, 'مكتب كلاسيكى', 'هذا منتج', 1000.000, '21.avif', 8);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `zip` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `age`, `email`, `password`, `city`, `state`, `zip`, `created_at`) VALUES
(1, 'Sara Ahmed', 22, 'sara@gmail.com', '$2y$10$wf0kPLLid6idJ5KFNSgVjOWetbUOjmziWxjpuUGhWISlDGvybDVo6', 'Cairo', 'Egypt', 'Helwan', '2025-07-22 08:16:59'),
(2, 'Ahmed Ali', 44, 'ahmed@gmail.com', '$2y$10$SCrCghKG8fcsElG06K9U5u9oiGK/lulcilAcVaLNKr.IIUqNA9h.G', 'Cairo', 'Egypt', 'Helwan', '2025-08-22 21:52:49'),
(3, 'Fatma Abd El Aziz', 42, 'fatma@gmail.com', '$2y$10$cvYjLxu6GNgOM4L24ui7iOgU7KLI/ozheOf8bd9Nv6xe/Gcy.uleu', 'Cairo', 'Egypt', 'Helwan', '2025-08-22 21:55:16'),
(4, 'Mohamed Ahmed', 20, 'mohamed@gmail.com', '$2y$10$StHubo8LDX6GPtK7yoMRrOM7iE490P27n/fXTWSu.rqmzJoTqOHSy', 'Cairo', 'Egypt', 'Helwan', '2025-08-22 22:00:11'),
(5, 'Zizo Taha', 15, 'zizo@gmail.com', '$2y$10$p8oO6DbEx8XMQAynz7tDHu2TK5ZieuOSXFqCMpiyIVlPp1LI8ast6', 'Cairo', 'Egypt', 'Helwan', '2025-08-22 22:18:14'),
(6, 'Sara-Ahmed', 22, 'sa0570040@gmail.com', '$2y$10$FYrNcyFZ9KnNdLaDghdYseMf4fNEHDtzOgfjrCBPQ0VRDNDGQ69FC', 'Cairo', 'Egypt', 'Helwan', '2025-09-11 04:48:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_ID`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `unique_username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Admin_ID` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
