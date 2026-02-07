<?php
	require_once('lib/functions.php');
	$db		=	new class_functions();
	
	$flag	=	0;
		$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}
    $main_img="";
    $team_one="";
    $team_two="";
    $team_three="";
    $product_one_img="";
    $product_two_img="";
    $product_three_img="";
    $product_four_img="";
    $product_five_img="";
    $product_six_img="";
    $product_seven_img="";
    $product_eight_img="";
    $product_nine_img="";
    $product_ten_img="";
    $product_eleven_img="";
    $product_twelve_img="";
    $product_thirteen_img="";
    $product_forteen_img="";
    $product_fifteen_img="";
    $deal_month_img="";
    $testimonial_image_a="";
    $testimonial_image_b="";
    $testimonial_image_c="";
    $about_product_img ="";
    $sale_img="";
    $blog_img_a="";
    $blog_img_b="";
    $blog_img_c="";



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




		
		function generateRandomString($length = 5) 
	{
         $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
         $charactersLength = strlen($characters);
         $randomString = '';
         for ($i = 0; $i < $length; $i++) 
         {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
         }
         return $randomString;
      }
                  
      $valid_formats = array("jpg","png","gif","bmp","jpeg","pdf","mp4","JPEG","JPG","BMP","PNG","GIF","PDF","MP4");
      
      if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['main_img']['name'];
         $size 				= 	$_FILES['main_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $main_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['main_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$main_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['team_one']['name'];
         $size 				= 	$_FILES['team_one']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_one = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_one']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_one))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['team_two']['name'];
         $size 				= 	$_FILES['team_two']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_two = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_two']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_two))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['team_three']['name'];
         $size 				= 	$_FILES['team_three']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_three = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_three']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_three))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		 if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_one_img']['name'];
         $size 				= 	$_FILES['product_one_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_one_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_one_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_one_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_two_img']['name'];
         $size 				= 	$_FILES['product_two_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_two_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_two_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_two_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_three_img']['name'];
         $size 				= 	$_FILES['product_three_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_three_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_three_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_three_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		 if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_four_img']['name'];
         $size 				= 	$_FILES['product_four_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_four_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_four_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_four_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		
		if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_five_img']['name'];
         $size 				= 	$_FILES['product_five_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_five_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_five_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_five_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_six_img']['name'];
         $size 				= 	$_FILES['product_six_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_six_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_six_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_six_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_seven_img']['name'];
         $size 				= 	$_FILES['product_seven_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_seven_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_seven_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_seven_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_eight_img']['name'];
         $size 				= 	$_FILES['product_eight_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_eight_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_eight_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_eight_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_nine_img']['name'];
         $size 				= 	$_FILES['product_nine_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_nine_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_nine_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_nine_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_ten_img']['name'];
         $size 				= 	$_FILES['product_ten_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_ten_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_ten_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_ten_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_eleven_img']['name'];
         $size 				= 	$_FILES['product_eleven_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_eleven_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_eleven_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_eleven_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_twelve_img']['name'];
         $size 				= 	$_FILES['product_twelve_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_twelve_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_twelve_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_twelve_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		 if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_thirteen_img']['name'];
         $size 				= 	$_FILES['product_thirteen_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_thirteen_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_thirteen_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_thirteen_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_forteen_img']['name'];
         $size 				= 	$_FILES['product_forteen_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_forteen_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_forteen_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_forteen_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['product_fifteen_img']['name'];
         $size 				= 	$_FILES['product_fifteen_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $product_fifteen_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['product_fifteen_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$product_fifteen_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['deal_month_img']['name'];
         $size 				= 	$_FILES['deal_month_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $deal_month_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['deal_month_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$deal_month_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
         if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['testimonial_image_a']['name'];
         $size 				= 	$_FILES['testimonial_image_a']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testimonial_image_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testimonial_image_a']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testimonial_image_a))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['testimonial_image_b']['name'];
         $size 				= 	$_FILES['testimonial_image_b']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testimonial_image_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testimonial_image_b']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testimonial_image_b))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['testimonial_image_c']['name'];
         $size 				= 	$_FILES['testimonial_image_c']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testimonial_image_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testimonial_image_c']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testimonial_image_c))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
          if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['about_product_img']['name'];
         $size 				= 	$_FILES['about_product_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $about_product_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['about_product_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$about_product_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['sale_img']['name'];
         $size 				= 	$_FILES['sale_img']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sale_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sale_img']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sale_img))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
        if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['blog_img_a']['name'];
         $size 				= 	$_FILES['blog_img_a']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $blog_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['blog_img_a']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$blog_img_a))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		 if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['blog_img_b']['name'];
         $size 				= 	$_FILES['blog_img_b']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $blog_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['blog_img_b']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$blog_img_b))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		 if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      {	
         $name 				= 	$_FILES['blog_img_c']['name'];
         $size 				= 	$_FILES['blog_img_c']['size'];
      
         if(strlen($name))
            {				
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $blog_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['blog_img_c']['tmp_name'];
                  
                  $img_Dir = "Image-Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$blog_img_c))
                  {
                  }
                  else
                  {
                     $image_error	=	"failed" ;
                     $flag				=	1;
                  }	
               }
               else
               {
                  $image_error	= "Invalid file format";
                  $flag				=	1;	
               }	
            }	
        }
		
		
		
		
		
		
		
		
		
		
		
		
		
	  
		
		if($inserted_id=$db->insert_new_ecommerce_data($current_login_id ,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d, $feature_para_d, $our_team, $our_team_para, $team_person_a, $person_desig_a, $team_person_b, $person_desig_b, $team_person_c, $person_desig_c, $our_products_heading,$our_product_para, $product_one, $one_product_price, $product_two, $two_product_price, $product_three, $three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten,$ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen, $thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing, $contact_heading,$main_img,$team_one,$team_two,$team_three,$product_one_img,$product_two_img,$product_three_img,$product_four_img,$product_five_img,$product_six_img,$product_seven_img,$product_eight_img,$product_nine_img,$product_ten_img,$product_eleven_img,$product_twelve_img,$product_thirteen_img,$product_forteen_img,$product_fifteen_img,$deal_month_img,$testimonial_image_a,$testimonial_image_b,$testimonial_image_c,$about_product_img,$sale_img,$blog_img_a,$blog_img_b,$blog_img_c))
			{
				$flag = 1;
            $whatsapp_message = "*Code Craft* \n\n"."Dear User Your Website Theme Is Created Successfully , Here Is Your Website Link"
 ."\nLink : https://codecraft.essaywritingweb.com/frutika-master/view_page.php?viewpage_id=".$inserted_id;
$url="http://web.cloudwhatsapp.com/wapp/api/send?apikey=9af4d5c938814f26979d0daf4875b8f0&mobile=$current_login_id&msg=".urlencode($whatsapp_message);
$response = file_get_contents($url);
    

			}
		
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
                    <span> Record saved Successfully</span>
                    <button type="submit" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <script> 
                alert ("Record Saved Successfully");
                window.location = "report.php"
                </script>
            <?php
                }
            ?>

	<!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->
	
	
	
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
<form action="index.php" method="POST" enctype="multipart/form-data">
	<div class="hero-area hero-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-9 offset-lg-2 text-center">
					<div class="hero-text">
						<div class="hero-text-tablecell">
							<p class="subtitle">Fresh & Organic</p>
							<h1>Delicious Seasonal Fruits</h1>
							<div class="contact-form">
								<input type="text" name="subtitle">
							</div>
							<div class="contact-form">
								<input type="text" name="main_heading">
							</div>
							<div class="hero-btns">
								<a href="shop.php" class="boxed-btn">Fruit Collection</a>
								<a href="contact.php" class="bordered-btn">Contact Us</a>
								<div style="color:white">User Id :<a  > <?php echo $_SESSION['login_mobile_no']; ?></div>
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
							<h3>Free Shipping</h3>
							<p>When order over $75</p>
							<div class="contact-form">
								<input type="text" name="services_a">
							</div>
							<div class="contact-form">
								<input type="text" name="para_a">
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
								<input type="text" name="services_b">
							</div>
							<div class="contact-form">
								<input type="text" name="para_b">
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
								<input type="text" name="services_c">
							</div>
							<div class="contact-form">
								<input type="text" name="para_c">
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
								<input type="text" name="feature_heading">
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
								         <input type="text" name="feature_title_a">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_a">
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
								         <input type="text" name="feature_title_b">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_b">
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
								         <input type="text" name="feature_title_c">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_c">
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
								         <input type="text" name="feature_title_d">
							           </div>
										<div class="contact-form">
								         <input type="text" name="feature_para_d">
							           </div>

									</div>
								</div>
							</div>
							
						</div>

					</div>

				</div>
				<div class="contact-form" style="position:relative; top:570px;">
						<input type="file" name="main_img">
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
								 <input type="text" name="our_team">
					   </div>
						<div class="contact-form">
					    <input type="text" name="our_team_para">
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
					    <input type="text" name="team_person_a">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="person_desig_a">
					 </div>
					 <div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="team_one">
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
					    <input type="text" name="team_person_b">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="person_desig_b">
					 </div>
					 <div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="team_two">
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
					    <input type="text" name="team_person_c">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="person_desig_c">
					 </div>
					  <div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="team_three">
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
					    <input type="text" name="our_products_heading">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="our_product_para">
					 </div>
					</div>

				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_one_img">
		              </div>
						<div class="product-image">

							<a href="single-product.php"><img src="assets/img/products/product-img-1.jpg" alt=""></a>
						</div>

						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_one">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="one_product_price">
					 </div>

						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_two_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-2.jpg" alt=""></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_two">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="two_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_three_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-3.jpg" alt=""></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_three">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="three_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_four_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-1.jpg" alt=""></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_four">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="four_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_five_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-2.jpg" alt=""></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_five">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="five_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_six_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-3.jpg" alt=""></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_six">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="six_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_seven_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-1.jpg" alt=""></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_seven">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="seven_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_eight_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-2.jpg" alt=""></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_eight">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="eight_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_nine_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-3.jpg" alt=""></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_nine">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="nine_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_ten_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-1.jpg" alt=""></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_ten">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="ten_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_eleven_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-2.jpg" alt=""></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_eleven">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="eleven_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_twelve_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-3.jpg" alt=""></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_twelve">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="twelve_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_thirteen_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-1.jpg" alt=""></a>
						</div>
						<h3>Strawberry</h3>
						<p class="product-price"><span>Per Kg</span> 85$ </p>
						<div class="contact-form">
					    <input type="text" name="product_thirteen">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="thirteen_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_forteen_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-2.jpg" alt=""></a>
						</div>
						<h3>Berry</h3>
						<p class="product-price"><span>Per Kg</span> 70$ </p>
						<div class="contact-form">
					    <input type="text" name="product_forteen">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="forteen_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
					<div class="single-product-item">
						<div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="product_fifteen_img">
		              </div>
						<div class="product-image">
							<a href="single-product.php"><img src="assets/img/products/product-img-3.jpg" alt=""></a>
						</div>
						<h3>Lemon</h3>
						<p class="product-price"><span>Per Kg</span> 35$ </p>
						<div class="contact-form">
					    <input type="text" name="product_fifteen">
					 </div>
					 <div class="contact-form">
					    <input type="text" name="fifteen_product_price">
					 </div>
						<!--<a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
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
					                <input type="text" name="discount_price">
					             </div>
                            </div>
                        </div>
                    	<img src="assets/img/a.jpg" alt="">
                    </div>
                </div>
                <!--Content Column-->
                <div class="content-column col-lg-6">
					<h3><span class="orange-text">Deal</span> of the month</h3>
                    <h4>Hikan Strwaberry</h4>
                    <div class="text">Quisquam minus maiores repudiandae nobis, minima saepe id, fugit ullam similique! Beatae, minima quisquam molestias facere ea. Perspiciatis unde omnis iste natus error sit voluptatem accusant</div>

                    
					  <div class="contact-form">
					                <input type="text" name="discout_product">
					  </div>
					  <div class="contact-form">
					                <input type="text" name="discount_para">
					  </div>
                    <!--Countdown Timer-->
                    <div class="time-counter"><div class="time-countdown clearfix" data-countdown="2020/2/01"><div class="counter-column"><div class="inner"><span class="count">00</span>Days</div></div> <div class="counter-column"><div class="inner"><span class="count">00</span>Hours</div></div>  <div class="counter-column"><div class="inner"><span class="count">00</span>Mins</div></div>  <div class="counter-column"><div class="inner"><span class="count">00</span>Secs</div></div></div></div>
                	<!--<a href="cart.html" class="cart-btn mt-3"><i class="fas fa-shopping-cart"></i> Add to Cart</a>-->
                </div>
                <div  class="cart-btn" style="position:relative; top:20px;">
						<input type="file" name="deal_month_img">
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
			

						<div class="single-testimonial-slider">


							<div class="client-avater">
								<img src="assets/img/avaters/avatar1.png" alt="">
						  <div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="testimonial_image_a">
		                  </div>
							</div>

							<div class="client-meta">
								<h3>Saira Hakim <span>Local shop owner</span></h3>

								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="contact-form">
					                <input type="text" name="testimonial_person_a">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_desig_a">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_para_a">
					            </div>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="assets/img/avaters/avatar2.png" alt="">
							<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="testimonial_image_b">
		                  </div>
							</div>
							<div class="client-meta">
								<h3>David Niph <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="contact-form">
					                <input type="text" name="testimonial_person_b">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_desig_b">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_para_b">
					            </div>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
						<div class="single-testimonial-slider">
							<div class="client-avater">
								<img src="assets/img/avaters/avatar3.png" alt="">
								<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="testimonial_image_c">
		                  </div>
							</div>
							<div class="client-meta">
								<h3>Jacob Sikim <span>Local shop owner</span></h3>
								<p class="testimonial-body">
									" Sed ut perspiciatis unde omnis iste natus error veritatis et  quasi architecto beatae vitae dict eaque ipsa quae ab illo inventore Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium "
								</p>
								<div class="contact-form">
					                <input type="text" name="testimonial_person_c">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_desig_c">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="testimonial_para_c">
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
					<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="about_product_img">
		             </div>
				</div>
				<div class="col-lg-6 col-md-12">
					<div class="abt-text">
						<p class="top-sub">Since Year 1999</p>
						<h2>We are <span class="orange-text">Fruitkha</span></h2>
						<p>Etiam vulputate ut augue vel sodales. In sollicitudin neque et massa porttitor vestibulum ac vel nisi. Vestibulum placerat eget dolor sit amet posuere. In ut dolor aliquet, aliquet sapien sed, interdum velit. Nam eu molestie lorem.</p>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sapiente facilis illo repellat veritatis minus, et labore minima mollitia qui ducimus.</p>
						<div class="contact-form">
					                <input type="text" name="advertise_heading">
					            </div>
					            <div class="contact-form">
					                <input type="text" name="advertise_para">
					            </div>
					            

						<!--<a href="about.html" class="boxed-btn mt-4">know more</a>-->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end advertisement section -->
	
	<!-- shop banner -->
	<section class="shop-banner">
    	<div class="container">
        	<h3>December sale is on! <br> with big <span class="orange-text">Discount...</span></h3>
            <div class="sale-percent"><span>Sale! <br> Upto</span>50% <span>off</span></div>
           <!-- <a href="shop.html" class="cart-btn btn-lg">Shop Now</a>-->
           
			<div class="contact-form">
				<input type="text" name="discount_month">
			</div>
			<div class="contact-form">
				<input type="text" name="discount_percentage">
			</div>
			<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="sale_img">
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
				<input type="text" name="our_news">
		    </div>
			<div class="contact-form">
				<input type="text" name="our_news_para">
			</div>
					</div>
				</div>
			</div>

			<div class="row">
				<div class="col-lg-4 col-md-6">

					<div class="single-latest-news">

						<a href="single-news.html"><div class="latest-news-bg news-bg-1"></div></a>
						<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="blog_img_a">
		             </div>

						<div class="news-text-box">
							<h3><a href="single-news.html">You will vainly look for fruit on it in autumn.</a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
							</p>
							<p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus nisi. Praesent vitae mattis nunc, egestas viverra eros.</p>
							<div class="contact-form">
				             <input type="text" name="news_heading_a">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="news_para_a">
			               </div>
							<a href="single-news.html" class="read-more-btn">read more <i class="fas fa-angle-right"></i></a>
						</div>
					</div>
				</div>

				<div class="col-lg-4 col-md-6">
					<div class="single-latest-news">
						<a href="single-news.html"><div class="latest-news-bg news-bg-2"></div></a>
						<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="blog_img_b">
		             </div>

						<div class="news-text-box">
							<h3><a href="single-news.html">A man's worth has its season, like tomato.</a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
							</p>
							<p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus nisi. Praesent vitae mattis nunc, egestas viverra eros.</p>
							<div class="contact-form">
				             <input type="text" name="news_heading_b">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="news_para_b">
			               </div>
							<a href="single-news.html" class="read-more-btn">read more <i class="fas fa-angle-right"></i></a>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
					<div class="single-latest-news">
						<a href="single-news.html"><div class="latest-news-bg news-bg-3"></div></a>
						<div  class="cart-btn" style="position:relative; top:20px;">
						      <input type="file" name="blog_img_c">
		             </div>

						<div class="news-text-box">
							<h3><a href="single-news.html">Good thoughts bear good fresh juicy fruit.</a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i> 27 December, 2019</span>
							</p>
							<p class="excerpt">Vivamus lacus enim, pulvinar vel nulla sed, scelerisque rhoncus nisi. Praesent vitae mattis nunc, egestas viverra eros.</p>
							<div class="contact-form">
				             <input type="text" name="news_heading_c">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="news_para_c">
			               </div>
							<a href="single-news.html" class="read-more-btn">read more <i class="fas fa-angle-right"></i></a>
						</div>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12 text-center">
					<!--<a href="news.html" class="boxed-btn">More News</a>-->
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
						<form type="POST" id="fruitkha-contact" onSubmit="return valid_datas( this );">
							<p>
								<input type="text" placeholder="Name" name="name" id="name">
								<input type="email" placeholder="Email" name="email" id="email">
							</p>
							<p>
								<input type="tel" placeholder="Phone" name="phone" id="phone">
								<input type="text" placeholder="Subject" name="subject" id="subject">
							</p>
							<p><textarea name="message" id="message" cols="30" rows="10" placeholder="Message"></textarea></p>
							<input type="hidden" name="token" value="FsWga4&@f6aw" />
							

							
						</form>

					</div>

				</div>
      
				<div class="col-lg-4">
					<div class="contact-form-wrap">
						<div class="contact-form-box">
							<h4><i class="fas fa-map"></i> Shop Address</h4>
							<p>34/8, East Hukupara <br> Gifirtok, Sadan. <br> Country Name</p>
							<div class="contact-form">
				             <input type="text" name="address_heading">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="complete_address">
			               </div>
						</div>
						<div class="contact-form-box">
							<h4><i class="far fa-clock"></i> Shop Hours</h4>
							<p>MON - FRIDAY: 8 to 9 PM <br> SAT - SUN: 10 to 8 PM </p>
							<div class="contact-form">
				             <input type="text" name="shop_hrs">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="mon_sun_timing">
			               </div>

						</div>
						<div class="contact-form-box">
							<h4><i class="fas fa-address-book"></i> Contact</h4>
							<p>Phone: +00 111 222 3333 <br> Email: support@fruitkha.com</p>
							<div class="contact-form">
				             <input type="text" name="contact_heading">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="phone">
			               </div>
			               <div class="contact-form">
				             <input type="text" name="email">
			               </div>
						</div>

					</div>

				</div>
				<div>
			<input type="submit" value="Submit" name="submit_btn">
	     </div>
			</div>
		</div>
	</div>


</form>
	<!-- end contact form -->

	

	

	
	<!-- footer -->
	<div class="footer-area">
		
	</div>
	<!-- end footer -->
	
	
	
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