-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2024 at 12:22 PM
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
-- Database: `ecommerce_fruitka`
--

-- --------------------------------------------------------

--
-- Table structure for table `fruitka_table`
--

CREATE TABLE `fruitka_table` (
  `id` int(11) NOT NULL,
  `mobile_no` text NOT NULL,
  `subtitle` text NOT NULL,
  `main_heading` text NOT NULL,
  `services_a` text NOT NULL,
  `para_a` text NOT NULL,
  `services_b` text NOT NULL,
  `para_b` text NOT NULL,
  `services_c` text NOT NULL,
  `para_c` text NOT NULL,
  `feature_heading` text NOT NULL,
  `feature_title_a` text NOT NULL,
  `feature_para_a` text NOT NULL,
  `feature_title_b` text NOT NULL,
  `feature_para_b` text NOT NULL,
  `feature_title_c` text NOT NULL,
  `feature_para_c` text NOT NULL,
  `feature_title_d` text NOT NULL,
  `feature_para_d` text NOT NULL,
  `our_team` text NOT NULL,
  `our_team_para` text NOT NULL,
  `team_person_a` text NOT NULL,
  `person_desig_a` text NOT NULL,
  `team_person_b` text NOT NULL,
  `person_desig_b` text NOT NULL,
  `team_person_c` text NOT NULL,
  `person_desig_c` text NOT NULL,
  `our_products_heading` text NOT NULL,
  `our_product_para` text NOT NULL,
  `product_one` text NOT NULL,
  `one_product_price` text NOT NULL,
  `product_two` text NOT NULL,
  `two_product_price` text NOT NULL,
  `product_three` text NOT NULL,
  `three_product_price` text NOT NULL,
  `product_four` text NOT NULL,
  `four_product_price` text NOT NULL,
  `product_five` text NOT NULL,
  `five_product_price` text NOT NULL,
  `product_six` text NOT NULL,
  `six_product_price` text NOT NULL,
  `product_seven` text NOT NULL,
  `seven_product_price` text NOT NULL,
  `product_eight` text NOT NULL,
  `eight_product_price` text NOT NULL,
  `product_nine` text NOT NULL,
  `nine_product_price` text NOT NULL,
  `product_ten` text NOT NULL,
  `ten_product_price` text NOT NULL,
  `product_eleven` text NOT NULL,
  `eleven_product_price` text NOT NULL,
  `product_twelve` text NOT NULL,
  `twelve_product_price` text NOT NULL,
  `product_thirteen` text NOT NULL,
  `thirteen_product_price` text NOT NULL,
  `product_forteen` text NOT NULL,
  `forteen_product_price` text NOT NULL,
  `product_fifteen` text NOT NULL,
  `fifteen_product_price` text NOT NULL,
  `discount_price` text NOT NULL,
  `discout_product` text NOT NULL,
  `discount_para` text NOT NULL,
  `testimonial_person_a` text NOT NULL,
  `testimonial_desig_a` text NOT NULL,
  `testimonial_para_a` text NOT NULL,
  `testimonial_person_b` text NOT NULL,
  `testimonial_desig_b` text NOT NULL,
  `testimonial_para_b` text NOT NULL,
  `testimonial_person_c` text NOT NULL,
  `testimonial_desig_c` text NOT NULL,
  `testimonial_para_c` text NOT NULL,
  `advertise_heading` text NOT NULL,
  `advertise_para` text NOT NULL,
  `discount_month` text NOT NULL,
  `discount_percentage` text NOT NULL,
  `our_news` text NOT NULL,
  `our_news_para` text NOT NULL,
  `news_heading_a` text NOT NULL,
  `news_para_a` text NOT NULL,
  `news_heading_b` text NOT NULL,
  `news_para_b` text NOT NULL,
  `news_heading_c` text NOT NULL,
  `news_para_c` text NOT NULL,
  `address_heading` text NOT NULL,
  `complete_address` text NOT NULL,
  `shop_hrs` text NOT NULL,
  `mon_sun_timing` text NOT NULL,
  `contact_heading` text NOT NULL,
  `phone` text NOT NULL,
  `email` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `fruitka_table`
--

INSERT INTO `fruitka_table` (`id`, `mobile_no`, `subtitle`, `main_heading`, `services_a`, `para_a`, `services_b`, `para_b`, `services_c`, `para_c`, `feature_heading`, `feature_title_a`, `feature_para_a`, `feature_title_b`, `feature_para_b`, `feature_title_c`, `feature_para_c`, `feature_title_d`, `feature_para_d`, `our_team`, `our_team_para`, `team_person_a`, `person_desig_a`, `team_person_b`, `person_desig_b`, `team_person_c`, `person_desig_c`, `our_products_heading`, `our_product_para`, `product_one`, `one_product_price`, `product_two`, `two_product_price`, `product_three`, `three_product_price`, `product_four`, `four_product_price`, `product_five`, `five_product_price`, `product_six`, `six_product_price`, `product_seven`, `seven_product_price`, `product_eight`, `eight_product_price`, `product_nine`, `nine_product_price`, `product_ten`, `ten_product_price`, `product_eleven`, `eleven_product_price`, `product_twelve`, `twelve_product_price`, `product_thirteen`, `thirteen_product_price`, `product_forteen`, `forteen_product_price`, `product_fifteen`, `fifteen_product_price`, `discount_price`, `discout_product`, `discount_para`, `testimonial_person_a`, `testimonial_desig_a`, `testimonial_para_a`, `testimonial_person_b`, `testimonial_desig_b`, `testimonial_para_b`, `testimonial_person_c`, `testimonial_desig_c`, `testimonial_para_c`, `advertise_heading`, `advertise_para`, `discount_month`, `discount_percentage`, `our_news`, `our_news_para`, `news_heading_a`, `news_para_a`, `news_heading_b`, `news_para_b`, `news_heading_c`, `news_para_c`, `address_heading`, `complete_address`, `shop_hrs`, `mon_sun_timing`, `contact_heading`, `phone`, `email`, `date`, `time`) VALUES
(1, '', '1', '2', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '0000-00-00', ''),
(2, '', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '0000-00-00', ''),
(3, '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-07', '12-34-20 PM'),
(4, '', '', '', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '41', '45', '46', '47', '48', '49', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', '61', '62', '63', '', '', '', '64', '65', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '83', '84', '85', '86', '', '', '2024-03-07', '12-37-35 PM'),
(5, '', '1', '2', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-07', '12-38-37 PM'),
(6, '', '1', '2', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-07', '14-39-52 PM'),
(7, '', 'guyg', 'uyguyg', 'yguyg', 'uyguyg', 'uyg', 'uy', 'guyg', 'iu', 'giu', 'gui', 'gui', 'giu', 'gui', 'giu', 'g', 'iug', 'iu', 'g', 'iug', 'uig', 'iug', 'iug', 'iug', 'fuyfuyf', 'gui', 'fy', 'yf', 'yf', 'y', 'uyf', 'uy', 'fy', 'fu', 'f', 'yuf', 'f', 'uyf', 'yf', 'uyf', 'fyu', 'f', 'uy', 'fuy', 'uyf', 'uyf', 'fuy', 'fuy', 'fu', 'iy', 'yf', 'fyu', 'fuy', 'uyf', 'uyf', 'i', 'fu', 'uyf', 'uy', 'yf', 'uyf', 'uy', 'uyf', 'uy', 'fuy', 'fuy', 'fuy', 'fuy', 'uyf', 'uy', 'fuyf', 'fu', 'yfu', 'uyf', 'uyf', 'uy', 'fuy', 'fuy', 'fuy', 'fuy', 'fuy', 'fu', 'yfu', 'uyf', 'uyf', 'uy', 'fuy', '', '', '2024-03-07', '14-41-03 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `fruitka_table`
--
ALTER TABLE `fruitka_table`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `fruitka_table`
--
ALTER TABLE `fruitka_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
