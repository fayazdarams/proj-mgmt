-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2021 at 12:21 PM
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
-- Table structure for table `promotiongroups`
--

CREATE TABLE `promotiongroups` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `promotiongroupitems`
--

CREATE TABLE `promotiongroupitems` (
  `groupId` int(10) UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(11) UNSIGNED NOT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `promotion_group`
--

CREATE TABLE `promotion_group` (
  `id` int(10) UNSIGNED NOT NULL,
  `description` varchar(255) CHARACTER SET latin1 NOT NULL,
  `groupId` int(11) UNSIGNED NOT NULL,
  `percentDiscount` int(10) NOT NULL,
  `fixedDiscount` int(10) NOT NULL,
  `maxDiscount` int(10) DEFAULT NULL,
  `bonusCardRequired` tinyint(1) NOT NULL DEFAULT 0,
  `couponCode` varchar(2) CHARACTER SET latin1 DEFAULT NULL,
  `validFrom` date NOT NULL,
  `validTo` date DEFAULT NULL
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
-- Table structure for table `promotion_item`
--

CREATE TABLE `promotion_item` (
  `id` int(10) UNSIGNED NOT NULL,
  `description` varchar(255) NOT NULL,
  `itemId` int(11) UNSIGNED NOT NULL,
  `threshQuantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `percentDiscount` int(10) NOT NULL DEFAULT 0,
  `fixedDiscount` int(10) NOT NULL DEFAULT 0,
  `maxDiscount` int(10) DEFAULT NULL,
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
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `optionName` varchar(100) NOT NULL,
  `value` varchar(255) DEFAULT NULL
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
  `amount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `taxAmount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00,
  `retAmount` decimal(12,2) UNSIGNED NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `purchase_detail`
--

CREATE TABLE `purchase_detail` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(10) UNSIGNED NOT NULL,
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
  `serialNumber` int(10) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `percent` decimal(12,2) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) UNSIGNED NOT NULL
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
-- Table structure for table `promotion_receipt`
--

CREATE TABLE `promotion_receipt` (
  `id` int(10) UNSIGNED NOT NULL COMMENT 'IDENTIFY PROMOTION UNIQUELY',
  `description` varchar(255) NOT NULL COMMENT 'PROMOTION NAME',
  `threshAmount` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `percentDiscount` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `fixedDiscount` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `maxDiscount` int(10) UNSIGNED DEFAULT NULL,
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
  `serialNumber` int(10) UNSIGNED NOT NULL,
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
  `percent` decimal(12,2) UNSIGNED DEFAULT NULL,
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
-- Indexes for table `promotiongroups`
--
ALTER TABLE `promotiongroups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `promotiongroupitems`
--
ALTER TABLE `promotiongroupitems`
  ADD PRIMARY KEY (`groupId`,`serialNumber`),
  ADD KEY `serialNumber` (`serialNumber`),
  ADD KEY `promotiongroupitems_item_itemid` (`itemId`);

--
-- Indexes for table `promotion_group`
--
ALTER TABLE `promotion_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `DESCRIPTION` (`description`),
  ADD KEY `promotion_group_group_groupid` (`groupId`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `unitId` (`unitId`);

--
-- Indexes for table `promotion_item`
--
ALTER TABLE `promotion_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `DESCRIPTION` (`description`),
  ADD KEY `ITEM_ID` (`itemId`) USING BTREE;

--
-- Indexes for table `key_configuration`
--
ALTER TABLE `key_configuration`
  ADD PRIMARY KEY (`key`);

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
  ADD PRIMARY KEY (`transactionId`,`serialNumber`) USING BTREE,
  ADD KEY `PURCHASE_TABLE_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `PURCHASE_detail_tran_types_type` (`type`),
  ADD KEY `purchase_detail_itemId_index` (`itemId`) USING BTREE;

--
-- Indexes for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  ADD PRIMARY KEY (`transactionId`,`serialNumber`) USING BTREE,
  ADD KEY `PURCHASE_SUNDRY_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `PURCHASE_SUNDRY_TYPE_TRAN_TYPE` (`type`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `receipt_accounts_accountId` (`accountId`);

--
-- Indexes for table `promotion_receipt`
--
ALTER TABLE `promotion_receipt`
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
  ADD PRIMARY KEY (`transactionId`,`serialNumber`) USING BTREE,
  ADD KEY `SALES_TABLE_SALES_TRANSACTION_ID` (`transactionId`),
  ADD KEY `sales_detail_tran_types_type` (`type`),
  ADD KEY `sales_detail_itemId_index` (`itemId`) USING BTREE;

--
-- Indexes for table `sales_sundry`
--
ALTER TABLE `sales_sundry`
  ADD PRIMARY KEY (`transactionId`,`serialNumber`) USING BTREE,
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
-- AUTO_INCREMENT for table `promotion_group`
--
ALTER TABLE `promotion_group`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotion_item`
--
ALTER TABLE `promotion_item`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promotion_receipt`
--
ALTER TABLE `promotion_receipt`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'IDENTIFY PROMOTION UNIQUELY';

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
-- Constraints for table `promotiongroupitems`
--
ALTER TABLE `promotiongroupitems`
  ADD CONSTRAINT `aaa` FOREIGN KEY (`groupId`) REFERENCES `promotiongroups` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `promotiongroupitems_item_itemid` FOREIGN KEY (`itemId`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotion_group`
--
ALTER TABLE `promotion_group`
  ADD CONSTRAINT `promotion_group_group_groupid` FOREIGN KEY (`groupId`) REFERENCES `promotiongroups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_units_unitid` FOREIGN KEY (`unitId`) REFERENCES `units` (`id`);

--
-- Constraints for table `promotion_item`
--
ALTER TABLE `promotion_item`
  ADD CONSTRAINT `promotion_item_item_itemid` FOREIGN KEY (`itemId`) REFERENCES `items` (`id`) ON DELETE CASCADE;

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
