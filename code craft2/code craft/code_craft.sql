-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 06, 2024 at 02:20 PM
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
-- Database: `code_craft`
--

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` int(11) NOT NULL,
  `mobile_no` text NOT NULL,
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

INSERT INTO `education` (`id`, `mobile_no`, `logo`, `address`, `email`, `contact`, `heading`, `head_para`, `about_head`, `about_para`, `sub_a`, `sub_b`, `sub_c`, `sub_d`, `sub_e`, `sub_f`, `sub_g`, `sub_h`, `stud_a`, `cour_a`, `stud_b`, `cour_b`, `stud_c`, `cour_c`, `stud_d`, `cour_d`, `stud_e`, `cour_e`, `stud_f`, `cour_f`, `team_a`, `desi_a`, `team_b`, `desi_b`, `team_c`, `desi_c`, `team_d`, `desi_d`, `testi_para_a`, `user_a`, `profession_a`, `testi_para_b`, `user_b`, `profession_b`, `blog_a`, `date_a`, `blog_b`, `date_b`, `blog_c`, `date_c`, `date`, `time`) VALUES
(14, '123456', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '2024-03-07', '44', '2024-03-08', '45', '2024-03-09', 2024, 13),
(15, '123456', 'E-Learning platform', 'soloapur', 'e@mail.com', '112233', 'Best Online Courses Are Here', 'Best Education We Provide to enhance your skills', 'Greak Step towars us... Innovative Learning platform', 'We Provide All courses about computer engineering and all , we have expert professors with 5+ erperience.', 'web Design', 'Development', 'Game Development', 'Apps Design', 'Computer Fundamental', 'Microprocessor', 'Seo', 'Content Writting', '100', 'Android Development ', '200', 'Full Stack', '150', 'Node JS, React with Angular', '100', 'Web Development', '20', 'Flutter Development', '50', 'Angular With PHP', 'Aleema Shaik', 'web designer', 'jhon doe', 'android developer', 'Nandini chintakindi', 'flutter developer', 'jack sen', 'web designer', 'Best platform to learn', 'Chirag ', 'Senior web developer', 'Best platform to enhance skills', 'shalini', 'student', 'blog first', '2024-03-05', 'blog second', '2024-03-06', 'blog third', '2024-03-07', 2024, 18),
(16, '1', '1', '1', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', 2024, 17),
(18, '123987', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 2024, 15),
(19, '1', '', '', '', '2', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', 2024, 17),
(20, '123456', '223', '22', '22', '22', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 2024, 17),
(21, '123456', 'new logo', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 2024, 17);

-- --------------------------------------------------------

--
-- Table structure for table `hotal_restoran`
--

CREATE TABLE `hotal_restoran` (
  `id` int(11) NOT NULL,
  `mobile_no` text NOT NULL,
  `box_a` text NOT NULL,
  `box_b` text NOT NULL,
  `master_chefs_a` text NOT NULL,
  `master_chefs_b` text NOT NULL,
  `quality_food_a` text NOT NULL,
  `quality_food_b` text NOT NULL,
  `online_order_a` text NOT NULL,
  `online_order_b` text NOT NULL,
  `service_a` text NOT NULL,
  `service_b` text NOT NULL,
  `about_us_a` text NOT NULL,
  `about_us_b` text NOT NULL,
  `about_us_c` text NOT NULL,
  `about_us_d` text NOT NULL,
  `breakfast_box_a` text NOT NULL,
  `breakfast_box_b` text NOT NULL,
  `breakfast_box_c` text NOT NULL,
  `breakfast_box_d` text NOT NULL,
  `breakfast_box_e` text NOT NULL,
  `breakfast_box_f` text NOT NULL,
  `breakfast_box_g` text NOT NULL,
  `breakfast_box_h` text NOT NULL,
  `breakfast_box_i` text NOT NULL,
  `breakfast_box_j` text NOT NULL,
  `breakfast_box_k` text NOT NULL,
  `breakfast_box_l` text NOT NULL,
  `breakfast_box_m` text NOT NULL,
  `breakfast_box_n` text NOT NULL,
  `breakfast_box_o` text NOT NULL,
  `breakfast_box_p` text NOT NULL,
  `breakfast_box_q` text NOT NULL,
  `breakfast_box_r` text NOT NULL,
  `breakfast_box_s` text NOT NULL,
  `breakfast_box_t` text NOT NULL,
  `breakfast_box_u` text NOT NULL,
  `breakfast_box_v` text NOT NULL,
  `breakfast_box_w` text NOT NULL,
  `breakfast_box_x` text NOT NULL,
  `launch_box_a` text NOT NULL,
  `launch_box_b` text NOT NULL,
  `launch_box_c` text NOT NULL,
  `launch_box_d` text NOT NULL,
  `launch_box_e` text NOT NULL,
  `launch_box_f` text NOT NULL,
  `launch_box_g` text NOT NULL,
  `launch_box_h` text NOT NULL,
  `launch_box_i` text NOT NULL,
  `launch_box_j` text NOT NULL,
  `launch_box_k` text NOT NULL,
  `launch_box_l` text NOT NULL,
  `launch_box_m` text NOT NULL,
  `launch_box_n` text NOT NULL,
  `launch_box_o` text NOT NULL,
  `launch_box_p` text NOT NULL,
  `launch_box_q` text NOT NULL,
  `launch_box_r` text NOT NULL,
  `launch_box_u` text NOT NULL,
  `launch_box_v` text NOT NULL,
  `launch_box_w` text NOT NULL,
  `launch_box_x` text NOT NULL,
  `dinner_a` text NOT NULL,
  `dinner_b` text NOT NULL,
  `dinner_c` text NOT NULL,
  `dinner_d` text NOT NULL,
  `dinner_e` text NOT NULL,
  `dinner_f` text NOT NULL,
  `dinner_g` text NOT NULL,
  `dinner_h` text NOT NULL,
  `dinner_i` text NOT NULL,
  `dinner_j` text NOT NULL,
  `dinner_k` text NOT NULL,
  `dinner_l` text NOT NULL,
  `dinner_m` text NOT NULL,
  `dinner_n` text NOT NULL,
  `dinner_o` text NOT NULL,
  `dinner_p` text NOT NULL,
  `dinner_q` text NOT NULL,
  `dinner_r` text NOT NULL,
  `dinner_u` text NOT NULL,
  `dinner_v` text NOT NULL,
  `dinner_w` text NOT NULL,
  `dinner_x` text NOT NULL,
  `cu_name` text NOT NULL,
  `cu_email` text NOT NULL,
  `cu_date` text NOT NULL,
  `cu_people` text NOT NULL,
  `special_request` text NOT NULL,
  `team_one_a` text NOT NULL,
  `team_one_b` text NOT NULL,
  `team_one_c` text NOT NULL,
  `team_two_a` text NOT NULL,
  `team_two_b` text NOT NULL,
  `team_two_c` text NOT NULL,
  `team_three_a` text NOT NULL,
  `team_three_b` text NOT NULL,
  `team_three_c` text NOT NULL,
  `teteam_four_a` text NOT NULL,
  `teteam_four_b` text NOT NULL,
  `teteam_four_c` text NOT NULL,
  `testimonial_one_a` text NOT NULL,
  `testimonial_one_b` text NOT NULL,
  `testimonial_one_c` text NOT NULL,
  `testimonial_one_d` text NOT NULL,
  `testimonial_two_a` text NOT NULL,
  `testimonial_two_b` text NOT NULL,
  `testimonial_two_c` text NOT NULL,
  `testimonial_two_d` text NOT NULL,
  `testimonial_three_a` text NOT NULL,
  `testimonial_three_b` text NOT NULL,
  `testimonial_three_c` text NOT NULL,
  `testimonial_three_d` text NOT NULL,
  `testimonial_four_a` text NOT NULL,
  `testimonial_four_b` text NOT NULL,
  `testimonial_four_c` text NOT NULL,
  `testimonial_four_d` text NOT NULL,
  `contact_a` text NOT NULL,
  `contact_b` text NOT NULL,
  `contact_c` text NOT NULL,
  `opening_a` text NOT NULL,
  `opening_b` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotal_restoran`
