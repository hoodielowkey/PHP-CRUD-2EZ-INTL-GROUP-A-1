-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 04, 2026 at 05:00 AM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u917942772_smartsmile`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `login_time` datetime DEFAULT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'Assistant',
  `status` varchar(20) NOT NULL DEFAULT 'Active',
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `full_name`, `username`, `password`, `login_time`, `role`, `status`, `failed_attempts`, `locked_until`) VALUES
(1, 'admin', 'admin', '$2y$12$j7tjqgIjscAK7oWq/d8NG.vlm5SM8XteaGq5BuSXSRrkeXwCgIR6u', '2026-11-18 14:21:53', 'Admin', 'Active', 0, NULL),
(33, 'Rubelin Brade', 'Rubelin', '$2y$12$rpz2WBj/mCc.yU3I5OOypuRzlg/TrGuvCTmchgCISVrW1aZADtOqa', '2026-08-13 04:36:33', 'Dentist', 'Active', 0, NULL),
(34, 'Receptionist', 'receptionist', '$2y$12$JZR2qrQVCGERedfU7.a2O.s1zmTkP8ZUyLoqG4SJ1/AlzaZy.TJP6', '2026-08-13 04:38:35', 'Receptionist', 'Active', 0, NULL),
(35, 'Assistant', 'assistant', '$2y$12$3n2qGeqCPhjFqqUXfbzAqOrdy4WdWnTmiOsIeCJVrqaIrVP.LiZ9K', NULL, 'Assistant', 'Active', 0, NULL),
(36, 'Dentist', 'dentist1', '$2y$12$D6e6knl4EIpXtcT0LNgjK.BSNmGhHiL//W5giI3oOdtP9xQQY/.A.', NULL, 'Dentist', 'Active', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `appointment_datetime` datetime NOT NULL,
  `service` varchar(255) NOT NULL,
  `note` varchar(100) NOT NULL,
  `appointment_code` varchar(10) NOT NULL,
  `status` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_name`, `email`, `contact`, `appointment_datetime`, `service`, `note`, `appointment_code`, `status`, `created_at`) VALUES
(6199, 'Marilou Costales', 'mariloucostales17@gmail.com', '09358662098', '2027-03-03 09:00:00', 'Oral Surgery', '', 'APT-8522', 'pending', '2026-08-13 03:16:52'),
(6201, 'Alamasag', '', '09123213123', '2027-02-03 13:00:00', 'Periodontics', 'Medical Conditions:  / Allergies: ', 'NEW1', '', '2026-09-16 13:20:19'),
(6202, '* * * SCAM SERVICE 24/7: https://myxa.cc/ * * * hs=e61e7fb95dfc556ae83e1967e06266e1* ххх*', '2ry~e95v0d4d2y@merepost.com', '174121735486', '2026-11-10 00:00:00', '', 'Medical Conditions: xn3u77 / Allergies: avdzk2', 'NEW2', '', '2026-11-10 12:46:43');

-- --------------------------------------------------------

--
-- Table structure for table `archive`
--

CREATE TABLE `archive` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `birthdate` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `appointment_datetime` datetime NOT NULL,
  `service` varchar(50) NOT NULL,
  `note` varchar(100) NOT NULL,
  `amount_charged` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `appointment_code` varchar(10) NOT NULL,
  `status` varchar(255) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `archive`
--

