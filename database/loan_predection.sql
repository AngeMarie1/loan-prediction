-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 02:05 PM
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
-- Database: `loan_predection`
--

-- --------------------------------------------------------

--
-- Table structure for table `loan_predictions`
--

CREATE TABLE `loan_predictions` (
  `id` int(11) NOT NULL,
  `applicant_name` varchar(250) NOT NULL,
  `annual_income` float NOT NULL,
  `debt_to_income_ratio` float NOT NULL,
  `credit_score` int(11) NOT NULL,
  `loan_amount` float NOT NULL,
  `interest_rate` float NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `education_level` varchar(50) DEFAULT NULL,
  `employment_status` varchar(50) DEFAULT NULL,
  `loan_purpose` varchar(50) DEFAULT NULL,
  `grade_subgrade` varchar(10) DEFAULT NULL,
  `prediction` varchar(20) DEFAULT NULL,
  `approval_probability` float DEFAULT NULL,
  `rejection_probability` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan_predictions`
--

INSERT INTO `loan_predictions` (`id`, `applicant_name`, `annual_income`, `debt_to_income_ratio`, `credit_score`, `loan_amount`, `interest_rate`, `gender`, `marital_status`, `education_level`, `employment_status`, `loan_purpose`, `grade_subgrade`, `prediction`, `approval_probability`, `rejection_probability`, `created_at`) VALUES
(1, 'ange', 5, 5, 5, 5, 7, 'Female', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'A1', 'REJECTED ❌', 33.44, 66.56, '2025-12-26 00:10:43');

-- --------------------------------------------------------

--
-- Table structure for table `predictions`
--

CREATE TABLE `predictions` (
  `id` int(11) NOT NULL,
  `applicant_name` varchar(250) NOT NULL,
  `annual_income` float NOT NULL,
  `debt_to_income_ratio` float NOT NULL,
  `credit_score` int(11) NOT NULL,
  `loan_amount` float NOT NULL,
  `interest_rate` float NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `marital_status` varchar(20) DEFAULT NULL,
  `education_level` varchar(50) DEFAULT NULL,
  `employment_status` varchar(50) DEFAULT NULL,
  `loan_purpose` varchar(50) DEFAULT NULL,
  `grade_subgrade` varchar(10) DEFAULT NULL,
  `prediction` varchar(20) DEFAULT NULL,
  `approval_probability` float DEFAULT NULL,
  `rejection_probability` float DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `predictions`
--

INSERT INTO `predictions` (`id`, `applicant_name`, `annual_income`, `debt_to_income_ratio`, `credit_score`, `loan_amount`, `interest_rate`, `gender`, `marital_status`, `education_level`, `employment_status`, `loan_purpose`, `grade_subgrade`, `prediction`, `approval_probability`, `rejection_probability`, `created_at`) VALUES
(64, 'John Doe', 45000, 0.25, 680, 5000, 12.5, 'Male', 'Single', 'Bachelor', 'Employed', 'Business', 'A1', 'REJECTED ❌', 40.5, 59.5, '2025-12-26 05:45:21'),
(65, 'Jane Smith', 60000, 0.3, 720, 8000, 10.2, 'Female', 'Married', 'Master', 'Employed', 'Home', 'B1', 'REJECTED ❌', 49.17, 50.83, '2025-12-26 05:45:21'),
(66, 'Alice Johnson', 52000, 0.28, 700, 6000, 11.5, 'Female', 'Single', 'Bachelor', 'Employed', 'Business', 'B1', 'REJECTED ❌', 30.44, 69.56, '2025-12-26 05:45:21'),
(67, 'Bob Brown', 48000, 0.2, 650, 4000, 13, 'Male', 'Married', 'Master', 'Self-Employed', 'Home', 'A1', 'APPROVED ✅', 66.66, 33.34, '2025-12-26 05:45:21'),
(68, 'Charlie Davis', 75000, 0.35, 740, 10000, 9.5, 'Male', 'Single', 'Bachelor', 'Employed', 'Business', 'A1', 'APPROVED ✅', 80.46, 19.54, '2025-12-26 05:45:21'),
(69, 'Diana Evans', 58000, 0.22, 710, 7000, 10.8, 'Female', 'Married', 'Master', 'Employed', 'Home', 'B1', 'APPROVED ✅', 83.22, 16.78, '2025-12-26 05:45:21'),
(70, 'lklklk', 9, 9, 5, 9, 9, '0', 'Single', 'Bachelor', 'Employed', 'Home', 'A1', 'REJECTED ❌', 16.69, 83.31, '2025-12-26 05:46:43'),
(71, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:16'),
(72, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:17'),
(73, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:17'),
(74, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:19'),
(75, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:19'),
(76, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:20'),
(77, 'betty', 1000, 100000, 10000, 500000, 5000, '0', 'Single', 'Bachelor', 'Self-Employed', 'Home', 'B1', 'APPROVED ✅', 96.69, 3.31, '2025-12-26 14:07:20'),
(78, 'ange', 22000, 0.68, 520, 18000, 19.5, '0', 'Single', 'Bachelor', 'Employed', 'Business', 'B1', 'REJECTED ❌', 13.01, 86.99, '2025-12-26 17:05:05'),
(79, 'ange', 22000, 0.68, 520, 18000, 19.5, '0', 'Single', 'Bachelor', 'Employed', 'Business', 'B1', 'REJECTED ❌', 13.01, 86.99, '2025-12-26 17:07:44'),
(80, 'ange', 22000, 0.68, 520, 18000, 19.5, '0', 'Single', 'Bachelor', 'Employed', 'Business', 'B1', 'REJECTED ❌', 13.01, 86.99, '2025-12-26 17:36:31'),
(81, 'ange', 22000, 0.68, 520, 18000, 19.5, '0', 'Single', 'Bachelor', 'Employed', 'Business', 'B1', 'REJECTED ❌', 13.01, 86.99, '2025-12-26 17:41:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`) VALUES
(3, 'eric', 'eric@gmail.com', '$2y$10$smYv4jXKF9qcBshTvsPdjufgIMmrrRee4tV3gD2vURvZp5PlQpgdS', '2025-12-25 23:48:54'),
(4, '25rp21695@stud.rp.ac.rw', 'irakizamarie197@gmail.com', '$2y$10$N7/S2JEE7M9Ct/A1UTbWKu8sznae5qpGiZqq6Hh99BMacYHbarPzK', '2025-12-26 14:03:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `loan_predictions`
--
ALTER TABLE `loan_predictions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `predictions`
--
ALTER TABLE `predictions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `loan_predictions`
--
ALTER TABLE `loan_predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `predictions`
--
ALTER TABLE `predictions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
