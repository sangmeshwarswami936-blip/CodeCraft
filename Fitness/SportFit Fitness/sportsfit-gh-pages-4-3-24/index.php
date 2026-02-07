<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
	require_once('lib/functions.php');
	$db		=	new class_functions();
	
	$flag	=	0;

	$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}	

$back_img="";
$about_img="";
$testi_a="";
$testi_b="";
$testi_c="";
$galary_a="";
$galary_b="";
$galary_c="";
$galary_d="";
$galary_e="";
$blog_a="";
$blog_b="";
$blog_c="";
	if(isset($_POST['submit']))
	{
		$main_heading 	  	= $_POST['main_heading'];
		$main_para 	  		= $_POST['main_para'];
		$title_a 	  		= $_POST['title_a'];
		$para_a 	  		= $_POST['para_a'];
		$title_b 			= $_POST['title_b'];
		$para_b 	  		= $_POST['para_b'];
		$title_c 	  		= $_POST['title_c'];
		$para_c 	  		= $_POST['para_c'];
	   $about_title 	  	= $_POST['about_title'];
	   $about_heading 	  	= $_POST['about_heading'];
	   $about_para 	  	    = $_POST['about_para'];
	   $testimonial_name_a 	= $_POST['testimonial_name_a'];
	   $testimonial_title_a = $_POST['testimonial_title_a'];
	   $testimonial_para_a 	= $_POST['testimonial_para_a'];
	   $testimonial_name_b 	= $_POST['testimonial_name_b'];
	   $testimonial_title_b = $_POST['testimonial_title_b'];
	   $testimonial_para_b 	= $_POST['testimonial_para_b'];
	   $testimonial_name_c 	= $_POST['testimonial_name_c'];
	   $testimonial_title_c = $_POST['testimonial_title_c'];
	   $testimonial_para_c 	= $_POST['testimonial_para_c'];
	   $our_courses 	  	= $_POST['our_courses'];
	   $our_course_title_a 	= $_POST['our_course_title_a'];
	   $our_course_para_a 	= $_POST['our_course_para_a'];
	   $our_course_title_b 	= $_POST['our_course_title_b'];
	   $our_course_para_b 	= $_POST['our_course_para_b'];
	   $our_course_title_c 	= $_POST['our_course_title_c'];
	   $our_course_para_c 	= $_POST['our_course_para_c'];
	   $our_course_title_d 	= $_POST['our_course_title_d'];
	   $our_course_para_d 	= $_POST['our_course_para_d'];
	   $our_course_title_e 	= $_POST['our_course_title_e'];
	   $our_course_para_e 	= $_POST['our_course_para_e'];
	   $our_course_title_f 	= $_POST['our_course_title_f'];
	   $our_course_para_f 	= $_POST['our_course_para_f'];
	   $blog_heading 		= $_POST['blog_heading'];
	   $blog_title_a 		= $_POST['blog_title_a'];
	   $blog_post_a 		= $_POST['blog_post_a'];
	   $blog_title_b 		= $_POST['blog_title_b'];
	   $blog_post_b 		= $_POST['blog_post_b'];
	   $blog_title_c 		= $_POST['blog_title_c'];
	   $blog_post_c 		= $_POST['blog_post_c'];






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
         $name              =   $_FILES['back_img']['name'];
         $size              =   $_FILES['back_img']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $back_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['back_img']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$back_img))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['about_img']['name'];
         $size              =   $_FILES['about_img']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $about_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['about_img']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$about_img))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['testi_a']['name'];
         $size              =   $_FILES['testi_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testi_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testi_a']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testi_a))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['testi_b']['name'];
         $size              =   $_FILES['testi_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testi_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testi_b']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testi_b))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['testi_c']['name'];
         $size              =   $_FILES['testi_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testi_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testi_c']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testi_c))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['galary_a']['name'];
         $size              =   $_FILES['galary_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $galary_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['galary_a']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$galary_a))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['galary_b']['name'];
         $size              =   $_FILES['galary_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $galary_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['galary_b']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$galary_b))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['galary_c']['name'];
         $size              =   $_FILES['galary_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $galary_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['galary_c']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$galary_c))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['galary_d']['name'];
         $size              =   $_FILES['galary_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $galary_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['galary_d']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$galary_d))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['galary_e']['name'];
         $size              =   $_FILES['galary_e']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $galary_e = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['galary_e']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$galary_e))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }
 if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['blog_a']['name'];
         $size              =   $_FILES['blog_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $blog_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['blog_a']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$blog_a))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }       


if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['blog_b']['name'];
         $size              =   $_FILES['blog_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $blog_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['blog_b']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$blog_b))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }       
if(isset($_POST) and $_SERVER['REQUEST_METHOD'] == "POST")
      { 
         $name              =   $_FILES['blog_c']['name'];
         $size              =   $_FILES['blog_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $blog_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['blog_c']['tmp_name'];
                  
                  $img_Dir = "Fitness_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);	
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$blog_c))
                  {
                  }
                  else
                  {
                     $image_error   =   "failed" ;
                     $flag              =   1;
                  } 
               }
               else
               {
                  $image_error  = "Invalid file format";
                  $flag             =   1;  
               }    
            }   
        }       
	
	if($inserted_id = $db->insert_new_customer($current_login_id,$main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$back_img,$about_img,$testi_a,$testi_b,$testi_c,$galary_a,$galary_b,$galary_c,$galary_d,$galary_e,$blog_a,$blog_b,$blog_c))
	{

		$flag = 1;

      $whatsapp_message = "*Code Craft* \n\n"."Dear User Your Website Theme Is Created Successfully , Here Is Your Website Link "
      ."Link : https://codecraft.essaywritingweb.com/Fitness/SportFit%20Fitness/sportsfit-gh-pages-4-3-24/view_page.php?viewpage_id=".$inserted_id;
      
      $url =   "http://web.cloudwhatsapp.com/wapp/api/send?apikey=9af4d5c938814f26979d0daf4875b8f0&mobile=$current_login_id&msg=".urlencode($whatsapp_message);
      $response = file_get_contents($url);

	}
		
	}
