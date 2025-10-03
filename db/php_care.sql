-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2025 at 04:33 AM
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
-- Database: `php_care`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('booked','completed','cancelled') NOT NULL DEFAULT 'booked',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`, `notes`) VALUES
(6, 6, 13, '2025-08-15', '10:00:00', 'booked', 'Requires Wheel chair'),
(7, 9, 16, '2025-08-15', '10:00:00', 'booked', ''),
(8, 7, 15, '2025-12-08', '22:00:00', 'booked', ''),
(9, 10, 12, '2025-02-09', '08:00:00', 'booked', ''),
(10, 6, 13, '2025-03-10', '14:00:00', 'booked', '');

-- --------------------------------------------------------

--
-- Table structure for table `availability`
--

CREATE TABLE `availability` (
  `availability_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `available_date` date NOT NULL,
  `available_day` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  `available_week` int(11) NOT NULL CHECK (`available_week` between 1 and 52),
  `available_month` enum('January','February','March','April','May','June','July','August','September','October','November','December') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `availability`
--

INSERT INTO `availability` (`availability_id`, `doctor_id`, `available_date`, `available_day`, `available_week`, `available_month`, `start_time`, `end_time`) VALUES
(11, 13, '2025-08-15', 'Monday', 2, '', '12:00:00', '13:00:00'),
(12, 16, '2025-12-29', 'Wednesday', 3, '', '22:00:00', '23:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `booking_requests`
--

CREATE TABLE `booking_requests` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `city_id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`city_id`, `city_name`) VALUES
(1, 'Karachi'),
(3, 'Lahore'),
(4, 'Islamabad'),
(5, 'Multan'),
(6, 'Faisalabad'),
(7, 'Peshawar');

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `disease_id` int(11) NOT NULL,
  `disease_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `prevention` text DEFAULT NULL,
  `cure` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diseases`
--

INSERT INTO `diseases` (`disease_id`, `disease_name`, `description`, `prevention`, `cure`) VALUES
(2, 'COVID-19', 'Coronavirus disease (COVID-19) is an infectious disease caused by the SARS-CoV-2 virus. Most people infected with the virus will experience mild to moderate respiratory illness and recover without requiring special treatment. However, some will become seriously ill and require medical attention', NULL, NULL),
(3, 'Influenza', 'An influenza pandemic is a global outbreak of a novel influenza A virus that spreads easily from person to person, against which the population has little or no immunity. These pandemics occur when a new influenza A virus emerges that can infect humans and transmit efficiently, causing widespread illness. The 1918-1919 influenza pandemic, also known as the Spanish flu, is a prime example, resulting in an estimated 50 million deaths worldwide.', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `about` text DEFAULT NULL,
  `specialization` varchar(100) NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `clinic_address` varchar(255) DEFAULT NULL,
  `city` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `specialty` varchar(100) NOT NULL,
  `city_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `doctor_name`, `about`, `specialization`, `qualification`, `experience_years`, `clinic_address`, `city`, `email`, `specialty`, `city_id`, `phone`) VALUES
