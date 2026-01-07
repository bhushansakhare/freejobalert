-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 10:55 AM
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
-- Database: `freejobalert`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `parent_id` int(11) DEFAULT 0,
  `status` tinyint(4) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `slug`, `parent_id`, `status`) VALUES
(2, 'Maharashtra', 'maharashtra', 0, 1),
(4, 'Pune', 'pune', 2, 1),
(5, 'admit cards', 'admit-card', 0, 1),
(7, 'All India Govt Jobs', 'all-india-govt-jobs', 0, 1),
(8, 'Bank Jobs', 'bank-jobs', 0, 1),
(9, 'Teaching Jobs', 'teaching-jobs', 0, 1),
(10, 'Engineering Jobs', 'engineering-jobs', 0, 1),
(11, 'Railway Jobs', 'railway-jobs', 0, 1),
(12, 'Police/Defence Jobs', 'police-defence-jobs', 0, 1),
(13, 'Download Mobile App', 'download-mobile-app', 0, 1),
(14, 'Games', 'games', 0, 1),
(15, 'EDUCATION', 'education', 0, 1),
(16, 'Andhra Pradesh', 'andhra-pradesh', 0, 1),
(17, 'Assam', 'assam', 0, 1),
(18, 'Bihar', 'bihar', 0, 1),
(19, 'Chhattisgarh', 'chhattisgarh', 0, 1),
(20, 'Delhi', 'delhi', 0, 1),
(21, 'Gujarat', 'gujarat', 0, 1),
(22, 'Himachal Pradesh', 'himachal-pradesh', 0, 1),
(23, 'Haryana', 'haryana', 0, 1),
(24, 'Jharkhand', 'jharkhand', 0, 1),
(25, 'Karnataka', 'karnataka', 0, 1),
(26, 'Keralas', 'kerala', 0, 1),
(27, 'Madhya Pradesh', 'madhya-pradesh', 0, 1),
(28, 'Odisha', 'odisha', 0, 1),
(29, 'Punjab', 'punjab', 0, 1),
(30, 'Rajasthan', 'rajasthan', 0, 1),
(31, 'Tamil Nadu', 'tamil-nadu', 0, 1),
(32, 'Telangana', 'telangana', 0, 1),
(33, 'Uttarakhand', 'uttarakhand', 0, 1),
(34, 'Uttar Pradesh', 'uttar-pradesh', 0, 1),
(35, 'West Bengal', 'west-bengal', 0, 1),
(36, 'surat', 'surat', 21, 1);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `job_title` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `organization` varchar(200) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `qualification` varchar(200) DEFAULT NULL,
  `total_posts` int(11) DEFAULT NULL,
  `age_limit` varchar(100) DEFAULT NULL,
  `application_fees` varchar(100) DEFAULT NULL,
  `job_description` text DEFAULT NULL,
  `application_process` text DEFAULT NULL,
  `apply_last_date` date DEFAULT NULL,
  `apply_link` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `category_id`, `job_title`, `slug`, `organization`, `state_id`, `district_id`, `qualification`, `total_posts`, `age_limit`, `application_fees`, `job_description`, `application_process`, `apply_last_date`, `apply_link`, `status`, `created_at`) VALUES
