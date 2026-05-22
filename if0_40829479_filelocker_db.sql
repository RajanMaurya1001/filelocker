-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql306.infinityfree.com
-- Generation Time: May 22, 2026 at 02:45 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40829479_filelocker_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `icon`) VALUES
(1, 'Identity', 'fa-id-card'),
(2, 'Education', 'fa-graduation-cap'),
(3, 'Finance', 'fa-wallet'),
(4, 'Health', 'fa-heartbeat'),
(5, 'Others', 'fa-folder');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `doc_name` varchar(150) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(20) DEFAULT NULL,
  `file_size` varchar(20) DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `user_id`, `category_id`, `doc_name`, `file_path`, `file_type`, `file_size`, `upload_date`) VALUES
(23, 6, 2, '10TH Marksheet', '2aa0c2124acccf4c7cd2198fc93567b9.dat', 'jpg', '703.7 KB', '2026-01-21 16:10:59'),
(24, 6, 2, '12TH Marksheet', 'c7ab37f671f1aad25c0f2478272d5d28.dat', 'jpg', '269.69 KB', '2026-01-21 16:11:52'),
(25, 6, 2, '12TH Marksheet_pdf', '1b151a851ea4e00ed919b1249aa0db0b.dat', 'pdf', '54.89 KB', '2026-01-21 16:13:01'),
(26, 6, 2, '1ST Year_Diploma_Result_pdf', 'ca2632c571e57e6be5710ab249b55fbe.dat', 'pdf', '146.39 KB', '2026-01-21 16:13:55'),
(27, 6, 2, '2ND Year_Diploma_Result_pdf', '5942b7dc29511c931dcce0fd4d18fdc8.dat', 'pdf', '221.05 KB', '2026-01-21 16:15:03'),
(28, 6, 2, 'Final_Year_Diploma_Result_pdf', '38c9bda065d4e84fabff72a979dab483.dat', 'pdf', '218.63 KB', '2026-01-21 16:17:05'),
(31, 6, 1, 'Clone_Aadhar_Card_pdf', '1c84248417e8fdb5af16f8646e3a96a3.dat', 'pdf', '744.98 KB', '2026-01-21 16:22:37'),
(33, 6, 5, 'Donation shivratri', 'f6214a0027a0e25d0309d2add2a8ebd6.dat', 'pdf', '56.47 KB', '2026-02-14 12:31:41'),
(34, 6, 5, 'Resume', '55f612c50e4ba10a00f89e43d3d8b5d3.dat', 'pdf', '99.07 KB', '2026-02-14 12:38:45'),
(35, 6, 1, 'Aadhar', '7055a6108daddf2ca0f3efd9dd43ec17.dat', 'pdf', '117.75 KB', '2026-02-17 19:45:55'),
(36, 6, 1, 'PAN CARD', '36b4dd2c4b0320af3470e1e7c551bed2.dat', 'jpg', '3505.39 KB', '2026-02-17 19:47:13'),
(37, 6, 1, 'Aadhar_jpg', 'b22e30bd15cc9055715239f1d06d875c.dat', 'jpg', '294.75 KB', '2026-02-17 19:49:42'),
(38, 8, 1, 'Mummy_pan_card_digital_pdf', '9c48b68fed8eb8e435ccfd3550f28c76.dat', 'pdf', '822.18 KB', '2026-02-18 17:33:37'),
(40, 8, 5, 'Mummy_Pan_Card_Form_pdf', '7e3743059bedf366a047f47c913c214a.dat', 'pdf', '217.81 KB', '2026-02-18 17:38:24'),
(41, 8, 1, 'Mummy_Aadhar_pdf', 'a516777a9dbcaa3c9ef644a628fd6301.dat', 'pdf', '105.1 KB', '2026-02-18 17:40:20'),
(42, 8, 1, 'Mummy_Sign_Image', '8690d999ad17fcd1d870f9b4e2d8a4ba.dat', 'jpg', '21.86 KB', '2026-02-18 17:41:31'),
(43, 8, 1, 'Mummy_Image', '52061874635c4a6fc4ef19eeeac31cd7.dat', 'jpg', '49.23 KB', '2026-02-18 17:42:05'),
(44, 6, 2, '10TH Marksheet_pdf', '3f8366f9f8efe4dbc80d47f51b7d2d62.dat', 'pdf', '135.39 KB', '2026-02-18 17:44:25'),
(45, 8, 4, 'Papa_Abha_Card', 'fb1cdf851c748e4da2b39f111cb86eec.dat', 'png', '188.53 KB', '2026-02-18 17:48:18'),
(46, 6, 4, 'Abha_Card', '72a76d7e3e63c10691a93f150853f342.dat', 'png', '186.46 KB', '2026-02-18 17:48:46'),
(47, 6, 2, 'Diploma_Identity_Card', 'ce28eea3021c53938c693abbe0c806dc.dat', 'jpg', '527.87 KB', '2026-02-18 18:03:39'),
(48, 6, 5, 'Laptop_Documnet_Pdf', 'e8716423d8e1515caf6284a8e4b42712.dat', 'pdf', '69.79 KB', '2026-03-10 05:04:05'),
(49, 6, 1, 'Ration_pdf', '40714b8f3c6a2709bd4bf2598d843b12.dat', 'pdf', '190.3 KB', '2026-03-10 09:33:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Head','Member') DEFAULT 'Member',
  `relation` varchar(50) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default_user.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `relation`, `profile_pic`, `created_at`) VALUES
(1, 'Rajan Kushwaha', 'admin@mail.com', '$2y$10$wSvzR3b604JPo8svGEqoHu2JRddpVSyJCOwP/Nj299Ni99/jpdjuO', 'Head', 'Father', 'default_user.png', '2026-01-04 18:49:46'),
(6, 'Rajan Kushwaha', 'rajan25kushwaha@gmail.com', 'Rajan@2003', 'Member', 'Son', 'default_user.png', '2026-01-05 07:46:37'),
(7, 'Kuldeep Kushwaha', 'Kuldeep@gmail.com', '$2y$10$gh.Q1ZJZZEqB7cN3Zq5Ld.qAHqI4UkH5zlWx9FzlbNiedGVowV/xK', 'Member', 'Brother', 'default_user.png', '2026-01-05 07:47:24'),
(8, 'Payal Kushwaha', 'payal@gmail.com', '$2y$10$ofy93EKAN9wF2gDETR9YtOV2ZhgLo7r4tJse1qf6XBiTa5ftHBoem', 'Member', 'Sister', 'default_user.png', '2026-01-05 07:47:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`),
  ADD KEY `fk_category` (`category_id`);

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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `documents`
--
ALTER TABLE `documents`
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