?>



<!DOCTYPE html>
<html lang="en">
<head>
<title>SportFIT</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="SportFIT template project">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="styles/bootstrap-4.1.2/bootstrap.min.css">
<link href="plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.carousel.css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/owl.theme.default.css">
<link rel="stylesheet" type="text/css" href="plugins/OwlCarousel2-2.2.1/animate.css">
<link href="plugins/colorbox/colorbox.css" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="styles/main_styles.css">
<link rel="stylesheet" type="text/css" href="styles/responsive.css">
</head>
<body>
 <?php
            
                if($flag == 1)
                {
            ?>
                <div class="mb-3 alert alert-left alert-success alert-dismissible fade show" role="alert" style="width:80%; margin:auto; margin-top:25px;">
                    <span> Record Saved Successfully</span>
                    <button type="submit" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <script> 
                alert ("Record Saved Successfully");
                window.location = "report-fitness.php"
                </script>
            <?php
                }
            ?>

<div class="super_container">
	
	<!-- Header -->

	<header class="header">
		<div class="container">
			<div class="row">
				<div class="col">

					<div class="header_content d-flex flex-row align-items-center justify-content-start trans_400">

						
						<nav class="main_nav">

							
						
						</nav>
						

					</div>

				</div>

			</div>
		</div>

	</header>

	<!-- Hamburger -->
	
	<div class="hamburger_bar trans_400 d-flex flex-row align-items-center justify-content-start">
		<div class="hamburger">
			<div class="menu_toggle d-flex flex-row align-items-center justify-content-start">
				<span>menu</span>
				<div class="hamburger_container">
					<div class="menu_hamburger">
						<div class="line_1 hamburger_lines" style="transform: matrix(1, 0, 0, 1, 0, 0);"></div>
						<div class="line_2 hamburger_lines" style="visibility: inherit; opacity: 1;"></div>
						<div class="line_3 hamburger_lines" style="transform: matrix(1, 0, 0, 1, 0, 0);"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Menu -->

	<div class="menu trans_800">
		<div class="menu_content d-flex flex-column align-items-center justify-content-center text-center">
			<ul>
				<li><a href="index.html">Home</a></li>
				<li><a href="about.html">About us</a></li>
				<li><a href="services.html">Classes & Services</a></li>
				<li><a href="blog.html">Blog</a></li>
				<li><a href="contact.html">Contact</a></li>
			</ul>
		</div>
		<div class="menu_phone d-flex flex-row align-items-center justify-content-start">
			<i class="fa fa-phone" aria-hidden="true"></i>
				<span>652-345 3222 11</span>
		</div>
	</div>

	<!-- Home -->

	<div class="home">
		<div class="background_image" style="background-image:url(images/index.jpg)"></div>
		<div class="overlay"></div>
		<div class="home_container">
			<div class="container">
				  <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data">
				<div class="row">
					<div class="col">
						<div class="home_content text-center">
							<div class="video_link">
                        <div class="phone d-flex flex-row align-items-center justify-content-start ml-auto">
                     <div name="mobile_number" ><a > <?php echo $_SESSION['login_mobile_no']; ?></div>
                  </div><br>
								<a class="vimeo video_button d-flex flex-column align-items-center justify-content-center" href="https://player.vimeo.com/video/99340873?autoplay=1&loop=1&title=0&autopause=0">
									<div class="video_link_content d-flex flex-row align-items-center justify-content-start">
										<div class="video_icon d-flex flex-column align-items-center justify-content-center"><i class="fa fa-play" aria-hidden="true"></i></div>
										<span class="video_text">See Workout Video</span>
									</div>
								</a>
                        <br>
							</div>
							<div class="home_title">Get fit with us</div>
							<div class="home_subtitle">Pilates, Yoga, Fitness, Spinning & many more</div>
                            <div class="input-feild">
							<input type="text" class="newsletter_input" name="main_heading" placeholder="Enter your email here" >
						   </div><br>
						    <div class="input-feild">
							<input type="text" class="newsletter_input" name="main_para" placeholder="Enter your email here" >
						   </div><br>
								<br>  <input type="file" name="back_img">
							<div class="button home_button ml-auto mr-auto"><a href="#">Join Now</a></div>
							
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<br><br><br>
	<!-- Boxes -->
