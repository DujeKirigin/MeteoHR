-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 26, 2026 at 02:12 PM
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
-- Database: `meteohr`
--

-- --------------------------------------------------------

--
-- Table structure for table `gradovi`
--

CREATE TABLE `gradovi` (
  `id` int(11) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `morska_postaja` varchar(100) DEFAULT NULL,
  `regija_upozorenja` varchar(100) DEFAULT NULL,
  `aktivan` tinyint(1) NOT NULL DEFAULT 1,
  `vrijeme_unosa` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gradovi`
--

INSERT INTO `gradovi` (`id`, `naziv`, `morska_postaja`, `regija_upozorenja`, `aktivan`, `vrijeme_unosa`) VALUES
(1, 'Dubrovnik', 'Dubrovnik', 'Dubrovačka regija', 1, '2026-05-23 21:37:29'),
(2, 'Rijeka', 'Opatija', 'Riječka regija', 1, '2026-05-23 21:37:29'),
(3, 'Split-Marjan', 'Split', 'Splitska regija', 1, '2026-05-23 21:37:29'),
(4, 'Sibenik', 'Šibenik', 'Sjeverna Dalmacija', 1, '2026-05-23 21:37:29'),
(5, 'Zadar', 'Zadar', 'Srednja Dalmacija', 1, '2026-05-23 21:37:29');

-- --------------------------------------------------------

--
-- Table structure for table `temperature_mora`
--

CREATE TABLE `temperature_mora` (
  `id` int(11) NOT NULL,
  `lokacija` varchar(100) NOT NULL,
  `temperatura` decimal(5,2) NOT NULL,
  `datum_vrijeme` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temperature_mora`
--

INSERT INTO `temperature_mora` (`id`, `lokacija`, `temperatura`, `datum_vrijeme`) VALUES
(1, 'Dubrovnik', 17.10, '2026-05-25 21:01:26'),
(2, 'Opatija', 18.60, '2026-05-25 21:01:26'),
(3, 'Split', 19.50, '2026-05-25 21:01:26'),
(4, 'Šibenik', 18.00, '2026-05-25 21:01:26'),
(5, 'Zadar', 18.30, '2026-05-25 21:01:26'),
(6, 'Crikvenica', 19.20, '2026-05-25 21:11:23'),
(7, 'Dubrovnik', 17.10, '2026-05-25 21:11:23'),
(8, 'Opatija', 18.60, '2026-05-25 21:11:23'),
(9, 'Split', 19.50, '2026-05-25 21:11:23'),
(10, 'Šibenik', 18.00, '2026-05-25 21:11:23'),
(11, 'Zadar', 18.30, '2026-05-25 21:11:23'),
(12, 'Dubrovnik', 19.00, '2026-05-26 13:13:58'),
(13, 'Opatija', 19.20, '2026-05-26 13:13:58'),
(14, 'Split', 18.00, '2026-05-26 13:13:58'),
(15, 'Šibenik', 19.50, '2026-05-26 13:13:58'),
(16, 'Zadar', 19.10, '2026-05-26 13:13:58'),
(17, 'Dubrovnik', 19.00, '2026-05-26 13:19:19'),
(18, 'Opatija', 19.20, '2026-05-26 13:19:19'),
(19, 'Split', 18.00, '2026-05-26 13:19:19'),
(20, 'Šibenik', 19.50, '2026-05-26 13:19:19'),
(21, 'Zadar', 19.10, '2026-05-26 13:19:19');

-- --------------------------------------------------------

--
-- Table structure for table `temperature_zraka`
--

CREATE TABLE `temperature_zraka` (
  `id` int(11) NOT NULL,
  `grad_id` int(11) NOT NULL,
  `temperatura` decimal(5,2) NOT NULL,
  `datum_vrijeme` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `temperature_zraka`
--

INSERT INTO `temperature_zraka` (`id`, `grad_id`, `temperatura`, `datum_vrijeme`) VALUES
(1, 1, 27.00, '2026-05-23 21:49:32'),
(2, 2, 22.50, '2026-05-23 21:49:32'),
(3, 3, 24.20, '2026-05-23 21:49:32'),
(4, 4, 24.00, '2026-05-23 21:49:32'),
(5, 5, 23.20, '2026-05-23 21:49:32'),
(6, 1, 27.00, '2026-05-23 21:55:06'),
(7, 2, 22.50, '2026-05-23 21:55:06'),
(8, 3, 24.20, '2026-05-23 21:55:06'),
(9, 4, 24.00, '2026-05-23 21:55:06'),
(10, 5, 23.20, '2026-05-23 21:55:06'),
(11, 1, 25.00, '2026-05-25 16:53:25'),
(12, 2, 28.50, '2026-05-25 16:53:25'),
(13, 3, 29.80, '2026-05-25 16:53:25'),
(14, 4, 29.50, '2026-05-25 16:53:25'),
(15, 5, 26.80, '2026-05-25 16:53:25'),
(16, 1, 25.00, '2026-05-25 17:34:59'),
(17, 2, 29.40, '2026-05-25 17:34:59'),
(18, 3, 30.60, '2026-05-25 17:34:59'),
(19, 4, 27.90, '2026-05-25 17:34:59'),
(20, 5, 25.40, '2026-05-25 17:34:59'),
(21, 1, 22.50, '2026-05-25 20:10:19'),
(22, 2, 27.30, '2026-05-25 20:10:19'),
(23, 3, 25.10, '2026-05-25 20:10:19'),
(24, 4, 27.90, '2026-05-25 20:10:19'),
(25, 5, 21.80, '2026-05-25 20:10:19'),
(26, 1, 22.50, '2026-05-25 20:42:09'),
(27, 2, 27.30, '2026-05-25 20:42:09'),
(28, 3, 25.10, '2026-05-25 20:42:09'),
(29, 4, 27.90, '2026-05-25 20:42:09'),
(30, 5, 21.80, '2026-05-25 20:42:09'),
(31, 1, 22.50, '2026-05-25 20:50:14'),
(32, 2, 27.30, '2026-05-25 20:50:14'),
(33, 3, 25.10, '2026-05-25 20:50:14'),
(34, 4, 27.90, '2026-05-25 20:50:14'),
(35, 5, 21.80, '2026-05-25 20:50:14'),
(36, 1, 22.50, '2026-05-25 21:01:26'),
(37, 2, 27.30, '2026-05-25 21:01:26'),
(38, 3, 25.10, '2026-05-25 21:01:26'),
(39, 4, 27.90, '2026-05-25 21:01:26'),
(40, 5, 21.80, '2026-05-25 21:01:26'),
(42, 1, 22.30, '2026-05-25 21:11:22'),
(43, 2, 24.70, '2026-05-25 21:11:22'),
(44, 3, 23.80, '2026-05-25 21:11:22'),
(45, 4, 25.60, '2026-05-25 21:11:22'),
(46, 5, 20.40, '2026-05-25 21:11:22'),
(47, 1, 31.80, '2026-05-26 13:13:57'),
(48, 2, 29.90, '2026-05-26 13:13:57'),
(49, 3, 32.20, '2026-05-26 13:13:57'),
(50, 4, 32.60, '2026-05-26 13:13:57'),
(51, 5, 24.30, '2026-05-26 13:13:57'),
(52, 1, 31.80, '2026-05-26 13:19:19'),
(53, 2, 29.90, '2026-05-26 13:19:19'),
(54, 3, 32.20, '2026-05-26 13:19:19'),
(55, 4, 32.60, '2026-05-26 13:19:19'),
(56, 5, 24.30, '2026-05-26 13:19:19');

-- --------------------------------------------------------

--
-- Table structure for table `upozorenja`
--

CREATE TABLE `upozorenja` (
  `id` int(11) NOT NULL,
  `podrucje` varchar(100) NOT NULL,
  `dogadjaj` varchar(150) NOT NULL,
  `opis` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `upozorenja`
--

INSERT INTO `upozorenja` (`id`, `podrucje`, `dogadjaj`, `opis`) VALUES
(1, 'Srednja Dalmacija', 'Žuto upozorenje za vjetar', 'Mjestimice jak sjeverozapadni vjetar. Najjači udari vjetra 35-40 čvorova  (65-75 km/h)');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gradovi`
--
ALTER TABLE `gradovi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temperature_mora`
--
ALTER TABLE `temperature_mora`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `temperature_zraka`
--
ALTER TABLE `temperature_zraka`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grad_id` (`grad_id`);

--
-- Indexes for table `upozorenja`
--
ALTER TABLE `upozorenja`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gradovi`
--
ALTER TABLE `gradovi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `temperature_mora`
--
ALTER TABLE `temperature_mora`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `temperature_zraka`
--
ALTER TABLE `temperature_zraka`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `upozorenja`
--
ALTER TABLE `upozorenja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `temperature_zraka`
--
ALTER TABLE `temperature_zraka`
  ADD CONSTRAINT `temperature_zraka_ibfk_1` FOREIGN KEY (`grad_id`) REFERENCES `gradovi` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
