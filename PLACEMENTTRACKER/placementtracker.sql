-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 07:55 AM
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
-- Database: `placementtracker`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `company` varchar(250) NOT NULL,
  `role` varchar(250) NOT NULL,
  `apply_date` date NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `medium` varchar(250) NOT NULL,
  `location` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL DEFAULT 'Applied',
  `notes` text NOT NULL,
  `attachment` varchar(250) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `company`, `role`, `apply_date`, `event_date`, `event_time`, `medium`, `location`, `status`, `notes`, `attachment`, `created_at`) VALUES
(1, 6, 'fedility', 'sde', '2025-12-06', '2025-12-08', '03:00:00', 'online', 'tanjavur', 'applied', 'update resume before interview', '', '2025-12-03 18:27:32.455371'),
(2, 6, 'tcs', 'analyst', '2025-12-03', '2025-12-04', '09:00:00', 'online', 'tanjavur', 'applied', 'prepare dsa ', '', '2025-12-03 18:28:42.006668'),
(4, 7, 'fedility', 'analyst', '2025-12-05', '2025-12-06', '20:00:00', 'online', 'nellore', 'Shortlisted', 'update your resume before interview', '', '2025-12-04 05:31:02.456780'),
(6, 8, 'tcs', 'SDE', '2025-12-05', '2025-12-05', '14:29:00', 'online', 'nellore', 'Shortlisted', 'keep developing the project', '', '2025-12-04 05:59:53.035916'),
(7, 9, 'bluenova technologies', 'full stack developer', '2025-12-04', '2025-12-19', '16:55:00', 'online', 'nellore', 'Applied', 'Applied via company portal. Track status weekly', '', '2025-12-04 06:26:50.178120'),
(8, 9, 'cloudedge systems', 'backend developer', '2025-12-18', '2025-12-06', '13:57:00', 'online', 'nellore', 'Shortlisted', 'Resume shortlisted. Next round expected in 3–5 days.', '', '2025-12-04 06:28:00.568861'),
(9, 9, 'NextWave Infotech', 'Android Developer Intern', '2025-12-05', '2025-12-10', '14:00:00', 'online', 'banglore', 'Interview Completed', 'Follow-up mail sent to HR regarding application update.', '', '2025-12-04 06:29:52.709489'),
(10, 9, 'Accenture', 'SDE intern', '2025-12-05', '2025-12-10', '12:00:00', 'online', 'chennai', 'Applied', 'OA scheduled — duration 90 mins. Topics: DSA, Aptitude, Pseudocode.', '', '2025-12-04 06:31:15.865321'),
(11, 9, 'Wellsfargo', 'SDE intern', '2025-12-05', '2025-12-10', '12:03:00', 'online', 'chennai', 'Applied', 'Test link will be sent 24 hours before assessment.', '', '2025-12-04 06:32:08.218185');

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `id` int(100) NOT NULL,
  `application_id` int(100) NOT NULL,
  `remind_on` date NOT NULL,
  `remind_time` time NOT NULL DEFAULT '09:00:00',
  `method` varchar(250) NOT NULL DEFAULT 'email'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

-- Passwords below are bcrypt hashes of demo_password_1 .. demo_password_4 (see README for login credentials)
INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(6, 'demo_user1', 'demo_user1@example.com', '$2b$10$u1/TOvfW8uhCZy03fZh/ZegDGrmcEUPQlaK80PSrh.kuLTV4f79zi', '2025-12-03 17:22:50.174363'),
(7, 'demo_user2', 'demo_user2@example.com', '$2b$10$4v27KswM0A99DKeTGqaum.9/gTHocNRUxFppM298SDEXb6Q1Nd1FG', '2025-12-04 05:28:41.795021'),
(8, 'demo_user3', 'demo_user3@example.com', '$2b$10$ygsknRnBJXV2X.I/HzXY..yUmwj/xbK9NN6C0rvYAhh.0GvGnbh2W', '2025-12-04 05:58:29.823059'),
(9, 'demo_user4', 'demo_user4@example.com', '$2b$10$1akS0ajUs4MvvIFGYrzAWeY/HPpi7QTNpKFzZ0ONrO7v/8hpdTRAy', '2025-12-04 06:24:42.471742');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id_index` (`user_id`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_id_index` (`application_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `fk_app_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `reminders`
--
ALTER TABLE `reminders`
  ADD CONSTRAINT `fk_rem_user` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
