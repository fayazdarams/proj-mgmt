-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2021 at 05:08 AM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `alias` varchar(255) NOT NULL,
  `printName` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `whatsapp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `fax` varchar(255) NOT NULL,
  `aadhaar` varchar(255) NOT NULL,
  `type` int(255) NOT NULL,
  `opBalanceCr` int(255) NOT NULL,
  `opBalanceDr` int(255) NOT NULL,
  `gst` int(255) NOT NULL,
  `tin` int(255) NOT NULL,
  `pan` int(255) NOT NULL,
  `ward` int(255) NOT NULL,
  `cst` int(255) NOT NULL,
  `ist` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `name`, `alias`, `printName`, `address`, `mobile`, `whatsapp`, `email`, `fax`, `aadhaar`, `type`, `opBalanceCr`, `opBalanceDr`, `gst`, `tin`, `pan`, `ward`, `cst`, `ist`) VALUES
(3, 'Nadem', 'Nit', 'Nadem', 'S K Colony Lazibal', '', '', 'nadeemulhaqmir@gmail.com', '', '', 6, 0, 0, 0, 0, 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account_types`
--

INSERT INTO `account_types` (`id`, `description`) VALUES
(6, 'SALE'),
(7, 'PURCHASE');

-- --------------------------------------------------------

--
-- Table structure for table `auth`
--

CREATE TABLE `auth` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullName` varchar(255) NOT NULL,
  `role` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `auth`
--

INSERT INTO `auth` (`id`, `username`, `password`, `fullName`, `role`) VALUES
(1, 'admin', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'Admin', 0);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `alias` varchar(255) DEFAULT NULL,
  `printName` varchar(255) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `unitId` int(65) NOT NULL,
  `openingStockQuantity` int(65) DEFAULT NULL,
  `openingStockValue` decimal(65,0) DEFAULT NULL,
  `salesPrice` decimal(65,0) DEFAULT NULL,
  `purchasePrice` decimal(65,0) DEFAULT NULL,
  `mrp` decimal(65,0) DEFAULT NULL,
  `minSalesprice` decimal(65,0) DEFAULT NULL,
  `selfValuePrice` decimal(65,0) DEFAULT NULL,
  `minStockLevel` int(65) DEFAULT NULL,
  `minReorderLevel` int(65) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `alias`, `printName`, `description`, `unitId`, `openingStockQuantity`, `openingStockValue`, `salesPrice`, `purchasePrice`, `mrp`, `minSalesprice`, `selfValuePrice`, `minStockLevel`, `minReorderLevel`) VALUES
(2, 'Oppo', 'Op', '', '', 1, 0, '0', '0', '0', '0', '0', '0', 0, 0),
(3, 'Samsung20', 'S-20', '', '', 1, 0, '0', '0', '0', '0', '0', '0', 0, 0),
(79, 'mosin', '', 'mosin', '', 1, 9, '10', '11', '12', '13', '14', '15', 0, 0),
(84, 'Or', 'cs', 'Or', '', 2, 0, '0', '1', '1', '1', '1', '1', 0, 0),
(100, 'HTC', 'dd', 'HTC', '', 4, 0, '0', '0', '0', '0', '0', '0', 0, 0),
(101, 'nam', 'kjhk', 'nam', '', 4, 0, '0', '0', '0', '0', '0', '0', 0, 0),
(102, 'same', 'jh', 'same', '', 4, 0, '0', '0', '0', '0', '0', '0', 0, 0),
(103, 'snail', 'jh', 'snail', '', 4, 0, '0', '0', '0', '0', '0', '0', 0, 0),
(104, 'sony', 'njh', 'sony', '', 4, 0, '0', '0', '0', '0', '0', '0', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `item_promotion`
--

CREATE TABLE `item_promotion` (
  `PROMO_ID` int(11) UNSIGNED NOT NULL,
  `DESCRIPTION` varchar(255) NOT NULL,
  `ITEM_ID` int(255) NOT NULL,
  `THRESH_QUANTITY` int(11) UNSIGNED NOT NULL DEFAULT 1,
  `FIXED_DISCOUNT` int(11) NOT NULL DEFAULT 0,
  `PERCENT_DISCOUNT` int(11) NOT NULL DEFAULT 0,
  `BONUSCARD_REQ` tinyint(1) NOT NULL DEFAULT 0,
  `COUPONCODE` int(10) UNSIGNED DEFAULT NULL,
  `VALID_FROM` date NOT NULL,
  `VALID_TO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item_promotion`
--

INSERT INTO `item_promotion` (`PROMO_ID`, `DESCRIPTION`, `ITEM_ID`, `THRESH_QUANTITY`, `FIXED_DISCOUNT`, `PERCENT_DISCOUNT`, `BONUSCARD_REQ`, `COUPONCODE`, `VALID_FROM`, `VALID_TO`) VALUES
(3, 'Nttts', 103, 1, 0, 0, 0, 0, '2021-07-24', '2021-07-27'),
(4, 'mkkk', 101, 1, 12, 0, 0, 0, '2021-07-24', '0000-00-00'),
(7, 'G 10', 3, 1, 10, 0, 0, 0, '2021-07-24', '2021-07-31');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(2) NOT NULL,
  `unit` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `unit`) VALUES
(4, 'Dozen'),
(2, 'KGs'),
(5, 'Ltr'),
(1, 'PCs'),
(3, 'Strips');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type` (`type`);

--
-- Indexes for table `account_types`
--
ALTER TABLE `account_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `auth`
--
ALTER TABLE `auth`
  ADD PRIMARY KEY (`id`,`username`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `unitId` (`unitId`);

--
-- Indexes for table `item_promotion`
--
ALTER TABLE `item_promotion`
  ADD PRIMARY KEY (`PROMO_ID`),
  ADD UNIQUE KEY `ITEM_ID` (`ITEM_ID`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit` (`unit`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `item_promotion`
--
ALTER TABLE `item_promotion`
  MODIFY `PROMO_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10000;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`type`) REFERENCES `account_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`unitId`) REFERENCES `units` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `item_promotion`
--
ALTER TABLE `item_promotion`
  ADD CONSTRAINT `item_promotion_ibfk_1` FOREIGN KEY (`ITEM_ID`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
