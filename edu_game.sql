-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2026 at 08:36 AM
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
-- Database: `edu_game`
--

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `option_a` varchar(100) DEFAULT NULL,
  `option_b` varchar(100) DEFAULT NULL,
  `option_c` varchar(100) DEFAULT NULL,
  `option_d` varchar(100) DEFAULT NULL,
  `correct_answer` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `room_id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`) VALUES
(33, 77, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(34, 77, 'qwe', 'qwe', 'qwe', 'qwe', 'qwe', 'B'),
(35, 78, 'nigga', 'niggger', 'ngiger', 'gdaskjgadf', 'dssgkjadg', 'A'),
(36, 83, '321', 'asdasd', 'sadasdasd', 'asdasdas', 'dasdasds', 'A'),
(37, 83, 'what is an apple', 'fruit', 'asdf', 'asdf', 'as', 'A'),
(38, 86, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(39, 88, 'ehfhfvc', 'fdshgsfnbvcbn', 'cvnvb', 'nvn', 'cvbn', 'A'),
(40, 88, 'asfd', 'asdf', 'asdfasd', 'fasdfasdfasd', 'fasdfasdf', 'A'),
(41, 90, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(42, 91, 'vbnmvbnmvbnm', 'vbnmvbnm', 'vbnmvbnm', 'vbnmvbnmvbnm', 'vbnma', 'A'),
(43, 91, 'testing', 'a', 'a', 'a', 'a', 'A'),
(44, 92, 'asdf', 'asdf', 'asdf', 'sdfa', 'asdf', 'A'),
(45, 92, 'what is an apple', 'q', 'a', 'a', 'a', 'A'),
(46, 92, 'vxczadfsgdafg', 'xcvb', 'dfsgb', 'sdfgbxcv', 'xcvb', 'A'),
(47, 93, 'asdf', 'asdf', 'asdf', 'asdf', 'asdfasdf', 'A'),
(48, 95, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(49, 95, 'asdf', 'asdf', 'asdf', 'asdf', 'asddf', 'A'),
(50, 96, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(51, 97, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(52, 98, 'ksdflas', '1', '2', '3', '4', 'D'),
(53, 99, 'q1', '1', '2', '3', '4', 'A'),
(54, 99, 'q2', '1', '2', '3', '4', 'D'),
(55, 99, 'q3', '1', '2', '3', '4', 'D'),
(56, 99, '1 + 1 = ?', '2', '3', '4', '5', 'A'),
(57, 100, '1 + 1 = ?', '2', '3', '4', '5', 'A'),
(58, 101, '2 + 2?', '1', '2', '3', '4', 'D'),
(59, 102, '2 + 2 = ?', '1', '2', '3', '4', 'D'),
(60, 103, '2 + 2 = ?', '1', '2', '3', '4', 'D'),
(61, 105, 'ano mas masarap sa ekup', 'ice cream', 'hot fdog', 'okoy', 'pag mamahal', 'D'),
(62, 106, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(63, 107, 'asdf', 'asdf', 'asdf', 'asdf', 'asdf', 'A'),
(64, 108, '2 + 2 +?', '1', '2', '3', '4', 'D'),
(65, 109, 'tite kaba', 'oo', 'hinde', 'pwede', 'ewan', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_code` varchar(10) DEFAULT NULL,
  `teacher_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_code`, `teacher_name`) VALUES
(74, 'BSGZU', 'jonathan'),
(75, '3VXRA', 'jonathan'),
(76, 'D5JLF', 'asdf'),
(77, 'CPBT4', 'asdf'),
(78, 'YS4GK', 'kurt'),
(79, 'JTD2E', 'kurt'),
(80, 'LYCQM', 'kurt'),
(81, 'G4K9P', 'kurt'),
(82, 'YMWGN', 'kurt'),
(83, 'TQN9C', 'teacher'),
(84, '9MFUH', 'asdf'),
(85, 'VUFDM', 'asdf'),
(86, 'TXEHA', 'asdf'),
(87, 'CJXPR', 'asdf'),
(88, 'RF2V5', 'qrwtervbc'),
(89, '3HAD5', 'vasf'),
(90, 'Z4G63', 'asdf'),
(91, 'Q39PA', 'mbnbmnbnmv'),
(92, '8MJKR', 'mbnbmnbnmv'),
(93, 'TSWE3', 'asdgfzxcbzcvb'),
(94, 'PREJM', 'asdgfzxcbzcvb'),
(95, 'A9UFE', 'asdf'),
(96, 'ZKAE7', 'asdf'),
(97, 'NHVTR', 'teacher1'),
(98, 'ED53F', 'testquiz'),
(99, '5U7DV', 'Mark'),
(100, 'FEQ23', 'jonathan'),
(101, '5UYZ3', 'test'),
(102, 'LGAK9', 'test123'),
(103, 'CJ63L', 'teacher test'),
(104, 'Z53UY', 'burat'),
(105, 'S3Y65', 'burat'),
(106, '9HAT4', 'burat'),
(107, 'XFK8C', 'asdf'),
(108, 'SMEX6', 'jonathan'),
(109, 'S2NRV', 'itet'),
(110, '6KV9F', 'sir mark');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `name` varchar(50) DEFAULT NULL,
  `score` int(11) DEFAULT 0,
  `section` varchar(50) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `assessment_type` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `room_id`, `name`, `score`, `section`, `grade_level`, `assessment_type`) VALUES
(1, 101, 'Alice Johnson', 88, 'A', 'Grade 10', 'quiz #1'),
(2, 102, 'Bob Smith', 75, 'B', 'Grade 10', 'quiz #1'),
(3, 101, 'Charlie Brown', 92, 'A', 'Grade 11', 'quiz #1'),
(4, 103, 'Diana Prince', 85, 'C', 'Grade 11', 'quiz #1'),
(5, 102, 'Ethan Hunt', 79, 'B', 'Grade 10', 'quiz #1'),
(6, 104, 'Fiona Gallagher', 91, 'D', 'Grade 12', 'quiz #1');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `grade_level` varchar(20) NOT NULL,
  `section` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `first_name`, `middle_name`, `last_name`, `subject`, `grade_level`, `section`) VALUES
(1, 'Maria', 'L.', 'Santos', 'Mathematics', 'Grade 1', 'A'),
(2, 'John', 'A.', 'Reyes', 'English', 'Grade 1', 'B'),
(3, 'Angela', NULL, 'Cruz', 'Science', 'Grade 2', 'A'),
(4, 'Peter', 'B.', 'Garcia', 'Filipino', 'Grade 2', 'B'),
(5, 'Liza', 'M.', 'Torres', 'Mathematics', 'Grade 3', 'A'),
(6, 'Carlos', NULL, 'Mendoza', 'English', 'Grade 3', 'B'),
(7, 'Nina', 'C.', 'Villanueva', 'Science', 'Grade 4', 'A'),
(8, 'Mark', 'D.', 'Salazar', 'Filipino', 'Grade 4', 'B'),
(9, 'Ella', NULL, 'Fernandez', 'Mathematics', 'Grade 5', 'A'),
(10, 'Ryan', 'E.', 'Castillo', 'English', 'Grade 5', 'B'),
(11, 'Grace', 'F.', 'Lopez', 'Science', 'Grade 6', 'A'),
(12, 'Leo', NULL, 'Navarro', 'MAPEH', 'Grade 6', 'B');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(23, 'student', '$2y$10$4fvptyQCLmUeJMyOP7hlquTYbdIXfV.fwxSmwH.aqsvQozS3XLOyq'),
(24, 'teacher', '$2y$10$5iLeuV3QZWwe10atz5IVzOLd75nTXwtO8C4Qek4ktZprk.0eUV.Va'),
(25, 'kurt', '$2y$10$RkMH9BgFcfA5GKXNe16Zs.4fV2hHijRhWS9W1GFZbv/rNVaGTMB1G'),
(26, 'student1', '$2y$10$l3nrf1qZyvCaRN9brTM27.qLc9IkoW6Twa.q9BQJyvKepFiMjQfdS'),
(27, 'eman', '$2y$10$FUCQxErOyaeaDokn7Ab3xu2IbaG85HLELLofjD/jPVNsqquuTjXaq'),
(28, 'mnb', '$2y$10$2IZ4YO0nnSHkwyYecfU85.Ey4z4TesBebrTzqhVLqAEZKHq6.sOHC');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
