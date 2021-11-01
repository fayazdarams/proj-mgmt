-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2021 at 05:24 AM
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
-- Database: `cqjkgznz_bill`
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

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `id` int(11) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `creditDebit` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `auth`
--

CREATE TABLE `auth` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `usernameEnc` varchar(255) NOT NULL,
  `password` varchar(555) NOT NULL,
  `masterPassword` varchar(255) NOT NULL,
  `role` int(10) UNSIGNED NOT NULL,
  `validUpTo` date DEFAULT NULL,
  `loggedIn` tinyint(1) NOT NULL,
  `storeNumber` double UNSIGNED DEFAULT NULL,
  `storeName` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(13) DEFAULT NULL,
  `whatsApp` varchar(13) DEFAULT NULL,
  `databaseUser` varchar(255) NOT NULL,
  `databasePassword` varchar(255) NOT NULL,
  `databaseName` varchar(255) NOT NULL,
  `databaseHost` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `backups`
--

CREATE TABLE `backups` (
  `date` date NOT NULL,
  `link` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `groups_backup`
--

CREATE TABLE `groups_backup` (
  `id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `group_items`
--

CREATE TABLE `group_items` (
  `groupId` int(10) UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(11) UNSIGNED NOT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `group_items_backup`
--

CREATE TABLE `group_items_backup` (
  `groupId` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(11) UNSIGNED NOT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `group_promotion`
--

CREATE TABLE `group_promotion` (
  `id` int(11) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `percentDiscount` decimal(12,2) NOT NULL,
  `fixedDiscount` decimal(12,2) NOT NULL,
  `maxDiscount` decimal(12,2) DEFAULT NULL,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` varchar(2) DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `group_promotion_backup`
--

CREATE TABLE `group_promotion_backup` (
  `id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `description` varchar(255) CHARACTER SET latin1 NOT NULL,
  `groupId` int(11) UNSIGNED NOT NULL,
  `percentDiscount` decimal(12,2) NOT NULL,
  `fixedDiscount` decimal(12,2) NOT NULL,
  `maxDiscount` decimal(12,2) DEFAULT NULL,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` varchar(2) CHARACTER SET latin1 DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `gst_rates`
--

CREATE TABLE `gst_rates` (
  `id` int(10) UNSIGNED NOT NULL,
  `rate` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
  `openingStockQuantity` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `openingStockValue` decimal(10,2) UNSIGNED NOT NULL,
  `purchasePrice` decimal(10,2) UNSIGNED NOT NULL,
  `salesPrice` decimal(10,2) UNSIGNED NOT NULL,
  `mrp` decimal(10,2) UNSIGNED DEFAULT NULL,
  `minSalesprice` decimal(10,2) UNSIGNED DEFAULT NULL,
  `selfValuePrice` decimal(10,2) UNSIGNED DEFAULT NULL,
  `minStockLevel` int(11) UNSIGNED DEFAULT NULL,
  `minReorderLevel` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `item_promotion`
--

CREATE TABLE `item_promotion` (
  `id` int(11) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(11) UNSIGNED NOT NULL DEFAULT 1,
  `percentDiscount` int(11) NOT NULL DEFAULT 0,
  `fixedDiscount` int(11) NOT NULL DEFAULT 0,
  `maxDiscount` decimal(12,2) DEFAULT NULL,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` int(10) UNSIGNED DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `key_configuration`
--

CREATE TABLE `key_configuration` (
  `key` varchar(255) NOT NULL,
  `keyCode` int(11) NOT NULL,
  `functionality` varchar(255) NOT NULL,
  `functionalityCode` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `menu_roll`
--

CREATE TABLE `menu_roll` (
  `id` int(10) UNSIGNED NOT NULL COMMENT 'This will also serve as bitposition for deciding which role can have this menu',
  `name` varchar(40) NOT NULL,
  `parentId` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `optionName` varchar(100) NOT NULL,
  `value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(10) UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `transactionDate` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `id` double UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `mode` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Training, 1=Normal',
  `status` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Cancelled, 1=Normal',
  `dateTimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(12,2) UNSIGNED NOT NULL,
  `discount` decimal(12,2) UNSIGNED NOT NULL,
  `taxAmount` decimal(12,2) UNSIGNED NOT NULL,
  `retAmount` decimal(12,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_detail`
--

CREATE TABLE `purchase_detail` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED DEFAULT NULL,
  `promoId` int(11) UNSIGNED DEFAULT NULL,
  `quantity` int(11) UNSIGNED NOT NULL,
  `orgPrice` decimal(12,2) UNSIGNED NOT NULL,
  `overridenPrice` decimal(12,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_sundry`
--

CREATE TABLE `purchase_sundry` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `percent` decimal(12,2) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(10) UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `transactionDate` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `receipt_promotion`
--

CREATE TABLE `receipt_promotion` (
  `id` int(11) UNSIGNED NOT NULL COMMENT 'IDENTIFY PROMOTION UNIQUELY',
  `description` varchar(255) NOT NULL COMMENT 'PROMOTION NAME',
  `threshAmount` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `percentDiscount` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `fixedDiscount` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `maxDiscount` decimal(12,2) UNSIGNED DEFAULT NULL,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` int(10) UNSIGNED DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` double UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `mode` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Training, 1=Normal',
  `status` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Cancelled, 1=Normal',
  `dateTimestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `amount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) UNSIGNED DEFAULT 0.00,
  `taxAmount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `retAmount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sales_detail`
--

CREATE TABLE `sales_detail` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(11) NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED DEFAULT NULL,
  `promoId` int(11) UNSIGNED DEFAULT NULL,
  `quantity` int(11) UNSIGNED NOT NULL,
  `orgPrice` decimal(12,2) UNSIGNED NOT NULL,
  `overridenPrice` decimal(12,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sales_sundry`
--

CREATE TABLE `sales_sundry` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(10) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `percent` decimal(12,2) UNSIGNED NOT NULL,
  `amount` decimal(12,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `userId` int(10) UNSIGNED NOT NULL,
  `value` varchar(500) NOT NULL,
  `createdOn` datetime NOT NULL,
  `validUpTo` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) UNSIGNED NOT NULL,
  `unit` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  ADD PRIMARY KEY (`id`) USING BTREE,
  ADD UNIQUE KEY `username` (`username`) USING BTREE,
  ADD UNIQUE KEY `storeNumber` (`storeNumber`);

--
-- Indexes for table `club_registration`
--
ALTER TABLE `club_registration`
  ADD PRIMARY KEY (`bonusCardNumber`,`clubCode`) USING BTREE;

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `group_items`
--
ALTER TABLE `group_items`
  ADD PRIMARY KEY (`groupId`,`serialNumber`),
  ADD KEY `group_items_item_itemid` (`itemId`),
  ADD KEY `serialNumber` (`serialNumber`);

--
-- Indexes for table `group_promotion`
--
ALTER TABLE `group_promotion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `DESCRIPTION` (`description`);

--
-- Indexes for table `gst_rates`
--
ALTER TABLE `gst_rates`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `DESCRIPTION` (`description`),
  ADD KEY `ITEM_ID` (`itemId`) USING BTREE;

--
-- Indexes for table `key_configuration`
--
ALTER TABLE `key_configuration`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `menu_roll`
--
ALTER TABLE `menu_roll`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`optionName`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_accounts_accountId` (`accountId`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`id`),
  ADD KEY `PURCHASE_ACCOUNT_ACCOUNT_ID` (`accountId`);

--
-- Indexes for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  ADD PRIMARY KEY (`serialNumber`),
  ADD KEY `PURCHASE_TABLE_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `PURCHASE_detail_tran_types_type` (`type`),
  ADD KEY `purchase_detail_itemId_index` (`itemId`) USING BTREE;

--
-- Indexes for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  ADD PRIMARY KEY (`serialNumber`),
  ADD KEY `PURCHASE_SUNDRY_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `PURCHASE_SUNDRY_TYPE_TRAN_TYPE` (`type`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receipt_accounts_accountId` (`accountId`);

--
-- Indexes for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  ADD PRIMARY KEY (`id`),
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
  ADD PRIMARY KEY (`serialNumber`),
  ADD KEY `SALES_TABLE_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `sales_detail_tran_types_type` (`type`),
  ADD KEY `sales_detail_itemId_index` (`itemId`) USING BTREE;

--
-- Indexes for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD PRIMARY KEY (`serialNumber`),
  ADD KEY `SALES_SUNDRY_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `SALES_SUNDRY_TYPE` (`type`);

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
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `group_promotion`
--
ALTER TABLE `group_promotion`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gst_rates`
--
ALTER TABLE `gst_rates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_promotion`
--
ALTER TABLE `item_promotion`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_roll`
--
ALTER TABLE `menu_roll`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'This will also serve as bitposition for deciding which role can have this menu';

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  MODIFY `serialNumber` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  MODIFY `serialNumber` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'IDENTIFY PROMOTION UNIQUELY';

--
-- AUTO_INCREMENT for table `sales_detail`
--
ALTER TABLE `sales_detail`
  MODIFY `serialNumber` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  MODIFY `serialNumber` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_account_types_type` FOREIGN KEY (`type`) REFERENCES `account_types` (`id`);

--
-- Constraints for table `group_items`
--
ALTER TABLE `group_items`
  ADD CONSTRAINT `aaa` FOREIGN KEY (`groupId`) REFERENCES `groups` (`id`),
  ADD CONSTRAINT `group_items_item_itemid` FOREIGN KEY (`itemId`) REFERENCES `items` (`id`);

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
  ADD CONSTRAINT `payments_accounts_accountId` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `purchase`
--
ALTER TABLE `purchase`
  ADD CONSTRAINT `PURCHASE_ACCOUNT_ACCOUNT_ID` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  ADD CONSTRAINT `PURCHASE_TABLE_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `purchase` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  ADD CONSTRAINT `PURCHASE_SUNDRY_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `purchase` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `receipt_accounts_accountId` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `SALES_ACCOUNT_ACCOUNT_ID` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales_detail`
--
ALTER TABLE `sales_detail`
  ADD CONSTRAINT `SALES_TABLE_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `sales` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Constraints for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD CONSTRAINT `SALES_SUNDRY_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `sales` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
