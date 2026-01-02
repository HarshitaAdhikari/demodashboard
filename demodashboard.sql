-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2026 at 11:01 AM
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
-- Database: `demodashboard`
--

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_board_board_income`
--

CREATE TABLE `meddolic_config_board_board_income` (
  `boardId` int(11) NOT NULL,
  `poolId` int(11) NOT NULL,
  `boardName` text DEFAULT NULL,
  `boardPrice` decimal(10,3) NOT NULL DEFAULT 0.000,
  `boardIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userNeed` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_board_board_income`
--

INSERT INTO `meddolic_config_board_board_income` (`boardId`, `poolId`, `boardName`, `boardPrice`, `boardIncome`, `userIncome`, `userNeed`) VALUES
(1, 1, 'BOOSTING BOARD 1', 5.000, 5.000, 5.000, 6);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_board_income`
--

CREATE TABLE `meddolic_config_board_income` (
  `boardId` int(11) NOT NULL,
  `poolId` int(11) NOT NULL,
  `boardName` text DEFAULT NULL,
  `boardPrice` decimal(10,3) NOT NULL DEFAULT 0.000,
  `boardIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userNeed` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_board_income`
--

INSERT INTO `meddolic_config_board_income` (`boardId`, `poolId`, `boardName`, `boardPrice`, `boardIncome`, `userIncome`, `userNeed`) VALUES
(1, 1, 'BOOSTING BOARD 1', 10.000, 4.000, 4.000, 2),
(2, 1, 'BOOSTING BOARD 2', 20.000, 8.000, 8.000, 2),
(3, 1, 'BOOSTING BOARD 3', 40.000, 16.000, 16.000, 2),
(4, 1, 'BOOSTING BOARD 4', 80.000, 32.000, 32.000, 2);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_country_list`
--

CREATE TABLE `meddolic_config_country_list` (
  `country_id` int(11) NOT NULL,
  `countryName` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_country_list`
--

