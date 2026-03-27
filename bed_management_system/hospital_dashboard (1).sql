-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 26, 2026 at 09:39 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hospital_dashboard`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `allocations`
--

DROP TABLE IF EXISTS `allocations`;
CREATE TABLE IF NOT EXISTS `allocations` (
  `allocation_id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int DEFAULT NULL,
  `bed_id` int DEFAULT NULL,
  `allocation_date` date DEFAULT NULL,
  PRIMARY KEY (`allocation_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `allocations`
--

INSERT INTO `allocations` (`allocation_id`, `patient_id`, `bed_id`, `allocation_date`) VALUES
(1, 1, 1, '2026-03-01');

-- --------------------------------------------------------

--
-- Table structure for table `beds`
--

DROP TABLE IF EXISTS `beds`;
CREATE TABLE IF NOT EXISTS `beds` (
  `bed_id` int NOT NULL AUTO_INCREMENT,
  `bed_number` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ward` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bed_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Available',
  PRIMARY KEY (`bed_id`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beds`
--

INSERT INTO `beds` (`bed_id`, `bed_number`, `ward`, `bed_type`, `status`) VALUES
(1, 'B101', 'General Ward', 'Normal', 'Occupied'),
(2, 'B102', 'General Ward', 'Normal', 'Occupied'),
(3, 'B201', 'ICU', 'ICU Bed', 'Occupied'),
(4, 'B202', 'ICU', 'ICU Bed', 'Available'),
(5, 'B301', 'Private Ward', 'Private', 'Occupied'),
(6, 'B103', 'General Ward', 'Normal', 'Available'),
(7, 'B104', 'General Ward', 'Normal', 'Occupied'),
(8, 'B203', 'ICU', 'ICU Bed', 'Available'),
(9, 'B204', 'ICU', 'ICU Bed', 'Occupied'),
(10, 'B302', 'Private Ward', 'Private', 'Available'),
(11, 'B303', 'Private Ward', 'Private', 'Occupied'),
(12, 'B401', 'Maternity Ward', 'Maternity', 'Available'),
(13, 'B402', 'Maternity Ward', 'Maternity', 'Occupied'),
(14, 'B501', 'Ventilator Ward', 'Ventilator', 'Available'),
(15, 'B502', 'Ventilator Ward', 'Ventilator', 'Occupied');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

DROP TABLE IF EXISTS `patients`;
CREATE TABLE IF NOT EXISTS `patients` (
  `patient_id` int NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` int DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disease` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `bed_id` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ward` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `allocation_date` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  PRIMARY KEY (`patient_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `patient_name`, `age`, `gender`, `phone`, `disease`, `admission_date`, `bed_id`, `ward`, `allocation_date`, `status`) VALUES
(3, 'Amit Kumar', 55, 'Male', '9876512345', 'Diabetes', '2026-03-12', NULL, NULL, NULL, 'Approved'),
(4, 'Neha Verma', 25, 'Female', '9876523456', 'Malaria', '2026-03-12', NULL, NULL, NULL, 'Approved'),
(5, 'Rahul', 25, 'Male', '9876543210', 'Fever', '2026-03-12', 'B101', 'General', '2026-03-12', 'Approved'),
(6, 'Priya', 30, 'Female', '9876543222', 'Covid', '2026-03-12', 'B102', 'ICU', '2026-03-12', 'Approved'),
(7, 'Amit', 40, 'Male', '9876543333', 'Fracture', '2026-03-12', 'B103', 'Private', '2026-03-12', 'Approved'),
(8, 'ino', 40, 'Male', '9876543210', 'Fever', '2026-03-25', 'bo11', 'ICU', NULL, 'Approved'),
(14, 'info12', 40, 'Male', '9876543210', 'Fever', '2026-03-25', 'bo11', 'General', NULL, 'Approved'),
(15, 'info12', 40, 'Male', '9876543210', 'Fever', '2026-03-25', 'bo11', 'General', NULL, 'Rejected'),
(16, 'uii', 45, 'Female', '5475436792', 'bone fracture', '2026-03-04', 'b015', 'General', NULL, 'Approved'),
(17, 'yuvi', 32, 'Male', '9182374382', 'fever', '2026-03-07', 'B106', 'General', NULL, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
CREATE TABLE IF NOT EXISTS `reports` (
  `report_id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int DEFAULT NULL,
  `report_details` text COLLATE utf8mb4_unicode_ci,
  `report_date` date DEFAULT NULL,
  PRIMARY KEY (`report_id`),
  KEY `patient_id` (`patient_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `patient_id`, `report_details`, `report_date`) VALUES
(1, 1, 'Patient suffering from viral fever. Medication prescribed.', '2026-03-10'),
(2, 2, 'Dengue confirmed. Platelet count monitored.', '2026-03-11'),
(3, 3, 'Blood sugar levels high. Insulin treatment started.', '2026-03-12');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

DROP TABLE IF EXISTS `requests`;
CREATE TABLE IF NOT EXISTS `requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `bed_id` int DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `user_id`, `bed_id`, `status`) VALUES
(1, 0, 4, 'Pending'),
(2, 0, 4, 'Rejected'),
(3, 0, 5, 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `reservation_id` int NOT NULL AUTO_INCREMENT,
  `patient_id` int DEFAULT NULL,
  `bed_id` int DEFAULT NULL,
  `reservation_date` date DEFAULT NULL,
  `discharge_date` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Active',
  PRIMARY KEY (`reservation_id`),
  KEY `patient_id` (`patient_id`),
  KEY `bed_id` (`bed_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `patient_id`, `bed_id`, `reservation_date`, `discharge_date`, `status`) VALUES
(1, 1, 2, '2026-03-10', NULL, 'Active'),
(2, 2, 3, '2026-03-11', NULL, 'Active'),
(3, 3, 1, '2026-03-12', '2026-03-15', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'staff',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin123', 'admin', '2026-03-13 09:02:43'),
(2, 'doctor1', 'doctor1@gmail.com', 'doc123', 'doctor', '2026-03-13 09:02:43'),
(3, 'staff1', 'staff1@gmail.com', 'staff123', 'staff', '2026-03-13 09:02:43'),
(4, 'user', 'user123@gmail.com', 'user@123', 'staff', '2026-03-13 09:13:17'),
(5, 'user1', 'user1@gmail.com', 'user1@111', 'staff', '2026-03-13 09:33:39'),
(6, 'najc', 'nah@gmail.com', 'NAA@121', 'staff', '2026-03-25 08:04:47'),
(7, 'user1', 'user1@gmail.com', 'user1', 'staff', '2026-03-25 08:06:00');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
