-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: May 04, 2026 at 04:35 PM
-- Server version: 8.0.18
-- PHP Version: 7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clothingstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblclothes`
--

DROP TABLE IF EXISTS `tblclothes`;
CREATE TABLE IF NOT EXISTS `tblclothes` (
  `item_id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `stock` int(5) DEFAULT '0',
  `brand` varchar(100) DEFAULT 'Unbranded',
  `description` text,
  `seller_username` varchar(50) DEFAULT 'admin',
  `listing_status` varchar(20) DEFAULT 'Active',
  PRIMARY KEY (`item_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tblclothes`
--

INSERT INTO `tblclothes` (`item_id`, `title`, `price`, `image_path`, `stock`, `brand`, `description`, `seller_username`, `listing_status`) VALUES
(1, 'Adidas Retro Track Jacket', '140.00', 'images/adidas_track.jpg', 2, 'Unbranded', NULL, 'Raymond Ncube', 'Active'),
(2, 'Black Leather Chelsea Boots', '180.00', 'images/black_chelsea_boots.jpg', 5, 'Unbranded', NULL, 'Joseph Moyo', 'Active'),
(3, 'Platform Suede Winter Boots', '150.00', 'images/brown_loafers.jpg', 5, 'Unbranded', NULL, 'Joseph Moyo', 'Active'),
(4, 'Basic Black Camisole Top', '45.00', 'images/camisole_top.jpg', 5, 'Unbranded', NULL, 'Sandra Dlamini', 'Active'),
(5, 'Carhartt Canvas Work Jacket', '200.00', 'images/carhartt_jacket.jpg', 4, 'Unbranded', NULL, 'Joseph Moyo', 'Active'),
(6, 'Dark Wash Wide Leg Denim', '130.00', 'images/dark_jeans.jpg', 5, 'Unbranded', NULL, 'Joseph Moyo', 'Active'),
(7, 'Washed Denim Cargo Mini Skirt', '95.00', 'images/denim_mini_skirt.jpg', 5, 'Unbranded', NULL, 'Sandra Dlamini', 'Active'),
(8, 'Dickies Vintage Work Jacket', '190.00', 'images/dickies_jacket.jpg', 3, 'Unbranded', NULL, 'Joseph Moyo', 'Active'),
(9, 'Floral Tie-Strap Mini Dress', '95.00', 'images/floral_mini.jpg', 4, 'Unbranded', NULL, 'Sandra Dlamini', 'Active'),
(10, 'Nike Air Force 1 Sneakers', '250.00', 'images/nike_af1.jpg', 4, 'Unbranded', NULL, 'Raymond Ncube', 'Active'),
(11, 'Nike Vintage Varsity Jacket', '180.00', 'images/nike_varsity.jpg', 4, 'Unbranded', NULL, 'Raymond Ncube', 'Active'),
(12, 'White Tiered Maxi Skirt', '85.00', 'images/white_skirt.jpg', 5, 'Unbranded', NULL, 'Sandra Dlamini', 'Active'),
(13, 'Classic White Crewneck T-Shirt', '50.00', 'images/white_t-shirt.jpg', 5, 'Unbranded', NULL, 'Raymond Ncube', 'Active'),
(14, 'Vintage Black Wide Leg Jeans', '120.00', 'images/wide_jean.jpg', 5, 'Unbranded', NULL, 'Joseph Moyo', 'Active'),
(15, 'Yellow Puff Sleeve Midi Dress', '110.00', 'images/yellow_dress.jpg', 3, 'Unbranded', NULL, 'Sandra Dlamini', 'Active'),
(16, 'Inter Milan Retro Jersey', '450.00', 'images/inter_milan_jersey.jpg', 2, 'Nike', 'Classic black and blue Inter Milan kit featuring the iconic Pirelli sponsor.', 'Raymond Ncube', 'Active'),
(17, 'AC Milan Retro Jersey', '450.00', 'images/ac_milan_jersey.jpg', 10, 'Adidas', 'Vintage AC Milan black away kit with red trim and Bwin sponsor.', 'Raymond Ncube', 'Active'),
(18, 'Vintage Grey Pullover Hoodie', '350.00', 'images/adidas_grey_hoodie.jpg', 8, 'Adidas', 'Classic 90s vintage grey Adidas pullover hoodie with large navy trefoil logo.', 'Raymond Ncube', 'Active'),
(19, 'Manchester United Retro Jersey', '400.00', 'images/man_utd_jersey.jpg', 3, 'Nike', 'Classic Manchester United black away kit featuring the AIG sponsor.', 'Raymond Ncube', 'Active'),
(20, 'Chunky Platform Mary Janes', '250.00', 'images/white_platform_heels.jpg', 12, 'Unbranded', 'White patent leather chunky platform heels with a Mary Jane strap.', 'Sandra Dlamini', 'Active'),
(21, 'Patent Leather Stiletto Pumps', '1200.00', 'images/ysl_black_heels.jpg', 1, 'Yves Saint Laurent', 'Authentic YSL black patent leather pointed-toe stiletto heels.', 'Sandra Dlamini', 'Active'),
(22, 'White Strappy Block Heels', '220.00', 'images/lulus_strappy_heels.jpg', 3, 'Lulus', 'Elegant white strappy sandals with a comfortable block heel and square toe.', 'Sandra Dlamini', 'Active'),
(23, 'Vintage Dark Academia Suit Set', '550.00', 'images/vintage_dark_academia.jpg', 1, 'Unbranded', 'Vintage-inspired black waistcoat and wide-leg trouser suit set, perfect for layering.', 'Joseph Moyo', 'Active'),
(24, 'Classic Black Wide-Leg Trousers', '250.00', 'images/wide_leg_trousers.png', 3, 'Unbranded', 'Essential black high-waisted wide-leg trousers for a sleek office or evening look.', 'Sandra Dlamini', 'Active'),
(25, 'Formal Black Tuxedo Jacket', '850.00', 'images/black_tux_jacket.jpg', 2, 'Unbranded', 'Classic black tuxedo blazer with a sharp lapel, perfect for formal events.', 'Joseph Moyo', 'Active'),
(26, 'Pinstripe Tailored Waistcoat', '650.00', 'images/waistcoat.jpg', 1, 'Marc Jacobs', 'Designer dark grey pinstripe waistcoat by Marc Jacobs with a tailored fit.', 'Joseph Moyo', 'Active'),
(27, 'Black Suede Platform Boots', '450.00', 'images/suede_platform_boots.jpg', 2, 'Unbranded', 'Black suede platform ankle boots with a chunky high heel and zipper closure.', 'Joseph Moyo', 'Active'),
(28, 'Pinstripe Two-Piece Suit Set', '600.00', 'images/two-piece_suit.jpg', 4, 'Unbranded', 'Matching black pinstripe set featuring a button-up vest with gold details and wide-leg trousers.', 'Joseph Moyo', 'Active'),
(29, 'Grey Acid Wash Cargo Pants', '450.00', 'images/gray_denim_cargo.jpg', 3, 'Archivegama', 'Heavyweight grey acid wash denim cargo pants featuring multiple zippered utility pockets and strap details.', 'Joseph Moyo', 'Active'),
(30, 'Classic 6-Inch Premium Boots', '1800.00', 'images/timbs.png', 1, 'Timberland', 'Authentic wheat nubuck leather Timberland 6-inch premium waterproof boots.', 'Joseph Moyo', 'Active'),
(31, 'Fort Black Safety Boots', '550.00', 'images/industrial_boots.jpg', 15, 'Fort', 'Durable black leather industrial safety boots with reinforced toe and heavy-tread sole.', 'Joseph Moyo', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `tblmessages`
--

DROP TABLE IF EXISTS `tblmessages`;
CREATE TABLE IF NOT EXISTS `tblmessages` (
  `message_id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT,
  `sender_username` varchar(50) NOT NULL,
  `receiver_username` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `sent_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) DEFAULT 'Unread',
  PRIMARY KEY (`message_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tblmessages`
--

INSERT INTO `tblmessages` (`message_id`, `sender_username`, `receiver_username`, `subject`, `body`, `sent_at`, `status`) VALUES
(1, 'Raymond Ncube', 'Admin', 'Stock update', 'increase stock number', '2026-05-03 23:22:04', 'Unread'),
(2, 'Jabulani Ndlovu', 'Raymond Ncube', 'Inquiry: Nike Air Force 1', 'Hi Raymond, do you have more stock arriving for the Nike Air Force 1 sneakers soon?', '2026-05-04 15:04:24', 'Unread'),
(3, 'Ryan Smith', 'Sandra Dlamini', 'Question about YSL Heels', 'Hi Sandra, are these heels still available in size 6?', '2026-05-04 15:10:27', 'Unread'),
(4, 'Sandra Dlamini', 'Ryan Smith', 'Re: Question about YSL Heels', 'Yes they are! They are in perfect condition.', '2026-05-04 15:10:37', 'Read'),
(5, 'Owen White', 'Joseph Moyo', 'Timberland Boots', 'Are these original Timbs?', '2026-05-04 15:11:10', 'Unread'),
(6, 'Jabulani Ndlovu', 'Joseph Moyo', 'Sizing for Chelsea Boots', 'Hey Joseph, do these boots run large or are they true to size?', '2026-05-04 15:14:07', 'Unread'),
(7, 'Joseph Moyo', 'Jabulani Ndlovu', 'Re: Sizing for Chelsea Boots', 'They are true to size! Very comfortable for daily wear.', '2026-05-04 15:14:29', 'Read'),
(8, 'Owen White', 'Sandra Dlamini', 'Trousers Material', 'Hi Sandra, are these trousers high-waisted?', '2026-05-04 15:14:54', 'Unread');

-- --------------------------------------------------------

--
-- Table structure for table `tblorders`
--

DROP TABLE IF EXISTS `tblorders`;
CREATE TABLE IF NOT EXISTS `tblorders` (
  `order_id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT,
  `buyer_name` varchar(100) NOT NULL,
  `item_id` int(6) UNSIGNED NOT NULL,
  `item_title` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `purchase_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tblorders`
--

INSERT INTO `tblorders` (`order_id`, `buyer_name`, `item_id`, `item_title`, `price`, `purchase_date`) VALUES
(1, 'Raymond Ncube', 1, 'Adidas Retro Track Jacket', '140.00', '2026-05-03 21:46:24'),
(2, 'Raymond Ncube', 1, 'Adidas Retro Track Jacket', '140.00', '2026-05-03 21:46:34'),
(3, 'Ryan Smith', 15, 'Yellow Puff Sleeve Midi Dress', '110.00', '2026-05-04 15:06:24'),
(4, 'Jabulani Ndlovu', 10, 'Nike Air Force 1 Sneakers', '250.00', '2026-05-04 15:12:25'),
(5, 'Ryan Smith', 9, 'Floral Tie-Strap Mini Dress', '95.00', '2026-05-04 15:13:04'),
(6, 'Owen White', 5, 'Carhartt Canvas Work Jacket', '200.00', '2026-05-04 15:13:20'),
(7, 'Ryan Smith', 19, 'Manchester United Retro Jersey', '400.00', '2026-05-04 15:16:03'),
(8, 'Jabulani Ndlovu', 8, 'Dickies Vintage Work Jacket', '190.00', '2026-05-04 15:16:16'),
(9, 'Owen White', 15, 'Yellow Puff Sleeve Midi Dress', '110.00', '2026-05-04 15:16:29'),
(10, 'Raymond Ncube', 30, 'Classic 6-Inch Premium Boots', '1800.00', '2026-05-04 16:34:13');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

DROP TABLE IF EXISTS `tbluser`;
CREATE TABLE IF NOT EXISTS `tbluser` (
  `user_id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `verification_status` varchar(20) DEFAULT 'Pending',
  `user_type` varchar(20) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`user_id`, `fullname`, `email`, `username`, `password_hash`, `address`, `verification_status`, `user_type`) VALUES
(1, 'Jabulani Ndlovu', 'jndlovu@gmail.com', 'jndlovu', '3f5ef294b83d498a374e6de6d4a7e68a', '12 Victoria Road Johannesburg', 'Verified', 'buyer'),
(2, 'Raymond Ncube', 'rncube@gmail.com', 'rncube', '5d26ce835016e81364e22db3a933f92b', '21 Verona Street Rosettenville', 'Verified', 'seller'),
(3, 'Ryan Smith', 'ryansmith@gmail.com', 'ryansmith', '233bc2bcef09bfea506142b9dd96fc48', '32 Stellenbosch avenue', 'Verified', 'buyer'),
(4, 'Sandra Dlamini', 'sandradlmn@gmail.com', 'sandradlmn', '8297175f24b7a6012309cbbef74a7831', '43 Tsotsi street', 'Verified', 'seller'),
(5, 'Owen White', 'owhite@gmail.com', 'owhite', '4a4b8f12fda4281b2a60be6c9be4358c', '52 Blue Valley Avenue', 'Verified', 'buyer'),
(6, 'Admin', 'admin@pastimes.co.za', 'admin@pastimes.co.za', '0192023a7bbd73250516f069df18b500', '911 Daffodil Dr Ngqeleni', 'Verified', 'admin'),
(7, 'Joseph Moyo', 'jmoyo@gmail.com', 'jmoyo', '7a44bf4a02201ce285e5e29dc7d1cd9f', '101 Developer Road, Johannesburg', 'Verified', 'seller');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
