<?php
	require_once('lib/functions.php');
	$db		=	new class_functions();
	
	$flag	=	0;
		$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}
$res_edit_id="";
    if(isset($_GET['edit_id']))
   {
      $res_edit_id =  $_GET['edit_id'];
      $_SESSION['edit_id'] =  $res_edit_id;
   }
   else if(isset($_SESSION['edit_id']))
   {
      $res_edit_id =  $_SESSION['edit_id'];
   }

	if(isset($_POST['submit_btn']))
	{  
		$subtitle 	  	= $_POST['subtitle'];
		$main_heading 	  	= $_POST['main_heading'];
		$services_a 	  	= $_POST['services_a'];
		$para_a 	  	= $_POST['para_a'];
		$services_b 	= $_POST['services_b'];
		$para_b 	  	= $_POST['para_b'];
		$services_c 	  	= $_POST['services_c'];
		$para_c 	  	= $_POST['para_c'];


		$feature_heading 	  	= $_POST['feature_heading'];
		$feature_title_a 	  	= $_POST['feature_title_a'];
		$feature_para_a 	  	= $_POST['feature_para_a'];
		$feature_title_b 	  	= $_POST['feature_title_b'];
		$feature_para_b 	  	= $_POST['feature_para_b'];
		$feature_title_c 	  	= $_POST['feature_title_c'];
		$feature_para_c 	  	= $_POST['feature_para_c'];
		$feature_title_d 	  	= $_POST['feature_title_d'];
		$feature_para_d 	  	= $_POST['feature_para_d'];

		$our_team 	  	        = $_POST['our_team'];
		$our_team_para 	  	    = $_POST['our_team_para'];
		$team_person_a 	  	    = $_POST['team_person_a'];
		$person_desig_a 	  	= $_POST['person_desig_a'];
		$team_person_b 	  	     = $_POST['team_person_b'];
		$person_desig_b 	  	= $_POST['person_desig_b'];
		$team_person_c 	  	     = $_POST['team_person_c'];
		$person_desig_c 	  	= $_POST['person_desig_c'];
		$our_products_heading 	  	= $_POST['our_products_heading'];
		$our_product_para 	  	= $_POST['our_product_para'];
		$product_one 	  	    = $_POST['product_one'];
		$one_product_price 	  	= $_POST['one_product_price'];
		$product_two 	  	    = $_POST['product_two'];
		$two_product_price 	  	= $_POST['two_product_price'];
		$product_three 	  	    = $_POST['product_three'];
		$three_product_price =$_POST['three_product_price'];
		$product_four 	= $_POST['product_four'];
		$four_product_price 	  	= $_POST['four_product_price'];
		$product_five 	  	= $_POST['product_five'];
		$five_product_price 	  	= $_POST['five_product_price'];
		$product_six 	  	= $_POST['product_six'];
		$six_product_price 	  	= $_POST['six_product_price'];
		$product_seven 	  	= $_POST['product_seven'];
		$seven_product_price 	  	= $_POST['seven_product_price'];
		$product_eight 	  	= $_POST['product_eight'];
		$eight_product_price 	  	= $_POST['eight_product_price'];
		$product_nine 	  	= $_POST['product_nine'];
		$nine_product_price 	  	= $_POST['nine_product_price'];
		$product_ten	  	= $_POST['product_ten'];
		$ten_product_price 	  	= $_POST['ten_product_price'];
		
		$eight_product_price 	  	= $_POST['eight_product_price'];
		$product_eleven	  	= $_POST['product_eleven'];
		$eleven_product_price 	  	= $_POST['eleven_product_price'];
		$product_twelve	  	= $_POST['product_twelve'];
		$twelve_product_price 	  	= $_POST['twelve_product_price'];
		$product_thirteen	  	= $_POST['product_thirteen'];
		$thirteen_product_price 	  	= $_POST['thirteen_product_price'];
		$product_forteen	  	= $_POST['product_forteen'];
		$forteen_product_price 	  	= $_POST['forteen_product_price'];
		$product_fifteen	  	= $_POST['product_fifteen'];
		$fifteen_product_price 	  	= $_POST['fifteen_product_price'];


		$discount_price 	  	= $_POST['discount_price'];
		$discout_product 	  	= $_POST['discout_product'];
		$discount_para 	  	= $_POST['discount_para'];
		$testimonial_person_a 	  	= $_POST['testimonial_person_a'];
		$testimonial_desig_a 	= $_POST['testimonial_desig_a'];
		$testimonial_para_a 	  	= $_POST['testimonial_para_a'];
		$testimonial_person_b 	  	= $_POST['testimonial_person_b'];
		$testimonial_desig_b 	= $_POST['testimonial_desig_b'];
		$testimonial_para_b 	  	= $_POST['testimonial_para_b'];
		$testimonial_person_c 	  	= $_POST['testimonial_person_c'];
		$testimonial_desig_c	= $_POST['testimonial_desig_c'];
		$testimonial_para_c	  	= $_POST['testimonial_para_c'];

		$advertise_heading 	  	= $_POST['advertise_heading'];
		$advertise_para 	  	= $_POST['advertise_para'];
		$discount_month 	  	= $_POST['discount_month'];
		$discount_percentage 	  	= $_POST['discount_percentage'];
		$our_news 	  	= $_POST['our_news'];
		$our_news_para 	  	= $_POST['our_news_para'];
		$news_heading_a 	  	= $_POST['news_heading_a'];
		$news_para_a 	  	= $_POST['news_para_a'];
		$news_heading_b	  	= $_POST['news_heading_b'];
		$news_para_b 	  	= $_POST['news_para_b'];
		$news_heading_c 	  	= $_POST['news_heading_c'];
		$news_para_c 	  	= $_POST['news_para_c'];
		
		$address_heading 	  	= $_POST['address_heading'];
		$complete_address 	  	= $_POST['complete_address'];
		$shop_hrs 	  	= $_POST['shop_hrs'];
		$mon_sun_timing 	  	= $_POST['mon_sun_timing'];
		$contact_heading 	  	= $_POST['contact_heading'];
		if($db->update_ecommerce_data($current_login_id,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d,$feature_para_d, $our_team,$our_team_para,$team_person_a,$person_desig_a,$team_person_b,$person_desig_b,$team_person_c,$person_desig_c,$our_products_heading,$our_product_para, $product_one, $one_product_price,$product_two,$two_product_price,$product_three,$three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten,$ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen,$thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing,$contact_heading,$res_edit_id))
			{
				$flag = 1;
			}
		
	}
	$users_data = array();
