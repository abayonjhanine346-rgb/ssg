-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 10, 2026 at 04:58 AM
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
-- Database: `ssg_comunitte`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `event_name`, `event_date`, `event_time`, `location`, `description`, `created_at`) VALUES
(3, 'Valintines', '2026-02-14', NULL, '𝘞𝘩𝘢𝘵’𝘴 𝘺𝘰𝘶𝘳 𝘴𝘵𝘢𝘵𝘶𝘴 𝘵𝘩𝘪𝘴 𝘝𝘢𝘭𝘦𝘯𝘵𝘪𝘯𝘦𝘴? 🫶🏻 This Valentine\'s Day, let your style speak volumes! Are you taken, flying solo, or navigating something special? 👀 Dress to impress and express your relationship status with flair.  Just remember: keep it classy and ', 'for all', '2026-01-20 12:26:47'),
(4, 'it week', '2026-02-27', NULL, 'lets go', NULL, '2026-02-20 15:12:36'),
(5, 'intramurals', '2026-02-27', NULL, 'sports, games and have fun..', NULL, '2026-02-25 07:53:48'),
(6, 'intrmurals', '2026-03-18', NULL, 'location: lobby', NULL, '2026-03-09 21:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` enum('General','Academic','Events','Emergency') DEFAULT 'General',
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `category`, `image_path`, `created_at`) VALUES
(4, '𝑳𝑬𝑻 𝑼𝑺 𝑪𝑬𝑳𝑬𝑩𝑹𝑨𝑻𝑬 𝑶𝑼𝑹 𝑹𝑶𝑶𝑻𝑺 𝑨𝑵𝑫 𝑯𝑶𝑵𝑶𝑹 𝑶𝑼𝑹 𝑰𝑫𝑬𝑵𝑻𝑰𝑻𝒀🌿', 'Sa aton 𝟑𝒓𝒅 𝑴𝒐𝒏𝒕𝒉𝒍𝒚 𝑪𝒐𝒏𝒗𝒐𝒄𝒂𝒕𝒊𝒐𝒏 nga may tema “𝑷𝒓𝒆𝒔𝒆𝒓𝒗𝒂𝒕𝒊𝒐𝒏, 𝑷𝒓𝒐𝒕𝒆𝒄𝒕𝒊𝒐𝒏, 𝒂𝒏𝒅 𝑷𝒓𝒐𝒎𝒐𝒕𝒊𝒐𝒏 𝒐𝒇 𝑽𝒊𝒔𝒂𝒚𝒂𝒏 𝑯𝒆𝒓𝒊𝒕𝒂𝒈𝒆.” Usa kini ka higayon sa pagpasidungog ug pagpalalom sa atong pag-ila sa atong kaugalingong kultura ug panulundon.\r\n\r\nAtong dunggon ang halangdong mamumulong nga si Dr. Jose Gay D. Gallego, Direktor sa Historical and Cultural Heritage Center.\r\n\r\n📅 𝑱𝒂𝒏𝒖𝒂𝒓𝒚 𝟏𝟐, 2026\r\n⏰ 𝟖:𝟎𝟎 𝑨𝑴\r\n📍 𝑪𝒍𝒆𝒎𝒆𝒏𝒕𝒆 𝑺𝒑𝒐𝒓𝒕𝒔 𝑪𝒐𝒎𝒑𝒍𝒆𝒙\r\n\r\nLet us come together, deepen our appreciation of Visayan culture and strengthen our commitment to safeguarding the legacy passed down through generations.\r\n\r\n𝑴𝒂𝒈𝒉𝒊𝒖𝒔𝒂 𝒌𝒊𝒕𝒂!\r\n\r\n#SSG #CPSU #cpsuwhereinnovationsempowerthefuture #forthestudentsandbeyond #forstudentandbeyond See less', 'Academic', 'uploads/announcements/696f76da1e4d8.jpg', '2026-01-20 12:36:42'),
(5, 'IT WEEK', 'PLEASE JOIN ALL IT STUDENT TO OUR UPCOMING IT WEEK, LETS CREATE A WONDERFUL EVENT.\r\n\r\nSEE YOU!', 'Events', NULL, '2026-02-20 14:30:26'),
(6, 'flp', 'miss flp', 'General', NULL, '2026-02-20 16:30:31');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `announcement_id` int(11) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Open',
  `student_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `announcement_id`, `subject`, `message`, `category`, `status`, `student_id`, `created_at`) VALUES
(2, 3, '', '', NULL, 'Open', NULL, '2026-02-20 13:54:59'),
(3, 3, '', '', NULL, 'Open', 8, '2026-02-20 14:15:00'),
(4, 5, '', '', NULL, 'Open', 8, '2026-02-20 15:37:08'),
(5, 4, '', '', NULL, 'Open', 8, '2026-02-20 16:26:55'),
(6, 6, '', '', NULL, 'Open', 8, '2026-02-20 16:31:00'),
(10, 6, '', '', NULL, 'Open', 18, '2026-02-26 05:12:06'),
(11, 6, '', '', NULL, 'Open', 20, '2026-02-26 05:20:16'),
(12, 6, '', '', NULL, 'Open', 21, '2026-03-09 22:35:34'),
(13, 6, '', '', NULL, 'Open', 15, '2026-03-10 01:25:52'),
(14, 4, '', '', NULL, 'Open', 15, '2026-03-10 01:26:15'),
(15, 5, '', '', NULL, 'Open', 15, '2026-03-10 01:26:17');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_messages`
--

