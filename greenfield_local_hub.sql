-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2026 at 03:26 PM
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
-- Database: `greenfield_local_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `created_at`) VALUES
(42, 2, 0.00, '2026-04-20 13:07:37'),
(43, 2, 0.00, '2026-04-20 13:10:43'),
(44, 2, 0.00, '2026-04-20 13:13:58'),
(45, 2, 0.00, '2026-04-20 13:14:26');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(26, 42, 1, 1, 2.50),
(27, 43, 1, 2, 2.50),
(28, 43, 3, 1, 5.00),
(29, 44, 1, 3, 2.50),
(30, 44, 2, 1, 2.50),
(31, 44, 21, 1, 1.69),
(32, 45, 1, 2, 2.50);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `product_desc` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `price`, `quantity`, `product_desc`) VALUES
(1, 'Organic Apples', 2.50, 91, 'Freshly picked apples grown from healthy apple trees.'),
(2, 'Farm Fresh Eggs', 2.50, 98, 'Free-range eggs from our happy hens.'),
(3, 'Homemade Jam', 5.00, 98, 'Delicious jam made from seasonal fruits.'),
(4, 'Home Grown Cod', 38.00, 99, 'The water is toxic, so we grow our own cods in our labs and use them (ours are higher in protein and omega-3).'),
(5, 'Artisan Bread', 4.00, 99, 'Freshly baked artisan bread, perfect for any meal.'),
(6, 'Raw Honey', 11.99, 99, 'Raw, unfiltered, pure honey straight from the bees.'),
(7, 'Raw Milk', 1.00, 99, 'Unpasteurised, raw milk, no preservatives.'),
(8, 'Grass Fed Beef', 5.99, 99, 'Cow beef cleanly cut from grass fed, healthy cows.'),
(9, 'Organic Chicken', 4.99, 99, 'Organic chicken carefully carved from our happy hens.'),
(10, 'Organic Pears', 3.00, 99, 'Freshly picked from our strong pear trees.'),
(11, 'Organic Potatoes', 1.99, 99, 'Straight from the ground no playing around'),
(12, 'Fresh Organic Kale', 1.50, 99, 'Super fresh and organically farmed kale.'),
(13, 'Organic Hand-Crafted Spell-Binded Soul-Tying Cut Chips', 100.00, 98, 'Better than your local chippy.'),
(14, 'Organic Strawberries', 5.50, 99, 'Super sweet and juicy, the perfect ripeness.'),
(15, 'Organic Courgettes', 0.75, 99, 'No imperfections, grown perfectly the way nature wanted them too.'),
(16, 'Organic Carrots', 0.39, 99, 'Long, hard and crunchy, just they way they should be.'),
(17, 'Organic Mature Cheddar Cheese', 2.89, 99, 'Not being cheesy, but this is the best cheese you\'ll find.'),
(18, 'Organic Beetroot', 2.19, 99, 'Bursting with juice and fieriness.'),
(19, 'Organic Raspberries', 5.15, 99, 'Bundles of antioxidants ready to enter your body.'),
(20, 'Steroid Filled Sugar Free Digestives', 67.00, 99, '2 and a half of these a day and you\'ll look like GymSkin.'),
(21, 'Organic Sweet Potatoes', 1.69, 98, 'Perfectly grown, straight from the ground and big enough to feed the family');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `postcode` varchar(255) NOT NULL,
  `loyalty` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `username`, `password`, `first_name`, `surname`, `phone`, `email`, `address`, `postcode`, `loyalty`) VALUES
(1, 'admin', 'admin', '$2y$10$.DKY1xwCfnTBD0Toi0KbRuFTB4D7M5iOqpevnqhdgHw8Ztc0dgLHC', '', '', '', NULL, '', '', 0),
(2, 'customer', 'test', '$2y$10$A.fmAh20G3rLNwRS7Z1LhuuqPR5.n.PJD1hT5L1fErI/bMFVKheZa', 'Test', 'Guy', '07000000000', 'test@gmail.com', 'ur mums gaf', 'woioi', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
