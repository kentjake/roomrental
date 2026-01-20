-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 19, 2025 at 12:37 PM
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
-- Database: `db`
--

-- --------------------------------------------------------

--
-- Table structure for table `landlord`
--

CREATE TABLE `landlord` (
  `landlords_id` int(11) NOT NULL,
  `full_name` varchar(60) DEFAULT NULL,
  `contact_info` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `landlord`
--

INSERT INTO `landlord` (`landlords_id`, `full_name`, `contact_info`, `user_id`) VALUES
(1, 'John Smith', 912345678, 1),
(2, 'Mary Johnson', 923456789, 4),
(3, 'Robert Brown', 934567890, 7),
(4, 'James Davis', 945678901, 10),
(5, 'Michael Miller', 956789012, 1),
(6, 'Sarah Wilson', 967890123, 4),
(7, 'David Moore', 978901234, 7),
(8, 'Laura Taylor', 989012345, 10),
(9, 'Daniel Anderson', 990123456, 1),
(10, 'Emma Thomas', 901234567, 4);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL COMMENT 'Unique ID',
  `amount` decimal(10,0) DEFAULT NULL COMMENT 'Amount paid',
  `payment_date` datetime DEFAULT NULL COMMENT 'When payment was made',
  `payment_scheme` varchar(40) DEFAULT NULL,
  `application_id` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `amount`, `payment_date`, `payment_scheme`, `application_id`) VALUES
(1, 5000, '2025-01-05 00:00:00', 'Monthly', 'APP001'),
(2, 7000, '2025-02-05 00:00:00', 'Monthly', 'APP002'),
(3, 6000, '2025-03-05 00:00:00', 'Monthly', 'APP003'),
(4, 4500, '2025-04-05 00:00:00', 'Monthly', 'APP004'),
(5, 8000, '2025-05-05 00:00:00', 'Monthly', 'APP005'),
(6, 5200, '2025-06-05 00:00:00', 'Monthly', 'APP006'),
(7, 7500, '2025-07-05 00:00:00', 'Monthly', 'APP007'),
(8, 6200, '2025-08-05 00:00:00', 'Monthly', 'APP008'),
(9, 4700, '2025-09-05 00:00:00', 'Monthly', 'APP009'),
(10, 8500, '2025-10-05 00:00:00', 'Monthly', 'APP010');

-- --------------------------------------------------------

--
-- Table structure for table `rental_application`
--

