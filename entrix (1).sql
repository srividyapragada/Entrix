-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 22, 2026 at 08:23 AM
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
-- Database: `entrix`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `warden_id` int(11) NOT NULL,
  `hostel_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('present','absent') NOT NULL DEFAULT 'present',
  `marked_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `warden_id`, `hostel_id`, `attendance_date`, `status`, `marked_at`) VALUES
(1, 1, 3, 1, '2025-12-31', 'present', '2025-12-31 04:29:27'),
(3, 2, 3, 1, '2025-12-31', 'present', '2025-12-31 06:55:06'),
(4, 6, 3, 1, '2025-12-31', 'present', '2025-12-31 06:55:06'),
(5, 10, 3, 1, '2026-01-02', 'present', '2026-01-02 03:19:25'),
(6, 1, 3, 1, '2026-01-05', 'present', '2026-01-05 09:10:01');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `hostel_name` varchar(100) NOT NULL,
  `floor` varchar(20) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(30) DEFAULT 'PENDING',
  `created_at` datetime DEFAULT current_timestamp(),
  `warden_decision` varchar(20) DEFAULT 'pending',
  `warden_comment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `student_id`, `hostel_name`, `floor`, `room_number`, `category`, `description`, `status`, `created_at`, `warden_decision`, `warden_comment`) VALUES
(7, 2, 'vaigai', '1', '102', 'plumbing', 'water is leaking', 'pending', '2025-12-29 12:48:51', 'pending', NULL),
(9, 2, 'vaigai', '1', '102', 'Electrical', 'fan', 'completed', '2025-12-29 12:50:29', 'pending', NULL),
(10, 2, 'vaigai', '1', '102', 'Electrical', 'fan', 'pending', '2025-12-29 12:50:33', 'pending', NULL),
(11, 2, 'vaigai', '1', '102', 'Carpentry', 'tables are broken', 'completed', '2026-01-02 12:55:05', 'pending', NULL),
(12, 1, 'vaigai', '1', '101', 'Electrical', 'sockets', 'completed', '2026-01-05 14:49:09', 'pending', NULL),
(13, 2, 'vaigai', '1', '102', 'Cleaning', 'dustbins are full', 'PENDING', '2026-01-05 21:20:23', 'pending', NULL),
(14, 2, 'vaigai', '1', '102', 'Cleaning', 'dustbins are full', 'PENDING', '2026-01-05 21:20:24', 'pending', NULL),
(15, 2, 'vaigai', '1', '102', 'Plumbing', 'taps', 'PENDING', '2026-01-05 21:24:16', 'pending', NULL),
(16, 2, 'vaigai', '1', '102', 'Electrical', 'ac', 'completed', '2026-01-05 23:49:49', 'pending', NULL),
(17, 2, 'vaigai', '1', '102', 'Electrical', 'light', 'completed', '2026-01-06 20:37:58', 'pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hostels`
--

