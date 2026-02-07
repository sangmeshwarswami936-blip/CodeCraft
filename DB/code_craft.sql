-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2024 at 02:46 PM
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
  `slider_img` text NOT NULL,
  `about_img` text NOT NULL,
  `sub_img_a` text NOT NULL,
  `sub_img_b` text NOT NULL,
  `sub_img_c` text NOT NULL,
  `sub_img_d` text NOT NULL,
  `sub_img_e` text NOT NULL,
  `sub_img_f` text NOT NULL,
  `sub_img_g` text NOT NULL,
  `sub_img_h` text NOT NULL,
  `course_img_a` text NOT NULL,
  `course_img_b` text NOT NULL,
  `course_img_c` text NOT NULL,
  `course_img_d` text NOT NULL,
  `course_img_e` text NOT NULL,
  `course_img_f` text NOT NULL,
  `staff_img_a` text NOT NULL,
  `staff_img_b` text NOT NULL,
  `staff_img_c` text NOT NULL,
  `staff_img_d` text NOT NULL,
  `testi_img_a` text NOT NULL,
  `testi_img_b` text NOT NULL,
  `blog_img_a` text NOT NULL,
  `blog_img_b` text NOT NULL,
  `blog_img_c` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `mobile_no`, `logo`, `address`, `email`, `contact`, `heading`, `head_para`, `about_head`, `about_para`, `sub_a`, `sub_b`, `sub_c`, `sub_d`, `sub_e`, `sub_f`, `sub_g`, `sub_h`, `stud_a`, `cour_a`, `stud_b`, `cour_b`, `stud_c`, `cour_c`, `stud_d`, `cour_d`, `stud_e`, `cour_e`, `stud_f`, `cour_f`, `team_a`, `desi_a`, `team_b`, `desi_b`, `team_c`, `desi_c`, `team_d`, `desi_d`, `testi_para_a`, `user_a`, `profession_a`, `testi_para_b`, `user_b`, `profession_b`, `blog_a`, `date_a`, `blog_b`, `date_b`, `blog_c`, `date_c`, `slider_img`, `about_img`, `sub_img_a`, `sub_img_b`, `sub_img_c`, `sub_img_d`, `sub_img_e`, `sub_img_f`, `sub_img_g`, `sub_img_h`, `course_img_a`, `course_img_b`, `course_img_c`, `course_img_d`, `course_img_e`, `course_img_f`, `staff_img_a`, `staff_img_b`, `staff_img_c`, `staff_img_d`, `testi_img_a`, `testi_img_b`, `blog_img_a`, `blog_img_b`, `blog_img_c`, `date`, `time`) VALUES
