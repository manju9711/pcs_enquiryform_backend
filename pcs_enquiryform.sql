-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2026 at 06:39 AM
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
-- Database: `pcs_enquiryform`
--

-- --------------------------------------------------------

--
-- Table structure for table `pcs_enquiries`
--

CREATE TABLE `pcs_enquiries` (
  `id` int(11) NOT NULL,
  `fullname` varchar(120) NOT NULL,
  `college` varchar(180) NOT NULL,
  `dept` varchar(120) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `looking_for` varchar(120) NOT NULL,
  `tech_stack` varchar(160) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pcs_enquiries`
--

INSERT INTO `pcs_enquiries` (`id`, `fullname`, `college`, `dept`, `whatsapp`, `looking_for`, `tech_stack`, `message`, `created_at`) VALUES
(1, 'pranav', 'MSPVL polytechnic college', 'M.Sc (Computer Science)', '9087907677', 'Internship with Certification', 'Mobile App Development (Flutter/React Native)', 'hello hii', '2026-01-06 09:49:50'),
(2, 'magi', 'arts college', 'B.Sc (Computer Science)', '9087907555', 'Final Year Project (Major/Mini)', 'Web Development (MERN/Django)', 'hiiii', '2026-01-06 09:55:24'),
(3, 'subi', 'arts college', 'B.Sc (Computer Science)', '9087907698', 'Final Year Project (Major/Mini)', 'Mobile App Development (Flutter/React Native)', 'hii', '2026-01-06 10:33:06'),
(4, 'ram', 'arts college', 'B.Sc (Computer Science)', '9087907665', 'Internship with Certification', 'Web Development (MERN/Django)', 'heloo', '2026-01-06 10:40:56'),
(5, 'aravindh', 'MSPVL polytechnic college', 'Others', '9034567890', 'Software Training with Certification', 'Mobile App Development (Flutter/React Native)', 'hello', '2026-01-06 10:47:28'),
(6, 'madasamy', 'engineering college', 'B.E./ B.Tech (Computer Science)', '9065789065', 'Internship with Certification', 'Web Development (MERN/Django)', 'hiiiiiiiii', '2026-01-06 11:04:45'),
(7, 'deva', 'engineering college', 'B.Sc (Computer Science)', '9087907999', 'Software Training with Certification', 'Web Development (MERN/Django)', 'hello hii', '2026-01-06 11:07:39'),
(8, 'smitha', 'smitha engineering college', 'B.E./ B.Tech (Computer Science)', '9087907576', 'Internship with Certification', 'Artificial Intelligence / Machine Learning', 'hello', '2026-01-06 11:20:20'),
(9, 'sai', 'arts college', 'Others', '9087654567', 'Internship with Certification', 'Mobile App Development (Flutter/React Native)', 'hello', '2026-01-06 11:41:41'),
(10, 'sai', 'arts college', 'Others', '9087654567', 'Internship with Certification', 'Mobile App Development (Flutter/React Native)', 'hello', '2026-01-06 11:49:49'),
(11, 'magesh', 'smitha engineering college', 'B.Sc (Computer Science)', '9087907698', 'Final Year Project (Major/Mini)', 'Web Development (MERN/Django)', 'hii', '2026-01-06 11:50:15'),
(12, 'mari', 'govt arts college', 'B.Sc (Computer Science)', '7689065456', 'Final Year Project (Major/Mini)', 'Cybersecurity / Blockchain', 'welcome', '2026-01-06 14:17:07'),
(13, 'pavi', 'govt arts college', 'B.Sc (Computer Science)', '7689065490', 'Final Year Project (Major/Mini)', 'Web Development (MERN/Django)', 'hello hii', '2026-01-06 14:34:04'),
(14, 'harini', 'govt arts college', 'B.E./ B.Tech (Computer Science)', '7689065400', 'Final Year Project (Major/Mini)', 'Web Development (MERN/Django)', 'hello welcome', '2026-01-06 16:01:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pcs_enquiries`
--
ALTER TABLE `pcs_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pcs_enquiries`
--
ALTER TABLE `pcs_enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