INSERT INTO `archive` (`id`, `patient_name`, `birthdate`, `email`, `contact`, `appointment_datetime`, `service`, `note`, `amount_charged`, `amount_paid`, `appointment_code`, `status`, `reason`, `created_at`) VALUES
(19864, 'Jeffrey Costales', '1982-11-24', '', '', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-6831', 'Completed', '', '2025-05-14 15:03:00'),
(19865, 'Jenny Ross Costales', '2004-07-10', 'jennyrosscostales2020@gmail.com', '09501073520', '0000-00-00 00:00:00', '', '', 800.00, 800.00, 'WLKIN-D063', 'Completed', '', '2025-04-22 15:04:00'),
(19866, 'Jenny Ross Costales', '2004-07-10', 'jennyrosscostales2020@gmail.com', '09501073520', '0000-00-00 00:00:00', '', '', 1600.00, 1600.00, 'WLKIN-62F2', 'Completed', '', '2025-04-26 15:04:00'),
(19867, 'Jenny Ross Costales', '2004-07-10', 'jennyrosscostales2020@gmail.com', '09501073520', '0000-00-00 00:00:00', '', '', 2000.00, 2000.00, 'WLKIN-E03A', 'Completed', '', '2025-05-14 15:05:00'),
(19868, 'Divina Cariño', '1976-02-03', '', '09392451084', '0000-00-00 00:00:00', '', '', 3020.00, 3020.00, 'WLKIN-DD67', 'Completed', '', '2024-12-10 15:09:00'),
(19869, 'Divina Cariño', '1976-02-03', '', '09392451084', '0000-00-00 00:00:00', '', '', 800.00, 800.00, 'WLKIN-117A', 'Completed', '', '2025-02-05 15:11:00'),
(19870, 'Divina Cariño', '1976-02-03', '', '09392451084', '0000-00-00 00:00:00', '', '', 800.00, 800.00, 'WLKIN-96A7', 'Completed', '', '2025-05-07 15:11:00'),
(19871, 'Jocelyn Cando', '1971-02-11', '', '', '0000-00-00 00:00:00', '', '', 300.00, 300.00, 'WLKIN-CDE4', 'Completed', '', '2025-05-01 15:14:00'),
(19872, 'Enrique Castillo', '1968-08-19', '', '', '0000-00-00 00:00:00', '', '', 1000.00, 1000.00, 'WLKIN-5BCA', 'Completed', '', '2024-08-29 15:15:00'),
(19873, 'Mikke Joyce Campos', '1988-01-09', '', '', '0000-00-00 00:00:00', '', '', 1600.00, 1600.00, 'WLKIN-55AC', 'Completed', '', '2025-04-03 15:17:00'),
(19874, 'Rafael Corpuz', '2017-04-22', '', '', '0000-00-00 00:00:00', '', '', 700.00, 700.00, 'WLKIN-6CCD', 'Completed', '', '2025-04-03 15:19:00'),
(19875, 'April Rose Cerezo', '2003-04-01', '', '09813223304', '0000-00-00 00:00:00', '', '', 800.00, 800.00, 'WLKIN-1661', 'Completed', '', '2025-03-22 15:22:00'),
(19876, 'Jamaica Mae Caguya', '2003-06-27', '', '09506567141', '0000-00-00 00:00:00', '', '', 2600.00, 2600.00, 'WLKIN-3897', 'Completed', '', '2024-03-19 15:24:00'),
(19877, 'Christopher Cabotaje', '1988-04-29', '', '09945659344', '0000-00-00 00:00:00', '', '', 700.00, 700.00, 'WLKIN-47DA', 'Completed', '', '2025-01-20 15:27:00'),
(19878, 'Christopher Cabotaje', '1988-04-29', '', '09945659344', '0000-00-00 00:00:00', '', '', 4000.00, 4000.00, 'WLKIN-85FE', 'Completed', '', '2025-02-03 15:28:00'),
(19879, 'Leslie Callanta', '1989-05-10', '', '09095930386', '0000-00-00 00:00:00', '', '', 1300.00, 1300.00, 'WLKIN-A4AB', 'Completed', '', '2026-07-10 15:37:00'),
(19880, 'Laurence Hill Cayabyab', '2003-02-16', '', '', '0000-00-00 00:00:00', '', '', 900.00, 900.00, 'WLKIN-5D06', 'Completed', '', '2024-09-27 15:38:00'),
(19881, 'Marilou Costales', '1998-09-17', 'mariloucostales17@gmail.com', '09358662098', '0000-00-00 00:00:00', '', '', 1300.00, 1300.00, 'WLKIN-3744', 'Completed', '', '2024-07-03 15:40:00'),
(19882, 'Felicitas Cawaling', '1954-12-27', '', '09687614015', '0000-00-00 00:00:00', '', '', 20000.00, 20000.00, 'WLKIN-9297', 'Completed', '', '2024-05-15 15:41:00'),
(19883, 'Felicitas Cawaling', '1954-12-27', '', '09687614015', '0000-00-00 00:00:00', '', '', 10000.00, 10000.00, 'WLKIN-E1BA', 'Completed', '', '2024-05-27 15:43:00'),
(19884, 'Felicitas Cawaling', '1954-12-27', '', '09687614015', '0000-00-00 00:00:00', '', '', 5000.00, 5000.00, 'WLKIN-CB01', 'Completed', '', '2024-06-05 15:44:00'),
(19885, 'Felicitas Cawaling', '1954-12-27', '', '09687614015', '0000-00-00 00:00:00', '', '', 2500.00, 2500.00, 'WLKIN-D14F', 'Completed', '', '2024-07-01 15:45:00'),
(19886, 'Helen Centino', '1978-03-02', '', '09669056661', '0000-00-00 00:00:00', '', '', 2400.00, 2400.00, 'WLKIN-702C', 'Completed', '', '2024-05-21 15:46:00'),
(19887, 'Jose Rizal', '0000-00-00', '', '09123421332', '2027-03-31 15:30:00', 'Prosthodontics', 'Medical Conditions: none / Allergies: none', 0.00, 0.00, 'NEW1', 'Declined', 'asdsa', '2026-07-21 13:57:16'),
(19888, 'Jose Rizal', '0000-00-00', '', '09123421332', '2027-03-31 15:30:00', 'Prosthodontics', 'Medical Conditions: none / Allergies: none', 0.00, 0.00, 'NEW2', 'Declined', 'asds', '2026-07-21 13:57:19'),
(19889, 'Jose Rizal', '0000-00-00', '', '09123421332', '2027-03-31 15:30:00', 'Prosthodontics', 'Medical Conditions: none / Allergies: none', 0.00, 0.00, 'NEW3', 'Declined', 'sadsa', '2026-07-21 13:57:23'),
(19892, 'Carla Nicka Bautista', '2007-02-02', '', '', '0000-00-00 00:00:00', '', '', 4400.00, 4400.00, 'WLKIN-117F', 'Completed', '', '2026-02-17 12:55:00'),
(19893, 'Annalyn Basto', '1984-01-11', '', '', '0000-00-00 00:00:00', '', '', 4000.00, 4000.00, 'WLKIN-C2CD', 'Completed', '', '2026-06-01 12:59:00'),
(19894, 'Erwin Batister', '1980-12-15', 'ebatister29@gmail.com', '09211946118', '0000-00-00 00:00:00', '', '', 800.00, 800.00, 'WLKIN-BA94', 'Completed', '', '2025-08-27 13:02:00'),
(19895, 'Erwin Batister', '1980-12-15', 'ebatister29@gmail.com', '09211946118', '0000-00-00 00:00:00', '', '', 9000.00, 9000.00, 'WLKIN-6424', 'Completed', '', '2026-06-26 13:03:00'),
(19896, 'Laarnie Joy Benito', '2012-11-21', '', '09463781143', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-D6CD', 'Completed', '', '2026-07-04 13:09:00'),
(19900, 'Lorielyn Abellera', '1979-07-20', '', '', '0000-00-00 00:00:00', '', '', 1000.00, 1000.00, 'WLKIN-08C0', 'Completed', '', '2026-06-12 15:56:00'),
(19901, 'Lenard Abellera', '2006-01-02', '', '09466962740', '0000-00-00 00:00:00', '', '', 1120.00, 1120.00, 'WLKIN-648B', 'Completed', '', '2026-06-12 15:59:00'),
(19902, 'Ester Aquino', '1960-01-03', '', '', '0000-00-00 00:00:00', '', '', 1400.00, 1400.00, 'WLKIN-D0DF', 'Completed', '', '2026-06-03 16:02:00'),
(19903, 'Elsie Aspiras', '1970-02-23', '', '09856079946', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-3439', 'Completed', '', '2025-12-12 16:04:00'),
(19904, 'Elsie Aspiras', '1970-02-23', '', '09856079946', '0000-00-00 00:00:00', '', '', 1800.00, 1800.00, 'WLKIN-AB3B', 'Completed', '', '2026-05-02 16:05:00'),
(19905, 'Elsie Aspiras', '1970-02-23', '', '09856079946', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-CB9F', 'Completed', '', '2026-05-28 16:05:00'),
(19906, 'Casimiro Aspiras', '1990-11-13', '', '', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-553E', 'Completed', '', '2026-05-02 16:06:00'),
(19907, 'Nida Aquino', '1955-04-24', '', '09918918653', '0000-00-00 00:00:00', '', '', 7200.00, 7200.00, 'WLKIN-E755', 'Completed', '', '2026-04-17 16:07:00'),
(19908, 'Ryan Sean Louise Alvarez', '2011-01-19', '', '09615140416', '0000-00-00 00:00:00', '', '', 1800.00, 1800.00, 'WLKIN-B0AA', 'Completed', '', '2026-05-15 16:09:00'),
(19909, 'MA. Teresa Aranas', '1985-09-01', '', '9667998573', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-811C', 'Completed', '', '2025-02-19 17:10:00'),
(19910, 'MA. Teresa Aranas', '1985-09-01', '', '9667998573', '0000-00-00 00:00:00', '', '', 800.00, 800.00, 'WLKIN-7CCA', 'Completed', '', '2026-04-13 17:10:00'),
(19911, 'Philip Asia', '2002-03-23', '', '09460323217', '0000-00-00 00:00:00', '', '', 500.00, 500.00, 'WLKIN-5C15', 'Completed', '', '2026-02-16 16:12:00'),
(19912, 'Imelda Aquino', '1967-08-21', '', '', '0000-00-00 00:00:00', '', '', 600.00, 600.00, 'WLKIN-6FE1', 'Completed', '', '2025-10-10 16:13:00'),
(19919, 'Jose Rizal', '0000-00-00', '', '09123213213', '2027-05-21 13:00:00', 'Consultation', 'Medical Conditions:  / Allergies: ', 0.00, 0.00, 'NEWFUP1', 'Follow-up', 'sdasdsad', '2026-08-13 03:23:28'),
(19920, 'Jeffrey Amansec', '2000-01-19', '', '09150543271', '0000-00-00 00:00:00', '', '', 2000.00, 2000.00, 'WLKIN-29DD', 'Completed', '', '2026-08-13 12:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `archive_payments`
--

CREATE TABLE `archive_payments` (
  `id` int(11) NOT NULL,
  `archive_id` int(11) NOT NULL,
  `payment_date` datetime DEFAULT current_timestamp(),
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `archive_payments`
--

INSERT INTO `archive_payments` (`id`, `archive_id`, `payment_date`, `amount`, `remarks`) VALUES
(75, 19864, '2025-05-14 15:03:00', 600.00, 'Full'),
(76, 19865, '2025-04-22 15:04:00', 800.00, 'Full'),
(77, 19866, '2025-04-26 15:04:00', 1600.00, 'Full'),
(78, 19867, '2025-05-14 15:05:00', 2000.00, 'Full'),
(79, 19867, '2025-05-14 15:05:00', -200.00, 'Discount'),
(80, 19868, '2024-12-10 15:09:00', 3020.00, 'Full'),
(81, 19869, '2025-02-05 15:11:00', 800.00, 'Full'),
(82, 19870, '2025-05-07 15:11:00', 800.00, 'Full'),
(83, 19871, '2025-05-01 15:14:00', 300.00, 'Full'),
(84, 19872, '2024-08-29 15:15:00', 1000.00, 'Full'),
(85, 19873, '2025-04-03 15:17:00', 1600.00, 'Full'),
(86, 19874, '2025-04-03 15:19:00', 700.00, 'Full'),
(87, 19875, '2025-03-22 15:22:00', 800.00, 'Full'),
(88, 19876, '2024-03-19 15:24:00', 2600.00, 'Full'),
(89, 19877, '2025-01-20 15:27:00', 700.00, 'Full'),
(90, 19878, '2025-02-03 15:28:00', 4000.00, 'Full'),
(91, 19879, '2026-07-10 15:37:00', 1300.00, 'Full'),
(92, 19880, '2024-09-27 15:38:00', 900.00, 'Full'),
(93, 19881, '2024-07-03 15:40:00', 1300.00, 'Full'),
(94, 19882, '2024-05-15 15:41:00', 20000.00, 'Full'),
(95, 19883, '2024-05-27 15:43:00', 10000.00, 'Full'),
(96, 19884, '2024-06-05 15:44:00', 5000.00, 'Full'),
(97, 19885, '2024-07-01 15:45:00', 2500.00, 'Full'),
(98, 19886, '2024-05-21 15:46:00', 2400.00, 'Full'),
(102, 19892, '2026-02-17 12:55:00', 4400.00, 'Full'),
(103, 19892, '2026-02-17 12:55:00', -1000.00, 'Discount'),
(104, 19893, '2026-06-01 12:59:00', 4000.00, 'Full'),
(105, 19894, '2025-08-27 13:02:00', 800.00, 'Full'),
(106, 19895, '2026-06-26 13:03:00', 9000.00, 'Full'),
(107, 19896, '2026-07-04 13:09:00', 600.00, 'Full'),
(111, 19900, '2026-06-12 15:56:00', 1000.00, 'Full'),
(112, 19901, '2026-06-12 15:59:00', 1120.00, 'Full'),
(113, 19902, '2026-06-03 16:02:00', 1400.00, 'Full'),
(114, 19902, '2026-06-03 16:02:00', -400.00, 'Discount'),
(115, 19903, '2025-12-12 16:04:00', 600.00, 'Full'),
(116, 19904, '2026-05-02 16:05:00', 1800.00, 'Full'),
(117, 19905, '2026-05-28 16:05:00', 600.00, 'Full'),
(118, 19906, '2026-05-02 16:06:00', 600.00, 'Full'),
(119, 19907, '2026-04-17 16:07:00', 7200.00, 'Full'),
(120, 19907, '2026-04-17 16:07:00', -1800.00, 'Discount'),
(121, 19908, '2026-05-15 16:09:00', 1800.00, 'Full'),
(122, 19909, '2025-02-19 17:10:00', 600.00, 'Full'),
(123, 19910, '2026-04-13 17:10:00', 800.00, 'Full'),
(124, 19911, '2026-02-16 16:12:00', 500.00, 'Full'),
(125, 19912, '2025-10-10 16:13:00', 600.00, 'Full'),
(127, 19920, '2026-08-13 12:00:00', 2000.00, 'Full'),
(128, 19920, '2026-08-13 12:00:00', -300.00, 'Discount');

-- --------------------------------------------------------

--
-- Table structure for table `archive_procedures`
--

CREATE TABLE `archive_procedures` (
  `id` int(11) NOT NULL,
  `archive_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `archive_procedures`
--

INSERT INTO `archive_procedures` (`id`, `archive_id`, `description`, `amount`, `created_at`) VALUES
(128, 19864, 'Mobile', 600.00, '2026-07-10 07:03:50'),
(129, 19865, 'OP (mild)', 800.00, '2026-07-10 07:04:51'),
(130, 19866, 'Resto #41 & #31 Mesial & Distal', 1600.00, '2026-07-10 07:05:33'),
(131, 19867, 'Resto #42 (m)', 800.00, '2026-07-10 07:06:30'),
(132, 19867, 'Resto #32 (md)', 800.00, '2026-07-10 07:06:30'),
(133, 19867, 'Exo #46', 600.00, '2026-07-10 07:06:30'),
(134, 19868, 'OP (moderate)', 1300.00, '2026-07-10 07:10:58'),
(135, 19868, '#21 (lingual)', 800.00, '2026-07-10 07:10:58'),
(136, 19868, '#22', 800.00, '2026-07-10 07:10:58'),
(137, 19868, 'Gumtech', 120.00, '2026-07-10 07:10:58'),
(138, 19869, 'Resto Repair #21', 800.00, '2026-07-10 07:11:27'),
(139, 19870, 'Resto Refill', 800.00, '2026-07-10 07:11:52'),
(140, 19871, 'Repair', 300.00, '2026-07-10 07:14:44'),
(141, 19872, 'Exo #12 & #13', 1000.00, '2026-07-10 07:16:07'),
(142, 19873, 'OP (mild)', 800.00, '2026-07-10 07:18:09'),
(143, 19873, 'Resto #21 (m) (CL. 3)', 800.00, '2026-07-10 07:18:09'),
(144, 19874, 'Exo #46', 600.00, '2026-07-10 07:21:41'),
(145, 19874, '1 anesthesia', 100.00, '2026-07-10 07:21:41'),
(146, 19875, 'Resto #12', 800.00, '2026-07-10 07:23:00'),
(147, 19876, 'Resto #11 & #21', 1600.00, '2026-07-10 07:25:04'),
(148, 19876, '#25 (mod)', 1000.00, '2026-07-10 07:25:04'),
(149, 19877, 'Exo #12', 600.00, '2026-07-10 07:28:23'),
(150, 19877, '1 anesthesia', 100.00, '2026-07-10 07:28:23'),
(151, 19878, '↑ S units Justi A3.', 4000.00, '2026-07-10 07:36:09'),
(152, 19879, 'Exo #12 & #21', 1200.00, '2026-07-10 07:37:41'),
(153, 19879, '1 anesthesia', 100.00, '2026-07-10 07:37:41'),
(154, 19880, 'Exo #47', 600.00, '2026-07-10 07:39:05'),
(155, 19880, '1 local, 1 IAN', 300.00, '2026-07-10 07:39:05'),
(156, 19881, 'OP (moderate)', 1300.00, '2026-07-10 07:41:07'),
(157, 19882, '↑ Full Denture A3.5 N. ACE', 12000.00, '2026-07-10 07:43:17'),
(158, 19882, '↓ 4 units A3.5 N. ACE', 8000.00, '2026-07-10 07:43:17'),
(159, 19883, 'Lower Denture', 10000.00, '2026-07-10 07:44:21'),
(160, 19884, '↑ Installed', 5000.00, '2026-07-10 07:44:55'),
(161, 19885, 'Permasoft Installed', 2500.00, '2026-07-10 07:45:39'),
(162, 19886, 'OP (mild)', 800.00, '2026-07-10 07:47:31'),
(163, 19886, 'Resto #37', 800.00, '2026-07-10 07:47:31'),
(164, 19886, 'Resto #38', 800.00, '2026-07-10 07:47:31'),
(173, 19892, 'Upper Lower OP (mod)', 800.00, '2026-07-23 04:56:47'),
(174, 19892, '#28', 800.00, '2026-07-23 04:56:47'),
(175, 19892, '#27 Deep', 800.00, '2026-07-23 04:56:47'),
(176, 19892, '#35', 800.00, '2026-07-23 04:56:47'),
(177, 19892, '#37', 800.00, '2026-07-23 04:56:47'),
(178, 19892, '#38 Deep', 800.00, '2026-07-23 04:56:47'),
(179, 19892, '#36 Exo (pa abcess)', 600.00, '2026-07-23 04:56:47'),
(180, 19893, '#16 Resto', 1000.00, '2026-07-23 05:00:49'),
(181, 19893, '#17 Resto', 1000.00, '2026-07-23 05:00:49'),
(182, 19893, '#26 Resto', 1000.00, '2026-07-23 05:00:49'),
(183, 19893, '#27 For observation', 1000.00, '2026-07-23 05:00:49'),
(184, 19894, 'OP (mild)', 800.00, '2026-07-23 05:03:47'),
(185, 19895, 'Lower N.ACE Bilateral', 9000.00, '2026-07-23 05:04:22'),
(186, 19896, '#16 Exo (badly decayed)', 600.00, '2026-07-23 05:09:34'),
(190, 19900, 'Upper Lower OP (mod)', 1000.00, '2026-07-23 07:57:11'),
(191, 19901, 'Subgingival calcular deposits', 1000.00, '2026-07-23 08:01:06'),
(192, 19901, 'Gumtech', 120.00, '2026-07-23 08:01:06'),
(193, 19902, 'Denture Repair', 1800.00, '2026-07-23 08:04:03'),
(194, 19903, '#12 Exo (decayed)', 600.00, '2026-07-23 08:05:08'),
(195, 19904, 'Upper add 1 unit N.ACE', 1800.00, '2026-07-23 08:05:53'),
(196, 19905, '#38 Exo decayed', 600.00, '2026-07-23 08:06:28'),
(197, 19906, '#34 Grade 3 mobility', 600.00, '2026-07-23 08:07:26'),
(198, 19907, 'Lower flexible denture bilateral', 9000.00, '2026-07-23 08:08:36'),
(199, 19908, '#46 Resto (large class 2)', 1000.00, '2026-07-23 08:10:08'),
(200, 19908, '#47 Resto (class 1)', 800.00, '2026-07-23 08:10:08'),
(201, 19909, '#15 Exo', 600.00, '2026-07-23 08:11:17'),
(202, 19910, 'OP (mild)', 800.00, '2026-07-23 08:11:43'),
(203, 19911, '#13 Periapical x-ray', 500.00, '2026-07-23 08:12:56'),
(204, 19912, '#27 Exo', 600.00, '2026-07-23 08:13:47'),
(206, 19920, 'Consultation', 300.00, '2026-08-13 12:02:03'),
(207, 19920, 'Oral Surgery', 2000.00, '2026-08-13 12:02:03');

-- --------------------------------------------------------

--
-- Table structure for table `blocked_dates`
--

CREATE TABLE `blocked_dates` (
  `id` int(11) NOT NULL,
  `blocked_date` date NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blocked_dates`
--

INSERT INTO `blocked_dates` (`id`, `blocked_date`, `reason`, `created_at`, `created_by`) VALUES
(13, '2026-12-31', 'New Year', '2026-06-09 05:24:41', NULL),
(14, '2026-12-25', 'Christmas Day', '2026-06-09 05:25:02', NULL),
(15, '2026-06-12', 'Independence Day', '2026-06-10 06:41:40', NULL),
(27, '2026-06-30', 'Birthday Ko', '2026-06-29 09:34:22', NULL),
(37, '2026-07-01', '', '2026-06-30 02:34:53', NULL),
(42, '2026-07-02', '', '2026-07-01 01:20:07', NULL),
(43, '2026-11-01', 'All Saint\'s Day', '2026-07-01 01:22:12', NULL),
(44, '2026-11-02', 'All Saint\'s Day', '2026-07-01 01:22:28', NULL),
(46, '2026-07-22', '', '2026-07-03 01:32:00', NULL),
(47, '2026-07-24', 'Birthday Ko', '2026-07-03 01:32:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blocked_times`
--

CREATE TABLE `blocked_times` (
  `id` int(11) NOT NULL,
  `blocked_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blocked_times`
--

INSERT INTO `blocked_times` (`id`, `blocked_date`, `start_time`, `end_time`, `reason`, `created_at`, `created_by`) VALUES
(1, '2026-07-02', '12:00:00', '14:00:00', '', '2026-06-30 02:39:40', NULL),
(3, '2026-07-02', '08:00:00', '09:00:00', '', '2026-06-30 06:12:04', NULL),
(4, '2026-07-09', '13:00:00', '13:30:00', '', '2026-07-03 01:31:52', NULL),
(5, '2026-07-10', '08:00:00', '13:30:00', '', '2026-07-04 00:51:20', NULL),
(6, '2026-09-29', '14:30:00', '15:30:00', '', '2026-09-28 13:55:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `affected_data` text DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `status` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `user_id`, `username`, `action`, `affected_data`, `timestamp`, `status`) VALUES
(1547, NULL, 'admin', 'log in', 'wrong password', '2026-11-18 14:21:31', 'failed'),
(1548, NULL, 'admin', 'log in', 'none', '2026-11-18 14:21:53', 'success'),
(1549, 1, 'admin', 'log out', 'none', '2026-11-18 14:36:27', 'success');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_email`, `appointment_id`, `message`, `status`, `created_at`) VALUES
(1, 'johnwick@gmail.com', 6149, 'Your appointment (AM7QPX6QF3) has been Approved!', 'read', '2026-03-16 08:35:04'),
(2, 'johnwick@gmail.com', 6150, 'Your appointment (DZJ9FCTIXX) has been Declined!', 'read', '2026-03-16 16:32:41'),
(3, 'johnwick@gmail.com', 6151, 'Your appointment (DLV701GLZW) has been Approved!', 'read', '2026-03-17 00:17:36'),
(4, 'johnwick@gmail.com', 6152, 'Your appointment (1TP5S90FIK) has been Declined!', 'read', '2026-03-17 00:22:11'),
(5, 'johnwick@gmail.com', 6153, 'Your appointment (F6283OMFBD) has been Approved!', 'read', '2026-03-17 00:30:13'),
(6, 'johnwick@gmail.com', 6154, 'Your appointment (JKAHV3UQH6) has been Approved!', 'read', '2026-03-17 11:36:33'),
(7, 'alex.n@email.com', 6156, 'Your appointment (8APPITFGFN) has been Approved!', 'read', '2026-04-10 14:09:36'),
(8, 'johnwick@gmail.com', 6159, 'Your appointment (VIBS780XJE) has been Approved!', 'read', '2026-04-10 14:11:33'),
(9, 'johnwick@gmail.com', 6164, 'Your appointment (NIMNJQG72P) has been Approved!', 'read', '2026-04-30 10:43:11'),
(10, 'ana.cruz1047@example.com', 6166, 'Your appointment (48G9OMBRFS) has been Approved!', 'unread', '2026-04-30 10:51:38'),
(11, 'ana.torres1024@example.com', 6167, 'Your appointment (9D54UXN4O6) has been Approved!', 'unread', '2026-04-30 14:33:29'),
(12, 'alex.n@email.com', 6165, 'Your appointment (GZ7391IK4S) has been Approved!', 'unread', '2026-04-30 14:33:34'),
(13, 'carlo.garcia1001@example.com', 6170, 'Your appointment (APT-9922) has been Approved!', 'unread', '2026-05-20 13:04:56'),
(14, '2152630@gmail.com', 6173, 'Your appointment (APT-3510) has been Approved!', 'read', '2026-05-31 15:58:26'),
(15, '2152630@gmail.com', 6174, 'Your appointment (APT-8980) has been Approved!', 'read', '2026-06-09 12:13:49'),
(16, '2152630@gmail.com', 6175, 'Your appointment (APT-2728) has been Declined!', 'read', '2026-06-09 12:25:26'),
(17, '2152630@gmail.com', 6176, 'Your appointment (APT-7473) has been Approved!', 'read', '2026-06-10 14:25:29'),
(19, '2152630@gmail.com', 6177, 'Your appointment (APT-3418) has been Declined!', 'read', '2026-06-23 11:30:44'),
(20, '2152630@gmail.com', 6178, 'Your appointment (APT-6694) has been Declined!', 'read', '2026-06-23 11:30:55'),
(22, 'admin', 6180, 'Robinhood Erfe requested an appointment for Dental Checkup on Jun 24, 2026 12:00 PM. Code: APT-8285', 'read', '2026-06-23 11:32:27'),
(23, '2152630@gmail.com', 6179, 'Your appointment (APT-0009) has been Approved!', 'read', '2026-06-23 11:32:55'),
(24, '2152630@gmail.com', 6180, 'Your appointment (APT-8285) has been Declined!', 'read', '2026-06-23 11:46:41'),
(25, 'admin', 6181, 'Robinhood Erfe requested an appointment for Orthodontic Braces on Jun 25, 2026 11:00 AM. Code: APT-4296', 'read', '2026-06-23 11:47:42'),
(26, '2152630@gmail.com', 6181, 'Your appointment (APT-4296) has been Declined!', 'read', '2026-06-23 11:49:03'),
(27, 'admin', 6182, 'Robinhood Erfe requested an appointment for Orthodontic Braces on Jun 30, 2026 11:00 AM. Code: APT-8534', 'read', '2026-06-23 11:53:14'),
(28, 'admin', 6183, 'Robinhood Erfe requested an appointment for Orthodontic Braces on Jun 29, 2026 4:00 PM. Code: APT-8228', 'read', '2026-06-24 09:44:24'),
(29, 'admin', 6184, 'Robinhood Erfe requested an appointment for Orthodontic Braces on Jul 02, 2026 1:00 PM. Code: APT-3335', 'read', '2026-06-30 10:16:18'),
(30, 'admin', 6185, 'Robinhood Erfe requested an appointment for Dental Prosthesis on Jul 24, 2026 8:00 AM. Code: APT-6395', 'read', '2026-07-04 08:32:44'),
(31, '2152632@gmail.com', 6186, 'Your appointment () has been Declined!', 'unread', '2026-07-06 15:35:28'),
(32, 'toribio.jovie@gmail.com', 6187, 'Your appointment (NEW) has been Declined!', 'unread', '2026-07-06 15:54:04'),
(33, '2152630@gmail.com', 6182, 'Your appointment (APT-8534) has been Approved!', 'unread', '2026-07-06 16:09:24'),
(34, '', 6195, 'Your appointment (NEW1) has been Declined!', 'unread', '2026-07-21 13:57:16'),
(35, '', 6196, 'Your appointment (NEW2) has been Declined!', 'unread', '2026-07-21 13:57:19'),
(36, '', 6197, 'Your appointment (NEW3) has been Declined!', 'unread', '2026-07-21 13:57:23'),
(37, '', 6198, 'Your appointment (NEW1) has been Approved!', 'unread', '2026-07-30 09:27:33'),
(38, 'admin', 6199, 'Marilou Costales requested an appointment for Oral Surgery on Mar 03, 2027 9:00 AM. Code: APT-8522', 'read', '2026-08-13 03:16:52'),
(39, '2152630@gmail.com', 6200, 'Your appointment (NEW1) has been Approved!', 'unread', '2026-08-13 12:05:33');

-- --------------------------------------------------------

--
-- Table structure for table `official`
--

CREATE TABLE `official` (
  `id` int(10) UNSIGNED NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `service` varchar(255) NOT NULL,
  `appointment_code` varchar(10) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `note` varchar(100) NOT NULL,
  `appointment_datetime` datetime NOT NULL,
  `status` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `official`
--

INSERT INTO `official` (`id`, `patient_name`, `email`, `service`, `appointment_code`, `contact`, `note`, `appointment_datetime`, `status`, `created_at`) VALUES
(48, 'Jose Rizal', '2152630@gmail.com', 'Consultation', 'NEW1', '09232321312', 'Medical Conditions:  / Allergies: ', '2027-03-31 14:00:00', 'Approved', '2026-08-13 12:05:33');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `birthdate` date NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact` varchar(15) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `gender` enum('m','f') NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `login_time` datetime NOT NULL,
  `verified` enum('yes','no') NOT NULL DEFAULT 'no',
  `password` varchar(255) NOT NULL,
  `email_notifications` varchar(3) DEFAULT 'yes',
  `announcements` varchar(3) DEFAULT 'yes',
  `reminder_timing` enum('same_day','1_day','1_week') DEFAULT '1_day',
  `email_reminders` varchar(3) DEFAULT 'yes',
  `medical_history_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `patient_name`, `birthdate`, `email`, `contact`, `address`, `gender`, `created_at`, `login_time`, `verified`, `password`, `email_notifications`, `announcements`, `reminder_timing`, `email_reminders`, `medical_history_image`) VALUES
(101, 'Jeffrey Amansec', '2000-01-19', NULL, '09150543271', 'Nibaliw East, San Fabian, Pangasinan', 'm', '2026-07-07 06:40:34', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(102, 'Mariane Alibuyog', '2013-05-06', NULL, '09308450205', 'Labney, San Jacinto, Pangasinan', 'f', '2026-07-07 06:57:57', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(103, 'Lestevell Abellera', '2004-04-25', NULL, '09920471543', '1329, Russia St. Bonuan, Binloc, D.G', 'f', '2026-07-07 07:02:37', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(104, 'Lovie Abellera', '2008-02-12', NULL, '09073767343', '1329, Russia St. Bonuan, Binloc, D.G', 'f', '2026-07-07 07:04:17', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(105, 'Abegail Aquino', '1994-04-20', NULL, NULL, 'Mabilao', 'f', '2026-07-07 07:05:58', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(106, 'Marc Jarvis Aranas', '2016-03-13', NULL, NULL, 'Lipit, San Fabian, Pangasinan', 'm', '2026-07-07 07:07:44', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(107, 'Sofia Atayde', '1956-12-23', NULL, NULL, 'Blk 2, Sagud Bahley, San Fabian, Pangasinan', 'f', '2026-07-07 07:09:02', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(108, 'Mark Lander Alarcon', '1996-02-06', NULL, NULL, 'Tempra Guilig', 'm', '2026-07-07 07:11:59', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(109, 'Lilet Alcalde', '1987-04-13', NULL, NULL, '188 Anonang, San Fabian', 'm', '2026-07-07 07:12:54', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(110, 'Caitlin Alvarado', '1992-11-02', NULL, NULL, 'Mabilao, San Fabian, Pangasinan', 'f', '2026-07-07 07:13:51', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(111, 'Stephanie Aquino', '2010-12-25', NULL, NULL, 'Bonuan Binloc', 'f', '2026-07-07 07:14:33', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(112, 'Peter John Agbo', '1985-05-19', NULL, NULL, 'Lekep, Butao', 'm', '2026-07-07 07:15:43', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(113, 'Imelda Aquino', '1967-08-21', NULL, NULL, 'Longos Central, San Fabian', 'f', '2026-07-07 07:16:41', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(114, 'Led Alcalde', '2008-11-20', NULL, '09497725495', 'Anonang, San Fabian, Pangasinan', 'm', '2026-07-07 07:18:32', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(115, 'Cristeta Aban', '1956-01-05', NULL, '09150210202', 'Brgy. Magliba', 'f', '2026-07-07 07:20:12', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(116, 'Bernard Apellido', '2001-11-22', NULL, NULL, 'Palapad, San Fabian, Pangasinan', 'm', '2026-07-07 07:22:07', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(117, 'Philip Asia', '2002-03-23', NULL, '09460323217', 'Mabilao', 'm', '2026-07-07 07:24:55', '0000-00-00 00:00:00', 'yes', '', 'yes', 'yes', '1_day', 'yes', NULL),
(118, 'Annie Agsaoay', '1973-06-26', NULL, '09122692480', 'Macayug, San Jacinto', 'f', '2026-07-07 07:26:24', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(119, 'Fiona Alvarez', '2022-07-16', NULL, NULL, '4th Block Sagud Bahley', 'f', '2026-07-07 07:28:37', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(120, 'MA. Teresa Aranas', '1985-09-01', NULL, '9667998573', 'Brgy. Lipit Tomeeng, San Fabian, Pangasinan', 'f', '2026-07-07 18:55:25', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(121, 'Akemie Melody Arconado', '1991-12-14', NULL, '09177194422', '4th Block, Sagud Bahley', 'f', '2026-07-07 18:58:00', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(122, 'Nida Aquino', '1955-04-24', NULL, '09918918653', 'Inmalog Norte, San Fabian, Pangasinan', 'f', '2026-07-07 18:59:37', '0000-00-00 00:00:00', 'yes', '', 'yes', 'yes', '1_day', 'yes', NULL),
(123, 'Casimiro Aspiras', '1990-11-13', NULL, NULL, 'Inmalog Norte, San Fabian, Pangasinan', 'm', '2026-07-07 19:00:41', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(127, 'Aries Briones', '2007-07-23', NULL, '09566377463', 'Tempra Guilig, San Fabian, Pangasinan', 'm', '2026-07-08 21:43:40', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(128, 'JP Balarbar', '2011-11-29', NULL, '09614120493', 'Poblacion, San Fabian, Pangasinan', 'm', '2026-07-08 21:44:50', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(129, 'Ariane Bansay', '2001-10-21', NULL, '09634088224', 'Tocock, San Fabian', 'f', '2026-07-08 21:46:37', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(130, 'Lean Alexis Bautista', '2006-06-15', NULL, '09124542643', 'Sagud Bahley', 'f', '2026-07-08 21:49:54', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(133, 'Anderson Bawing', '1978-01-29', NULL, NULL, '', 'm', '2026-07-08 22:13:16', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(134, 'Michelle Basacoy', '2000-02-06', 'michellesorianobasacoy06@gmail.com', NULL, '0089 Angio, San Fabian', 'f', '2026-07-08 22:14:43', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(135, 'Isagani Bola', '1971-11-14', NULL, '09562952232', 'Brgy. Anonang, San Fabian', 'm', '2026-07-08 22:15:55', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(136, 'Loraine Antenor', '2021-12-17', NULL, NULL, 'Anonang, San Fabian, Pangasinan', 'f', '2026-07-09 05:47:11', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(137, 'Benzel Aquino', '2007-12-02', NULL, '09451885063', 'Sobol, San Fabian, Pangasinan', 'm', '2026-07-09 06:17:35', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(138, 'Ryan Sean Louise Alvarez', '2011-01-19', NULL, '09615140416', 'Sapdaan, San Fabian', 'm', '2026-07-09 06:20:06', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(139, 'Elsie Aspiras', '1970-02-23', NULL, '09856079946', 'Inmalog Norte, San Fabian, Pangasinan', 'f', '2026-07-09 06:24:21', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(140, 'Ester Aquino', '1960-01-03', NULL, NULL, 'Cabaruan, San Fabian', 'f', '2026-07-09 06:28:40', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(141, 'Lenard Abellera', '2006-01-02', NULL, '09466962740', '1329, Russia St. Bonuan, Binloc, D.G', 'm', '2026-07-09 06:30:49', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(143, 'Lorielyn Abellera', '1979-07-20', NULL, NULL, '1329, Russia St. Bonuan, Binloc, D.G', 'f', '2026-07-10 03:52:16', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(144, 'Laarnie Joy Benito', '2012-11-21', '', '09463781143', 'Longos, Parac-Parac, San Fabian', 'f', '2026-07-10 03:54:29', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(145, 'Daniel Biason', '1989-12-01', NULL, '09274421551', 'Nibaliw Central, San Fabian, Pangasinan', 'm', '2026-07-10 03:56:44', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(146, 'Erwin Batister', '1980-12-15', 'ebatister29@gmail.com', '09211946118', 'Sobol, San Fabian, Pangasinan', 'm', '2026-07-10 03:58:55', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(147, 'MA. Monic Bongcalas', '2001-09-15', NULL, '09949683266', 'Sitio Sagur, Brgy. Angio, San Fabian, Pangasinan', 'f', '2026-07-10 04:02:24', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(148, 'Melissa Basbas', '1981-08-27', NULL, '09999511644', 'Angio, San Fabian, Pangasinan', 'f', '2026-07-10 04:08:49', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(149, 'Angelica Biason', '2009-09-24', NULL, '09858769698', 'Longos Central, San Fabian, Pangasinan', 'f', '2026-07-10 04:10:39', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(150, 'Ericka Mae Brodeth', '2006-10-02', NULL, '09626143631', '517 Fernandez Street, Sagud Bahley, San Fabian, Pangasinan', 'f', '2026-07-10 04:12:53', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(151, 'Annalyn Basto', '1984-01-11', NULL, NULL, '198 Sobol, San Fabian, Pangasinan', 'f', '2026-07-10 04:19:27', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(152, 'Jeffrey Costales', '1982-11-24', NULL, NULL, 'Sagud Bahley, San Fabian, Pangasinan', 'm', '2026-07-10 05:31:58', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(153, 'Jenny Ross Costales', '2004-07-10', 'jennyrosscostales2020@gmail.com', '09501073520', 'Sagud, Bahley, San Fabian, Pangasinan', 'f', '2026-07-10 05:42:07', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(154, 'Divina Cariño', '1976-02-03', NULL, '09392451084', 'Palapad, San Fabian, Pangasinan', 'f', '2026-07-10 07:09:31', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(155, 'Jocelyn Cando', '1971-02-11', NULL, NULL, 'Bolasi, San Fabian, Pangasinan', 'f', '2026-07-10 07:14:06', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(156, 'Enrique Castillo', '1968-08-19', NULL, NULL, 'Poblacion, San Fabian, Pangasinan', 'm', '2026-07-10 07:15:30', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(157, 'Mikke Joyce Campos', '1988-01-09', NULL, NULL, 'Lipit Tomeeng, San Fabian, Pangasinan', 'f', '2026-07-10 07:17:10', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(158, 'Rafael Corpuz', '2017-04-22', NULL, NULL, 'Longos Central, San Fabian, Pangasinan', 'm', '2026-07-10 07:19:24', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(159, 'April Rose Cerezo', '2003-04-01', NULL, '09813223304', 'Alacan, San Fabian, Pangasinan', 'f', '2026-07-10 07:22:36', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(160, 'Jamaica Mae Caguya', '2003-06-27', NULL, '09506567141', 'Lipit-Tomeeng, San Fabian, Pangasinan', 'f', '2026-07-10 07:24:06', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(161, 'Marvinjay Cerveza', '1978-11-21', NULL, NULL, 'Mabilao, San Fabian, Pangasinan', 'm', '2026-07-10 07:26:06', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(162, 'Christopher Cabotaje', '1988-04-29', NULL, '09945659344', 'Lekep Butao, San Fabian, Pangasinan', 'm', '2026-07-10 07:27:06', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(163, 'Leslie Callanta', '1989-05-10', NULL, '09095930386', 'Sagud Bahley, San Fabian, Pangasinan', 'f', '2026-07-10 07:36:54', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(164, 'Laurence Hill Cayabyab', '2003-02-16', NULL, NULL, 'Sagud Bahley, San Fabian, Pangasinan', 'm', '2026-07-10 07:38:26', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(165, 'Marilou Costales', '1998-09-17', 'mariloucostales17@gmail.com', '09358662098', 'Lekep-Butao, San Fabian, Pangasinan', 'f', '2026-07-10 07:40:30', '2026-08-13 03:16:23', 'yes', '$2y$12$UTebYzhZU5TxYHnyLs5eXuj2QAbTLuAKdifOxqRkKFfa0dy2pU3Ii', 'yes', 'yes', '1_day', 'yes', NULL),
(166, 'Felicitas Cawaling', '1954-12-27', NULL, '09687614015', 'Mabilao, San Fabian, Pangasinan', 'f', '2026-07-10 07:41:52', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(167, 'Helen Centino', '1978-03-02', NULL, '09669056661', '557 Bantayan, Mangaldan, Pangasinan', 'f', '2026-07-10 07:46:45', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL),
(169, 'Carla Nicka Bautista', '2007-02-02', NULL, NULL, '', 'f', '2026-07-23 04:43:05', '0000-00-00 00:00:00', 'no', '', 'yes', 'yes', '1_day', 'yes', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_medical_history`
--

CREATE TABLE `patient_medical_history` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_medical_history`
--

INSERT INTO `patient_medical_history` (`id`, `patient_id`, `image_path`, `uploaded_at`) VALUES
(15, 106, 'uploads/history_106_6a60802b42be7.jpg', '2026-07-22 08:32:43'),
(16, 118, 'uploads/history_118_6a6197e172f93.jpg', '2026-07-23 04:26:09'),
(17, 116, 'uploads/history_116_6a619853248e6.jpg', '2026-07-23 04:28:03'),
(18, 136, 'uploads/history_136_6a619a97f3a03.jpg', '2026-07-23 04:37:43'),
(19, 169, 'uploads/history_169_6a619f69bcd69.jpg', '2026-07-23 04:58:17'),
(20, 151, 'uploads/history_151_6a61a047f0b95.jpg', '2026-07-23 05:01:59'),
(21, 146, 'uploads/history_146_6a61a10024c91.jpg', '2026-07-23 05:05:04'),
(22, 144, 'uploads/history_144_6a61a258407fb.jpg', '2026-07-23 05:10:48'),
(23, 143, 'uploads/history_143_6a61c99b4dfe2.jpg', '2026-07-23 07:58:19'),
(24, 113, 'uploads/history_113_6a62986448020.jpg', '2026-07-23 22:40:36'),
(25, 117, 'uploads/history_117_6a63161ee318a.jpg', '2026-07-24 07:37:02'),
(26, 120, 'uploads/history_120_6a63164ceaa37.jpg', '2026-07-24 07:37:48'),
(27, 138, 'uploads/history_138_6a6316a7a2053.jpg', '2026-07-24 07:39:19'),
(28, 122, 'uploads/history_122_6a6316c9c7b35.jpg', '2026-07-24 07:39:53'),
(29, 123, 'uploads/history_123_6a6316f5c990a.jpg', '2026-07-24 07:40:37'),
(30, 139, 'uploads/history_139_6a63171beae6a.jpg', '2026-07-24 07:41:15'),
(31, 140, 'uploads/history_140_6a63173e7166f.jpg', '2026-07-24 07:41:50'),
(32, 141, 'uploads/history_141_6a63175f6bfd1.jpg', '2026-07-24 07:42:23');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `cost` decimal(10,2) NOT NULL,
  `active` enum('yes','no') NOT NULL DEFAULT 'no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `service_name`, `description`, `cost`, `active`) VALUES
(11, 'Consultation', 'A dental consultation is the initial, non-invasive appointment where you meet with a dental professional to evaluate your oral health, discuss your symptoms or goals, and develop a customized treatment plan.', 300.00, 'yes'),
(13, 'Periodontics', 'Oral Prophylaxis offers Light (₱800.00), Moderate (₱1300.00), and Heavy (₱1500.00). Flouride Application with OP (₱2000.00).', 800.00, 'yes'),
(14, 'Oral Surgery', 'Oral surgery offers Simple Extractions (₱600.00), Multiple Extraction (₱500.00/tooth), Odontectomy (₱9000.00), Gingivectomy or Gingivoplasty (₱5000.00/quad), Alveolectomy or Alveoplasty (₱6000.00/quad), Apicoectomy (₱7000.00), and Operculectomy (₱3000.00)', 600.00, 'yes'),
(15, 'Restorative/Cosmetic Dentistry', 'Restorative or Cosmetic Dentistry offers Composite Filling (₱800.00), Succeeding Surface (₱700.00), Pit and Fissure Sealant (₱1000.00), Veneer (Direct ₱3000.00 or Indirect ₱10000.00), and Bleaching (Full Mouth ₱10000.00).', 800.00, 'yes'),
(16, 'Endodontics', 'Endodontics offers Pupl Capping (₱2500.00) and Root Canal Therapy (₱7000.00).', 2500.00, 'yes'),
(17, 'Prosthodontics', 'Prosthodontics provides Jacket Crowns and Bridges in a variety of materials including Plastic (₱3000.00), Porcelain CERAMCO (₱5000.00), Tilite (₱7000.00), E-max (₱15000.00), and Zirconia (₱20000.00).', 3000.00, 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `verification_tokens`
--

CREATE TABLE `verification_tokens` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `request_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointment_code` (`appointment_code`);

--
-- Indexes for table `archive`
--
ALTER TABLE `archive`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `appointment_code` (`appointment_code`);

--
-- Indexes for table `archive_payments`
--
ALTER TABLE `archive_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_archive_payment` (`archive_id`);

--
-- Indexes for table `archive_procedures`
--
ALTER TABLE `archive_procedures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_archive_procedure` (`archive_id`);

--
-- Indexes for table `blocked_dates`
--
ALTER TABLE `blocked_dates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blocked_date` (`blocked_date`);

--
-- Indexes for table `blocked_times`
--
ALTER TABLE `blocked_times`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_blocked_date` (`blocked_date`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_email` (`user_email`,`status`);

--
-- Indexes for table `official`
--
ALTER TABLE `official`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact` (`contact`);

--
-- Indexes for table `patient_medical_history`
--
ALTER TABLE `patient_medical_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `verification_tokens`
--
ALTER TABLE `verification_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6203;

--
-- AUTO_INCREMENT for table `archive`
--
ALTER TABLE `archive`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19921;

--
-- AUTO_INCREMENT for table `archive_payments`
--
ALTER TABLE `archive_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT for table `archive_procedures`
--
ALTER TABLE `archive_procedures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT for table `blocked_dates`
--
ALTER TABLE `blocked_dates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `blocked_times`
--
ALTER TABLE `blocked_times`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1550;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `official`
--
ALTER TABLE `official`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT for table `patient_medical_history`
--
ALTER TABLE `patient_medical_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `verification_tokens`
--
ALTER TABLE `verification_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `archive_payments`
--
ALTER TABLE `archive_payments`
  ADD CONSTRAINT `fk_archive_payment` FOREIGN KEY (`archive_id`) REFERENCES `archive` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `archive_procedures`
--
ALTER TABLE `archive_procedures`
  ADD CONSTRAINT `fk_archive_procedure` FOREIGN KEY (`archive_id`) REFERENCES `archive` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blocked_times`
--
ALTER TABLE `blocked_times`
  ADD CONSTRAINT `blocked_times_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `accounts` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `patient_medical_history`
--
ALTER TABLE `patient_medical_history`
  ADD CONSTRAINT `patient_medical_history_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `verification_tokens`
--
ALTER TABLE `verification_tokens`
  ADD CONSTRAINT `verification_tokens_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
