CREATE DATABASE IF NOT EXISTS un3;
USE un3;
-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 13, 2026 at 06:41 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `straycare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', '111');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `reportId` int(11) NOT NULL,
  `volunteerId` int(11) NOT NULL,
  `task` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`reportId`, `volunteerId`, `task`) VALUES
(5, 1, 'animal_rescue'),
(2, 1, 'feeding');

-- --------------------------------------------------------

--
-- Table structure for table `feeding_schedule`
--

CREATE TABLE `feeding_schedule` (
  `id` int(11) NOT NULL,
  `day` varchar(20) NOT NULL,
  `time` varchar(20) NOT NULL,
  `area` varchar(100) NOT NULL,
  `food` varchar(100) NOT NULL,
  `landmark` varchar(100) DEFAULT NULL,
  `caretakerName` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feeding_schedule`
--

INSERT INTO `feeding_schedule` (`id`, `day`, `time`, `area`, `food`, `landmark`, `caretakerName`) VALUES
(1, 'Monday', '9:00 AM', 'Mirpur', 'Dry food', 'School Gate', 'Hasan'),
(2, 'Tuesday', '4:00 PM', 'Gazipur', 'Food and water', NULL, NULL),
(3, 'Wednesday', '5:00 PM', 'Uttara', 'Wet food', NULL, NULL),
(4, 'Friday', '8:00 AM', 'Savar', 'Food and water', NULL, NULL),
(5, 'Saturday', '10:00 AM', 'Narayanganj', 'Dry food', NULL, 'Mithila'),
(6, 'Friday', '11:10 AM', 'Savar', 'Water', 'School', 'Mishel'),
(7, 'Monday', '2:00 PM', 'Kuril', 'dry food', 'AIUB gate', 'Mithila');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `animalType` varchar(30) NOT NULL,
  `otherAnimalType` varchar(30) DEFAULT NULL,
  `animalCount` int(11) NOT NULL,
  `animalCondition` varchar(20) NOT NULL,
  `area` varchar(50) NOT NULL,
  `isEmergency` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'reported'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `animalType`, `otherAnimalType`, `animalCount`, `animalCondition`, `area`, `isEmergency`, `status`) VALUES
(1, 'cow', '', 2, 'injured', 'Mirpur', 0, 'reported'),
(2, 'other', 'Dog', 4, 'sick', 'Keraniganj', 1, 'in_progress'),
(3, 'goat', '', 5, 'injured', 'Uttara', 1, 'reported'),
(4, 'cow', '', 3, 'hungry', 'Savar', 0, 'assigned'),
(5, 'sheep', '', 2, 'hungry', 'Savar', 1, 'reported'),
(6, 'other', 'Cat', 1, 'injured', 'Mirpur', 1, 'reported'),
(7, 'other', 'Dog', 1, 'sick', 'Gulsan', 0, 'reported'),
(8, 'cow', '', 1, 'injured', 'Savar', 0, 'reported'),
(9, 'buffalo', '', 1, 'injured', 'Gulsan', 0, 'reported'),
(10, 'horse', '', 1, 'hungry', 'Mirpur', 0, 'reported');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `area` varchar(100) NOT NULL,
  `status` varchar(30) NOT NULL,
  `phone` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteers`
--

INSERT INTO `volunteers` (`id`, `name`, `area`, `status`, `phone`) VALUES
(1, 'Arif', 'Mirpur', 'Available', NULL),
(2, 'Nadia', 'Uttara', 'Assigned', NULL),
(3, 'Sami', 'Savar', 'Available', NULL),
(4, 'Rafi', 'Gazipur', 'Available', NULL),
(5, 'Mithila', 'Narayanganj', 'Assigned', '01911111111'),
(6, 'Mishel', 'Mirpur', 'Available', '01927876217'),
(7, 'Raina', 'Mirpur', 'Available', '01611111111');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`reportId`,`volunteerId`),
  ADD KEY `volunteerId` (`volunteerId`);

--
-- Indexes for table `feeding_schedule`
--
ALTER TABLE `feeding_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feeding_schedule`
--
ALTER TABLE `feeding_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`reportId`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assignments_ibfk_2` FOREIGN KEY (`volunteerId`) REFERENCES `volunteers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
