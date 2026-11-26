-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 04:46 AM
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
-- Database: `gym_booking_app`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `class_id`, `user_id`, `booking_time`) VALUES
(1, 5, 6, '2026-05-03 14:35:14'),
(2, 6, 6, '2026-05-03 14:35:14'),
(3, 8, 6, '2026-05-03 14:35:14'),
(4, 2, 7, '2026-05-03 14:35:14'),
(5, 3, 7, '2026-05-03 14:35:14'),
(6, 4, 7, '2026-05-03 14:35:14'),
(7, 4, 8, '2026-05-03 14:35:14'),
(8, 6, 8, '2026-05-03 14:35:14'),
(9, 8, 8, '2026-05-03 14:35:14'),
(10, 2, 9, '2026-05-03 14:35:14'),
(11, 4, 9, '2026-05-03 14:35:14'),
(12, 6, 9, '2026-05-03 14:35:14'),
(13, 2, 10, '2026-05-03 14:35:14'),
(14, 7, 10, '2026-05-03 14:35:14'),
(15, 3, 11, '2026-05-03 14:35:14'),
(16, 6, 11, '2026-05-03 14:35:14'),
(17, 4, 12, '2026-05-03 14:35:14'),
(18, 5, 12, '2026-05-03 14:35:14'),
(19, 6, 12, '2026-05-03 14:35:14'),
(20, 1, 13, '2026-05-03 14:35:14'),
(21, 2, 13, '2026-05-03 14:35:14'),
(22, 3, 13, '2026-05-03 14:35:14'),
(23, 4, 14, '2026-05-03 14:35:14'),
(24, 6, 14, '2026-05-03 14:35:14'),
(25, 7, 14, '2026-05-03 14:35:14'),
(26, 1, 15, '2026-05-03 14:35:14'),
(27, 2, 15, '2026-05-03 14:35:14'),
(28, 8, 15, '2026-05-03 14:35:14'),
(29, 10, 6, '2026-05-03 14:35:14'),
(30, 12, 6, '2026-05-03 14:35:14'),
(31, 16, 6, '2026-05-03 14:35:14'),
(32, 10, 7, '2026-05-03 14:35:14'),
(33, 11, 7, '2026-05-03 14:35:14'),
(34, 14, 7, '2026-05-03 14:35:14'),
(35, 9, 8, '2026-05-03 14:35:14'),
(36, 10, 8, '2026-05-03 14:35:14'),
(37, 9, 9, '2026-05-03 14:35:14'),
(38, 10, 9, '2026-05-03 14:35:14'),
(39, 14, 9, '2026-05-03 14:35:14'),
(40, 9, 10, '2026-05-03 14:35:14'),
(41, 13, 10, '2026-05-03 14:35:14'),
(42, 14, 10, '2026-05-03 14:35:14'),
(43, 9, 11, '2026-05-03 14:35:14'),
(44, 14, 11, '2026-05-03 14:35:14'),
(45, 9, 12, '2026-05-03 14:35:14'),
(46, 11, 12, '2026-05-03 14:35:14'),
(47, 12, 13, '2026-05-03 14:35:14'),
(48, 16, 13, '2026-05-03 14:35:15'),
(49, 9, 14, '2026-05-03 14:35:15'),
(50, 16, 14, '2026-05-03 14:35:15'),
(51, 11, 15, '2026-05-03 14:35:15'),
(52, 12, 15, '2026-05-03 14:35:15'),
(53, 14, 15, '2026-05-03 14:35:15'),
(54, 17, 6, '2026-05-03 14:35:15'),
(55, 24, 6, '2026-05-03 14:35:15'),
(56, 18, 7, '2026-05-03 14:35:15'),
(57, 24, 7, '2026-05-03 14:35:15'),
(58, 18, 8, '2026-05-03 14:35:15'),
(59, 21, 8, '2026-05-03 14:35:15'),
(60, 17, 9, '2026-05-03 14:35:15'),
(61, 20, 9, '2026-05-03 14:35:15'),
(62, 23, 9, '2026-05-03 14:35:15'),
(63, 20, 10, '2026-05-03 14:35:15'),
(64, 21, 10, '2026-05-03 14:35:15'),
(65, 23, 10, '2026-05-03 14:35:15'),
(66, 21, 11, '2026-05-03 14:35:15'),
(67, 23, 11, '2026-05-03 14:35:15'),
(68, 20, 12, '2026-05-03 14:35:15'),
(69, 23, 12, '2026-05-03 14:35:15'),
(70, 18, 13, '2026-05-03 14:35:15'),
(71, 21, 13, '2026-05-03 14:35:15'),
(72, 18, 14, '2026-05-03 14:35:15'),
(73, 22, 14, '2026-05-03 14:35:15'),
(74, 23, 14, '2026-05-03 14:35:15'),
(75, 19, 15, '2026-05-03 14:35:15'),
(76, 24, 15, '2026-05-03 14:35:15'),
(77, 28, 6, '2026-05-03 14:35:15'),
(78, 30, 6, '2026-05-03 14:35:15'),
(79, 31, 6, '2026-05-03 14:35:15'),
(80, 26, 7, '2026-05-03 14:35:15'),
(81, 28, 7, '2026-05-03 14:35:15'),
(82, 31, 7, '2026-05-03 14:35:15'),
(83, 28, 8, '2026-05-03 14:35:15'),
(84, 31, 8, '2026-05-03 14:35:15'),
(85, 32, 8, '2026-05-03 14:35:15'),
(86, 25, 9, '2026-05-03 14:35:15'),
(87, 28, 9, '2026-05-03 14:35:15'),
(88, 31, 9, '2026-05-03 14:35:15'),
(89, 25, 10, '2026-05-03 14:35:15'),
(90, 30, 10, '2026-05-03 14:35:15'),
(91, 31, 10, '2026-05-03 14:35:15'),
(92, 26, 11, '2026-05-03 14:35:15'),
(93, 28, 11, '2026-05-03 14:35:15'),
(94, 30, 11, '2026-05-03 14:35:15'),
(95, 27, 12, '2026-05-03 14:35:15'),
(96, 28, 12, '2026-05-03 14:35:15'),
(97, 30, 12, '2026-05-03 14:35:15'),
(98, 26, 13, '2026-05-03 14:35:15'),
(99, 29, 13, '2026-05-03 14:35:15'),
(100, 25, 14, '2026-05-03 14:35:15'),
(101, 27, 14, '2026-05-03 14:35:15'),
(102, 32, 14, '2026-05-03 14:35:15'),
(103, 25, 15, '2026-05-03 14:35:15'),
(104, 26, 15, '2026-05-03 14:35:15'),
(105, 31, 15, '2026-05-03 14:35:15'),
(106, 36, 6, '2026-05-03 14:35:15'),
(107, 40, 6, '2026-05-03 14:35:15'),
(108, 34, 7, '2026-05-03 14:35:15'),
(109, 35, 7, '2026-05-03 14:35:15'),
(110, 36, 7, '2026-05-03 14:35:15'),
(111, 35, 8, '2026-05-03 14:35:15'),
(112, 36, 8, '2026-05-03 14:35:15'),
(113, 40, 8, '2026-05-03 14:35:15'),
(114, 37, 9, '2026-05-03 14:35:15'),
(115, 39, 9, '2026-05-03 14:35:15'),
(116, 37, 10, '2026-05-03 14:35:15'),
(117, 39, 10, '2026-05-03 14:35:15'),
(118, 40, 10, '2026-05-03 14:35:15'),
(119, 37, 11, '2026-05-03 14:35:15'),
(120, 38, 11, '2026-05-03 14:35:15'),
(121, 34, 12, '2026-05-03 14:35:15'),
(122, 37, 12, '2026-05-03 14:35:15'),
(123, 40, 12, '2026-05-03 14:35:15'),
(124, 38, 13, '2026-05-03 14:35:15'),
(125, 39, 13, '2026-05-03 14:35:15'),
(126, 40, 13, '2026-05-03 14:35:15'),
(127, 38, 14, '2026-05-03 14:35:15'),
(128, 40, 14, '2026-05-03 14:35:15'),
(129, 34, 15, '2026-05-03 14:35:15'),
(130, 39, 15, '2026-05-03 14:35:15'),
(131, 40, 15, '2026-05-03 14:35:15'),
(132, 42, 6, '2026-05-03 14:35:15'),
(133, 44, 6, '2026-05-03 14:35:15'),
(134, 45, 6, '2026-05-03 14:35:15'),
(135, 42, 7, '2026-05-03 14:35:15'),
(136, 46, 7, '2026-05-03 14:35:15'),
(137, 48, 7, '2026-05-03 14:35:15'),
(138, 44, 8, '2026-05-03 14:35:15'),
(139, 47, 8, '2026-05-03 14:35:15'),
(140, 42, 9, '2026-05-03 14:35:15'),
(141, 46, 9, '2026-05-03 14:35:15'),
(142, 43, 10, '2026-05-03 14:35:15'),
(143, 45, 10, '2026-05-03 14:35:15'),
(144, 46, 10, '2026-05-03 14:35:15'),
(145, 42, 11, '2026-05-03 14:35:15'),
(146, 47, 11, '2026-05-03 14:35:15'),
(147, 42, 12, '2026-05-03 14:35:15'),
(148, 48, 12, '2026-05-03 14:35:15'),
(149, 44, 13, '2026-05-03 14:35:15'),
(150, 47, 13, '2026-05-03 14:35:15'),
(151, 41, 14, '2026-05-03 14:35:15'),
(152, 45, 14, '2026-05-03 14:35:15'),
(153, 48, 14, '2026-05-03 14:35:15'),
(154, 44, 15, '2026-05-03 14:35:15'),
(155, 48, 15, '2026-05-03 14:35:15'),
(156, 49, 6, '2026-05-03 14:35:15'),
(157, 50, 6, '2026-05-03 14:35:15'),
(158, 53, 6, '2026-05-03 14:35:15'),
(159, 51, 7, '2026-05-03 14:35:15'),
(160, 54, 7, '2026-05-03 14:35:15'),
(161, 55, 7, '2026-05-03 14:35:15'),
(162, 49, 8, '2026-05-03 14:35:15'),
(163, 53, 8, '2026-05-03 14:35:15'),
(164, 49, 9, '2026-05-03 14:35:15'),
(165, 50, 9, '2026-05-03 14:35:15'),
(166, 55, 9, '2026-05-03 14:35:15'),
(167, 50, 10, '2026-05-03 14:35:15'),
(168, 53, 10, '2026-05-03 14:35:15'),
(169, 54, 10, '2026-05-03 14:35:15'),
(170, 52, 11, '2026-05-03 14:35:15'),
(171, 54, 11, '2026-05-03 14:35:15'),
(172, 49, 12, '2026-05-03 14:35:15'),
(173, 50, 12, '2026-05-03 14:35:15'),
(174, 52, 12, '2026-05-03 14:35:15'),
(175, 54, 13, '2026-05-03 14:35:15'),
(176, 55, 13, '2026-05-03 14:35:15'),
(177, 49, 14, '2026-05-03 14:35:15'),
(178, 50, 14, '2026-05-03 14:35:15'),
(179, 56, 14, '2026-05-03 14:35:15'),
(180, 51, 15, '2026-05-03 14:35:15'),
(181, 52, 15, '2026-05-03 14:35:15');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `trainer_id` int(11) NOT NULL,
  `class_datetime` datetime NOT NULL,
  `max_capacity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `title`, `trainer_id`, `class_datetime`, `max_capacity`) VALUES
(1, '🥊 Boxing Fundamentals', 2, '2026-05-05 09:00:00', 0),
(2, '🚴 Cardio Spin', 2, '2026-05-05 18:00:00', 0),
(3, '🥊 Boxing Fundamentals', 3, '2026-05-05 09:00:00', 0),
(4, '🏃‍♂️ Hyrox Pro Training', 3, '2026-05-05 18:00:00', 0),
(5, '🧘‍♀️ Core & Flexibility', 4, '2026-05-05 09:00:00', 0),
(6, '🥊 Boxing Fundamentals', 4, '2026-05-05 18:00:00', 0),
(7, '🚴 Cardio Spin', 5, '2026-05-05 09:00:00', 0),
(8, '🏃‍♂️ Hyrox Pro Training', 5, '2026-05-05 18:00:00', 0),
(9, '🏃‍♂️ Hyrox Pro Training', 2, '2026-05-06 09:00:00', 0),
(10, '🏋️‍♀️ Heavy Lifting', 2, '2026-05-06 18:00:00', 0),
(11, '🏃‍♂️ Hyrox Pro Training', 3, '2026-05-06 09:00:00', 0),
(12, '🏋️‍♀️ Heavy Lifting', 3, '2026-05-06 18:00:00', 0),
(13, '🏃‍♂️ Hyrox Pro Training', 4, '2026-05-06 09:00:00', 0),
(14, '🏋️‍♀️ Heavy Lifting', 4, '2026-05-06 18:00:00', 0),
(15, '🚴 Cardio Spin', 5, '2026-05-06 09:00:00', 0),
(16, '🏋️‍♀️ Heavy Lifting', 5, '2026-05-06 18:00:00', 0),
(17, '🏃‍♂️ Hyrox Pro Training', 2, '2026-05-07 09:00:00', 0),
(18, '🏋️‍♀️ Heavy Lifting', 2, '2026-05-07 18:00:00', 0),
(19, '🏋️‍♀️ Heavy Lifting', 3, '2026-05-07 09:00:00', 0),
(20, '🏃‍♂️ Hyrox Pro Training', 3, '2026-05-07 18:00:00', 0),
(21, '🧘‍♀️ Core & Flexibility', 4, '2026-05-07 09:00:00', 0),
(22, '🧘‍♀️ Core & Flexibility', 4, '2026-05-07 18:00:00', 0),
(23, '🏋️‍♀️ Heavy Lifting', 5, '2026-05-07 09:00:00', 0),
(24, '🏋️‍♀️ Heavy Lifting', 5, '2026-05-07 18:00:00', 0),
(25, '🧘‍♀️ Core & Flexibility', 2, '2026-05-08 09:00:00', 0),
(26, '🥊 Boxing Fundamentals', 2, '2026-05-08 18:00:00', 0),
(27, '🚴 Cardio Spin', 3, '2026-05-08 09:00:00', 0),
(28, '🧘‍♀️ Core & Flexibility', 3, '2026-05-08 18:00:00', 0),
(29, '🏋️‍♀️ Heavy Lifting', 4, '2026-05-08 09:00:00', 0),
(30, '🚴 Cardio Spin', 4, '2026-05-08 18:00:00', 0),
(31, '🚴 Cardio Spin', 5, '2026-05-08 09:00:00', 0),
(32, '🧘‍♀️ Core & Flexibility', 5, '2026-05-08 18:00:00', 0),
(33, '🥊 Boxing Fundamentals', 2, '2026-05-09 09:00:00', 0),
(34, '🚴 Cardio Spin', 2, '2026-05-09 18:00:00', 0),
(35, '🧘‍♀️ Core & Flexibility', 3, '2026-05-09 09:00:00', 0),
(36, '🥊 Boxing Fundamentals', 3, '2026-05-09 18:00:00', 0),
(37, '🏃‍♂️ Hyrox Pro Training', 4, '2026-05-09 09:00:00', 0),
(38, '🏃‍♂️ Hyrox Pro Training', 4, '2026-05-09 18:00:00', 0),
(39, '🏋️‍♀️ Heavy Lifting', 5, '2026-05-09 09:00:00', 0),
(40, '🥊 Boxing Fundamentals', 5, '2026-05-09 18:00:00', 0),
(41, '🧘‍♀️ Core & Flexibility', 2, '2026-05-10 09:00:00', 0),
(42, '🥊 Boxing Fundamentals', 2, '2026-05-10 18:00:00', 0),
(43, '🏃‍♂️ Hyrox Pro Training', 3, '2026-05-10 09:00:00', 0),
(44, '🥊 Boxing Fundamentals', 3, '2026-05-10 18:00:00', 0),
(45, '🥊 Boxing Fundamentals', 4, '2026-05-10 09:00:00', 0),
(46, '🏃‍♂️ Hyrox Pro Training', 4, '2026-05-10 18:00:00', 0),
(47, '🏃‍♂️ Hyrox Pro Training', 5, '2026-05-10 09:00:00', 0),
(48, '🏃‍♂️ Hyrox Pro Training', 5, '2026-05-10 18:00:00', 0),
(49, '🏃‍♂️ Hyrox Pro Training', 2, '2026-05-11 09:00:00', 0),
(50, '🚴 Cardio Spin', 2, '2026-05-11 18:00:00', 0),
(51, '🚴 Cardio Spin', 3, '2026-05-11 09:00:00', 0),
(52, '🏋️‍♀️ Heavy Lifting', 3, '2026-05-11 18:00:00', 0),
(53, '🏋️‍♀️ Heavy Lifting', 4, '2026-05-11 09:00:00', 0),
(54, '🏃‍♂️ Hyrox Pro Training', 4, '2026-05-11 18:00:00', 0),
(55, '🚴 Cardio Spin', 5, '2026-05-11 09:00:00', 0),
(56, '🏋️‍♀️ Heavy Lifting', 5, '2026-05-11 18:00:00', 0),
(58, 'Spin Class', 2, '2026-05-04 16:40:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','organiser','attendee') DEFAULT 'attendee',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Admin Boss', 'admin@gym.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'admin', '2026-05-03 14:35:14'),
(2, 'Sarah Connor', 'sarah@gym.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'organiser', '2026-05-03 14:35:14'),
(3, 'Mike Tyson', 'mike@gym.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'organiser', '2026-05-03 14:35:14'),
(4, 'Dwayne Johnson', 'dwayne@gym.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'organiser', '2026-05-03 14:35:14'),
(5, 'Ronda Rousey', 'ronda@gym.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'organiser', '2026-05-03 14:35:14'),
(6, 'Member 1', 'member1@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(7, 'Member 2', 'member2@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(8, 'Member 3', 'member3@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(9, 'Member 4', 'member4@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(10, 'Member 5', 'member5@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(11, 'Member 6', 'member6@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(12, 'Member 7', 'member7@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(13, 'Member 8', 'member8@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(14, 'Member 9', 'member9@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14'),
(15, 'Member 10', 'member10@member.com', '$2y$10$OsHlv7lB6Y2Q1DPTOiGk6eiT/pIon9GZIORA3f3c0xBWvaQshng3e', 'attendee', '2026-05-03 14:35:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trainer_id` (`trainer_id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