(12, NULL, 'Dr. Sarah Ahmed', 'Dr. Sarah Ahmed is a highly experienced cardiologist dedicated to providing comprehensive heart care. With over a decade of experience, she specializes in diagnosing and treating heart diseases, preventive cardiology, and advanced cardiac procedures.', 'Cardiology', 'MBBS, Dow Medical College  MD in Cardiology, Aga Khan University', 5, '123 Heart Care Avenue, Karachi', NULL, 'dr.sarah@heartcare.com', 'Cardiology', 1, '+92 300 1234567'),
(13, NULL, 'Dr. Ahmed Khan, MD', 'Dr. Ahmed Khan is an orthopedic surgeon specializing in joint replacement, sports injuries, and spinal surgery. Known for his precision and patient-centered care, he helps patients regain mobility and live pain-free lives.', 'Orthopedics', 'MBBS, King Edward Medical University  MS Orthopedics, Allama Iqbal Medical College', 10, '45 Orthopedic Lane, Lahore', NULL, 'dr.ahmed@orthohub.com', 'Orthopedics', 3, '+92 321 7654321'),
(14, NULL, 'Dr. Nadia Riaz, MD', 'Dr. Nadia Riaz provides compassionate care for children of all ages. She focuses on preventive care, vaccination programs, and managing acute and chronic illnesses in children.', 'Pediatrics', 'MBBS, Fatima Jinnah Medical University  FCPS Pediatrics, Pakistan Pediatric Association', 8, '77 Pediatric Street, Islamabad', NULL, 'dr.nadia@kidshealth.com', 'Pediatrics', 4, '+92 333 9876543'),
(15, NULL, 'Dr. Imran Ali, MD', 'Dr. Imran Ali is a neurologist specializing in treating epilepsy, stroke, and neurodegenerative disorders. He is committed to providing accurate diagnoses and personalized treatment plans.', 'Neurology', 'MBBS, Dow Medical College  FCPS Neurology, Pakistan Institute of Medical Sciences', 15, '12 Neuro Lane, Karachi', NULL, 'dr.imran@neurocare.com', 'Neurology', 2, '+92 345 1239876'),
(16, NULL, 'Dr. Hina Siddiqui, MD', 'Dr. Hina Siddiqui is a dermatologist specializing in skin, hair, and nail treatments. She provides modern, effective solutions for acne, eczema, psoriasis, and cosmetic dermatology.', 'Dermatology', 'MBBS, King Edward Medical University  FCPS Dermatology, Pakistan Dermatology Society', 7, '89 Skin Care Avenue, Lahore', NULL, 'dr.hina@dermclinic.com', 'Dermatology', 3, '+92 322 6543210');

-- --------------------------------------------------------

--
-- Table structure for table `medical_news`
--

CREATE TABLE `medical_news` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `published_date` date NOT NULL,
  `publish_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_news`
--

