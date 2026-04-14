-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 10:48 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crsp_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(3, 'admin', '$2y$10$HTgluZ/jN80HlBEZZpGaIerRHKAwWdgVLnFgA3fCI3T5DO3JDhTpC'),
(4, 'Fifi', '$2y$10$Oby6WJBlWvQV/QlT9.kCm./FxAE7f3qkUUCmDWMp43M4HCAduhWZa');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_requests`
--

CREATE TABLE `borrow_requests` (
  `id` int(11) NOT NULL,
  `borrower_id` int(11) NOT NULL,
  `lender_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','returned') DEFAULT 'pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_requests`
--

INSERT INTO `borrow_requests` (`id`, `borrower_id`, `lender_id`, `item_id`, `status`, `request_date`, `return_date`) VALUES
(8, 5, 6, 5, 'rejected', '2025-03-12 08:36:22', NULL),
(13, 5, 4, 7, 'returned', '2025-03-22 15:10:42', NULL),
(15, 5, 4, 8, 'returned', '2025-03-23 12:45:09', NULL),
(16, 5, 6, 5, 'approved', '2025-03-24 12:59:20', NULL),
(17, 5, 4, 7, 'returned', '2025-03-24 13:06:23', NULL),
(24, 9, 10, 11, 'approved', '2025-04-02 18:54:04', NULL),
(25, 9, 10, 12, 'pending', '2025-04-02 18:54:17', NULL),
(28, 12, 4, 7, 'approved', '2025-04-10 18:38:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `timestamp`, `is_read`) VALUES
(3, 4, 5, 'The return date is 24th May 2025, kindly respond for pick up information.', '2025-03-22 14:46:31', 1),
(4, 5, 4, 'Thankyou. Is Thursday afternoon okay?', '2025-03-22 14:48:15', 1),
(5, 4, 5, 'Yes it is', '2025-03-22 14:49:52', 1),
(6, 9, 10, 'hey', '2025-04-02 19:58:55', 1),
(7, 10, 9, 'hello', '2025-04-02 20:01:04', 1),
(9, 4, 12, 'The pick up location is in the town hall', '2025-04-10 18:41:51', 1),
(10, 12, 4, 'Thankyou', '2025-04-10 18:43:23', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `sender_id`, `message`, `timestamp`, `is_read`) VALUES
(1, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-07 14:18:08', 1),
(2, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-07 16:04:41', 1),
(3, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-10 13:14:24', 1),
(4, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-10 13:22:22', 1),
(5, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-10 13:22:29', 1),
(6, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-10 13:22:32', 1),
(7, 6, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-12 08:36:22', 0),
(8, 4, NULL, 'User ID 6 has requested to borrow your item.', '2025-03-12 08:56:45', 1),
(9, 6, NULL, 'User ID 7 has requested to borrow your item.', '2025-03-13 13:15:30', 0),
(10, 4, NULL, 'User ID 8 has requested to borrow your item.', '2025-03-13 15:57:41', 1),
(11, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-17 18:11:17', 1),
(12, 5, NULL, 'You have a new message!', '2025-03-22 14:46:31', 1),
(13, 4, NULL, 'You have a new message!', '2025-03-22 14:48:15', 1),
(14, 5, NULL, 'You have a new message!', '2025-03-22 14:49:52', 1),
(15, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-22 15:10:42', 1),
(16, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-22 15:10:48', 1),
(17, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-23 12:45:09', 1),
(18, 6, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-24 12:59:20', 0),
(19, 5, 6, NULL, '2025-03-24 13:01:10', 1),
(20, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-24 13:06:23', 1),
(21, 5, 4, 'Your borrow request has been approved by User ID: 4', '2025-03-24 13:06:46', 1),
(22, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-24 13:11:21', 1),
(23, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-24 13:11:22', 1),
(24, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-24 13:31:18', 1),
(25, 5, 4, 'Your borrow request has been rejected by User ID: 4', '2025-03-24 13:31:53', 1),
(26, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-26 16:39:07', 1),
(27, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-26 16:39:10', 1),
(28, 4, NULL, 'User ID 5 has requested to borrow your item.', '2025-03-26 16:39:12', 1),
(29, 5, 4, 'Your borrow request has been approved by User ID: 4', '2025-03-26 16:40:37', 1),
(30, 5, 4, 'Your borrow request has been rejected by User ID: 4', '2025-03-26 16:40:40', 1),
(31, 5, 4, 'Your borrow request has been rejected by User ID: 4', '2025-03-26 16:40:42', 1),
(32, 10, NULL, 'User ID 9 has requested to borrow your item.', '2025-04-02 18:54:04', 1),
(33, 10, NULL, 'User ID 9 has requested to borrow your item.', '2025-04-02 18:54:17', 1),
(34, 10, NULL, 'User ID 9 has requested to borrow your item.', '2025-04-02 18:54:30', 1),
(35, 9, 10, 'Your borrow request has been approved by User ID: 10', '2025-04-02 18:55:15', 1),
(36, 10, NULL, 'New message received from User ID 9', '2025-04-02 19:58:55', 1),
(37, 9, NULL, 'New message received from User ID 10', '2025-04-02 20:01:04', 1),
(39, 12, NULL, 'Your borrow request has been approved by User ID: 11', '2025-04-10 16:15:49', 1),
(40, 4, NULL, 'User ID 12 has requested to borrow your item.', '2025-04-10 18:38:46', 1),
(42, 12, 4, 'Your borrow request has been approved by User ID: 4', '2025-04-10 18:41:00', 1),
(43, 12, NULL, 'New message received from User ID 4', '2025-04-10 18:41:51', 1),
(44, 4, NULL, 'New message received from User ID 12', '2025-04-10 18:43:23', 1);

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `item_condition` varchar(50) NOT NULL,
  `status` enum('available','borrowed') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`id`, `user_id`, `name`, `category`, `description`, `item_condition`, `status`, `created_at`, `image`) VALUES
(5, 6, 'Air Fryer', 'Appliances', 'Ninja Air Fryer', 'Good', 'available', '2025-03-12 08:33:34', NULL),
(7, 4, 'Hammer', 'Tools', 'wooden handle', 'Good', 'borrowed', '2025-03-22 14:55:10', NULL),
(8, 4, 'Spirit Level', 'Tools', 'Glass tube.', 'Good', 'available', '2025-03-23 12:44:21', NULL),
(11, 10, 'Screw Driver', 'Tools', 'New ', 'Great', 'available', '2025-04-02 18:45:33', NULL),
(12, 10, 'Toaster', 'Appliances', 'Steel', 'fair', 'available', '2025-04-02 18:46:25', NULL),
(14, 10, 'Dryer', 'Appliances', 'For clothes', 'Good', 'available', '2025-04-02 18:47:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('borrower','lender','admin') NOT NULL DEFAULT 'borrower',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(4, 'Letty Mane', 'lettymane@gmail.com', '$2y$10$5.9ryUF.TRP8D.vckiauQuHbWTc0XKzqAPVg8.DfGV0M.eSzIZHqS', 'lender', '2025-03-06 14:34:11'),
(5, 'Joan Lynn', 'joanlynn@gmail.com', '$2y$10$yyBy2nuU1ttgBCJiCPUnuOBLxe8NbzJlIgYAOaOgisAfIy7oUiD7K', 'borrower', '2025-03-07 12:57:40'),
(6, 'Fifi Andeso', 'andesohfifi@gmail.com', '$2y$10$sT1Kx6OyrVFYHuHwsFwXHuPfZoh6rXJkejbcLi/Ftpmjv1QxizxZG', 'lender', '2025-03-12 08:26:47'),
(9, 'John Doe', 'johndoe@gmail.com', '$2y$10$a13sPWUhCB/qRJLvEFq/p.BxWVL7862sLYv4Dqn7JNPYXTzXl54mq', 'borrower', '2025-04-02 18:34:15'),
(10, 'Jessie may', 'jessymay@gmail.com', '$2y$10$MXjR6jP7TvSs29DurjstPuDW6eDW2YQna0I1Ls1bZM3ijFN9fITIa', 'lender', '2025-04-02 18:38:53'),
(12, 'passion ', 'passion@gmail.com', '$2y$10$IZBP/V33Nz0BkauMJJPVpePIly2ARXnBsFTRmNVJWpw6Ag2adqUCq', 'borrower', '2025-04-09 11:54:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrower_id` (`borrower_id`),
  ADD KEY `lender_id` (`lender_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_sender` (`sender_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrow_requests`
--
ALTER TABLE `borrow_requests`
  ADD CONSTRAINT `borrow_requests_ibfk_1` FOREIGN KEY (`borrower_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrow_requests_ibfk_2` FOREIGN KEY (`lender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrow_requests_ibfk_3` FOREIGN KEY (`item_id`) REFERENCES `resources` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