CREATE TABLE `hostels` (
  `id` int(11) NOT NULL,
  `hostel_name` varchar(100) NOT NULL,
  `warden_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostels`
--

INSERT INTO `hostels` (`id`, `hostel_name`, `warden_id`, `created_at`) VALUES
(1, 'vaigai', 3, '2025-12-24 08:25:25');

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `parent_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `warden_status` enum('approved','rejected','pending') DEFAULT 'pending',
  `qr_token` varchar(100) DEFAULT NULL,
  `qr_generated_at` datetime DEFAULT NULL,
  `exit_time` datetime DEFAULT NULL,
  `entry_time` datetime DEFAULT NULL,
  `requested_on` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `student_id`, `start_date`, `end_date`, `reason`, `created_at`, `parent_status`, `warden_status`, `qr_token`, `qr_generated_at`, `exit_time`, `entry_time`, `requested_on`) VALUES
(2, 2, '2026-02-09', '2026-02-10', 'sick leaves', '2025-12-22 07:30:06', 'approved', 'pending', '6d9be50a9e879906068e', '2025-12-22 13:00:43', '2025-12-22 13:00:56', '2025-12-22 13:01:02', '2025-12-25 20:52:36'),
(3, 1, '2025-12-24', '2025-12-25', 'medical', '2025-12-24 04:23:10', '', 'pending', NULL, NULL, NULL, NULL, '2025-12-25 20:52:36'),
(4, 1, '2025-12-24', '2025-12-31', 'winter', '2025-12-24 09:00:53', '', 'pending', NULL, NULL, NULL, NULL, '2025-12-25 20:52:36'),
(6, 1, '2025-12-26', '2025-12-31', 'personal', '2025-12-25 13:53:43', 'approved', 'pending', NULL, NULL, NULL, NULL, '2025-12-25 20:52:36'),
(7, 1, '2025-12-26', '2025-12-31', 'personal', '2025-12-25 13:53:44', 'approved', 'pending', NULL, NULL, NULL, NULL, '2025-12-25 20:52:36'),
(8, 1, '2025-12-24', '2025-12-25', 'medical', '2025-12-26 03:14:18', 'rejected', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 08:44:18'),
(9, 1, '2026-02-01', '2026-02-05', 'medical', '2025-12-26 07:13:52', 'rejected', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 12:43:52'),
(10, 1, '2025-12-26', '2025-12-31', 'dp vn ma hr', '2025-12-26 08:51:26', 'rejected', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 14:21:26'),
(11, 1, '2025-12-26', '2025-12-31', 'dp vn ma hr', '2025-12-26 08:51:27', 'rejected', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 14:21:27'),
(12, 1, '2025-12-31', '2026-01-03', 'health issue', '2025-12-26 09:12:29', 'approved', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 14:42:29'),
(13, 1, '2025-12-31', '2026-01-03', 'study leaves', '2025-12-26 15:14:08', 'approved', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 20:44:08'),
(14, 1, '0000-00-00', '0000-00-00', 'medical', '2025-12-26 17:08:23', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-26 22:38:23'),
(15, 1, '2026-12-20', '2026-12-25', 'home sick', '2025-12-27 02:48:53', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-27 08:18:53'),
(16, 1, '2026-12-20', '2026-12-25', 'home sick', '2025-12-27 04:39:26', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-27 10:09:26'),
(17, 1, '2026-12-20', '2026-12-25', 'home sick', '2025-12-27 04:58:15', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-27 10:28:15'),
(18, 1, '2026-12-20', '0026-12-20', 'home sick', '2025-12-27 04:59:37', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-27 10:29:37'),
(19, 1, '2026-12-20', '2026-12-20', 'home sick', '2025-12-27 04:59:46', 'approved', 'approved', NULL, NULL, NULL, NULL, '2025-12-27 10:29:46'),
(20, 2, '2025-12-27', '2025-12-31', 'health issue', '2025-12-27 05:12:04', 'pending', 'pending', NULL, NULL, NULL, NULL, '2025-12-27 10:42:04'),
(21, 1, '2025-12-20', '2025-12-25', 'medical', '2025-12-27 08:54:09', 'approved', 'approved', '35197b29ff560843793b', '2026-01-05 14:09:45', NULL, NULL, '2025-12-27 14:24:09'),
(22, 2, '2026-01-09', '2026-01-13', 'headache', '2025-12-27 09:02:20', 'pending', 'approved', NULL, NULL, NULL, NULL, '2025-12-27 14:32:20'),
(23, 2, '2025-12-29', '2025-12-31', 'fever', '2025-12-27 09:33:13', 'pending', 'approved', NULL, NULL, NULL, NULL, '2025-12-27 15:03:13'),
(24, 2, '2026-01-07', '2026-01-10', 'stomach pain', '2025-12-29 03:28:57', 'approved', 'approved', NULL, NULL, NULL, NULL, '2025-12-29 08:58:57'),
(25, 10, '2026-01-03', '2026-01-05', 'I am not feeling well', '2026-01-02 03:14:39', 'approved', 'approved', 'd89bfe8b60f7d815da09', '2026-01-05 09:15:38', '2026-01-02 09:32:09', '2026-01-02 09:56:39', '2026-01-02 08:44:39'),
(26, 2, '2026-01-05', '2026-01-07', 'birthday', '2026-01-02 04:29:18', 'approved', 'approved', '93b7813f01c56320c6a2', '2026-01-02 12:00:19', NULL, NULL, '2026-01-02 09:59:18'),
(27, 2, '2026-01-05', '2026-01-30', 'house warming', '2026-01-02 06:20:24', 'approved', 'approved', 'fb6b2c8ba795657091c2', '2026-01-05 10:38:53', '2026-01-02 11:54:18', '2026-01-02 11:54:59', '2026-01-02 11:50:24'),
(28, 10, '2026-01-03', '2026-01-05', 'body pains', '2026-01-03 09:11:19', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-03 14:41:19'),
(29, 10, '2026-01-03', '2026-01-04', 'fever', '2026-01-03 09:11:50', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-03 14:41:50'),
(30, 10, '2026-01-30', '2026-01-31', 'nsnznsn', '2026-01-03 09:22:15', 'approved', 'pending', NULL, NULL, NULL, NULL, '2026-01-03 14:52:15'),
(31, 2, '2026-01-05', '2026-01-10', 'sister marriage', '2026-01-05 05:32:19', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 11:02:19'),
(32, 2, '2026-01-05', '2026-01-10', 'sister marriage', '2026-01-05 05:32:21', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 11:02:21'),
(33, 1, '2026-01-10', '2026-01-16', 'vacation', '2026-01-05 06:39:03', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 12:09:03'),
(34, 1, '2026-01-10', '2026-01-16', 'vacation', '2026-01-05 06:39:05', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 12:09:05'),
(35, 1, '2026-01-10', '2026-01-16', 'vacation', '2026-01-05 06:39:25', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 12:09:25'),
(36, 1, '2026-01-10', '2026-01-16', 'vacation', '2026-01-05 06:39:28', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 12:09:28'),
(37, 1, '2026-01-10', '2026-01-12', 'Verification Test Leave', '2026-01-05 07:47:01', 'approved', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 13:17:01'),
(38, 2, '2025-12-20', '2025-12-25', 'test', '2026-01-05 08:13:09', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 13:43:09'),
(39, 2, '2026-01-06', '2026-01-10', 'sister marriage', '2026-01-05 08:22:26', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 13:52:26'),
(40, 3, '2025-12-20', '2025-12-25', 'trip', '2026-01-05 08:30:31', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 14:00:31'),
(41, 1, '2026-01-07', '2026-01-13', 'preparation leave', '2026-01-05 08:35:40', 'approved', 'approved', 'ae473da992e40f0b2b65', '2026-01-05 14:11:28', NULL, NULL, '2026-01-05 14:05:40'),
(42, 1, '2026-01-05', '2026-01-07', 'interview purpose', '2026-01-05 08:52:45', 'approved', 'approved', 'a68777bedd49db959221', '2026-01-05 22:25:05', '2026-01-05 14:25:36', '2026-01-05 14:26:09', '2026-01-05 14:22:45'),
(43, 2, '2026-01-06', '2026-01-09', 'brother marriage', '2026-01-05 15:26:16', 'approved', 'approved', '0786c25339e84abb9f38', '2026-01-05 22:26:27', '2026-01-05 21:04:19', '2026-01-05 21:04:42', '2026-01-05 20:56:16'),
(44, 2, '2026-01-29', '2026-01-31', 'function', '2026-01-05 15:52:26', 'pending', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 21:22:26'),
(45, 2, '2026-01-06', '2026-01-23', 'hospital', '2026-01-05 16:03:45', 'approved', 'pending', NULL, NULL, NULL, NULL, '2026-01-05 21:33:45'),
(46, 2, '2026-01-23', '2026-01-31', 'internship', '2026-01-05 16:58:31', 'approved', 'approved', '4fb21fcf8f810cb75195', '2026-01-06 20:29:37', NULL, NULL, '2026-01-05 22:28:31'),
(47, 2, '2026-01-07', '2026-01-08', 'fever', '2026-01-07 02:48:20', 'approved', 'approved', '6375713a2f5afd9f4128', '2026-01-07 08:19:58', '2026-01-07 08:28:50', '2026-01-07 08:30:10', '2026-01-07 08:18:20'),
(48, 1, '2026-01-10', '2026-01-16', 'pongal holidays', '2026-01-07 03:29:55', 'approved', 'approved', 'a4e96e812377236418b5', '2026-01-07 09:01:27', '2026-01-07 09:01:55', '2026-01-07 09:02:10', '2026-01-07 08:59:55');

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
--

CREATE TABLE `security_logs` (
  `id` int(11) NOT NULL,
  `leave_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `scan_type` enum('EXIT','ENTRY') NOT NULL,
  `scanned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `security_logs`
--

INSERT INTO `security_logs` (`id`, `leave_id`, `student_id`, `scan_type`, `scanned_at`) VALUES
(1, 2, 2, 'EXIT', '2025-12-22 07:30:56'),
(2, 2, 2, 'ENTRY', '2025-12-22 07:31:02'),
(3, 25, 10, 'EXIT', '2026-01-02 04:02:09'),
(4, 25, 10, 'ENTRY', '2026-01-02 04:26:39'),
(5, 27, 2, 'EXIT', '2026-01-02 06:24:18'),
(6, 27, 2, 'ENTRY', '2026-01-02 06:24:59'),
(7, 42, 1, 'EXIT', '2026-01-05 08:55:36'),
(8, 42, 1, 'ENTRY', '2026-01-05 08:56:09'),
(9, 43, 2, 'EXIT', '2026-01-05 15:34:19'),
(10, 43, 2, 'ENTRY', '2026-01-05 15:34:42'),
(11, 47, 2, 'EXIT', '2026-01-07 02:58:50'),
(12, 47, 2, 'ENTRY', '2026-01-07 03:00:10'),
(13, 48, 1, 'EXIT', '2026-01-07 03:31:55'),
(14, 48, 1, 'ENTRY', '2026-01-07 03:32:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` enum('student','parent','warden','security','admin') NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `hostel_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `fcm_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `password`, `user_type`, `room_number`, `created_at`, `hostel_id`, `parent_id`, `fcm_token`) VALUES
(1, 'sri', '9177921339', 'sri@gmail.com', '123', 'student', '101', '2025-12-22 06:41:49', 1, 4, 'eXp7zuo8Qiyl14RXQMp0Q_:APA91bHkqkIhBabpRikayBZzYVU048sHjce0IEJTVFunNggkP3DRR5ncHC13_dreBwzpx0e8rUvF13oZkdbXWxvU2dAR8U5u4bf4ib_uNe_kSf0FMLvy3uc'),
(2, 'srividya', '9177921336', 'srividya@gmail.com', '123', 'student', '102', '2025-12-22 07:28:19', 1, 5, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(3, 'sudha', '7386724089', 'sudha@gmail.com', '123', 'warden', 'NULL', '2025-12-22 08:31:10', 1, NULL, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(4, 'nagu', '9701203663', 'nagu@gmail.com', '123', 'parent', '', '2025-12-24 03:35:05', 1, NULL, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(5, 'siva', '9702103636', 'siva@gmail.com', '123', 'parent', '', '2025-12-25 14:08:31', 1, NULL, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(6, 'vidya', '9177921330', 'vidya@gmail.com', '123', 'student', '102', '2025-12-29 09:21:21', 1, 2, NULL),
(7, 'admin', '8247022690', 'admin@gmail.com', '123', 'admin', '', '2025-12-30 03:09:08', 0, NULL, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(9, 'Raju', '8555060403', 'raju@gmail.com', '123456', 'parent', '', '2025-12-30 07:16:49', 0, NULL, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(10, 'Srividya pragada', '7386739804', 'srividyapragada@gmail.com', '123', 'student', '202', '2025-12-30 07:30:46', 1, 9, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo'),
(11, 'raghu', '9848498833', 'raghu@gmail.com', '123456', 'security', '', '2025-12-30 07:50:51', 1, NULL, 'eggsvpkkRHOeR04GkZXGwX:APA91bE1lBekWahfZycXGH8UHiVtn4_uImHpqwUeaArFhx7yvbqWQot1utDMedbNDfZ_yMAGUmCQJu25cZ2_l-0HkhYUJ5gYWT391gBOMwZjjaUbZyxt9mo');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attendance` (`student_id`,`attendance_date`),
  ADD KEY `idx_date_hostel` (`attendance_date`,`hostel_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostels`
--
ALTER TABLE `hostels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hostel_name` (`hostel_name`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `hostels`
--
ALTER TABLE `hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
