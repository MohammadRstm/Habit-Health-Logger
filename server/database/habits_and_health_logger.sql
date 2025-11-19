-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Nov 19, 2025 at 06:57 AM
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
-- Database: `habits_and_health_logger`
--

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE `entries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `entry_details_id` int(11) DEFAULT NULL,
  `raw_text` text NOT NULL,
  `entry_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`id`, `user_id`, `entry_details_id`, `raw_text`, `entry_date`) VALUES
(54, 1, 55, 'I slept yesterday at 11:00pm and woke up today at 8:30am , went for a 30min jog then had breakfast which was 2 boiled eggs with some yogurt. Then went to the gym for two hours. After that I had an apple & headed to my job. After 8 hours of work I went back home and had dinner which was a veggie pizza then went back to sleep after playing on my ps5 for some time.', '2025-11-19'),
(55, 1, 56, 'Hello, today was a long stressful day. I started it with a gym session for 2 hours that included cardio and weight lifting. Then ate 6 boiled eggs with some cord bread.Yesterday I slept at 9 pm and I woke up today at 8 am. I had pizza for lunch at work, drank a red bull, swam on the beach after work. Finally I ate some ice for dinnner and had a cold beer no alcohol and I stayed awake till 2 am playing on my ps5', '2025-11-19'),
(56, 1, 57, 'Today was productive overall. I woke up at 7:30 AM after getting around 7 hours of sleep. I studied for 3 hours in the morning for my data structures exam, then worked for 5 hours on a freelance project. For breakfast I had oatmeal with bananas and a black coffee.\n\nAt noon I did a 45-minute home workout including push-ups, planks (3 minutes total), and dumbbell curls. My mood was pretty calm most of the day, stress level around 3/10.\n\nFor lunch I had grilled chicken with rice. Later I walked 6,000 steps and drank 1.5L of water. For dinner I ate some soup and a small sandwich.\n\nBefore bed I watched Netflix for about 1 hour and did a 10-minute meditation. Slept at 11:45 PM.', '2025-11-19'),
(57, 1, 58, 'Terrible day today. I barely slept — maybe 4 hours because I stayed up gaming until 3 AM. I woke up tired and stressed (stress level 8/10, mood low).\n\nSkipped breakfast and had only a cup of sweetened coffee. At work I had a cheeseburger with fries and a cola. In the afternoon I smoked 4 cigarettes and had an energy drink.\n\nI didn’t work out at all, but I walked around 2,000 steps only. After work I just scrolled on my phone for 3 hours (screen time way too high).\n\nFor dinner I ordered shawarma and ate it while watching TikTok. I didn’t study or work on any personal goals. I drank just 300ml of water the entire day.\n\nWent to bed at 1:30 AM feeling exhausted and anxious.', '2025-11-19'),
(58, 1, 59, 'Great day today! Woke up at 6 AM after 8 hours of sleep, mood was energetic and positive. I went for a 10 km morning run (took me about 1h 15m).\n\nAfter that I swam for 30 minutes and did a 2-minute plank. For breakfast I had Greek yogurt with honey and nuts.\n\nWorked 6 hours remotely, stress level around 4/10. Drank 2 liters of water throughout the day.\n\nLunch was quinoa salad with vegetables, plus one espresso. Later I met some friends and walked another 5,000 steps around the city.\n\nFor dinner I ate salmon with vegetables. Read my book for 30 minutes before sleeping. Went to bed at 10:30 PM feeling great.', '2025-11-19'),
(59, 1, 60, 'Today was quite busy but balanced. Slept at midnight and woke up at 8 AM, so about 8 hours of sleep.\n\nStarted the day with a cup of green tea and two boiled eggs. Worked for 7 hours straight on a deadline-heavy project (stress 6/10).\n\nDuring lunch break I took a 20-minute walk and later did a short workout at home (15 minutes), including planks for 1 minute and squats.\n\nFor lunch I had pasta with tuna. I drank around 1.2L of water today.\n\nAfter work I spent 2 hours with my family, helped my little brother with homework, and played guitar for 30 minutes.\n\nDinner was light — just a salad and some yogurt. Watched YouTube for 40 minutes then prepared for bed. Mood overall was neutral but slightly tired.”', '2025-11-19');