<br><br>
	<div class="boxes">
		<div class="container">
			<div class="row">
				<div class="col">
					<div class="boxes_container d-flex flex-lg-row flex-column align-items-start justify-content-start">
						
						<!-- Box -->
						<div class="box">
							<div class="box_icon d-flex flex-column align-items-center justify-content-center"><img src="images/icon_1.png" alt=""></div>
							<div class="box_title">Pilates with trainer</div>
							<div class="box_text">
								<p>Etiam commodo justo nec aliquam feugiat. Donec a leo eget augue porttitor sollicitudin.</p>
							</div>
							<div class="input-feild">
							<input type="text" name="title_a" class="newsletter_input" placeholder="Enter your email here" >
						   </div>
						   <div class="input-feild">
							<input type="text"  name="para_a"  class="newsletter_input" placeholder="Enter your email here" >
						   </div>
							<div class="box_link_container">
								<a href="#"><div class="box_link d-flex flex-column align-items-center justify-content-center trans_200"><div>+</div></div></a>
							</div>
						</div>

						<!-- Box -->
						<div class="box">
							<div class="box_icon d-flex flex-column align-items-center justify-content-center"><img src="images/icon_2.png" alt=""></div>
							<div class="box_title">Swimming Pool</div>
							<div class="box_text">
								<p>Donec a leo eget augue porttitor sollicitudin. Morbi sed varius risus, vitae molestie lectus. Donec id hendrerit.</p>
							</div>
							<div class="input-feild">
							<input type="text"  name="title_b" class="newsletter_input" placeholder="Enter your email here" >
						   </div>
						   <div class="input-feild">
							<input type="text" name="para_b"  class="newsletter_input" placeholder="Enter your email here" >
						   </div>
							<div class="box_link_container">
								<a href="#"><div class="box_link d-flex flex-column align-items-center justify-content-center trans_200"><div>+</div></div></a>
							</div>
						</div>

						<!-- Box -->
						<div class="box">
							<div class="box_icon d-flex flex-column align-items-center justify-content-center"><img src="images/icon_3.png" alt=""></div>
							<div class="box_title">Healthy diet plan</div>
							<div class="box_text">
								<p>Morbi sed varius risus, vitae molestie lectus. Donec id hendrerit velit, eu fringilla neque.</p>
							</div>
							<div class="input-feild">
							<input type="text" name="title_c" class="newsletter_input" placeholder="Enter your email here" >
						   </div>
						   <div class="input-feild">
							<input type="text" name="para_c" class="newsletter_input" placeholder="Enter your email here" >
						   </div>
							<div class="box_link_container">
								<a href="#"><div class="box_link d-flex flex-column align-items-center justify-content-center trans_200"><div>+</div></div></a>
							</div>
						</div>
					
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- About -->

	<div class="about">
		<div class="container about_container">
			<div class="row">
				<div class="col-lg-6">
					<div class="about_content">
						<div class="section_title_container">
							<div class="section_subtitle">welcome to sportfit</div>
							<div class="section_title">About <span>Sportfit</span></div>
						</div>
						<div class="text_highlight">Etiam commodo justo nec aliquam feugiat. Donec a leo eget eget augue porttitor sollicitudin augue porttitor sollicitudin.</div>

						<div class="about_text">
							<p>Morbi sed varius risus, vitae molestie lectus. Donec id hendrerit velit, eu fringilla neque. Etiam id finibus sapien. Donec sollicitudin luctus ex non pharetra. Aenean lobortis ut leo vel porta. Maecenas ac vestibulum lectus. Cras nulla urna, lacinia ut tempor facilisis, congue dignissim tellus. Maecenas ac vestibulum lectus. Cras nulla urna, lacinia ut tempor facilisis, congue dignissim tellus. Phasellus sit amet justo ullamcorper, elementum ipsum nec.</p>
						</div>

						<div class="input-feild">
							<input type="text" name="about_title" class="newsletter_input" placeholder="Enter your email here">
						</div>
						<div class="input-feild">
							<input type="text" name="about_heading" class="newsletter_input" placeholder="Enter your email here">
						</div>
						<div class="input-feild">
							<input type="text" name="about_para" class="newsletter_input" placeholder="Enter your email here">
						</div>
						<br><input type="file" name="about_img">
						<div class="button about_button"><a href="#">Join Now</a></div>

					</div>
				</div>
			</div>
		</div>
		<div class="about_background">
			<div class="container fill_height">
				<div class="row fill_height">
					<div class="col-lg-6 offset-lg-6 fill_height">
						<div class="about_image"><img src="images/a1.png" alt=""></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Testimonials -->

	<div class="testimonials">
		<div class="parallax_background parallax-window" data-parallax="scroll" data-image-src="images/testimonials.jpg" data-speed="0.8"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="section_title_container">
						<div class="section_subtitle">welcome to sportfit</div>
						<div class="section_title">Testimonials</div>
					</div>

					<!-- Testimonial -->
					<div class="test test_1 d-flex flex-row align-items-start justify-content-start">
						<div><div class="test_image"><img src="images/test_1.jpg" alt=""></div></div>
						<div class="test_content">
							<div class="test_name"><a href="#">Diane Smith</a></div>
							<div class="test_title">client</div>
							<div class="test_text">
								<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit amet tellus blandit. Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit am et tellus blandit. Etiam nec odio vestibul. Etiam nec odio vestibulum est mat tis effic iturut magna.</p>
							</div>
							<div class="rating rating_4 test_rating"><i></i><i></i><i></i><i></i><i></i></div>
							<div class="input-feild">
							<input type="text" name="testimonial_name_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="testimonial_title_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="testimonial_para_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<br><input type="file" name="testi_a">
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					
					<!-- Testimonial -->
					<div class="test d-flex flex-row align-items-start justify-content-start">
						<div><div class="test_image"><img src="images/test_2.jpg" alt=""></div></div>
						<div class="test_content">
							<div class="test_name"><a href="#">Diane Smith</a></div>
							<div class="test_title">client</div>
							<div class="test_text">
								<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit amet tellus blandit. Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit am et tellus blandit. Etiam nec odio vestibul. Etiam nec odio vestibulum est mat tis effic iturut magna.</p>
							</div>
							<div class="input-feild">
							<input type="text" name="testimonial_name_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="testimonial_title_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="testimonial_para_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>
							<div class="rating rating_4 test_rating"><i></i><i></i><i></i><i></i><i></i></div>
