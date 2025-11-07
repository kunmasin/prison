-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 07, 2025 at 09:55 AM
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
-- Database: `prison_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `prisoner_fullName` varchar(30) NOT NULL,
  `counsellor_fullName` varchar(30) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('present','absent') NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `prisoner_fullName`, `counsellor_fullName`, `date`, `status`, `remarks`) VALUES
(1, 'Ndako Rasheed', 'Sherifdeen Muhammed Jumah', '2025-11-04 23:00:00', 'present', 'Well Attended');

-- --------------------------------------------------------

--
-- Table structure for table `counselling_sessions`
--

CREATE TABLE `counselling_sessions` (
  `id` int(11) NOT NULL,
  `counsellor_fullName` varchar(50) NOT NULL,
  `subject` varchar(20) NOT NULL,
  `session_notes` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `counsellors`
--

CREATE TABLE `counsellors` (
  `id` int(11) NOT NULL,
  `counsellor_unique_id` varchar(50) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `username` varchar(40) NOT NULL,
  `role` enum('Counsellor') NOT NULL,
  `position` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phoneNumber` varchar(20) NOT NULL,
  `passwords` varchar(15) NOT NULL,
  `status` enum('Active','On Leave','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `counsellors`
--

INSERT INTO `counsellors` (`id`, `counsellor_unique_id`, `fullName`, `username`, `role`, `position`, `email`, `address`, `gender`, `phoneNumber`, `passwords`, `status`, `created_at`) VALUES
(1, 'Counsellor 001', 'Sherifdeen Muhammed Jumah', 'Sherifdeen', 'Counsellor', 'Counsellor 1', 'sherrifdeenmjumah@gmail.com', 'Oyun, Kwara State, Nigeria', 'Male', '09015634519', 'sherifdeen001', 'Active', '2025-11-05 14:15:37');

-- --------------------------------------------------------

--
-- Table structure for table `counsellor_reports`
--

CREATE TABLE `counsellor_reports` (
  `id` int(11) NOT NULL,
  `counsellor_username` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `report_content` text DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `reply_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `counsellor_reports`
--

INSERT INTO `counsellor_reports` (`id`, `counsellor_username`, `subject`, `report_content`, `submitted_at`, `admin_reply`, `reply_date`) VALUES
(1, 'Sherifdeen', 'Bully', 'efddf', '2025-11-05 15:54:44', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `counsellor_schedule`
--

CREATE TABLE `counsellor_schedule` (
  `id` int(11) NOT NULL,
  `counsellor_fullName` varchar(30) NOT NULL,
  `prisoner_fullName` varchar(30) DEFAULT '',
  `schedule_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `schedule_time` datetime NOT NULL DEFAULT current_timestamp(),
  `session_type` varchar(10) NOT NULL,
  `location` varchar(60) NOT NULL,
  `remarks` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `counsellor_schedule`
--

INSERT INTO `counsellor_schedule` (`id`, `counsellor_fullName`, `prisoner_fullName`, `schedule_date`, `schedule_time`, `session_type`, `location`, `remarks`) VALUES
(1, 'Sherifdeen Muhammed Jumah', NULL, '2025-11-25 23:00:00', '0000-00-00 00:00:00', 'group', 'General Hall', 'Do not be late !'),
(2, 'Sherifdeen Muhammed Jumah', NULL, '2025-11-25 23:00:00', '0000-00-00 00:00:00', 'group', 'General Hall', 'Do not be late !'),
(3, 'Sherifdeen Muhammed Jumah', NULL, '2025-11-25 23:00:00', '0000-00-00 00:00:00', 'group', 'General Hall', 'Do not be late !'),
(4, 'Sherifdeen Muhammed Jumah', NULL, '2025-11-25 23:00:00', '0000-00-00 00:00:00', 'group', 'General Hall', 'Do not be late !'),
(5, 'Sherifdeen Muhammed Jumah', NULL, '2025-11-25 23:00:00', '0000-00-00 00:00:00', 'group', 'General Hall', 'Do not be late !');

-- --------------------------------------------------------

--
-- Table structure for table `head_of_prison`
--

CREATE TABLE `head_of_prison` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `admin_unique_id` varchar(20) NOT NULL,
  `fullName` varchar(60) NOT NULL,
  `email` varchar(70) NOT NULL,
  `username` varchar(20) NOT NULL,
  `passwords` varchar(255) NOT NULL,
  `phoneNumber` varchar(15) NOT NULL,
  `role` enum('Admin') NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `head_of_prison`
--

INSERT INTO `head_of_prison` (`admin_id`, `admin_unique_id`, `fullName`, `email`, `username`, `passwords`, `phoneNumber`, `role`, `date_created`) VALUES
(1, 'Admin 001', 'Oniye Abdullahi Masud', 'oniyeabdullahi00@gmail.com', 'Kunmasin', 'kunmasin', '09015634519', 'Admin', '2025-11-05 13:49:38');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `prisoner_fullName` varchar(30) DEFAULT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `prisoner_fullName`, `message`) VALUES
(0, NULL, 'You have a counselling session on 2025-11-26 at 21:08, at the General Hall and Do not be late !.');

-- --------------------------------------------------------

--
-- Table structure for table `prisoners`
--

CREATE TABLE `prisoners` (
  `id` int(11) NOT NULL,
  `prisoners_id` varchar(50) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `username` varchar(40) NOT NULL,
  `age` varchar(20) DEFAULT NULL,
  `crime` varchar(60) DEFAULT NULL,
  `sentence_years` varchar(20) DEFAULT NULL,
  `role` enum('prisoner') NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phoneNumber` varchar(20) NOT NULL,
  `passwords` varchar(15) NOT NULL,
  `status` enum('Active','On Leave','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prisoners`
--

INSERT INTO `prisoners` (`id`, `prisoners_id`, `fullName`, `username`, `age`, `crime`, `sentence_years`, `role`, `email`, `address`, `gender`, `phoneNumber`, `passwords`, `status`, `created_at`) VALUES
(1, 'Prisoner 001', 'Ndako Rasheed', 'Ndako', '25 Years', 'Man Slaughter', 'Life In Prison', '', 'ndakorasheed@gmail.com', 'Ndako Villa, Zamburgu, Kwara State.', 'Male', '07066416367', 'ndako001', 'Active', '2025-11-05 14:24:21');

-- --------------------------------------------------------

--
-- Table structure for table `wardens`
--

CREATE TABLE `wardens` (
  `id` int(11) NOT NULL,
  `warden_unique_id` varchar(50) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `username` varchar(40) NOT NULL,
  `role` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phoneNumber` varchar(20) NOT NULL,
  `passwords` varchar(15) NOT NULL,
  `status` enum('Active','On Leave','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wardens`
--

INSERT INTO `wardens` (`id`, `warden_unique_id`, `fullName`, `username`, `role`, `position`, `email`, `address`, `gender`, `phoneNumber`, `passwords`, `status`, `created_at`) VALUES
(1, 'Warden 001', 'AbdulKareem Mohammed Baba', 'Mohammed', '', 'Warder 1', 'mohammedbaba@gmail.com', 'Patigi, Kwara State, Nigeria', 'Male', '08140039871', 'mohammed001', 'Active', '2025-11-05 14:17:48');

-- --------------------------------------------------------

--
-- Table structure for table `warden_reports`
--

CREATE TABLE `warden_reports` (
  `id` int(11) NOT NULL,
  `warden_username` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `report_content` text DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `admin_reply` text DEFAULT NULL,
  `reply_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warden_reports`
--

INSERT INTO `warden_reports` (`id`, `warden_username`, `subject`, `report_content`, `submitted_at`, `admin_reply`, `reply_date`) VALUES
(1, 'Mohammed', 'Bully', 'ssddsdd', '2025-11-05 15:52:47', 'I will work on it', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `counselling_sessions`
--
ALTER TABLE `counselling_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `counsellors`
--
ALTER TABLE `counsellors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `counsellor_unique_id` (`counsellor_unique_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `counsellor_reports`
--
ALTER TABLE `counsellor_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `counsellor_schedule`
--
ALTER TABLE `counsellor_schedule`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `head_of_prison`
--
ALTER TABLE `head_of_prison`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_unique_id` (`admin_unique_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `prisoners`
--
ALTER TABLE `prisoners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `prisoner_unique_id` (`prisoners_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wardens`
--
ALTER TABLE `wardens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_unique_id` (`warden_unique_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `warden_reports`
--
ALTER TABLE `warden_reports`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `counselling_sessions`
--
ALTER TABLE `counselling_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `counsellors`
--
ALTER TABLE `counsellors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `counsellor_reports`
--
ALTER TABLE `counsellor_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `counsellor_schedule`
--
ALTER TABLE `counsellor_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `head_of_prison`
--
ALTER TABLE `head_of_prison`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prisoners`
--
ALTER TABLE `prisoners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wardens`
--
ALTER TABLE `wardens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warden_reports`
--
ALTER TABLE `warden_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
