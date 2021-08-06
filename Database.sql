-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 05, 2021 at 11:47 AM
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
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `printName` varchar(255) NOT NULL,
  `alias` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `mobile` double UNSIGNED DEFAULT NULL,
  `whatsapp` double UNSIGNED DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `fax` double UNSIGNED DEFAULT NULL,
  `aadhar` bigint(20) UNSIGNED DEFAULT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `openingBalanceCr` double UNSIGNED NOT NULL DEFAULT 0,
  `openingBalanceDr` double UNSIGNED NOT NULL DEFAULT 0,
  `gst` int(15) UNSIGNED DEFAULT NULL,
  `lst` int(11) UNSIGNED DEFAULT NULL,
  `tin` int(11) UNSIGNED DEFAULT NULL,
  `pan` varchar(12) DEFAULT NULL,
  `ward` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `name`, `printName`, `alias`, `address`, `mobile`, `whatsapp`, `email`, `fax`, `aadhar`, `type`, `openingBalanceCr`, `openingBalanceDr`, `gst`, `lst`, `tin`, `pan`, `ward`) VALUES
(51, 'Nadeem Ul Haq Mir', 'Nadeem Ul Haq Mir', NULL, 'S K Colony Lazibal', 9697311599, NULL, 'nadeemulhaqmir@gmail.com', NULL, NULL, 6, 0, 0, 232123, NULL, NULL, NULL, NULL),
(52, 'Fayaz', 'Fayaz', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 7, 0, 0, NULL, NULL, NULL, NULL, NULL),
(53, 'Joseph', 'Joseph', NULL, 'S K Colony Lazibal', NULL, NULL, 'nadeemulhaqmir@gmail.com', NULL, NULL, 6, 0, 0, NULL, NULL, NULL, NULL, NULL),
(54, 'ASif', 'ASif', 'n', NULL, NULL, NULL, NULL, NULL, NULL, 6, 100, 0, NULL, NULL, NULL, NULL, NULL),
(55, 'Aqib', 'Aqib', 'asas', 'Laa', 0, 0, NULL, 0, 0, 6, 0, 0, 0, 0, 0, NULL, NULL),
(56, 'kkk', 'kkk', NULL, 'S K Colony Lazibal', NULL, NULL, 'nadeemulhaqmir@gmail.com', NULL, NULL, 6, 0, 0, NULL, NULL, NULL, NULL, NULL),
(57, 'Jim', 'Jim', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 6, 0, 0, NULL, NULL, NULL, NULL, NULL),
(58, 'Cash', 'Cash', NULL, 'Col', NULL, NULL, NULL, NULL, NULL, 6, 0, 0, NULL, NULL, NULL, NULL, NULL),
(59, 'Patanjali', 'Patanjali', 'asca', NULL, NULL, NULL, NULL, NULL, NULL, 6, 9999, 0, NULL, NULL, NULL, NULL, NULL);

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
  `bonusCardNumber` int(11) UNSIGNED NOT NULL,
  `clubCode` varchar(2) NOT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `group_articles`
--

