-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2024 at 02:08 PM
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
-- Database: `restoran`
--

-- --------------------------------------------------------

--
-- Table structure for table `hotal_restoran`
--

CREATE TABLE `hotal_restoran` (
  `id` int(11) NOT NULL,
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

INSERT INTO `hotal_restoran` (`id`, `box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_box_a`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_d`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_g`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_j`, `breakfast_box_k`, `breakfast_box_l`, `breakfast_box_m`, `breakfast_box_n`, `breakfast_box_o`, `breakfast_box_p`, `breakfast_box_q`, `breakfast_box_r`, `breakfast_box_s`, `breakfast_box_t`, `breakfast_box_u`, `breakfast_box_v`, `breakfast_box_w`, `breakfast_box_x`, `launch_box_a`, `launch_box_b`, `launch_box_c`, `launch_box_d`, `launch_box_e`, `launch_box_f`, `launch_box_g`, `launch_box_h`, `launch_box_i`, `launch_box_j`, `launch_box_k`, `launch_box_l`, `launch_box_m`, `launch_box_n`, `launch_box_o`, `launch_box_p`, `launch_box_q`, `launch_box_r`, `launch_box_u`, `launch_box_v`, `launch_box_w`, `launch_box_x`, `dinner_a`, `dinner_b`, `dinner_c`, `dinner_d`, `dinner_e`, `dinner_f`, `dinner_g`, `dinner_h`, `dinner_i`, `dinner_j`, `dinner_k`, `dinner_l`, `dinner_m`, `dinner_n`, `dinner_o`, `dinner_p`, `dinner_q`, `dinner_r`, `dinner_u`, `dinner_v`, `dinner_w`, `dinner_x`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_one_c`, `team_two_a`, `team_two_b`, `team_two_c`, `team_three_a`, `team_three_b`, `team_three_c`, `teteam_four_a`, `teteam_four_b`, `teteam_four_c`, `testimonial_one_a`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_a`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `testimonial_three_a`, `testimonial_three_b`, `testimonial_three_c`, `testimonial_three_d`, `testimonial_four_a`, `testimonial_four_b`, `testimonial_four_c`, `testimonial_four_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `date`, `time`) VALUES
(25, 'food', 'jbjk', 'h', 'uhiu', 'hiuh', 'iuhiu', 'hiuh', 'uih', 'uihiuh', 'uhiuhui', 'bkjb', 'jkbjkb', '890', '8908', 'hiuhuih', '667', 'ghgjh', 'vhv', '76765', 'hghg', '675765', '876786', 'hhgjhg', '876876', '786876', 'hgjhgjh', '8787687', '87687', 'hgjhgj', '87678687', '786876', 'jgjhg', '76767', '68768', 'hghjhg', '786876', '67868', 'gjhgjh', 'gjhggj', '115', 'jhgjhg', 'ghgjhg', '115', 'hgjhgjh', 'ghg', '115', 'hgjhgjhg', 'hgjhg', '115', 'hgjhgjh', '6hgjh', '115', 'jhgjhg', '7687', '115', '768767', 'hgjhgjh', 'hfhgf', '115', 'hgjhg', '1', '115', 'food', '2', '115', 'food', '3', '-1115', 'food', '4', '115', 'food', '5', '115', 'food', '6', '115', 'food', 'food', '8', '115', 'food', 'neeta', 'n@gmail.com', '03/02/2024 11:38 AM', '1', 'bjhb', 'yash', 'chef', '', 'gjgjhjh', 'chef', '', 'utkrsha', 'chef', '', 'utkarsha', 'chef', '', '', 'jhj', 'kjk', 'hih', '', 'gug', 'gsgd', 'gsd', '', 'sdgsd', 'dsgs', 'sgds', '', 'yash', 'asd', 'asd', 'sad', 'ads', 'asd', 'asd', 'sda', '2024-03-02', '12-41-16 PM'),
(31, 'food', 'jbjk', 'h', 'uhiu', 'hiuh', 'iuhiu', 'hiuh', 'uih', 'uihiuh', 'uhiuhui', 'bkjb', 'jkbjkb', '890', '8908', '1', '667', 'food', '2', '76765', 'food', '3', '876786', 'food', '4', '786876', 'food', '5', '87687', 'food', '6', '786876', 'food', '7', '68768', 'food', '8', '67868', 'food', '1', '115', 'food', '2', '115', 'food', '3', '115', 'food', '4', '115', 'food', '5', '115', 'food', '6', '115', 'food', 'food', '8', '115', 'food', '1', '115', 'food', '2', '115', 'food', '3', '-1115', 'food', '4', '115', 'food', '5', '115', 'food', '6', '115', 'food', 'food', '8', '115', 'food', 'neeta', 'n@gmail.com', '03/02/2024 11:38 AM', '1', 'dsa', 'yash', 'chef', '', 'gjgjhjh', 'chef', '', 'utkrsha', 'chef', '', 'utkarsha', 'chef', '', '', 'gjgjhjh', 'gjh', 'gjhgjh', '', 'jhg', 'jhkjh', 'gjh', '', 'g', 'hjg', 'jhgjhgjh', '', 'hgjhg', 'jhgj', 'hgjh', 'jh', 'gjh', 'g', 'dsf', 'hghgj', '2024-03-02', '16-20-14 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hotal_restoran`
--
ALTER TABLE `hotal_restoran`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hotal_restoran`
--
ALTER TABLE `hotal_restoran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
