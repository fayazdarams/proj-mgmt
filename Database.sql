-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 24, 2021 at 01:57 PM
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
-- Stand-in structure for view `artakt`
-- (See below for the actual view)
--
CREATE TABLE `artakt` (
`PROMO_ID` int(11) unsigned
,`DESCRIPTION` varchar(255)
,`ITEM_ID` int(11) unsigned
,`THRESH_QUANTITY` int(11) unsigned
,`FIXED_DISCOUNT` int(11)
,`PERCENT_DISCOUNT` int(11)
,`BONUSCARD_REQ` tinyint(1)
,`CLUB_CODE` int(10) unsigned
,`VALID_FROM` date
,`VALID_TO` date
);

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
-- Table structure for table `club_registration`
--

CREATE TABLE `club_registration` (
  `BONUSCARD_NUMBER` int(11) UNSIGNED NOT NULL,
  `CLUB_CODE` varchar(2) NOT NULL,
  `VALID_FROM` date NOT NULL,
  `VALID_TO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `group_articles`
--

CREATE TABLE `group_articles` (
  `GROUP_ID` int(11) UNSIGNED NOT NULL,
  `ITEM_ID` int(11) UNSIGNED NOT NULL,
  `THRESH_QUANTITY` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `PERCENT_DISCOUNT` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `CLUB_CODE` int(11) DEFAULT NULL,
  `VALID_FROM` date NOT NULL,
  `VALID_TO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `group_promotion`
--

CREATE TABLE `group_promotion` (
  `PROMO_ID` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `DESCRIPTION` varchar(255) NOT NULL,
  `GROUP_ID` int(11) UNSIGNED NOT NULL,
  `BONUSCARD_REQ` tinyint(1) NOT NULL DEFAULT 0,
  `CLUB_CODE` varchar(2) DEFAULT NULL,
  `VALID_FROM` date NOT NULL,
  `VALID_TO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) UNSIGNED NOT NULL,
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
(84, 'Nadeem', 'cs', 'Nadeem', '', 2, 0, '0', '1', '1', '1', '1', '1', 0, 0),
(98, '445', 'dfddf', '445', '', 4, 10, '2000', '100', '90', '120', '95', '0', 6, 3);

-- --------------------------------------------------------

--
-- Table structure for table `item_promotion`
--

CREATE TABLE `item_promotion` (
  `PROMO_ID` int(11) UNSIGNED NOT NULL,
  `DESCRIPTION` varchar(255) NOT NULL,
  `ITEM_ID` int(11) UNSIGNED NOT NULL,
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
(6, 'abc', 98, 1, 0, 2, 0, NULL, '0000-00-00', '2021-07-31'),
(7, 'test2', 79, 2, 0, 3, 0, NULL, '0000-00-00', '2021-07-01');

-- --------------------------------------------------------

--
-- Table structure for table `receipt_promotion`
--

CREATE TABLE `receipt_promotion` (
  `PROMO_ID` int(11) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'IDENTIFY PROMOTION UNIQUELY',
  `DESCRIPTION` varchar(255) NOT NULL COMMENT 'PROMOTION NAME',
  `THRESH_AMOUNT` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `FIXED_DISCOUNT` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `PERCENT_DISCOUNT` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `BONUSCARD_REQ` tinyint(1) NOT NULL DEFAULT 0,
  `CLUB_CODE` varchar(2) DEFAULT NULL,
  `VALID_FROM` date NOT NULL,
  `VALID_TO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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

-- --------------------------------------------------------

--
-- Structure for view `artakt`
--
DROP TABLE IF EXISTS `artakt`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `artakt`  AS SELECT `item_promotion`.`PROMO_ID` AS `PROMO_ID`, `item_promotion`.`DESCRIPTION` AS `DESCRIPTION`, `item_promotion`.`ITEM_ID` AS `ITEM_ID`, `item_promotion`.`THRESH_QUANTITY` AS `THRESH_QUANTITY`, `item_promotion`.`FIXED_DISCOUNT` AS `FIXED_DISCOUNT`, `item_promotion`.`PERCENT_DISCOUNT` AS `PERCENT_DISCOUNT`, `item_promotion`.`BONUSCARD_REQ` AS `BONUSCARD_REQ`, `item_promotion`.`COUPONCODE` AS `CLUB_CODE`, `item_promotion`.`VALID_FROM` AS `VALID_FROM`, `item_promotion`.`VALID_TO` AS `VALID_TO` FROM `item_promotion` WHERE curdate() between `item_promotion`.`VALID_FROM` and `item_promotion`.`VALID_TO` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth`
--
ALTER TABLE `auth`
  ADD PRIMARY KEY (`id`,`username`);

--
-- Indexes for table `club_registration`
--
ALTER TABLE `club_registration`
  ADD PRIMARY KEY (`BONUSCARD_NUMBER`,`CLUB_CODE`) USING BTREE;

--
-- Indexes for table `group_articles`
--
ALTER TABLE `group_articles`
  ADD PRIMARY KEY (`GROUP_ID`),
  ADD KEY `item_ID` (`ITEM_ID`);

--
-- Indexes for table `group_promotion`
--
ALTER TABLE `group_promotion`
  ADD PRIMARY KEY (`PROMO_ID`),
  ADD KEY `GROUP_ID` (`GROUP_ID`);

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
  ADD UNIQUE KEY `ITEM_ID_VALID_FROM` (`ITEM_ID`,`VALID_FROM`) USING BTREE,
  ADD KEY `article_promotion_ibfk_2` (`COUPONCODE`);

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
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `group_articles`
--
ALTER TABLE `group_articles`
  MODIFY `GROUP_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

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
-- Constraints for table `group_articles`
--
ALTER TABLE `group_articles`
  ADD CONSTRAINT `group_articles_ibfk_1` FOREIGN KEY (`ITEM_ID`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `group_promotion`
--
ALTER TABLE `group_promotion`
  ADD CONSTRAINT `group_promotion_ibfk_1` FOREIGN KEY (`GROUP_ID`) REFERENCES `group_articles` (`GROUP_ID`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`unitId`) REFERENCES `units` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `item_promotion`
--
ALTER TABLE `item_promotion`
  ADD CONSTRAINT `item_promotion_ibfk_1` FOREIGN KEY (`ITEM_ID`) REFERENCES `items` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
