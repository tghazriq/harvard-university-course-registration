-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 28, 2025 at 12:04 PM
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
-- Database: `coursereg_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `code`, `name`, `description`, `created_at`) VALUES
(1, 'LCC501', 'ENGLISH FOR PROFESSIONAL CORRESPONDENCE', 'Email and Letter Professional Writing.', '2025-11-24 14:34:21'),
(2, 'TAC501', 'INTRODUCTORY ARABIC (LEVEL III)', 'Arabic Language Learning.', '2025-11-24 14:34:21'),
(3, 'IMS560', 'ADVANCED DATABASE MANAGEMENT SYSTEM', 'ACID Implementation.', '2025-11-24 14:34:21'),
(4, 'IMS564', 'USER EXPERIENCE DESIGN', 'UX Designing.', '2025-11-24 14:34:21'),
(5, 'IMS565', 'INFORMATION SYSTEM PROJECT MANAGEMENT', 'Fundamentals of Project Management in Information System.', '2025-11-24 14:34:21'),
(6, 'IMS566', 'ADVANCED WEB DESIGN DEVELOPMENT AND CONTENT MANAGEMENT', 'Learning HTML, CSS, PHP, Frameworks.', '2025-11-24 14:34:21'),
(7, 'ICM572', 'GAMIFICATION FOR CONTENT MANAGEMENT', 'Gaming Elements for System.', '2025-11-24 14:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `student_id`, `course_id`, `registered_at`) VALUES
(21, 1, 1, '2025-11-25 06:43:16'),
(22, 1, 2, '2025-11-25 06:43:17'),
(23, 1, 3, '2025-11-25 06:43:18'),
(24, 1, 4, '2025-11-25 06:43:18'),
(25, 1, 5, '2025-11-25 06:43:19'),
(26, 1, 6, '2025-11-25 06:43:20'),
(27, 1, 7, '2025-11-25 06:43:20'),
(32, 2, 1, '2025-11-25 21:54:44'),
(33, 2, 2, '2025-11-25 22:07:12'),
(34, 2, 3, '2025-11-25 22:07:46'),
(35, 2, 4, '2025-11-25 22:07:55'),
(36, 2, 5, '2025-11-25 22:08:19'),
(37, 2, 6, '2025-11-25 22:08:20'),
(38, 2, 7, '2025-11-25 22:08:20'),
(44, 3, 2, '2025-11-26 12:04:42'),
(46, 3, 4, '2025-11-26 12:04:43'),
(48, 3, 6, '2025-11-26 12:04:45'),
(49, 3, 1, '2025-11-26 14:28:00');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `matric` varchar(12) NOT NULL,
  `class` varchar(10) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `matric`, `class`, `password`, `created_date`, `profile_pic`) VALUES
(1, 'TENGKU HAZRIQ IZMEER BIN MOHD RIZAUDDIN', '2024776267', 'CDIM2624A', '$2y$10$bD1QlQyR8s8Z062RwoULOenyo5cAuQKbsNJhpkffuFicEFynRfm8.', '2025-11-24 10:11:40', 'student_1_1764152177.jpg'),
(2, 'MOHD AFFENDI BIN NORDIN', '2024776867', 'CDIM2624A', '$2y$10$dm/sXpuczWSZXa7DfNIjXOJi7abxlgNSn6ldP2/TJ4f6WY0/zPV2a', '2025-11-25 06:46:12', NULL),
(3, 'NURUL ZUHAIRAH NAZIRAH JOFRI', '2024886897', 'CDC420', '$2y$10$DMqn/CzV9i9jGhNUd22aOuxxmWHX.Ki0AJXskXFD6bMpZplJLu3ya', '2025-11-26 10:21:25', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `matric` (`matric`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
