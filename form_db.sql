-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 02, 2025 at 08:01 AM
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
-- Database: `form_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(2, 'Business services'),
(3, 'public & local services'),
(5, 'vegetable'),
(6, 'color'),
(7, 'city');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`) VALUES
(5, 5, 'patato'),
(6, 6, 'red'),
(7, 6, 'green'),
(8, 7, 'delhi'),
(9, 7, 'noida'),
(10, 7, 'agra'),
(11, 7, 'mumbai'),
(12, 6, 'yellow'),
(13, 6, 'white'),
(14, 5, 'radish'),
(15, 5, 'tamato');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `companyname` varchar(255) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `jobtitle` varchar(255) DEFAULT NULL,
  `workemail` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `number` varchar(15) DEFAULT NULL,
  `annualrevenue` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `website`, `companyname`, `firstname`, `lastname`, `jobtitle`, `workemail`, `country`, `category_id`, `subcategory_id`, `number`, `annualrevenue`, `password`) VALUES
(4, 'asthaanimation.com', 'dtci', 'arti', 'gupta', 'fullstack', 'artigupta781787@gmail.com', 'canada', NULL, NULL, '7571808631', '5000-6000', '123456'),
(5, 'tecnostr.com', 'tecnoster agra', 'rohit', 'yadav', 'php developer', 'rohit@gmail.com', 'US', 6, 6, '8764785647', '10000-20000', '$2y$10$1ybGdsoPGuB4WMey5QkmFuTtySoR8G4nUY/H7hKT.2krRXyPnxQye'),
(7, 'asthaanimation.com', 'asthashikobada', 'arjun', 'gupta', 'web developer', 'arjun@gmail.com', 'US', 5, 5, '4565965o65', '2000-10000', '$2y$10$22glS0XStSAl4pysjcceiOKjgJOs6f7rOPOmcSrjUGBSTxuvU6Jam'),
(8, 'simran.com', 'simrandelhi', 'simran', 'gupta', 'java developer', 'simran@gmailcom', 'CA', NULL, NULL, '9576985797', '10000-20000', '$2y$10$eLOpd33yIuSCgTIMYcMRcOCr1tKnA8QHMM4vGhHikGGdeAXXWdDTy'),
(9, 'BUDDHU.COM', 'buddha', 'rajesh', 'gupta', 'java developer', 'buddhu@gmail.com', 'US', NULL, NULL, '9475948759', '', '$2y$10$binZI2n1o7cDeg42IHJ1VuKcB6y/5UI4fdnExohTv83GeF1/YbcJq'),
(10, 'poonam', 'poonma.com', 'pooja', 'yadav', 'php developer', 'pooja@gmail.com', 'CA', 6, 7, '3674856847', '10000-20000', '$2y$10$H6hOGeoxuuDimEABDnal.eM4F4DXXU2i6ju54VBCPiS7FVyASSySG'),
(11, 'simran.com', 'simrandelhi', 'Arti', 'gupta', 'java developer', 'gjgjgj@gmail.com', 'CA', 5, 14, '67546747', '10000-20000', '$2y$10$bZzP5WkWIiShcIyACsFo6O399yhncTdKngiKYVQbfQ740.bDxFmZa'),
(12, 'poonam', 'simrandelhi', 'Arti', 'gupta', 'php developer', 'gfjfj@gmail.com', 'CA', 6, 12, '7897896896', '10000-20000', '$2y$10$l.8DMt0I3dVhx7/OAWhq7u657E/g8Tpl.HsqtSpLjUIaFQhAfacY2'),
(13, 'aastha.com', 'poonma.com', 'Arti', 'gupta', 'php developer', 'AArti@gmail.com', 'US', 5, 15, '4578587', '10000-20000', '$2y$10$U2vxjHPoolg/ebXstuSn4uS1PoUhhISvc1KjKefv82WM6SpbHu2Da');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `workemail` (`workemail`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `subcategory_id` (`subcategory_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
