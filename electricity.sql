-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2024 at 08:29 AM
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
-- Database: `electricity`
--

-- --------------------------------------------------------

--
-- Table structure for table `consumption`
--

CREATE TABLE `consumption` (
  `ID` int(11) NOT NULL,
  `Sector` varchar(50) NOT NULL,
  `Year` int(11) NOT NULL,
  `Value` decimal(15,6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consumption`
--

INSERT INTO `consumption` (`ID`, `Sector`, `Year`, `Value`) VALUES
(1, 'domestic', 2015, 7626.000000),
(2, 'domestic', 2016, 7643.000000),
(3, 'domestic', 2017, 8378.000000),
(4, 'domestic', 2018, 8331.869415),
(5, 'domestic', 2019, 7683.032554),
(6, 'domestic', 2020, 8461.311551),
(7, 'domestic', 2021, 8576.729944),
(8, 'domestic', 2022, 8733.328620),
(9, 'agricultural', 2015, 57.000000),
(10, 'agricultural', 2016, 61.000000),
(11, 'agricultural', 2017, 59.000000),
(12, 'agricultural', 2018, 61.090983),
(13, 'agricultural', 2019, 59.766414),
(14, 'agricultural', 2020, 74.602910),
(15, 'agricultural', 2021, 64.427114),
(16, 'agricultural', 2022, 55.309036),
(17, 'commercial', 2015, 6141.000000),
(18, 'commercial', 2016, 5979.000000),
(19, 'commercial', 2017, 5412.000000),
(20, 'commercial', 2018, 6082.528045),
(21, 'commercial', 2019, 6515.467827),
(22, 'commercial', 2020, 5631.653312),
(23, 'commercial', 2021, 6487.401318),
(24, 'commercial', 2022, 6585.755167),
(25, 'industrial', 2015, 2728.000000),
(26, 'industrial', 2016, 2587.000000),
(27, 'industrial', 2017, 2710.000000),
(28, 'industrial', 2018, 2765.755337),
(29, 'industrial', 2019, 2769.081876),
(30, 'industrial', 2020, 2174.784589),
(31, 'industrial', 2021, 2891.127667),
(32, 'industrial', 2022, 2919.220704);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `consumption`
--
ALTER TABLE `consumption`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `consumption`
--
ALTER TABLE `consumption`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