(14, '123456', 'cfkjsbckjb', 'bujbjh', 'bjhy', 'gb', 'gj', 'hg', 'jh', 'gj', 'jhg', 'jh', 'gj', 'hg', 'jhg', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '2024-03-07', '44', '2024-03-08', '45', '2024-03-09', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-04-02', '17-04-40 PM'),
(67, '123456', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '', '', '', '', '', '', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '2024-03-15', '44', '2024-03-18', '45', '2024-03-19', 'pngtree-creative-sea-creature-background-image_15627347.jpg-AsSXF.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-EszCM.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-KXZlq.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-8kQ5d.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-ODpOX.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-qdXEe.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-4eaFF.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-Z6e3B.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-z2PNv.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-8DTTK.jpg', 'website.jpg-YqCwj.jpg', 'website.jpg-eALLQ.jpg', 'website.jpg-DHXmm.jpg', 'website.jpg-GzKBU.jpg', 'website.jpg-L8gOD.jpg', 'website.jpg-EDvzT.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-rzPVA.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-vecIt.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-QSrQu.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-iVFSB.jpg', '', '', '', '', '', '0000-00-00', '17'),
(84, '123456', 'cdsadas', 'dasdsadsa', 'dasdsa', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-19', '18-31-35 PM');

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
  `main_img` text NOT NULL,
  `team_one` text NOT NULL,
  `team_two` text NOT NULL,
  `team_three` text NOT NULL,
  `product_one_img` text NOT NULL,
  `product_two_img` text NOT NULL,
  `product_three_img` text NOT NULL,
  `product_four_img` text NOT NULL,
  `product_five_img` text NOT NULL,
  `product_six_img` text NOT NULL,
  `product_seven_img` text NOT NULL,
  `product_eight_img` text NOT NULL,
  `product_nine_img` text NOT NULL,
  `product_ten_img` text NOT NULL,
  `product_eleven_img` text NOT NULL,
  `product_twelve_img` text NOT NULL,
  `product_thirteen_img` text NOT NULL,
  `product_forteen_img` text NOT NULL,
  `product_fifteen_img` text NOT NULL,
  `deal_month_img` text NOT NULL,
  `testimonial_image_a` text NOT NULL,
  `testimonial_image_b` text NOT NULL,
  `testimonial_image_c` text NOT NULL,
  `about_product_img` text NOT NULL,
  `sale_img` text NOT NULL,
  `blog_img_a` text NOT NULL,
  `blog_img_b` text NOT NULL,
  `blog_img_c` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `fruitka_table`
--

INSERT INTO `fruitka_table` (`id`, `mobile_no`, `subtitle`, `main_heading`, `services_a`, `para_a`, `services_b`, `para_b`, `services_c`, `para_c`, `feature_heading`, `feature_title_a`, `feature_para_a`, `feature_title_b`, `feature_para_b`, `feature_title_c`, `feature_para_c`, `feature_title_d`, `feature_para_d`, `our_team`, `our_team_para`, `team_person_a`, `person_desig_a`, `team_person_b`, `person_desig_b`, `team_person_c`, `person_desig_c`, `our_products_heading`, `our_product_para`, `product_one`, `one_product_price`, `product_two`, `two_product_price`, `product_three`, `three_product_price`, `product_four`, `four_product_price`, `product_five`, `five_product_price`, `product_six`, `six_product_price`, `product_seven`, `seven_product_price`, `product_eight`, `eight_product_price`, `product_nine`, `nine_product_price`, `product_ten`, `ten_product_price`, `product_eleven`, `eleven_product_price`, `product_twelve`, `twelve_product_price`, `product_thirteen`, `thirteen_product_price`, `product_forteen`, `forteen_product_price`, `product_fifteen`, `fifteen_product_price`, `discount_price`, `discout_product`, `discount_para`, `testimonial_person_a`, `testimonial_desig_a`, `testimonial_para_a`, `testimonial_person_b`, `testimonial_desig_b`, `testimonial_para_b`, `testimonial_person_c`, `testimonial_desig_c`, `testimonial_para_c`, `advertise_heading`, `advertise_para`, `discount_month`, `discount_percentage`, `our_news`, `our_news_para`, `news_heading_a`, `news_para_a`, `news_heading_b`, `news_para_b`, `news_heading_c`, `news_para_c`, `address_heading`, `complete_address`, `shop_hrs`, `mon_sun_timing`, `contact_heading`, `main_img`, `team_one`, `team_two`, `team_three`, `product_one_img`, `product_two_img`, `product_three_img`, `product_four_img`, `product_five_img`, `product_six_img`, `product_seven_img`, `product_eight_img`, `product_nine_img`, `product_ten_img`, `product_eleven_img`, `product_twelve_img`, `product_thirteen_img`, `product_forteen_img`, `product_fifteen_img`, `deal_month_img`, `testimonial_image_a`, `testimonial_image_b`, `testimonial_image_c`, `about_product_img`, `sale_img`, `blog_img_a`, `blog_img_b`, `blog_img_c`, `date`, `time`) VALUES
(7, '123456', 'guyggsdgsdfg', 'uyguygsgr', 'yguyg', 'uyguyg', 'uygdgs', 'uy', 'guyg', 'iu', 'giu', 'gui', 'gui', 'giu', 'gui', 'giu', 'g', 'iug', 'iu', 'g', 'iug', 'uig', 'iug', 'iug', 'iug', 'fuyfuyf', 'gui', 'fy', 'yf', 'yf', 'y', 'uyf', 'uy', 'fy', 'fu', 'f', 'yuf', 'f', 'uyf', 'yf', 'uyf', 'fyu', 'f', 'uy', 'fuy', 'uyf', 'uyf', 'fuy', 'fuy', 'fu', 'iy', 'yf', 'fyu', 'fuy', 'uyf', 'uyf', 'i', 'fu', 'uyf', 'uy', 'yf', 'uyf', 'uy', 'uyf', 'uy', 'fuy', 'fuy', 'fuy', 'fuy', 'uyf', 'uy', 'fuyf', 'fu', 'yfu', 'uyf', 'uyf', 'uy', 'fuy', 'fuy', 'fuy', 'fuy', 'fuy', 'fu', 'yfu', 'uyf', 'uyf', 'uy', 'fuy', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-13', '16-37-16 PM'),
(8, '123456', 'gjhgj', 'hg', 'g', '', 'hg', 'jhg', 'jhg', 'jh', 'g', 'jh', 'gjh', 'g', 'jhg', 'jhg', 'jh', 'gj', 'hg', 'jhg', 'jh', 'jhg', 'jh', 'hg', 'jhg', 'd', 'gd', 'hgf', 'hfg', 'fty', 'f', 'ytf', 'hg', 'gf', 'hg', 'fh', 'gf', 'hgf', 'hg', 'f', 'htd', 'h', 'dfh', 'hgtf', 'ty', 'd', 'td', 'td', 'hg', 'dfh', 'gd', 'ty', 'dyt', 'hd', 'hg', 'd', 'td', 'yt', 'dyt', 'dyt', 'dyt', 'dy', 'dyt', 'dyt', 'dyt', 'dyt', 'dyt', 'dy', 'ytd', 'yt', 'dyt', 'dy', 'td', 'ytd', 'ytdy', 'tdyt', 'dy', 'ytd', 'ytd', 'dyt', 'dy', 'yt', 'dyt', 'dyt', 'dyt', 'dyt', 'dyt', 'dy', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-04-02', '17-05-36 PM'),
(24, '123456', 'ssssre', 'ncccnccfd', 'ddddgfd', 'ssssgf', 'ddddgfd', 'dddddf', 'dddgfd', 'ddddgfd', 'sddf', 'ddddgf', 'ddddfgd', 'dddgfd', 'eddddgf', ' Custom Boxgfd', 'sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.', 'Quick Refundgfd', 'sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.', 'Our Teamgfd', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.', 'samgfd', 'teachergfd', 'jamgfd', 'monitorgfd', 'tamfgd', 'farmergf', 'Our Products', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.', 'mobilke', '233', 'sddd', '34', 'wd', '23', 'sd', '34', 'ddd', '34', 'fff', 's34', 'ddf', '233', 'dd', '33', 'ddd', '33', 'ssdd', '34', 'dd', '344', 'dd', 'dcc333', 'sd', 'ss', 'sdd', 'ss', 'ssd', 'ss', '23', 'ssdd', 'sdd', 'sddd', 'sddd', 'sddd', '', '', '', 'sddd', '', '', 'We are Fruitkha', 'Etiam vulputate ut augue vel sodales. In sollicitudin neque et massa porttitor vestibulum ac vel nisi. Vestibulum placerat eget dolor sit amet posuere. In ut dolor aliqu', 'sddd', 'ddd', 'ddd', 'ddd', 'dd', 'dd', 'dd', 'dd', 'dd', 'dd', '', '', '', '', '', 'logo_one.jpg-DMeHh.jpg', 'images.jpg-jgVFV.jpg', '', '', 'images.png-Htau4.png', 'images.jpg-kd4zl.jpg', 'logo_one.jpg-sonqM.jpg', 'images (2).jpg-UEn1O.jpg', 'logo_one.jpg-3gjzJ.jpg', 'images (2).jpg-dHuHG.jpg', 'logo_one.jpg-byzkN.jpg', 'images.png-IFZBL.png', 'images (2).jpg-d205A.jpg', 'images.png-L7UuI.png', 'images.jpg-CFnBE.jpg', 'images.jpg-pWvan.jpg', 'images.jpg-t1YUp.jpg', 'logo_l.jpg-LoiM4.jpg', 'images (2).jpg-2ILCj.jpg', 'images.png-tmNLR.png', '', '', '', 'images.png-bkpDU.png', 'images.png-MyORE.png', '', '', '', '2024-03-13', '16-37-50 PM'),
(30, '123456', 'yguyg', 'guyguy', 'guyguy', 'guy', 'guy', 'yguyg', 'uyguyg', 'yguy', 'ijoij', 'ijijh', 'huh', 'guygyu', 'fgyf', 'tyfyt', 'fytf', 'ytf', 'ytf', 'ughu', 'gyuguy', 'yguyg', 'yg', 'yguyg', 'yguyg', 'yguyg', 'yguy', 'uiuh', 'iuh', 'guguyguyg', 'yguy', 'yguyguy', 'yguyguy', 'yguyguy', 'yguyg', 'uhgiuh', 'uhiuh', 'uhiu', 'hiuh', 'huihi', 'uhuh', 'dg', 'gd', 'gd', 'dg', 'gd', 'dg', 'gd', 'dd', 'sdsf', 'sdf', 'f', 'sf', 'f', 'sdf', 'fds', 'fsd', 'fsd', 'fsd', 'fds', 'fs', 'fds', 'fsd', 'sfd', 'fsd', 'fds', 'fsd', 'sf', 'fsd', 'fs', 'sfd', 'fsd', 'fs', 'fsd', 'fsd', 'fsd', 'sfd', 'fds', 'sfd', 'fsd', 'fsd', 'fsd', 'fsd', 'fsd', 'fsd', 'fsd', 'sfd', 'fsd', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-kbSAJ.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-Mbswr.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-CbpOt.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-Z1PnE.jpg', 'website.jpg-qBbWj.jpg', 'website.jpg-P6Yus.jpg', 'website.jpg-CfubM.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-PTjxT.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-c77mq.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-rLTtm.jpg', 'website.jpg-TSm4l.jpg', 'website.jpg-7KuIj.jpg', 'website.jpg-opMo2.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-sPL5z.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-E0Vlk.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-D5raL.jpg', 'website.jpg-ux2Ng.jpg', 'website.jpg-u77l3.jpg', 'website.jpg-lgpD5.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-dg0u0.jpg', '', '', '', '', '', '', '', '', '2024-03-13', '11-38-01 AM'),
(31, '123456', '1', '1', 'yguygsdfisdfoi', '', 'GS', '13', 'uyguyg', 'jkh', 'ijoij', 'ijijh', 'huh', 'guygyu', 'fgyf', 'tyfyt', 'fytf', 'ytf', 'ytf', 'ughu', 'gyuguy', 'yguyg', 'yg', 'yguyg', 'yguyg', 'yguyg', 'yguy', 'uiuh', 'iuh', 'yfcxvxc', 'yguy', 'yguyguy', 'yguyguy', 'yguyguy', 'yguyg', 'uhgiuh', 'uhiuh', 'uhiu', 'hiuh', 'huihi', 'uhuh', 'dg', 'gd', 'gd', 'dg', 'gd', 'dg', 'fuyasddD', 'dd', 'sdsf', 'sdf', 'f', 'sf', 'f', 'sdf', 'fds', 'fsd', 'fsd', 'fsd', 'fds', 'fs', 'fds', 'fsd', 'sfd', 'hkj', 'fds', 'fsd', 'kj', 'fsd', 'fs', 'kjh', 'fsd', 'fs', 'fsd', 'fsd', 'fsd', 'sfd', 'fds', 'sfd', 'gy', 'fsd', 'das', 'ade', 'wqe', 'qwe', 'qwe', 'qwe', 'qwe', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-13', '11-51-42 AM'),
(35, '123456', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-ejJIl.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-xw4bN.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-nba91.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-cOJ84.jpg', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-upVdn.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-7I486.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-q71DB.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-Qh9Km.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-VRpMz.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-TDp4T.jpg', '', '', '', '2024-03-13', '12-12-03 PM'),
(36, '123456', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'download.jpg-aCWgw.jpg', 'business-man-cartoon-character-vector.jpg-b51Xo.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-kUnpi.jpg', 'stock-photo-illustration-businessman-icon.jpg-cQO8Z.jpg', 'strawberries-3359755_640.jpg-yBMK3.jpg', 'strawberries-3359755_640.jpg-PhMp7.jpg', 'strawberries-3359755_640.jpg-VICSF.jpg', 'strawberries-3359755_640.jpg-X4ofq.jpg', 'strawberries-3359755_640.jpg-8E8q1.jpg', 'strawberries-3359755_640.jpg-nqZvv.jpg', 'strawberries-3359755_640.jpg-i5NY2.jpg', 'strawberries-3359755_640.jpg-MydiD.jpg', 'strawberries-3359755_640.jpg-QJj5B.jpg', 'strawberries-3359755_640.jpg-vB8gT.jpg', 'strawberries-3359755_640.jpg-o0x6Z.jpg', 'strawberries-3359755_640.jpg-y3ude.jpg', 'strawberries-3359755_640.jpg-VCCF5.jpg', 'strawberries-3359755_640.jpg-n3kfa.jpg', 'strawberries-3359755_640.jpg-XKv90.jpg', 'strawberries-3359755_640.jpg-TgeXP.jpg', '', '', '', '', '', '', '', '', '2024-03-13', '12-19-21 PM'),
(37, '123456', 'dfsfds', 'dsfsfd', 'fdsfds', 'fds', 'fdsfds', 'fdfds', 'dfs', 'fdsfds', 'fds', 'fds', 'fds', 'fds', 'fds', 'fds', 'fds', 'fds', 'fds', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-13', '16-58-07 PM'),
(38, '123456', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '0f6265fe8dc448b8f032f161db77c033.jpg-pIKEy.jpg', 'fb25073e7ab5b74b434241a56923c945.jpg-IUdpv.jpg', 'c0a0077f1c0cae02626f8f8281f0df35.jpg-MSznF.jpg', '2c947bcaf6ca4b1c37f44f9cff180d01.jpg-URoQ9.jpg', 'images.png-RX2uV.png', 'download.png-p86Fs.png', 'b362e8f550bf78fdc31d5be61e947d2c.jpg-PTong.jpg', '2a8bf37f6f3167e17c02c93fc3e1c760.jpg-61Y2b.jpg', 'nine.png-Nr7h5.png', 'download (1).png-9aBrN.png', 'download (1).png-Fk9D3.png', 'download.png-dee04.png', 'download.png-rGeBE.png', 'download (1).png-z4eUl.png', 'download (1).png-MgSYS.png', 'download.png-fscti.png', 'dfa.jpg-Ydhgx.jpg', 'dfa.jpg-HuNwn.jpg', 'dfa.jpg-pPt8k.jpg', 'strawberries-3359755_640.jpg-SOGTq.jpg', '', '', '', '', '', '', '', '', '2024-03-13', '17-17-59 PM'),
(39, '123456', 'e', 'fs', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-13', '17-18-29 PM'),
(40, '123456', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13-13', '14', '15', '16', '17', '18', '19', '20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', '61', '62', '63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '78', '80', '81', '82', '83', '84', '85', '86', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-u47HU.jpg', 'website.jpg-dfzxM.jpg', 'website.jpg-E1MKw.jpg', 'website.jpg-WqakD.jpg', 'strawberries-3359755_640.jpg-UIXPG.jpg', 'strawberries-3359755_640.jpg-bvjoX.jpg', 'strawberries-3359755_640.jpg-rRMco.jpg', 'strawberries-3359755_640.jpg-oAgbG.jpg', 'strawberries-3359755_640.jpg-NS6TJ.jpg', 'strawberries-3359755_640.jpg-JAlwi.jpg', 'strawberries-3359755_640.jpg-AJB1H.jpg', 'strawberries-3359755_640.jpg-ENGnn.jpg', 'strawberries-3359755_640.jpg-9R1sh.jpg', 'strawberries-3359755_640.jpg-j9wZv.jpg', 'strawberries-3359755_640.jpg-KaX0G.jpg', 'strawberries-3359755_640.jpg-vkAVi.jpg', 'strawberries-3359755_640.jpg-nypPt.jpg', 'strawberries-3359755_640.jpg-FsbfF.jpg', 'strawberries-3359755_640.jpg-0NbnX.jpg', 'pngtree-creative-sea-creature-background-image_15627347.jpg-qIitB.jpg', '', '', '', '', '', '', '', '', '2024-03-18', '12-48-09 PM'),
(42, '123456', 'czxcxz', 'cxzcxz', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-19', '18-32-33 PM'),
(43, '123456', 'xzxzzxc', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-19', '18-33-17 PM');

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
  `breakfast_title_a` text NOT NULL,
  `breakfast_title_b` text NOT NULL,
  `breakfast_title_c` text NOT NULL,
  `breakfast_title_d` text NOT NULL,
  `breakfast_box_b` text NOT NULL,
  `breakfast_box_c` text NOT NULL,
  `breakfast_box_e` text NOT NULL,
  `breakfast_box_f` text NOT NULL,
  `breakfast_box_h` text NOT NULL,
  `breakfast_box_i` text NOT NULL,
  `breakfast_box_k` text NOT NULL,
  `breakfast_box_l` text NOT NULL,
  `cu_name` text NOT NULL,
  `cu_email` text NOT NULL,
  `cu_date` text NOT NULL,
  `cu_people` text NOT NULL,
  `special_request` text NOT NULL,
  `team_one_a` text NOT NULL,
  `team_one_b` text NOT NULL,
  `team_two_a` text NOT NULL,
  `team_two_b` text NOT NULL,
  `team_three_a` text NOT NULL,
  `team_three_b` text NOT NULL,
  `teteam_four_a` text NOT NULL,
  `teteam_four_b` text NOT NULL,
  `testimonial_one_b` text NOT NULL,
  `testimonial_one_c` text NOT NULL,
  `testimonial_one_d` text NOT NULL,
  `testimonial_two_b` text NOT NULL,
  `testimonial_two_c` text NOT NULL,
  `testimonial_two_d` text NOT NULL,
  `contact_a` text NOT NULL,
  `contact_b` text NOT NULL,
  `contact_c` text NOT NULL,
  `opening_a` text NOT NULL,
  `opening_b` text NOT NULL,
  `back_img` text NOT NULL,
  `about_img_a` text NOT NULL,
  `about_img_b` text NOT NULL,
  `about_img_c` text NOT NULL,
  `about_img_d` text NOT NULL,
  `item_img_a` text NOT NULL,
  `item_img_b` text NOT NULL,
  `item_img_c` text NOT NULL,
  `item_img_d` text NOT NULL,
  `team_img_a` text NOT NULL,
  `team_img_b` text NOT NULL,
  `team_img_c` text NOT NULL,
  `team_img_d` text NOT NULL,
  `testimonial_img` text NOT NULL,
  `testimonial_img_a` text NOT NULL,
  `date` date NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotal_restoran`
--

INSERT INTO `hotal_restoran` (`id`, `mobile_no`, `box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_title_a`, `breakfast_title_b`, `breakfast_title_c`, `breakfast_title_d`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_k`, `breakfast_box_l`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_two_a`, `team_two_b`, `team_three_a`, `team_three_b`, `teteam_four_a`, `teteam_four_b`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `back_img`, `about_img_a`, `about_img_b`, `about_img_c`, `about_img_d`, `item_img_a`, `item_img_b`, `item_img_c`, `item_img_d`, `team_img_a`, `team_img_b`, `team_img_c`, `team_img_d`, `testimonial_img`, `testimonial_img_a`, `date`, `time`) VALUES
(1, '123456', 'adadd', 'asfasdzsdf', 'hkjh', 'kjh', 'kj', 'hkj', 'h', 'kjh', 'kj', 'hk', 'jh', 'kj', 'hkj', 'h', '', '', '', '', '', 'h', '', 'kj', '', 'jh', '', 'kj', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-18', '12-49-46 PM'),
(2, '123456', 'jhjkh', 'jhjkhkj', 'jhkjh', 'jh', 'kjh', 'kjh', 'kjh', 'jk', 'hj', 'kh', 'jkh', 'jk', 'hjk', 'hj', '', '', '', '', '76', '876', '87', '687', '786', '78', '6', '876', 'vnvhbv', 'm@gmail.com', '03/09/2024 6:20 PM', '3', 'sdc', 'gjhgj', 'hgj', 'h', 'gh', 'hgjhgjh', 'jghjg', 'gjhg', 'hgjh', 'jh', 'gjh', 'gj', 'jhg', 'jh', 'gjh', 'jhg', 'h', 'gh', 'jh', 'gjh', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-09', '18-48-03 PM'),
(3, '123456', 'gjg', 'jh', 'gjh', 'g', 'jhg', 'jhg', 'jh', 'gj', 'hg', 'jhg', 'jh', 'gj', 'hg', 'jhg', '', '', 'jk', 'kjh', '', 'kj', '', 'jh', '', 'h', '', 'h', 'hkj', 'hkjh@gmail.com', '', '1', 'hk', 'j', 'gjk', 'g', 'hg', 'h', 'ghj', 'jh', 'gjh', 'hgj', 'hg', 'jhg', 'jhg', 'h', 'j', 'jh', 'g', '', 'h', 'gjh', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-04-02', '17-06-40 PM'),
(9, '123456', 'das', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-13', '15-45-10 PM'),
(10, '123456', 'du', 'guyh', 'zc', 'czx', 'vds', 'vds', 'z CX', 'a', 'ad', 'x z', 'sad', 'dsa', 'das', 'DA', 'DAx', 'asd', 'cas', 'csa', '321', 'dsa', '432', 'sac', '4123', 'cas', '-4231', 'acs', '432', 'vhg@gmail.com', '03/13/2024 3:46 PM', '2', '324', '342', '234', 'fsd', 'ds', 'fsd', 'sdf', 'fs', 'fsa', 'rweq', 'rwq', 'rwe', 'rwe', 'rwqe', 'rwe', 'rwe', 'rew', 'dsf', 'df', 'sad', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-yFzU4.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-5Ta3F.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-glg57.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-8KS9l.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-ZpxF9.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-7wjFS.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-xVzJP.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-75V3w.jpg', 'pngtree-landscape-jpg-wallpapers-free-download-image_2573540.jpg-fdClc.jpg', 'stock-photo-illustration-businessman-icon.jpg-UGKWQ.jpg', 'stock-photo-illustration-businessman-icon.jpg-JddUF.jpg', 'stock-photo-illustration-businessman-icon.jpg-O2zOV.jpg', 'stock-photo-illustration-businessman-icon.jpg-9TvNV.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-M2Scn.jpg', 'depositphotos_237795810-stock-illustration-unknown-person-silhouette-profile-picture.jpg-i0pPH.jpg', '2024-03-13', '15-47-05 PM'),
(11, '123456', 'fdsaweqewwqwq', 'fdsdsaddasdasdadas', 'fds', 'fds', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 's', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-13', '17-14-56 PM'),
(12, '123456', 'cvzxczx', 'czxcxzcxz', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '1', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-19', '18-32-12 PM');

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
(26, 'yash', '123456789', 'yash@g.c', '2024-02-22', 'on', 'pass', '2024-02-22', '11-03-13'),
(27, 'utkarsha', '123456789', 'yash@g.c', '2001-01-01', 'on', 'pass', '2024-02-22', '11-03-54'),
(28, 'admin4123@gmail.com', '123456', 'a@gmail.com', '2024-03-07', 'on', '321', '2024-03-06', '11-02-00'),
(29, 'admin', '123456', 'a@gmail.com', '2024-03-07', 'on', '321', '2024-03-06', '11-02-22'),
(30, 'templater', '123789', 't@gmail.com', '2024-03-15', 'on', '321', '2024-03-06', '15-50-24'),
(31, 'admin', '123987', 'a@gmail.com', '2024-03-13', 'on', '101', '2024-03-06', '15-56-52'),
(32, 'admin4123@gmail.com', '123987', 'codecraft@gmail.com', '2024-03-21', 'on', '123', '2024-03-09', '16-13-44'),
(33, 'asSA', '123987', 'a@gmail.com', '2024-03-05', 'on', '101', '2024-03-13', '17-52-27'),
(34, 'sda', '123456', 'd', '2024-03-20', 'on', '321', '2024-03-14', '11-20-26'),
(35, 'agent4', '123456', 'codecraft@gmail.com', '4444-04-04', 'on', '321', '2024-03-14', '12-42-48');

-- --------------------------------------------------------

--
-- Table structure for table `sport_fit`
--

CREATE TABLE `sport_fit` (
  `id` int(11) NOT NULL,
  `mobile_no` text NOT NULL,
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
  `back_img` text NOT NULL,
  `about_img` text NOT NULL,
  `testi_a` text NOT NULL,
  `testi_b` text NOT NULL,
  `testi_c` text NOT NULL,
  `galary_a` text NOT NULL,
  `galary_b` text NOT NULL,
  `galary_c` text NOT NULL,
  `galary_d` text NOT NULL,
  `galary_e` text NOT NULL,
  `blog_a` text NOT NULL,
  `blog_b` text NOT NULL,
  `blog_c` text NOT NULL,
  `date` text NOT NULL,
  `time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `sport_fit`
--

INSERT INTO `sport_fit` (`id`, `mobile_no`, `main_heading`, `main_para`, `title_a`, `para_a`, `title_b`, `para_b`, `title_c`, `para_c`, `about_title`, `about_heading`, `about_para`, `testimonial_name_a`, `testimonial_title_a`, `testimonial_para_a`, `testimonial_name_b`, `testimonial_title_b`, `testimonial_para_b`, `testimonial_name_c`, `testimonial_title_c`, `testimonial_para_c`, `our_courses`, `our_course_title_a`, `our_course_para_a`, `our_course_title_b`, `our_course_para_b`, `our_course_title_c`, `our_course_para_c`, `our_course_title_d`, `our_course_para_d`, `our_course_title_e`, `our_course_para_e`, `our_course_title_f`, `our_course_para_f`, `blog_heading`, `blog_title_a`, `blog_post_a`, `blog_title_b`, `blog_post_b`, `blog_title_c`, `blog_post_c`, `back_img`, `about_img`, `testi_a`, `testi_b`, `testi_c`, `galary_a`, `galary_b`, `galary_c`, `galary_d`, `galary_e`, `blog_a`, `blog_b`, `blog_c`, `date`, `time`) VALUES
(5, '123456', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '14', '18', '19', '20-20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-18', '12-48-38 PM'),
(6, '123456', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20-20', '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-03-07', '12-07-22 PM'),
(7, '123456', 'yguyguyg', 'HELLO', 'ghfjhg', 'jhg', 'gjh', 'g', 'gjh', 'gj', 'jh', 'gjh', 'gj', 'gjh', 'gj', 'hg', 'gjh', 'gj', 'hgj', 'jhg', 'jh', 'gjh', 'hg', 'jhg', 'jh', 'gjh', 'gj', 'hg', 'jh', 'gjh', 'gj', 'hg', 'jhg', 'hj', 'gj', 'hg', 'gjh', 'gj', 'jhg', 'jhg', 'y', 'fyutf', '', '', '', '', '', '', '', '', '', '', '', '', '', '2024-04-02', '17-07-18 PM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fruitka_table`
--
ALTER TABLE `fruitka_table`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `fruitka_table`
--
ALTER TABLE `fruitka_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `hotal_restoran`
--
ALTER TABLE `hotal_restoran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `sport_fit`
--
ALTER TABLE `sport_fit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
