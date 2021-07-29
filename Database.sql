-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 29, 2021 at 12:18 PM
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
  `ID` int(11) UNSIGNED NOT NULL,
  `NAME` varchar(255) NOT NULL,
  `PRINTNAME` varchar(255) NOT NULL,
  `ALIAS` varchar(255) DEFAULT NULL,
  `ADDRESS` varchar(255) DEFAULT NULL,
  `MOBILE` double UNSIGNED DEFAULT NULL,
  `WHATSAPP` double UNSIGNED DEFAULT NULL,
  `EMAIL` varchar(50) DEFAULT NULL,
  `FAX` double UNSIGNED DEFAULT NULL,
  `AADHAR` bigint(20) UNSIGNED DEFAULT NULL,
  `TYPE` int(11) UNSIGNED NOT NULL,
  `OPBALANCECR` double UNSIGNED NOT NULL DEFAULT 0,
  `OPBALANCEDR` double UNSIGNED NOT NULL DEFAULT 0,
  `GST` int(15) UNSIGNED DEFAULT NULL,
  `LST` int(11) UNSIGNED DEFAULT NULL,
  `TIN` int(11) UNSIGNED DEFAULT NULL,
  `PAN` varchar(12) DEFAULT NULL,
  `WARD` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`ID`, `NAME`, `PRINTNAME`, `ALIAS`, `ADDRESS`, `MOBILE`, `WHATSAPP`, `EMAIL`, `FAX`, `AADHAR`, `TYPE`, `OPBALANCECR`, `OPBALANCEDR`, `GST`, `LST`, `TIN`, `PAN`, `WARD`) VALUES
