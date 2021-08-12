-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2021 at 08:34 AM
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
(51, 'Nadeem Ul Haq Mir', 'Nadeem Ul Haq Mir', NULL, 'S K Colony Lazibal', 8899620585, NULL, 'nadeemulhaqmir@gmail.com', NULL, NULL, 6, 1250, 0, 123, NULL, NULL, NULL, NULL),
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
-- Table structure for table `accounts_new`
--

CREATE TABLE `accounts_new` (
  `id` varchar(11) NOT NULL COMMENT 'FORMATE : STOREID-ACCOUNTID \r\n          10001-00001	',
  `storeid` int(11) NOT NULL,
  `name` varchar(255) CHARACTER SET latin1 NOT NULL,
  `printName` varchar(255) CHARACTER SET latin1 NOT NULL,
  `alias` varchar(255) CHARACTER SET latin1 DEFAULT NULL,
  `address` varchar(255) CHARACTER SET latin1 DEFAULT NULL,
  `mobile` double UNSIGNED DEFAULT NULL,
  `whatsapp` double UNSIGNED DEFAULT NULL,
  `email` varchar(50) CHARACTER SET latin1 DEFAULT NULL,
  `fax` double UNSIGNED DEFAULT NULL,
  `aadhar` bigint(20) UNSIGNED DEFAULT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `openingBalanceCr` double UNSIGNED NOT NULL DEFAULT 0,
  `openingBalanceDr` double UNSIGNED NOT NULL DEFAULT 0,
  `gst` int(15) UNSIGNED DEFAULT NULL,
  `lst` int(11) UNSIGNED DEFAULT NULL,
  `tin` int(11) UNSIGNED DEFAULT NULL,
  `pan` varchar(12) CHARACTER SET latin1 DEFAULT NULL,
  `ward` varchar(12) CHARACTER SET latin1 DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Stand-in structure for view `account_ledger`
-- (See below for the actual view)
--
CREATE TABLE `account_ledger` (
`accountid` int(11) unsigned
,`DATE` datetime
,`Typ` varchar(4)
,`vchrNo` varchar(22)
,`Particulars` varchar(8)
,`Narration` varchar(255)
,`Debit` varchar(67)
,`credit` varchar(67)
);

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
  `role` int(255) NOT NULL,
  `validUpTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `auth`
--

INSERT INTO `auth` (`id`, `username`, `password`, `fullName`, `role`, `validUpTo`) VALUES
(1001, 'admin', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'Admin', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `auth_new`
--

CREATE TABLE `auth_new` (
  `storeid` int(11) NOT NULL DEFAULT 0,
  `username` varchar(255) CHARACTER SET latin1 NOT NULL,
  `fullName` varchar(255) CHARACTER SET latin1 NOT NULL,
  `password` varchar(255) CHARACTER SET latin1 NOT NULL,
  `role` int(255) NOT NULL,
  `validUpTo` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `auth_new`
--

INSERT INTO `auth_new` (`storeid`, `username`, `fullName`, `password`, `role`, `validUpTo`) VALUES
(1001, 'admin', 'Admin', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 0, NULL);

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

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `printName`, `alias`, `description`, `unitId`, `openingStockQuantity`, `openingStockValue`, `purchasePrice`, `salesPrice`, `mrp`, `minSalesprice`, `selfValuePrice`, `minStockLevel`, `minReorderLevel`) VALUES
(2, 'Oppo', '', 'Op', '', 1, 20, '0.00', '0.00', '1200.00', '1300.00', '0.00', '0.00', 0, 0),
(84, 'Or', 'Or', 'cs', '', 2, 0, '0.00', '1.00', '1.00', '1.00', '1.00', '1.00', 0, 0),
(100, 'HTC', 'HTC', 'dd', '', 4, 0, '0.00', '0.00', '0.00', '0.00', '0.00', '0.00', 0, 0),
(104, 'sony2', 'sony2', 'njh', 'fygfhgf', 4, 0, '0.00', '0.00', '0.00', '0.00', '0.00', '0.00', 0, 0),
(106, 'Oppo3', 'Oppo3', 'Sam', NULL, 4, 0, '0.00', '0.00', '9300.00', '0.00', '0.00', '0.00', 0, 0);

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
-- Stand-in structure for view `lastpayment`
-- (See below for the actual view)
--
CREATE TABLE `lastpayment` (
`accountID` int(11) unsigned
,`receiptdate` datetime
,`amount` decimal(32,0)
);

-- --------------------------------------------------------

--
-- Table structure for table `menu_roll`
--

CREATE TABLE `menu_roll` (
  `MENUNAME` varchar(40) NOT NULL,
  `BITPOSITION` smallint(5) UNSIGNED NOT NULL,
  `menuid` int(10) UNSIGNED NOT NULL,
  `parentid` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `menu_roll`
--

INSERT INTO `menu_roll` (`MENUNAME`, `BITPOSITION`, `menuid`, `parentid`) VALUES
('Account', 2, 2, 0),
('accountLedger', 9, 9, 8),
('accountsummary', 10, 10, 8),
('Dashboard', 1, 1, 0),
('groupPromotion', 15, 15, 13),
('itemLedger', 11, 11, 8),
('ItemPromotion', 14, 14, 13),
('Items', 3, 3, 0),
('itemsummary', 12, 12, 8),
('Payment', 6, 6, 0),
('Promotions', 13, 13, 0),
('Purchase', 5, 5, 0),
('Receipt', 7, 7, 0),
('ReceiptPromotion', 16, 16, 13),
('Reports', 8, 8, 0),
('Sales', 4, 4, 0),
('Settings', 32, 32, 13);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `vchrNo` int(10) UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `paymentDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`vchrNo`, `accountId`, `entryDate`, `paymentDate`, `mode`, `amount`, `remarks`) VALUES
(6, 52, '0000-00-00 00:00:00', '2021-08-11 00:00:00', 0, 1000, 'oooooooooooo'),
(7, 52, '0000-00-00 00:00:00', '2021-08-01 00:00:00', 1, 5000, 'new data'),
(8, 51, '2021-08-11 00:00:00', '2021-08-11 00:00:00', 0, 1000, 'TEst'),
(9, 51, '2021-08-11 00:00:00', '2021-08-11 00:00:00', 0, 1000, 'TEst'),
(10, 51, '2021-08-11 00:00:00', '2021-08-11 00:00:00', 0, 1000, 'TEst'),
(11, 51, '2021-08-11 00:00:00', '2021-08-11 00:00:00', 0, 1000, 'Test5'),
(12, 51, '0000-00-00 00:00:00', '2021-08-11 00:00:00', 0, 8, 'zzzzzzz');

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `id` double UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `mode` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Training, 1=Normal',
  `status` tinyint(1) UNSIGNED NOT NULL DEFAULT 1 COMMENT '0=Cancelled, 1=Normal',
  `dateTimestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`id`, `accountId`, `mode`, `status`, `dateTimestamp`) VALUES
(100, 51, 1, 1, '2021-08-06 09:46:21');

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
  `price` int(11) UNSIGNED NOT NULL,
  `overridenAmount` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purchase_detail`