-- --------------------------------------------------------

--
-- Table structure for table `entry_details`
--

CREATE TABLE `entry_details` (
  `id` int(11) NOT NULL,
  `sleep_duration_minutes` int(11) DEFAULT NULL,
  `exercise_duration_minutes` int(11) DEFAULT NULL,
  `exercise_type` varchar(100) DEFAULT NULL,
  `steps` int(11) DEFAULT NULL,
  `meals_count` int(11) DEFAULT NULL,
  `water_ml` int(11) DEFAULT NULL,
  `estimated_calories` int(11) DEFAULT NULL,
  `food_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`food_items`)),
  `coffee_count` int(11) DEFAULT NULL,
  `energy_drinks_count` int(11) DEFAULT NULL,
  `caffeine_mg_estimate` int(11) DEFAULT NULL,
  `mood` varchar(100) DEFAULT NULL,
  `stress_level` int(11) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `screen_time_minutes` int(11) DEFAULT NULL,
  `study_minutes` int(11) DEFAULT NULL,
  `work_minutes` int(11) DEFAULT NULL,
  `custom_habits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`custom_habits`)),
  `alcohol_ml` int(11) DEFAULT NULL,
  `cigarettes_count` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entry_details`
--

INSERT INTO `entry_details` (`id`, `sleep_duration_minutes`, `exercise_duration_minutes`, `exercise_type`, `steps`, `meals_count`, `water_ml`, `estimated_calories`, `food_items`, `coffee_count`, `energy_drinks_count`, `caffeine_mg_estimate`, `mood`, `stress_level`, `notes`, `screen_time_minutes`, `study_minutes`, `work_minutes`, `custom_habits`, `alcohol_ml`, `cigarettes_count`, `created_at`, `updated_at`) VALUES
(27, 120, NULL, NULL, NULL, 5, NULL, NULL, '[\"fast food\"]', 6, 2, 700, NULL, NULL, NULL, NULL, NULL, NULL, '[]', NULL, NULL, '2025-11-16 11:50:03', '2025-11-16 11:50:03'),
(30, NULL, 30, 'running', NULL, 2, 2500, 1250, '[\"banana\",\"coffee\",\"4 fried eggs with bread\",\"sandwich\",\"coke\",\"beer\"]', 1, NULL, 90, NULL, 6, 'took painkillers for stomach ache', NULL, NULL, 540, '[\"smoked a cigar\"]', 355, 20, '2025-11-16 13:22:39', '2025-11-16 13:22:39'),
(55, 570, 180, 'jog, gym', NULL, 2, NULL, 950, '[\"boiled eggs\",\"yogurt\",\"apple\",\"veggie pizza\"]', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 480, '[\"playing ps5\"]', NULL, NULL, '2025-11-19 07:15:27', '2025-11-19 07:15:27'),
(56, 660, 120, 'cardio and weight lifting', NULL, 3, NULL, 1500, '[\"boiled eggs\",\"cord bread\",\"pizza\",\"ice\"]', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[]', 0, NULL, '2025-11-19 07:16:33', '2025-11-19 07:16:33'),
(57, 495, 55, 'home workout including push-ups, planks, and dumbbell curls', 6000, 3, 1500, NULL, '[\"oatmeal with bananas\",\"grilled chicken with rice\",\"soup\",\"small sandwich\"]', 1, NULL, 90, 'calm', 3, NULL, 60, 180, 300, '[\"meditation\"]', NULL, NULL, '2025-11-19 07:20:30', '2025-11-19 07:20:30'),
(58, 270, NULL, NULL, 2000, 3, 300, 1500, '[\"sweetened coffee\",\"cheeseburger\",\"fries\",\"cola\",\"energy drink\",\"shawarma\"]', 1, 1, 180, 'low', 8, NULL, 180, NULL, NULL, '[]', NULL, 4, '2025-11-19 07:21:08', '2025-11-19 07:21:08'),
(59, 510, 157, 'running, swimming, plank', 5000, 3, 2000, 1200, '[\"Greek yogurt\",\"honey\",\"nuts\",\"quinoa salad\",\"vegetables\",\"salmon\"]', 1, 0, 90, 'great', 4, NULL, NULL, NULL, 360, '[]', NULL, NULL, '2025-11-19 07:21:39', '2025-11-19 07:21:39'),
(60, 480, 35, 'planks, squats, walking', NULL, 3, 1200, 850, '[\"green tea\",\"boiled eggs\",\"pasta\",\"tuna\",\"salad\",\"yogurt\"]', 0, 0, NULL, 'neutral but slightly tired', 6, NULL, 40, NULL, 420, '[\"played guitar\"]', NULL, NULL, '2025-11-19 07:22:12', '2025-11-19 07:22:12'),
(70, 480, 248, 'running', NULL, NULL, NULL, NULL, '[]', 2, NULL, 180, NULL, NULL, NULL, NULL, 420, NULL, '[]', NULL, NULL, '2025-11-19 07:55:05', '2025-11-19 07:55:20');

-- --------------------------------------------------------

--
-- Table structure for table `habits`
--

CREATE TABLE `habits` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `habits`
--

INSERT INTO `habits` (`id`, `name`) VALUES
(1, 'sleep'),
(2, 'running'),
(3, 'steps'),
(4, 'Water drinking'),
(5, 'Healthy meals'),
(6, 'Pushups'),
(7, 'Swimming'),
(8, 'Plank'),
(9, 'Reading'),
(10, 'Studying'),
(11, 'Touch Grass'),
(12, 'No smoking'),
(13, 'No alcohol');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `title`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `birth_date` date NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `activated` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `first_name`, `last_name`, `birth_date`, `email`, `password`, `activated`) VALUES
(1, 2, 'Mohammad', 'Rostom', '2025-11-16', 'mohammad@example.com', '6faba6e4ed724c5b54fad19eca98923e2198cdbba78db5e74672c83217fb33a6', 1),
(2, 1, 'admin', '1', '1990-01-01', 'mhmd@example.com', '6faba6e4ed724c5b54fad19eca98923e2198cdbba78db5e74672c83217fb33a6', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_habits`
--