CREATE TABLE `feedback_messages` (
  `id` int(11) NOT NULL,
  `feedback_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sender` varchar(100) DEFAULT 'Admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback_messages`
--

INSERT INTO `feedback_messages` (`id`, `feedback_id`, `message`, `sender`, `created_at`) VALUES
(3, 2, 'ADWERGSRTHT', 'Robert Brown', '2026-02-20 13:55:07'),
(4, 2, 'ADWERGSRTHT', 'Robert Brown', '2026-02-20 13:55:17'),
(5, 3, 'corny', 'Robert Brown', '2026-02-20 14:15:42'),
(6, 3, 'corny', 'Robert Brown', '2026-02-20 14:15:54'),
(7, 3, 'bitter', 'Robert Brown', '2026-02-20 14:21:17'),
(8, 3, 'bitter', 'Robert Brown', '2026-02-20 14:24:59'),
(9, 3, 'that should be me', 'Robert Brown', '2026-02-20 14:25:14'),
(10, 3, 'meeeeeee', 'Robert Brown', '2026-02-20 14:25:25'),
(11, 3, 'yeah that you nothing else.....saranghaeyo', 'Admin', '2026-02-20 14:27:08'),
(16, 4, 'asdfd', 'Robert Brown', '2026-02-20 15:38:03'),
(17, 4, 'okay', 'Admin', '2026-02-20 15:38:29'),
(20, 4, 'cddhth', 'Admin', '2026-02-20 16:07:20'),
(21, 4, 'sdfsghfgn', 'Robert Brown', '2026-02-20 16:26:53'),
(22, 5, 'hey', 'Robert Brown', '2026-02-20 16:26:59'),
(23, 5, 'sup', 'Admin', '2026-02-20 16:27:11'),
(24, 4, 'okay', 'Admin', '2026-02-20 16:27:21'),
(25, 5, 'sup', 'Admin', '2026-02-20 16:29:52'),
(26, 6, 'i want to join.', 'Robert Brown', '2026-02-20 16:31:15'),
(27, 6, 'okay please fill up a form that i will send.', 'Admin', '2026-02-20 16:31:45'),
(28, 6, 'hi', 'Admin', '2026-02-21 01:24:03'),
(29, 6, 'hi', 'Admin', '2026-02-23 05:49:35'),
(30, 5, 'hi', 'Admin', '2026-02-23 05:49:44'),
(31, 4, 'hi', 'Admin', '2026-02-23 05:49:52'),
(32, 6, 'kapoy nako manglipyo', 'Robert Brown', '2026-02-23 06:20:02'),
(33, 6, 'hi', 'Admin', '2026-02-25 02:57:41'),
(34, 6, 'ADWERGSRTHT', 'Admin', '2026-02-25 06:59:25'),
(35, 5, 'so excited', 'Admin', '2026-02-25 07:00:02'),
(36, 6, 'gghg', 'Robert Brown', '2026-02-25 09:44:28'),
(37, 6, 'okay', 'Robert Brown', '2026-02-25 09:54:15'),
(38, 6, 'okay', 'Robert Brown', '2026-02-25 09:54:35'),
(39, 6, 'corny', 'Robert Brown', '2026-02-25 09:54:42'),
(40, 6, 'okay', 'Admin', '2026-02-25 09:55:18'),
(41, 6, 'hi', 'Robert Brown', '2026-02-26 02:59:11'),
(42, 5, 'bitter', 'Robert Brown', '2026-02-26 03:21:38'),
(43, 4, 'hbzjaxbjshshnck', 'Admin', '2026-02-26 03:24:58'),
(44, 6, 'kaon kana lab', 'Admin', '2026-02-26 03:39:12'),
(45, 6, 'oo lab', 'Robert Brown', '2026-02-26 03:39:34'),
(46, 6, 'wala ko ka attendance', 'Robert Brown', '2026-02-26 03:40:46');

-- --------------------------------------------------------

--
-- Table structure for table `org_structure`
--

CREATE TABLE `org_structure` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `level` int(11) DEFAULT 1,
  `photo_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `org_structure`
--

INSERT INTO `org_structure` (`id`, `name`, `position`, `description`, `parent_id`, `level`, `photo_url`, `created_at`) VALUES
(2, 'SSG', 'Whole Chart', 'ORG CHART', NULL, 1, 'uploads/org/whole_org_chart_69af44c39796f.jpg', '2026-01-20 14:01:26'),
(3, 'SSG', 'Chart', 'hk', NULL, 1, 'uploads/org/whole_org_chart_69af4f6c06de5.png', '2026-03-09 22:08:26'),
(4, 'SSG', 'Chart', 'eu6\r\n', NULL, 1, 'uploads/org/whole_org_chart_69af466fe0f8a.jpg', '2026-03-09 22:15:11');

-- --------------------------------------------------------

--
-- Table structure for table `post_bookmarks`
--

CREATE TABLE `post_bookmarks` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_bookmarks`
--

INSERT INTO `post_bookmarks` (`id`, `post_id`, `student_id`, `created_at`) VALUES
(3, 6, 8, '2026-02-26 03:47:36');

-- --------------------------------------------------------

--
-- Table structure for table `post_comments`
--

CREATE TABLE `post_comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_comments`
--

INSERT INTO `post_comments` (`id`, `post_id`, `student_id`, `comment`, `parent_id`, `created_at`) VALUES
(1, 6, 8, 'wow', NULL, '2026-02-25 07:25:38'),
(2, 5, 8, 'hahaha', NULL, '2026-02-26 03:47:25');

-- --------------------------------------------------------

--
-- Table structure for table `post_likes`
--

CREATE TABLE `post_likes` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_likes`
--

INSERT INTO `post_likes` (`id`, `post_id`, `student_id`, `created_at`) VALUES
(2, 5, 8, '2026-02-25 07:43:54'),
(4, 4, 8, '2026-02-25 07:48:33'),
(5, 6, 8, '2026-02-26 03:47:34'),
(6, 6, 18, '2026-02-26 05:12:58'),
(7, 6, 21, '2026-03-09 22:35:26');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year` varchar(20) DEFAULT NULL,
  `section` varchar(50) DEFAULT NULL,
  `status` enum('Enrolled','Probation','Inactive') DEFAULT 'Enrolled',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `first_name`, `last_name`, `course`, `year`, `section`, `status`, `created_at`) VALUES
