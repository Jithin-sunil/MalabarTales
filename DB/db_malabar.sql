-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 06, 2025 at 10:29 AM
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
-- Database: `db_malabar`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(60) NOT NULL,
  `admin_email` varchar(60) NOT NULL,
  `admin_password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'Stanley Ben Varghese', 'stanleybenvarghese@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(2, 'Cakes & Pastries'),
(3, 'Pickles & Condiments'),
(4, 'Crunchy Delights'),
(5, 'Traditionol meals');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(60) NOT NULL,
  `complaint_content` varchar(60) NOT NULL,
  `complaint_status` int(60) NOT NULL DEFAULT 0,
  `complaint_reply` varchar(60) NOT NULL,
  `user_id` int(11) NOT NULL,
  `complaint_date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_status`, `complaint_reply`, `user_id`, `complaint_date`) VALUES
(1, 'BANANA MISSING', 'BANANA WAS MISSING FROM THE PAYAMPORI,THAT I ORDERD LAST DAY', 1, 'ENNA s', 2, '2025-09-20'),
(2, 'not got requested item', 'quantity of food was decreased ', 1, 'ook', 2, '2025-09-25'),
(3, 'hehhehhehehehe', 'ok', 0, '', 2, '2025-10-06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_food`
--

CREATE TABLE `tbl_food` (
  `food_id` int(11) NOT NULL,
  `food_name` varchar(60) NOT NULL,
  `food_description` varchar(60) NOT NULL,
  `food_photo` varchar(60) NOT NULL,
  `food_price` int(60) NOT NULL,
  `subcategory_id` int(11) NOT NULL,
  `vendor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_food`
--

INSERT INTO `tbl_food` (`food_id`, `food_name`, `food_description`, `food_photo`, `food_price`, `subcategory_id`, `vendor_id`) VALUES
(1, 'Black forest Cake', 'KERALA SPEACIAL HOMEMADE BLACKFOREST', 'e2e8700cccd32c6b51fe2e830db8b713.jpg', 650, 1, 1),
(2, 'Black forest Cake', 'KERALA SPEACIAL HOMEMADE BLACKFOREST', 'e2e8700cccd32c6b51fe2e830db8b713.jpg', 650, 4, 1),
(3, 'Vancho ', 'A dreamy duo of vanilla and chocolate sponges, layered with ', 'VanchoCake.jpg', 950, 8, 1),
(4, 'Black forest Cake', 'Layers of rich chocolate sponge, whipped cream, and juicy ch', 'BlackForestCake.jpg', 650, 8, 1),
(6, 'Dates Cakes', 'A moist, sweet cake made with dates, offering rich flavor an', 'Dates-Cake-M2.jpg', 600, 9, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_gallery`
--

CREATE TABLE `tbl_gallery` (
  `gallery_id` int(11) NOT NULL,
  `gallery_image` varchar(100) NOT NULL,
  `food_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_gallery`
--

INSERT INTO `tbl_gallery` (`gallery_id`, `gallery_image`, `food_id`) VALUES
(2, '1719643654167[7].jpg', 1),
(3, 'VanchoCake.jpg', 3),
(4, 'BlackForestCake.jpg', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_localplace`
--

CREATE TABLE `tbl_localplace` (
  `localplace_id` int(11) NOT NULL,
  `localplace_name` varchar(60) NOT NULL,
  `place_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_localplace`
--

INSERT INTO `tbl_localplace` (`localplace_id`, `localplace_name`, `place_id`) VALUES
(1, 'Veetikuth', '5'),
(2, 'chakkalakuth', '5'),
(3, 'Thrikkaikuth', '5'),
(4, 'myladi', '6'),
(6, 'Vadakumpadam', '5');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_orderdetails`
--

CREATE TABLE `tbl_orderdetails` (
  `orderdetails_id` int(11) NOT NULL,
  `orderdetails_qty` int(60) NOT NULL DEFAULT 1,
  `orderdetails_status` int(10) NOT NULL DEFAULT 0,
  `orderhead_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_orderdetails`
--

INSERT INTO `tbl_orderdetails` (`orderdetails_id`, `orderdetails_qty`, `orderdetails_status`, `orderhead_id`, `food_id`) VALUES
(1, 1, 1, 1, 5),
(2, 1, 1, 2, 4),
(3, 1, 1, 3, 3),
(4, 1, 1, 4, 3),
(5, 1, 1, 5, 6),
(6, 1, 0, 6, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_orderhead`
--

CREATE TABLE `tbl_orderhead` (
  `orderhead_id` int(11) NOT NULL,
  `orderhead_status` int(11) NOT NULL DEFAULT 0,
  `orderhead_amount` int(11) NOT NULL,
  `orderhead_date` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_orderhead`
--

INSERT INTO `tbl_orderhead` (`orderhead_id`, `orderhead_status`, `orderhead_amount`, `orderhead_date`, `user_id`) VALUES
(1, 6, 600, '2025-10-06', 2),
(2, 6, 650, '2025-10-06', 2),
(3, 6, 950, '2025-10-06', 2),
(4, 6, 950, '2025-10-06', 2),
(5, 2, 600, '2025-10-06', 2),
(6, 0, 0, '2025-10-06', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`) VALUES
(5, 'Nilambur'),
(6, 'Chandhakunn'),
(7, 'Manjeri');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_content` varchar(100) NOT NULL,
  `rating_data` int(11) NOT NULL,
  `rating_datetime` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_content`, `rating_data`, `rating_datetime`, `user_id`, `food_id`) VALUES
(1, 'GSDDTYFYUYU1UIEEY3IUYEUI3', 5, '2025-09-20 13:30:36', 2, 0),
(3, 'enna avaratm aada indakki vechekne\n', 1, '2025-09-23 11:48:11', 1, 0),
(4, 'konathil kappelerangiya vascodigama\n', 1, '2025-09-23 11:49:09', 1, 0),
(5, 'Cake was really tasty', 5, '2025-10-06 09:37:17', 2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` int(11) NOT NULL,
  `stock_qty` int(60) NOT NULL,
  `food_id` int(11) NOT NULL,
  `stock_date` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `stock_qty`, `food_id`, `stock_date`) VALUES
(1, 12, 1, '2025-09-23'),
(2, 10, 3, '2025-09-25'),
(3, 10, 4, '2025-09-25'),
(4, 10, 5, '2025-10-06'),
(5, 33, 6, '2025-10-06');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` varchar(60) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(8, 'Cream Cakes', 2),
(9, 'Fruit Cakes', 2),
(10, 'Tarts & Pies', 2),
(11, 'Deluxe Pastries', 2),
(12, 'Classic Pastries', 2),
(13, 'Traditional Pickles', 3),
(14, 'Spicy & Special Pickles', 3),
(15, 'Sweet & Tangy Pickles', 3),
(16, 'Condiments & Sides', 3),
(17, 'Banana & Tapioca Delights', 4),
(18, 'Traditional Snacks', 4),
(19, 'Spicy Crispy Bites', 4),
(20, 'Nutty & Roasted Crunchies', 4),
(21, 'Tea Time Special', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(60) NOT NULL,
  `user_email` varchar(60) NOT NULL,
  `user_contact` varchar(60) NOT NULL,
  `user_address` varchar(60) NOT NULL,
  `localplace_id` varchar(60) NOT NULL,
  `user_password` varchar(60) NOT NULL,
  `user_photo` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_contact`, `user_address`, `localplace_id`, `user_password`, `user_photo`) VALUES
(1, 'Steeve Ben Varghes', 'steeveben@gmail.c', '9446334621', 'Kathans,Veetikuth,Nilambur po', '1', '123', '1719644134261[11].jpeg'),
(2, 'Jerin K Reji', 'jerin@gmail.com', '9633867586', 'kaleeckal,Thrikkaikuth,Nilambur', '3', '123', '1719643654167[7].jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vendor`
--

CREATE TABLE `tbl_vendor` (
  `vendor_id` int(11) NOT NULL,
  `vendor_name` varchar(60) NOT NULL,
  `vendor_email` varchar(60) NOT NULL,
  `vendor_contact` varchar(60) NOT NULL,
  `vendor_address` varchar(60) NOT NULL,
  `localplace_id` varchar(60) NOT NULL,
  `vendor_logo` varchar(60) NOT NULL,
  `vendor_proof` varchar(60) NOT NULL,
  `vendor_password` varchar(60) NOT NULL,
  `vendor_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vendor`
--

INSERT INTO `tbl_vendor` (`vendor_id`, `vendor_name`, `vendor_email`, `vendor_contact`, `vendor_address`, `localplace_id`, `vendor_logo`, `vendor_proof`, `vendor_password`, `vendor_status`) VALUES
(1, 'SheenaBenny', 'sheenabenney@gmail.com', '9846272125', 'Kathanaruparambil,Veetikuth,Nilambur', '1', 'H.png', 'steeve pottan.png', '123', 1),
(2, 'Saly Thomas', 'saly@gmail.com', '6282791886', ' bnvparambil,Vadakumpadam', '6', 'e2e8700cccd32c6b51fe2e830db8b713.jpg', 'emerald_green_scratch_paper_texture_by_mercurycode_d65kgue-3', '123', 1),
(3, 'lilly skaria', 'lilly@gmail.com', '8678677786', 'chaazhipaarackal,thrikkaikuth,nilambur', '3', '1719643858279[10].jpeg', '1719643858279[10].jpeg', '123', 1),
(4, 'Adarsh K roy', 'adarsh@gmail.com', '8747664773', 'bellariadarsh(hse)', '4', 'e2e8700cccd32c6b51fe2e830db8b713.jpg', 'emerald_green_scratch_paper_texture_by_mercurycode_d65kgue-3', '123', 1),
(5, 'Shinto Skaria', 'shinto@gmail.com', '9882722644', 'chaazhipaarackal,thrikkaikuth,nilambur', '3', 'jagathy.png', 'IMG-20220212-WA0050.jpg', '123', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_food`
--
ALTER TABLE `tbl_food`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  ADD PRIMARY KEY (`gallery_id`);

--
-- Indexes for table `tbl_localplace`
--
ALTER TABLE `tbl_localplace`
  ADD PRIMARY KEY (`localplace_id`);

--
-- Indexes for table `tbl_orderdetails`
--
ALTER TABLE `tbl_orderdetails`
  ADD PRIMARY KEY (`orderdetails_id`);

--
-- Indexes for table `tbl_orderhead`
--
ALTER TABLE `tbl_orderhead`
  ADD PRIMARY KEY (`orderhead_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  ADD PRIMARY KEY (`vendor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_food`
--
ALTER TABLE `tbl_food`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_gallery`
--
ALTER TABLE `tbl_gallery`
  MODIFY `gallery_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_localplace`
--
ALTER TABLE `tbl_localplace`
  MODIFY `localplace_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_orderdetails`
--
ALTER TABLE `tbl_orderdetails`
  MODIFY `orderdetails_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_orderhead`
--
ALTER TABLE `tbl_orderhead`
  MODIFY `orderhead_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  MODIFY `vendor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
