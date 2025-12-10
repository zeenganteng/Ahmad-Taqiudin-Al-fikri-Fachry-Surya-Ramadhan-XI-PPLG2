-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2025 at 03:54 AM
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
-- Database: `event_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `event_date`, `location`, `photo`) VALUES
(8, 'MLBB EVENTS', 'Untuk Umum \r\nHTM = 50K / Tim', '2025-12-31', 'jakarta barat', '6938d9be437d1.jpg'),
(9, 'FREE FIRE x SUKRO', 'untuk umum dan sekolah\r\nHTM = FREE', '2025-12-31', 'pos bloc jkarta', '6938dab3e0cbc.jpg'),
(10, 'BLOODSTRIKE EVENT', 'untuk umum\r\nHTM = FREE', '2025-11-06', 'warung mbah', '6938db63c5026.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `id_game` varchar(100) DEFAULT NULL,
  `username_game` varchar(100) DEFAULT NULL,
  `nama_tim` varchar(150) DEFAULT NULL,
  `nama_kapten` varchar(150) DEFAULT NULL,
  `wa_kapten` varchar(30) DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_registrations`
--

INSERT INTO `event_registrations` (`id`, `event_id`, `user_id`, `id_game`, `username_game`, `nama_tim`, `nama_kapten`, `wa_kapten`, `reg_date`) VALUES
(13, 8, 7, NULL, 'uhudhasiuhdauj', 'audah', 'sufi', '039923297372', '2025-12-10 02:24:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'Admin2', 'admin@gmail.com', '$2y$10$Xbz98w81a1qiYIr5fjgwxOYY0pqJ6SCVe.tcAxBxWcQoSSzgqvs0y', 'admin'),
(2, 'Admin3', 'azw@gmail.com', '$2y$10$i78IkEnMz/Mpd0bv8aya4uCq8/d2Mi9Yaq.B8SBPQ/7qYUE.3MgbW', 'admin'),
(3, 'p', 'ze@gmail.com', '$2y$10$WqxvQVx.V2zzUk/9X8PqwuHF3MGhSTAIox8MAhBk3ZlYnciKQYYu.', 'user'),
(5, 'Admin', 'zee@gmail.com', '$2y$10$7na413TTOyzDa6NrY/U4UONdG70S8E1gPbcNl8g8tsRkV1z5pAsBi', 'admin'),
(6, 'surya', 'fachry@gmail.com', '$2y$10$dF3rhhAhwOStRoRiA38q/eOFdGVaK5ZDbMyaeah1LHPIRCpbKXnoq', 'user'),
(7, 'surya', 'surya@gmail.com', '$2y$10$h9hCe34mg6k2RPbgpvSh2eRnHZu.qhos8fnsE3mYgvvRDJwEXMaVe', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_registrations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
