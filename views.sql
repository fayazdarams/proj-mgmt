-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2021 at 10:04 AM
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
-- Structure for view `purchase_subtotal`
--
DROP TABLE IF EXISTS `purchase_subtotal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_subtotal`  AS SELECT `purchase_detail`.`transactionId` AS `transactioniD`, sum(`purchase_detail`.`quantity` * `purchase_detail`.`overridenAmount`) AS `subtotal` FROM `purchase_detail` GROUP BY `purchase_detail`.`transactionId` ;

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

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_gst`  AS SELECT `a`.`transactionId` AS `transactionId`, `a`.`value`/ 100 * `b`.`subtotal` AS `gst` FROM (`purchase_sundry` `a` join `purchase_subtotal` `b`) WHERE `b`.`transactioniD` = `a`.`transactionId` AND `a`.`type` = 7 ;

-- --------------------------------------------------------

--
-- Structure for view `purchase_summary`
--
DROP TABLE IF EXISTS `purchase_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `purchase_summary`  AS SELECT `a`.`transactioniD` AS `transactionID`, `a`.`subtotal` AS `subtotal`, ifnull(`b`.`discount`,0) AS `discount`, ifnull(`c`.`gst`,0) AS `gst`, `a`.`subtotal`- ifnull(`b`.`discount`,0) + ifnull(`c`.`gst`,0) AS `netAmount` FROM ((`purchase_subtotal` `a` left join `purchase_discount` `b` on(`a`.`transactioniD` = `b`.`transactionId`)) left join `purchase_gst` `c` on(`a`.`transactioniD` = `c`.`transactionId`)) ;

-- --------------------------------------------------------

--
-- Structure for view `sales_subtotal`
--
DROP TABLE IF EXISTS `sales_subtotal`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_subtotal`  AS SELECT `sales_detail`.`transactionId` AS `transactioniD`, sum(`sales_detail`.`quantity` * `sales_detail`.`overridenAmount`) AS `subtotal` FROM `sales_detail` GROUP BY `sales_detail`.`transactionId` ;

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

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_gst`  AS SELECT `a`.`transactionId` AS `transactionId`, `a`.`value`/ 100 * `b`.`subtotal` AS `gst` FROM (`sales_sundry` `a` join `sales_subtotal` `b`) WHERE `b`.`transactioniD` = `a`.`transactionId` AND `a`.`type` = 7 ;

-- --------------------------------------------------------

--
-- Structure for view `sales_summary`
--
DROP TABLE IF EXISTS `sales_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `sales_summary`  AS SELECT `a`.`transactioniD` AS `transactionID`, `a`.`subtotal` AS `subtotal`, ifnull(`b`.`discount`,0) AS `discount`, ifnull(`c`.`gst`,0) AS `gst`, `a`.`subtotal`- ifnull(`b`.`discount`,0) + ifnull(`c`.`gst`,0) AS `netAmount` FROM ((`sales_subtotal` `a` left join `sales_discount` `b` on(`a`.`transactioniD` = `b`.`transactionId`)) left join `sales_gst` `c` on(`a`.`transactioniD` = `c`.`transactionId`)) ;


--
-- Structure for view `account_ledger`
--
DROP TABLE IF EXISTS `account_ledger`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `account_ledger`  AS SELECT `a`.`accountId` AS `accountid`, `a`.`dateTimestamp` AS `date`, 'Sale' AS `Typ`, `a`.`id` AS `TransactionId`, 'Sales' AS `Particulars`, ' ' AS `Narration`, `b`.`netAmount` AS `Debit`, ' ' AS `credit` FROM (`sales` `a` join `sales_summary` `b`) WHERE `a`.`id` = `b`.`transactionID` ;

-- --------------------------------------------------------

--
-- Structure for view `lastpayment`
--
DROP TABLE IF EXISTS `lastpayment`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `lastpayment`  AS SELECT `x`.`accountId` AS `accountID`, `x`.`receiptDate` AS `receiptdate`, sum(`x`.`amount`) AS `amount` FROM `receipts` AS `x` WHERE `x`.`receiptDate` = (select max(`y`.`receiptDate`) from `receipts` `y` where `x`.`accountId` = `y`.`accountId`) GROUP BY `x`.`accountId`, `x`.`receiptDate` ORDER BY `x`.`accountId` ASC, `x`.`receiptDate` ASC ;

-- --------------------------------------------------------

-- --------------------------------------------------------

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