--

INSERT INTO `purchase_detail` (`transactionId`, `serialNumber`, `type`, `itemId`, `promoId`, `quantity`, `price`, `overridenAmount`) VALUES
(100, 1, 1, 2, NULL, 1, 350, 350);

-- --------------------------------------------------------

--
-- Stand-in structure for view `purchase_discount`
-- (See below for the actual view)
--
CREATE TABLE `purchase_discount` (
`transactionId` double unsigned
,`discount` decimal(59,4)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `purchase_gst`
-- (See below for the actual view)
--
CREATE TABLE `purchase_gst` (
`transactionId` double unsigned
,`gst` decimal(65,8)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `purchase_subtotal`
-- (See below for the actual view)
--
CREATE TABLE `purchase_subtotal` (
`transactioniD` double unsigned
,`subtotal` decimal(44,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `purchase_summary`
-- (See below for the actual view)
--
CREATE TABLE `purchase_summary` (
`transactionID` double unsigned
,`subtotal` decimal(44,0)
,`discount` decimal(59,4)
,`gst` decimal(65,8)
,`netAmount` decimal(65,8)
);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_sundry`
--

CREATE TABLE `purchase_sundry` (
  `transactionId` double UNSIGNED NOT NULL,
  `serialNumber` int(11) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL,
  `value` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `vchrNo` int(10) UNSIGNED NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `receiptDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `receipts`
--

INSERT INTO `receipts` (`vchrNo`, `accountId`, `entryDate`, `receiptDate`, `mode`, `amount`, `remarks`) VALUES
(1, 55, '2021-08-10 12:09:31', '2021-08-10 12:09:31', 0, 200, NULL),
(2, 55, '2021-08-10 11:56:47', '2021-08-10 11:56:47', 2, 10000, NULL),
(3, 55, '2021-08-10 11:56:47', '2021-08-10 11:56:47', 1, 15000, NULL),
(4, 52, '2021-08-11 10:01:15', '2021-08-11 00:00:00', 0, 1000, NULL),
(5, 51, '2021-08-11 10:01:15', '2021-08-11 00:00:00', 0, 2000, 'aaaa'),
(6, 52, '2021-08-11 10:01:15', '2021-08-11 00:00:00', 0, 3000, NULL),
(7, 51, '2021-08-11 10:01:15', '2021-08-11 00:00:00', 0, 4000, NULL),
(8, 52, '2021-08-11 10:17:58', '2021-08-11 00:00:00', 0, 2000, NULL),
(9, 51, '2021-08-11 10:18:14', '2021-08-11 00:00:00', 0, 300000, NULL),
(10, 52, '2021-08-11 12:50:20', '2021-08-11 00:00:00', 0, 1000, NULL),
(11, 51, '2021-08-11 12:50:30', '2021-08-11 00:00:00', 0, 1000, NULL),
(12, 52, '2021-08-11 12:50:36', '2021-08-11 00:00:00', 0, 1000, NULL),
(13, 51, '2021-08-11 16:01:34', '2021-08-11 00:00:00', 0, 333, NULL),
(14, 51, '2021-08-11 16:01:55', '2021-08-11 00:00:00', 0, 2000, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `receipts_new`
--

CREATE TABLE `receipts_new` (
  `vchrNo` varchar(21) NOT NULL COMMENT 'Formate : ACCID-VCHID\r\n          10001-00001-001\r\nACCID HAS FIRST PART AS STORE NUMBER AND 2ND ONE AS SEQUENCE NUMBER\r\n          ',
  `storeid` int(11) NOT NULL,
  `accountId` int(11) UNSIGNED NOT NULL,
  `entryDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'Date on which this entry was made',
  `receiptDate` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'date on which payment was received',
  `mode` int(10) UNSIGNED NOT NULL COMMENT '0 -> Cash, 1->Bank, 3->Cheque',
  `amount` int(10) UNSIGNED NOT NULL COMMENT 'Amount Received',
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `receipts_new`
--

INSERT INTO `receipts_new` (`vchrNo`, `storeid`, `accountId`, `entryDate`, `receiptDate`, `mode`, `amount`, `remarks`) VALUES
('20210810 00002 00002 ', 0, 55, '2021-08-10 12:09:31', '2021-08-10 12:09:31', 0, 200, NULL),
('202108100000100001001', 0, 55, '2021-08-10 11:56:47', '2021-08-10 11:56:47', 2, 10000, NULL),
('202108100000200002002', 0, 55, '2021-08-10 11:56:47', '2021-08-10 11:56:47', 1, 15000, NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `receipts_sequence`
-- (See below for the actual view)
--
CREATE TABLE `receipts_sequence` (
`accountid` int(11) unsigned
,`vchrNo` varchar(20)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `receipts_series`
-- (See below for the actual view)
--
CREATE TABLE `receipts_series` (
`accountid` int(11) unsigned
,`vchrNo` varchar(20)
);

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
(202108071, 51, 1, 1, '2021-03-31 09:44:02'),
(202108081, 54, 1, 1, '2021-08-08 08:33:50'),
(202108111, 52, 1, 1, '2021-08-11 06:03:06');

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
  `price` int(11) UNSIGNED NOT NULL,
  `overridenAmount` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `sales_detail`
--

INSERT INTO `sales_detail` (`transactionId`, `serialNumber`, `type`, `itemId`, `promoId`, `quantity`, `price`, `overridenAmount`) VALUES
(202108071, 1, 1, 2, 1, 2, 1200, 1200),
(202108081, 2, 1, 104, 1, 2, 100, 100),
(202108081, 3, 1, 100, 1, 1, 3000, 3000),
(202108081, 4, 1, 2, 1, 7, 1200, 1200),
(202108111, 5, 1, 2, 1, 1, 1200, 1200),
(202108111, 6, 1, 2, 1, 1, 1200, 1200),
(202108111, 7, 1, 2, 1, 1, 1200, 1200),
(202108111, 8, 1, 84, 1, 1, 1, 1),
(202108111, 9, 1, 84, 1, 1, 1, 1),
(202108111, 10, 1, 100, 1, 1, 0, 0),
(202108111, 11, 1, 100, 1, 1, 0, 0),
(202108111, 12, 1, 104, 1, 1, 0, 0),
(202108111, 13, 1, 106, 1, 1, 9300, 9300),
(202108111, 14, 1, 100, 1, 1, 0, 0),
(202108111, 15, 1, 84, 1, 1, 1, 1),
(202108111, 16, 1, 2, 1, 1, 1200, 1200),
(202108111, 17, 1, 2, 1, 1, 1200, 1200),
(202108111, 18, 1, 2, 1, 1, 1200, 1200),
(202108111, 19, 1, 2, 1, 1, 1200, 1200),
(202108111, 20, 1, 2, 1, 1, 1200, 1200),
(202108111, 21, 1, 2, 1, 1, 1200, 1200),
(202108111, 22, 1, 2, 1, 1, 1200, 1200),
(202108111, 23, 1, 2, 1, 1, 1200, 1200),
(202108111, 24, 1, 2, 1, 1, 1200, 1200),
(202108111, 25, 1, 2, 1, 1, 1200, 1200),
(202108111, 26, 1, 2, 1, 1, 1200, 1200),
(202108111, 27, 1, 2, 1, 1, 1200, 1200),
(202108111, 28, 1, 2, 1, 1, 1200, 1200),
(202108111, 29, 1, 2, 1, 1, 1200, 1200),
(202108111, 30, 1, 2, 1, 1, 1200, 1200),
(202108111, 31, 1, 2, 1, 1, 1200, 1200),
(202108111, 32, 1, 2, 1, 1, 1200, 1200),
(202108111, 33, 1, 2, 1, 1, 1200, 1200),
(202108111, 34, 1, 2, 1, 1, 1200, 1200),
(202108111, 35, 1, 2, 1, 1, 1200, 1200),
(202108111, 36, 1, 2, 1, 1, 1200, 1200),
(202108111, 37, 1, 2, 1, 1, 1200, 1200),
(202108111, 38, 1, 2, 1, 1, 1200, 1200),
(202108111, 39, 1, 2, 1, 1, 1200, 1200),
(202108111, 40, 1, 2, 1, 1, 1200, 1200),
(202108111, 41, 1, 2, 1, 1, 1200, 1200),
(202108111, 42, 1, 2, 1, 1, 1200, 1200),
(202108111, 43, 1, 2, 1, 1, 1200, 1200),
(202108111, 44, 1, 2, 1, 1, 1200, 1200),
(202108111, 45, 1, 2, 1, 1, 1200, 1200),
(202108111, 46, 1, 2, 1, 1, 1200, 1200),
(202108111, 47, 1, 2, 1, 1, 1200, 1200),
(202108111, 48, 1, 2, 1, 1, 1200, 1200),
(202108111, 49, 1, 106, 1, 1, 9300, 9300),
(202108111, 50, 1, 84, 1, 1, 1, 1),
(202108111, 51, 1, 2, 1, 1, 1200, 1200),
(202108111, 52, 1, 100, 1, 1, 0, 0),
(202108111, 53, 1, 100, 1, 1, 0, 0),
(202108111, 54, 1, 2, 1, 1, 1200, 1200),
(202108111, 55, 1, 84, 1, 1, 1, 1),
(202108111, 56, 1, 2, 1, 1, 1200, 1200),
(202108111, 57, 1, 104, 1, 1, 0, 0),
(202108111, 58, 1, 104, 1, 1, 0, 0),
(202108111, 59, 1, 104, 1, 1, 0, 0),
(202108111, 60, 1, 84, 1, 1, 1, 1),
(202108111, 61, 1, 84, 1, 1, 1, 1),
(202108111, 62, 1, 84, 1, 1, 1, 1),
(202108111, 63, 1, 84, 1, 1, 1, 1),
(202108111, 64, 1, 100, 1, 1, 0, 0),
(202108111, 65, 1, 100, 1, 1, 0, 0);

-- --------------------------------------------------------

--
-- Stand-in structure for view `sales_discount`
-- (See below for the actual view)
--
CREATE TABLE `sales_discount` (
`transactionId` double unsigned
,`discount` decimal(59,4)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `sales_gst`
-- (See below for the actual view)
--
CREATE TABLE `sales_gst` (
`transactionId` double unsigned
,`gst` decimal(65,8)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `sales_subtotal`
-- (See below for the actual view)
--
CREATE TABLE `sales_subtotal` (
`transactioniD` double unsigned
,`subtotal` decimal(44,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `sales_summary`
-- (See below for the actual view)
--
CREATE TABLE `sales_summary` (
`transactionID` double unsigned
,`subtotal` decimal(44,0)
,`discount` decimal(59,4)
,`gst` decimal(65,8)
,`netAmount` decimal(65,8)
);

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
(202108071, 1, 6, 5),
(202108071, 2, 7, 10);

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
-- Stand-in structure for view `stock_summary`
-- (See below for the actual view)
--
CREATE TABLE `stock_summary` (
`id` int(11) unsigned
,`openingStockQuantity` int(11) unsigned
,`quantityIn` decimal(33,0)
,`quantityOut` decimal(33,0)
,`inStock` decimal(35,0)
);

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

-- --------------------------------------------------------

--
-- Structure for view `account_ledger`
--
DROP TABLE IF EXISTS `account_ledger`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `account_ledger`  
AS SELECT `a`.`accountId` AS `accountid`, `a`.`dateTimestamp` AS `DATE`, 'Sale' AS `Typ`, `a`.`id` AS `vchrNo`, 'Sales' AS `Particulars`, ' ' AS `Narration`, `b`.`netAmount` AS `Debit`, ' ' AS `credit` FROM (`sales` `a` join `sales_summary` `b`) WHERE `a`.`id` = `b`.`transactionID` ;

-- --------------------------------------------------------

--
-- Structure for view `lastpayment`
--
DROP TABLE IF EXISTS `lastpayment`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `lastpayment`  AS SELECT `x`.`accountId` AS `accountID`, `x`.`receiptDate` AS `receiptdate`, sum(`x`.`amount`) AS `amount` FROM `receipts` AS `x` WHERE `x`.`receiptDate` = (select max(`y`.`receiptDate`) from `receipts` `y` where `x`.`accountId` = `y`.`accountId`) GROUP BY `x`.`accountId`, `x`.`receiptDate` ORDER BY `x`.`accountId` ASC, `x`.`receiptDate` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `purchase_discount`
--
DROP TABLE IF EXISTS `purchase_discount`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_discount`  AS SELECT `a`.`transactionId` AS `transactionId`, `a`.`value`/ 100 * `b`.`subtotal` AS `discount` FROM (`purchase_sundry` `a` join `purchase_subtotal` `b`) WHERE `b`.`transactioniD` = `a`.`transactionId` AND `a`.`type` = 6 ;

-- --------------------------------------------------------

--
-- Structure for view `purchase_gst`
--
DROP TABLE IF EXISTS `purchase_gst`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_gst`  AS SELECT `a`.`transactionId` AS `transactionId`, `a`.`value`/ 100 * (`c`.`subtotal` - `b`.`discount`) AS `gst` FROM ((`purchase_sundry` `a` join `purchase_discount` `b`) join `purchase_subtotal` `c`) WHERE `b`.`transactionId` = `a`.`transactionId` AND `b`.`transactionId` = `c`.`transactioniD` AND `a`.`type` = 7 ;

-- --------------------------------------------------------

--
-- Structure for view `purchase_subtotal`
--
DROP TABLE IF EXISTS `purchase_subtotal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_subtotal`  AS SELECT `purchase_detail`.`transactionId` AS `transactioniD`, sum(`purchase_detail`.`quantity` * `purchase_detail`.`overridenAmount`) AS `subtotal` FROM `purchase_detail` GROUP BY `purchase_detail`.`transactionId` ;

-- --------------------------------------------------------

--
-- Structure for view `purchase_summary`
--
DROP TABLE IF EXISTS `purchase_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_summary`  AS SELECT `a`.`transactioniD` AS `transactionID`, `a`.`subtotal` AS `subtotal`, ifnull(`b`.`discount`,0) AS `discount`, ifnull(`c`.`gst`,0) AS `gst`, `a`.`subtotal`- ifnull(`b`.`discount`,0) + ifnull(`c`.`gst`,0) AS `netAmount` FROM ((`purchase_subtotal` `a` left join `purchase_discount` `b` on(`a`.`transactioniD` = `b`.`transactionId`)) left join `purchase_gst` `c` on(`a`.`transactioniD` = `c`.`transactionId`)) ;

-- --------------------------------------------------------

--
-- Structure for view `receipts_sequence`
--
DROP TABLE IF EXISTS `receipts_sequence`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `receipts_sequence`  AS SELECT `a`.`accountId` AS `accountid`, concat(date_format(curdate(),'%Y%m%d'),lpad(`b`.`id`,5,0),lpad(`a`.`accountId`,5,0),lpad(max(substr(`a`.`vchrNo`,19)) + 1,2,0)) AS `vchrNo` FROM (`receipts` `a` join `auth` `b`) WHERE date_format(`a`.`entryDate`,'%Y%m%d') = curdate() GROUP BY `a`.`accountId` ;

-- --------------------------------------------------------

--
-- Structure for view `receipts_series`
--
DROP TABLE IF EXISTS `receipts_series`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `receipts_series`  AS SELECT `a`.`accountId` AS `accountid`, concat(date_format(curdate(),'%Y%m%d'),lpad(`b`.`id`,5,0),lpad(`a`.`accountId`,5,0),lpad(max(substr(`a`.`vchrNo`,19)) + 1,2,0)) AS `vchrNo` FROM (`receipts` `a` join `auth` `b`) WHERE date_format(`a`.`entryDate`,'%Y%m%d') = curdate() GROUP BY `a`.`accountId` ;

-- --------------------------------------------------------

--
-- Structure for view `sales_discount`
--
DROP TABLE IF EXISTS `sales_discount`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_discount`  AS SELECT `a`.`transactionId` AS `transactionId`, `a`.`value`/ 100 * `b`.`subtotal` AS `discount` FROM (`sales_sundry` `a` join `sales_subtotal` `b`) WHERE `b`.`transactioniD` = `a`.`transactionId` AND `a`.`type` = 6 ;

-- --------------------------------------------------------

--
-- Structure for view `sales_gst`
--
DROP TABLE IF EXISTS `sales_gst`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_gst`  AS SELECT `a`.`transactionId` AS `transactionId`, `a`.`value`/ 100 * (`c`.`subtotal` - `b`.`discount`) AS `gst` FROM ((`sales_sundry` `a` join `sales_discount` `b`) join `sales_subtotal` `c`) WHERE `b`.`transactionId` = `a`.`transactionId` AND `b`.`transactionId` = `c`.`transactioniD` AND `a`.`type` = 7 ;

-- --------------------------------------------------------

--
-- Structure for view `sales_subtotal`
--
DROP TABLE IF EXISTS `sales_subtotal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_subtotal`  AS SELECT `sales_detail`.`transactionId` AS `transactioniD`, sum(`sales_detail`.`quantity` * `sales_detail`.`overridenAmount`) AS `subtotal` FROM `sales_detail` GROUP BY `sales_detail`.`transactionId` ;

-- --------------------------------------------------------

--
-- Structure for view `sales_summary`
--
DROP TABLE IF EXISTS `sales_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_summary`  AS SELECT `a`.`transactioniD` AS `transactionID`, `a`.`subtotal` AS `subtotal`, ifnull(`b`.`discount`,0) AS `discount`, ifnull(`c`.`gst`,0) AS `gst`, `a`.`subtotal`- ifnull(`b`.`discount`,0) + ifnull(`c`.`gst`,0) AS `netAmount` FROM ((`sales_subtotal` `a` left join `sales_discount` `b` on(`a`.`transactioniD` = `b`.`transactionId`)) left join `sales_gst` `c` on(`a`.`transactioniD` = `c`.`transactionId`)) ;

-- --------------------------------------------------------

--
-- Structure for view `stock_summary`
--
DROP TABLE IF EXISTS `stock_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `stock_summary`  AS SELECT `a`.`id` AS `id`, `a`.`openingStockQuantity` AS `openingStockQuantity`, sum(ifnull(`b`.`quantity`,0)) AS `quantityIn`, sum(ifnull(`c`.`quantity`,0)) AS `quantityOut`, ifnull(`a`.`openingStockQuantity`,0) + sum(ifnull(`b`.`quantity`,0)) - sum(ifnull(`c`.`quantity`,0)) AS `inStock` FROM ((`items` `a` left join `purchase_detail` `b` on(`a`.`id` = `b`.`itemId`)) left join `sales_detail` `c` on(`a`.`id` = `c`.`itemId`)) GROUP BY `a`.`id` ORDER BY `a`.`id` ASC ;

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
-- Indexes for table `accounts_new`
--
ALTER TABLE `accounts_new`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `auth_new`
--
ALTER TABLE `auth_new`
  ADD PRIMARY KEY (`storeid`,`username`) USING BTREE;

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
-- Indexes for table `menu_roll`
--
ALTER TABLE `menu_roll`
  ADD PRIMARY KEY (`MENUNAME`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`vchrNo`),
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
  ADD KEY `PURCHASE_detail_tran_types_type` (`type`);

--
-- Indexes for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  ADD PRIMARY KEY (`serialNumber`),
  ADD KEY `PURCHASE_SUNDRY_TYPE_TRAN_TYPE` (`type`),
  ADD KEY `PURCHASE_SUNDRY_SALES_TRANSACTION_ID` (`transactionId`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`vchrNo`),
  ADD KEY `receipt_accounts_accountId` (`accountId`);

--
-- Indexes for table `receipts_new`
--
ALTER TABLE `receipts_new`
  ADD PRIMARY KEY (`vchrNo`);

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
  ADD PRIMARY KEY (`serialNumber`),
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
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1003;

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
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `vchrNo` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  MODIFY `serialNumber` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  MODIFY `serialNumber` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `vchrNo` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `receipt_promotion`
--
ALTER TABLE `receipt_promotion`
  MODIFY `promoId` int(11) UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'IDENTIFY PROMOTION UNIQUELY', AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `sales_detail`
--
ALTER TABLE `sales_detail`
  MODIFY `serialNumber` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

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
  ADD CONSTRAINT `payments_accounts_accountId` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `purchase`
--
ALTER TABLE `purchase`
  ADD CONSTRAINT `PURCHASE_ACCOUNT_ACCOUNT_ID` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `purchase_detail`
--
ALTER TABLE `purchase_detail`
  ADD CONSTRAINT `PURCHASE_TABLE_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `purchase` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `PURCHASE_detail_tran_types_type` FOREIGN KEY (`type`) REFERENCES `tran_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_sundry`
--
ALTER TABLE `purchase_sundry`
  ADD CONSTRAINT `PURCHASE_SUNDRY_SALES_TRANSACTION_ID` FOREIGN KEY (`transactionId`) REFERENCES `purchase` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `PURCHASE_SUNDRY_TYPE_TRAN_TYPE` FOREIGN KEY (`type`) REFERENCES `tran_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `receipts`
--
ALTER TABLE `receipts`
  ADD CONSTRAINT `receipt_accounts_accountId` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `SALES_ACCOUNT_ACCOUNT_ID` FOREIGN KEY (`accountId`) REFERENCES `accounts` (`id`) ON DELETE CASCADE;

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
