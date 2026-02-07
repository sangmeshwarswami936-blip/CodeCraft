-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2024 at 06:40 AM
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
-- Database: `elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` int(11) NOT NULL,
  `logo` text NOT NULL,
  `address` text NOT NULL,
  `email` text NOT NULL,
  `contact` text NOT NULL,
  `heading` text NOT NULL,
  `head_para` text NOT NULL,
  `about_head` text NOT NULL,
  `about_para` text NOT NULL,
  `sub_a` text NOT NULL,
  `sub_b` text NOT NULL,
  `sub_c` text NOT NULL,
  `sub_d` text NOT NULL,
  `sub_e` text NOT NULL,
  `sub_f` text NOT NULL,
  `sub_g` text NOT NULL,
  `sub_h` text NOT NULL,
  `stud_a` text NOT NULL,
  `cour_a` text NOT NULL,
  `stud_b` text NOT NULL,
  `cour_b` text NOT NULL,
  `stud_c` text NOT NULL,
  `cour_c` text NOT NULL,
  `stud_d` text NOT NULL,
  `cour_d` text NOT NULL,
  `stud_e` text NOT NULL,
  `cour_e` text NOT NULL,
  `stud_f` text NOT NULL,
  `cour_f` text NOT NULL,
  `team_a` text NOT NULL,
  `desi_a` text NOT NULL,
  `team_b` text NOT NULL,
  `desi_b` text NOT NULL,
  `team_c` text NOT NULL,
  `desi_c` text NOT NULL,
  `team_d` text NOT NULL,
  `desi_d` text NOT NULL,
  `testi_para_a` text NOT NULL,
  `user_a` text NOT NULL,
  `profession_a` text NOT NULL,
  `testi_para_b` text NOT NULL,
  `user_b` text NOT NULL,
  `profession_b` text NOT NULL,
  `blog_a` text NOT NULL,
  `date_a` text NOT NULL,
  `blog_b` text NOT NULL,
  `date_b` text NOT NULL,
  `blog_c` text NOT NULL,
  `date_c` text NOT NULL,
  `date` int(11) NOT NULL,
  `time` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `logo`, `address`, `email`, `contact`, `heading`, `head_para`, `about_head`, `about_para`, `sub_a`, `sub_b`, `sub_c`, `sub_d`, `sub_e`, `sub_f`, `sub_g`, `sub_h`, `stud_a`, `cour_a`, `stud_b`, `cour_b`, `stud_c`, `cour_c`, `stud_d`, `cour_d`, `stud_e`, `cour_e`, `stud_f`, `cour_f`, `team_a`, `desi_a`, `team_b`, `desi_b`, `team_c`, `desi_c`, `team_d`, `desi_d`, `testi_para_a`, `user_a`, `profession_a`, `testi_para_b`, `user_b`, `profession_b`, `blog_a`, `date_a`, `blog_b`, `date_b`, `blog_c`, `date_c`, `date`, `time`) VALUES
(14, '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '2024-03-07', '44', '2024-03-08', '45', '2024-03-09', 2024, 13),
(15, 'E-Learning', 'Solapur, India', 'elearning@gmail.com', '91000000000', 'Best Online Courses Are Here', 'Best Education We Provide to enhance your skills', 'Greak Step towars us... Innovative Learning platform', 'We Provide All courses about computer engineering and all , we have expert professors with 5+ erperience.', 'web Design', 'Development', 'Game Development', 'Apps Design', 'Computer Fundamental', 'Microprocessor', 'Seo', 'Content Writting', '100', 'Android Development ', '200', 'Full Stack', '150', 'Node JS, React with Angular', '100', 'Web Development', '20', 'Flutter Development', '50', 'Angular With PHP', 'Aleema Shaik', 'web designer', 'jhon doe', 'android developer', 'Nandini chintakindi', 'flutter developer', 'jack sen', 'web designer', 'Best platform to learn', 'Chirag ', 'Senior web developer', 'Best platform to enhance skills', 'shalini', 'student', 'blog first', '2024-03-05', 'blog second', '2024-03-06', 'blog third', '2024-03-07', 2024, 16);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
