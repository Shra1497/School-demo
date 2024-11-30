-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 24, 2024 at 12:21 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `school`
--

-- --------------------------------------------------------

--
-- Table structure for table `mast_course`
--

DROP TABLE IF EXISTS `mast_course`;
CREATE TABLE IF NOT EXISTS `mast_course` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mast_course`
--

INSERT INTO `mast_course` (`id`, `name`) VALUES
(1, 'F.Y.J.C. (Science)'),
(2, 'F.Y.J.C. (Commerce)');

-- --------------------------------------------------------

--
-- Table structure for table `mast_student`
--

DROP TABLE IF EXISTS `mast_student`;
CREATE TABLE IF NOT EXISTS `mast_student` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(60) NOT NULL,
  `course_id` smallint NOT NULL,
  `birthdate` date NOT NULL,
  `Hobbies` varchar(100) NOT NULL,
  `created_on` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mast_student`
--

INSERT INTO `mast_student` (`id`, `fullname`, `course_id`, `birthdate`, `Hobbies`, `created_on`) VALUES
(1, 'Joshi Sunil Vinayak', 1, '1978-05-23', 'Reading, Dancing', '2024-09-23 11:01:31'),
(3, 'Shraddha Sanjay Rhatole', 1, '1997-09-14', 'Cooking, Listening Songs, Playing Indoor Games', '2024-09-24 09:03:41'),
(4, 'Shruti Anil Chavan', 2, '1998-04-21', 'Travelling, Eating', '2024-09-24 09:05:54'),
(5, 'Anushri Shailesh Kamble', 2, '1997-02-12', 'Playing', '2024-09-24 11:21:20'),
(6, 'Swara Mangesh Swant', 1, '1998-05-23', 'Eating', '2024-09-24 11:21:53'),
(7, 'Manasvi Amit Sutar', 2, '1998-08-24', 'Dancing, Travelling', '2024-09-24 11:22:33'),
(8, 'Swayam Hemant More', 1, '1997-04-15', 'Treking, Football Playing', '2024-09-24 11:23:23'),
(9, 'Yash Chetan Kulkarni', 2, '1997-03-15', 'Playing Chess, Dancing', '2024-09-24 11:24:08'),
(10, 'Durvesh Dipak Shinde', 1, '1997-06-23', 'Watching Movie, Swimming', '2024-09-24 11:24:55'),
(11, 'Anuj Shivkumar Shah', 2, '1997-06-12', 'Travelling, ', '2024-09-24 11:25:55'),
(12, 'Durva Mahendra Mane', 2, '1997-08-25', 'Cooking, Swimming, Dancing', '2024-09-24 11:26:45'),
(17, 'Shourya Santosh Patil', 2, '1997-05-20', 'Playing Games', '2024-09-24 12:15:07'),
(18, 'Advait Vilas Patil', 1, '1998-08-23', 'Travelling', '2024-09-24 12:16:27');

-- --------------------------------------------------------

--
-- Table structure for table `mast_subjects`
--

DROP TABLE IF EXISTS `mast_subjects`;
CREATE TABLE IF NOT EXISTS `mast_subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mast_subjects`
--

INSERT INTO `mast_subjects` (`id`, `course_id`, `name`) VALUES
(1, 1, 'Biology'),
(2, 1, 'Physics'),
(3, 1, 'Chemistry'),
(4, 1, 'Geography'),
(5, 2, 'Accounts'),
(6, 2, 'Economics'),
(7, 2, 'Information Technology '),
(8, 2, 'Secretarial Practice');

-- --------------------------------------------------------

--
-- Table structure for table `student_subjects`
--

DROP TABLE IF EXISTS `student_subjects`;
CREATE TABLE IF NOT EXISTS `student_subjects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `subject_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
