-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 22, 2025 at 03:26 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `VivaFresh`
--

-- --------------------------------------------------------

--
-- Table structure for table `arkataret_pos`
--

CREATE TABLE `arkataret_pos` (
  `id` int(11) NOT NULL,
  `pos_vfs` varchar(100) NOT NULL,
  `numri_arkatareve` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `arkataret_pos`
--

INSERT INTO `arkataret_pos` (`id`, `pos_vfs`, `numri_arkatareve`) VALUES
(1, '1', 6),
(2, '2', 7),
(3, '3', 15),
(4, '4', 4),
(7, '7', 13),
(8, '8', 6),
(9, '9', 14),
(10, '10', 14),
(11, '11', 5),
(12, '12', 5),
(13, '13', 5),
(14, '14', 8),
(15, '15', 8),
(16, '16', 16),
(17, '17', 13),
(18, '18', 4),
(19, '19', 5),
(20, '20', 5),
(21, '21', 6),
(22, '22', 3),
(23, '23', 7),
(24, '24', 3),
(25, '25', 4),
(26, '26', 3),
(27, '27', 3),
(28, '28', 3),
(29, '29', 6),
(30, '30', 3),
(34, '34', 3),
(36, '36', 3),
(37, '37', 5),
(38, '38', 5),
(39, '39', 6),
(40, '40', 6),
(41, '41', 5),
(42, '42', 9),
(43, '43', 6),
(44, '44', 11),
(45, '45', 5),
(46, '46', 6),
(47, '47', 5),
(49, '49', 3),
(50, '50', 5),
(51, '51', 6),
(52, '52', 7),
(53, '53', 3),
(54, '54', 5),
(55, '55', 4),
(56, '56', 3),
(57, '57', 3),
(58, '58', 3),
(59, '59', 3),
(60, '60', 3),
(61, '61', 5),
(62, '62', 6),
(63, '63', 4),
(64, '64', 3),
(65, '65', 5),
(66, '66', 3),
(67, '67', 3),
(68, '68', 3),
(69, '69', 3),
(70, '70', 4),
(71, '71', 3),
(72, '72', 3),
(73, '73', 7),
(75, '75', 3),
(76, '76', 3),
(77, '77', 5),
(78, '78', 3),
(79, '79', 6),
(80, '80', 3),
(81, '81', 3),
(82, '82', 3),
(83, '83', 5),
(84, '84', 5),
(85, '85', 3),
(86, '86', 3),
(87, '87', 7),
(88, '88', 3),
(89, '89', 6),
(90, '90', 4),
(91, '91', 3),
(92, '92', 4),
(93, '93', 3),
(94, '94', 3),
(95, '95', 4),
(96, '96', 3),
(97, '97', 3),
(98, '98', 5),
(99, '99', 3),
(100, '100', 12),
(101, '101', 3),
(102, '102', 3),
(103, '103', 3),
(104, '104', 3),
(105, '105', 3),
(106, '106', 3),
(107, '107', 3),
(108, '108', 3),
(109, '109', 3),
(110, '110', 3),
(111, '111', 4),
(112, '112', 4),
(113, '113', 5),
(114, '114', 4),
(115, '114', 14),
(116, '116', 3),
(117, '117', 4),
(118, '118', 5),
(119, '119', 5),
(120, '120', 12),
(121, '121', 5),
(122, '122', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arkataret_pos`
--
ALTER TABLE `arkataret_pos`
  ADD PRIMARY KEY (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
