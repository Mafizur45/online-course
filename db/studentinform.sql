-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 20, 2026 at 06:49 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `studentinform`
--

-- --------------------------------------------------------

--
-- Table structure for table `advising`
--

CREATE TABLE `advising` (
  `id` int NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coursetb`
--

CREATE TABLE `coursetb` (
  `sl` int NOT NULL,
  `course_code` varchar(9) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `credit_hrs` float NOT NULL,
  `course_group` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `coursetb`
--

INSERT INTO `coursetb` (`sl`, `course_code`, `course_name`, `credit_hrs`, `course_group`) VALUES
(1, 'CSE 601', 'Structured Programming Language', 0, ''),
(2, 'CSE 602', 'Object Oriented Programming', 0, ''),
(3, 'CSE 603', 'Discrete Mathematics', 0, ''),
(4, 'CSE 604', 'Data Structures and Algorithms', 0, ''),
(5, 'CSE 605', 'Digital Logic Design', 0, ''),
(6, 'CSE 606', 'Operating Systems', 0, ''),
(7, 'CSE 607', 'Data Communication', 0, ''),
(8, 'CSE 608', 'Numerical Methods', 0, ''),
(9, 'CSE 609', 'Signals and Systems', 0, ''),
(10, 'CSE 610', 'Computer Graphics', 0, ''),
(11, 'CSE 611', 'System Design and Software Engineering', 0, ''),
(12, 'CSE 612', 'Database Systems', 0, ''),
(13, 'CSE 613', 'Simulation and Modeling', 0, ''),
(14, 'CSE 651', 'Computer Architecture', 3, '101'),
(15, 'CSE 652', 'Object Oriented Software Development', 3, '101'),
(16, 'CSE 653', 'Advanced DBMS', 3, ''),
(17, 'CSE 654', 'E-Business', 3, ''),
(18, 'CSE 655', 'Web Design and Programming', 3, '103'),
(19, 'CSE 656', 'Artificial Intelligence and Expert Systems', 3, ''),
(20, 'CSE 657', 'Parallel Systems', 3, ''),
(21, 'CSE 658', 'Mobile and Wireless Communication', 3, '101'),
(22, 'CSE 659', 'Network Management', 3, ''),
(23, 'CSE 660', 'Software Project Management & Quality Assurance', 3, ''),
(24, 'CSE 661', 'Computer and Communication Networks', 3, ''),
(25, 'CSE 662', 'Digital Signal Processing', 3, ''),
(26, 'CSE 663', 'Digital Image Processing', 3, ''),
(27, 'CSE 664', 'Computer Vision', 3, ''),
(28, 'CSE 665', 'Medical Imaging', 3, ''),
(29, 'CSE 666', 'Data Mining', 3, ''),
(30, 'CSE 667', 'Industrial Automation Systems', 3, ''),
(31, 'CSE 668', 'Health Informatics', 3, ''),
(32, 'CSE 669', 'Management Information System', 3, ''),
(33, 'CSE 670', 'Software Testing', 3, ''),
(34, 'CSE 671', 'Computer Ethics and Cyber Law', 3, ''),
(35, 'CSE 672', 'Neuroinformatics', 3, ''),
(36, 'CSE 673', 'Internet Engineering and IP technology', 3, ''),
(37, 'CSE 674', 'Switching and Routing Technology', 3, ''),
(38, 'CSE 675', 'Network Security', 3, ''),
(39, 'CSE 676', 'Distributed Computing System', 3, ''),
(40, 'CSE 677', 'Neural Network', 3, ''),
(41, 'CSE 678', 'Embedded System Engineering', 3, ''),
(42, 'CSE 679', 'Parallel Processing', 3, ''),
(43, 'CSE 680', 'Advanced Processor Architecture', 3, ''),
(44, 'CSE 681', 'Bio-Informatics', 3, ''),
(45, 'CSE 682', 'Information Theory and Coding System', 3, ''),
(46, 'CSE 683', 'Adaptive Signal Processing', 3, ''),
(47, 'CSE 684', 'Telecommunication Network Planning & Optimization', 3, ''),
(48, 'CSE 685', 'Telehealth', 3, ''),
(49, 'CSE 600', 'Research Project', 3, ''),
(52, 'CSE 690', 'Computer Fundamental', 3, '2');

-- --------------------------------------------------------

--
-- Table structure for table `duplicate`
--

CREATE TABLE `duplicate` (
  `sl` int NOT NULL,
  `id_student` int(10) UNSIGNED ZEROFILL NOT NULL,
  `course_code` varchar(7) NOT NULL,
  `sem` varchar(15) NOT NULL,
  `sec` varchar(10) NOT NULL,
  `retake` int NOT NULL,
  `program` varchar(20) NOT NULL,
  `section` varchar(8) NOT NULL,
  `track_id` varchar(10) NOT NULL,
  `date` varchar(12) NOT NULL,
  `val` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `m01t_student_weaver_list`
--

CREATE TABLE `m01t_student_weaver_list` (
  `Fld1` int NOT NULL,
  `Fld2` int NOT NULL,
  `Fld3` date NOT NULL,
  `Fld4` date NOT NULL,
  `Fld5` varchar(80) NOT NULL,
  `Fld6` varchar(80) NOT NULL,
  `Fld7` varchar(80) NOT NULL,
  `Fld8` varchar(80) NOT NULL,
  `Fld9` int NOT NULL,
  `Fld10` int NOT NULL,
  `utidc` int NOT NULL,
  `utidm` int NOT NULL,
  `sl` int NOT NULL,
  `student_name` varchar(25) NOT NULL,
  `student_sex` varchar(6) NOT NULL,
  `student_program` varchar(10) NOT NULL,
  `student_id` varchar(10) NOT NULL,
  `date_of_admission` varchar(15) NOT NULL,
  `section` varchar(8) NOT NULL,
  `student_weaver` varchar(20) NOT NULL,
  `semester` varchar(15) NOT NULL,
  `per_credit` varchar(6) NOT NULL,
  `reg_fee` varchar(7) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m01t_student_weaver_list`
--

INSERT INTO `m01t_student_weaver_list` (`Fld1`, `Fld2`, `Fld3`, `Fld4`, `Fld5`, `Fld6`, `Fld7`, `Fld8`, `Fld9`, `Fld10`, `utidc`, `utidm`, `sl`, `student_name`, `student_sex`, `student_program`, `student_id`, `date_of_admission`, `section`, `student_weaver`, `semester`, `per_credit`, `reg_fee`) VALUES
(0, 0, '0000-00-00', '0000-00-00', '0', '0', '0', '0', 0, 0, 0, 0, 1, 'Md. Foyzar Ali', 'M', 'CSE', '223410002', '07/05/2024', 'Day', '40%', 'Spring-2024', '1800', '16500'),
(0, 0, '0000-00-00', '0000-00-00', '0', '0', '0', '0', 0, 0, 0, 0, 2, 'Asha', 'M', 'CSE', '223410001', '07/05/2024', 'Day', '50%', 'Spring-2024', '1800', '16500'),
(0, 0, '0000-00-00', '0000-00-00', '0', '0', '0', '0', 0, 0, 0, 0, 3, 'Mafijur Rahman', 'M', 'CSE', '223410003', '07/05/2024', 'Day', '50%', 'Spring-2024', '1800', '22500');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_admininfo`
--

CREATE TABLE `m07t_admininfo` (
  `username` varchar(55) NOT NULL,
  `password` varchar(55) NOT NULL,
  `program` varchar(55) NOT NULL,
  `program_code` varchar(3) NOT NULL,
  `email` varchar(50) NOT NULL,
  `rule` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_admininfo`
--

INSERT INTO `m07t_admininfo` (`username`, `password`, `program`, `program_code`, `email`, `rule`) VALUES
('admin', 'admin', 'super', '1', 'admin@easternuni.edu.bd', 1),
('foyzar', 'foyzar', 'CSE', '03', 'foyzar@easternuni.edu.bd', 0);

-- --------------------------------------------------------

--
-- Table structure for table `m07t_com_course`
--

CREATE TABLE `m07t_com_course` (
  `sl` int NOT NULL,
  `id_student` varchar(10) NOT NULL,
  `course_code` varchar(10) NOT NULL,
  `grade` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_com_course`
--

INSERT INTO `m07t_com_course` (`sl`, `id_student`, `course_code`, `grade`) VALUES
(1, '223410002', 'CSE 655', 'A+'),
(2, '223410002', 'CSE 612', 'P'),
(3, '223410002', 'CSE 675', 'A+'),
(4, '223410002', 'CSE 681', 'A-'),
(5, '223410002', 'CSE 652', 'A'),
(6, '223410002', 'CSE 604', 'P');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_course`
--

CREATE TABLE `m07t_course` (
  `sl` int NOT NULL,
  `course_code` varchar(10) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `pre_req` varchar(10) NOT NULL DEFAULT 'n/a',
  `credit_hrs` float NOT NULL,
  `program` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_course`
--

INSERT INTO `m07t_course` (`sl`, `course_code`, `course_name`, `pre_req`, `credit_hrs`, `program`) VALUES
(2, 'CSE 602', 'Object Oriented Programming', 'n/a', 0, 'CSE'),
(1, 'CSE 601', 'Structured Programming Language', 'n/a', 0, 'CSE'),
(3, 'CSE 603', 'Discrete Mathematics', 'n/a', 0, 'CSE'),
(4, 'CSE 604', 'Data Structures and Algorithms', 'n/a', 0, 'CSE'),
(5, 'CSE 605', 'Digital Logic Design', 'n/a', 0, 'CSE'),
(6, 'CSE 606', 'Operating Systems', 'n/a', 0, 'CSE'),
(7, 'CSE 607', 'Data Communication', 'n/a', 0, 'CSE'),
(8, 'CSE 608', 'Numerical Methods', 'n/a', 0, 'CSE'),
(9, 'CSE 609', 'Signals and Systems', 'n/a', 0, 'CSE'),
(10, 'CSE 610', 'Computer Graphics', 'n/a', 0, 'CSE'),
(11, 'CSE 611', 'System Design and Software Engineering', 'n/a', 0, 'CSE'),
(12, 'CSE 612', 'Database Systems', 'n/a', 0, 'CSE'),
(13, 'CSE 613', 'Simulation and Modeling', 'n/a', 0, 'CSE'),
(14, 'CSE 651', 'Computer Architecture', 'n/a', 3, 'CSE'),
(15, 'CSE 652', 'Software Design And Development', 'n/a', 3, 'CSE'),
(16, 'CSE 653', 'Advanced DBMS', 'n/a', 3, 'CSE'),
(17, 'CSE 654', 'E-Business', 'n/a', 3, 'CSE'),
(18, 'CSE 655', 'Web Design and Programming', 'n/a', 3, 'CSE'),
(19, 'CSE 656', 'Artificial Intelligence and Expert Systems', 'n/a', 3, 'CSE'),
(20, 'CSE 657', 'Parallel Systems', 'n/a', 3, 'CSE'),
(21, 'CSE 658', 'Mobile and Wireless Communication', 'n/a', 3, 'CSE'),
(22, 'CSE 659', 'Network Management', 'n/a', 3, 'CSE'),
(23, 'CSE 660', 'Software Project Management & Quality Assurance', 'n/a', 3, 'CSE'),
(24, 'CSE 661', 'Computer and Communication Networks', 'n/a', 3, 'CSE'),
(25, 'CSE 662', 'Digital Signal Processing', 'n/a', 3, 'CSE'),
(26, 'CSE 663', 'Digital Image Processing', 'n/a', 3, 'CSE'),
(27, 'CSE 664', 'Computer Vision', 'n/a', 3, 'CSE'),
(28, 'CSE 665', 'Medical Imaging', 'n/a', 3, 'CSE'),
(29, 'CSE 666', 'Data Mining', 'n/a', 3, 'CSE'),
(30, 'CSE 667', 'Industrial Automation Systems', 'n/a', 3, 'CSE'),
(31, 'CSE 668', 'Health Informatics', 'n/a', 3, 'CSE'),
(32, 'CSE 669', 'Management Information System', 'n/a', 3, 'CSE'),
(33, 'CSE 670', 'Software Testing', 'n/a', 3, 'CSE'),
(34, 'CSE 671', 'Computer Ethics and Cyber Law', 'n/a', 3, 'CSE'),
(35, 'CSE 672', 'Neuroinformatics', 'n/a', 3, 'CSE'),
(36, 'CSE 673', 'Internet Engineering and IP technology', 'n/a', 3, 'CSE'),
(37, 'CSE 674', 'Switching and Routing Technology', 'n/a', 3, 'CSE'),
(38, 'CSE 675', 'Network Security', 'n/a', 3, 'CSE'),
(39, 'CSE 676', 'Distributed Computing System', 'n/a', 3, 'CSE'),
(40, 'CSE 677', 'Neural Network', 'n/a', 3, 'CSE'),
(41, 'CSE 678', 'Embedded System Engineering', 'n/a', 3, 'CSE'),
(42, 'CSE 679', 'Parallel Processing', 'n/a', 3, 'CSE'),
(43, 'CSE 680', 'Advanced Processor Architecture', 'n/a', 3, 'CSE'),
(44, 'CSE 681', 'Bio-Informatics', 'n/a', 3, 'CSE'),
(45, 'CSE 682', 'Information Theory and Coding System', 'n/a', 3, 'CSE'),
(46, 'CSE 683', 'Adaptive Signal Processing', 'n/a', 3, 'CSE'),
(47, 'CSE 684', 'Telecommunication Network Planning & Optimization', 'n/a', 3, 'CSE'),
(48, 'CSE 685', 'Telehealth', 'n/a', 3, 'CSE'),
(49, 'CSE 600', 'Research Project', 'n/a', 3, 'CSE');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_courseoffering`
--

CREATE TABLE `m07t_courseoffering` (
  `sl` int NOT NULL,
  `id_student` varchar(10) NOT NULL,
  `course_code` varchar(10) NOT NULL,
  `sem` varchar(15) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `sec` varchar(10) NOT NULL,
  `retake` int NOT NULL,
  `program` varchar(20) NOT NULL,
  `section` varchar(8) NOT NULL,
  `track_id` varchar(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `date` varchar(26) NOT NULL,
  `status` int NOT NULL COMMENT '1=del,0=not deleted',
  `val` varchar(30) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT '0' COMMENT '1=del,'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_courseoffering`
--

INSERT INTO `m07t_courseoffering` (`sl`, `id_student`, `course_code`, `sem`, `sec`, `retake`, `program`, `section`, `track_id`, `date`, `status`, `val`) VALUES
(14, '223410001', 'CSE 663', 'Summer-2026', 'DAY', 0, 'CSE', 'E', '', '2026-06-13 05:34:45', 1, ''),
(13, '223410001', 'CSE 658', 'Summer-2026', 'DAY', 0, 'CSE', 'E', '', '2026-06-13 05:34:34', 1, ''),
(7, '223410002', 'CSE 677', 'Summer-2026', 'DAY', 0, 'CSE', 'E', '', '07-05-2026', 1, ''),
(8, '223410002', 'CSE 663', 'Summer-2026', 'DAY', 0, 'CSE', 'E', '', '07-05-2026', 1, ''),
(20, '223410003', 'CSE 663', 'Summer-2026', '', 0, 'CSE', 'E', '', '2026-06-19 19:15:19', 1, '0'),
(21, '263410001', 'CSE 685', 'Summer-2026', '', 0, 'CSE', 'E', '', '2026-06-20 03:05:23', 1, '0');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_courseoffering_del`
--

CREATE TABLE `m07t_courseoffering_del` (
  `sl` int NOT NULL,
  `id_student` varchar(10) NOT NULL,
  `course_code` varchar(9) NOT NULL,
  `sem` varchar(15) NOT NULL,
  `sec` varchar(10) NOT NULL,
  `retake` int NOT NULL,
  `program` varchar(20) NOT NULL,
  `section` varchar(8) NOT NULL,
  `track_id` varchar(10) NOT NULL,
  `date` varchar(12) NOT NULL,
  `del_id` varchar(10) NOT NULL,
  `del_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` int NOT NULL COMMENT '1=delete by student,2=delete by admin'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_courseoffering_del`
--

INSERT INTO `m07t_courseoffering_del` (`sl`, `id_student`, `course_code`, `sem`, `sec`, `retake`, `program`, `section`, `track_id`, `date`, `del_id`, `del_date`, `status`) VALUES
(1, '223410002', 'CSE 658', 'Summer-2024', 'DAY', 1, 'CSE', 'A', '', '2024-05-07 0', '22410002', '2024-05-06 22:35:08', 1),
(2, '223410002', 'CSE 669', 'Summer-2024', 'DAY', 0, 'program', 'C', '', '2024-05-20 1', '223410002', '2024-05-20 15:30:27', 1),
(3, '223410002', 'CSE 675', 'Summer-2024', 'DAY', 0, 'program', 'A', '', '2026-05-06 1', '223410002', '2026-05-06 17:07:07', 1),
(4, '223410002', 'CSE 658', 'Summer-2026', '', 0, 'CSE', 'E', '', '2026-05-11 1', '223410002', '2026-05-11 16:04:52', 1),
(5, '223410002', 'CSE 658', 'Summer-2026', '', 0, 'CSE', 'E', '', '2026-05-11 1', '223410002', '2026-05-11 16:15:49', 1),
(6, '223410002', 'CSE 658', 'Summer-2026', '', 0, 'CSE', 'E', '', '2026-05-11 1', '223410002', '2026-05-11 16:19:40', 1);

-- --------------------------------------------------------

--
-- Table structure for table `m07t_limit`
--

CREATE TABLE `m07t_limit` (
  `sl` int NOT NULL,
  `course_code` varchar(100) NOT NULL,
  `seat` int NOT NULL,
  `program` varchar(20) NOT NULL,
  `sec` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_limit`
--

INSERT INTO `m07t_limit` (`sl`, `course_code`, `seat`, `program`, `sec`) VALUES
(1, 'CSE 669', 50, 'CSE', 'E'),
(2, 'CSE 602', 50, 'CSE', 'E'),
(3, 'CSE 603', 50, 'CSE', 'E'),
(4, 'CSE 604', 50, 'CSE', 'E'),
(5, 'CSE 605', 50, 'CSE', 'E'),
(6, 'CSE 606', 50, 'CSE', 'E'),
(7, 'CSE 607', 50, 'CSE', 'E'),
(8, 'CSE 608', 50, 'CSE', 'E'),
(9, 'CSE 609', 50, 'CSE', 'E'),
(10, 'CSE 610', 50, 'CSE', 'E'),
(11, 'CSE 611', 50, 'CSE', 'E'),
(12, 'CSE 612', 50, 'CSE', 'E'),
(13, 'CSE 613', 50, 'CSE', 'E'),
(14, 'CSE 651', 50, 'CSE', 'E'),
(15, 'CSE 652', 50, 'CSE', 'E'),
(16, 'CSE 653', 50, 'CSE', 'E'),
(17, 'CSE 654', 50, 'CSE', 'E'),
(18, 'CSE 655', 50, 'CSE', 'E'),
(19, 'CSE 656', 50, 'CSE', 'E'),
(20, 'CSE 657', 50, 'CSE', 'E'),
(21, 'CSE 658', 50, 'CSE', 'E'),
(22, 'CSE 659', 50, 'CSE', 'E'),
(23, 'CSE 660', 50, 'CSE', 'E'),
(24, 'CSE 661', 50, 'CSE', 'E'),
(25, 'CSE 662', 50, 'CSE', 'E'),
(26, 'CSE 663', 50, 'CSE', 'E'),
(27, 'CSE 664', 50, 'CSE', 'E'),
(28, 'CSE 665', 50, 'CSE', 'E'),
(29, 'CSE 666', 50, 'CSE', 'E'),
(30, 'CSE 667', 50, 'CSE', 'E'),
(31, 'CSE 668', 50, 'CSE', 'E'),
(32, 'CSE 669', 50, 'CSE', 'E'),
(33, 'CSE 670', 50, 'CSE', 'E'),
(34, 'CSE 671', 50, 'CSE', 'E'),
(35, 'CSE 672', 50, 'CSE', 'E'),
(36, 'CSE 673', 50, 'CSE', 'E'),
(37, 'CSE 674', 50, 'CSE', 'E'),
(38, 'CSE 675', 50, 'CSE', 'E'),
(39, 'CSE 676', 50, 'CSE', 'E'),
(40, 'CSE 677', 50, 'CSE', 'E'),
(41, 'CSE 678', 50, 'CSE', 'E'),
(42, 'CSE 679', 50, 'CSE', 'E'),
(43, 'CSE 680', 50, 'CSE', 'E'),
(44, 'CSE 681', 50, 'CSE', 'E'),
(45, 'CSE 682', 50, 'CSE', 'E'),
(46, 'CSE 683', 50, 'CSE', 'E'),
(47, 'CSE 684', 50, 'CSE', 'E'),
(48, 'CSE 685', 50, 'CSE', 'E'),
(49, 'CSE 600', 50, 'CSE', 'E');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_result`
--

CREATE TABLE `m07t_result` (
  `sl` int NOT NULL,
  `id_student` varchar(10) NOT NULL,
  `cgpa` varchar(6) NOT NULL,
  `status` varchar(12) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_result`
--

INSERT INTO `m07t_result` (`sl`, `id_student`, `cgpa`, `status`) VALUES
(1, '223410002', '3.98', 'Excellent'),
(2, '223410003', '2.5', 'Dismiss'),
(3, '223410001', '3.95', 'Excellent');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_studentinfo`
--

CREATE TABLE `m07t_studentinfo` (
  `sl` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `id_student` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `program` varchar(6) NOT NULL,
  `section` varchar(10) NOT NULL,
  `username` varchar(10) NOT NULL,
  `password` varchar(15) NOT NULL,
  `cell` varchar(14) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_studentinfo`
--

INSERT INTO `m07t_studentinfo` (`sl`, `name`, `id_student`, `email`, `program`, `section`, `username`, `password`, `cell`) VALUES
(1, 'Md. Foyzar Ali', '223410002', 'foyzar@easternuni.edu.bd', 'CSE', 'DAY', '223410002', '223410002', '01719469551'),
(2, 'Asha', '223410001', 'asha@easternuni.edu.bd', 'CSE', 'DAY', '223410001', '223410001', ''),
(3, 'MD MAFIZUR RAHMAN', '223410003', 'mafijur@easternuni.edu.bd', 'CSE', 'DAY', '223410003', '223410003', '01710000000'),
(5, 'karim', '223410004', 'mafizur1358@gmail.com', 'CSE', 'EVE', '223410004', '123456', '01798931448'),
(6, 'Farah Ulfat', '263410001', 'abc@gmail.com', 'CSE', 'DAY', '263410001', '263410001', '01798931111'),
(7, 'Faria Afreen Tori', '263410002', 'afreen@gmail.com', 'CSE', 'DAY', '263410002', '263410002', '01798931222');

-- --------------------------------------------------------

--
-- Table structure for table `m07t_student_stat`
--

CREATE TABLE `m07t_student_stat` (
  `sl` int NOT NULL,
  `id_student` varchar(20) NOT NULL,
  `status` varchar(1) NOT NULL COMMENT '0=contact_dept,1=by_default, 2= final_submit, 3=review_from_teacher , 4= accept_teacher'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m07t_student_stat`
--

INSERT INTO `m07t_student_stat` (`sl`, `id_student`, `status`) VALUES
(1, '223410002', '2'),
(2, '223410003', '1'),
(3, '223410001', '4'),
(5, '223410004', '3'),
(6, '263410001', '4'),
(7, '263410002', '1');

-- --------------------------------------------------------

--
-- Table structure for table `seat_information`
--

CREATE TABLE `seat_information` (
  `Course Code` varchar(10) NOT NULL,
  `Day/Eve/MBA` varchar(10) NOT NULL,
  `section` varchar(8) NOT NULL,
  `Number of Student` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `seat_information`
--

INSERT INTO `seat_information` (`Course Code`, `Day/Eve/MBA`, `section`, `Number of Student`) VALUES
('CSE 677', 'DAY', 'E', 40),
('CSE 658', 'DAY', 'E', 40),
('CSE 663', 'DAY', 'E', 40);

-- --------------------------------------------------------

--
-- Table structure for table `taken_course`
--

CREATE TABLE `taken_course` (
  `id` int NOT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `taken_course`
--

INSERT INTO `taken_course` (`id`, `student_id`, `course_id`, `created_at`) VALUES
(1, '223410002', 3, '2026-06-14 08:13:01'),
(2, '223410002', 4, '2026-06-14 08:17:31'),
(3, '223410002', 1, '2026-06-14 08:18:22'),
(4, '223410003', 4, '2026-06-14 08:41:47'),
(5, '223410002', 6, '2026-06-14 08:47:10'),
(6, '223410002', 7, '2026-06-14 09:10:31'),
(7, '223410002', 9, '2026-06-15 04:59:51'),
(8, '223410002', 10, '2026-06-15 16:01:39');

-- --------------------------------------------------------

--
-- Table structure for table `tb_class_routine`
--

CREATE TABLE `tb_class_routine` (
  `sl` int NOT NULL,
  `groupx` varchar(5) NOT NULL,
  `day` varchar(10) NOT NULL,
  `time` varchar(25) NOT NULL,
  `room` varchar(7) NOT NULL,
  `course` varchar(10) NOT NULL,
  `section` varchar(8) NOT NULL,
  `sit` varchar(8) NOT NULL,
  `sec` varchar(15) NOT NULL,
  `dept` varchar(200) NOT NULL,
  `track` varchar(20) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_class_routine`
--

INSERT INTO `tb_class_routine` (`sl`, `groupx`, `day`, `time`, `room`, `course`, `section`, `sit`, `sec`, `dept`, `track`) VALUES
(1, '101', 'Friday', '09:00am 11:00am', '416', 'CSE 658', 'E', '40', 'DAY', 'CSE', ''),
(2, '101', 'Friday', '09:00am 11:00am', '', 'CSE 667', 'E', '40', 'DAY', 'CSE', ''),
(3, '101', 'Friday', '09:00am 11:00am', '', 'CSE 651', 'E', '40', 'DAY', 'CSE', ''),
(4, '101', 'Friday', '09:00am 11:00am', '', 'CSE 675', 'E', '40', 'DAY', 'CSE', ''),
(5, '101', 'Friday', '09:00am 11:00am', '', 'CSE 652', 'E', '40', 'DAY', 'CSE', ''),
(6, '102', 'Friday', '11:15am 01:15pm', '', 'CSE 653', 'E', '40', 'DAY', 'CSE', ''),
(8, '102', 'Friday', '11:15am 01:15pm', '415', 'CSE 663', 'E', '40', 'DAY', 'CSE', ''),
(9, '102', 'Friday', '11:15am 01:15pm', '', 'CSE 614', 'E', '40', 'DAY', 'CSE', ''),
(10, '102', 'Friday', '11:15am 01:15pm', '', 'CSE 670', 'E', '40', 'DAY', 'CSE', ''),
(11, '102', 'Friday', '11:15am 01:15pm', '', 'CSE 615', 'E', '40', 'DAY', 'CSE', ''),
(12, '103', 'Friday', '03:00pm 05:00pm', '', 'CSE 676', 'E', '40', 'DAY', 'CSE', ''),
(13, '103', 'Friday', '03:00pm 05:00pm', '', 'CSE 674', 'E', '40', 'DAY', 'CSE', ''),
(14, '103', 'Friday', '03:00pm 05:00pm', '', 'CSE 655', 'E', '40', 'DAY', 'CSE', ''),
(15, '103', 'Friday', '03:00pm 05:00pm', '', 'CSE 669', 'E', '40', 'DAY', 'CSE', ''),
(16, '103', 'Friday', '03:00pm 05:00pm', '', 'CSE 680', 'E', '40', 'DAY', 'CSE', ''),
(17, '103', 'Friday', '03:00pm 05:00pm', '', 'CSE 611', 'E', '40', 'DAY', 'CSE', ''),
(18, '104', 'Friday', '05:15pm 07:15pm', '', 'CSE 677', 'E', '40', 'DAY', 'CSE', ''),
(19, '104', 'Friday', '05:15pm 07:15pm', '', 'CSE 678', 'E', '40', 'DAY', 'CSE', ''),
(20, '104', 'Friday', '05:15pm 07:15pm', '', 'CSE 654', 'E', '40', 'DAY', 'CSE', ''),
(21, '104', 'Friday', '05:15pm 07:15pm', '', 'CSE 604', 'E', '40', 'DAY', 'CSE', ''),
(22, '102', 'Friday', '11:15am - 01:15pm', '408', 'CSE 603', 'A', '30', 'EVE', 'CSE', NULL),
(23, '102', 'Friday', '11:15am - 01:15pm', '408', 'CSE 661', 'E', '30', 'DAY', 'CSE', NULL),
(24, '101', 'Friday', '09:00am - 11:00am', '409', 'CSE 601', 'E', '20', 'EVE', 'CSE', NULL),
(26, '101', 'Friday', '09:00am - 11:00am', '305', 'CSE 602', 'E', '30', 'DAY', 'CSE', NULL),
(27, '101', 'Friday', '09:00am - 11:00am', '417', 'CSE 685', 'E', '50', 'DAY', 'CSE', NULL),
(28, '102', 'Friday', '11:15am - 01:15pm', '503', 'CSE 612', 'E', '50', 'DAY', 'CSE', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tb_course`
--

CREATE TABLE `tb_course` (
  `id` int NOT NULL,
  `course` varchar(255) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `teacher` varchar(50) NOT NULL,
  `section` varchar(255) NOT NULL,
  `year` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_course`
--

INSERT INTO `tb_course` (`id`, `course`, `course_name`, `semester`, `teacher`, `section`, `year`) VALUES
(1, 'CSE 601', 'Structured Programming Language', 'Spring', 'Rahim', 'A', 2024),
(4, 'CSE 604', 'Data Structures and Algorithms', 'Summer', 'Farhan', 'B', 2026),
(5, 'CSE 602', 'Object Oriented Programming', 'Spring', 'Rahim', 'B', 2027),
(7, 'CSE 610', 'Computer Graphics', 'Summer', 'Rakib uddin', 'A', 2028),
(9, 'CSE 1111', 'Computer Fundamental', 'Spring', 'Khalek', 'A', 2025),
(10, 'CSE 608', 'Numerical Methods', 'Summer', 'Samsur Rahman', 'C', 2026),
(11, 'CSE 609', 'Signals and Systems', 'Fall', 'Jamal', 'B', 2026);

-- --------------------------------------------------------

--
-- Table structure for table `tb_course_offer_credit_limit`
--

CREATE TABLE `tb_course_offer_credit_limit` (
  `sl` int NOT NULL,
  `dept` varchar(10) NOT NULL,
  `status_result` varchar(20) NOT NULL,
  `limit_credit` varchar(6) NOT NULL,
  `only_d_f` int NOT NULL DEFAULT '0',
  `remark` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_course_offer_credit_limit`
--

INSERT INTO `tb_course_offer_credit_limit` (`sl`, `dept`, `status_result`, `limit_credit`, `only_d_f`, `remark`) VALUES
(1, 'CSE', 'Good', '12', 0, 'You can Take Any course But MAX 12 Credits '),
(2, 'CSE', 'Dismiss', '6', 1, 'You can Take MAX 6 Credits (Only D and F graded courses)'),
(3, 'CSE', 'Probation', '9', 1, 'You can Take MAX 9 Credits (Only D and F graded courses)'),
(4, 'CSE', 'Suspension', '9', 1, 'You can Take MAX 9 Credits (Only D and F graded courses)'),
(5, 'CSE', 'Excellent', '12', 0, 'You can Take Any course But MAX 12 Credits');

-- --------------------------------------------------------

--
-- Table structure for table `tb_department`
--

CREATE TABLE `tb_department` (
  `sl` int NOT NULL,
  `dept` varchar(10) NOT NULL,
  `dept_full_name` varchar(40) NOT NULL,
  `sort_code` varchar(4) NOT NULL,
  `offer_configure_status` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_department`
--

INSERT INTO `tb_department` (`sl`, `dept`, `dept_full_name`, `sort_code`, `offer_configure_status`) VALUES
(1, 'CSE', '', '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tb_dept_semester_offer`
--

CREATE TABLE `tb_dept_semester_offer` (
  `sl` int NOT NULL,
  `program` varchar(10) NOT NULL,
  `id_student` varchar(20) NOT NULL,
  `course` varchar(10) NOT NULL,
  `sec` varchar(6) NOT NULL,
  `section` varchar(6) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `datetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `course_name` varchar(255) NOT NULL,
  `teacher` varchar(255) NOT NULL,
  `semester` varchar(255) NOT NULL,
  `year` int NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_dept_semester_offer`
--

INSERT INTO `tb_dept_semester_offer` (`sl`, `program`, `id_student`, `course`, `sec`, `section`, `user_id`, `datetime`, `course_name`, `teacher`, `semester`, `year`) VALUES
(1, '1', '2234', 'CSE 658', 'DAY', 'E', 'foyzar', '2026-05-09 04:20:40', 'Mobile and Wireless Communication', 'Mr. Ali', 'Fall', 2026),
(2, '1', '2234', 'CSE 663', 'DAY', 'E', 'foyzar', '2026-05-09 04:20:40', 'Digital Image Processing', 'Ms. Akter', 'Fall', 2026),
(62, '', '25221', 'CSE 601', 'EVE', 'A', 'admin', '2026-06-16 09:20:12', 'Structured Programming Language', 'Rakib rahman', 'Summer', 2026),
(64, '1', '25221', 'CSE 603', 'EVE', 'A', 'admin', '2026-06-16 09:33:20', 'Discrete Mathematics', 'Ashik', 'Summer', 2026),
(65, '1', '25221', 'CSE 605', 'DAY', 'A', 'admin', '2026-06-16 09:55:38', 'Digital Logic Design', 'Rakib rahman', 'Summer', 2026),
(69, '1', '2234', 'CSE 661', 'DAY', 'E', 'admin', '2026-06-16 17:49:33', 'Computer and Communication Networks', 'Khalek rahman', 'Summer', 2026),
(68, '1', '25221', 'CSE 602', 'EVE', 'A', 'admin', '2026-06-16 16:40:15', 'Object Oriented Programming', 'Ashik', 'Summer', 2026),
(73, '1', '22344', 'CSE 602', 'EVE', 'E', 'admin', '2026-06-18 19:33:30', 'Discrete Mathematics', 'Dr. Rahman', 'Summer', 2027),
(72, '1', '22341', 'CSE 602', 'EVE', 'E', 'admin', '2026-06-18 17:39:54', 'Structured Programming Language', 'Mr. Hasan', 'Summer', 2026),
(74, '1', '2234', 'CSE 601', 'EVE', 'A', 'admin', '2026-06-19 15:54:31', 'Object Oriented Programming', 'Dr. Rahman', 'Summer', 2027),
(75, '1', '22351', 'CSE 609', 'DAY', 'E', 'admin', '2026-06-19 16:11:03', 'Signals and Systems', 'Dr. Karim', 'Summer', 2026),
(76, '1', '2634', 'CSE 685', 'DAY', 'E', 'admin', '2026-06-20 02:59:14', 'Telehealth', 'Mr. Ali', 'Fall', 2026),
(77, '1', '2634', 'CSE 612', 'DAY', 'E', 'admin', '2026-06-20 03:36:44', 'Database Systems', 'Dr. Sultana', 'Summer', 2026);

-- --------------------------------------------------------

--
-- Table structure for table `tb_dept_semester_offer1`
--

CREATE TABLE `tb_dept_semester_offer1` (
  `sl` int NOT NULL,
  `id_student` int NOT NULL,
  `course` varchar(255) NOT NULL,
  `sec` varchar(50) NOT NULL,
  `section` varchar(50) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `teacher` varchar(255) NOT NULL,
  `semester` varchar(255) NOT NULL,
  `year` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_dept_semester_offer1`
--

INSERT INTO `tb_dept_semester_offer1` (`sl`, `id_student`, `course`, `sec`, `section`, `course_name`, `teacher`, `semester`, `year`) VALUES
(1, 25221, 'CSE 1111', 'EVE', 'A', 'Computer Fundamentals ', 'Rakib rahman', 'Summer', 2026),
(2, 22341, 'CSE 1112', 'DAY', 'A', 'Computer Fundamentals Lab', 'Ashik', 'Summer', 2026),
(3, 2234, 'CSE 432', 'DAY', 'H', 'Web Development', 'Khalek rahman', 'Spring', 2025),
(4, 24241, '658', 'EVE', '2', 'Computer Graphics', 'Shanto Rahman', 'Fall', 2024);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pre_req_course`
--

CREATE TABLE `tb_pre_req_course` (
  `sl` int NOT NULL,
  `course_code` varchar(15) NOT NULL,
  `dept` varchar(15) NOT NULL,
  `pre_req_code` varchar(15) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_pre_req_course`
--

INSERT INTO `tb_pre_req_course` (`sl`, `course_code`, `dept`, `pre_req_code`) VALUES
(1, 'CSE 661', 'CSE', 'CSE 607'),
(2, 'CSE 659', 'CSE', 'CSE 607'),
(3, 'CSE 601', 'CSE', 'CSE 690'),
(8, 'CSE 612', 'CSE', 'CSE 690'),
(12, 'CSE 656', 'CSE', 'CSE 690');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `designation` varchar(100) NOT NULL,
  `mobile` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `designation`, `mobile`) VALUES
(1, 'Dr. Rahman', 'Professor', '01710000001'),
(2, 'Mr. Hasan', 'Lecturer', '01710000002'),
(3, 'Ms. Akter', 'Assistant Professor', '01710000003'),
(4, 'Dr. Karim', 'Associate Professor', '01710000004'),
(5, 'Mr. Ali', 'Lecturer', '01710000005'),
(6, 'Ms. Jahan', 'Senior Lecturer', '01710000006'),
(7, 'Dr. Sultana', 'Professor', '01710000007'),
(8, 'Mr. Khan', 'Lecturer', '01710000008'),
(9, 'Ms. Nahar', 'Assistant Professor', '01710000009'),
(10, 'Dr. Islam', 'Professor', '01710000010');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advising`
--
ALTER TABLE `advising`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coursetb`
--
ALTER TABLE `coursetb`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `duplicate`
--
ALTER TABLE `duplicate`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`),
  ADD KEY `id_2` (`id_student`);

--
-- Indexes for table `m01t_student_weaver_list`
--
ALTER TABLE `m01t_student_weaver_list`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `m07t_admininfo`
--
ALTER TABLE `m07t_admininfo`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `m07t_com_course`
--
ALTER TABLE `m07t_com_course`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `m07t_course`
--
ALTER TABLE `m07t_course`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `program` (`program`),
  ADD KEY `course_code` (`course_code`);

--
-- Indexes for table `m07t_courseoffering`
--
ALTER TABLE `m07t_courseoffering`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`),
  ADD KEY `id_2` (`id_student`),
  ADD KEY `id_3` (`id_student`),
  ADD KEY `id_4` (`id_student`),
  ADD KEY `course_code` (`course_code`),
  ADD KEY `program` (`program`);

--
-- Indexes for table `m07t_courseoffering_del`
--
ALTER TABLE `m07t_courseoffering_del`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`),
  ADD KEY `id_2` (`id_student`);

--
-- Indexes for table `m07t_limit`
--
ALTER TABLE `m07t_limit`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `program` (`program`),
  ADD KEY `course_code` (`course_code`),
  ADD KEY `program_2` (`program`);

--
-- Indexes for table `m07t_result`
--
ALTER TABLE `m07t_result`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`),
  ADD KEY `id_2` (`id_student`);

--
-- Indexes for table `m07t_studentinfo`
--
ALTER TABLE `m07t_studentinfo`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`),
  ADD KEY `program` (`program`),
  ADD KEY `section` (`section`);

--
-- Indexes for table `m07t_student_stat`
--
ALTER TABLE `m07t_student_stat`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`);

--
-- Indexes for table `taken_course`
--
ALTER TABLE `taken_course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_class_routine`
--
ALTER TABLE `tb_class_routine`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `groupx` (`groupx`),
  ADD KEY `groupx_2` (`groupx`),
  ADD KEY `course` (`course`),
  ADD KEY `section` (`section`),
  ADD KEY `sec` (`sec`),
  ADD KEY `groupx_3` (`groupx`),
  ADD KEY `course_2` (`course`),
  ADD KEY `sec_2` (`sec`),
  ADD KEY `section_2` (`section`);

--
-- Indexes for table `tb_course`
--
ALTER TABLE `tb_course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_course_offer_credit_limit`
--
ALTER TABLE `tb_course_offer_credit_limit`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `dept` (`dept`),
  ADD KEY `dept_2` (`dept`);

--
-- Indexes for table `tb_department`
--
ALTER TABLE `tb_department`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `tb_dept_semester_offer`
--
ALTER TABLE `tb_dept_semester_offer`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `id` (`id_student`),
  ADD KEY `course` (`course`),
  ADD KEY `section` (`section`);

--
-- Indexes for table `tb_dept_semester_offer1`
--
ALTER TABLE `tb_dept_semester_offer1`
  ADD PRIMARY KEY (`sl`);

--
-- Indexes for table `tb_pre_req_course`
--
ALTER TABLE `tb_pre_req_course`
  ADD PRIMARY KEY (`sl`),
  ADD KEY `course_code` (`course_code`),
  ADD KEY `dept` (`dept`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advising`
--
ALTER TABLE `advising`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coursetb`
--
ALTER TABLE `coursetb`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `duplicate`
--
ALTER TABLE `duplicate`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `m01t_student_weaver_list`
--
ALTER TABLE `m01t_student_weaver_list`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `m07t_com_course`
--
ALTER TABLE `m07t_com_course`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `m07t_course`
--
ALTER TABLE `m07t_course`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `m07t_courseoffering`
--
ALTER TABLE `m07t_courseoffering`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `m07t_courseoffering_del`
--
ALTER TABLE `m07t_courseoffering_del`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `m07t_limit`
--
ALTER TABLE `m07t_limit`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `m07t_result`
--
ALTER TABLE `m07t_result`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `m07t_studentinfo`
--
ALTER TABLE `m07t_studentinfo`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `m07t_student_stat`
--
ALTER TABLE `m07t_student_stat`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `taken_course`
--
ALTER TABLE `taken_course`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_class_routine`
--
ALTER TABLE `tb_class_routine`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tb_course`
--
ALTER TABLE `tb_course`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_course_offer_credit_limit`
--
ALTER TABLE `tb_course_offer_credit_limit`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `tb_department`
--
ALTER TABLE `tb_department`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_dept_semester_offer`
--
ALTER TABLE `tb_dept_semester_offer`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `tb_dept_semester_offer1`
--
ALTER TABLE `tb_dept_semester_offer1`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_pre_req_course`
--
ALTER TABLE `tb_pre_req_course`
  MODIFY `sl` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