(6, '2024-0001', 'John', 'Doe', 'BSIT', '1st Year', 'A', 'Enrolled', '2026-01-20 12:16:41'),
(7, '2024-0002', 'Jane', 'Smith', 'BSCS', '2nd Year', 'B', 'Enrolled', '2026-01-20 12:16:41'),
(8, '2024-0003', 'Robert', 'Brown', 'BSECE', '3rd Year', 'C', 'Probation', '2026-01-20 12:16:41'),
(9, '2024-0004', 'Alice', 'White', 'BSBA', '4th Year', 'D', 'Inactive', '2026-01-20 12:16:41'),
(11, '2023-0053', 'harlene', 'delantero', 'BSIT', '3rd Year', 'B', 'Enrolled', '2026-02-26 04:56:23'),
(12, '2023-0031', 'Cris joy ', 'Padernal', 'BSIT', '3rd Year', 'B', 'Enrolled', '2026-02-26 04:57:25'),
(13, '2023-0052', 'Erich Mae', 'Bayot', 'BSIT', '3rd Year', 'B', 'Enrolled', '2026-02-26 04:58:41'),
(14, '2023-0054', 'kimberly', 'escabalon', 'BSAB', '2nd Year', 'E', 'Inactive', '2026-02-26 05:03:14'),
(15, '2023-0040', 'Arianne ', 'Bagnisal', 'BSIT', '3rd Year', 'B', 'Enrolled', '2026-02-26 05:06:08'),
(18, '2023-0050', 'Bea', 'Soliguin', 'BSIT', '3rd Year', 'B', 'Enrolled', '2026-02-26 05:10:33'),
(19, '2023-0559', 'Andrew', 'Soquita', 'BSIT', '3rd Year', 'B', 'Enrolled', '2026-02-26 05:18:10'),
(20, '2024-0024', 'Beverlin', 'Dayanan', 'BSIT', '2nd Year', 'A', 'Enrolled', '2026-02-26 05:19:34'),
(21, '2023-0369', 'Jhan', 'Ballarta', 'BEED', '1st Year', 'C', 'Enrolled', '2026-03-09 21:07:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('admin','staff') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', '2026-01-20 05:07:41');

