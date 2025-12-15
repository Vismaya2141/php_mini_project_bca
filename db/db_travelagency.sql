-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2024 at 12:15 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_travelagency`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(30) NOT NULL,
  `admin_email` varchar(30) NOT NULL,
  `admin_password` varchar(30) NOT NULL,
  `admin_repassword` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`, `admin_repassword`) VALUES
(1, 'M S Vismaya', '', '', ''),
(3, '', '', 'asna@123', ''),
(4, '', '', 'vismaya@123', ''),
(5, 'Aswani', '', '', ''),
(6, 'M S Vismaya', 'vismaya@gmail.com', 'vis@123', ''),
(7, 'swathi', 'swathi123#gmail.com', 'swathi', ''),
(8, 'Thara', 'thara@gmail.com', 'thara@123', 'thara@123'),
(9, 'Anna', 'anna@gmail.com', 'anna', 'anna123'),
(10, 'Asna', 'asna@gmail.com', 'asna', 'ASNA'),
(11, 'arun', 'arun@gmail.com', 'arun', 'ARUN'),
(12, 'Aswin', 'aswingmail.com', 'asw123', 'aswin'),
(13, 'vishnu', 'vishnu@gmail.com', 'vishnu12', 'VISHNU123'),
(14, 'swathi', 'swathi12gmail.com', 'swathi', 'SWATHI'),
(17, 'VISMAYA', 'vismaya@gmail.com', 'vis123', 'vis123'),
(18, 'M S Vismaya', 'vismaya.2141@gmail.com', 'bnjhvjv', 'bnjhvjv');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_car`
--

CREATE TABLE `tbl_car` (
  `car_id` int(11) NOT NULL,
  `car_name` varchar(50) NOT NULL,
  `company_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_car`
--

INSERT INTO `tbl_car` (`car_id`, `car_name`, `company_id`) VALUES
(4, 'Innova-Crysta', 5),
(5, 'C-Class', 6),
(6, 'S-Class', 6),
(7, 'Baleno', 7),
(8, 'Ertiga', 7),
(9, 'Swift Dzire', 7),
(10, 'Celtos', 8),
(11, 'Carnival', 8),
(12, 'Sonet', 8),
(13, 'XUV 700', 9),
(14, 'Xylo', 9),
(15, 'Scorpio', 9),
(16, 'Thar', 9),
(17, 'M5', 10),
(18, 'M3', 10),
(19, 'Cameri', 5),
(20, 'Fortuner', 5),
(21, 'Hycross', 5),
(22, 'Hylux', 5),
(23, 'Innova 2.8', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(1, 'Engineer'),
(3, 'Doctor'),
(4, 'Manager'),
(6, 'Software Engineer');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_company`
--