(41, '', '', '', '', 0, 0, '', 0, 0, 6, 0, 0, 0, 0, 0, '', ''),
(44, 'Fayaz Dar', 'Fayaz Dar', '', 'anantnag Kashmir', 8899620585, 0, '', 0, 0, 6, 0, 0, 0, 0, 0, '', ''),
(45, 'aaaa', 'aaaa', '', '', 99999999, 99999999, '', 0, 0, 6, 0, 0, 0, 0, 0, '', ''),
(46, 'Aqib', 'Aqib', 'aqq', 'S K Colony Lazibal', 0, 0, '', 0, 0, 6, 0, 0, 0, 0, 0, '', ''),
(47, 'ssss', 'ssss', '', 'K.P Road Anantnag Kashmir', 8197624649, 8197624649, 'fayaz.dar.ams@gmail.com', 0, 0, 6, 0, 0, 0, 0, 0, '', ''),
(49, 'rrr', 'rrr', '', 'K.P Road Anantnag Kashmir', 8197624649, 8197624649, 'fayaz.dar.ams@gmail.com', 0, 0, 6, 0, 0, 0, 0, 0, '', ''),
(50, 'Aqqqq', 'Aqqqq', '', '', 0, 0, '', 0, 0, 6, 99999, 0, 0, 0, 0, '', '');

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `id` int(11) UNSIGNED NOT NULL,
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
-- Stand-in structure for view `artakt`
-- (See below for the actual view)
--
CREATE TABLE `artakt` (
`PROMO_ID` int(11) unsigned
,`DESCRIPTION` varchar(255)
,`ITEMID` int(11) unsigned
,`THRESH_QUANTITY` int(11) unsigned
,`FIXED_DISCOUNT` int(11)
,`PERCENT_DISCOUNT` int(11)
,`BONUSCARD_REQ` tinyint(1)
,`COUPONCODE` int(10) unsigned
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
-- Table structure for table `customers_seq`
--

CREATE TABLE `customers_seq` (
  `next_not_cached_value` bigint(21) NOT NULL,
  `minimum_value` bigint(21) NOT NULL,
  `maximum_value` bigint(21) NOT NULL,
  `start_value` bigint(21) NOT NULL COMMENT 'start value when sequences is created or value if RESTART is used',
  `increment` bigint(21) NOT NULL COMMENT 'increment value',
  `cache_size` bigint(21) UNSIGNED NOT NULL,
  `cycle_option` tinyint(1) UNSIGNED NOT NULL COMMENT '0 if no cycles are allowed, 1 if the sequence should begin a new cycle when maximum_value is passed',
  `cycle_count` bigint(21) NOT NULL COMMENT 'How many cycles have been done'
) ENGINE=InnoDB;

--
-- Dumping data for table `customers_seq`
--

INSERT INTO `customers_seq` (`next_not_cached_value`, `minimum_value`, `maximum_value`, `start_value`, `increment`, `cache_size`, `cycle_option`, `cycle_count`) VALUES
(1000, 1, 9223372036854775806, 1000, 1, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `dar`
--

CREATE TABLE `dar` (
  `next_not_cached_value` bigint(21) NOT NULL,
  `minimum_value` bigint(21) NOT NULL,
  `maximum_value` bigint(21) NOT NULL,
  `start_value` bigint(21) NOT NULL COMMENT 'start value when sequences is created or value if RESTART is used',
  `increment` bigint(21) NOT NULL COMMENT 'increment value',
  `cache_size` bigint(21) UNSIGNED NOT NULL,
  `cycle_option` tinyint(1) UNSIGNED NOT NULL COMMENT '0 if no cycles are allowed, 1 if the sequence should begin a new cycle when maximum_value is passed',
  `cycle_count` bigint(21) NOT NULL COMMENT 'How many cycles have been done'
) ENGINE=InnoDB;

--
-- Dumping data for table `dar`
--

INSERT INTO `dar` (`next_not_cached_value`, `minimum_value`, `maximum_value`, `start_value`, `increment`, `cache_size`, `cycle_option`, `cycle_count`) VALUES
(1, 1, 9223372036854775806, 1, 1, 1000, 0, 0);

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
  `printName` varchar(255) NOT NULL,
  `alias` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `unitId` int(11) UNSIGNED NOT NULL,
  `purchasePrice` decimal(10,2) UNSIGNED NOT NULL,
  `salesPrice` decimal(10,2) UNSIGNED NOT NULL,
  `mrp` decimal(10,2) UNSIGNED DEFAULT NULL,
  `minSalesprice` decimal(10,2) UNSIGNED DEFAULT NULL,
  `selfValuePrice` decimal(10,2) UNSIGNED DEFAULT NULL,
  `openingStockQuantity` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `openingStockValue` decimal(10,2) UNSIGNED NOT NULL,
  `minStockLevel` int(11) UNSIGNED DEFAULT NULL,
  `minReorderLevel` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `printName`, `alias`, `description`, `unitId`, `purchasePrice`, `salesPrice`, `mrp`, `minSalesprice`, `selfValuePrice`, `openingStockQuantity`, `openingStockValue`, `minStockLevel`, `minReorderLevel`) VALUES
(2, 'Oppo', '', 'Op', '', 1, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(3, 'Samsung20', '', 'S-20', '', 1, '0.00', '6789.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(79, 'mosin', 'mosin', '', '', 1, '12.00', '11.00', '13.00', '14.00', '15.00', 9, '10.00', 0, 0),
(84, 'Or', 'Or', 'cs', '', 2, '1.00', '1.00', '1.00', '1.00', '1.00', 0, '0.00', 0, 0),
(100, 'HTC', 'HTC', 'dd', '', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(101, 'nam', 'nam', 'kjhk', '', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(102, 'same', 'same', 'jh', '', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(103, 'snail', 'snail', 'jh', '', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(104, 'sony', 'sony', 'njh', '', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(105, 'art-1', 'art-1', 'art-1', 'art-1', 4, '0.00', '0.00', NULL, NULL, NULL, 10, '0.00', NULL, NULL),
(106, 'sssdsdsd', 'aaa', 'sssdsdsd', 'fdsfdfd', 2, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `item_promotion`
--

CREATE TABLE `item_promotion` (
  `PROMO_ID` int(11) UNSIGNED NOT NULL,
  `DESCRIPTION` varchar(255) NOT NULL,
  `ITEMID` int(11) UNSIGNED NOT NULL,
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

INSERT INTO `item_promotion` (`PROMO_ID`, `DESCRIPTION`, `ITEMID`, `THRESH_QUANTITY`, `FIXED_DISCOUNT`, `PERCENT_DISCOUNT`, `BONUSCARD_REQ`, `COUPONCODE`, `VALID_FROM`, `VALID_TO`) VALUES
(15, 'def', 105, 2, 0, 2, 0, 0, '2021-07-25', '2021-07-31'),
(17, 'HI', 105, 2, 0, 2, 0, 0, '2021-07-25', '2021-07-31'),
(18, 'HO', 105, 2, 0, 2, 0, 0, '2021-07-25', '2021-07-31'),
(20, 'HOL', 105, 2, 0, 2, 0, 0, '2021-07-25', '2021-07-31'),
(22, 'HOP', 105, 2, 0, 2, 0, 0, '2021-07-25', '2021-07-31'),
(23, 'AAAA', 3, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(31, 'abc', 102, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(33, '123', 102, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(38, 'aaaaa', 102, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(39, 'fff', 102, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(42, 'aaa', 102, 1, 0, 0, 1, 0, '2021-07-25', '0000-00-00'),
(44, 'bbbbb', 102, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(45, 'ccccc', 102, 1, 0, 0, 1, 0, '2021-07-25', '0000-00-00'),
(51, 'z', 105, 1, 0, 0, 0, NULL, '0000-00-00', NULL),
(54, 'er', 105, 1, 0, 0, 0, 0, '2021-07-25', '0000-00-00'),
(58, 'Promo123444', 104, 1, 0, 0, 1, 0, '2021-07-26', '0000-00-00'),
(59, 'promosas', 104, 1, 0, 0, 1, 0, '2021-07-26', '0000-00-00'),
(60, '456', 102, 1, 0, 0, 1, NULL, '2021-07-26', NULL),
(62, '789', 102, 1, 0, 0, 1, NULL, '2021-07-26', NULL),
(67, 'zero', 105, 1, 3, 0, 0, NULL, '2021-07-26', NULL),
(68, 'aa', 102, 1, 0, 0, 0, NULL, '2021-07-26', NULL),
(70, 'mmmm', 105, 1, 0, 0, 0, NULL, '2021-07-26', '2021-07-29'),
(74, 'zzz', 105, 1, 0, 1, 1, NULL, '2021-07-26', NULL),
(76, 'farhan', 105, 1, 0, 15, 1, NULL, '2021-07-26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `receipt_promotion`
--

CREATE TABLE `receipt_promotion` (
  `PROMO_ID` int(11) UNSIGNED NOT NULL COMMENT 'IDENTIFY PROMOTION UNIQUELY',
  `DESCRIPTION` varchar(255) NOT NULL COMMENT 'PROMOTION NAME',
  `THRESH_AMOUNT` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `FIXED_DISCOUNT` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `PERCENT_DISCOUNT` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `BONUSCARD_REQ` tinyint(1) NOT NULL DEFAULT 0,
  `COUPONCODE` int(10) UNSIGNED DEFAULT NULL,
  `VALID_FROM` date NOT NULL,
  `VALID_TO` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `receipt_promotion`
--

INSERT INTO `receipt_promotion` (`PROMO_ID`, `DESCRIPTION`, `THRESH_AMOUNT`, `FIXED_DISCOUNT`, `PERCENT_DISCOUNT`, `BONUSCARD_REQ`, `COUPONCODE`, `VALID_FROM`, `VALID_TO`) VALUES
(15, 'AAA', 1, 0, 0, 0, NULL, '2021-07-26', NULL),
(18, 'bbb', 100, 0, 0, 0, NULL, '2021-07-26', NULL),
(20, 'ccc', 1, 0, 0, 0, NULL, '2021-07-26', NULL),
(21, 'ZERO', 1, 0, 0, 0, NULL, '2021-07-26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `ID` double UNSIGNED NOT NULL,
  `ACCOUNT_ID` int(11) UNSIGNED NOT NULL,
  `MODE` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Training, 1=Normal',
  `STATUS` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Cancelled, 1=Normal',
  `DATETIMESTAMP` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`ID`, `ACCOUNT_ID`, `MODE`, `STATUS`, `DATETIMESTAMP`) VALUES
(3, 41, 1, 1, '2021-07-28 11:40:28'),
(9, 45, 1, 1, '2021-07-28 11:41:34'),
(2021052834, 46, 1, 1, '2021-07-28 11:46:08'),
(2021072810, 46, 1, 1, '2021-07-28 11:42:33'),
(2021072811, 50, 1, 1, '2021-07-28 11:43:25'),
(202107287712346, 41, 1, 1, '2021-07-27 06:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `sales_detail`
--

CREATE TABLE `sales_detail` (
  `TRANSACTION_ID` double UNSIGNED NOT NULL,
  `SERIAL_NUMBER` int(11) UNSIGNED NOT NULL,
  `TRANSACTION_TYPE` int(11) UNSIGNED NOT NULL,
  `ITEMID` int(11) UNSIGNED DEFAULT NULL,
  `PROMO_ID` int(11) UNSIGNED DEFAULT NULL,
  `QUANTITY` int(11) UNSIGNED NOT NULL,
  `ACTUAL_AMOUNT` int(11) UNSIGNED NOT NULL,
  `ENTERED_AMOUNT` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sales_sundry`
--

CREATE TABLE `sales_sundry` (
  `TRANSACTION_ID` double UNSIGNED NOT NULL,
  `SERIAL_NUMBER` int(11) UNSIGNED NOT NULL,
  `TYPE` int(11) UNSIGNED NOT NULL,
  `VALUE` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `AUTO_APPLY_GST` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DONT APPLY AUTOMATICALLY\r\n1:APPLY AUTOMATICALLY',
  `AUTO_APPLY_DISCOUNT` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DONT APPLY AUTOMATICALLY\r\n1:APPLY AUTOMATICALLY',
  `PRICE_OVERRIDE` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DO NOT ALLOW PRICE OVER RIDE IN SALES FORM\r\n1:ALLOW PRICE OVER RIDE IN SALES FORM',
  `SHOW_CURRENCY_NOTES` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DO NOT SHOW CURRENCY NOTES IN SALES FORM\r\n1:SHOW CURRENCY NOTES IN SALES FORM',
  `FONT_SIZE` int(10) UNSIGNED NOT NULL DEFAULT 30 COMMENT 'CHOOSE FORM FONT SIZE',
  `MENU_POSITION` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '0->LEFT   1->RIGHT  2->TOP'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tax`
--

CREATE TABLE `tax` (
  `ID` int(10) UNSIGNED NOT NULL,
  `RATE` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tax`
--

INSERT INTO `tax` (`ID`, `RATE`) VALUES
(1, 18),
(2, 12);

-- --------------------------------------------------------

--
-- Table structure for table `tran_types`
--

CREATE TABLE `tran_types` (
  `ID` int(11) UNSIGNED NOT NULL,
  `DESCRIPTION` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tran_types`
--

INSERT INTO `tran_types` (`ID`, `DESCRIPTION`) VALUES
(1, 'SALE - ITEM ENTERED MANUALLY'),
(2, 'SALE - ITEM SCANNED'),
(3, 'DISCOUNT ON ITEM'),
(4, 'DISCOUNT ON GROUP'),
(5, 'DISCOUNT ON RECEIPT'),
(6, 'GST'),
(7, 'CASH'),
(8, 'CASH BACK');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) UNSIGNED NOT NULL,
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

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `artakt`  AS SELECT `item_promotion`.`PROMO_ID` AS `PROMO_ID`, `item_promotion`.`DESCRIPTION` AS `DESCRIPTION`, `item_promotion`.`ITEMID` AS `ITEMID`, `item_promotion`.`THRESH_QUANTITY` AS `THRESH_QUANTITY`, `item_promotion`.`FIXED_DISCOUNT` AS `FIXED_DISCOUNT`, `item_promotion`.`PERCENT_DISCOUNT` AS `PERCENT_DISCOUNT`, `item_promotion`.`BONUSCARD_REQ` AS `BONUSCARD_REQ`, `item_promotion`.`COUPONCODE` AS `COUPONCODE` FROM `item_promotion` WHERE curdate() between `item_promotion`.`VALID_FROM` and ifnull(`item_promotion`.`VALID_TO`,curdate() + 1) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `NAME` (`NAME`),
  ADD KEY `type` (`TYPE`);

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
  ADD UNIQUE KEY `DESCRIPTION` (`DESCRIPTION`),
  ADD KEY `ITEM_ID` (`ITEMID`) USING BTREE;

--
-- Indexes for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  ADD PRIMARY KEY (`PROMO_ID`),
  ADD UNIQUE KEY `DESCRIPTION` (`DESCRIPTION`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `SALES_ACCOUNT_ACCOUNT_ID` (`ACCOUNT_ID`);

--
-- Indexes for table `sales_detail`
--
ALTER TABLE `sales_detail`
  ADD KEY `SALES_TABLE_SALES_TRANSACTION_ID` (`TRANSACTION_ID`),
  ADD KEY `item_promotion_item_itemid1` (`TRANSACTION_TYPE`);

--
-- Indexes for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD KEY `SALES_SUNDRY_SALES_TRANSACTION_ID` (`TRANSACTION_ID`),
  ADD KEY `SALES_SUNDRY_TYPE` (`TYPE`);

--
-- Indexes for table `tax`
--
ALTER TABLE `tax`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `tran_types`
--
ALTER TABLE `tran_types`
  ADD PRIMARY KEY (`ID`);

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
  MODIFY `ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `item_promotion`
--
ALTER TABLE `item_promotion`
  MODIFY `PROMO_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  MODIFY `PROMO_ID` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'IDENTIFY PROMOTION UNIQUELY', AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tax`
--
ALTER TABLE `tax`
  MODIFY `ID` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10000;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_account_types_type` FOREIGN KEY (`TYPE`) REFERENCES `account_types` (`id`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_units_unitid` FOREIGN KEY (`unitId`) REFERENCES `units` (`id`);

--
-- Constraints for table `item_promotion`
--
ALTER TABLE `item_promotion`
  ADD CONSTRAINT `item_promotion_item_itemid` FOREIGN KEY (`ITEMID`) REFERENCES `items` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `SALES_ACCOUNT_ACCOUNT_ID` FOREIGN KEY (`ACCOUNT_ID`) REFERENCES `accounts` (`ID`);

--
-- Constraints for table `sales_detail`
--
ALTER TABLE `sales_detail`
  ADD CONSTRAINT `SALES_TABLE_SALES_TRANSACTION_ID` FOREIGN KEY (`TRANSACTION_ID`) REFERENCES `sales` (`ID`),
  ADD CONSTRAINT `item_promotion_item_itemid1` FOREIGN KEY (`TRANSACTION_TYPE`) REFERENCES `tran_types` (`ID`);

--
-- Constraints for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD CONSTRAINT `SALES_SUNDRY_SALES_TRANSACTION_ID` FOREIGN KEY (`TRANSACTION_ID`) REFERENCES `sales` (`ID`),
  ADD CONSTRAINT `SALES_SUNDRY_TYPE_TRAN_TYPE` FOREIGN KEY (`TYPE`) REFERENCES `tran_types` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
