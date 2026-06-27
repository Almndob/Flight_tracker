-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 22 أكتوبر 2025 الساعة 19:11
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `flight_tracker`
--

-- --------------------------------------------------------

--
-- بنية الجدول `airlines`
--

CREATE TABLE `airlines` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `airlines`
--

INSERT INTO `airlines` (`id`, `name`, `logo`) VALUES
(1, 'flyadeal', 'flyadeal.jpg'),
(2, 'flynas', 'flynas.jpg'),
(3, 'Saudia', 'saudia.jpg'),
(4, 'Saudia Gulf', 'saudi_gulf.jpg');

-- --------------------------------------------------------

--
-- بنية الجدول `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `flight_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `flight_id`, `seat_number`, `booking_time`) VALUES
(21, 15, 1, '12A', '2025-10-22 15:07:15'),
(23, 16, 3, '8B', '2025-10-22 15:07:15'),
(24, 17, 2, '14F', '2025-10-22 15:07:15'),
(25, 16, 6, '7A', '2025-10-22 15:07:15'),
(26, 15, 4, '2', '2025-10-22 15:55:28');

-- --------------------------------------------------------

--
-- بنية الجدول `flights`
--

CREATE TABLE `flights` (
  `id` int(11) NOT NULL,
  `flight_number` varchar(50) NOT NULL,
  `airline_id` int(11) DEFAULT NULL,
  `origin` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `gate` varchar(10) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'On Time'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `flights`
--

INSERT INTO `flights` (`id`, `flight_number`, `airline_id`, `origin`, `destination`, `departure_time`, `arrival_time`, `gate`, `status`) VALUES
(1, 'SV101', 3, 'Jeddah', 'Riyadh', '2025-10-23 08:00:00', '2025-10-23 09:45:00', 'A12', 'On Time'),
(2, 'SV202', 3, 'Riyadh', 'Dammam', '2025-10-23 11:30:00', '2025-10-23 12:25:00', 'B7', 'Delayed'),
(3, 'FN303', 2, 'Jeddah', 'Abha', '2025-10-23 15:00:00', '2025-10-23 16:40:00', 'C3', 'On Time'),
(4, 'FA404', 1, 'Riyadh', 'Jeddah', '2025-10-24 06:30:00', '2025-10-24 08:15:00', 'D1', 'On Time'),
(5, 'NS505', 4, 'Dammam', 'Medina', '2025-10-24 13:20:00', '2025-10-24 15:00:00', 'E5', 'Cancelled'),
(6, 'SV606', 3, 'Medina', 'Riyadh', '2025-10-25 09:00:00', '2025-10-25 10:30:00', 'A8', 'On Time'),
(7, 'SV101', 3, 'Jeddah', 'Riyadh', '2025-10-23 08:00:00', '2025-10-23 09:45:00', 'A12', 'On Time'),
(8, 'SV202', 3, 'Riyadh', 'Dammam', '2025-10-23 11:30:00', '2025-10-23 12:25:00', 'B7', 'Delayed'),
(9, 'FN303', 2, 'Jeddah', 'Abha', '2025-10-23 15:00:00', '2025-10-23 16:40:00', 'C3', 'On Time'),
(10, 'FA404', 1, 'Riyadh', 'Jeddah', '2025-10-24 06:30:00', '2025-10-24 08:15:00', 'D1', 'On Time'),
(11, 'NS505', 4, 'Dammam', 'Medina', '2025-10-24 13:20:00', '2025-10-24 15:00:00', 'E5', 'Cancelled'),
(12, 'SV606', 3, 'Medina', 'Riyadh', '2025-10-25 09:00:00', '2025-10-25 10:30:00', 'A8', 'On Time');

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(6, 15, 'Your flight SV101 from Jeddah to Riyadh is confirmed.', 1, '2025-10-22 15:08:17'),
(7, 15, 'Your flight FA404 is now boarding at Gate D1.', 1, '2025-10-22 15:08:17'),
(8, 16, 'Your flight FN303 has departed successfully.', 1, '2025-10-22 15:08:17'),
(9, 17, 'Your flight SV202 has been delayed by 30 minutes.', 0, '2025-10-22 15:08:17'),
(10, 16, 'Your booking for flight SV606 is confirmed.', 0, '2025-10-22 15:08:17'),
(11, 15, 'Your booking for flight FA404 has been confirmed. Seat: 2.', 1, '2025-10-22 15:55:28');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `passport_number` varchar(100) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `passport_number`, `role`) VALUES
(14, 'Admin User', 'admin@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', NULL, 'admin'),
(15, 'Ahmed Al-Qahtani', 'ahmed@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'P1234567', 'user'),
(16, 'Sara Al-Harbi', 'sara@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'P7654321', 'user'),
(17, 'Mohammed Al-Zahrani', 'mohammed@example.com', '$2y$10$zxIhg9B6VoLIQqFrYUqI2eis.fFDbXKIKqIYEmQNkSzmmGYvvUeui', 'P9876543', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `airlines`
--
ALTER TABLE `airlines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flight_id` (`flight_id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `airline_id` (`airline_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `airlines`
--
ALTER TABLE `airlines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`id`);

--
-- قيود الجداول `flights`
--
ALTER TABLE `flights`
  ADD CONSTRAINT `flights_ibfk_1` FOREIGN KEY (`airline_id`) REFERENCES `airlines` (`id`);

--
-- قيود الجداول `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
