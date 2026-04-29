-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2026 at 08:27 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `course_registration_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `name`, `email`, `password`) VALUES
(1, 'Admin One', 'admin1@gmail.com', 'admin123'),
(2, 'Admin Two', 'admin2@gmail.com', 'admin456'),
(3, 'Admin Three', 'admin3@gmail.com', 'admin789');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `credits` int(11) NOT NULL,
  `max_seats` int(11) NOT NULL,
  `dept_code` varchar(10) DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `time_slot` varchar(50) NOT NULL,
  `course_code` varchar(20) DEFAULT NULL,
  `section` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `credits`, `max_seats`, `dept_code`, `teacher_id`, `time_slot`, `course_code`, `section`) VALUES
(3, 3, 30, 'CSE', 1, 'M/W 10:10-11:40', 'CSE101', 'A'),
(4, 3, 30, 'CSE', 1, 'S/R 08:30-10:00', 'CSE101', 'B'),
(6, 3, 30, 'CSE', 1, 'M/W 10:10-11:40', 'CSE101', 'D'),
(7, 3, 40, 'EEE', 6, 'M/W 10:10-11:40', 'EEE101', 'A'),
(8, 3, 40, 'EEE', 6, 'S/T 10:10-11:40', 'EEE102', 'A'),
(9, 3, 40, 'EEE', 6, 'T/R 08:30-10:00', 'EEE103', 'B'),
(10, 3, 50, 'BBA', 8, 'M/W 08:30-10:00', 'BUS101', 'A'),
(11, 3, 50, 'BBA', 8, 'T/R 10:10-11:40', 'BUS102', 'C'),
(12, 3, 30, 'ENG', 10, 'M/W 10:10-11:40', 'ENG101', 'A'),
(13, 3, 30, 'ENG', 10, 'S/T 08:30-10:00', 'ENG102', 'B'),
(14, 4, 25, 'CSE', 5, 'M/W 8:30-10:00', 'CSE302', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `dept_code` varchar(10) NOT NULL,
  `dept_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`dept_code`, `dept_name`) VALUES
('BBA', 'Business Administration'),
('CIV', 'Civil Engineering'),
('CSE', 'Computer Science and Engineering'),
('EEE', 'Electrical and Electronic Engineering'),
('ENG', 'English'),
('GEB', 'Genetic Engineering'),
('LAW', 'Law'),
('MAT', 'Mathematics'),
('PHR', 'Pharmacy'),
('PHY', 'Physics');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `student_id`, `course_id`) VALUES
(12, 1, 4),
(13, 1, 8),
(14, 1, 11),
(11, 1, 12),
(15, 3, 3),
(16, 3, 8);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `dept_code` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `email`, `password`, `dept_code`) VALUES
(1, 'Sanjida Islam Sara', 'arianaanan01685@gmail.com', '123456', 'CSE'),
(3, 'Munia Islam', 'munia@gmail.com', '4567', 'BBA');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `dept_code` varchar(10) DEFAULT NULL,
  `teacher_code` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `name`, `email`, `password`, `dept_code`, `teacher_code`) VALUES
(1, 'MAR', 'mar@ewu.com', '1234', 'CSE', 'MAR'),
(2, 'AT', 'at@ewu.com', '1234', 'CSE', 'AT'),
(3, 'MSHQ', 'mshq@ewu.com', '1234', 'CSE', 'MSHQ'),
(4, 'DMZM', 'dmzm@ewu.com', '1234', 'CSE', 'DMZM'),
(5, 'AQUIB', 'aquib@ewu.com', '1234', 'CSE', 'AQUIB'),
(6, 'TZE', 'tze@ewu.com', '1234', 'EEE', 'TZE'),
(7, 'DNMH', 'dnmh@ewu.com', '1234', 'EEE', 'DNMH'),
(8, 'MIR', 'mir@ewu.com', '1234', 'BBA', 'MIR'),
(9, 'DMEI', 'dmei@ewu.com', '1234', 'BBA', 'DMEI'),
(10, 'AADNAN', 'aadnan@ewu.com', '1234', 'ENG', 'AADNAN'),
(11, 'Puja Chakraborty', 'puja@gmail.com', '$2y$10$iPsG8.m6h6RIQpdK4PxL3e7VXtxXiuhnWRC3dZ3Cz1RGI.4egAz4a', 'CSE', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `dept_code` (`dept_code`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dept_code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `dept_code` (`dept_code`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `dept_code` (`dept_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`dept_code`) REFERENCES `departments` (`dept_code`),
  ADD CONSTRAINT `courses_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`dept_code`) REFERENCES `departments` (`dept_code`);

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`dept_code`) REFERENCES `departments` (`dept_code`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
