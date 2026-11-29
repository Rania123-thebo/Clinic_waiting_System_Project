-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2026 at 02:57 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `clinic_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `availability` varchar(100) NOT NULL,
  `avg_minutes` int(11) NOT NULL DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialization`, `availability`, `avg_minutes`) VALUES
(1, 'Dr. Ahmed Khan', 'General Physician', 'Mon - Sat, 9 AM - 2 PM', 10),
(2, 'Dr. Sara Ali', 'Dentist', 'Mon - Fri, 10 AM - 4 PM', 15),
(3, 'Dr. Imran Shah', 'Pediatrician', 'Mon - Sat, 4 PM - 8 PM', 12);

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `age` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `phone`, `age`) VALUES
(1, 'Heer', '0302341022', 20),
(2, 'Heer', '0302341022', 20),
(3, 'rania123', '0302341033', 20),
(4, 'rania124', '0302341011', 16),
(5, 'rania', '0302341022', 56);

-- --------------------------------------------------------

--
-- Table structure for table `tokens`
--

CREATE TABLE `tokens` (
  `id` int(11) NOT NULL,
  `token_number` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `token_date` date NOT NULL,
  `token_time` time NOT NULL,
  `status` enum('Waiting','Called','Completed') NOT NULL DEFAULT 'Waiting'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tokens`
--

INSERT INTO `tokens` (`id`, `token_number`, `patient_id`, `doctor_id`, `token_date`, `token_time`, `status`) VALUES
(1, 1, 1, 3, '2026-11-03', '19:33:16', 'Completed'),
(2, 2, 2, 3, '2026-11-03', '19:36:08', 'Completed'),
(3, 3, 3, 3, '2026-11-03', '20:49:07', 'Completed'),
(4, 1, 4, 3, '2026-11-04', '13:42:59', 'Completed'),
(5, 1, 5, 2, '2026-11-05', '13:28:16', 'Waiting');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('doctor','receptionist','admin') NOT NULL,
  `doctor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `role`, `doctor_id`) VALUES
(1, 'Admin', 'admin', '$2y$12$y2cRXimUHI0c3sGKoKBBYu3MssG5wzIjE530tvks0BpaUS89bIXFu', 'admin', NULL),
(2, 'Receptionist', 'reception', '$2y$12$GunEjtiqDDO6gqZgWb4MQeI2pFxa4fbX.qLm4/pY/M0RWsTAJKXPa', 'receptionist', NULL),
(3, 'Dr. Ahmed Khan', 'ahmed', '$2y$12$2FIjp.tRWIZSpWhdKB.WjOgYor6CO4jO8c9rg8HNActqtz7YMs6Um', 'doctor', 1),
(4, 'Dr. Sara Ali', 'sara', '$2y$12$0qL7PvWz7k9zHwgRwOTJzOHB2M6sBU7srz4/52E.UzSnigOO1OHFq', 'doctor', 2),
(5, 'Dr. Imran Shah', 'imran', '$2y$12$mvlnbdXElW4rmupgs01LierNZtcXKx6b42TuIxF2/swKS.E1ZTcl6', 'doctor', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tokens`
--
ALTER TABLE `tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tokens`
--
ALTER TABLE `tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tokens`
--
ALTER TABLE `tokens`
  ADD CONSTRAINT `tokens_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`),
  ADD CONSTRAINT `tokens_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