INSERT INTO `meddolic_config_country_list` (`country_id`, `countryName`, `status`) VALUES
(1, 'Afghanistan ', 1),
(2, 'Albania ', 1),
(3, 'Algeria ', 1),
(4, 'American Samoa ', 1),
(5, 'Andorra ', 1),
(6, 'Angola ', 1),
(7, 'Anguilla ', 1),
(8, 'Antigua & Barbuda ', 1),
(9, 'Argentina ', 1),
(10, 'Armenia ', 1),
(11, 'Aruba ', 1),
(12, 'Australia ', 1),
(13, 'Austria ', 1),
(14, 'Azerbaijan ', 1),
(15, 'Bahamas, The ', 1),
(16, 'Bahrain ', 1),
(17, 'Bangladesh ', 1),
(18, 'Barbados ', 1),
(19, 'Belarus ', 1),
(20, 'Belgium ', 1),
(21, 'Belize ', 1),
(22, 'Benin ', 1),
(23, 'Bermuda ', 1),
(24, 'Bhutan ', 1),
(25, 'Bolivia ', 1),
(26, 'Bosnia & Herzegovina ', 1),
(27, 'Botswana ', 1),
(28, 'Brazil ', 1),
(29, 'British Virgin Is. ', 1),
(30, 'Brunei ', 1),
(31, 'Bulgaria ', 1),
(32, 'Burkina Faso ', 1),
(33, 'Burma ', 1),
(34, 'Burundi ', 1),
(35, 'Cambodia ', 1),
(36, 'Cameroon ', 1),
(37, 'Canada ', 1),
(38, 'Cape Verde ', 1),
(39, 'Cayman Islands ', 1),
(40, 'Central African Rep. ', 1),
(41, 'Chad ', 1),
(42, 'Chile ', 1),
(43, 'China ', 1),
(44, 'Colombia ', 1),
(45, 'Comoros ', 1),
(46, 'Congo, Dem. Rep. ', 1),
(47, 'Congo, Repub. of the ', 1),
(48, 'Cook Islands ', 1),
(49, 'Costa Rica ', 1),
(50, 'Cote d\'Ivoire ', 1),
(51, 'Croatia ', 1),
(52, 'Cuba ', 1),
(53, 'Cyprus ', 1),
(54, 'Czech Republic ', 1),
(55, 'Denmark ', 1),
(56, 'Djibouti ', 1),
(57, 'Dominica ', 1),
(58, 'Dominican Republic ', 1),
(59, 'East Timor ', 1),
(60, 'Ecuador ', 1),
(61, 'Egypt ', 1),
(62, 'El Salvador ', 1),
(63, 'Equatorial Guinea ', 1),
(64, 'Eritrea ', 1),
(65, 'Estonia ', 1),
(66, 'Ethiopia ', 1),
(67, 'Faroe Islands ', 1),
(68, 'Fiji ', 1),
(69, 'Finland ', 1),
(70, 'France ', 1),
(71, 'French Guiana ', 1),
(72, 'French Polynesia ', 1),
(73, 'Gabon ', 1),
(74, 'Gambia, The ', 1),
(75, 'Gaza Strip ', 1),
(76, 'Georgia ', 1),
(77, 'Germany ', 1),
(78, 'Ghana ', 1),
(79, 'Gibraltar ', 1),
(80, 'Greece ', 1),
(81, 'Greenland ', 1),
(82, 'Grenada ', 1),
(83, 'Guadeloupe ', 1),
(84, 'Guam ', 1),
(85, 'Guatemala ', 1),
(86, 'Guernsey ', 1),
(87, 'Guinea ', 1),
(88, 'Guinea-Bissau ', 1),
(89, 'Guyana ', 1),
(90, 'Haiti ', 1),
(91, 'Honduras ', 1),
(92, 'Hong Kong ', 1),
(93, 'Hungary ', 1),
(94, 'Iceland ', 1),
(95, 'India ', 1),
(96, 'Indonesia ', 1),
(97, 'Iran ', 1),
(98, 'Iraq ', 1),
(99, 'Ireland ', 1),
(100, 'Isle of Man ', 1),
(101, 'Israel ', 1),
(102, 'Italy ', 1),
(103, 'Jamaica ', 1),
(104, 'Japan ', 1),
(105, 'Jersey ', 1),
(106, 'Jordan ', 1),
(107, 'Kazakhstan ', 1),
(108, 'Kenya ', 1),
(109, 'Kiribati ', 1),
(110, 'Korea, North ', 1),
(111, 'Korea, South ', 1),
(112, 'Kuwait ', 1),
(113, 'Kyrgyzstan ', 1),
(114, 'Laos ', 1),
(115, 'Latvia ', 1),
(116, 'Lebanon ', 1),
(117, 'Lesotho ', 1),
(118, 'Liberia ', 1),
(119, 'Libya ', 1),
(120, 'Liechtenstein ', 1),
(121, 'Lithuania ', 1),
(122, 'Luxembourg ', 1),
(123, 'Macau ', 1),
(124, 'Macedonia ', 1),
(125, 'Madagascar ', 1),
(126, 'Malawi ', 1),
(127, 'Malaysia ', 1),
(128, 'Maldives ', 1),
(129, 'Mali ', 1),
(130, 'Malta ', 1),
(131, 'Marshall Islands ', 1),
(132, 'Martinique ', 1),
(133, 'Mauritania ', 1),
(134, 'Mauritius ', 1),
(135, 'Mayotte ', 1),
(136, 'Mexico ', 1),
(137, 'Micronesia, Fed. St. ', 1),
(138, 'Moldova ', 1),
(139, 'Monaco ', 1),
(140, 'Mongolia ', 1),
(141, 'Montserrat ', 1),
(142, 'Morocco ', 1),
(143, 'Mozambique ', 1),
(144, 'Namibia ', 1),
(145, 'Nauru ', 1),
(146, 'Nepal ', 1),
(147, 'Netherlands ', 1),
(148, 'Netherlands Antilles ', 1),
(149, 'New Caledonia ', 1),
(150, 'New Zealand ', 1),
(151, 'Nicaragua ', 1),
(152, 'Niger ', 1),
(153, 'Nigeria ', 1),
(154, 'N. Mariana Islands ', 1),
(155, 'Norway ', 1),
(156, 'Oman ', 1),
(157, 'Pakistan ', 1),
(158, 'Palau ', 1),
(159, 'Panama ', 1),
(160, 'Papua New Guinea ', 1),
(161, 'Paraguay ', 1),
(162, 'Peru ', 1),
(163, 'Philippines ', 1),
(164, 'Poland ', 1),
(165, 'Portugal ', 1),
(166, 'Puerto Rico ', 1),
(167, 'Qatar ', 1),
(168, 'Reunion ', 1),
(169, 'Romania ', 1),
(170, 'Russia ', 1),
(171, 'Rwanda ', 1),
(172, 'Saint Helena ', 1),
(173, 'Saint Kitts & Nevis ', 1),
(174, 'Saint Lucia ', 1),
(175, 'St Pierre & Miquelon ', 1),
(176, 'Saint Vincent and the Grenadines ', 1),
(177, 'Samoa ', 1),
(178, 'San Marino ', 1),
(179, 'Sao Tome & Principe ', 1),
(180, 'Saudi Arabia ', 1),
(181, 'Senegal ', 1),
(182, 'Serbia ', 1),
(183, 'Seychelles ', 1),
(184, 'Sierra Leone ', 1),
(185, 'Singapore ', 1),
(186, 'Slovakia ', 1),
(187, 'Slovenia ', 1),
(188, 'Solomon Islands ', 1),
(189, 'Somalia ', 1),
(190, 'South Africa ', 1),
(191, 'Spain ', 1),
(192, 'Sri Lanka ', 1),
(193, 'Sudan ', 1),
(194, 'Suriname ', 1),
(195, 'Swaziland ', 1),
(196, 'Sweden ', 1),
(197, 'Switzerland ', 1),
(198, 'Syria ', 1),
(199, 'Taiwan ', 1),
(200, 'Tajikistan ', 1),
(201, 'Tanzania ', 1),
(202, 'Thailand ', 1),
(203, 'Togo ', 1),
(204, 'Tonga ', 1),
(205, 'Trinidad & Tobago ', 1),
(206, 'Tunisia ', 1),
(207, 'Turkey ', 1),
(208, 'Turkmenistan ', 1),
(209, 'Turks & Caicos Is ', 1),
(210, 'Tuvalu ', 1),
(211, 'Uganda ', 1),
(212, 'Ukraine ', 1),
(213, 'United Arab Emirates ', 1),
(214, 'United Kingdom ', 1),
(215, 'United States ', 1),
(216, 'Uruguay ', 1),
(217, 'Uzbekistan ', 1),
(218, 'Vanuatu ', 1),
(219, 'Venezuela ', 1),
(220, 'Vietnam ', 1),
(221, 'Virgin Islands ', 1),
(222, 'Wallis and Futuna ', 1),
(223, 'West Bank ', 1),
(224, 'Western Sahara ', 1),
(225, 'Yemen ', 1),
(226, 'Zambia ', 1),
(227, 'Zimbabwe ', 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_currency_list`
--

CREATE TABLE `meddolic_config_currency_list` (
  `currency_id` int(11) NOT NULL,
  `currencyName` text DEFAULT NULL,
  `currencyCode` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `withdrawStatus` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_currency_list`
--

INSERT INTO `meddolic_config_currency_list` (`currency_id`, `currencyName`, `currencyCode`, `status`, `withdrawStatus`) VALUES
(1, 'TRON', 'TRX', 0, 0),
(2, 'MATIC', 'MATIC', 0, 0),
(3, 'BNB Smart Chain (Bep 20)', 'BNBBSC', 0, 0),
(4, 'SHIBA INU', 'SHIB', 0, 0),
(5, 'USDT TRC20', 'USDTTRC20', 0, 0),
(6, 'USDT-BEP20', 'USDT-BEP20', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_level_income`
--

CREATE TABLE `meddolic_config_level_income` (
  `id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `levelPercent` decimal(10,2) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_level_income`
--

INSERT INTO `meddolic_config_level_income` (`id`, `level`, `levelPercent`, `status`) VALUES
(1, 1, 20.00, 1),
(2, 2, 1.00, 1),
(3, 3, 1.00, 1),
(4, 4, 1.00, 1),
(5, 5, 1.00, 1),
(6, 6, 1.00, 1),
(7, 7, 1.00, 1),
(8, 8, 1.00, 1),
(9, 9, 1.00, 1),
(10, 10, 1.00, 1),
(11, 11, 1.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_misc_setting`
--

CREATE TABLE `meddolic_config_misc_setting` (
  `id` int(11) NOT NULL,
  `fundCharge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `minInvest` decimal(10,2) NOT NULL DEFAULT 0.00,
  `maxInvest` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cappingLimit` decimal(10,2) NOT NULL,
  `withdrawCharge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `minimumWithdraw` decimal(10,2) NOT NULL,
  `maximum_withdraw` decimal(10,2) NOT NULL,
  `minTransfer` decimal(10,0) NOT NULL,
  `incomeToFund` decimal(10,2) NOT NULL DEFAULT 0.00,
  `dashboardImage` text DEFAULT NULL,
  `imageStatus` int(11) NOT NULL DEFAULT 0,
  `loginEmailId` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_misc_setting`
--

INSERT INTO `meddolic_config_misc_setting` (`id`, `fundCharge`, `minInvest`, `maxInvest`, `cappingLimit`, `withdrawCharge`, `minimumWithdraw`, `maximum_withdraw`, `minTransfer`, `incomeToFund`, `dashboardImage`, `imageStatus`, `loginEmailId`) VALUES
(1, 0.00, 0.00, 0.00, 5.00, 10.00, 10.00, 0.00, 1, 5.00, 'assets/SupportFile/NoticeImage-6957752ed83850.27946308.png', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_news_list`
--

CREATE TABLE `meddolic_config_news_list` (
  `newsId` int(11) NOT NULL,
  `news` text NOT NULL,
  `addDate` datetime NOT NULL,
  `newStatus` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_news_list`
--

INSERT INTO `meddolic_config_news_list` (`newsId`, `news`, `addDate`, `newStatus`) VALUES
(1, 'Welcome Tron 100 payment gateway work ', '2022-11-18 20:17:59', 0),
(2, 'gfhjfg', '2025-07-09 10:30:29', 0),
(3, 'good', '2025-07-10 13:01:07', 0),
(4, 'hii', '2025-07-10 13:09:21', 0),
(5, 'Good Afternoon', '2025-07-10 16:44:04', 0),
(6, 'hii', '2025-07-10 16:45:30', 0),
(7, 'Good After noon', '2025-07-10 16:49:39', 0),
(8, 'hyjgjh', '2025-09-13 14:14:33', 0),
(9, 'ghjg', '2025-09-13 14:14:51', 0),
(10, 'ghjgj', '2025-09-13 14:14:55', 0),
(11, 'hallow', '2025-09-22 11:54:55', 0),
(12, 'submit', '2025-09-22 11:55:24', 0),
(13, 'hii', '2026-01-02 12:31:02', 0),
(14, 'vcvcgfdgfgfd', '2026-01-02 12:42:59', 0);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_package_type`
--

CREATE TABLE `meddolic_config_package_type` (
  `packageId` int(11) NOT NULL,
  `packageStart` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageStatus` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_package_type`
--

INSERT INTO `meddolic_config_package_type` (`packageId`, `packageStart`, `packageStatus`) VALUES
(1, 10.00, 1),
(2, 20.00, 1),
(3, 40.00, 1),
(4, 80.00, 1),
(5, 160.00, 0),
(6, 320.00, 0),
(7, 640.00, 0),
(8, 1280.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_payment_details`
--

CREATE TABLE `meddolic_config_payment_details` (
  `payment_id` int(11) NOT NULL,
  `paymentName` text DEFAULT NULL,
  `paymentAddress` text DEFAULT NULL,
  `paymentImage` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_payment_details`
--

INSERT INTO `meddolic_config_payment_details` (`payment_id`, `paymentName`, `paymentAddress`, `paymentImage`, `status`) VALUES
(1, 'NA', 'dcgdsh', 'assets/SupportFile/QRImage-63c93f81ef5b99.93535145.jpg', 0),
(2, 'GURU MONEY BUSINESS', 'QR CODE Payment Accept', 'assets/SupportFile/QRImage-63ca516f5b01f8.07605190.jpg', 0),
(3, 'QR CODE PAYMENT ACCPECT ', 'GURU MONEY BUSINESS ', 'assets/SupportFile/QRImage-63ca54c7d3c047.42263862.jpg', 0),
(4, 'INR MODE ', 'abcd ', 'assets/SupportFile/QRImage-64c0ab536a2445.01442032.jpg', 0),
(5, 'INR Deposit', 'sschandradairyyudog5679@barodampay', 'assets/SupportFile/QRImage-6525398dd5c268.94225332.jpeg', 0),
(6, 'INR MODE ', 'sschandradairyyudog5679@barodampay', 'assets/SupportFile/QRImage-652d10bc170bf6.63418247.jpg', 0),
(7, 'Qr', 'Bright income ', 'assets/SupportFile/QRImage-6546186eceecc7.78650817.jpg', 0),
(8, 'Qr ', 'Bright income in organic advertising ', 'assets/SupportFile/QRImage-654619547e2ea6.79520199.jpg', 0),
(9, 'QR', 'Bright income in organic ', 'assets/SupportFile/QRImage-654619bfc9fc26.33732013.jpg', 0),
(10, 'QR', 'Bright income in advertising and organic ', 'assets/SupportFile/QRImage-65463d74305864.68656370.jpg', 0),
(11, 'QR code ', 'Bright income in organic and advertising ', 'assets/SupportFile/QRImage-654652a88582e4.46828564.jpg', 0),
(12, 'QR code ', 'Bright income in organic and advertising ', 'assets/SupportFile/QRImage-654653baf3e8f8.00137341.jpg', 0),
(13, 'QR code ', 'Bright income in organic and advertising ', 'assets/SupportFile/QRImage-65465445e4da26.80418043.jpg', 0),
(14, 'QR code ', 'Bright income in organic and advertising ', 'assets/SupportFile/QRImage-654654d0743b34.93944860.jpg', 0),
(15, 'Bank acount', 'Hdfc bank', 'assets/SupportFile/QRImage-6576d716b414e0.21247144.jpg', 0),
(16, 'Bank acount', 'BRIGHT INCOME ', 'assets/SupportFile/QRImage-65819a62e19b61.53786365.jpg', 0),
(17, 'Bank acount', 'BRIGHT INCOME     \r\n25770210001653\r\nIfsc - UCBA0002577\r\n', 'assets/SupportFile/QRImage-65819b4211b1d5.08950763.jpg', 0),
(18, 'Bank acount', 'BRIGHT INCOME\r\n25770210001653\r\nUCBA0002577', 'assets/SupportFile/QRImage-65819bc4045dd6.09928342.jpg', 0),
(19, 'QR', 'Bright income in organic', 'assets/SupportFile/QRImage-65829d2d9327c0.99578955.jpg', 0),
(20, 'Account no', 'Bright income in organic', 'assets/SupportFile/QRImage-659e8803bd38e9.08989091.jpg', 0),
(21, 'UPI', 'pay', 'assets/SupportFile/QRImage-668e1cab3355c9.60867539.jpg', 0),
(22, 'BEP20', 'hj;h;klhf;kjhsa;lkjhfkljdskljfhdkljhf', 'assets/SupportFile/QRImage-66f4f7d21772c0.94682209.jpeg', 0),
(23, 'USDT BEP20', '0x6214a918628c7cf61adc70CD543d69bf0c1f1a91', 'assets/SupportFile/QRImage-6718e6aa1bed02.32799497.jpeg', 0),
(24, 'INR', 'battlemoney@upi', 'assets/SupportFile/QRImage-6718e7918a69a7.22780727.jpeg', 0),
(25, 'USDT BEP20', '0x4c084E5A00c5d42D19652fCAFf7db587047d53F6', 'assets/SupportFile/QRImage-673377ca903fe5.12759425.jpeg', 0),
(26, 'USDT', 'USDT', 'assets/SupportFile/QRImage-68639d6d499294.29962788.jpg', 0),
(27, 'USDT', 'fdfdrtgrftgdrtgrfghfhgfhgbfcvgdfrdsxcdsfdrgfdgbtfhy', 'assets/SupportFile/QRImage-69576ce3ad2455.89057113.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_reward_income`
--

CREATE TABLE `meddolic_config_reward_income` (
  `rewardId` int(11) NOT NULL,
  `totalBusiness` decimal(15,2) NOT NULL DEFAULT 0.00,
  `firstLeg` decimal(13,2) NOT NULL DEFAULT 0.00,
  `secondLeg` decimal(12,2) NOT NULL DEFAULT 0.00,
  `otherLeg` decimal(13,2) NOT NULL DEFAULT 0.00,
  `rewardIncome` decimal(10,2) NOT NULL DEFAULT 0.00,
  `rewardName` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_reward_income`
--

INSERT INTO `meddolic_config_reward_income` (`rewardId`, `totalBusiness`, `firstLeg`, `secondLeg`, `otherLeg`, `rewardIncome`, `rewardName`) VALUES
(1, 10000.00, 4000.00, 4000.00, 2000.00, 20.00, 'EXCUTIVE'),
(2, 40000.00, 16000.00, 16000.00, 8000.00, 50.00, 'TEAM LEADER'),
(3, 50000.00, 20000.00, 20000.00, 10000.00, 100.00, 'MANAGER'),
(4, 200000.00, 80000.00, 80000.00, 40000.00, 500.00, 'DIRECTOR'),
(5, 200000.00, 80000.00, 80000.00, 40000.00, 1000.00, 'GENERAL MANAGER\n'),
(6, 500000.00, 200000.00, 200000.00, 100000.00, 2000.00, 'VICE PRESIDENT'),
(7, 4000000.00, 1600000.00, 1600000.00, 800000.00, 10000.00, 'PRESIDENT');

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_roi_list`
--

CREATE TABLE `meddolic_config_roi_list` (
  `id` int(11) NOT NULL,
  `roiPercent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `incomeDay` int(11) NOT NULL,
  `packageStatus` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_roi_list`
--

INSERT INTO `meddolic_config_roi_list` (`id`, `roiPercent`, `incomeDay`, `packageStatus`) VALUES
(1, 0.50, 20, 1),
(2, 0.75, 50, 1),
(3, 1.00, 90, 1),
(4, 1.50, 140, 1),
(5, 2.00, 200, 1),
(6, 2.50, 270, 1),
(7, 3.00, 350, 1),
(8, 4.00, 440, 1),
(9, 6.00, 540, 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_salary_income`
--

CREATE TABLE `meddolic_config_salary_income` (
  `salaryId` int(11) NOT NULL,
  `teamBusiness` decimal(10,2) NOT NULL,
  `leftBus` decimal(10,2) NOT NULL,
  `rightBus` decimal(10,2) NOT NULL,
  `income` decimal(10,2) NOT NULL,
  `weekDuration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_salary_income`
--

INSERT INTO `meddolic_config_salary_income` (`salaryId`, `teamBusiness`, `leftBus`, `rightBus`, `income`, `weekDuration`) VALUES
(1, 5000.00, 2500.00, 2500.00, 25.00, 8),
(2, 10000.00, 5000.00, 5000.00, 50.00, 10),
(3, 20000.00, 10000.00, 10000.00, 75.00, 12),
(4, 50000.00, 25000.00, 25000.00, 100.00, 15),
(5, 100000.00, 50000.00, 50000.00, 125.00, 20),
(6, 300000.00, 150000.00, 150000.00, 240.00, 25),
(7, 700000.00, 350000.00, 350000.00, 460.00, 30),
(8, 200000.00, 1000000.00, 1000000.00, 1100.00, 35),
(9, 500000.00, 2500000.00, 2500000.00, 2500.00, 40);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_support_priority`
--

CREATE TABLE `meddolic_config_support_priority` (
  `priorityId` int(11) NOT NULL,
  `priorityName` text DEFAULT NULL,
  `priorityStatus` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_support_priority`
--

INSERT INTO `meddolic_config_support_priority` (`priorityId`, `priorityName`, `priorityStatus`) VALUES
(1, 'Urgent', 1),
(2, 'High', 1),
(3, 'Normal/Minor Impact', 1),
(4, 'Low/Informational', 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_support_subject`
--

CREATE TABLE `meddolic_config_support_subject` (
  `subjectId` int(11) NOT NULL,
  `subjectName` text DEFAULT NULL,
  `subjectStatus` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meddolic_config_support_subject`
--

INSERT INTO `meddolic_config_support_subject` (`subjectId`, `subjectName`, `subjectStatus`) VALUES
(1, 'General', 1),
(2, 'Financial', 1),
(3, 'Withdrawal', 1),
(4, 'Other', 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_wallet_statement_type`
--

CREATE TABLE `meddolic_config_wallet_statement_type` (
  `wallet_statement_id` int(11) NOT NULL,
  `statement_type` text NOT NULL,
  `wallet_remark` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_wallet_statement_type`
--

INSERT INTO `meddolic_config_wallet_statement_type` (`wallet_statement_id`, `statement_type`, `wallet_remark`) VALUES
(1, 'LEVEL INCOME', 'Wallet Credited on Level Income Release.'),
(2, 'SALARY INCOME', 'Wallet Credited on Salary Income Released.'),
(3, 'DIRECT INCOME', 'Wallet Credited on Direct Income Released.'),
(4, 'PASSIVE INCOME', 'Wallet Credited on Passive Income Released'),
(5, 'FUND TRANSFER', 'Fund Wallet Debited on Fund transfer.'),
(6, 'FUND RECEIVED', 'Fund Wallet Credited on Fund Receiver by Wallet transfer.'),
(7, 'WALLET ADDED', 'Wallet Balance Added Through Online Payment.'),
(8, 'PACKAGE PURCHASE', 'Fund Wallet Debited on Package Purchase.'),
(9, 'WALLET TRANSFER', 'Main Wallet Debited on Fund Transfer to Fund Wallet.'),
(10, 'WALLET WITHDRAWAL', 'Wallet debited on Wallet Withdrawal Request'),
(11, 'WALLET WITHDRAWAL REJECTED', 'Wallet Credited on Wallet Withdrawal Request Rejected.'),
(12, 'BOOSTING PURCHASE', 'Fund Wallet Debited on Boosting Purchase.');

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_config_welcome_level_income`
--

CREATE TABLE `meddolic_config_welcome_level_income` (
  `id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `levelIncome` decimal(10,2) NOT NULL,
  `directNeed` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_config_welcome_level_income`
--

INSERT INTO `meddolic_config_welcome_level_income` (`id`, `level`, `levelIncome`, `directNeed`, `status`) VALUES
(1, 1, 1.00, 1, 1),
(2, 2, 2.00, 2, 1),
(3, 3, 3.00, 3, 1),
(4, 4, 4.00, 4, 1),
(5, 5, 5.00, 5, 1),
(6, 6, 6.00, 6, 1),
(7, 7, 7.00, 7, 1),
(8, 8, 8.00, 8, 1),
(9, 9, 9.00, 9, 1),
(10, 10, 10.00, 10, 1),
(11, 11, 11.00, 11, 1),
(12, 12, 12.00, 12, 1),
(13, 13, 13.00, 13, 1),
(14, 14, 14.00, 14, 1),
(15, 15, 15.00, 15, 1),
(16, 16, 16.00, 16, 1),
(17, 17, 17.00, 17, 1),
(18, 18, 18.00, 18, 1),
(19, 19, 19.00, 19, 1),
(20, 20, 20.00, 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_entry_details`
--

CREATE TABLE `meddolic_user_board_entry_details` (
  `entryId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `boardId` int(11) NOT NULL DEFAULT 0,
  `boardPrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `boardIncome` decimal(10,2) NOT NULL DEFAULT 0.00,
  `entryDate` datetime DEFAULT NULL,
  `boardStatus` int(11) NOT NULL DEFAULT 0 COMMENT '0-Process,1-Completed',
  `reEntryCount` int(11) NOT NULL,
  `placeholder1Id` int(11) DEFAULT NULL,
  `leg1Position` int(11) DEFAULT NULL,
  `parent1EntryId` int(11) DEFAULT NULL,
  `placeholder2Id` int(11) DEFAULT NULL,
  `leg2Position` int(11) DEFAULT NULL,
  `parent2EntryId` int(11) DEFAULT NULL,
  `placeholder3Id` int(11) DEFAULT NULL,
  `leg3Position` int(11) DEFAULT NULL,
  `parent3EntryId` int(11) DEFAULT NULL,
  `placeholder4Id` int(11) DEFAULT NULL,
  `leg4Position` int(11) DEFAULT NULL,
  `parent4EntryId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_entry_details1`
--

CREATE TABLE `meddolic_user_board_entry_details1` (
  `entryId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `boardId` int(11) NOT NULL DEFAULT 0,
  `boardPrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `boardIncome` decimal(10,2) NOT NULL DEFAULT 0.00,
  `entryDate` datetime DEFAULT NULL,
  `boardStatus` int(11) NOT NULL DEFAULT 0 COMMENT '0-Process,1-Completed',
  `reEntryCount` int(11) NOT NULL,
  `placeholder1Id` int(11) DEFAULT NULL,
  `leg1Position` int(11) DEFAULT NULL,
  `parent1EntryId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_placeholder_details`
--

CREATE TABLE `meddolic_user_board_placeholder_details` (
  `id` int(11) NOT NULL,
  `boardId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `childId` int(11) NOT NULL,
  `legPosition` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `entryId` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_placeholder_details1`
--

CREATE TABLE `meddolic_user_board_placeholder_details1` (
  `id` int(11) NOT NULL,
  `boardId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `childId` int(11) NOT NULL,
  `legPosition` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `entryId` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_tree_1`
--

CREATE TABLE `meddolic_user_board_tree_1` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `childId` int(11) DEFAULT NULL,
  `childEntryId` int(11) DEFAULT NULL,
  `legPosition` int(11) DEFAULT NULL COMMENT '1-Left,2-Middle,3-Right',
  `treeLevel` int(11) DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_tree_2`
--

CREATE TABLE `meddolic_user_board_tree_2` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `childId` int(11) DEFAULT NULL,
  `childEntryId` int(11) DEFAULT NULL,
  `legPosition` int(11) DEFAULT NULL COMMENT '1-Left,2-Middle,3-Right',
  `treeLevel` int(11) DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_tree_3`
--

CREATE TABLE `meddolic_user_board_tree_3` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `childId` int(11) DEFAULT NULL,
  `childEntryId` int(11) DEFAULT NULL,
  `legPosition` int(11) DEFAULT NULL COMMENT '1-Left,2-Middle,3-Right',
  `treeLevel` int(11) DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_tree_4`
--

CREATE TABLE `meddolic_user_board_tree_4` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `childId` int(11) DEFAULT NULL,
  `childEntryId` int(11) DEFAULT NULL,
  `legPosition` int(11) DEFAULT NULL COMMENT '1-Left,2-Middle,3-Right',
  `treeLevel` int(11) DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_board_tree_11`
--

CREATE TABLE `meddolic_user_board_tree_11` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `parentEntryId` int(11) DEFAULT NULL,
  `childId` int(11) DEFAULT NULL,
  `childEntryId` int(11) DEFAULT NULL,
  `legPosition` int(11) DEFAULT NULL COMMENT '1-Left,2-Middle,3-Right',
  `treeLevel` int(11) DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_cashback_income_details`
--

CREATE TABLE `meddolic_user_cashback_income_details` (
  `id` int(11) NOT NULL,
  `summary_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `incomeAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageAmount` int(11) NOT NULL,
  `date_time` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '1-Released,0-Flushed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_cashback_income_summary`
--

CREATE TABLE `meddolic_user_cashback_income_summary` (
  `summary_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `incomeAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `roiPercent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packagePrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cappingLimit` decimal(10,2) NOT NULL,
  `roiMaturity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageId` int(11) NOT NULL,
  `date_time` datetime DEFAULT NULL,
  `dueDate` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `roiStatus` int(11) NOT NULL DEFAULT 1 COMMENT '0= complete,\r\n1=Running,\r\n',
  `entryType` int(11) NOT NULL DEFAULT 1 COMMENT '1-Old,2-New'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_child_ids`
--

CREATE TABLE `meddolic_user_child_ids` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `child_id` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `date_time` datetime NOT NULL,
  `topup_status` int(11) NOT NULL DEFAULT 0 COMMENT '0-Not-Active,1-Active',
  `topup_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_user_child_ids`
--

INSERT INTO `meddolic_user_child_ids` (`id`, `member_id`, `child_id`, `level`, `date_time`, `topup_status`, `topup_date`) VALUES
(1, 1, 115, 1, '2026-01-02 15:21:57', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_compound_income_details`
--

CREATE TABLE `meddolic_user_compound_income_details` (
  `id` int(11) NOT NULL,
  `summary_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `incomeAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `compoundAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `compoundPercent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date_time` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1 COMMENT '1-Released,0-Flushed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_compound_income_summary`
--

CREATE TABLE `meddolic_user_compound_income_summary` (
  `summary_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `sponserId` int(11) NOT NULL,
  `loginMemberId` int(11) NOT NULL,
  `packagePrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date_time` datetime DEFAULT NULL,
  `dueDate` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_details`
--

CREATE TABLE `meddolic_user_details` (
  `member_id` int(11) NOT NULL,
  `user_id` varchar(50) DEFAULT NULL,
  `name` text NOT NULL,
  `phone` text NOT NULL,
  `email_id` text DEFAULT NULL,
  `password` text NOT NULL,
  `trnPassword` text DEFAULT NULL,
  `sponser_id` int(11) NOT NULL,
  `topup_flag` int(11) NOT NULL DEFAULT 0,
  `user_type` int(11) NOT NULL DEFAULT 2 COMMENT '1-Admin,2-Member',
  `date_time` datetime NOT NULL,
  `activation_date` datetime DEFAULT NULL,
  `fundWallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `wallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `account_status` int(11) DEFAULT 1 COMMENT '1=Active,0=InActive',
  `lastName` text DEFAULT NULL,
  `update_date` datetime DEFAULT NULL,
  `panNo` text DEFAULT NULL,
  `currentPackageAmount` int(11) NOT NULL DEFAULT 0,
  `currentPackage` int(11) NOT NULL DEFAULT 0,
  `poolEntry` int(11) NOT NULL DEFAULT 0,
  `currentSalary` int(11) NOT NULL DEFAULT 0,
  `boosterStatus` int(11) NOT NULL DEFAULT 0,
  `countryId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meddolic_user_details`
--

INSERT INTO `meddolic_user_details` (`member_id`, `user_id`, `name`, `phone`, `email_id`, `password`, `trnPassword`, `sponser_id`, `topup_flag`, `user_type`, `date_time`, `activation_date`, `fundWallet`, `wallet`, `account_status`, `lastName`, `update_date`, `panNo`, `currentPackageAmount`, `currentPackage`, `poolEntry`, `currentSalary`, `boosterStatus`, `countryId`) VALUES
(1, 'ZT112233', 'TenDollar', '7676767676', 'tenDollar@support.com', '123456', '123456', 0, 0, 1, '2021-04-27 13:13:35', NULL, 0.00, 0.00, 1, NULL, NULL, NULL, 0, 0, 0, 0, 0, NULL),
(115, 'ZT22744', 'demo', '2222222222', 'fdsfs@1234', '123456', '1', 1, 0, 2, '2026-01-02 15:21:57', NULL, 0.00, 0.00, 1, NULL, NULL, NULL, 0, 0, 0, 0, 0, 16);

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_flashout_income`
--

CREATE TABLE `meddolic_user_flashout_income` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL,
  `incomeType` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_fund_request`
--

CREATE TABLE `meddolic_user_fund_request` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `user_id` varchar(50) DEFAULT NULL,
  `requestFund` decimal(10,2) NOT NULL,
  `paymentDate` date DEFAULT NULL,
  `paymentHash` text DEFAULT NULL,
  `paymentRemark` text DEFAULT NULL,
  `transactionImage` text NOT NULL,
  `date_time` datetime NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0-Pending,1-Approved,2-Reject',
  `payment_id` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_fund_transfer_history`
--

CREATE TABLE `meddolic_user_fund_transfer_history` (
  `id` int(11) NOT NULL,
  `sender_member_id` int(11) NOT NULL,
  `receiver_member_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date_time` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_global_matrix_income`
--

CREATE TABLE `meddolic_user_global_matrix_income` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `boardIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userIncome` decimal(10,3) NOT NULL,
  `boardId` int(11) NOT NULL,
  `entryId` int(11) NOT NULL,
  `entryCount` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_income_wallet_transfer`
--

CREATE TABLE `meddolic_user_income_wallet_transfer` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `transferAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transferCharge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `depositAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transferDate` datetime DEFAULT NULL,
  `incomeWallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fundWallet` decimal(10,2) NOT NULL DEFAULT 0.00,
  `releaseDate` date DEFAULT NULL,
  `releaseStatus` int(11) NOT NULL DEFAULT 0 COMMENT '0-No,1-Yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_invest_history`
--

CREATE TABLE `meddolic_user_invest_history` (
  `investId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `sponserId` int(11) NOT NULL,
  `loginMemberId` int(11) NOT NULL,
  `investAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageId` int(11) NOT NULL,
  `nonWorkingCapping` decimal(10,2) NOT NULL,
  `workingCapping` decimal(10,2) NOT NULL,
  `summaryId` int(11) DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL,
  `date` date DEFAULT NULL,
  `investStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1-Active,\r\n2-TimeCom,\r\n3-LimitOver'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_invest_purchase_details`
--

CREATE TABLE `meddolic_user_invest_purchase_details` (
  `tempId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `loginMemberId` int(11) NOT NULL,
  `name` text DEFAULT NULL,
  `phone` text DEFAULT NULL,
  `emailId` text DEFAULT NULL,
  `packagePrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `addDate` datetime DEFAULT NULL,
  `orderId` text DEFAULT NULL,
  `priceAmount` text DEFAULT NULL,
  `priceCurrency` text DEFAULT NULL,
  `payAmount` text DEFAULT NULL,
  `payCurrency` text DEFAULT NULL,
  `amountReceived` text DEFAULT NULL,
  `paymentId` int(11) DEFAULT NULL,
  `paymentStatus` text DEFAULT NULL,
  `payAddress` text DEFAULT NULL,
  `createdTime` datetime DEFAULT NULL,
  `updateTime` datetime DEFAULT NULL,
  `purchaseId` text DEFAULT NULL,
  `actionTaken` int(11) NOT NULL DEFAULT 0 COMMENT '0-No,1-Yes',
  `actionType` int(11) NOT NULL DEFAULT 1 COMMENT '1-Invest,2-Fund Add',
  `nextPayOpen` int(11) NOT NULL DEFAULT 0 COMMENT '0-No,1-Yes'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_invest_summary`
--

CREATE TABLE `meddolic_user_invest_summary` (
  `summaryId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `totalInvest` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageId` tinyint(4) NOT NULL,
  `returnCap` tinyint(4) NOT NULL DEFAULT 3,
  `createDate` datetime DEFAULT NULL,
  `dueDate` datetime DEFAULT NULL,
  `summaryStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1-Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_level_income`
--

CREATE TABLE `meddolic_user_level_income` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `childId` int(11) NOT NULL,
  `levelPercent` decimal(10,2) NOT NULL,
  `roiIncome` decimal(10,2) NOT NULL,
  `levelIncome` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageAmount` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `packageId` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_magicalincome_income`
--

CREATE TABLE `meddolic_user_magicalincome_income` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `boardIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userIncome` decimal(10,3) NOT NULL,
  `boardId` int(11) NOT NULL,
  `entryId` int(11) NOT NULL,
  `entryCount` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_magical_income`
--

CREATE TABLE `meddolic_user_magical_income` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `boardIncome` decimal(10,3) NOT NULL DEFAULT 0.000,
  `userIncome` decimal(10,3) NOT NULL,
  `boardId` int(11) NOT NULL,
  `entryId` int(11) NOT NULL,
  `entryCount` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_package_purchase_details`
--

CREATE TABLE `meddolic_user_package_purchase_details` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `sponserId` int(11) NOT NULL,
  `loginMemberId` int(11) NOT NULL,
  `legPosition` int(11) NOT NULL,
  `packageId` int(11) NOT NULL,
  `investAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `capping` int(11) NOT NULL,
  `R_P_Point` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL,
  `purchaseStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1-Running,2-Completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_salary_achiever`
--

CREATE TABLE `meddolic_user_salary_achiever` (
  `summaryId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `salaryId` int(11) NOT NULL,
  `salaryIncome` decimal(10,2) DEFAULT 0.00,
  `incomeMonthly` decimal(10,2) NOT NULL DEFAULT 0.00,
  `primaryLeg` decimal(10,2) NOT NULL DEFAULT 0.00,
  `otherLeg` decimal(10,2) DEFAULT 0.00,
  `totalBus` decimal(10,2) NOT NULL DEFAULT 0.00,
  `dateTime` datetime DEFAULT NULL,
  `dueDate` datetime DEFAULT NULL,
  `incomeDuration` int(11) NOT NULL,
  `salaryStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1-Active,0-Over'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_salary_income`
--

CREATE TABLE `meddolic_user_salary_income` (
  `id` int(11) NOT NULL,
  `summaryId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `salaryId` int(11) NOT NULL,
  `salaryIncome` decimal(10,2) NOT NULL DEFAULT 0.00,
  `dateTime` datetime DEFAULT NULL,
  `salaryStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1=release, 0=refused'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_sponsor_income`
--

CREATE TABLE `meddolic_user_sponsor_income` (
  `id` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `childId` int(11) NOT NULL,
  `referralIncome` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packagePrice` decimal(10,2) NOT NULL DEFAULT 0.00,
  `packageId` int(11) NOT NULL,
  `dateTime` datetime DEFAULT NULL,
  `releaseStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1-Released,2-NotReleased'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_support_ticket`
--

CREATE TABLE `meddolic_user_support_ticket` (
  `ticketId` int(11) NOT NULL,
  `memberId` int(11) NOT NULL,
  `ticketCode` varchar(50) DEFAULT NULL,
  `subjectId` int(11) NOT NULL,
  `priorityId` int(11) NOT NULL,
  `ticketMessage` text DEFAULT NULL,
  `adminMessage` text DEFAULT NULL,
  `raiseDate` datetime DEFAULT NULL,
  `actionDate` datetime DEFAULT NULL,
  `ticketStatus` int(11) NOT NULL DEFAULT 1 COMMENT '1-Open,2-Processing,3-Completed',
  `actionBy` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_wallet_address_details`
--

CREATE TABLE `meddolic_user_wallet_address_details` (
  `payment_id` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `walletAddress` text DEFAULT NULL,
  `addDate` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_wallet_statement`
--

CREATE TABLE `meddolic_user_wallet_statement` (
  `wallet_st_id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `wallet_statement_id` int(11) NOT NULL,
  `deb_cr` int(11) NOT NULL,
  `amount` decimal(15,4) NOT NULL DEFAULT 0.0000,
  `date_time` datetime DEFAULT NULL,
  `trn_id` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meddolic_user_wallet_withdrawal_crypto`
--

CREATE TABLE `meddolic_user_wallet_withdrawal_crypto` (
  `id` int(11) NOT NULL,
  `member_id` int(11) NOT NULL,
  `payout_date` date DEFAULT NULL,
  `showDate` date DEFAULT NULL,
  `date_time` datetime DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `withdrawCharge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tdsCharge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `netAmount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `released` int(11) NOT NULL DEFAULT 0 COMMENT '0=Pending,1=Released,2=Processing,3=Rejected',
  `payment_date` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `walletType` text DEFAULT 'wallet',
  `cancel_by` int(11) DEFAULT NULL,
  `orderid` text DEFAULT NULL,
  `paymentId` int(11) NOT NULL,
  `txid` text DEFAULT NULL,
  `approvedDate` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `meddolic_config_board_board_income`
--
ALTER TABLE `meddolic_config_board_board_income`
  ADD PRIMARY KEY (`boardId`);

--
-- Indexes for table `meddolic_config_board_income`
--
ALTER TABLE `meddolic_config_board_income`
  ADD PRIMARY KEY (`boardId`);

--
-- Indexes for table `meddolic_config_country_list`
--
ALTER TABLE `meddolic_config_country_list`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `meddolic_config_currency_list`
--
ALTER TABLE `meddolic_config_currency_list`
  ADD PRIMARY KEY (`currency_id`);

--
-- Indexes for table `meddolic_config_level_income`
--
ALTER TABLE `meddolic_config_level_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_config_misc_setting`
--
ALTER TABLE `meddolic_config_misc_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_config_news_list`
--
ALTER TABLE `meddolic_config_news_list`
  ADD PRIMARY KEY (`newsId`);

--
-- Indexes for table `meddolic_config_package_type`
--
ALTER TABLE `meddolic_config_package_type`
  ADD PRIMARY KEY (`packageId`);

--
-- Indexes for table `meddolic_config_payment_details`
--
ALTER TABLE `meddolic_config_payment_details`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `meddolic_config_salary_income`
--
ALTER TABLE `meddolic_config_salary_income`
  ADD PRIMARY KEY (`salaryId`);

--
-- Indexes for table `meddolic_config_support_priority`
--
ALTER TABLE `meddolic_config_support_priority`
  ADD PRIMARY KEY (`priorityId`);

--
-- Indexes for table `meddolic_config_support_subject`
--
ALTER TABLE `meddolic_config_support_subject`
  ADD PRIMARY KEY (`subjectId`);

--
-- Indexes for table `meddolic_config_wallet_statement_type`
--
ALTER TABLE `meddolic_config_wallet_statement_type`
  ADD PRIMARY KEY (`wallet_statement_id`);

--
-- Indexes for table `meddolic_user_board_entry_details`
--
ALTER TABLE `meddolic_user_board_entry_details`
  ADD PRIMARY KEY (`entryId`);

--
-- Indexes for table `meddolic_user_board_entry_details1`
--
ALTER TABLE `meddolic_user_board_entry_details1`
  ADD PRIMARY KEY (`entryId`);

--
-- Indexes for table `meddolic_user_board_placeholder_details`
--
ALTER TABLE `meddolic_user_board_placeholder_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_board_placeholder_details1`
--
ALTER TABLE `meddolic_user_board_placeholder_details1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_board_tree_1`
--
ALTER TABLE `meddolic_user_board_tree_1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_board_tree_2`
--
ALTER TABLE `meddolic_user_board_tree_2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_board_tree_3`
--
ALTER TABLE `meddolic_user_board_tree_3`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_board_tree_4`
--
ALTER TABLE `meddolic_user_board_tree_4`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_board_tree_11`
--
ALTER TABLE `meddolic_user_board_tree_11`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_cashback_income_details`
--
ALTER TABLE `meddolic_user_cashback_income_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_cashback_income_summary`
--
ALTER TABLE `meddolic_user_cashback_income_summary`
  ADD PRIMARY KEY (`summary_id`);

--
-- Indexes for table `meddolic_user_child_ids`
--
ALTER TABLE `meddolic_user_child_ids`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_details`
--
ALTER TABLE `meddolic_user_details`
  ADD PRIMARY KEY (`member_id`);

--
-- Indexes for table `meddolic_user_flashout_income`
--
ALTER TABLE `meddolic_user_flashout_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_fund_request`
--
ALTER TABLE `meddolic_user_fund_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_fund_transfer_history`
--
ALTER TABLE `meddolic_user_fund_transfer_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_global_matrix_income`
--
ALTER TABLE `meddolic_user_global_matrix_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_income_wallet_transfer`
--
ALTER TABLE `meddolic_user_income_wallet_transfer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_invest_history`
--
ALTER TABLE `meddolic_user_invest_history`
  ADD PRIMARY KEY (`investId`);

--
-- Indexes for table `meddolic_user_invest_purchase_details`
--
ALTER TABLE `meddolic_user_invest_purchase_details`
  ADD PRIMARY KEY (`tempId`);

--
-- Indexes for table `meddolic_user_invest_summary`
--
ALTER TABLE `meddolic_user_invest_summary`
  ADD PRIMARY KEY (`summaryId`);

--
-- Indexes for table `meddolic_user_level_income`
--
ALTER TABLE `meddolic_user_level_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_magicalincome_income`
--
ALTER TABLE `meddolic_user_magicalincome_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_magical_income`
--
ALTER TABLE `meddolic_user_magical_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_package_purchase_details`
--
ALTER TABLE `meddolic_user_package_purchase_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_salary_achiever`
--
ALTER TABLE `meddolic_user_salary_achiever`
  ADD PRIMARY KEY (`summaryId`);

--
-- Indexes for table `meddolic_user_salary_income`
--
ALTER TABLE `meddolic_user_salary_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_sponsor_income`
--
ALTER TABLE `meddolic_user_sponsor_income`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meddolic_user_support_ticket`
--
ALTER TABLE `meddolic_user_support_ticket`
  ADD PRIMARY KEY (`ticketId`);

--
-- Indexes for table `meddolic_user_wallet_address_details`
--
ALTER TABLE `meddolic_user_wallet_address_details`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `meddolic_user_wallet_statement`
--
ALTER TABLE `meddolic_user_wallet_statement`
  ADD PRIMARY KEY (`wallet_st_id`);

--
-- Indexes for table `meddolic_user_wallet_withdrawal_crypto`
--
ALTER TABLE `meddolic_user_wallet_withdrawal_crypto`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `meddolic_config_board_board_income`
--
ALTER TABLE `meddolic_config_board_board_income`
  MODIFY `boardId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `meddolic_config_board_income`
--
ALTER TABLE `meddolic_config_board_income`
  MODIFY `boardId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `meddolic_config_country_list`
--
ALTER TABLE `meddolic_config_country_list`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=228;

--
-- AUTO_INCREMENT for table `meddolic_config_currency_list`
--
ALTER TABLE `meddolic_config_currency_list`
  MODIFY `currency_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `meddolic_config_level_income`
--
ALTER TABLE `meddolic_config_level_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `meddolic_config_misc_setting`
--
ALTER TABLE `meddolic_config_misc_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `meddolic_config_news_list`
--
ALTER TABLE `meddolic_config_news_list`
  MODIFY `newsId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `meddolic_config_package_type`
--
ALTER TABLE `meddolic_config_package_type`
  MODIFY `packageId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `meddolic_config_payment_details`
--
ALTER TABLE `meddolic_config_payment_details`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `meddolic_config_salary_income`
--
ALTER TABLE `meddolic_config_salary_income`
  MODIFY `salaryId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `meddolic_config_support_priority`
--
ALTER TABLE `meddolic_config_support_priority`
  MODIFY `priorityId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `meddolic_config_support_subject`
--
ALTER TABLE `meddolic_config_support_subject`
  MODIFY `subjectId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `meddolic_config_wallet_statement_type`
--
ALTER TABLE `meddolic_config_wallet_statement_type`
  MODIFY `wallet_statement_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `meddolic_user_board_entry_details`
--
ALTER TABLE `meddolic_user_board_entry_details`
  MODIFY `entryId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_entry_details1`
--
ALTER TABLE `meddolic_user_board_entry_details1`
  MODIFY `entryId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_placeholder_details`
--
ALTER TABLE `meddolic_user_board_placeholder_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_placeholder_details1`
--
ALTER TABLE `meddolic_user_board_placeholder_details1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_tree_1`
--
ALTER TABLE `meddolic_user_board_tree_1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_tree_2`
--
ALTER TABLE `meddolic_user_board_tree_2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_tree_3`
--
ALTER TABLE `meddolic_user_board_tree_3`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_tree_4`
--
ALTER TABLE `meddolic_user_board_tree_4`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_board_tree_11`
--
ALTER TABLE `meddolic_user_board_tree_11`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_cashback_income_details`
--
ALTER TABLE `meddolic_user_cashback_income_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_cashback_income_summary`
--
ALTER TABLE `meddolic_user_cashback_income_summary`
  MODIFY `summary_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_child_ids`
--
ALTER TABLE `meddolic_user_child_ids`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `meddolic_user_details`
--
ALTER TABLE `meddolic_user_details`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

--
-- AUTO_INCREMENT for table `meddolic_user_flashout_income`
--
ALTER TABLE `meddolic_user_flashout_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_fund_request`
--
ALTER TABLE `meddolic_user_fund_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_fund_transfer_history`
--
ALTER TABLE `meddolic_user_fund_transfer_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_global_matrix_income`
--
ALTER TABLE `meddolic_user_global_matrix_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_income_wallet_transfer`
--
ALTER TABLE `meddolic_user_income_wallet_transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_invest_history`
--
ALTER TABLE `meddolic_user_invest_history`
  MODIFY `investId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_invest_purchase_details`
--
ALTER TABLE `meddolic_user_invest_purchase_details`
  MODIFY `tempId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_invest_summary`
--
ALTER TABLE `meddolic_user_invest_summary`
  MODIFY `summaryId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_level_income`
--
ALTER TABLE `meddolic_user_level_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_magicalincome_income`
--
ALTER TABLE `meddolic_user_magicalincome_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_magical_income`
--
ALTER TABLE `meddolic_user_magical_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_package_purchase_details`
--
ALTER TABLE `meddolic_user_package_purchase_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_salary_achiever`
--
ALTER TABLE `meddolic_user_salary_achiever`
  MODIFY `summaryId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_salary_income`
--
ALTER TABLE `meddolic_user_salary_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_sponsor_income`
--
ALTER TABLE `meddolic_user_sponsor_income`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_support_ticket`
--
ALTER TABLE `meddolic_user_support_ticket`
  MODIFY `ticketId` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_wallet_address_details`
--
ALTER TABLE `meddolic_user_wallet_address_details`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_wallet_statement`
--
ALTER TABLE `meddolic_user_wallet_statement`
  MODIFY `wallet_st_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meddolic_user_wallet_withdrawal_crypto`
--
ALTER TABLE `meddolic_user_wallet_withdrawal_crypto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