(1, 5, 'Junior Developer CS', 'junior-developer-cs', 'Tech Corp', 2, 4, 'B.Tech in CS , BA', 11, '18-34', '400', 'This is a dummy job description to test layout.ok', 'Apply online through the website.ok', '2026-01-04', 'https://www.freejobalert.com/articles/rrb-isolated-category-082025-recruitment-2026-apply-online-for-311-posts-3032988', 1, '2025-12-30 06:05:11'),
(5, 7, 'Junior Software Developer ', 'junior-software-developer-', 'ABC Technologies Pvt Ltd', 15, NULL, 'B.Tech in CS', 4, '18-30', '500', 'Candidate will work on web application development, bug fixing and basic testing tasks.', 'Interested candidates have to apply online through the official website.', '2026-01-04', 'https://example.com/apply', 1, '2026-01-01 04:02:41'),
(6, 8, 'Data Entry Operator', 'data-entry-operator', 'XYZ Services', 0, NULL, 'B.Tech in CS , BA', 12, '18-34', '100', 'Data entry work, maintaining records and basic computer operations.', 'Fill the application form and upload required documents.', '2026-01-24', 'https://example.com/apply', 1, '2026-01-01 04:08:57'),
(7, 21, 'Office Assistant', 'office-assistant', 'Government Office', 21, 36, 'Any Graduate, 12TH, 10TH', 45, '23', '456', 'Office file handling, documentation and assisting senior staff.', 'pply offline by submitting form at office address.', '2026-01-07', 'Not Available', 1, '2026-01-01 04:12:03'),
(8, 9, 'Teacher Vacancy', 'teacher-vacancy', 'Education Department', 18, NULL, 'D.El.Ed', 0, '', '', '', '', '0000-00-00', '', 1, '2026-01-03 04:32:48'),
(9, 10, 'Engineer Civil ', 'engineer-civil-', 'PWD Department', 21, NULL, 'Diploma/B.E', 45, '18-30', '456', 'abc', 'des', '2026-01-14', 'https://example.com/apply', 1, '2026-01-03 04:34:53'),
(10, 5, 'SSC CGL Admit Card', 'ssc-cgl-admit-card', 'Staff Selection Commission', 0, NULL, 'Graduate', 0, 'NA', '0', 'SSC CGL examination admit card download notice.', 'Visit SSC website and download admit card.', '2026-02-05', 'https://example.com/admit', 1, '2026-01-03 04:39:09'),
(11, 8, 'Bank Clerk', 'bank-clerk', 'State Bank of India', 2, 4, 'Graduate', 120, '20-28', '500', 'Handling clerical banking operations and customer service.', 'Apply online through bank portal.', '2026-03-15', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(12, 9, 'Primary Teacher', 'primary-teacher', 'Education Department', 18, NULL, 'D.El.Ed', 320, '18-35', '250', 'Teaching primary level students in government schools.', 'Online registration and document verification.', '2026-03-22', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(13, 10, 'Junior Engineer Civil', 'junior-engineer-civil', 'PWD Department', 21, NULL, 'Diploma/B.E', 90, '18-33', '400', 'Civil project supervision and reporting.', 'Submit application online.', '2026-03-18', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(14, 11, 'Track Maintainer', 'track-maintainer', 'Indian Railways', 0, NULL, '10th Pass', 1500, '18-37', '500', 'Maintenance of railway tracks and safety checks.', 'Apply online via railway recruitment portal.', '2026-03-30', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(15, 12, 'Police Constable', 'police-constable', 'Delhi Police', 20, NULL, '12th Pass', 800, '18-28', '300', 'Law enforcement and public safety duty.', 'Online application and physical test.', '2026-03-25', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(16, 7, 'Data Entry Operator', 'data-entry-operator', 'NIC', 0, NULL, 'Graduate', 210, '18-30', '200', 'Data entry and record maintenance work.', 'Fill online application form.', '2026-03-21', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(17, 8, 'Bank PO', 'bank-po', 'Punjab National Bank', 21, NULL, 'Graduate', 650, '21-30', '750', 'Probationary officer banking duties.', 'Online test followed by interview.', '2026-03-28', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(18, 9, 'Assistant Professor', 'assistant-professor', 'State University', 25, NULL, 'PhD', 55, '25-45', '0', 'Teaching and research responsibilities.', 'Apply through university website.', '2026-04-06', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(19, 10, 'Electrical Engineer', 'electrical-engineer', 'Power Grid Corp', 27, NULL, 'B.E Electrical', 48, '21-35', '500', 'Electrical system monitoring and maintenance.', 'Online application submission.', '2026-03-26', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(20, 11, 'Assistant Loco Pilot', 'assistant-loco-pilot', 'Indian Railways', 0, NULL, 'ITI', 780, '18-30', '500', 'Train driving assistance and safety duties.', 'Apply online.', '2026-04-01', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(21, 12, 'Home Guard', 'home-guard', 'Home Department', 20, NULL, '10th Pass', 350, '18-40', '200', 'Assist police during emergencies.', 'Offline form submission.', '2026-03-12', 'Not Available', 1, '2026-01-03 04:39:09'),
(22, 8, 'Office Assistant', 'office-assistant', 'Cooperative Bank', 28, NULL, '12th Pass', 95, '18-30', '300', 'Office documentation and support tasks.', 'Apply online.', '2026-03-19', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(23, 9, 'TGT Maths', 'tgt-maths', 'Govt School Haryana', 23, NULL, 'B.Ed', 115, '21-35', '0', 'Teaching mathematics to secondary classes.', 'Apply via education portal.', '2026-04-02', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(24, 10, 'Mechanical Engineer', 'mechanical-engineer', 'Steel Authority', 24, NULL, 'B.E Mechanical', 38, '21-35', '600', 'Mechanical maintenance and operations.', 'Online application process.', '2026-03-29', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(25, 7, 'Multi Tasking Staff', 'multi-tasking-staff', 'Central Ministry', 0, NULL, '10th Pass', 620, '18-25', '100', 'General office support work.', 'Apply online only.', '2026-03-31', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(26, 12, 'Forest Guard', 'forest-guard', 'Forest Department', 26, NULL, '12th Pass', 140, '18-30', '250', 'Forest patrolling and protection duties.', 'Apply online.', '2026-03-21', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(27, 8, 'Credit Officer', 'credit-officer', 'Union Bank', 18, NULL, 'Graduate', 85, '21-32', '500', 'Loan processing and customer verification.', 'Online application.', '2026-04-08', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(28, 9, 'Computer Teacher', 'computer-teacher', 'Govt School Assam', 17, NULL, 'BCA', 100, '21-35', '0', 'Teaching computer education.', 'Apply online.', '2026-03-27', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(29, 10, 'Site Engineer', 'site-engineer', 'Urban Infra Dept', 19, NULL, 'Diploma', 65, '20-35', '400', 'Construction site supervision.', 'Apply through official website.', '2026-04-01', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(30, 8, 'Accounts Assistant', 'accounts-assistant', 'National Bank', 21, NULL, 'B.Com', 70, '21-30', '400', 'Handling bank accounting records.', 'Apply online.', '2026-04-05', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(31, 9, 'Lab Assistant', 'lab-assistant', 'Govt College Odisha', 28, NULL, 'B.Sc', 90, '18-35', '0', 'Laboratory maintenance and support.', 'Online application.', '2026-03-24', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(32, 10, 'IT Engineer', 'it-engineer', 'State IT Cell', 16, NULL, 'B.Tech IT', 42, '21-35', '500', 'Government IT infrastructure management.', 'Apply online.', '2026-03-30', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(33, 11, 'Goods Guard', 'goods-guard', 'Indian Railways', 0, NULL, 'Graduate', 520, '18-33', '500', 'Freight train operations.', 'Online application.', '2026-04-03', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(34, 12, 'Sub Inspector', 'sub-inspector', 'State Police', 25, NULL, 'Graduate', 260, '20-30', '600', 'Investigation and law enforcement duties.', 'Online exam and interview.', '2026-03-28', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(35, 7, 'Stenographer', 'stenographer', 'District Court', 0, NULL, '12th Pass', 180, '18-30', '300', 'Typing and shorthand duties.', 'Apply online.', '2026-03-26', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(36, 8, 'Field Officer', 'field-officer', 'Rural Bank', 19, NULL, 'Graduate', 75, '21-32', '450', 'Field surveys and reporting.', 'Apply online.', '2026-04-04', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(37, 9, 'Hindi Teacher', 'hindi-teacher', 'Govt School MP', 27, NULL, 'B.Ed', 130, '21-35', '0', 'Teaching Hindi subject.', 'Apply via portal.', '2026-03-29', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(38, 10, 'Network Engineer', 'network-engineer', 'Govt Data Center', 20, NULL, 'B.Tech', 28, '22-35', '700', 'Network maintenance and security.', 'Online apply.', '2026-04-06', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(39, 11, 'Railway Clerk', 'railway-clerk', 'Indian Railways', 0, NULL, '12th Pass', 410, '18-30', '400', 'Clerical work in railway offices.', 'Apply online.', '2026-03-27', 'https://example.com/apply', 1, '2026-01-03 04:39:09'),
(40, 8, 'Customer Support Executive', 'customer-support-executive', 'National Banking Corp', 21, NULL, 'Graduate', 140, '21-32', '450', 'Handling customer queries and banking support.', 'Apply online through bank website.', '2026-04-10', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(41, 9, 'Science Teacher', 'science-teacher', 'Govt High School Rajasthan', 0, NULL, 'B.Ed Science', 160, '21-35', '0', 'Teaching science subjects to high school students.', 'Online application through education portal.', '2026-04-12', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(42, 10, 'Assistant Engineer Electrical', 'assistant-engineer-electrical', 'State Electricity Board', 27, NULL, 'B.E Electrical', 72, '21-35', '550', 'Electrical grid maintenance and supervision.', 'Apply online only.', '2026-04-08', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(43, 11, 'Railway Ticket Examiner', 'railway-ticket-examiner', 'Indian Railways', 0, NULL, '12th Pass', 390, '18-30', '400', 'Checking passenger tickets and compliance.', 'Online CBT followed by document verification.', '2026-04-15', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(44, 12, 'Traffic Police Constable', 'traffic-police-constable', 'State Traffic Police', 20, NULL, '12th Pass', 280, '18-28', '300', 'Traffic control and road safety duties.', 'Apply online and attend physical test.', '2026-04-05', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(45, 7, 'Junior Assistant', 'junior-assistant', 'District Collector Office', 0, NULL, 'Any Graduate', 110, '18-30', '200', 'Clerical assistance and file management.', 'Online application submission.', '2026-04-09', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(46, 8, 'Loan Processing Officer', 'loan-processing-officer', 'Urban Cooperative Bank', 23, NULL, 'B.Com', 95, '21-34', '500', 'Processing and verification of loan documents.', 'Apply online through bank portal.', '2026-04-14', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(47, 9, 'Physical Education Teacher', 'physical-education-teacher', 'Govt Sports School', 25, NULL, 'B.P.Ed', 60, '21-40', '0', 'Conducting physical training and sports activities.', 'Apply via education department website.', '2026-04-11', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(48, 10, 'GIS Engineer', 'gis-engineer', 'State Planning Department', 19, NULL, 'B.Tech GIS', 26, '22-35', '650', 'Geographic data analysis and mapping.', 'Online application only.', '2026-04-18', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(49, 11, 'Signal Technician', 'signal-technician', 'Indian Railways', 0, NULL, 'ITI Electronics', 310, '18-33', '500', 'Maintenance of railway signaling systems.', 'Apply online.', '2026-04-20', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(50, 12, 'Border Security Guard', 'border-security-guard', 'Border Security Force', 0, NULL, '10th Pass', 1200, '18-27', '100', 'Border surveillance and national security duty.', 'Online registration and physical test.', '2026-04-25', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(51, 7, 'Lower Division Clerk', 'lower-division-clerk', 'State Secretariat', 21, NULL, '12th Pass', 210, '18-30', '300', 'Typing, documentation and clerical work.', 'Apply online through state portal.', '2026-04-13', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(52, 8, 'Audit Assistant', 'audit-assistant', 'Public Sector Bank', 18, NULL, 'B.Com', 80, '21-30', '550', 'Internal audit and compliance support.', 'Online written test and interview.', '2026-04-22', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(53, 9, 'Library Assistant', 'library-assistant', 'Govt Degree College', 28, NULL, 'Graduate', 55, '18-35', '0', 'Library record management and student assistance.', 'Apply online.', '2026-04-07', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(54, 10, 'Automation Engineer', 'automation-engineer', 'Smart City Project', 20, NULL, 'B.Tech', 34, '22-36', '700', 'Automation of urban infrastructure systems.', 'Online application submission.', '2026-04-19', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(55, 11, 'Railway Store Keeper', 'railway-store-keeper', 'Indian Railways', 0, NULL, 'Graduate', 160, '18-33', '450', 'Inventory and material management.', 'Apply online.', '2026-04-16', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(56, 12, 'Civil Defence Volunteer', 'civil-defence-volunteer', 'Civil Defence Dept', 24, NULL, '10th Pass', 500, '18-45', '0', 'Disaster response and emergency assistance.', 'Offline registration at district office.', '2026-04-06', 'Not Available', 1, '2026-01-03 04:41:41'),
(57, 7, 'Office Superintendent', 'office-superintendent', 'Municipal Corporation', 22, NULL, 'Graduate', 45, '25-40', '600', 'Supervising office operations.', 'Apply online.', '2026-04-21', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(58, 8, 'Treasury Assistant', 'treasury-assistant', 'State Treasury Office', 27, NULL, 'B.Com', 65, '21-32', '400', 'Government treasury accounting support.', 'Online application.', '2026-04-23', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(59, 9, 'Music Teacher', 'music-teacher', 'Govt Cultural School', 16, NULL, 'Music Degree', 40, '21-40', '0', 'Teaching music and cultural activities.', 'Apply via cultural department portal.', '2026-04-17', 'https://example.com/apply', 1, '2026-01-03 04:41:41'),
(60, 5, 'UPSC CDS Admit Card', 'upsc-cds-admit-card', 'UPSC', 0, NULL, 'Graduate', 0, 'NA', '0', 'UPSC CDS examination admit card notification.', 'Download admit card from official website.', '2026-02-01', 'https://example.com/admit', 1, '2026-01-03 04:43:12'),
(61, 5, 'IBPS PO Admit Card', 'ibps-po-admit-card', 'IBPS', 0, NULL, 'Graduate', 0, 'NA', '0', 'IBPS PO prelims admit card available.', 'Login and download admit card.', '2026-02-03', 'https://example.com/admit', 1, '2026-01-03 04:43:12'),
(62, 7, 'Lower Division Clerk', 'lower-division-clerk-govt', 'Central Secretariat', 0, NULL, '12th Pass', 350, '18-30', '300', 'Clerical work in central government offices.', 'Apply online via govt portal.', '2026-03-20', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(63, 7, 'Stenographer Grade C', 'stenographer-grade-c', 'Central Ministry', 0, NULL, '12th Pass', 180, '18-30', '400', 'Stenography and office documentation.', 'Online written test and skill test.', '2026-03-22', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(64, 8, 'Probationary Officer', 'probationary-officer', 'Bank of Maharashtra', 2, 4, 'Graduate', 420, '21-30', '850', 'Officer level banking responsibilities.', 'Online exam followed by interview.', '2026-03-25', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(65, 8, 'Bank Cashier', 'bank-cashier', 'Urban Cooperative Bank', 21, NULL, '12th Pass', 130, '18-28', '400', 'Cash handling and customer support.', 'Apply online.', '2026-03-18', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(66, 8, 'Relationship Manager', 'relationship-manager-bank', 'Private Bank Ltd', 20, NULL, 'Graduate', 95, '23-35', '600', 'Customer relationship and sales handling.', 'Online registration.', '2026-03-28', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(67, 9, 'PGT Physics', 'pgt-physics', 'Govt Senior Secondary School', 23, NULL, 'M.Sc B.Ed', 75, '23-40', '0', 'Teaching physics to senior classes.', 'Apply through education department portal.', '2026-04-01', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(68, 9, 'Assistant Teacher Urdu', 'assistant-teacher-urdu', 'Minority School Board', 18, NULL, 'B.Ed Urdu', 60, '21-35', '0', 'Urdu language teaching post.', 'Online application submission.', '2026-03-26', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(69, 9, 'College Librarian', 'college-librarian', 'Govt Degree College', 28, NULL, 'MLib', 40, '21-40', '0', 'Library management and cataloguing.', 'Apply online.', '2026-03-30', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(70, 10, 'Assistant Engineer Mechanical', 'assistant-engineer-mechanical', 'State Transport Dept', 27, NULL, 'B.E Mechanical', 55, '21-35', '550', 'Mechanical system supervision.', 'Apply online through department site.', '2026-03-29', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(71, 10, 'Junior Software Engineer', 'junior-software-engineer-govt', 'State IT Department', 16, NULL, 'B.Tech CS', 48, '21-32', '700', 'Government software development projects.', 'Online application only.', '2026-04-05', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(72, 10, 'Electrical Supervisor', 'electrical-supervisor', 'Power Distribution Company', 25, NULL, 'Diploma Electrical', 65, '20-35', '500', 'Electrical line supervision.', 'Apply online.', '2026-03-24', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(73, 11, 'Commercial Apprentice', 'commercial-apprentice', 'Indian Railways', 0, NULL, 'Graduate', 280, '18-33', '500', 'Commercial operations training role.', 'Online CBT examination.', '2026-04-02', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(74, 11, 'Junior Time Keeper', 'junior-time-keeper', 'Indian Railways', 0, NULL, '12th Pass', 120, '18-30', '400', 'Time keeping and scheduling duties.', 'Apply online.', '2026-03-27', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(75, 12, 'Armed Police Constable', 'armed-police-constable', 'State Armed Police', 21, NULL, '12th Pass', 600, '18-28', '350', 'Armed police security duties.', 'Online application and physical test.', '2026-03-31', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(76, 12, 'Defence Store Keeper', 'defence-store-keeper', 'Defence Ministry', 0, NULL, 'Graduate', 90, '18-30', '450', 'Inventory handling for defence stores.', 'Online written examination.', '2026-04-04', 'https://example.com/apply', 1, '2026-01-03 04:43:12'),
(77, 13, 'Govt Jobs Mobile App Launch', 'govt-jobs-mobile-app', 'Job Portal Team', 0, NULL, 'Any', 0, 'NA', '0', 'Official government jobs mobile app announcement.', 'Download app from play store.', '2026-02-01', 'https://example.com/app', 1, '2026-01-03 04:44:12'),
(78, 14, 'Online Quiz Competition', 'online-quiz-competition', 'Youth Affairs Dept', 0, NULL, 'Any', 0, 'NA', '0', 'National level online quiz game competition.', 'Register and play online.', '2026-02-10', 'https://example.com/game', 1, '2026-01-03 04:44:12'),
(79, 15, 'Scholarship Scheme 2026', 'scholarship-scheme-2026', 'Education Ministry', 0, NULL, '12th Pass', 0, 'NA', '0', 'Government scholarship for meritorious students.', 'Apply online with academic documents.', '2026-03-05', 'https://example.com/scholarship', 1, '2026-01-03 04:44:12'),
(80, 16, 'Village Secretariat Assistant', 'village-secretariat-assistant-ap', 'AP Government', 16, NULL, 'Graduate', 350, '21-35', '250', 'Administrative work at village secretariat level.', 'Apply online through AP portal.', '2026-03-20', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(81, 17, 'Assam Forest Ranger', 'assam-forest-ranger', 'Assam Forest Dept', 17, NULL, 'Graduate', 120, '21-38', '300', 'Forest conservation and monitoring duties.', 'Online application and physical test.', '2026-03-18', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(82, 18, 'Bihar Block Coordinator', 'bihar-block-coordinator', 'Rural Development Dept', 18, NULL, 'Graduate', 210, '21-37', '400', 'Block-level coordination and reporting.', 'Apply online.', '2026-03-22', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(83, 19, 'CG Health Assistant', 'cg-health-assistant', 'Health Department', 19, NULL, '12th Science', 180, '18-35', '200', 'Primary health assistance work.', 'Apply online via health portal.', '2026-03-25', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(84, 20, 'Delhi Municipal Clerk', 'delhi-municipal-clerk', 'Municipal Corporation Delhi', 20, NULL, '12th Pass', 260, '18-30', '350', 'Municipal office clerical work.', 'Online written test.', '2026-03-19', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(85, 21, 'Gujarat Talati', 'gujarat-talati', 'Revenue Department Gujarat', 21, NULL, 'Graduate', 540, '20-35', '300', 'Village revenue administration work.', 'Apply online through OJAS portal.', '2026-03-27', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(86, 22, 'HP Junior Office Assistant', 'hp-junior-office-assistant', 'HP Govt', 22, NULL, '12th Pass', 190, '18-30', '320', 'Office support and typing work.', 'Online application.', '2026-03-21', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(87, 23, 'Haryana Patwari', 'haryana-patwari', 'Land Records Dept', 23, NULL, 'Graduate', 420, '21-35', '400', 'Land record management duties.', 'Apply online via HSSC.', '2026-03-29', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(88, 24, 'Jharkhand Mines Inspector', 'jharkhand-mines-inspector', 'Mining Dept', 24, NULL, 'Diploma Mining', 85, '21-40', '500', 'Inspection of mining operations.', 'Online application.', '2026-04-01', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(89, 25, 'Karnataka Village Accountant', 'karnataka-village-accountant', 'Revenue Dept Karnataka', 25, NULL, 'Graduate', 310, '21-35', '350', 'Village level accounting work.', 'Apply online through state portal.', '2026-03-24', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(90, 26, 'Kerala Health Inspector', 'kerala-health-inspector', 'Health Services Dept', 26, NULL, 'Diploma Health', 140, '20-35', '250', 'Public health inspection duties.', 'Apply online.', '2026-03-26', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(91, 27, 'MP Sub Engineer', 'mp-sub-engineer', 'MP PWD', 27, NULL, 'Diploma Civil', 230, '21-35', '450', 'Civil engineering field duties.', 'Online application.', '2026-03-30', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(92, 28, 'Odisha Gram Rozgar Sevak', 'odisha-gram-rozgar-sevak', 'Panchayati Raj Dept', 28, NULL, '12th Pass', 480, '18-40', '200', 'Rural employment scheme implementation.', 'Apply online.', '2026-03-28', 'https://example.com/apply', 1, '2026-01-03 04:44:12'),
(93, 29, 'Punjab Revenue Clerk', 'punjab-revenue-clerk', 'Punjab Revenue Department', 29, NULL, 'Graduate', 320, '21-35', '400', 'Revenue record maintenance and clerical work.', 'Apply online through Punjab govt portal.', '2026-04-05', 'https://example.com/apply', 0, '2026-01-03 04:54:06'),
(94, 29, 'Punjab Police Constable', 'punjab-police-constable', 'Punjab Police', 29, NULL, '12th Pass', 1200, '18-28', '500', 'Law enforcement and public safety duty.', 'Online form and physical test.', '2026-04-10', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(95, 30, 'Rajasthan Patwari', 'rajasthan-patwari', 'Revenue Dept Rajasthan', 30, NULL, 'Graduate', 900, '21-35', '450', 'Land record and revenue administration.', 'Apply online via RSMSSB.', '2026-04-08', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(96, 30, 'Rajasthan Junior Engineer', 'rajasthan-junior-engineer', 'PWD Rajasthan', 30, NULL, 'Diploma/B.E', 420, '21-40', '600', 'Engineering supervision work.', 'Online application.', '2026-04-12', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(97, 31, 'TN Village Administrative Officer', 'tn-village-administrative-officer', 'Tamil Nadu Govt', 31, NULL, '12th Pass', 780, '21-35', '300', 'Village-level administration duties.', 'Apply online through TNPSC.', '2026-04-06', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(98, 31, 'TN Health Inspector', 'tn-health-inspector', 'Health Dept Tamil Nadu', 31, NULL, 'Diploma Health', 260, '20-35', '250', 'Public health inspection and reporting.', 'Online application process.', '2026-04-14', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(99, 32, 'Telangana Group 4 Clerk', 'telangana-group-4-clerk', 'Telangana Govt', 32, NULL, 'Graduate', 1100, '18-34', '400', 'Group IV clerical services.', 'Apply online through TSPSC.', '2026-04-09', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(100, 32, 'Telangana Staff Nurse', 'telangana-staff-nurse', 'Medical Health Dept', 32, NULL, 'GNM/B.Sc Nursing', 540, '21-40', '300', 'Hospital nursing services.', 'Online registration.', '2026-04-15', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(101, 33, 'UKSSSC Junior Assistant', 'uksssc-junior-assistant', 'Uttarakhand Govt', 33, NULL, '12th Pass', 260, '18-30', '350', 'Office clerical assistance.', 'Apply online.', '2026-04-07', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(102, 33, 'Uttarakhand Forest Guard', 'uttarakhand-forest-guard', 'Forest Dept Uttarakhand', 33, NULL, '12th Pass', 180, '18-28', '300', 'Forest protection and patrolling.', 'Online application and physical test.', '2026-04-11', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(103, 34, 'UP Lekhpal', 'up-lekhpal', 'Revenue Dept UP', 34, NULL, 'Graduate', 1600, '21-35', '450', 'Village revenue record management.', 'Apply online through UPSSSC.', '2026-04-13', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(104, 34, 'UP Police Sub Inspector', 'up-police-sub-inspector', 'UP Police', 34, NULL, 'Graduate', 950, '21-28', '500', 'Investigation and law enforcement.', 'Online exam and physical test.', '2026-04-18', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(105, 35, 'WB Clerk', 'wb-clerk', 'West Bengal Secretariat', 35, NULL, 'Graduate', 420, '21-35', '400', 'Secretariat clerical services.', 'Apply online through WBPSC.', '2026-04-10', 'https://example.com/apply', 1, '2026-01-03 04:54:06'),
(106, 35, 'WB Primary Teacher', 'wb-primary-teacher', 'West Bengal Education Dept', 35, NULL, 'D.El.Ed', 680, '21-40', '0', 'Primary school teaching duties.', 'Online application.', '2026-04-20', 'https://example.com/apply', 1, '2026-01-03 04:54:06');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe`
--

CREATE TABLE `subscribe` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribe`
--

INSERT INTO `subscribe` (`id`, `email`, `whatsapp`, `created_at`) VALUES
(1, 'anal@gmail.com', '7543456543', '2026-01-01 08:51:10'),
(2, 'shailesh@gmail.com', '8745676545', '2026-01-01 08:53:06'),
(4, 'esha@gmail.com', '7543456543', '2026-01-01 08:59:11'),
(5, 'ramesh@gmail.com', '7654321234', '2026-01-01 08:59:33'),
(6, 'vikas@gmail.com', '7865565434', '2026-01-01 10:01:03'),
(7, 'radha@gmail.com', '8976545654', '2026-01-01 10:01:19'),
(8, 'ravi@gmail.com', '7656544565', '2026-01-01 10:01:36'),
(9, 'rutu@gmail.com', '9878678767', '2026-01-01 11:41:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

--
-- AUTO_INCREMENT for table `subscribe`
--
ALTER TABLE `subscribe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