CREATE TABLE `group_articles` (
  `id` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `percenDiscount` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `clubCode` int(11) DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `group_promotion`
--

CREATE TABLE `group_promotion` (
  `promoId` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `description` varchar(255) NOT NULL,
  `groupId` int(11) UNSIGNED NOT NULL,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `clubCode` varchar(2) DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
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
(2, 'Oppo', '', 'Op', '', 1, '0.00', '1200.00', '1300.00', '0.00', '0.00', 20, '0.00', 0, 0),
(84, 'Or', 'Or', 'cs', '', 2, '1.00', '1.00', '1.00', '1.00', '1.00', 0, '0.00', 0, 0),
(100, 'HTC', 'HTC', 'dd', '', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(104, 'sony2', 'sony2', 'njh', 'fygfhgf', 4, '0.00', '0.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0),
(106, 'Oppo3', 'Oppo3', 'Sam', NULL, 4, '0.00', '9300.00', '0.00', '0.00', '0.00', 0, '0.00', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `item_promotion`
--

CREATE TABLE `item_promotion` (
  `promoId` int(11) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(11) UNSIGNED NOT NULL DEFAULT 1,
  `fixedDiscount` int(11) NOT NULL DEFAULT 0,
  `percentDiscount` int(11) NOT NULL DEFAULT 0,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` int(10) UNSIGNED DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item_promotion`
--

INSERT INTO `item_promotion` (`promoId`, `description`, `itemId`, `threshQuantity`, `fixedDiscount`, `percentDiscount`, `bonusCardRequired`, `couponCode`, `validFrom`, `validTo`) VALUES
(58, 'Promo123444', 104, 1, 0, 0, 1, 0, '2021-07-26', '0000-00-00'),
(59, 'promosas', 104, 1, 0, 0, 1, 0, '2021-07-26', '0000-00-00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `paymentDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`accountId`, `entryDate`, `paymentDate`, `mode`, `amount`, `remarks`) VALUES
(53, '2021-08-03 12:37:03', '2021-08-03 12:37:03', 2, 10000, 'First Payment Made');

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `receiptDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `receipts`
--

INSERT INTO `receipts` (`accountId`, `entryDate`, `receiptDate`, `mode`, `amount`, `remarks`) VALUES
(55, '2021-08-03 12:36:19', '2021-08-03 12:36:19', 0, 1000, 'First payment Received'),
(51, '2021-08-04 15:33:54', '2021-08-06 00:00:00', 0, 4294967295, '23r'),
(51, '2021-08-04 15:34:27', '0000-00-00 00:00:00', 0, 232, '23234r34fr'),
(52, '2021-08-04 15:36:01', '2021-08-04 00:00:00', 0, 232, 'sdvadvs'),
(57, '2021-08-04 16:23:20', '2021-08-04 00:00:00', 0, 12121, 'JIMMM');

-- --------------------------------------------------------

--
-- Table structure for table `receipt_promotion`
--

CREATE TABLE `receipt_promotion` (
  `promoId` int(11) UNSIGNED NOT NULL COMMENT 'IDENTIFY PROMOTION UNIQUELY',
  `description` varchar(255) NOT NULL COMMENT 'PROMOTION NAME',
  `threshAmount` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `fixedDiscount` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `percentDiscount` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` int(10) UNSIGNED DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `receipt_promotion`
--

INSERT INTO `receipt_promotion` (`promoId`, `description`, `threshAmount`, `fixedDiscount`, `percentDiscount`, `bonusCardRequired`, `couponCode`, `validFrom`, `validTo`) VALUES
(15, 'AAA', 1, 0, 0, 0, NULL, '2021-07-26', NULL),
(18, 'bbb', 100, 0, 0, 0, NULL, '2021-07-26', NULL),
(20, 'ccc', 1, 0, 0, 0, NULL, '2021-07-26', NULL),
(21, 'ZERO', 1, 0, 0, 0, NULL, '2021-07-26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` double UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `mode` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Training, 1=Normal',
  `status` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Cancelled, 1=Normal',
  `dateTimestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `accountId`, `mode`, `status`, `dateTimestamp`) VALUES
(202108021, 51, 1, 1, '2021-08-02 10:00:34'),
(202108022, 51, 1, 1, '2021-08-02 10:29:01'),
(202108023, 51, 1, 1, '2021-08-02 11:21:50'),
(202108024, 51, 1, 1, '2021-08-02 11:22:41'),
(202108025, 54, 1, 1, '2021-08-02 11:31:19'),
(202108026, 51, 1, 1, '2021-08-02 15:00:00'),
(202108027, 51, 1, 1, '2021-08-02 15:02:08'),
(202108028, 51, 1, 1, '2021-08-02 15:03:50'),
(202108029, 51, 1, 1, '2021-08-02 15:04:35'),
(202108031, 51, 1, 1, '2021-08-03 04:50:40'),
(202108041, 51, 1, 1, '2021-08-04 12:24:53'),
(202108051, 55, 1, 1, '2021-08-05 07:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `sales_detail`
--

CREATE TABLE `sales_detail` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED DEFAULT NULL,
  `promoId` int(11) UNSIGNED DEFAULT NULL,
  `quantity` int(11) UNSIGNED NOT NULL,
  `price` int(11) UNSIGNED NOT NULL,
  `overridenAmount` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales_detail`
--

INSERT INTO `sales_detail` (`transactionId`, `serialNumber`, `type`, `itemId`, `promoId`, `quantity`, `price`, `overridenAmount`) VALUES
(202108021, 1, 1, 106, 1, 2, 9300, 9300),
(202108022, 1, 1, 106, 1, 2, 9300, 9300),
(202108022, 2, 1, 2, 1, 1, 1200, 1200),
(202108023, 1, 1, 106, 1, 1, 9300, 9300),
(202108023, 1, 1, 106, 1, 1, 9300, 9300),
(202108024, 1, 1, 106, 1, 1, 9300, 9300),
(202108024, 1, 1, 106, 1, 1, 9300, 9300),
(202108025, 1, 1, 106, 1, 1, 9300, 9300),
(202108025, 2, 1, 2, 1, 1, 1200, 1200),
(202108025, 3, 1, 100, 1, 3, 19, 19),
(202108026, 1, 1, 106, 1, 1, 9300, 9300),
(202108027, 1, 1, 106, 1, 1, 9300, 9300),
(202108028, 1, 1, 106, 1, 1, 9300, 9300),
(202108029, 1, 1, 106, 1, 1, 9300, 9300),
(202108031, 1, 1, 106, 1, 1, 9300, 9300),
(202108041, 1, 1, 106, 1, 1, 9300, 9300),
(202108041, 2, 1, 100, 1, 1, 0, 0),
(202108041, 3, 1, 100, 1, 1, 0, 0),
(202108041, 4, 1, 104, 1, 2, 4, 4),
(202108051, 1, 1, 100, 1, 1, 16, 16);

-- --------------------------------------------------------

--
-- Table structure for table `sales_sundry`
--

CREATE TABLE `sales_sundry` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `value` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales_sundry`
--

INSERT INTO `sales_sundry` (`transactionId`, `serialNumber`, `type`, `value`) VALUES
(202108051, 1, 6, 12),
(202108051, 2, 7, 18);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `autoApplyGst` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DONT APPLY AUTOMATICALLY\r\n1:APPLY AUTOMATICALLY',
  `autoApplyDiscount` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DONT APPLY AUTOMATICALLY\r\n1:APPLY AUTOMATICALLY',
  `overridenPrice` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DO NOT ALLOW PRICE OVER RIDE IN SALES FORM\r\n1:ALLOW PRICE OVER RIDE IN SALES FORM',
  `showCurrencyNotes` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0:DO NOT SHOW CURRENCY NOTES IN SALES FORM\r\n1:SHOW CURRENCY NOTES IN SALES FORM',
  `fontSize` int(10) UNSIGNED NOT NULL DEFAULT 30 COMMENT 'CHOOSE FORM FONT SIZE',
  `menuPosition` int(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT '0->LEFT   1->RIGHT  2->TOP'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tax`
--

CREATE TABLE `tax` (
  `id` int(10) UNSIGNED NOT NULL,
  `rate` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tax`
--

INSERT INTO `tax` (`id`, `rate`) VALUES
(1, 18),
(2, 12);

-- --------------------------------------------------------

--
-- Table structure for table `tran_types`
--

CREATE TABLE `tran_types` (
  `id` int(11) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tran_types`
--

INSERT INTO `tran_types` (`id`, `description`) VALUES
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `NAME` (`name`),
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
-- Indexes for table `club_registration`
--
ALTER TABLE `club_registration`
  ADD PRIMARY KEY (`bonusCardNumber`,`clubCode`) USING BTREE;

--
-- Indexes for table `group_articles`
--
ALTER TABLE `group_articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_ID` (`itemId`);

--
-- Indexes for table `group_promotion`
--
ALTER TABLE `group_promotion`
  ADD PRIMARY KEY (`promoId`),
  ADD KEY `GROUP_ID` (`groupId`);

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
  ADD PRIMARY KEY (`promoId`),
  ADD UNIQUE KEY `DESCRIPTION` (`description`),
  ADD KEY `ITEM_ID` (`itemId`) USING BTREE;

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD KEY `payment_accounts_accountId` (`accountId`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD KEY `receipt_accounts_accountId` (`accountId`);

--
-- Indexes for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  ADD PRIMARY KEY (`promoId`),
  ADD UNIQUE KEY `DESCRIPTION` (`description`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `SALES_ACCOUNT_ACCOUNT_ID` (`accountId`);

--
-- Indexes for table `sales_detail`
--
ALTER TABLE `sales_detail`
  ADD KEY `SALES_TABLE_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `sales_detail_tran_types_type` (`type`);

--
-- Indexes for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD KEY `SALES_SUNDRY_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `SALES_SUNDRY_TYPE` (`type`);

--
-- Indexes for table `tax`
--
ALTER TABLE `tax`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tran_types`
--
ALTER TABLE `tran_types`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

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
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `item_promotion`
--
ALTER TABLE `item_promotion`
  MODIFY `promoId` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  MODIFY `promoId` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'IDENTIFY PROMOTION UNIQUELY', AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tax`
--
ALTER TABLE `tax`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  ADD CONSTRAINT `accounts_account_types_type` FOREIGN KEY (`type`) REFERENCES `account_types` (`id`);

--
-- Constraints for table `group_articles`
--
ALTER TABLE `group_articles`
  ADD CONSTRAINT `group_articles_ibfk_1` FOREIGN KEY (`itemId`) REFERENCES `items` (`id`);

--
-- Constraints for table `group_promotion`
--
ALTER TABLE `group_promotion`
  ADD CONSTRAINT `group_promotion_group_articles_groups` FOREIGN KEY (`groupId`) REFERENCES `group_articles` (`id`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_units_unitid` FOREIGN KEY (`unitId`) REFERENCES `units` (`id`);

--
-- Constraints for table `item_promotion`
--
ALTER TABLE `item_promotion`
  ADD CONSTRAINT `item_promotion_item_itemid` FOREIGN KEY (`itemId`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payment_accounts_accountId` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `receipt_accounts_accountId` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `SALES_ACCOUNT_ACCOUNT_ID` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `sales_detail`
--
ALTER TABLE `sales_detail`
  ADD CONSTRAINT `SALES_TABLE_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_detail_tran_types_type` FOREIGN KEY (`type`) REFERENCES `tran_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD CONSTRAINT `ALES_SUNDRY_TYPE_TRAN_TYPE` FOREIGN KEY (`type`) REFERENCES `tran_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `SALES_SUNDRY_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `sales` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