--

INSERT INTO `hotal_restoran` (`id`, `mobile_no`, `box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_box_a`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_d`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_g`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_j`, `breakfast_box_k`, `breakfast_box_l`, `breakfast_box_m`, `breakfast_box_n`, `breakfast_box_o`, `breakfast_box_p`, `breakfast_box_q`, `breakfast_box_r`, `breakfast_box_s`, `breakfast_box_t`, `breakfast_box_u`, `breakfast_box_v`, `breakfast_box_w`, `breakfast_box_x`, `launch_box_a`, `launch_box_b`, `launch_box_c`, `launch_box_d`, `launch_box_e`, `launch_box_f`, `launch_box_g`, `launch_box_h`, `launch_box_i`, `launch_box_j`, `launch_box_k`, `launch_box_l`, `launch_box_m`, `launch_box_n`, `launch_box_o`, `launch_box_p`, `launch_box_q`, `launch_box_r`, `launch_box_u`, `launch_box_v`, `launch_box_w`, `launch_box_x`, `dinner_a`, `dinner_b`, `dinner_c`, `dinner_d`, `dinner_e`, `dinner_f`, `dinner_g`, `dinner_h`, `dinner_i`, `dinner_j`, `dinner_k`, `dinner_l`, `dinner_m`, `dinner_n`, `dinner_o`, `dinner_p`, `dinner_q`, `dinner_r`, `dinner_u`, `dinner_v`, `dinner_w`, `dinner_x`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_one_c`, `team_two_a`, `team_two_b`, `team_two_c`, `team_three_a`, `team_three_b`, `team_three_c`, `teteam_four_a`, `teteam_four_b`, `teteam_four_c`, `testimonial_one_a`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_a`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `testimonial_three_a`, `testimonial_three_b`, `testimonial_three_c`, `testimonial_three_d`, `testimonial_four_a`, `testimonial_four_b`, `testimonial_four_c`, `testimonial_four_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `date`, `time`) VALUES
(25, '123456', 'food', 'jbjk', 'h', 'uhiu', 'hiuh', 'iuhiu', 'hiuh', 'uih', 'uihiuh', 'uhiuhui', 'bkjb', 'jkbjkb', '890', '8908', 'hiuhuih', '667', 'ghgjh', 'vhv', '76765', 'hghg', '675765', '876786', 'hhgjhg', '876876', '786876', 'hgjhgjh', '8787687', '87687', 'hgjhgj', '87678687', '786876', 'jgjhg', '76767', '68768', 'hghjhg', '786876', '67868', 'gjhgjh', 'gjhggj', '115', 'jhgjhg', 'ghgjhg', '115', 'hgjhgjh', 'ghg', '115', 'hgjhgjhg', 'hgjhg', '115', 'hgjhgjh', '6hgjh', '115', 'jhgjhg', '7687', '115', '768767', 'hgjhgjh', 'hfhgf', '115', 'hgjhg', '1', '115', 'food', '2', '115', 'food', '3', '-1115', 'food', '4', '115', 'food', '5', '115', 'food', '6', '115', 'food', 'food', '8', '115', 'food', 'neeta', 'n@gmail.com', '03/02/2024 11:38 AM', '1', 'bjhb', 'yash', 'chef', '', 'gjgjhjh', 'chef', '', 'utkrsha', 'chef', '', 'utkarsha', 'chef', '', '', 'jhj', 'kjk', 'hih', '', 'gug', 'gsgd', 'gsd', '', 'sdgsd', 'dsgs', 'sgds', '', 'yash', 'asd', 'asd', 'sad', 'ads', 'asd', 'asd', 'sda', '2024-03-02', '12-41-16 PM'),
(31, '123456', 'food', 'jbjk', 'h', 'uhiu', 'hiuh', 'iuhiu', 'hiuh', 'uih', 'uihiuh', 'uhiuhui', 'bkjb', 'jkbjkb', '890', '8908', '1', '667', 'food', '2', '76765', 'food', '3', '876786', 'food', '4', '786876', 'food', '5', '87687', 'food', '6', '786876', 'food', '7', '68768', 'food', '8', '67868', 'food', '1', '115', 'food', '2', '115', 'food', '3', '115', 'food', '4', '115', 'food', '5', '115', 'food', '6', '115', 'food', 'food', '8', '115', 'food', '1', '115', 'food', '2', '115', 'food', '3', '-1115', 'food', '4', '115', 'food', '5', '115', 'food', '6', '115', 'food', 'food', '8', '115', 'food', 'neeta', 'n@gmail.com', '03/02/2024 11:38 AM', '1', 'dsa', 'yash', 'chef', '', 'gjgjhjh', 'chef', '', 'utkrsha', 'chef', '', 'utkarsha', 'chef', '', '', 'gjgjhjh', 'gjh', 'gjhgjh', '', 'jhg', 'jhkjh', 'gjh', '', 'g', 'hjg', 'jhgjhgjh', '', 'hgjhg', 'jhgj', 'hgjh', 'jh', 'gjh', 'g', 'dsf', 'hghgj', '2024-03-02', '16-20-14 PM'),
(32, 'guyh', '121', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '13-46-42 PM'),
(33, 'guyh', '121', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '16-30-49 PM'),
(34, '121', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '16-33-21 PM'),
(35, '', 'guyh', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', 'fsd', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'we', '', '123456', '2024-03-06', '16-36-38 PM'),
(36, 'gytfytfyt', 'fyt', '', '', '', '', '', '', '', '', 'fuyf', 'uyf', 'uy', 'f', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '16-36-46 PM'),
(38, '123456', 'gytfytfyt', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-06', '17-57-45 PM'),
(39, '123456', '546546', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-06', '17-58-10 PM'),
(40, '123456', 'gjhg', 'kjgjkgjk', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-06', '18-18-04 PM');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `email_id` text NOT NULL,
  `password` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `email_id`, `password`, `date`, `time`) VALUES
(1, 'codecraft@gmail.com', 'codecraft\r\n', '2024-02-22', '12-23-04'),
(2, 'nikhil@g.c', 'yash', '2024-02-22', '12-51-14'),
(6, '101', '101', '0000-00-00', '');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `full_name` text NOT NULL,
  `mobile_number` text NOT NULL,
  `email_id` text NOT NULL,
  `dob` text NOT NULL,
  `gender` text NOT NULL,
  `password` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `full_name`, `mobile_number`, `email_id`, `dob`, `gender`, `password`, `date`, `time`) VALUES
(26, 'yash', '123456789', 'yash@g.c', '2024-02-22', 'on', 'PASSword', '2024-02-22', '11-03-13'),
(27, 'utkarsha', '123456789', 'yash@g.c', '2001-01-01', 'on', 'aaa', '2024-02-22', '11-03-54'),
(28, 'admin4123@gmail.com', '123456', 'a@gmail.com', '2024-03-07', 'on', '123', '2024-03-06', '11-02-00'),
(29, 'admin', '123456', 'a@gmail.com', '2024-03-07', 'on', '123', '2024-03-06', '11-02-22'),
(30, 'templater', '123789', 't@gmail.com', '2024-03-15', 'on', '321', '2024-03-06', '15-50-24'),
(31, 'admin', '123987', 'a@gmail.com', '2024-03-13', 'on', '101', '2024-03-06', '15-56-52');

-- --------------------------------------------------------

--
-- Table structure for table `sport_fit`
--

CREATE TABLE `sport_fit` (
  `id` int(11) NOT NULL,
  `mobile_no` int(11) NOT NULL,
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

INSERT INTO `sport_fit` (`id`, `mobile_no`, `main_heading`, `main_para`, `title_a`, `para_a`, `title_b`, `para_b`, `title_c`, `para_c`, `about_title`, `about_heading`, `about_para`, `testimonial_name_a`, `testimonial_title_a`, `testimonial_para_a`, `testimonial_name_b`, `testimonial_title_b`, `testimonial_para_b`, `testimonial_name_c`, `testimonial_title_c`, `testimonial_para_c`, `our_courses`, `our_course_title_a`, `our_course_para_a`, `our_course_title_b`, `our_course_para_b`, `our_course_title_c`, `our_course_para_c`, `our_course_title_d`, `our_course_para_d`, `our_course_title_e`, `our_course_para_e`, `our_course_title_f`, `our_course_para_f`, `blog_heading`, `blog_title_a`, `blog_post_a`, `blog_title_b`, `blog_post_b`, `blog_title_c`, `blog_post_c`, `date`, `time`) VALUES
(5, 123456, '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '14', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '2024-03-04', '13-32-43 PM'),
(6, 123456, '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '2024-03-04', '13-43-40 PM'),
(7, 123456, 'yguyguyg', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-02-43 PM'),
(8, 0, 'shgjuawgruwgedajgdkjgAU', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-04-10 PM'),
(9, 0, 'HII', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-04-39 PM'),
(10, 0, 'UISGDFIUGRFAUIGSDIUAS', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-07-41 PM'),
(11, 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-09-35 PM'),
(12, 1, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-17-06 PM'),
(13, 1, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-18-36 PM'),
(14, 1, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-21-32 PM'),
(15, 1, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-22-30 PM'),
(16, 0, 'pilates yoga', '', '', '', '', '', '', 'm@mail.com', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '123456', '2024-03-06', '14-25-13 PM'),
(17, 123456, '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-06', '14-29-50 PM'),
(19, 123987, '1', 'UISGDFIUGRFAUIGSDIUAS', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-06', '15-59-09 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotal_restoran`
--
ALTER TABLE `hotal_restoran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sport_fit`
--
ALTER TABLE `sport_fit`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `hotal_restoran`
--
ALTER TABLE `hotal_restoran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `sport_fit`
--
ALTER TABLE `sport_fit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
