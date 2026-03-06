-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 24, 2024 at 08:09 PM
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
-- Database: `honeybyte`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `price` varchar(200) NOT NULL,
  `image` text NOT NULL,
  `quantity` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orderr`
--

CREATE TABLE `orderr` (
  `id` int(111) NOT NULL,
  `Fname` varchar(45) NOT NULL,
  `Lname` varchar(45) NOT NULL,
  `phoneNum` int(10) NOT NULL,
  `email` varchar(45) NOT NULL,
  `card_num` varchar(19) NOT NULL,
  `exp_year` varchar(10) NOT NULL,
  `exp_month` varchar(10) NOT NULL,
  `cvv` varchar(10) NOT NULL,
  `city` varchar(45) NOT NULL,
  `state` varchar(45) NOT NULL,
  `address` text NOT NULL,
  `zip_code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderr`
--

INSERT INTO `orderr` (`id`, `Fname`, `Lname`, `phoneNum`, `email`, `card_num`, `exp_year`, `exp_month`, `cvv`, `city`, `state`, `address`, `zip_code`) VALUES
(0, 'shahad', 'khraisheh', 398974, 'shahdkhraisheh@gmail.com', '4839983', '34', '05', '777', 'amman', 'jordan', 'hfjjhgjh', '8888');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `type` varchar(11) NOT NULL,
  `brandName` varchar(11) NOT NULL,
  `details` text NOT NULL,
  `img` text NOT NULL,
  `price` varchar(50) NOT NULL,
  `qty` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `type`, `brandName`, `details`, `img`, `price`, `qty`) VALUES
(1, 'laptop', 'dell', 'Inspiron 16 2-in-1 Laptop', 'pc4.jpeg', '999', 0),
(2, 'laptop', 'dell', 'Latitude 5330', 'dell3.jpeg', '1000', 0),
(3, 'laptop', 'dell', 'XPS 15 laptop', 'dell4.jpeg', '799', 0),
(4, 'laptop', 'dell', 'Inspiron 16', 'https://i.dell.com/is/image/DellContent/content/dam/ss2/product-images/dell-client-products/notebooks/xps-notebooks/xps-17-9720/media-gallery/notebook-xps-17-9720-silver-gallery-4.psd?fmt=pjpg&pscan=auto&scl=1&wid=3484&hei=2054&qlt=100,1&resMode=sharp2&size=3484,2054&chrss=full&imwidth=5000', '899', 0),
(5, 'laptop', 'lenovo', 'ThinkPad X1 Carbon Gen 11 (14, Intel)', 'https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8MjQ1NzE1fGltYWdlL3BuZ3xoOGMvaDRmLzE2OTM2MTU2MzMyMDYyLnBuZ3w3NGZlYzZhZDgxZTUwNjQ0MGFkYjg3YTIwOTFiOGM3NmY3MGQ1MGI0OTMzYTFlMGUwOGU0OWI2MmRjZDZjYjQ2', '599', 0),
(6, 'laptop', 'lenovo', 'Yoga C740 (14)', 'lo1.jpeg', '1399', 0),
(7, 'laptop', 'lenovo', 'ThinkPad L13 Gen 4 (13, AMD)', 'lo7.jpeg', '999', 0),
(8, 'laptop', 'lenovo', 'Lenovo V14 Gen 4 (14, AMD)', 'lo8.jpeg', '599', 0),
(9, 'laptop', 'HP', 'HP 15-Dy2091wm,15.6 HD, 11th Generation Intel(R) Core( TM) I3-1115G4', 'hp1.webp', '299', 0),
(10, 'laptop', 'HP', 'HP Elitebook I7-7th Generation X360 1030 G2 Convertible', 'hp2.jpg', '500', 0),
(11, 'laptop', 'HP', 'Laptop 15-dw3140ne', 'hp4.jpg', '399', 0),
(12, 'laptop', 'HP', 'PAVILION X360 14-Inch 2-In-1 Touch LAPTOP', 'hp3.webp', '799', 0),
(13, 'headphones', 'HyperX', 'HyperX Cloud II Gaming Headset', 'hd1.webp', '79', 0),
(14, 'headphones', 'JBL', 'Tune 510BT Wireless On-Ear Headphones', 'hd2.webp', '59', 0),
(15, 'headphones', 'Apple', 'AirPods Pro (2nd generation)', 'hd3.webp', '240', 0),
(16, 'headphones', 'BENGOO', ' BENGOO G9000 Stereo Gaming Headset', 'hd4.jpg', '22', 0),
(17, 'mouse', 'BENGOO', 'BENGOO Gaming Mouse Wired', 'mouse.jpeg', '70', 0),
(18, 'mouse', ' Razer ', ' Razer Basilisk V3 Pro', 'mouse1.jpeg', '170', 0),
(19, 'mouse', ' AAJO', ' AAJO Wireless Gaming Mouse', 'mouse2.jpeg', '19', 0),
(20, 'mouse', 'Ninja ', 'Ninja Air58', 'mouse3.jpeg', '50', 0),
(21, 'keyboard', 'Razer ', 'Razer Huntsman Mini 60 Percent Optical Purple Switches Wired Gaming Keyboard ', 'key1.jpeg', '100', 0),
(22, 'keyboard', 'HyperX', ' Alloy Core RGB  Gaming Keyboard', 'key2.jpeg', '140', 0),
(23, 'keyboard', 'Thermaltake', ' Level 20 GT RGB Cherry MX Silver gaming keyboard', 'key3.jpg', '99', 0),
(24, 'keyboard', 'HyperX', 'Alloy Origins - Naruto Edition - Mechanical Gaming Keyboard', 'key4.webp', '110', 0),
(25, 'pc', 'skytech', ' Skytech Prism II Gaming PC Desktop', 'pc5.jpg', '3999', 0),
(26, 'pc', 'skytech', 'Skytech Azure Gaming PC Desktop', 'pc6.jpg', '1799', 0),
(27, 'pc', 'skytech', 'Skytech Chronos Gaming PC Desktop', 'pc7.jpg', '1600', 0),
(28, 'pc', 'skytech', 'Skytech Shadow Gaming PC Desktop', 'pc8.jpg', '1299', 0),
(29, 'pc', 'dell', 'Vostro 3910 Tower Business Desktop', 'pc9.jpg', '399', 0),
(30, 'pc', 'dell', 'Inspiron ', 'pc10.jpeg', '599', 0),
(31, 'pc', 'dell', 'Inspiron Small Desktop ', 'pc11.jpeg', '799', 0),
(32, 'pc', 'lenovo', 'Legion Tower 5i Gen 7 (Intel)', 'https://www.lenovo.com/medias/?context=bWFzdGVyfHJvb3R8NzQ2MDE2fGltYWdlL3BuZ3xoMGQvaDRjLzEzNDYyOTgyMDk4OTc0LnBuZ3xhYWI0NDQyMTMzYTA5YzZiNTQ0Yzk0ZGRjMWNkOWM2NDMzZjcwYTRjZDE3YmQ5Mzk1MTI3Mzg1ZjQzNDJkZmRh', '799', 0),
(33, 'pc', 'lenovo', 'Legion Y520 Tower', 'pcl.jpeg', '1699', 0),
(34, 'pc', 'lenovo', 'IdeaCentre 3 (AMD)', 'pcl2.webp', '699', 0),
(35, 'pc', 'lenovo', ' v50T Tower 11QE003QAX', 'pcl3.jpg', '453', 0),
(36, 'pc', 'dell', 'OptiPlex 7000 Tower', 'pc3.jpeg', '699', 0);

-- --------------------------------------------------------

--
-- Table structure for table `useri_info`
--

CREATE TABLE `useri_info` (
  `user_name` varchar(45) NOT NULL,
  `user_id` int(10) NOT NULL,
  `user_email` int(45) NOT NULL,
  `user_pass` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `useri_info`
--

INSERT INTO `useri_info` (`user_name`, `user_id`, `user_email`, `user_pass`) VALUES
('shahadkh96', 1, 0, 0),
('admin', 2, 0, 1234),
('shahadadnan', 3, 0, 1234),
('shahadadnan', 4, 0, 1234),
('shahadadnan', 5, 0, 12345),
('shahadadnan', 6, 0, 123456),
('shahadadnan', 7, 0, 1),
('shahadadnan', 8, 0, 333),
('shahadadnan', 9, 0, 1234),
('shahadadnan', 10, 0, 12),
('shahadadnan', 11, 0, 1234);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `useri_info`
--
ALTER TABLE `useri_info`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `useri_info`
--
ALTER TABLE `useri_info`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
