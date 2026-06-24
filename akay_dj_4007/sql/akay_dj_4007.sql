-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2026 at 10:24 AM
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
-- Database: `akay_dj_4007`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Admin', 'admin@akay.com', '$2y$12$Y00sHZA3U70Hl/MuxEfEtel8dU4sTieufFHxTj5dL5IskB9IxiCeO', '2026-06-24 05:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `event_type` varchar(80) NOT NULL,
  `event_date` date NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','contacted','confirmed','completed') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin_note` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `phone`, `event_type`, `event_date`, `message`, `status`, `created_at`, `updated_at`, `admin_note`) VALUES
(1, 'Daman Choudhary', 'damanchoudhary2002@gmail.com', '06230745294', 'DJ + LED Wall Package', '2026-06-27', 'test', 'new', '2026-06-24 05:21:51', '2026-06-24 08:19:16', NULL),
(2, 'Anmol Thakur', 'anmolsite001@gmail.com', '07018732892', 'Wedding DJ', '2026-06-25', '010020', 'new', '2026-06-24 05:37:43', '2026-06-24 08:19:16', NULL),
(3, 'Daman Choudhary', 'damanchoudhary2002@gmail.com', '06230745294', 'Full DJ Setup', '2026-06-26', '4654', 'contacted', '2026-06-24 05:38:14', '2026-06-24 08:20:56', NULL),
(4, 'Daman Choudhary', 'damanchoudhary2002@gmail.com', '06230745294', 'dj_led', '2026-06-26', 'ewfd', 'contacted', '2026-06-24 07:12:26', '2026-06-24 08:20:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Daman Choudhary', 'damanchoudhary2002@gmail.com', '06230745294', 'DJ + LED Wall Package', 'test', 'read', '2026-06-24 05:21:51'),
(2, 'Anmol Thakur', 'anmolsite001@gmail.com', '07018732892', 'Wedding DJ', '010020', 'read', '2026-06-24 05:37:43'),
(3, 'Daman Choudhary', 'damanchoudhary2002@gmail.com', '06230745294', 'Full DJ Setup', '4654', 'new', '2026-06-24 05:38:14'),
(4, 'Daman Choudhary', 'damanchoudhary2002@gmail.com', '06230745294', 'dj_led', 'ewfd', 'new', '2026-06-24 07:12:26');

-- --------------------------------------------------------

--
-- Table structure for table `email_logs`
--

CREATE TABLE `email_logs` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `recipient` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_by` int(11) DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(180) NOT NULL,
  `location` varchar(180) NOT NULL,
  `event_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` int(11) NOT NULL,
  `title` varchar(160) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `description`, `created_at`) VALUES
(1, 'Wedding DJ', 'Couple entry, sangeet, dance floor setup, wedding playlist and premium lighting.', '2026-06-24 05:15:42'),
(2, 'LED Wall Booking', 'High-quality LED wall setup for weddings, concerts, parties, stage shows and brand events.', '2026-06-24 05:15:42'),
(3, 'DJ + LED Wall Package', 'Complete package with DJ, LED wall, sound, lighting, stage effects and event production support.', '2026-06-24 05:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `led_packages`
--

CREATE TABLE `led_packages` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `price` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `led_packages`
--

INSERT INTO `led_packages` (`id`, `title`, `price`, `description`, `status`, `created_at`) VALUES
(4, 'Full Event Setup', 'Custom Price', 'Transform your event into an unforgettable experience with our complete event production package. This setup includes a professional DJ console, high-quality sound system, stunning LED wall display, dynamic stage lighting, special effects, and a fully designed stage setup. Perfect for weddings, corporate events, concerts, festivals, and grand celebrations where you want a premium entertainment experience.\r\n\r\nPackage Includes:\r\n\r\nProfessional DJ Setup\r\nLarge LED Wall Display\r\nPremium Sound System\r\nStage Design & Setup\r\nIntelligent Lighting Effects\r\nSmoke, Sparkle & Special Effects\r\nTechnical Support Team', 'active', '2026-06-24 05:57:24'),
(6, 'LED Wall Basic', 'Custom Price', 'Enhance your event visuals with our basic LED wall setup. Designed for smaller gatherings, birthday parties, family functions, school events, and presentations, this package delivers clear and vibrant display quality to showcase videos, photos, presentations, and live content.\r\n\r\nPackage Includes:\r\n\r\nLED Wall Screen Setup\r\nHD Display Quality\r\nBasic Technical Support\r\nEvent Content Display\r\nSuitable for Indoor & Outdoor Events\r\nQuick Installation & Removal\r\n\r\nIdeal For:\r\n\r\nBirthday Parties\r\nFamily Gatherings\r\nSchool & College Events\r\nCorporate Presentations\r\nSmall Functions & Celebrations', 'active', '2026-06-24 05:59:23'),
(7, 'DJ + LED Wall', 'Custom Price', 'Create a vibrant and energetic atmosphere with our DJ and LED Wall package. Featuring a professional DJ console, crystal-clear sound system, synchronized lighting, and a high-definition LED wall, this package is ideal for weddings, parties, corporate functions, and live entertainment events.\r\n\r\nPackage Includes:\r\n\r\nProfessional DJ Console\r\nHigh-Definition LED Wall\r\nPowerful Sound System\r\nDynamic Lighting Setup\r\nMusic & Visual Synchronization\r\nOn-Site Technical Assistance', 'active', '2026-06-24 06:00:34');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `client_name` varchar(150) NOT NULL,
  `rating` int(11) DEFAULT 5,
  `review` text NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `client_name`, `rating`, `review`, `status`, `created_at`) VALUES
(1, 'Wedding Client', 5, 'Best DJ experience. Music, LED wall and lighting were perfect for our wedding.', 'active', '2026-06-24 05:15:42'),
(2, 'Birthday Event', 5, 'Very professional full setup and amazing energy throughout the party.', 'active', '2026-06-24 05:15:42'),
(3, 'Corporate Event', 5, 'The LED wall and DJ setup made our event look premium.', 'active', '2026-06-24 05:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE `website_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_name', 'A-kay DJ Links'),
(2, 'hero_title', 'A-kay DJ Links'),
(3, 'hero_text', 'Professional DJ, LED wall, sound, lighting, stage effects and complete event setup for weddings, clubs, birthdays, private parties and corporate events.'),
(4, 'starting_price', '₹25,000'),
(6, 'tagline', 'Premium Entertainment Solutions'),
(7, 'phone', '+91 98765 43210'),
(8, 'email', 'info@akaydj.com'),
(9, 'address', 'Mumbai, India'),
(13, 'facebook', ''),
(14, 'instagram', ''),
(15, 'youtube', ''),
(16, 'meta_description', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sent_by` (`sent_by`),
  ADD KEY `idx_recipient` (`recipient`),
  ADD KEY `idx_sent_at` (`sent_at`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `led_packages`
--
ALTER TABLE `led_packages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_settings`
--
ALTER TABLE `website_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `led_packages`
--
ALTER TABLE `led_packages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `website_settings`
--
ALTER TABLE `website_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `email_logs`
--
ALTER TABLE `email_logs`
  ADD CONSTRAINT `email_logs_ibfk_1` FOREIGN KEY (`sent_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
