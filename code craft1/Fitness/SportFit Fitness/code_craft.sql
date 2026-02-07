-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2024 at 02:28 PM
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
-- Database: `fitness_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `sport_fit`
--

CREATE TABLE `sport_fit` (
  `id` int(11) NOT NULL,
  `main_heading` text NOT NULL,
  `main_para` text NOT NULL,
  `title_a` text NOT NULL,
  `para_a` text NOT NULL,
  `title_b` text NOT NULL,
  `para_b` text NOT NULL,
  `title_c` text NOT NULL,
  `para_c` text NOT NULL,
  `about_title` text NOT NULL,
  `about_heading` text NOT NULL,
  `about_para` text NOT NULL,
  `testimonial_name_a` text NOT NULL,
  `testimonial_title_a` text NOT NULL,
  `testimonial_para_a` text NOT NULL,
  `testimonial_name_b` text NOT NULL,
  `testimonial_title_b` text NOT NULL,
  `testimonial_para_b` text NOT NULL,
  `testimonial_name_c` text NOT NULL,
  `testimonial_title_c` text NOT NULL,
  `testimonial_para_c` text NOT NULL,
  `our_courses` text NOT NULL,
  `our_course_title_a` text NOT NULL,
  `our_course_para_a` text NOT NULL,
  `our_course_title_b` text NOT NULL,
  `our_course_para_b` text NOT NULL,
  `our_course_title_c` text NOT NULL,
  `our_course_para_c` text NOT NULL,
  `our_course_title_d` text NOT NULL,
  `our_course_para_d` text NOT NULL,
  `our_course_title_e` text NOT NULL,
  `our_course_para_e` text NOT NULL,
  `our_course_title_f` text NOT NULL,
  `our_course_para_f` text NOT NULL,
  `blog_heading` text NOT NULL,
  `blog_title_a` text NOT NULL,
  `blog_post_a` text NOT NULL,
  `blog_title_b` text NOT NULL,
  `blog_post_b` text NOT NULL,
  `blog_title_c` text NOT NULL,
  `blog_post_c` text NOT NULL,
  `date` text NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `sport_fit`
--

INSERT INTO `sport_fit` (`id`, `main_heading`, `main_para`, `title_a`, `para_a`, `title_b`, `para_b`, `title_c`, `para_c`, `about_title`, `about_heading`, `about_para`, `testimonial_name_a`, `testimonial_title_a`, `testimonial_para_a`, `testimonial_name_b`, `testimonial_title_b`, `testimonial_para_b`, `testimonial_name_c`, `testimonial_title_c`, `testimonial_para_c`, `our_courses`, `our_course_title_a`, `our_course_para_a`, `our_course_title_b`, `our_course_para_b`, `our_course_title_c`, `our_course_para_c`, `our_course_title_d`, `our_course_para_d`, `our_course_title_e`, `our_course_para_e`, `our_course_title_f`, `our_course_para_f`, `blog_heading`, `blog_title_a`, `blog_post_a`, `blog_title_b`, `blog_post_b`, `blog_title_c`, `blog_post_c`, `date`, `time`) VALUES
(5, '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '14', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '2024-03-04', '13-32-43 PM'),
(6, '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '2024-03-04', '13-43-40 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `sport_fit`
--
ALTER TABLE `sport_fit`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sport_fit`
--
ALTER TABLE `sport_fit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