CREATE TABLE `tbl_company` (
  `company_id` int(11) NOT NULL,
  `company_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_company`
--

INSERT INTO `tbl_company` (`company_id`, `company_name`) VALUES
(5, 'Toyota'),
(6, 'Mercedes-Benz '),
(7, 'Suzuki'),
(8, 'Kia'),
(9, 'Mahindra'),
(10, 'BMW');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(100) NOT NULL,
  `complaint_content` varchar(200) NOT NULL,
  `complaint_status` int(11) NOT NULL DEFAULT 0,
  `complaint_date` date NOT NULL,
  `complaint_reply` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_content`, `complaint_status`, `complaint_date`, `complaint_reply`, `user_id`) VALUES
(1, '', 'very bad', 1, '2024-09-28', 'thank you', 7),
(2, '', 'qwerty', 1, '2024-09-30', 'ertyhjk', 8),
(3, '', 'not good', 0, '2024-09-30', '', 7),
(4, 'tgbv', 'rwedf dbc v', 1, '2024-10-01', 'weyrjgnb', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_destination`
--

CREATE TABLE `tbl_destination` (
  `destination_id` int(11) NOT NULL,
  `destination_name` varchar(50) NOT NULL,
  `destination_photo` varchar(200) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_destination`
--

INSERT INTO `tbl_destination` (`destination_id`, `destination_name`, `destination_photo`, `place_id`) VALUES
(4, 'Fort Kochi', 'dc.jpg', 18),
(5, 'Athirapilly', 'scenery.png', 8),
(6, 'Illikkalkallu', 'dc.jpg', 15),
(7, 'Jadayupara', 'Screenshot (6).png', 16),
(8, 'Alapuzha beach', 'Screenshot (2).png', 17);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL,
  `district_img` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`, `district_img`) VALUES
(1, 'Thrissur', 'dc.jpg'),
(5, 'Ernakulam', 'dc.jpg'),
(6, 'kollam', 'dc.jpg'),
(7, 'Kottayam', 'dc.jpg'),
(8, 'Alapuzha', 'dc.jpg'),
(9, 'Ernakulam', 'dc.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(200) NOT NULL,
  `feedback_date` date NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feedback_id`, `feedback_content`, `feedback_date`, `user_id`) VALUES
(1, 'sdfghjkl', '2024-10-01', 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hotel`
--

CREATE TABLE `tbl_hotel` (
  `hotel_id` int(11) NOT NULL,
  `hotel_name` varchar(50) NOT NULL,
  `hotel_email` varchar(50) NOT NULL,
  `hotel_contact` varchar(50) NOT NULL,
  `hotel_photo` varchar(100) NOT NULL,
  `hotel_proof` varchar(100) NOT NULL,
  `hotel_password` varchar(50) NOT NULL,
  `place_id` int(11) NOT NULL,
  `hotel_status` varchar(50) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_hotel`
--

INSERT INTO `tbl_hotel` (`hotel_id`, `hotel_name`, `hotel_email`, `hotel_contact`, `hotel_photo`, `hotel_proof`, `hotel_password`, `place_id`, `hotel_status`) VALUES
(1, 'M S Vismaya', 'vismaya@gmail.com', '7594802594', 'IMG_2181.JPG', 'scenery.png', '12345', 8, 'accepted'),
(3, 'Thara', 'thara@gmail.com', '4685743213', '20231015161021_IMG_2894.JPG', '20231015161028_IMG_2897.JPG', 'thara', 15, 'rejected'),
(4, 'vismaya', 'abc@gmail.com', '13574321213', 'dc.jpg', 'scenery.png', '1234', 17, 'accepted'),
(5, 'Snowy Hotels', 'sh@gmail.com', '9854123545', 'scenery.png', 'dc.jpg', 'Snowy@12', 15, 'accepted');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hotelpackagebooking`
--

CREATE TABLE `tbl_hotelpackagebooking` (
  `book_id` int(11) NOT NULL,
  `book_date` date NOT NULL,
  `book_fromdate` date NOT NULL,
  `book_todate` date NOT NULL,
  `book_status` varchar(50) NOT NULL DEFAULT '0',
  `package_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_hotelpackagebooking`
--

INSERT INTO `tbl_hotelpackagebooking` (`book_id`, `book_date`, `book_fromdate`, `book_todate`, `book_status`, `package_id`, `user_id`) VALUES
(12, '2024-09-03', '2024-09-03', '2024-09-15', '3', 12, 8),
(13, '2024-09-05', '2024-10-02', '2024-10-14', '2', 12, 8),
(14, '2024-10-03', '2024-10-08', '2024-10-08', '3', 2, 3),
(15, '2024-10-04', '2024-10-14', '2024-10-14', '0', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_package`
--

CREATE TABLE `tbl_package` (
  `package_id` int(11) NOT NULL,
  `package_name` varchar(50) NOT NULL,
  `package_description` varchar(200) NOT NULL,
  `package_days` int(11) NOT NULL,
  `package_amount` varchar(100) NOT NULL,
  `hotel_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_package`
--

INSERT INTO `tbl_package` (`package_id`, `package_name`, `package_description`, `package_days`, `package_amount`, `hotel_id`) VALUES
(1, 'Alapuzha', 'Kerala', 0, '10000', 3),
(2, 'M S Vismaya', 'Manali', 0, '60000', 1),
(12, 'yadhu', 'dvter', 12, '9800', 4),
(13, 'Munnar', 'fbcv c', 3, '4000', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(30) NOT NULL,
  `place_pincode` int(11) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `place_pincode`, `district_id`) VALUES
(1, 'Ollur', 680306, 0),
(2, 'Kakkanad', 689412, 0),
(3, 'Mala', 680341, 0),
(4, 'Ollur', 680306, 0),
(5, 'Ollur', 680306, 0),
(6, 'nbv', 0, 0),
(7, 'Ollur', 680306, 0),
(8, 'Ollur', 680306, 1),
(11, 'pala', 12456, 0),
(12, 'pala', 144121, 0),
(13, 'pala', 215445, 0),
(14, 'Ollur', 689412, 0),
(15, 'pala', 680485, 7),
(16, 'chavara', 689412, 6),
(17, 'mavelikara', 680341, 8),
(18, 'Vytilla', 680485, 5);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_value` varchar(30) NOT NULL,
  `rating_comment` varchar(100) NOT NULL,
  `rating_date` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `agency_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_value`, `rating_comment`, `rating_date`, `user_id`, `hotel_id`, `agency_id`) VALUES
(1, '3', 'sdfh', '2024-09-26 14:30:39', 3, 1, 0),
(2, '3', 'poli sanam', '2024-09-26 14:48:24', 3, 4, 0),
(4, '4', 'nallatha', '2024-09-26 14:57:57', 3, 0, 1),
(5, '4', 'kollamm', '2024-10-04 14:48:21', 1, 4, 0),
(6, '3', 'Good', '2024-11-28 22:00:15', 2, 4, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcat_id` int(11) NOT NULL,
  `subcat_subcat` varchar(30) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcat_id`, `subcat_subcat`, `category_id`) VALUES
(1, 'mechanical', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_travelagency`
--

CREATE TABLE `tbl_travelagency` (
  `agency_id` int(11) NOT NULL,
  `agency_name` varchar(50) NOT NULL,
  `agency_email` varchar(50) NOT NULL,
  `agency_contact` varchar(50) NOT NULL,
  `agency_address` varchar(100) NOT NULL,
  `agency_logo` varchar(100) NOT NULL,
  `agency_proof` varchar(100) NOT NULL,
  `place_id` int(11) NOT NULL,
  `agency_status` varchar(50) NOT NULL DEFAULT '0',
  `agency_password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_travelagency`
--

INSERT INTO `tbl_travelagency` (`agency_id`, `agency_name`, `agency_email`, `agency_contact`, `agency_address`, `agency_logo`, `agency_proof`, `place_id`, `agency_status`, `agency_password`) VALUES
(1, 'Safari', 'safari@gmail.com', '21654321321', 'Safari,Ernakulam', 'dc.jpg', 'scenery.png', 18, 'accepted', 'Safari123@'),
(2, 'Explorer', 'explorer@gmail.com', '2213473132', 'Erattupetta', 'dc.jpg', 'scenery.png', 15, 'rejected', 'Explorer@34'),
(3, 'vismaya', 'aaa@gmail.com', '3165432132', 'd654ergdh yr67', 'dc.jpg', 'scenery.png', 18, 'accepted', '1111');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(30) NOT NULL,
  `user_contact` varchar(30) NOT NULL,
  `user_email` varchar(30) NOT NULL,
  `user_address` varchar(30) NOT NULL,
  `user_photo` varchar(30) NOT NULL,
  `user_password` varchar(30) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_contact`, `user_email`, `user_address`, `user_photo`, `user_password`, `place_id`) VALUES
(1, 'M S Vismaya', '7594802593', 'vismaya.2141@gmail.com', 'MAROTTIKKAL HOUSE OLLUR', '', 'Vismaya123', 8),
(2, 'swathi', '4685743213', 'swathi@gmail.com', 'vhfhvnb', 'Screenshot (6).png', 'Swathi@23', 15),
(3, 'Thara', '21654321321', 'thara@gmail.com', 'hill valley', 'Screenshot (2).png', 'Thara#1234', 16),
(7, 'Yadhu', '8606180925', 'yadhu@gmail.com', 'chengannur', 'scenery.png', 'Yaaaadhu2#', 17),
(8, 'vismaya', '13574351232', 'aaa@gmail.com', 'ewtr45t45t', 'dc.jpg', 'Abc@12345', 18);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vehicle`
--

CREATE TABLE `tbl_vehicle` (
  `vehicle_id` int(11) NOT NULL,
  `vehicle_details` varchar(500) NOT NULL,
  `car_id` int(11) NOT NULL,
  `vehicle_price` int(11) NOT NULL,
  `agency_id` int(11) NOT NULL,
  `vehicle_photo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vehicle`
--

INSERT INTO `tbl_vehicle` (`vehicle_id`, `vehicle_details`, `car_id`, `vehicle_price`, `agency_id`, `vehicle_photo`) VALUES
(7, '2.8/l engine,seven seater', 23, 5102, 1, 'Screenshot (3).png'),
(8, 'Seven seater,push back seats,hybrid audio system', 4, 6777, 1, 'Screenshot (5).png'),
(9, '11 seater,Panoramic sun-roof', 11, 4000, 1, 'Screenshot (2).png'),
(10, '7 seater,Sun-roof,HD Superscreen', 13, 5000, 1, 'Screenshot (5).png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vehiclebooking`
--

CREATE TABLE `tbl_vehiclebooking` (
  `vehiclebook_id` int(11) NOT NULL,
  `vehiclebook_date` date NOT NULL,
  `vehiclebook_todate` date NOT NULL,
  `vehiclebook_status` int(11) NOT NULL DEFAULT 0,
  `vehicle_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vehiclebook_fromplace` varchar(30) NOT NULL,
  `vehiclebook_toplace` varchar(30) NOT NULL,
  `vehiclebook_amount` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_vehiclebooking`
--

INSERT INTO `tbl_vehiclebooking` (`vehiclebook_id`, `vehiclebook_date`, `vehiclebook_todate`, `vehiclebook_status`, `vehicle_id`, `user_id`, `vehiclebook_fromplace`, `vehiclebook_toplace`, `vehiclebook_amount`) VALUES
(1, '2024-09-24', '2024-10-02', 0, 0, 0, '8', '18', ''),
(2, '2024-09-24', '2024-10-08', 0, 0, 8, '16', '18', ''),
(3, '2024-09-24', '2024-09-26', 0, 6, 8, '8', '15', ''),
(4, '2024-09-24', '2024-10-04', 0, 6, 8, '15', '17', ''),
(5, '2024-09-26', '2024-10-04', 0, 0, 3, '18', '15', ''),
(6, '2024-09-26', '2024-10-11', 3, 7, 3, '17', '8', '1500'),
(7, '2024-10-03', '2024-10-09', 3, 7, 7, '8', '16', '60000'),
(8, '2024-10-03', '2024-10-07', 2, 7, 7, '16', '8', ''),
(9, '2024-10-03', '2024-10-10', 1, 8, 7, '8', '17', '4000'),
(10, '2024-10-03', '2024-10-15', 1, 9, 7, '18', '17', '9800'),
(11, '2024-10-03', '2024-10-15', 0, 9, 7, '8', '18', ''),
(12, '2024-10-03', '2024-10-16', 0, 10, 3, '18', '15', ''),
(14, '2024-11-27', '2024-12-31', 0, 8, 7, '8', '16', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_car`
--
ALTER TABLE `tbl_car`
  ADD PRIMARY KEY (`car_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_company`
--
ALTER TABLE `tbl_company`
  ADD PRIMARY KEY (`company_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_destination`
--
ALTER TABLE `tbl_destination`
  ADD PRIMARY KEY (`destination_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_hotel`
--
ALTER TABLE `tbl_hotel`
  ADD PRIMARY KEY (`hotel_id`);

--
-- Indexes for table `tbl_hotelpackagebooking`
--
ALTER TABLE `tbl_hotelpackagebooking`
  ADD PRIMARY KEY (`book_id`);

--
-- Indexes for table `tbl_package`
--
ALTER TABLE `tbl_package`
  ADD PRIMARY KEY (`package_id`);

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
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcat_id`);

--
-- Indexes for table `tbl_travelagency`
--
ALTER TABLE `tbl_travelagency`
  ADD PRIMARY KEY (`agency_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `tbl_vehicle`
--
ALTER TABLE `tbl_vehicle`
  ADD PRIMARY KEY (`vehicle_id`);

--
-- Indexes for table `tbl_vehiclebooking`
--
ALTER TABLE `tbl_vehiclebooking`
  ADD PRIMARY KEY (`vehiclebook_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_car`
--
ALTER TABLE `tbl_car`
  MODIFY `car_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_company`
--
ALTER TABLE `tbl_company`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_destination`
--
ALTER TABLE `tbl_destination`
  MODIFY `destination_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_hotel`
--
ALTER TABLE `tbl_hotel`
  MODIFY `hotel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_hotelpackagebooking`
--
ALTER TABLE `tbl_hotelpackagebooking`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_package`
--
ALTER TABLE `tbl_package`
  MODIFY `package_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_travelagency`
--
ALTER TABLE `tbl_travelagency`
  MODIFY `agency_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_vehicle`
--
ALTER TABLE `tbl_vehicle`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_vehiclebooking`
--
ALTER TABLE `tbl_vehiclebooking`
  MODIFY `vehiclebook_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