-- --------------------------------------------------------

--
-- Table structure for table `violations`
--

CREATE TABLE `violations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `violation` varchar(255) NOT NULL,
  `penalty` text DEFAULT NULL,
  `status` enum('Pending','Resolved') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `violations`
--

INSERT INTO `violations` (`id`, `student_id`, `violation`, `penalty`, `status`, `created_at`) VALUES
(4, 8, 'absent', 'tire', 'Resolved', '2026-02-24 15:25:51'),
(6, 8, 'not attending', 'tire', 'Pending', '2026-02-26 03:10:10'),
(7, 8, 'gambling', 'clean the CR of IT building', 'Resolved', '2026-02-26 03:34:39'),
(8, 14, 'pregnant', 'death\r\n', 'Resolved', '2026-02-26 05:04:25'),
(9, 18, 'absent', 'cleaning', 'Resolved', '2026-02-26 05:11:10'),
(10, 12, 'hsfg', 'gvgf', 'Resolved', '2026-03-09 21:28:36'),
(11, 12, 'nag absent  sang friday', 'lakat puli sa manapla', 'Pending', '2026-03-10 00:41:17'),
(12, 15, 'absent', 'community service', 'Pending', '2026-03-10 01:21:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_feedback_student` (`student_id`);

--
-- Indexes for table `feedback_messages`
--
ALTER TABLE `feedback_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`feedback_id`);

--
-- Indexes for table `org_structure`
--
ALTER TABLE `org_structure`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `post_bookmarks`
--
ALTER TABLE `post_bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_id` (`post_id`,`student_id`);

--
-- Indexes for table `post_comments`
--
ALTER TABLE `post_comments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `post_likes`
--
ALTER TABLE `post_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `post_id` (`post_id`,`student_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `violations`
--
ALTER TABLE `violations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `feedback_messages`
--
ALTER TABLE `feedback_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `org_structure`
--
ALTER TABLE `org_structure`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `post_bookmarks`
--
ALTER TABLE `post_bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `post_comments`
--
ALTER TABLE `post_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `post_likes`
--
ALTER TABLE `post_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `violations`
--
ALTER TABLE `violations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback_messages`
--
ALTER TABLE `feedback_messages`
  ADD CONSTRAINT `fk_feedback_messages` FOREIGN KEY (`feedback_id`) REFERENCES `feedback` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_feedback_messages_feedback` FOREIGN KEY (`feedback_id`) REFERENCES `feedback` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `org_structure`
--
ALTER TABLE `org_structure`
  ADD CONSTRAINT `org_structure_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `org_structure` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `violations`
--
ALTER TABLE `violations`
  ADD CONSTRAINT `violations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
