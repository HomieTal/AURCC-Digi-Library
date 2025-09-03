-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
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
-- Database: `aurcc_library_db`
--
-- Table structure for table `cs_department staffs`

CREATE TABLE `staffs` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `staff_id` VARCHAR(20) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `department` VARCHAR(50) NOT NULL,
  `reset_token_hash` VARCHAR(255),
  `reset_token_expires_at` DATETIME,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

-- Table structure for table `students`

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `register_number` varchar(12) NOT NULL PRIMARY KEY,
  `password` varchar(255) NOT NULL,
  `department` varchar(50) NOT NULL,
  `reset_token_hash` VARCHAR(255),
  `reset_token_expires_at` DATETIME,
  `batch_number` VARCHAR(9)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- Table structure for table `materials`

CREATE TABLE `materials` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `material_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `subjects`

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` int(11) NOT NULL,
  `course_code` varchar(6),
  `subject_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Events
CREATE TABLE `event`(
  `event_name` varchar(100) NOT NULL,
  `message` varchar(100) NOT NULL,
  `department` varchar(50) NOT NULL,
  `event_docx` varchar(1000)
);
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `department`, `semester`,`course_code`, `subject_name`) VALUES
-- cs_department (CSE)
(1, 'cs_department', 1, 'IP3151', 'Induction Programme'),
(2, 'cs_department', 1, 'HS3152', 'Professional English - I'),
(3, 'cs_department', 1, 'MA3151', 'Matrices and Calculus'),
(4, 'cs_department', 1, 'PH3151', 'Engineering Physics'),
(5, 'cs_department', 1, 'CY3151', 'Engineering Chemistry'),
(6, 'cs_department', 1, 'GE3151', 'Problem Solving and Python Programming'),
(7, 'cs_department', 1, 'GE3152', 'Heritage of Tamils'),
(8, 'cs_department', 1, 'GE3171', 'Problem Solving and Python Programming Laboratory'),
(9, 'cs_department', 1, 'BS3171', 'Physics and Chemistry Laboratory'),
(10, 'cs_department', 1, 'GE3172', 'English Laboratory'),

(11, 'cs_department', 2, 'HS3252', 'Professional English - II'),
(12, 'cs_department', 2, 'MA3251', 'Statistics and Numerical Methods'),
(13, 'cs_department', 2, 'PH3256', 'Physics for Information Science'),
(14, 'cs_department', 2, 'BE3251', 'Basic Electrical and Electronics Engineering'),
(15, 'cs_department', 2, 'GE3251', 'Engineering Graphics'),
(16, 'cs_department', 2, 'CS3251', 'Programming in C'),
(17, 'cs_department', 2, 'GE3252', 'Tamils and Technology'),
(18, 'cs_department', 2, NULL, 'NCC Credit Course Level 1'),
(19, 'cs_department', 2, 'GE3271', 'Engineering Practices Laboratory'),
(20, 'cs_department', 2, 'CS3271', 'Programming in C Laboratory'),
(21, 'cs_department', 2, 'GE3272', 'Communication Laboratory / Foreign Language'),

(22, 'cs_department', 3, 'MA3354', 'Discrete Mathematics'),
(23, 'cs_department', 3, 'CS3351', 'Digital Principles and Computer Organization'),
(24, 'cs_department', 3, 'CS3352', 'Foundations of Data Science'),
(25, 'cs_department', 3, 'CS3301', 'Data Structures'),
(26, 'cs_department', 3, 'CS3391', 'Object Oriented Programming'),
(27, 'cs_department', 3, 'CS3311', 'Data Structures Laboratory'),
(28, 'cs_department', 3, 'CS3381', 'Object Oriented Programming Laboratory'),
(29, 'cs_department', 3, 'CS3361', 'Data Science Laboratory'),
(30, 'cs_department', 3, 'GE3361', 'Professional Development'),

(31, 'cs_department', 4, 'CS3452', 'Theory of Computation'),
(32, 'cs_department', 4, 'CS3491', 'Artificial Intelligence and Machine Learning'),
(33, 'cs_department', 4, 'CS3492', 'Database Management Systems'),
(34, 'cs_department', 4, 'CS3401', 'Algorithms'),
(35, 'cs_department', 4, 'CS3451', 'Introduction to Operating Systems'),
(36, 'cs_department', 4, 'GE3451', 'Environmental Sciences and Sustainability'),
(37, 'cs_department', 4, NULL, 'NCC Credit Course Level 2'),
(38, 'cs_department', 4, 'CS3461', 'Operating Systems Laboratory'),
(39, 'cs_department', 4, 'CS3481', 'Database Management Systems Laboratory'),

(40, 'cs_department', 5, 'CS3591', 'Computer Networks'),
(41, 'cs_department', 5, 'CS3501', 'Compiler Design'),
(42, 'cs_department', 5, 'CB3491', 'Cryptography and Cyber Security'),
(43, 'cs_department', 5, 'CS3551', 'Distributed Computing'),
(44, 'cs_department', 5, NULL, 'Professional Elective I'),
(45, 'cs_department', 5, NULL, 'Professional Elective II'),
(46, 'cs_department', 5, NULL, 'Mandatory Course-I'),

(47, 'cs_department', 6, 'CCS356', 'Object Oriented Software Engineering'),
(48, 'cs_department', 6, 'CS3691', 'Embedded Systems and IoT'),
(49, 'cs_department', 6, NULL, 'Open Elective - I'),
(50, 'cs_department', 6, NULL, 'Professional Elective III'),
(51, 'cs_department', 6, NULL, 'Professional Elective IV'),
(52, 'cs_department', 6, NULL, 'Professional Elective V'),
(53, 'cs_department', 6, NULL, 'Professional Elective VI'),
(54, 'cs_department', 6, NULL, 'Mandatory Course-II'),
(55, 'cs_department', 6, NULL, 'NCC Credit Course Level 3'),

(56, 'cs_department', 7, 'GE3791', 'Human Values and Ethics'),
(57, 'cs_department', 7, NULL, 'Elective - Management'),
(58, 'cs_department', 7, NULL, 'Open Elective - II'),
(59, 'cs_department', 7, NULL, 'Open Elective - III'),
(60, 'cs_department', 7, NULL, 'Open Elective - IV'),
(61, 'cs_department', 7, 'CS3711', 'Summer internship'),

(62, 'cs_department', 8, 'CS3811', 'Project Work/Internship'),

-- ai_ds_department (AI & DS)
(63, 'ai_ds_department', 1, 'IP3151', 'Induction Programme'),
(64, 'ai_ds_department', 1, 'HS3152', 'Professional English - I'),
(65, 'ai_ds_department', 1, 'MA3151', 'Matrices and Calculus'),
(66, 'ai_ds_department', 1, 'PH3151', 'Engineering Physics'),
(67, 'ai_ds_department', 1, 'CY3151', 'Engineering Chemistry'),
(68, 'ai_ds_department', 1, 'GE3151', 'Problem Solving and Python Programming'),
(69, 'ai_ds_department', 1, 'GE3152', 'Heritage of Tamils'),
(70, 'ai_ds_department', 1, 'GE3171', 'Problem Solving and Python Programming Laboratory'),
(71, 'ai_ds_department', 1, 'BS3171', 'Physics and Chemistry Laboratory'),
(72, 'ai_ds_department', 1, 'GE3172', 'English Laboratory'),

(73, 'ai_ds_department', 2, 'HS3252', 'Professional English - II'),
(74, 'ai_ds_department', 2, 'MA3251', 'Statistics and Numerical Methods'),
(75, 'ai_ds_department', 2, 'PH3256', 'Physics for Information Science'),
(76, 'ai_ds_department', 2, 'BE3251', 'Basic Electrical and Electronics Engineering'),
(77, 'ai_ds_department', 2, 'GE3251', 'Engineering Graphics'),
(78, 'ai_ds_department', 2, 'AD3251', 'Data Structures Design'),
(79, 'ai_ds_department', 2, 'GE3252', 'Tamils and Technology'),
(80, 'ai_ds_department', 2, NULL, 'NCC Credit Course Level 1'),
(81, 'ai_ds_department', 2, 'GE3271', 'Engineering Practices Laboratory'),
(82, 'ai_ds_department', 2, 'AD3271', 'Data Structures Design Laboratory'),
(83, 'ai_ds_department', 2, 'GE3272', 'Communication Laboratory / Foreign Language'),

(84, 'ai_ds_department', 3, 'MA3354', 'Discrete Mathematics'),
(85, 'ai_ds_department', 3, 'CS3351', 'Digital Principles and Computer Organization'),
(86, 'ai_ds_department', 3, 'AD3391', 'Database Design and Management'),
(87, 'ai_ds_department', 3, 'AD3351', 'Design and Analysis of Algorithms'),
(88, 'ai_ds_department', 3, 'AD3301', 'Data Exploration and Visualization'),
(89, 'ai_ds_department', 3, 'AL3391', 'Artificial Intelligence'),
(90, 'ai_ds_department', 3, 'AD3381', 'Database Design and Management Laboratory'),
(91, 'ai_ds_department', 3, 'AD3311', 'Artificial Intelligence Laboratory'),
(92, 'ai_ds_department', 3, 'GE3361', 'Professional Development'),

(93, 'ai_ds_department', 4, 'MA3391', 'Probability and Statistics'),
(94, 'ai_ds_department', 4, 'AL3452', 'Operating Systems'),
(95, 'ai_ds_department', 4, 'AL3451', 'Machine Learning'),
(96, 'ai_ds_department', 4, 'AD3491', 'Fundamentals of Data Science and Analytics'),
(97, 'ai_ds_department', 4, 'CS3591', 'Computer Networks'),
(98, 'ai_ds_department', 4, 'GE3451', 'Environmental Sciences and Sustainability'),
(99, 'ai_ds_department', 4, NULL, 'NCC Credit Course Level 2'),
(100, 'ai_ds_department', 4, 'AD3411', 'Data Science and Analytics Laboratory'),
(101, 'ai_ds_department', 4, 'AD3461', 'Machine Learning Laboratory'),

(102, 'ai_ds_department', 5, 'AD3501', 'Deep Learning'),
(103, 'ai_ds_department', 5, 'CW3551', 'Data and Information Security'),
(104, 'ai_ds_department', 5, 'CS3551', 'Distributed Computing'),
(105, 'ai_ds_department', 5, 'CCS334', 'Big Data Analytics'),
(106, 'ai_ds_department', 5, NULL, 'Professional Elective I'),
(107, 'ai_ds_department', 5, NULL, 'Professional Elective II'),
(108, 'ai_ds_department', 5, NULL, 'Mandatory Course-I'),
(109, 'ai_ds_department', 5, 'AD3511', 'Deep Learning Laboratory'),
(110, 'ai_ds_department', 5, 'AD3512', 'Summer Internship'),

(111, 'ai_ds_department', 6, 'CS3691', 'Embedded Systems and IoT'),
(112, 'ai_ds_department', 6, NULL, 'Open Elective - I'),
(113, 'ai_ds_department', 6, NULL, 'Professional Elective III'),
(114, 'ai_ds_department', 6, NULL, 'Professional Elective IV'),
(115, 'ai_ds_department', 6, NULL, 'Professional Elective V'),
(116, 'ai_ds_department', 6, NULL, 'Professional Elective VI'),
(117, 'ai_ds_department', 6, NULL, 'Mandatory Course-II'),
(118, 'ai_ds_department', 6, NULL, 'NCC Credit Course Level 3'),

(119, 'ai_ds_department', 7, 'GE3791', 'Human Values and Ethics'),
(120, 'ai_ds_department', 7, NULL, 'Elective - Management'),
(121, 'ai_ds_department', 7, NULL, 'Open Elective - II'),
(122, 'ai_ds_department', 7, NULL, 'Open Elective - III'),
(123, 'ai_ds_department', 7, NULL, 'Open Elective - IV'),

(124, 'ai_ds_department', 8, 'AD3811', 'Project Work / Internship'),

-- ece_department
(125, 'ece_department', 1, 'IP3151', 'Induction Programme'),
(126, 'ece_department', 1, 'HS3152', 'Professional English - I'),
(127, 'ece_department', 1, 'MA3151', 'Matrices and Calculus'),
(128, 'ece_department', 1, 'PH3151', 'Engineering Physics'),
(129, 'ece_department', 1, 'CY3151', 'Engineering Chemistry'),
(130, 'ece_department', 1, 'GE3151', 'Problem Solving and Python Programming'),
(131, 'ece_department', 1, 'GE3152', 'தமிழர் மரபு / Heritage of Tamils'),
(132, 'ece_department', 1, 'GE3171', 'Problem Solving and Python Programming Laboratory'),
(133, 'ece_department', 1, 'BS3171', 'Physics and Chemistry Laboratory'),
(134, 'ece_department', 1, 'GE3172', 'English Laboratory'),

(135, 'ece_department', 2, 'HS3252', 'Professional English - II'),
(136, 'ece_department', 2, 'MA3251', 'Statistics and Numerical Methods'),
(137, 'ece_department', 2, 'PH3254', 'Physics for Electronics Engineering'),
(138, 'ece_department', 2, 'BE3254', 'Electrical and Instrumentation Engineering'),
(139, 'ece_department', 2, 'GE3251', 'Engineering Graphics'),
(140, 'ece_department', 2, 'EC3251', 'Circuit Analysis'),
(141, 'ece_department', 2, 'GE3252', 'தமிழரும் தொழில்நுட்பமும் / Tamils and Technology'),
(142, 'ece_department', 2, NULL, 'NCC Credit Course Level 1'),
(143, 'ece_department', 2, 'GE3271', 'Engineering Practices Laboratory'),
(144, 'ece_department', 2, 'EC3271', 'Circuits Analysis Laboratory'),
(145, 'ece_department', 2, 'GE3272', 'Communication Laboratory / Foreign Language'),

(146, 'ece_department', 3, 'MA3355', 'Random Processes and Linear Algebra'),
(147, 'ece_department', 3, 'CS3353', 'C Programming and Data Structures'),
(148, 'ece_department', 3, 'EC3354', 'Signals and Systems'),
(149, 'ece_department', 3, 'EC3353', 'Electronic Devices and Circuits'),
(150, 'ece_department', 3, 'EC3351', 'Control Systems'),
(151, 'ece_department', 3, 'EC3352', 'Digital Systems Design'),
(152, 'ece_department', 3, 'EC3361', 'Electronic Devices and Circuits Laboratory'),
(153, 'ece_department', 3, 'CS3362', 'C Programming and Data Structures Laboratory'),
(154, 'ece_department', 3, 'GE3361', 'Professional Development'),

(155, 'ece_department', 4, 'EC3452', 'Electromagnetic Fields'),
(156, 'ece_department', 4, 'EC3401', 'Networks and Security'),
(157, 'ece_department', 4, 'EC3451', 'Linear Integrated Circuits'),
(158, 'ece_department', 4, 'EC3492', 'Digital Signal Processing'),
(159, 'ece_department', 4, 'EC3491', 'Communication Systems'),
(160, 'ece_department', 4, 'GE3451', 'Environmental Sciences and Sustainability'),
(161, 'ece_department', 4, NULL, 'NCC Credit Course Level 2'),
(162, 'ece_department', 4, 'EC3461', 'Communication Systems Laboratory'),
(163, 'ece_department', 4, 'EC3462', 'Linear Integrated Circuits Laboratory'),

(164, 'ece_department', 5, 'EC3501', 'Wireless Communication'),
(165, 'ece_department', 5, 'EC3552', 'VLSI and Chip Design'),
(166, 'ece_department', 5, 'EC3551', 'Transmission lines and RF Systems'),
(167, 'ece_department', 5, NULL, 'Professional Elective I'),
(168, 'ece_department', 5, NULL, 'Professional Elective II'),
(169, 'ece_department', 5, NULL, 'Professional Elective III'),
(170, 'ece_department', 5, NULL, 'Mandatory Course-I'),
(171, 'ece_department', 5, 'EC3561', 'VLSI Laboratory'),

(172, 'ece_department', 6, 'ET3491', 'Embedded Systems and IOT Design'),
(173, 'ece_department', 6, 'CS3491', 'Artificial Intelligence and Machine Learning'),
(174, 'ece_department', 6, NULL, 'Open Elective - I'),
(175, 'ece_department', 6, NULL, 'Professional Elective IV'),
(176, 'ece_department', 6, NULL, 'Professional Elective V'),
(177, 'ece_department', 6, NULL, 'Professional Elective VI'),
(178, 'ece_department', 6, NULL, 'Mandatory Course-II'),
(179, 'ece_department', 6, NULL, 'NCC Credit Course Level 3'),

(180, 'ece_department', 7, 'GE3791', 'Human Values and Ethics'),
(181, 'ece_department', 7, NULL, 'Elective - Management'),
(182, 'ece_department', 7, NULL, 'Open Elective - II'),
(183, 'ece_department', 7, NULL, 'Open Elective - III'),
(184, 'ece_department', 7, NULL, 'Open Elective - IV'),
(185, 'ece_department', 7, 'EC3711', 'Summer internship'),

(186, 'ece_department', 8, 'EC3811', 'Project Work / Internship'),

-- eee_department
(187, 'eee_department', 1, 'IP3151', 'Induction Programme'),
(188, 'eee_department', 1, 'HS3152', 'Professional English - I'),
(189, 'eee_department', 1, 'MA3151', 'Matrices and Calculus'),
(190, 'eee_department', 1, 'PH3151', 'Engineering Physics'),
(191, 'eee_department', 1, 'CY3151', 'Engineering Chemistry'),
(192, 'eee_department', 1, 'GE3151', 'Problem Solving and Python Programming'),
(193, 'eee_department', 1, 'GE3152', 'Heritage of Tamils'),
(194, 'eee_department', 1, 'GE3171', 'Problem Solving and Python Programming Laboratory'),
(195, 'eee_department', 1, 'BS3171', 'Physics and Chemistry Laboratory'),
(196, 'eee_department', 1, 'GE3172', 'English Laboratory'),

(197, 'eee_department', 2, 'HS3252', 'Professional English - II'),
(198, 'eee_department', 2, 'MA3251', 'Statistics and Numerical Methods'),
(199, 'eee_department', 2, 'PH3202', 'Physics for Electrical Engineering'),
(200, 'eee_department', 2, 'BE3255', 'Basic Civil and Mechanical Engineering'),
(201, 'eee_department', 2, 'GE3251', 'Engineering Graphics'),
(202, 'eee_department', 2, 'EE3251', 'Electric Circuit Analysis'),
(203, 'eee_department', 2, NULL, 'NCC Credit Course Level1'),
(204, 'eee_department', 2, 'GE3252', 'Tamils and Technology'),
(205, 'eee_department', 2, 'GE3271', 'Engineering Practices Laboratory'),
(206, 'eee_department', 2, 'EE3271', 'Electric Circuits Laboratory'),
(207, 'eee_department', 2, 'GE3272', 'Communication Laboratory / Foreign Language'),

(208, 'eee_department', 3, 'MA3303', 'Probability and Complex Functions'),
(209, 'eee_department', 3, 'EE3301', 'Electromagnetic Fields'),
(210, 'eee_department', 3, 'EE3302', 'Digital Logic Circuits'),
(211, 'eee_department', 3, 'EC3301', 'Electron Devices and Circuits'),
(212, 'eee_department', 3, 'EE3303', 'Electrical Machines - I'),
(213, 'eee_department', 3, 'CS3353', 'C Programming and Data Structures'),
(214, 'eee_department', 3, 'EC3311', 'Electronic Devices and Circuits Laboratory'),
(215, 'eee_department', 3, 'EE3311', 'Electrical Machines Laboratory - I'),
(216, 'eee_department', 3, 'CS3362', 'C Programming and Data Structures Laboratory'),
(217, 'eee_department', 3, 'GE3361', 'Professional Development'),

(218, 'eee_department', 4, 'GE3451', 'Environmental Sciences and Sustainability'),
(219, 'eee_department', 4, 'EE3401', 'Transmission and Distribution'),
(220, 'eee_department', 4, 'EE3402', 'Linear Integrated Circuits'),
(221, 'eee_department', 4, 'EE3403', 'Measurements and Instrumentation'),
(222, 'eee_department', 4, 'EE3404', 'Microprocessor and Microcontroller'),
(223, 'eee_department', 4, 'EE3405', 'Electrical Machines - II'),
(224, 'eee_department', 4, NULL, 'NCC Credit Course Level 2'),
(225, 'eee_department', 4, 'EE3411', 'Electrical Machines Laboratory - II'),
(226, 'eee_department', 4, 'EE3412', 'Linear and Digital Circuits Laboratory'),
(227, 'eee_department', 4, 'EE3413', 'Microprocessor and Microcontroller laboratory'),

(228, 'eee_department', 5, 'EE3501', 'Power System Analysis'),
(229, 'eee_department', 5, 'EE3591', 'Power Electronics'),
(230, 'eee_department', 5, 'EE3503', 'Control Systems'),
(231, 'eee_department', 5, NULL, 'Professional Elective I'),
(232, 'eee_department', 5, NULL, 'Professional Elective II'),
(233, 'eee_department', 5, NULL, 'Professional Elective III'),
(234, 'eee_department', 5, NULL, 'Mandatory Course-I'),
(235, 'eee_department', 5, 'EE3511', 'Power Electronics Laboratory'),
(236, 'eee_department', 5, 'EE3512', 'Control and Instrumentation Laboratory'),

(237, 'eee_department', 6, 'EE3601', 'Protection and Switchgear'),
(238, 'eee_department', 6, 'EE3602', 'Power System Operation and Control'),
(239, 'eee_department', 6, NULL, 'Open Elective - I'),
(240, 'eee_department', 6, NULL, 'Professional Elective IV'),
(241, 'eee_department', 6, NULL, 'Professional Elective V'),
(242, 'eee_department', 6, NULL, 'Professional Elective VI'),
(243, 'eee_department', 6, NULL, 'Mandatory Course-II'),
(244, 'eee_department', 6, NULL, 'NCC Credit Course Level 3'),
(245, 'eee_department', 6, 'EE3611', 'Power System Laboratory'),

(246, 'eee_department', 7, 'EE3701', 'High Voltage Engineering'),
(247, 'eee_department', 7, 'GE3791', 'Human Values and Ethics'),
(248, 'eee_department', 7, NULL, 'Elective - Management'),
(249, 'eee_department', 7, NULL, 'Open Elective - II'),
(250, 'eee_department', 7, NULL, 'Open Elective - III'),
(251, 'eee_department', 7, NULL, 'Open Elective - IV'),
(252, 'eee_department', 7, NULL, 'Professional Elective VII'),

(253, 'eee_department', 8, 'EE3811', 'Project Work / Internship'),

-- mech_department
(254, 'mech_department', 1, 'IP3151', 'Induction Programme'),
(255, 'mech_department', 1, 'HS3152', 'Professional English - I'),
(256, 'mech_department', 1, 'MA3151', 'Matrices and Calculus'),
(257, 'mech_department', 1, 'PH3151', 'Engineering Physics'),
(258, 'mech_department', 1, 'CY3151', 'Engineering Chemistry'),
(259, 'mech_department', 1, 'GE3151', 'Problem Solving and Python Programming'),
(260, 'mech_department', 1, 'GE3152', 'தமிழர் மரபு/Heritage of Tamils'),
(261, 'mech_department', 1, 'GE3171', 'Problem Solving and Python Programming Laboratory'),
(262, 'mech_department', 1, 'BS3171', 'Physics and Chemistry Laboratory'),
(263, 'mech_department', 1, 'GE3172', 'English Laboratory'),

(264, 'mech_department', 2, 'HS3252', 'Professional English - II'),
(265, 'mech_department', 2, 'MA3251', 'Statistics and Numerical Methods'),
(266, 'mech_department', 2, 'PH3251', 'Materials Science'),
(267, 'mech_department', 2, 'BE3251', 'Basic Electrical and Electronics Engineering'),
(268, 'mech_department', 2, 'GE3251', 'Engineering Graphics'),
(269, 'mech_department', 2, 'GE3252', 'தமிழரும் ததொழில்நுட்பமும் / Tamils and Technology'),
(270, 'mech_department', 2, NULL, 'NCC Credit Course Level 1'),
(271, 'mech_department', 2, 'GE3271', 'Engineering Practices Laboratory'),
(272, 'mech_department', 2, 'BE3271', 'Basic Electrical and Electronics Engineering Laboratory'),
(273, 'mech_department', 2, 'GE3272', 'Communication Laboratory / Foreign Language'),

(274, 'mech_department', 3, 'MA3351', 'Transforms and Partial Differential Equations'),
(275, 'mech_department', 3, 'ME3351', 'Engineering Mechanics'),
(276, 'mech_department', 3, 'ME3391', 'Engineering Thermodynamics'),
(277, 'mech_department', 3, 'CE3391', 'Fluid Mechanics and Machinery'),
(278, 'mech_department', 3, 'ME3392', 'Engineering Materials and Metallurgy'),
(279, 'mech_department', 3, 'ME3393', 'Manufacturing Processes'),
(280, 'mech_department', 3, 'ME3381', 'Computer Aided Machine Drawing'),
(281, 'mech_department', 3, 'ME3382', 'Manufacturing Technology Laboratory'),
(282, 'mech_department', 3, 'GE3361', 'Professional Development'),

(283, 'mech_department', 4, 'ME3491', 'Theory of Machines'),
(284, 'mech_department', 4, 'ME3451', 'Thermal Engineering'),
(285, 'mech_department', 4, 'ME3492', 'Hydraulics and Pneumatics'),
(286, 'mech_department', 4, 'ME3493', 'Manufacturing Technology'),
(287, 'mech_department', 4, 'CE3491', 'Strength of Materials'),
(288, 'mech_department', 4, 'GE3451', 'Environmental Sciences and Sustainability'),
(289, 'mech_department', 4, NULL, 'NCC Credit Course Level 2'),
(290, 'mech_department', 4, 'CE3481', 'Strength of Materials and Fluid Machinery Laboratory'),
(291, 'mech_department', 4, 'ME3461', 'Thermal Engineering Laboratory'),

(292, 'mech_department', 5, 'ME3591', 'Design of Machine Elements'),
(293, 'mech_department', 5, 'ME3592', 'Metrology and Measurements'),
(294, 'mech_department', 5, NULL, 'Professional Elective I'),
(295, 'mech_department', 5, NULL, 'Professional Elective II'),
(296, 'mech_department', 5, NULL, 'Professional Elective III'),
(297, 'mech_department', 5, NULL, 'Mandatory Course-I'),
(298, 'mech_department', 5, 'ME3511', 'Summer Internship'),
(299, 'mech_department', 5, 'ME3581', 'Metrology and Dynamics Laboratory'),

(300, 'mech_department', 6, 'ME3691', 'Heat and Mass Transfer'),
(301, 'mech_department', 6, NULL, 'Professional Elective IV'),
(302, 'mech_department', 6, NULL, 'Professional Elective V'),
(303, 'mech_department', 6, NULL, 'Professional Elective VI'),
(304, 'mech_department', 6, NULL, 'Professional Elective VII'),
(305, 'mech_department', 6, NULL, 'Open Elective - I'),
(306, 'mech_department', 6, NULL, 'Mandatory Course-II'),
(307, 'mech_department', 6, NULL, 'NCC Credit Course Level 3'),
(308, 'mech_department', 6, 'ME3681', 'CAD/CAM Laboratory'),
(309, 'mech_department', 6, 'ME3682', 'Heat Transfer Laboratory'),

(310, 'mech_department', 7, 'ME3791', 'Mechatronics and IoT'),
(311, 'mech_department', 7, 'ME3792', 'Computer Integrated Manufacturing'),
(312, 'mech_department', 7, 'GE3791', 'Human Values and Ethics'),
(313, 'mech_department', 7, 'GE3792', 'Industrial Management'),
(314, 'mech_department', 7, NULL, 'Open Elective - II'),
(315, 'mech_department', 7, NULL, 'Open Elective - III'),
(316, 'mech_department', 7, NULL, 'Open Elective - IV'),
(317, 'mech_department', 7, 'ME3781', 'Mechatronics and IoT Laboratory'),
(318, 'mech_department', 7, 'ME3711', 'Summer Internship'),

(319, 'mech_department', 8, 'ME3811', 'Project Work / Internship'),

-- vlsi_department
(320, 'vlsi_department', 1, 'IP3151', 'Induction Programme'),
(321, 'vlsi_department', 1, 'HS3152', 'Professional English-I'),
(322, 'vlsi_department', 1, 'MA3151', 'Matrices and Calculus'),
(323, 'vlsi_department', 1, 'PH3151', 'Engineering Physics'),
(324, 'vlsi_department', 1, 'GE3251', 'Engineering Graphics'),
(325, 'vlsi_department', 1, 'VL3101', 'Programming in C'),
(326, 'vlsi_department', 1, 'GE3152', 'தமிழர் மரபு / Heritage of Tamils'),
(327, 'vlsi_department', 1, 'GE3271', 'Engineering Practices Laboratory'),
(328, 'vlsi_department', 1, 'VL3111', 'Physics Laboratory'),
(329, 'vlsi_department', 1, 'GE3172', 'English Laboratory'),

(330, 'vlsi_department', 2, 'HS3252', 'Professional English-II'),
(331, 'vlsi_department', 2, 'MA3251', 'Statistics and Numerical Methods'),
(332, 'vlsi_department', 2, 'BE3254', 'Electrical and Instrumentation Engineering'),
(333, 'vlsi_department', 2, 'VL3201', 'C++ and Data Structures'),
(334, 'vlsi_department', 2, 'VL3202', 'Semiconductors and Devices'),
(335, 'vlsi_department', 2, 'VL3203', 'Circuit and Network Analysis'),
(336, 'vlsi_department', 2, 'GE3252', 'Tamils and Technology'),
(337, 'vlsi_department', 2, NULL, 'NCC Credit Course Level1'),
(338, 'vlsi_department', 2, 'GE3272', 'Communication Laboratory'),

(339, 'vlsi_department', 3, NULL, 'Probability, Random Processes and Linear Algebra'),
(340, 'vlsi_department', 3, NULL, 'Electromagnetic Fields and Transmission Lines'),
(341, 'vlsi_department', 3, NULL, 'Signals and Systems'),
(342, 'vlsi_department', 3, NULL, 'Analog Circuits'),
(343, 'vlsi_department', 3, NULL, 'Digital System Design'),
(344, 'vlsi_department', 3, NULL, 'Problem Solving and Python Programming'),
(345, 'vlsi_department', 3, NULL, 'Professional Development'),

(346, 'vlsi_department', 4, NULL, 'Linear Integrated Circuits'),
(347, 'vlsi_department', 4, NULL, 'Principles of Communication Systems'),
(348, 'vlsi_department', 4, NULL, 'Control Systems'),
(349, 'vlsi_department', 4, NULL, 'Digital VLSI Design'),
(350, 'vlsi_department', 4, NULL, 'Digital Signal Processing'),
(351, 'vlsi_department', 4, NULL, 'Environmental Sciences and Sustainability'),
(352, 'vlsi_department', 4, NULL, 'NCC Credit Course Level 2'),
(353, 'vlsi_department', 4, NULL, 'HDL Programming Laboratory'),

(354, 'vlsi_department', 5, NULL, 'Computer Architecture and Organization'),
(355, 'vlsi_department', 5, NULL, 'Analog VLSI Design'),
(356, 'vlsi_department', 5, NULL, 'VLSI Testing and Design For Testability'),
(357, 'vlsi_department', 5, NULL, 'Microprocessors, Microcontrollers and Interfacing'),
(358, 'vlsi_department', 5, NULL, 'Professional Elective I'),
(359, 'vlsi_department', 5, NULL, 'Professional Elective II'),
(360, 'vlsi_department', 5, NULL, 'Mandatory Course-I'),
(361, 'vlsi_department', 5, NULL, 'Analog and Digital VLSI Design Laboratory'),

(362, 'vlsi_department', 6, NULL, 'Wireless Communication'),
(363, 'vlsi_department', 6, NULL, 'Machine Learning for IC Design'),
(364, 'vlsi_department', 6, NULL, 'VLSI Signal Processing'),
(365, 'vlsi_department', 6, NULL, 'Open Elective–I'),
(366, 'vlsi_department', 6, NULL, 'Professional Elective III'),
(367, 'vlsi_department', 6, NULL, 'Professional Elective IV'),
(368, 'vlsi_department', 6, NULL, 'Mandatory Course-II'),
(369, 'vlsi_department', 6, NULL, 'NCC Credit Course Level 3'),
(370, 'vlsi_department', 6, NULL, 'Mini Project'),

(371, 'vlsi_department', 7, NULL, 'Human Values and Ethics'),
(372, 'vlsi_department', 7, NULL, 'Elective-Management'),
(373, 'vlsi_department', 7, NULL, 'IC Packaging Technologies'),
(374, 'vlsi_department', 7, NULL, 'Statistical Analysis and Optimization for VLSI'),
(375, 'vlsi_department', 7, NULL, 'Professional Elective V'),
(376, 'vlsi_department', 7, NULL, 'Professional Elective VI'),
(377, 'vlsi_department', 7, NULL, 'Open Elective–II'),
(378, 'vlsi_department', 7, NULL, 'Summer internship'),

(379, 'vlsi_department', 8, 'EC3811', 'Project Work/ Internship'),

-- mba_department
(380, 'mba_department', 1, 'BA4101', 'Statistics for Management'),
(381, 'mba_department', 1, 'BA4102', 'Management Concepts and Organizational Behavior'),
(382, 'mba_department', 1, 'BA4103', 'Managerial Economics'),
(383, 'mba_department', 1, 'BA4104', 'Accounting for Decision Making'),
(384, 'mba_department', 1, 'BA4105', 'Legal Aspects of Business'),
(385, 'mba_department', 1, 'BA4106', 'Information Management'),
(386, 'mba_department', 1, NULL, 'Non-Functional Elective'),
(387, 'mba_department', 1, 'BA4111', 'Indian Ethos (Seminar)'),
(388, 'mba_department', 1, 'BA4112', 'Business Communication (Laboratory)'),

(389, 'mba_department', 2, 'BA4201', 'Quantitative Techniques for Decision Making'),
(390, 'mba_department', 2, 'BA4202', 'Financial Management'),
(391, 'mba_department', 2, 'BA4203', 'Human Resource Management'),
(392, 'mba_department', 2, 'BA4204', 'Operations Management'),
(393, 'mba_department', 2, 'BA4205', 'Business Research Methods'),
(394, 'mba_department', 2, 'BA4206', 'Business Analytics'),
(395, 'mba_department', 2, 'BA4207', 'Marketing Management'),
(396, 'mba_department', 2, 'BA4211', 'Business Ethics (Seminar)'),
(397, 'mba_department', 2, 'BA4212', 'Data Modelling and Business analysis (Laboratory)'),

(398, 'mba_department', 3, 'BA4301', 'Strategic Management'),
(399, 'mba_department', 3, 'BA4302', 'International Business'),
(400, 'mba_department', 3, NULL, 'Professional Elective I'),
(401, 'mba_department', 3, NULL, 'Professional Elective II'),
(402, 'mba_department', 3, NULL, 'Professional Elective III'),
(403, 'mba_department', 3, NULL, 'Professional Elective IV'),
(404, 'mba_department', 3, NULL, 'Professional Elective V'),
(405, 'mba_department', 3, NULL, 'Professional Elective VI'),
(406, 'mba_department', 3, 'BA4311', 'Creativity and Innovation Laboratory'),
(407, 'mba_department', 3, 'BA4312', 'Summer Internship'),

(408, 'mba_department', 4, 'BA4411', 'Project Work');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
