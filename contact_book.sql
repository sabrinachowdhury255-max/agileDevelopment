-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2025 at 04:16 PM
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
-- Database: `contact_book`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int(11) NOT NULL,
  `contact_id` int(11) NOT NULL,
  `street` varchar(150) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `contact_id`, `street`, `city`, `state`, `postal_code`) VALUES
(12, 101, 'Telegrafvej 5A', 'Ballerup', NULL, '2750'),
(13, 101, 'Aalborgvej 12', 'Aalborg', NULL, '9000'),
(15, 103, 'Al Nahda St 22', 'Dubai', NULL, '00000'),
(17, 105, 'Park Street 32', 'Kolkata', NULL, '700016');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `country_code` varchar(6) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `group_id` int(11) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `user_id`, `name`, `phone`, `country_code`, `email`, `created_at`, `group_id`, `deleted_at`) VALUES
(40, 2, 'Aarav Shrestha', '20111001', '+45', 'aarav.shrestha@example.com', '2025-11-12 15:30:35', 1, NULL),
(41, 2, 'Maya Tamang', '20111002', '+45', 'maya.tamang@example.com', '2025-11-12 15:30:35', 2, NULL),
(42, 2, 'Suman Rai', '20111003', '+45', 'suman.rai@example.com', '2025-11-12 15:30:35', 3, NULL),
(43, 2, 'Priya Karki', '20111004', '+45', 'priya.karki@example.com', '2025-11-12 15:30:35', 1, NULL),
(44, 2, 'Anil Gurung', '20111005', '+45', 'anil.gurung@example.com', '2025-11-12 15:30:35', 4, NULL),
(45, 2, 'Sita Adhikari', '20111006', '+45', 'sita.adhikari@example.com', '2025-11-12 15:30:35', 2, NULL),
(46, 2, 'Bikash Rai', '20111007', '+45', 'bikash.rai@example.com', '2025-11-12 15:30:35', 3, NULL),
(47, 2, 'Sanjay Thapa', '20111008', '+45', 'sanjay.thapa@example.com', '2025-11-12 15:30:35', 4, NULL),
(48, 2, 'Nisha Chettri', '20111009', '+45', 'nisha.chettri@example.com', '2025-11-12 15:30:35', 1, NULL),
(49, 2, 'Dipesh Magar', '20111010', '+45', 'dipesh.magar@example.com', '2025-11-12 15:30:35', 2, NULL),
(50, 2, 'Prakash Koirala', '20111011', '+45', 'prakash.koirala@example.com', '2025-11-12 15:30:35', 3, NULL),
(51, 2, 'Sagar Lama', '20111012', '+45', 'sagar.lama@example.com', '2025-11-12 15:30:35', 4, NULL),
(52, 2, 'Nayan Shrestha', '20111013', '+45', 'nayan.shrestha@example.com', '2025-11-12 15:30:35', 1, NULL),
(53, 2, 'Bina Sharma', '20111014', '+45', 'bina.sharma@example.com', '2025-11-12 15:30:35', 2, NULL),
(54, 2, 'Ramesh KC', '20111015', '+45', 'ramesh.kc@example.com', '2025-11-12 15:30:35', 3, NULL),
(101, 5, 'Rabin Bhattarai', '47545544', '+45', 'anjaliregmi13@gmail.com', '2025-11-13 14:56:55', 4, NULL),
(103, 5, 'Jacob Adams', '447912340004', '+44', 'jacob.adams@example.com', '2025-11-13 15:00:56', 5, '2025-11-18 15:44:15'),
(105, 5, 'Lucas Nelson', '61380233404', '+61', 'lucas.nelson@example.com', '2025-11-13 15:00:56', 4, NULL),
(107, 5, 'Sebastian Mitchell', '5551230005', '+1', 'sebastian.mitchell@example.com', '2025-11-13 15:00:56', 7, NULL),
(108, 5, 'Scarlett Perez', '447912340005', '+44', 'scarlett.perez@example.com', '2025-11-13 15:00:56', 5, NULL),
(109, 5, 'Jack Roberts', '917755110005', '+91', 'jack.roberts@example.com', '2025-11-13 15:00:56', 4, NULL),
(110, 5, 'Lily Turner', '61380233405', '+61', 'lily.turner@example.com', '2025-11-13 15:00:56', 7, NULL),
(111, 5, 'Samuel Phillips', '45911230005', '+45', 'samuel.phillips@example.com', '2025-11-13 15:00:56', 6, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

CREATE TABLE `groups` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `user_id`, `name`) VALUES
(1, 4, 'Friends'),
(2, 4, 'Family'),
(3, 4, 'Work'),
(4, 5, 'Family'),
(5, 5, 'Friends'),
(6, 5, 'Business'),
(7, 5, 'Work');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Sandesh Bastola', 'sandeshbastola851@gmail.com', '$2y$10$IFVxImuOhf.qmCfQCICuau/S8yVra/.6Cm29VrySeoCPCgJYtMjze', '2025-11-05 14:49:14'),
(2, 'rabin', 'rabin@123gmail.com', '$2y$10$E5nA9IIyh8BL.8aKBOjt0uF7fKeY/jvtZSbsJbsw0msoeWlUT/bOW', '2025-11-05 14:56:49'),
(3, 'Sabrina', 'Sabrina@gmail.com', '$2y$10$CKYXUpUSmGaAl/WuLE46.O7H4SDd4cVwCELCOMB0xr2kMzHXUPZ0G', '2025-11-05 15:07:33'),
(4, 'Jack', 'jack@gmail.com', '$2y$10$.lMmwE0irNo1sY2J11A8IeBjqq7tL0USlCfmN4gn0/i9gO1HNb7H.', '2025-11-06 21:38:41'),
(5, 'Rabin Bhattarai', 'rabin703@gmail.com', '$2y$10$xakBs19YDPcpNNwKvqONfukQMBi1w5zG8cA0DrA4IqNhoOHEALpfq', '2025-11-12 15:07:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_id` (`contact_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_contacts_group` (`group_id`);

--
-- Indexes for table `groups`
--
ALTER TABLE `groups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `groups`
--
ALTER TABLE `groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `address`
--
ALTER TABLE `address`
  ADD CONSTRAINT `address_ibfk_1` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_contacts_group` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `groups`
--
ALTER TABLE `groups`
  ADD CONSTRAINT `groups_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