<br><input type="file" name="testi_b">
						</div>
						
					</div>

					<!-- Testimonial -->
					<div class="test d-flex flex-row align-items-start justify-content-start">
						<div><div class="test_image"><img src="images/test_3.jpg" alt=""></div></div>
						<div class="test_content">
							<div class="test_name"><a href="#">Diane Smith</a></div>
							<div class="test_title">client</div>
							<div class="test_text">
								<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit amet tellus blandit. Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit am et tellus blandit. Etiam nec odio vestibul. Etiam nec odio vestibulum est mat tis effic iturut magna.</p>
							</div>
							<div class="rating rating_4 test_rating"><i></i><i></i><i></i><i></i><i></i></div>
							<div class="input-feild">
							<input type="text" name="testimonial_name_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="testimonial_title_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="testimonial_para_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<br><input type="file" name="testi_c">
						</div>
						
					</div>

				</div>

			</div>
			<div class="row test_button_row">
				<div class="col text-center">
					<div class="button test_button"><a href="#">Join Now</a></div>
				</div>
			</div>
		</div>
	</div>

	<!-- Gallery -->

	<div class="gallery">
		
		<!-- Gallery Slider -->
		<div class="gallery_slider_container">
			<div style="display: flex;">
				
				<!-- Slide -->
				<div class="owl-item"><img src="images/gallery_3.jpg" alt=""></div>
				
				<!-- Slide -->
				<div class="owl-item"><img src="images/gallery_4.jpg" alt=""></div>
				
				<!-- Slide -->
				<div class="owl-item"><img src="images/gallery_5.jpg" alt=""></div>
				

				<!-- Slide -->
				<div class="owl-item"><img src="images/gallery_1.jpg" alt=""></div>
				

				<!-- Slide -->
				<div class="owl-item"><img src="images/gallery_2.jpg" alt=""></div>
			

			</div>
			<br>
			<br>
			<div style="display: flex; margin-left: 200px; ">
				<br><input type="file" name="galary_a">

				<br><input type="file" name="galary_b">

				<br><input type="file" name="galary_c">
				<br><input type="file" name="galary_d">

				<br><input type="file" name="galary_e">


			</div>

	</div>

	<!-- Services -->

	<div class="services">
		<div class="container">
			<div class="row">
				<div class="col">
					<div class="section_title_container">
						<div class="section_subtitle">welcome to sportfit</div>
						<div class="section_title">Our Courses</div>
					</div>
				</div>
			</div>
			<div class="input-feild">
							<input type="text" name="our_courses" class="newsletter_input" placeholder="Enter your email here" >
						</div>
			<div class="row services_row">
				
				<!-- Service -->
				<div class="col-xl-4 col-md-6 service_col">
					<div class="service">
						<div class="service_title_container d-flex flex-row align-items-center justify-content-start">
							<div><div class="service_icon"><img src="images/icon_4.png" alt=""></div></div>
							<div class="service_title">Weight Loss Class</div>
						</div>
						
						<div class="service_text">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec malesuada lorem maximus mauris scelerisque, at rutrum.</p>
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_title_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_para_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
					</div>
				</div>


				<!-- Service -->
				<div class="col-xl-4 col-md-6 service_col">
					<div class="service">
						<div class="service_title_container d-flex flex-row align-items-center justify-content-start">
							<div><div class="service_icon"><img src="images/icon_5.png" alt=""></div></div>
							<div class="service_title">Yoga Classes</div>
						</div>
						<div class="service_text">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec malesuada lorem maximus mauris scelerisque, at rutrum.</p>
						</div>
					</div>
					<div class="input-feild">
							<input type="text" name="our_course_title_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_para_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>

				</div>


				<!-- Service -->
				<div class="col-xl-4 col-md-6 service_col">
					<div class="service">
						<div class="service_title_container d-flex flex-row align-items-center justify-content-start">
							<div><div class="service_icon"><img src="images/icon_6.png" alt=""></div></div>
							<div class="service_title">Spinning Class</div>
						</div>
						<div class="service_text">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec malesuada lorem maximus mauris scelerisque, at rutrum.</p>
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_title_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_para_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
					</div>
				</div>

				<!-- Service -->
				<div class="col-xl-4 col-md-6 service_col">
					<div class="service">
						<div class="service_title_container d-flex flex-row align-items-center justify-content-start">
							<div><div class="service_icon"><img src="images/icon_7.png" alt=""></div></div>
							<div class="service_title">Private Fit Class</div>
						</div>
						<div class="service_text">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec malesuada lorem maximus mauris scelerisque, at rutrum.</p>
						</div>
					</div>
					<div class="input-feild">
							<input type="text" name="our_course_title_d" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_para_d" class="newsletter_input" placeholder="Enter your email here" >
						</div>

				</div>

				<!-- Service -->
				<div class="col-xl-4 col-md-6 service_col">
					<div class="service">
						<div class="service_title_container d-flex flex-row align-items-center justify-content-start">
							<div><div class="service_icon"><img src="images/icon_8.png" alt=""></div></div>
							<div class="service_title">Nutrition Classes</div>
						</div>
						<div class="service_text">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec malesuada lorem maximus mauris scelerisque, at rutrum.</p>
						</div>
					</div>
					<div class="input-feild">
							<input type="text" name="our_course_title_e" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_para_e" class="newsletter_input" placeholder="Enter your email here" >
						</div>
				</div>

				<!-- Service -->
				<div class="col-xl-4 col-md-6 service_col">
					<div class="service">
						<div class="service_title_container d-flex flex-row align-items-center justify-content-start">
							<div><div class="service_icon"><img src="images/icon_9.png" alt=""></div></div>
							<div class="service_title">Pillates Class</div>
						</div>
						<div class="service_text">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec malesuada lorem maximus mauris scelerisque, at rutrum.</p>
						</div>
					</div>
					<div class="input-feild">
							<input type="text" name="our_course_title_f" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="input-feild">
							<input type="text" name="our_course_para_f" class="newsletter_input" placeholder="Enter your email here" >
						</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Blog -->

	<div class="blog">
		<div class="blog_overlay"></div>
		<div class="parallax_background parallax-window" data-parallax="scroll" data-image-src="images/blog.jpg" data-speed="0.8"></div>
		<div class="container">
			<div class="row">
				<div class="col">
					<div class=" d-flex flex-row align-items-start justify-content-start">
						<div class="section_title_container">
							<div class="section_subtitle">welcome to sportfit</div>
							<div class="section_title">The Blog</div><div class="input-feild">
							<input type="text" name="blog_heading" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						</div>
						
						<div class="all_posts_link ml-auto"><a href="#">View all blog posts</a></div>
					</div>
				</div>
			</div>
			<div class="row blog_row">
				
				<!-- Blog Post -->
				<div class="col-lg-4 blog_col">
					<div class="blog_post">
						<div class="blog_post_image"><img src="images/blog_1.jpg" alt=""></div>
						<div class="blog_post_title"><a href="#">Tips for the perfect body</a></div>
						<div class="blog_post_date"><a href="#">june 29, 2018</a></div>
						<br><input type="file" name="blog_a"><br>

					<br><div class="input-feild">
							<input type="text" name="blog_title_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="blog_post_text">
							<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit amet tellus blandit. Odio vestibulum est mattis effic iturut.</p>
						</div>
						<div class="input-feild">
							<input type="text" name="blog_post_a" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="blog_post_link"><a href="#">Read More</a></div>
						
					</div>
				</div>

				<!-- Blog Post -->
				<div class="col-lg-4 blog_col">
					<div class="blog_post">
						<div class="blog_post_image"><img src="images/blog_2.jpg" alt=""></div>
						<div class="blog_post_title"><a href="#">Tips for the perfect body</a></div>
						<div class="blog_post_date"><a href="#">june 29, 2018</a></div>
						<br><input type="file" name="blog_b"><br>

					<br>
						<div class="input-feild">
							<input type="text" name="blog_title_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="blog_post_text">
							<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit amet tellus blandit. Odio vestibulum est mattis effic iturut.</p>
						</div>
						<div class="input-feild">
							<input type="text" name="blog_post_b" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="blog_post_link"><a href="#">Read More</a></div>
					</div>
				</div>

				<!-- Blog Post -->
				<div class="col-lg-4 blog_col">
					<div class="blog_post">
						<div class="blog_post_image"><img src="images/blog_3.jpg" alt=""></div>
						<div class="blog_post_title"><a href="#">Video: Pilates 4 Begginers</a></div>
						
						<div class="blog_post_date"><a href="#">june 29, 2018</a></div>
						<br><input type="file" name="blog_c"><br>

					<br>
						<div class="input-feild">
							<input type="text" name="blog_title_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="blog_post_text">
							<p>Etiam nec odio vestibulum est mattis effic iturut magna. Pellentesque sit amet tellus blandit. Odio vestibulum est mattis effic iturut.</p>
						</div>
						<div class="input-feild">
							<input type="text" name="blog_post_c" class="newsletter_input" placeholder="Enter your email here" >
						</div>
						<div class="blog_post_link"><a href="#">Read More</a></div>
						
						<div class="input-feild">
							<input type="submit" name="submit" class="button about_button" placeholder="" style="margin-left:-200px;" value="Submit" >
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</form>
	<!-- Footer -->

	<footer class="footer">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2">
					<div class="footer_container">
						<div class="footer_content">
							<div class="footer_logo">
								
							
							
							<div class="copyright d-flex flex-row align-items-start justify-content-sm-end justify-content-center">
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></div>
						</div>
						<div class="footer_image text-center"><img src="images/footer.png" alt=""></div>
					</div>
				</div>
			</div>
		</div>
	</footer>
</div>

<script src="js/jquery-3.2.1.min.js"></script>
<script src="styles/bootstrap-4.1.2/popper.js"></script>
<script src="styles/bootstrap-4.1.2/bootstrap.min.js"></script>
<script src="plugins/greensock/TweenMax.min.js"></script>
<script src="plugins/greensock/TimelineMax.min.js"></script>
<script src="plugins/scrollmagic/ScrollMagic.min.js"></script>
<script src="plugins/greensock/animation.gsap.min.js"></script>
<script src="plugins/greensock/ScrollToPlugin.min.js"></script>
<script src="plugins/OwlCarousel2-2.2.1/owl.carousel.js"></script>
<script src="plugins/easing/easing.js"></script>
<script src="plugins/progressbar/progressbar.min.js"></script>
<script src="plugins/parallax-js-master/parallax.min.js"></script>
<script src="plugins/colorbox/jquery.colorbox-min.js"></script>
<script src="js/custom.js"></script>
</body>
</html>