CREATE TABLE `user_habits` (
  `user_id` int(11) NOT NULL,
  `habit_id` int(11) NOT NULL,
  `activated` tinyint(1) NOT NULL DEFAULT 1,
  `points` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_habits`
--

INSERT INTO `user_habits` (`user_id`, `habit_id`, `activated`, `points`) VALUES
(1, 2, 1, 68),
(1, 3, 1, 6),
(1, 4, 1, 13),
(1, 8, 1, 14),
(1, 9, 1, 32),
(1, 11, 1, 15);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_entries_details` (`entry_details_id`);

--
-- Indexes for table `entry_details`
--
ALTER TABLE `entry_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `habits`
--
ALTER TABLE `habits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `user_habits`
--
ALTER TABLE `user_habits`
  ADD PRIMARY KEY (`user_id`,`habit_id`),
  ADD KEY `habit_id` (`habit_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `entry_details`
--
ALTER TABLE `entry_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `habits`
--
ALTER TABLE `habits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `entries`
--
ALTER TABLE `entries`
  ADD CONSTRAINT `entries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_entries_details` FOREIGN KEY (`entry_details_id`) REFERENCES `entry_details` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `user_habits`
--
ALTER TABLE `user_habits`
  ADD CONSTRAINT `user_habits_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_habits_ibfk_2` FOREIGN KEY (`habit_id`) REFERENCES `habits` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