CREATE TABLE `rental_application` (
  `application_id` varchar(40) NOT NULL,
  `tenant_id` int(11) NOT NULL COMMENT '	Applicant (linked to tenant)',
  `status` varchar(40) DEFAULT NULL COMMENT 'pending'', ''approved'', or ''rejected',
  `landlords_id` int(11) DEFAULT NULL,
  `lease_start` datetime DEFAULT NULL,
  `lease_end` datetime DEFAULT NULL,
  `room_id` int(11) DEFAULT NULL,
  `duration` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rental_application`
--

INSERT INTO `rental_application` (`application_id`, `tenant_id`, `status`, `landlords_id`, `lease_start`, `lease_end`, `room_id`, `duration`) VALUES
('APP001', 1, 'pending', 1, '2025-01-01 00:00:00', '2025-06-30 00:00:00', 1, '6 months'),
('APP002', 2, 'approved', 2, '2025-02-01 00:00:00', '2025-12-31 00:00:00', 2, '11 months'),
('APP003', 3, 'rejected', 3, '2025-03-01 00:00:00', '2025-09-30 00:00:00', 3, '7 months'),
('APP004', 4, 'approved', 4, '2025-04-01 00:00:00', '2026-03-31 00:00:00', 4, '1 year'),
('APP005', 5, 'pending', 1, '2025-05-01 00:00:00', '2025-08-31 00:00:00', 5, '4 months'),
('APP006', 6, 'approved', 2, '2025-06-01 00:00:00', '2025-11-30 00:00:00', 6, '6 months'),
('APP007', 7, 'rejected', 3, '2025-07-01 00:00:00', '2025-09-30 00:00:00', 7, '3 months'),
('APP008', 8, 'pending', 4, '2025-08-01 00:00:00', '2026-07-31 00:00:00', 8, '1 year'),
('APP009', 9, 'approved', 1, '2025-09-01 00:00:00', '2026-02-28 00:00:00', 9, '6 months'),
('APP010', 10, 'pending', 2, '2025-10-01 00:00:00', '2026-03-31 00:00:00', 10, '6 months');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL COMMENT 'Unique ID for each property',
  `rental_amount` int(11) DEFAULT NULL COMMENT 'Monthly rent amount',
  `status` varchar(50) DEFAULT NULL COMMENT 'Yes or No (available or not)',
  `room_type` varchar(80) DEFAULT NULL COMMENT 'what kind of rooms ',
  `room_description` varchar(200) DEFAULT NULL COMMENT 'description of the room'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `rental_amount`, `status`, `room_type`, `room_description`) VALUES
(1, 5000, 'Yes', 'Studio', 'Single studio unit'),
(2, 7000, 'No', '1-Bedroom', 'One bedroom apartment'),
(3, 6000, 'Yes', '2-Bedroom', 'Two-bedroom apartment'),
(4, 4500, 'Yes', 'Dorm', 'Shared dorm room'),
(5, 8000, 'No', 'Loft', 'Spacious loft unit'),
(6, 5200, 'Yes', 'Studio', 'Studio with balcony'),
(7, 7500, 'Yes', '1-Bedroom', 'Modern 1-bedroom apartment'),
(8, 6200, 'Yes', '2-Bedroom', 'Two-bedroom with parking'),
(9, 4700, 'No', 'Dorm', 'Shared dormitory'),
(10, 8500, 'Yes', 'Loft', 'Premium loft apartment');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `tenant_id` int(11) NOT NULL,
  `full_name` varchar(50) DEFAULT NULL COMMENT 'Tenant''s full name',
  `contact_info` varchar(40) DEFAULT NULL COMMENT '	Email or phone number',
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`tenant_id`, `full_name`, `contact_info`, `user_id`) VALUES
(1, 'Alice White', 'alice@example.com', 2),
(2, 'Chris Green', 'chris@example.com', 3),
(3, 'Sophia King', 'sophia@example.com', 5),
(4, 'James Lee', 'james@example.com', 6),
(5, 'Olivia Martin', 'olivia@example.com', 8),
(6, 'Ethan Harris', 'ethan@example.com', 9),
(7, 'Ava Lewis', 'ava@example.com', 2),
(8, 'Mason Walker', 'mason@example.com', 3),
(9, 'Isabella Hall', 'isabella@example.com', 5),
(10, 'Liam Allen', 'liam@example.com', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL COMMENT 'Unique ID for each user',
  `username` varchar(40) DEFAULT NULL COMMENT 'Username for login',
  `password` varchar(40) DEFAULT NULL COMMENT 'Encrypted password',
  `role` decimal(10,0) DEFAULT NULL COMMENT '''landlord'' or ''tenant'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'landlord1', 'pass123', 1),
(2, 'tenant1', 'pass123', 2),
(3, 'tenant2', 'pass123', 2),
(4, 'landlord2', 'pass123', 1),
(5, 'tenant3', 'pass123', 2),
(6, 'tenant4', 'pass123', 2),
(7, 'landlord3', 'pass123', 1),
(8, 'tenant5', 'pass123', 2),
(9, 'tenant6', 'pass123', 2),
(10, 'landlord4', 'pass123', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `landlord`
--
ALTER TABLE `landlord`
  ADD PRIMARY KEY (`landlords_id`),
  ADD KEY `Users_landlord` (`user_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `rental_application_Payments` (`application_id`);

--
-- Indexes for table `rental_application`
--
ALTER TABLE `rental_application`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `Tenants_rental_application` (`tenant_id`),
  ADD KEY `landlord_rental_application` (`landlords_id`),
  ADD KEY `Rooms_rental_application` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`tenant_id`),
  ADD KEY `Users_Tenants` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `landlord`
--
ALTER TABLE `landlord`
  MODIFY `landlords_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique ID', AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique ID for each property', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `tenant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Unique ID for each user', AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `landlord`
--
ALTER TABLE `landlord`
  ADD CONSTRAINT `Users_landlord` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `rental_application_Payments` FOREIGN KEY (`application_id`) REFERENCES `rental_application` (`application_id`);

--
-- Constraints for table `rental_application`
--
ALTER TABLE `rental_application`
  ADD CONSTRAINT `Rooms_rental_application` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`room_id`),
  ADD CONSTRAINT `Tenants_rental_application` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`tenant_id`),
  ADD CONSTRAINT `landlord_rental_application` FOREIGN KEY (`landlords_id`) REFERENCES `landlord` (`landlords_id`);

--
-- Constraints for table `tenants`
--
ALTER TABLE `tenants`
  ADD CONSTRAINT `Users_Tenants` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