INSERT INTO `medical_news` (`news_id`, `title`, `content`, `published_date`, `publish_date`) VALUES
(4, 'Coronavirus disease (COVID-19)', 'oronavirus disease (COVID-19) is an infectious disease caused by the SARS-CoV-2 virus.\r\n\r\nMost people infected with the virus will experience mild to moderate respiratory illness and recover without requiring special treatment. However, some will become seriously ill and require medical attention. Older people and those with underlying medical conditions like cardiovascular disease, diabetes, chronic respiratory disease, or cancer are more likely to develop serious illness. Anyone can get sick with COVID-19 and become seriously ill or die at any age. \r\n\r\nThe best way to prevent and slow down transmission is to be well informed about the disease and how the virus spreads. Protect yourself and others from infection by staying at least 1 metre apart from others, wearing a properly fitted mask, and washing your hands or using an alcohol-based rub frequently. Get vaccinated when it’s your turn and follow local guidance.\r\n\r\nThe virus can spread from an infected person’s mouth or nose in small liquid particles when they cough, sneeze, speak, sing or breathe. These particles range from larger respiratory droplets to smaller aerosols. It is important to practice respiratory etiquette, for example by coughing into a flexed elbow, and to stay home and self-isolate until you recover if you feel unwell.', '0000-00-00', '2025-08-15 03:30:44'),
(5, 'Influenza', 'An influenza pandemic is a global outbreak of a novel influenza A virus that spreads easily from person to person, against which the population has little or no immunity. These pandemics occur when a new influenza A virus emerges that can infect humans and transmit efficiently, causing widespread illness. The 1918-1919 influenza pandemic, also known as the Spanish flu, is a prime example, resulting in an estimated 50 million deaths worldwide.', '0000-00-00', '2025-08-15 03:39:35');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `patient_name` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `patient_name`, `date_of_birth`, `gender`, `email`, `phone`, `city_id`) VALUES
(6, NULL, 'Ali Khan', '1990-05-12', 'male', 'ali.khan@email.com', '+92 300 1234567', 1),
(7, NULL, 'Sara Ahmed', '1985-02-05', 'female', 'sara.ahmed@email.com', '+92 321 7654321', 3),
(8, NULL, 'Imran Riaz', '2000-05-23', 'male', 'imran.riaz@email.com', '+92 345 9876543', 4),
(9, NULL, 'Hina Siddiqui', '1997-04-02', 'female', 'hina.siddiqui@email.com', '+92 322 6543210', 5),
(10, NULL, 'Usman Qureshi', '1978-02-08', 'male', 'usman.qureshi@email.com', '+92 333 1239876', 6);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','patient') NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `city_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `address`, `phone_number`, `email`, `city_id`) VALUES
(2, 'Ali Khan', '$2y$10$rZn1Qg06IJhzRh3J2ZBCeOUOaE6VMvFpNpqxrkCT6ToyaXXc6g7ES', 'patient', 'lkjhgfdsa', '0312747376', 'ali.khan@email.com', 1),
(4, 'Sara Ahmed', '12345', 'patient', 'asdfghjkloiuy', '03133100968', 'sara.ahmed@email.com', 1),
(5, 'Imran Riaz', '$2y$10$gNFCLTLBDUPLgQGQvazMMuNh7mYv1c4n2PUXy5WRE1dWeVUwbhJeC', 'patient', 'mnbvczx', '0372285498', 'imran.riaz@email.com', 1),
(11, 'Usman Qureshi', '$2y$10$tq6BMyY19JVzFEBfiy1dmOz12EGXck1fX12giXPh3dFHtcuey9LHe', 'patient', '', '', 'usman.qureshi@email.com', NULL),
(12, 'Hina Siddiqui', '$2y$10$b/Eha9XzBnT.CCceSGdEcOMZOG2fO8xNFgeGAFYaMY6suY5deEVNS', 'patient', '', '', 'hina.siddiqui@email.com', NULL),
(13, 'Dr. Hina Siddiqui, MD', '$2y$10$S1cZjmSc.vpH034xtka9fuXcTS7WhR1dsWSIZ7Bq08KT3gVCnfKxK', 'doctor', '', '', 'dr.hina@dermclinic.com', NULL),
(14, 'Dr. Imran Ali, MD', '$2y$10$gL0a8NoAJEi1Q5cGqP/TBu9pU2sVfcYK7RVxaAFePFsPUtz/4jAde', 'doctor', '', '', 'dr.imran@neurocare.com', NULL),
(15, 'Dr. Nadia Riaz, MD', '$2y$10$fizM5z/aHhTQNkgP2Tch4O0o2mhbkwZA8TZzW8P3P/s/.qVxxaSem', 'doctor', '', '', 'dr.nadia@kidshealth.com', NULL),
(16, 'Dr. Ahmed Khan, MD', '$2y$10$wTn23C7HWkz/M25dvrzUGuYuOIED/x3bCLooLsmFavbK8Q5BwtB2a', 'doctor', '', '', 'dr.ahmed@orthohub.com', NULL),
(17, 'Dr. Sarah Ahmed, MD', '$2y$10$Ym3X.wsDBYru3J9qI4CKHeUauXeHX5qoPdJHZ9U0ybm8DQKycrWsu', 'doctor', '', '', 'dr.sarah@heartcare.com', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `availability`
--
ALTER TABLE `availability`
  ADD PRIMARY KEY (`availability_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `booking_requests`
--
ALTER TABLE `booking_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`city_id`);

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`disease_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `city` (`city`),
  ADD KEY `email` (`email`);

--
-- Indexes for table `medical_news`
--
ALTER TABLE `medical_news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `city_id` (`city_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `availability`
--
ALTER TABLE `availability`
  MODIFY `availability_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `booking_requests`
--
ALTER TABLE `booking_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `disease_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `medical_news`
--
ALTER TABLE `medical_news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`);

--
-- Constraints for table `availability`
--
ALTER TABLE `availability`
  ADD CONSTRAINT `availability_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`city`) REFERENCES `users` (`city_id`);

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`city_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
