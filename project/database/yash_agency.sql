-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Apr 04, 2024 at 08:38 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yash_agency`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `username`, `password`) VALUES
(1, 'admin', 'admin@');

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `bno` int(100) NOT NULL,
  `uid` int(100) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pquantity` varchar(100) NOT NULL,
  `pprice` int(100) NOT NULL,
  `tprice` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill`
--

INSERT INTO `bill` (`bno`, `uid`, `pname`, `pquantity`, `pprice`, `tprice`) VALUES
(1, 2, 'Lamp', '1', 170, 170),
(2, 1, 'containers', '2', 80, 160);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `c_id` int(100) NOT NULL,
  `uid` int(100) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pprice` int(100) NOT NULL,
  `pquantity` int(100) NOT NULL,
  `tprice` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`c_id`, `uid`, `pname`, `pprice`, `pquantity`, `tprice`) VALUES
(60, 2, 'Lamp', 170, 1, 170);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `f_id` int(100) NOT NULL,
  `uid` int(100) NOT NULL,
  `message` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`f_id`, `uid`, `message`) VALUES
(1, 1, 'the product and services are very nice'),
(2, 1, 'very nice app'),
(6, 2, 'nice website');

-- --------------------------------------------------------

--
-- Table structure for table `orderss`
--

CREATE TABLE `orderss` (
  `oid` int(100) NOT NULL,
  `uid` int(100) NOT NULL,
  `date` date NOT NULL,
  `total_amount` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderss`
--

INSERT INTO `orderss` (`oid`, `uid`, `date`, `total_amount`) VALUES
(1, 1, '2024-03-02', 1000);

-- --------------------------------------------------------

--
-- Table structure for table `product_list`
--

CREATE TABLE `product_list` (
  `pid` int(100) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pprice` varchar(100) NOT NULL,
  `pimage` varchar(100) NOT NULL,
  `pdescription` varchar(100) NOT NULL,
  `pcatogery` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_list`
--

INSERT INTO `product_list` (`pid`, `pname`, `pprice`, `pimage`, `pdescription`, `pcatogery`) VALUES
(10, 'Acid', '80', 'uploadimg/acid.jpg', 'to remove mineral deposits, rust stains, and hard water deposits.', 'CleaningProduct'),
(15, 'Broom', '100', 'uploadimg/broom.jpg', ' cleaning floors and ceilings, sweeping up dirt and debris', 'CleaningProduct'),
(16, 'Brushes', '60', 'uploadimg/brushes.jpg', 'remove the dirt and debris found on floors with the help of a dust pan.', 'CleaningProduct'),
(19, 'Bucket', '150', 'uploadimg/bucket.jpg', 'Household and garden buckets used for carrying liquids and granular products', 'CleaningProduct'),
(20, 'Mob', '170', 'uploadimg/cleaningMob.jpg', ' remove large spills, dirt, and grime.', 'CleaningProduct'),
(21, 'Cleaner', '70', 'uploadimg/floorcleaner.jpg', ' remove stains, dirt, litter and obstructions.', 'CleaningProduct'),
(22, 'Freshner', '80', 'uploadimg/Freshner.jpg', 'mask other odors or to introduce a specific odor.', 'CleaningProduct'),
(23, 'Mug', '50', 'uploadimg/mug.jpg', '', 'CleaningProduct'),
(24, 'Napkin', '40', 'uploadimg/napkin.jfif', 'multiple use', 'CleaningProduct'),
(25, 'Candles', '60', 'uploadimg/candles.jpg', 'For candle light dinner', 'Gift'),
(26, 'Clock', '100', 'uploadimg/clock.jpg', 'Time is money', 'Gift'),
(27, 'Dream catcher', '100', 'uploadimg/dreamcatcher.jpg', 'filter out negative energy and capture positive ones.', 'Gift'),
(28, 'Frame', '80', 'uploadimg/frame.png', 'For wall decor', 'Gift'),
(29, 'Lamp', '170', 'uploadimg/lamps.jpg', ' general illumination in homes, offices, and public spaces', 'Gift'),
(30, 'Mirror', '80', 'uploadimg/mirror.jpg', 'Multiple Uses', 'Gift'),
(32, 'showpiece', '150', 'uploadimg/showpiece.jpg', ' decorative objects ', 'Gift'),
(33, 'Statues', '170', 'uploadimg/statues.jfif', 'idols and many more', 'Gift'),
(34, 'Parcel Container', '60', 'uploadimg/container.jpg', 'to store, ship, and protect products ', 'Hotel'),
(35, 'Dishes', '100', 'uploadimg/dishes.jpg', 'use and throw products', 'Hotel'),
(36, 'Tissues', '60', 'uploadimg/tissuepaper.jpg', 'hygiene purposes', 'Hotel'),
(39, 'Bottle', '60', 'uploadimg/bottle.jpg', 'purpose of transporting a drink while travelling', 'Household'),
(40, 'Keyholder', '80', 'uploadimg/keyholder.jpg', 'for holding multiple keys', 'Household'),
(41, 'Tub', '170', 'uploadimg/Tub.jpg', 'For Storage', 'Household'),
(43, 'Car', '140', 'uploadimg/car.jpg', 'Remote controls', 'Toys'),
(44, 'containers', '80', 'uploadimg/glory.jpg', 'Air tight container', 'Home'),
(45, 'Tupperware', '80', 'uploadimg/tiffin.jpg', 'Unbreakable', 'Home'),
(46, 'Foil Container', '60', 'uploadimg/dfdd.jpeg', 'storing the food for parcels', 'Home'),
(48, 'helicopter', '170', 'uploadimg/helicopter.jpg', 'Remote operator', 'Toys'),
(49, 'Jcb', '170', 'uploadimg/jcbb.jpg', 'Unbreakable', 'Toys'),
(50, 'Cycle', '1000', 'uploadimg/girl-child-plastic-bicycle.jpg', 'kids bycycle', 'Toys'),
(51, 'Cactus', '300', 'uploadimg/51kFlytvjAL.jpg', 'Musical Cactus', 'Toys'),
(53, 'Toy horse', '500', 'uploadimg/download (4).jpeg', 'playful horse', 'Toys'),
(55, 'aluminium foil', '450', 'uploadimg/382278365_max.jpg', 'For Storing food', 'Hotel'),
(56, 'Napkeen', '250', 'uploadimg/71iN80q+3zL.jpg', 'For drying and kitchen purpose', 'Hotel'),
(58, 'toothpic', '100', 'uploadimg/images.jpeg', 'Mouth cleaning purpose', 'Hotel'),
(59, 'soapcase', '100', 'uploadimg/images (1).jpeg', 'For preserver soap from water', 'Household'),
(61, 'Tap filter', '80', 'uploadimg/61SbZRq33OL._SL1500_.jpg', 'Filtering water', 'Household'),
(62, 'steelstand', '90', 'uploadimg/images (2).jpeg', 'for hot pots', 'Household');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(100) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `number` varchar(10) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `email`, `address`, `number`, `password`) VALUES
(1, 'Yash ghadling', 'yashghadling21@gmail.com', 'phaltan', '9874563210', 'yash@'),
(2, 'Siddhant tagare', 'siddhanttagare@gmail.com', 'baramati', '7412589630', 'sid@');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`bno`),
  ADD KEY `uid` (`uid`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`c_id`),
  ADD KEY `cart_ibfk_1` (`uid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`f_id`),
  ADD KEY `uid` (`uid`);

--
-- Indexes for table `orderss`
--
ALTER TABLE `orderss`
  ADD PRIMARY KEY (`oid`),
  ADD KEY `uid` (`uid`);

--
-- Indexes for table `product_list`
--
ALTER TABLE `product_list`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `bno` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `c_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `f_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orderss`
--
ALTER TABLE `orderss`
  MODIFY `oid` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_list`
--
ALTER TABLE `product_list`
  MODIFY `pid` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bill`
--
ALTER TABLE `bill`
  ADD CONSTRAINT `bill_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`user_id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `orderss`
--
ALTER TABLE `orderss`
  ADD CONSTRAINT `orderss_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