$users_data = $db->get_ecommerce_details($res_edit_id);
//print_r($users_data);
if(!empty($users_data))
{
	$res_edit_id	=$users_data['id'];
		$subtitle 	  	= $users_data['subtitle'];
		$main_heading 	  	= $users_data['main_heading'];
		$services_a 	  	= $users_data['services_a'];
		$para_a 	  	= $users_data['para_a'];
		$services_b 	= $users_data['services_b'];
		$para_b 	  	= $users_data['para_b'];
		$services_c 	  	= $users_data['services_c'];
		$para_c 	  	= $users_data['para_c'];


		$feature_heading 	  	= $users_data['feature_heading'];
		$feature_title_a 	  	= $users_data['feature_title_a'];
		$feature_para_a 	  	= $users_data['feature_para_a'];
		$feature_title_b 	  	= $users_data['feature_title_b'];
		$feature_para_b 	  	= $users_data['feature_para_b'];
		$feature_title_c 	  	= $users_data['feature_title_c'];
		$feature_para_c 	  	= $users_data['feature_para_c'];
		$feature_title_d 	  	= $users_data['feature_title_d'];
		$feature_para_d 	  	= $users_data['feature_para_d'];

		$our_team 	  	        = $users_data['our_team'];
		$our_team_para 	  	    = $users_data['our_team_para'];
		$team_person_a 	  	    = $users_data['team_person_a'];
		$person_desig_a 	  	= $users_data['person_desig_a'];
		$team_person_b 	  	     = $users_data['team_person_b'];
		$person_desig_b 	  	= $users_data['person_desig_b'];
		$team_person_c 	  	     = $users_data['team_person_c'];
		$person_desig_c 	  	= $users_data['person_desig_c'];
		$our_products_heading 	  	= $users_data['our_products_heading'];
		$our_product_para 	  	= $users_data['our_product_para'];
		$product_one 	  	    = $users_data['product_one'];
		$one_product_price 	  	= $users_data['one_product_price'];
		$product_two 	  	    = $users_data['product_two'];
		$two_product_price 	  	= $users_data['two_product_price'];
		$product_three 	  	    = $users_data['product_three'];
		$three_product_price =$users_data['three_product_price'];
		$product_four 	= $users_data['product_four'];
		$four_product_price 	  	= $users_data['four_product_price'];
		$product_five 	  	= $users_data['product_five'];
		$five_product_price 	  	= $users_data['five_product_price'];
		$product_six 	  	= $users_data['product_six'];
		$six_product_price 	  	= $users_data['six_product_price'];
		$product_seven 	  	= $users_data['product_seven'];
		$seven_product_price 	  	= $users_data['seven_product_price'];
		$product_eight 	  	= $users_data['product_eight'];
		$eight_product_price 	  	= $users_data['eight_product_price'];
		$product_nine 	  	= $users_data['product_nine'];
		$nine_product_price 	  	= $users_data['nine_product_price'];
		$product_ten	  	= $users_data['product_ten'];
		$ten_product_price 	  	= $users_data['ten_product_price'];
		
		$eight_product_price 	  	= $users_data['eight_product_price'];
		$product_eleven	  	= $users_data['product_eleven'];
		$eleven_product_price 	  	= $users_data['eleven_product_price'];
		$product_twelve	  	= $users_data['product_twelve'];
		$twelve_product_price 	  	= $users_data['twelve_product_price'];
		$product_thirteen	  	= $users_data['product_thirteen'];
		$thirteen_product_price 	  	= $users_data['thirteen_product_price'];
		$product_forteen	  	= $users_data['product_forteen'];
		$forteen_product_price 	  	= $users_data['forteen_product_price'];
		$product_fifteen	  	= $users_data['product_fifteen'];
		$fifteen_product_price 	  	= $users_data['fifteen_product_price'];


		$discount_price 	  	= $users_data['discount_price'];
		$discout_product 	  	= $users_data['discout_product'];
		$discount_para 	  	= $users_data['discount_para'];
		$testimonial_person_a 	  	= $users_data['testimonial_person_a'];
		$testimonial_desig_a 	= $users_data['testimonial_desig_a'];
		$testimonial_para_a 	  	= $users_data['testimonial_para_a'];
		$testimonial_person_b 	  	= $users_data['testimonial_person_b'];
		$testimonial_desig_b 	= $users_data['testimonial_desig_b'];
		$testimonial_para_b 	  	= $users_data['testimonial_para_b'];
		$testimonial_person_c 	  	= $users_data['testimonial_person_c'];
		$testimonial_desig_c	= $users_data['testimonial_desig_c'];
		$testimonial_para_c	  	= $users_data['testimonial_para_c'];

		$advertise_heading 	  	= $users_data['advertise_heading'];
		$advertise_para 	  	= $users_data['advertise_para'];
		$discount_month 	  	= $users_data['discount_month'];
		$discount_percentage 	  	= $users_data['discount_percentage'];
		$our_news 	  	= $users_data['our_news'];
		$our_news_para 	  	= $users_data['our_news_para'];
		$news_heading_a 	  	= $users_data['news_heading_a'];
		$news_para_a 	  	= $users_data['news_para_a'];
		$news_heading_b	  	= $users_data['news_heading_b'];
		$news_para_b 	  	= $users_data['news_para_b'];
		$news_heading_c 	  	= $users_data['news_heading_c'];
		$news_para_c 	  	= $users_data['news_para_c'];
		
		$address_heading 	  	= $users_data['address_heading'];
		$complete_address 	  	= $users_data['complete_address'];
		$shop_hrs 	  	= $users_data['shop_hrs'];
		$mon_sun_timing 	  	= $users_data['mon_sun_timing'];
		$contact_heading 	  	= $users_data['contact_heading'];
		$main_img	  	= $users_data['main_img'];
		$team_one 	  	= $users_data['team_one'];
		$team_two 	  	= $users_data['team_two'];
		$team_three 	  	= $users_data['team_three'];
		$product_one_img= $users_data['product_one_img'];
		$product_two_img=$users_data['product_two_img'];
      $product_three_img=$users_data['product_three_img'];
      $product_four_img=$users_data['product_four_img'];
      $product_five_img=$users_data['product_five_img'];
      $product_six_img= $users_data['product_six_img'];
		$product_seven_img=$users_data['product_seven_img'];
      $product_eight_img=$users_data['product_eight_img'];
      $product_nine_img=$users_data['product_nine_img'];
      $product_ten_img=$users_data['product_ten_img']; 
      $product_eleven_img= $users_data['product_eleven_img'];
		$product_twelve_img=$users_data['product_twelve_img'];
		$product_thirteen_img=$users_data['product_thirteen_img'];
		$product_forteen_img=$users_data['product_forteen_img'];
		$product_fifteen_img=$users_data['product_fifteen_img'];
		
		 $deal_month_img=$users_data['deal_month_img'];
		 $testimonial_image_a=$users_data['testimonial_image_a'];
      $testimonial_image_b=$users_data['testimonial_image_b'];
      $testimonial_image_c=$users_data['testimonial_image_c'];
      $about_product_img=$users_data['about_product_img'];
		$sale_img=$users_data['sale_img'];
      $blog_img_a=$users_data['blog_img_a'];
      $blog_img_b=$users_data['blog_img_b'];
      $blog_img_c=$users_data['blog_img_c'];
     
		
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<!-- title -->
	<title>Fruitkha</title>

	<!-- favicon -->
	<link rel="shortcut icon" type="image/png" href="assets/img/favicon.png">
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<!-- fontawesome -->
	<link rel="stylesheet" href="assets/css/all.min.css">
	<!-- bootstrap -->
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<!-- owl carousel -->
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<!-- magnific popup -->
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<!-- animate css -->
	<link rel="stylesheet" href="assets/css/animate.css">
	<!-- mean menu css -->
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<!-- main style -->
	<link rel="stylesheet" href="assets/css/main.css">
	<!-- responsive -->
	<link rel="stylesheet" href="assets/css/responsive.css">

</head>
<body>
	 <?php
            
                if($flag == 1)
                {
            ?>
                <div class="mb-3 alert alert-left alert-success alert-dismissible fade show" role="alert" style="width:80%; margin:auto; margin-top:25px;">
                    <span> Record Updated Successfully</span>
                    <button type="submit" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <script> 
                alert ("Record Updated Successfully");
                window.location = "report.php"
                </script>
            <?php
                }
            ?>

	
	<!-- header -->
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="index.html">
								<img src="assets/img/logo.png" alt="">
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								<li class="current-list-item"><a href="#">Home</a>
									<ul class="sub-menu">
										<li><a href="index.html">Static Home</a></li>
										<li><a href="index_2.html">Slider Home</a></li>
									</ul>
								</li>
								<li><a href="about.html">About</a></li>
								<li><a href="#">Pages</a>
									<ul class="sub-menu">
										<li><a href="404.html">404 page</a></li>
										<li><a href="about.html">About</a></li>
										<li><a href="cart.html">Cart</a></li>
										<li><a href="checkout.html">Check Out</a></li>
										<li><a href="contact.html">Contact</a></li>
										<li><a href="news.html">News</a></li>
										<li><a href="shop.html">Shop</a></li>
									</ul>
								</li>
								<li><a href="news.html">News</a>
									<ul class="sub-menu">
										<li><a href="news.html">News</a></li>
										<li><a href="single-news.html">Single News</a></li>
									</ul>
								</li>
								<li><a href="contact.html">Contact</a></li>
								<li><a href="shop.html">Shop</a>
									<ul class="sub-menu">
										<li><a href="shop.html">Shop</a></li>
										<li><a href="checkout.html">Check Out</a></li>
										<li><a href="single-product.html">Single Product</a></li>
										<li><a href="cart.html">Cart</a></li>
									</ul>
								</li>
								<li>
									<div class="header-icons">
										<a class="shopping-cart" href="cart.html"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->
	
	<!-- search area -->
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>Search For:</h3>
							<input type="text" placeholder="Keywords">
							<button type="submit">Search <i class="fas fa-search"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search area -->

	<!-- hero area -->
<form action="Edit_eco.php" method="POST" enctype="multipart/form-data">
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="index.html">
								<img src="assets/img/logo.png" alt="">
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								<li class="current-list-item"><a href="#">Home</a>
									<ul class="sub-menu">
										<li><a href="index.html">Static Home</a></li>
										<li><a href="index_2.html">Slider Home</a></li>
									</ul>
								</li>
								<li><a href="about.html">About</a></li>
								<li><a href="#">Pages</a>
									<ul class="sub-menu">
										<li><a href="404.html">404 page</a></li>
										<li><a href="about.html">About</a></li>
										<li><a href="cart.html">Cart</a></li>
										<li><a href="checkout.html">Check Out</a></li>
										<li><a href="contact.html">Contact</a></li>
										<li><a href="news.html">News</a></li>
										<li><a href="shop.html">Shop</a></li>
									</ul>
								</li>
								<li><a href="news.html">News</a>
									<ul class="sub-menu">
										<li><a href="news.html">News</a></li>
										<li><a href="single-news.html">Single News</a></li>
									</ul>
								</li>
								<li><a href="contact.html">Contact</a></li>
								<li><a href="shop.html">Shop</a>
									<ul class="sub-menu">
										<li><a href="shop.html">Shop</a></li>
										<li><a href="checkout.html">Check Out</a></li>
										<li><a href="single-product.html">Single Product</a></li>
										<li><a href="cart.html">Cart</a></li>
									</ul>
								</li>
								<li>
									<div class="header-icons">
										<a class="shopping-cart" href="cart.html"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->
	
	<!-- search area 
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>Search For:</h3>
							<input type="text" placeholder="Keywords">
							<button type="submit">Search <i class="fas fa-search"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search area -->

	<!-- hero area -->
	<div class="hero-area hero-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 offset-lg-2 text-center">
					<div class="hero-text">
						<div class="hero-text-tablecell">
							<p class="subtitle"><?php echo $main_heading; ?></p>
							<h1><?php echo $subtitle; ?></h1>
							<div class="contact-form">
								<input type="text" name="subtitle" value="<?php echo $subtitle; ?>">
							</div>
							<div class="contact-form">
								<input type="text" name="main_heading" value="<?php echo $main_heading; ?>">
							</div>
							<div class="hero-btns">
								<a href="shop.html" class="boxed-btn">Fruit Collection</a>
								<a href="contact.html" class="bordered-btn">Contact Us</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end hero area -->

	<!-- features list section -->
	<div class="list-section pt-80 pb-80">
		<div class="container">

			<div class="row">
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-shipping-fast"></i>
						</div>
						<div class="content">
							<h3><?php echo $main_heading; ?></h3>
							<p>When order over $75</p>
							<div class="contact-form">
								<input type="text" name="services_a" value="<?php echo $services_a; ?>">
							</div>
							<div class="contact-form">
								<input type="text" name="para_a" value="<?php echo $para_a; ?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-phone-volume"></i>
						</div>
						<div class="content">
							<h3>24/7 Support</h3>
							<p>Get support all day</p>
							<div class="contact-form">
								<input type="text" name="services_b"value="<?php echo $services_b; ?>">
							</div>
							<div class="contact-form">
								<input type="text" name="para_b"value="<?php echo $para_b; ?>">
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="list-box d-flex justify-content-start align-items-center">
						<div class="list-icon">
							<i class="fas fa-sync"></i>
						</div>
						<div class="content">
							<h3>Refund</h3>
							<p>Get refund within 3 days!</p>
							<div class="contact-form">
								<input type="text" name="services_c"value="<?php echo $services_c; ?>">
							</div>
							<div class="contact-form">
								<input type="text" name="para_c"value="<?php echo $para_c; ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!-- end features list section -->

	<!-- featured section -->
	<div class="feature-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-7">
					<div class="featured-text">
						<h2 class="pb-3">Why <span class="orange-text">Fruitkha</span></h2>
						<div class="contact-form">
								<input type="text" name="feature_heading"value="<?php echo $feature_heading; ?>">
							</div>
						<div class="row">
							<div class="col-lg-6 col-md-6 mb-4 mb-md-5">
								<div class="list-box d-flex">
									<div class="list-icon">
										<i class="fas fa-shipping-fast"></i>
									</div>
									<div class="content">
										<h3>Home Delivery</h3>
										
										<p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
										<div class="contact-form">
								         <input type="text" name="feature_title_a"value="<?php echo $feature_title_a; ?>">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_a"value="<?php echo $feature_para_a; ?>">
							           </div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 mb-5 mb-md-5">
								<div class="list-box d-flex">
									<div class="list-icon">
										<i class="fas fa-money-bill-alt"></i>
									</div>
									<div class="content">
										<h3>Best Price</h3>
										<p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
										<div class="contact-form">
								         <input type="text" name="feature_title_b"value="<?php echo $feature_title_b; ?>">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_b"value="<?php echo $feature_para_b; ?>">
							           </div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6 mb-5 mb-md-5">
								<div class="list-box d-flex">
									<div class="list-icon">
										<i class="fas fa-briefcase"></i>
									</div>
									<div class="content">
										<h3>Custom Box</h3>
										<p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
										<div class="contact-form">
								         <input type="text" name="feature_title_c"value="<?php echo $feature_title_c; ?>">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_c"value="<?php echo $feature_para_c; ?>">
							           </div>
									</div>
								</div>
							</div>
							<div class="col-lg-6 col-md-6">
								<div class="list-box d-flex">
									<div class="list-icon">
										<i class="fas fa-sync-alt"></i>
									</div>
									<div class="content">
										<h3>Quick Refund</h3>
										<p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
										<div class="contact-form">
								         <input type="text" name="feature_title_d"value="<?php echo $feature_title_d; ?>">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_d"value="<?php echo $feature_para_d; ?>">
							           </div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end featured section -->

	
	<!-- team section -->
	<div class="mt-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3>Our <span class="orange-text">Team</span></h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
						<div class="contact-form">
								 <input type="text" name="our_team"value="<?php echo $our_team; ?>">
					   </div>
						<div class="contact-form">
					    <input type="text" name="our_team_para"value="<?php echo $our_team_para; ?>">
					    </div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="single-team-item">
						<div class="team-bg team-bg-1"></div>

						<h4>Jimmy Doe <span>Farmer</span></h4>


						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>

					</div>

					<div class="contact-form">
					    <input type="text" name="team_person_a"value="<?php echo $team_person_a; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="person_desig_a"value="<?php echo $person_desig_a; ?>">
					 </div>

				</div>

				<div class="col-lg-4 col-md-6">
					<div class="single-team-item">
						<div class="team-bg team-bg-2"></div>
						<h4>Marry Doe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
					<div class="contact-form">
					    <input type="text" name="team_person_b"value="<?php echo $team_person_b; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="person_desig_b"value="<?php echo $person_desig_b; ?>">
					 </div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
					<div class="single-team-item">
						<div class="team-bg team-bg-3"></div>
						<h4>Simon Joe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
					<div class="contact-form">
					    <input type="text" name="team_person_c"value="<?php echo $team_person_c; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="person_desig_c"value="<?php echo $person_desig_c; ?>">
					 </div>
				</div>
			</div>
		</div>
	</div>
	<!-- end team section -->

	

	<!-- product section -->
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Our</span> Products</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
						<div class="contact-form">
					    <input type="text" name="our_products_heading"value="<?php echo $our_products_heading; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="our_product_para"value="<?php echo $our_product_para; ?>">
					 </div>
					</div>

				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_one_img; ?>" alt=""></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_one"value="<?php echo $product_one; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="one_product_price"value="<?php echo $one_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_two_img; ?>"></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_two"value="<?php echo $product_two; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="two_product_price"value="<?php echo $two_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_three_img; ?>"></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_three"value="<?php echo $product_three; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="three_product_price"value="<?php echo $three_product_price; ?>">
					 </div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_four_img; ?>"></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_four"value="<?php echo $product_four; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="four_product_price"value="<?php echo $four_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_five_img; ?>"></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_five"value="<?php echo $product_five; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="five_product_price"value="<?php echo $five_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_six_img; ?>"></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_six"value="<?php echo $product_six; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="six_product_price"value="<?php echo $six_product_price; ?>">
					 </div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_seven_img; ?>"></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_seven"value="<?php echo $product_seven; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="seven_product_price"value="<?php echo $seven_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_eight_img; ?>"></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_eight"value="<?php echo $product_eight; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="eight_product_price"value="<?php echo $eight_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_nine_img; ?>"></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_nine"value="<?php echo $product_nine; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="nine_product_price"value="<?php echo $nine_product_price; ?>">
					 </div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_ten_img; ?>"></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_ten"value="<?php echo $product_ten; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="ten_product_price"value="<?php echo $ten_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_eleven_img; ?>"></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_eleven"value="<?php echo $product_eleven; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="eleven_product_price"value="<?php echo $eleven_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_twelve_img; ?>"></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_twelve"value="<?php echo $product_twelve; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="twelve_product_price"value="<?php echo $twelve_product_price; ?>">
					 </div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_thirteen_img; ?>"></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_thirteen"value="<?php echo $product_thirteen; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="thirteen_product_price"value="<?php echo $thirteen_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_forteen_img; ?>"></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_forteen"value="<?php echo $product_forteen; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="forteen_product_price"value="<?php echo $forteen_product_price; ?>">
					 </div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div class="product-image">
							<a href="single-product.html"><img src="Image-Gallary/<?php echo $product_fifteen_img; ?>"></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_fifteen"value="<?php echo $product_fifteen; ?>">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="fifteen_product_price"value="<?php echo $fifteen_product_price; ?>">
					 </div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end product section -->

	<!-- cart banner section -->
	<section class="cart-banner pt-100 pb-100">
    	<div class="container">
        	<div class="row clearfix">
            	<!--Image Column-->
            	<div class="image-column col-lg-6">
                	<div class="image">
                    	<div class="price-box">
                        	<div class="inner-price">
                                <span class="price">
                                    <strong>30%</strong> <br> off per kg
                                    
                                </span>
                                <div class="contact-form">
					                <input type="text" name="discount_price"value="<?php echo $discount_price; ?>">
					             </div>
                            </div>
                        </div>
                    		<img src="Image-Gallary/<?php echo $deal_month_img; ?>" alt="">
                    </div>
                </div>
                <!--Content Column-->
                <div class="content-column col-lg-6">
					<h3><span class="orange-text">Deal</span> of the month</h3>
                    <h4>Hikan Strwaberry</h4>
                    <div class="text">Quisquam minus maiores repudiandae nobis, minima saepe id, fugit ullam similique! Beatae, minima quisquam molestias facere ea. Perspiciatis unde omnis iste natus error sit voluptatem accusant</div>

                    
					  <div class="contact-form">
					                <input type="text" name="discout_product"value="<?php echo $discout_product; ?>">
					  </div>
					  <div class="contact-form">
					                <input type="text" name="discount_para"value="<?php echo $discount_para; ?>">
					  </div>
                    <!--Countdown Timer-->
                    <div class="time-counter"><div class="time-countdown clearfix" data-countdown="2020/2/01"><div class="counter-column"><div class="inner"><span class="count">00</span>Days</div></div> <div class="counter-column"><div class="inner"><span class="count">00</span>Hours</div></div>  <div class="counter-column"><div class="inner"><span class="count">00</span>Mins</div></div>  <div class="counter-column"><div class="inner"><span class="count">00</span>Secs</div></div></div></div>
                </div>
            </div>
        </div>
    </section>
    <!-- end cart banner section -->

	<!-- testimonail-section -->
	<div class="testimonail-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-10 offset-lg-1 text-center">
					<div class="testimonial-sliders">
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="Image-Gallary/<?php echo $testimonial_image_a; ?>" alt="">
							</div>
							<div class="client-meta">
								<h3>Saira Hakim <span>Local shop owner</span></h3>

								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="contact-form">
					                <input type="text" name="testimonial_person_a"value="<?php echo $testimonial_person_a; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_desig_a"value="<?php echo $testimonial_desig_a; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_para_a"value="<?php echo $testimonial_para_a; ?>">
					            </div>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="Image-Gallary/<?php echo $testimonial_image_b; ?>" alt="">
							</div>
							<div class="client-meta">
								<h3>David Niph <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="contact-form">
					                <input type="text" name="testimonial_person_b"value="<?php echo $testimonial_person_b; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_desig_b"value="<?php echo $testimonial_desig_b; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_para_b"value="<?php echo $testimonial_para_b; ?>">
					            </div>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="Image-Gallary/<?php echo $testimonial_image_c; ?>" alt="">
							</div>
							<div class="client-meta">
								<h3>Jacob Sikim <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="contact-form">
					                <input type="text" name="testimonial_person_c"value="<?php echo $testimonial_person_c; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_desig_c"value="<?php echo $testimonial_desig_c; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_para_c"value="<?php echo $testimonial_para_c; ?>">
					            </div>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end testimonail-section -->
	
	<!-- advertisement section -->
	<div class="abt-section mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<div class="abt-bg">
						<a href="https://www.youtube.com/watch?v=DBLlFWYcIGQ" class="video-play-btn popup-youtube"><i class="fas fa-play"></i></a>
					</div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="abt-text">
						<p class="top-sub">Since Year 1999</p>
						<h2>We are <span class="orange-text">Fruitkha</span></h2>
						<p>Etiam vulputate ut augue vel sodales. In sollicitudin neque et massa porttitor vestibulum ac vel nisi. Vestibulum placerat eget dolor sit amet posuere. In ut dolor aliquet, aliquet sapien sed, interdum velit. Nam eu molestie lorem.</p>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sapiente facilis illo repellat veritatis minus, et labore minima mollitia qui ducimus.</p>
						<div class="contact-form">
					                <input type="text" name="advertise_heading"value="<?php echo $advertise_heading; ?>">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="advertise_para"value="<?php echo $advertise_para; ?>">
					            </div>
					            
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end advertisement section -->
	
	<!-- shop banner -->
	<section class="shop-banner">
    	<div class="container">
    		<img src="Image-Gallary/<?php echo $sale_img; ?>" alt="">
        	<h3>December sale is on! <br> with big <span class="orange-text">Discount...</span></h3>
            <div class="sale-percent"><span>Sale! <br> Upto</span>50% <span>off</span></div>
           
           
			<div class="contact-form">
				<input type="text" name="discount_month"value="<?php echo $discount_month; ?>">
			</div>
			<div class="contact-form">
				<input type="text" name="discount_percentage"value="<?php echo $discount_percentage; ?>">
			</div>
			
        </div>
    </section>
	<!-- end shop banner -->

	<!-- latest news -->
	<div class="latest-news pt-150 pb-150">
		<div class="container">

			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Our</span> News</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
						<div class="contact-form">
				<input type="text" name="our_news"value="<?php echo $our_news; ?>">
		    </div>
			<div class="contact-form">
				<input type="text" name="our_news_para"value="<?php echo $our_news_para; ?>">
			</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="single-latest-news">
						<a href="single-news.html"><img src="Image-Gallary/<?php echo $blog_img_a;  ?>"></a>
						<div class="news-text-box">
							<h3><a href="single-news.html">You will vainly look for fruit on it in autumn.</a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
							</p>
							<p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus nisi. Praesent vitae mattis nunc, egestas viverra eros.</p>
							<div class="contact-form">
				             <input type="text" name="news_heading_a"value="<?php echo $news_heading_a; ?>">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="news_para_a"value="<?php echo $news_para_a; ?>">
			               </div>
							<a href="single-news.html" class="read-more-btn">read more <i class="fas fa-angle-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-latest-news">
						<a href="single-news.html"><img src="Image-Gallary/<?php echo $blog_img_b;  ?>"></a>
						<div class="news-text-box">
							<h3><a href="single-news.html">A man's worth has its season, like tomato.</a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
							</p>
							<p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus nisi. Praesent vitae mattis nunc, egestas viverra eros.</p>
							<div class="contact-form">
				             <input type="text" name="news_heading_b"value="<?php echo $news_heading_b; ?>">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="news_para_b"value="<?php echo $news_para_b; ?>">
			               </div>
							<a href="single-news.html" class="read-more-btn">read more <i class="fas fa-angle-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
					<div class="single-latest-news">
						<a href="single-news.html"><img src="Image-Gallary/<?php echo $blog_img_c;  ?>"></a>
						<div class="news-text-box">
							<h3><a href="single-news.html">Good thoughts bear good fresh juicy fruit.</a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
							</p>
							<p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus nisi. Praesent vitae mattis nunc, egestas viverra eros.</p>
							<div class="contact-form">
				             <input type="text" name="news_heading_c"value="<?php echo $news_heading_c; ?>">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="news_para_c"value="<?php echo $news_para_c; ?>">
			               </div>
							<a href="single-news.html" class="read-more-btn">read more <i class="fas fa-angle-right"></i></a>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12 text-center">
					<a href="news.html" class="boxed-btn">More News</a>
				</div>
			</div>
		</div>
	</div>
	<!-- end latest news -->

	
	<!-- end logo carousel -->
          <div class="section-title">	
						<center><h3>contact</h3></center>
						
					</div>           
	
	<!-- contact form -->
	<div class="contact-from-section mt-150 mb-150">
		<div class="container">
			<div class="row">

				<div class="col-lg-8 mb-5 mb-lg-0">

					<div class="form-title">
						<h2>Have you any question?</h2>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur, ratione! Laboriosam est, assumenda. Perferendis, quo alias quaerat aliquid. Corporis ipsum minus voluptate? Dolore, esse natus!</p>
					</div>
				 	<div id="form_status"></div>
					<div class="contact-form">
							
							<p><textarea name="message" id="message" cols="30" rows="10" placeholder="Message"></textarea></p>
							<input type="hidden" name="token" value="FsWga4&@f6aw" />
							
						

					</div>

				</div>
      
				<div class="col-lg-4">
					<div class="contact-form-wrap">
						<div class="contact-form-box">
							<h4><i class="fas fa-map"></i> Shop Address</h4>
							<p>34/8, East Hukupara <br> Gifirtok, Sadan. <br> Country Name</p>
							<div class="contact-form">
				             <input type="text" name="address_heading"value="<?php echo $address_heading; ?>">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="complete_address"value="<?php echo $complete_address; ?>">
			               </div>
						</div>
						<div class="contact-form-box">
							<h4><i class="far fa-clock"></i> Shop Hours</h4>
							<p>MON - FRIDAY: 8 to 9 PM <br> SAT - SUN: 10 to 8 PM </p>
							<div class="contact-form">
				             <input type="text" name="shop_hrs"value="<?php echo $shop_hrs; ?>">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="mon_sun_timing"value="<?php echo $mon_sun_timing; ?>">
			               </div>

						</div>
						<div class="contact-form-box">
							<h4><i class="fas fa-address-book"></i> Contact</h4>
							<p><?php echo $contact_heading; ?> </p>
							<div class="contact-form">
				             <input type="text" name="contact_heading"value="<?php echo $contact_heading; ?>">
			               </div>
			               <!--<div class="contact-form">
				             <input type="text" name="phone"value="<?php echo $phone; ?>">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="email"value="<?php echo $email; ?>">
			               </div>-->
							</div>
						</div>
					</div>
				<div>
					<input type="submit" value="Submit form" name="submit_btn">
	     		</div>
			</div>
		</div>
	</div> 
</form>
	<!-- end contact form -->

	

	<!-- find our location -->
	<div class="find-location blue-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<p> <i class="fas fa-map-marker-alt"></i> Find Our Location</p>
				</div>
			</div>
		</div>
	</div>
	<!-- end find our location -->

	<!-- google map section -->
	<div class="embed-responsive embed-responsive-21by9">
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26432.42324808999!2d-118.34398767954286!3d34.09378509738966!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2bf07045279bf%3A0xf67a9a6797bdfae4!2sHollywood%2C%20Los%20Angeles%2C%20CA%2C%20USA!5e0!3m2!1sen!2sbd!4v1576846473265!5m2!1sen!2sbd" width="600" height="450" frameborder="0" style="border:0;" allowfullscreen="" class="embed-responsive-item"></iframe>
	</div>
	<!-- end google map section -->


	<!-- footer -->
	<div class="footer-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title">About us</h2>
						<p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae.</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">Get in Touch</h2>
						<ul>
							<li>34/8, East Hukupara, Gifirtok, Sadan.</li>
							<li>support@fruitkha.com</li>
							<li>+00 111 222 3333</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title">Pages</h2>
						<ul>
							<li><a href="index.html">Home</a></li>
							<li><a href="about.html">About</a></li>
							<li><a href="services.html">Shop</a></li>
							<li><a href="news.html">News</a></li>
							<li><a href="contact.html">Contact</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box subscribe">
						<h2 class="widget-title">Subscribe</h2>
						<p>Subscribe to our mailing list to get the latest updates.</p>
						<form action="index.html">
							<input type="email" placeholder="Email">
							<button type="submit"><i class="fas fa-paper-plane"></i></button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end footer -->
	
	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<p>Copyrights &copy; 2019 - <a href="https://imransdesign.com/">Imran Hossain</a>,  All Rights Reserved.</p>
				</div>
				<div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end copyright -->
	
	<!-- jquery -->
	<script src="assets/js/jquery-1.11.3.min.js"></script>
	<!-- bootstrap -->
	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<!-- count down -->
	<script src="assets/js/jquery.countdown.js"></script>
	<!-- isotope -->
	<script src="assets/js/jquery.isotope-3.0.6.min.js"></script>
	<!-- waypoints -->
	<script src="assets/js/waypoints.js"></script>
	<!-- owl carousel -->
	<script src="assets/js/owl.carousel.min.js"></script>
	<!-- magnific popup -->
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<!-- mean menu -->
	<script src="assets/js/jquery.meanmenu.min.js"></script>
	<!-- sticker js -->
	<script src="assets/js/sticker.js"></script>
	<!-- main js -->
	<script src="assets/js/main.js"></script>

</body>
</html>