-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: database:3306
-- Generation Time: Dec 14, 2026 at 08:41 AM
-- Server version: 8.0.46
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `library_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `boeken`
--

CREATE TABLE `boeken` (
  `boek_id` int NOT NULL,
  `boek_titel` varchar(255) NOT NULL,
  `auteur` varchar(255) NOT NULL,
  `categorie` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `boeken`
--

INSERT INTO `boeken` (`boek_id`, `boek_titel`, `auteur`, `categorie`) VALUES
(1, 'DE CODERS', 'Clive Thompson', ''),
(2, 'ADELE', 'Danny White', '');

-- --------------------------------------------------------

--
-- Table structure for table `lening`
--

CREATE TABLE `lening` (
  `lening_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `boek_id` int DEFAULT NULL,
  `lening_datum` date DEFAULT (curdate()),
  `retour_datum` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lening`
--

INSERT INTO `lening` (`lening_id`, `student_id`, `boek_id`, `lening_datum`, `retour_datum`) VALUES
(1, 1234567, 12344, NULL, NULL),
(2, 1234567, 12345, NULL, NULL),
(3, 1234567, 12345, NULL, NULL),
(4, 1234567, 12345, NULL, NULL),
(5, 12345, 123456, NULL, NULL),
(6, 98765, 123, '2026-11-30', NULL),
(7, 987654, 12332, '2026-11-30', NULL),
(8, 1423567, 12345, '2026-11-30', NULL),
(9, 1423567, 12345, '2026-11-30', '2026-12-14'),
(10, 1423567, 12344, '2026-11-30', '2026-12-14'),
(11, 1423567, 12344, '2026-11-30', '2026-12-14'),
(12, 1423567, 12344, '2026-11-30', '2026-12-14'),
(13, 1423567, 12344, '2026-11-30', '2026-12-14'),
(14, 2231545, 342, '2026-11-30', '2026-12-14'),
(15, 2231456, 235667, '2026-12-03', '2026-12-17'),
(16, 9876543, 2, '2026-12-10', '2026-12-24'),
(17, 9876543, 2, '2026-12-10', '2026-12-24'),
(18, 9876543, 2, '2026-12-10', '2026-12-24'),
(19, 9876543, 2, '2026-12-10', '2026-12-24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `boeken`
--
ALTER TABLE `boeken`
  ADD PRIMARY KEY (`boek_id`);

--
-- Indexes for table `lening`
--
ALTER TABLE `lening`
  ADD PRIMARY KEY (`lening_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `boeken`
--
ALTER TABLE `boeken`
  MODIFY `boek_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lening`
--
ALTER TABLE `lening`
  MODIFY `lening_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
