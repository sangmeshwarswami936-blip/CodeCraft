<?php
//import functions
require_once('lib/functions.php');
$db= new class_functions(); 
$flag = 0;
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

$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}

if(isset($_POST['submit']))
{
   $logo        = $_POST['logo'];
   $address     = $_POST['address'];
   $email       = $_POST['email'];
   $contact     = $_POST['contact']; 
   $heading     = $_POST['heading'];
   $head_para   = $_POST['head_para'];  
   $about_head  = $_POST['about_head'];
   $about_para  = $_POST['about_para'];  
   $sub_a       = $_POST['sub_a'];
   $sub_b       = $_POST['sub_b'];   
   $sub_c       = $_POST['sub_c'];
   $sub_d       = $_POST['sub_d'];
   $sub_e       = $_POST['sub_e'];
   $sub_f       = $_POST['sub_f'];   
   $sub_g       = $_POST['sub_g'];
   $sub_h       = $_POST['sub_h'];
   $stud_a      = $_POST['stud_a'];
   $cour_a      = $_POST['cour_a'];
   $stud_b      = $_POST['stud_b'];
   $cour_b      = $_POST['cour_b'];
   $stud_c      = $_POST['stud_c'];
   $cour_c      = $_POST['cour_c'];
   $stud_d      = $_POST['stud_d'];
   $cour_d      = $_POST['cour_d'];
   $stud_e      = $_POST['stud_e'];
   $cour_e      = $_POST['cour_e'];
   $stud_f      = $_POST['stud_f'];
   $cour_f      = $_POST['cour_f'];
   $team_a      = $_POST['team_a'];
   $desi_a      = $_POST['desi_a'];
   $team_b      = $_POST['team_b'];
   $desi_b      = $_POST['desi_b'];
   $team_c      = $_POST['team_c'];
   $desi_c      = $_POST['desi_c'];
   $team_d      = $_POST['team_d'];
   $desi_d      = $_POST['desi_d'];
   $testi_para_a = $_POST['testi_para_a'];  
   $user_a      = $_POST['user_a'];
   $profession_a = $_POST['profession_a'];
   $testi_para_b = $_POST['testi_para_b'];
   $user_b      = $_POST['user_b'];
   $profession_b = $_POST['profession_b'];
   $blog_a      = $_POST['blog_a'];
   $date_a      = $_POST['date_a'];
   $blog_b      = $_POST['blog_b'];
   $date_b      = $_POST['date_b'];
   $blog_c      = $_POST['blog_c'];
   $date_c      = $_POST['date_c'];
   

   if($db->edit_elearning_data($logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$res_edit_id))
   {
    $flag=1;
   }

    
}


$users_data = array();
$users_data = $db->get_elearning_data_from_id($res_edit_id);
//print_r($users_data);
if(!empty($users_data))
{

   $res_id = $users_data['id'];
   $logo        = $users_data['logo'];
   $address     = $users_data['address'];
   $email       = $users_data['email'];
   $contact     = $users_data['contact']; 
   $heading     = $users_data['heading'];
   $head_para   = $users_data['head_para'];  
   $about_head  = $users_data['about_head'];
   $about_para  = $users_data['about_para'];  
   $sub_a       = $users_data['sub_a'];
   $sub_b       = $users_data['sub_b'];   
   $sub_c       = $users_data['sub_c'];
   $sub_d       = $users_data['sub_d'];
   $sub_e       = $users_data['sub_e'];
   $sub_f       = $users_data['sub_f'];   
   $sub_g       = $users_data['sub_g'];
   $sub_h       = $users_data['sub_h'];
   $stud_a      = $users_data['stud_a'];
   $cour_a      = $users_data['cour_a'];
   $stud_b      = $users_data['stud_b'];
   $cour_b      = $users_data['cour_b'];
   $stud_c      = $users_data['stud_c'];
   $cour_c      = $users_data['cour_c'];
   $stud_d      = $users_data['stud_d'];
   $cour_d      = $users_data['cour_d'];
   $stud_e      = $users_data['stud_e'];
   $cour_e      = $users_data['cour_e'];
   $stud_f      = $users_data['stud_f'];
   $cour_f      = $users_data['cour_f'];
   $team_a      = $users_data['team_a'];
   $desi_a      = $users_data['desi_a'];
   $team_b      = $users_data['team_b'];
   $desi_b      = $users_data['desi_b'];
   $team_c      = $users_data['team_c'];
   $desi_c      = $users_data['desi_c'];
   $team_d      = $users_data['team_d'];
   $desi_d      = $users_data['desi_d'];
   $testi_para_a = $users_data['testi_para_a'];  
   $user_a      = $users_data['user_a'];
   $profession_a = $users_data['profession_a'];
   $testi_para_b = $users_data['testi_para_b'];
   $user_b      = $users_data['user_b'];
   $profession_b = $users_data['profession_b'];
   $blog_a      = $users_data['blog_a'];
   $date_a      = $users_data['date_a'];
   $blog_b      = $users_data['blog_b'];
   $date_b      = $users_data['date_b'];
   $blog_c      = $users_data['blog_c'];
   $date_c      = $users_data['date_c'];
    $slider_img=$users_data['slider_img'];
$about_img=$users_data['about_img'];
$sub_img_a=$users_data['sub_img_a'];
$sub_img_b=$users_data['sub_img_b'];
$sub_img_c=$users_data['sub_img_c'];
$sub_img_d=$users_data['sub_img_d'];
$sub_img_e=$users_data['sub_img_e'];
$sub_img_f=$users_data['sub_img_f'];
$sub_img_g=$users_data['sub_img_g'];
$sub_img_h=$users_data['sub_img_h'];
$course_img_a=$users_data['course_img_a'];
$course_img_b=$users_data['course_img_b'];
$course_img_c=$users_data['course_img_c'];
$course_img_d=$users_data['course_img_d'];
$course_img_e=$users_data['course_img_e'];
$course_img_f=$users_data['course_img_f'];
$staff_img_a=$users_data['staff_img_a'];
$staff_img_b=$users_data['staff_img_b'];
$staff_img_c=$users_data['staff_img_c'];
$staff_img_d=$users_data['staff_img_d'];
$testi_img_a=$users_data['testi_img_a'];
$testi_img_b=$users_data['testi_img_b'];
$blog_img_a=$users_data['blog_img_a'];
$blog_img_b=$users_data['blog_img_b'];
$blog_img_c=$users_data['blog_img_c'];
}



?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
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
    
    <!-- Topbar Start -->
    <form action="edit-elearning.php" method="post">

    <div class="container-fluid d-none d-lg-block">
        <div class="row align-items-center py-4 px-xl-5">
            <div class="col-lg-3">

                <a href="" class="text-decoration-none">
                    <h1 class="m-0"><span class="text-primary">E</span>COURSES</h1>
                </a>

                <div class="form-group" style="border:1px solid orange">
                    <input type="text" class="form-control border-0 p-4" placeholder="Enter Logo Name" name="logo" value="<?php echo $logo; ?>" />
                </div>
            </div>

            <div class="col-lg-3 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-map-marker-alt text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Our Office</h6>
                        <small>123 Street, New York, USA</small>
                         <div class="form-group" style="border:1px solid orange">
                            <input type="text" class="form-control border-0 p-4" placeholder="Address" name="address" value="<?php echo $address; ?>" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-envelope text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Email Us</h6>
                        <small>info@example.com</small>
                         <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Email Id" name="email"  value="<?php echo $email; ?>"/>
                </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-phone text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Call Us</h6>
                        <small>+012 345 6789</small>
                         <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Contact Number" name="contact"  value="<?php echo $contact; ?>"/>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid">
        <div class="row border-top px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
                <a class="d-flex align-items-center justify-content-between bg-secondary w-100 text-decoration-none" data-toggle="collapse" href="#navbar-vertical" style="height: 67px; padding: 0 30px;">
                    <h5 class="text-primary m-0"><i class="fa fa-book-open mr-2"></i>Subjects</h5>
                    <i class="fa fa-angle-down text-primary"></i>
                </a>
                <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0 bg-light" id="navbar-vertical" style="width: calc(100% - 30px); z-index: 9;">
                    <div class="navbar-nav w-100">
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link" data-toggle="dropdown">Web Design <i class="fa fa-angle-down float-right mt-1"></i></a>
                            <div class="dropdown-menu position-absolute bg-secondary border-0 rounded-0 w-100 m-0">
                                <a href="" class="dropdown-item">HTML</a>
                                <a href="" class="dropdown-item">CSS</a>
                                <a href="" class="dropdown-item">jQuery</a>
                            </div>
                        </div>
                        <a href="" class="nav-item nav-link">Apps Design</a>
                        <a href="" class="nav-item nav-link">Marketing</a>
                        <a href="" class="nav-item nav-link">Research</a>
                        <a href="" class="nav-item nav-link">SEO</a>
                    </div>
                </nav>
            </div>
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        <h1 class="m-0"><span class="text-primary">E</span>COURSES</h1>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav py-0">
                            <a href="index.html" class="nav-item nav-link active">Home</a>
                            <a href="about.html" class="nav-item nav-link">About</a>
                            <a href="course.html" class="nav-item nav-link">Courses</a>
                            <a href="teacher.html" class="nav-item nav-link">Teachers</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Blog</a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <a href="blog.html" class="dropdown-item">Blog List</a>
                                    <a href="single.html" class="dropdown-item">Blog Detail</a>
                                </div>
                            </div>
                            <a href="contact.html" class="nav-item nav-link">Contact</a>

                        </div>


                                     
                                     
                </div>
                <a href="contact.html" class="nav-item nav-link">Current User Id:</a>      <input type="text"  class="btn btn-primary py-2 px-4 ml-auto d-none d-lg-block" placeholder="Email Id" name="mobile_number" value="<?php echo $_SESSION['login_mobile_no']; ?>" />
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade" data-ride="carousel">
            <ol class="carousel-indicators">
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active" style="min-height: 300px;">
<img class="position-relative w-100"  style="min-height: 300px; object-fit: cover; "  name="slider_img" src="E_Learning_Images/<?php echo $slider_img; ?> ">                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="p-5" style="width: 100%; max-width: 900px;">
                            <h5 class="text-white text-uppercase mb-md-3">Best Online Courses</h5>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="Your Headding" name="heading"  value="<?php echo $heading; ?>"/>
                             </div>
                            <h1 class="display-3 text-white mb-md-4">Best Education From Your Home</h1>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="Your Paragraph" name="head_para"  value="<?php echo $head_para; ?>"/>
                             </div>
                            <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <img class="img-fluid rounded mb-4 mb-lg-0" src="E_Learning_Images/<?php echo $about_img; ?> " name="about_img" alt="">
                </div>
                <div class="col-lg-7">
                    <div class="text-left mb-4">
                        <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">About Us</h5>
                        <h1>Innovative Way To Learn</h1>
                         <div class="form-group" style="border:1px solid orange">
                            <input type="text" class="form-control border-0 p-4" placeholder="About " name="about_head" value="<?php echo $about_head; ?>"/>
                         </div>
                    </div>
                    <p>Aliquyam accusam clita nonumy ipsum sit sea clita ipsum clita, ipsum dolores amet voluptua duo dolores et sit ipsum rebum, sadipscing et erat eirmod diam kasd labore clita est. Diam sanctus gubergren sit rebum clita amet, sea est sea vero sed et. Sadipscing labore tempor at sit dolor clita consetetur diam. Diam ut diam tempor no et, lorem dolore invidunt no nonumy stet ea labore, dolor justo et sit gubergren diam sed sed no ipsum. Sit tempor ut nonumy elitr dolores justo aliquyam ipsum stet</p>
                    <div class="form-group" style="border:1px solid orange">
                        <input type="text" class="form-control border-0 p-4" placeholder="About us paragraph" name="about_para" value="<?php echo $about_para; ?>"/>
                    </div>
                    <a href="" class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2">Learn More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Category Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Subjects</h5>
                <h1>Explore Top Subjects</h1>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_a; ?> " name="sub_img_a" alt="">
                        <a class="cat-overlay text-white text-decoration-none" >
                            <h4 class="text-white font-weight-medium">Web Design</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_a" value="<?php echo $sub_a; ?>"/>
                             </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_a; ?> " name="sub_img_b" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Development</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_b" value="<?php echo $sub_b; ?>"/>
                             </div>
                           
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_c; ?> " name="sub_img_c" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Game Design</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_c" value="<?php echo $sub_c; ?>"/>
                             </div>
                            
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_d; ?> " name="sub_img_d" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Apps Design</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_d" value="<?php echo $sub_d; ?>"/>
                             </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_e; ?> " name="sub_img_e" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Marketing</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_e" value="<?php echo $sub_e; ?>"/>
                             </div>
                            
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_f; ?> " name="sub_img_f" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Research</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_f" value="<?php echo $sub_f; ?>"/>
                             </div>
                           
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_g; ?> " name="sub_img_g" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Content Writing</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_g" value="<?php echo $sub_g; ?>"/>
                             </div>
                           
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $sub_img_h; ?> " name="sub_img_h" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">SEO</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_h" value="<?php echo $sub_h; ?>"/>
                             </div>
                            
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Category Start -->


    <!-- Courses Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Courses</h5>
                <h1>Our Popular Courses</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $course_img_a; ?> " name="course_img_a" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                 <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_a" value="<?php echo $stud_a; ?>"/>
                                 </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="Course Name" name="cour_a" value="<?php echo $cour_a; ?>"/>
                             </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $course_img_b; ?> " name="course_img_b" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small> 
                                <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name"  name="stud_b" value="<?php echo $stud_b; ?>"/>
                                </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_b" value="<?php echo $cour_b; ?>"/>
                             </div>
                           
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $course_img_c; ?> " name="course_img_c" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small> <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_c" value="<?php echo $stud_c; ?>"/>
                                 </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a> 
                            <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_c" value="<?php echo $cour_c; ?>"/>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $course_img_d; ?> " name="course_img_c" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                    <div class="form-group" style="border:1px solid orange">
                                        <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_d" value="<?php echo $stud_d; ?>"/>
                                    </div>                              
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a> 
                                <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_d" value="<?php echo $cour_d; ?>"/>
                                </div>  
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $course_img_e; ?> " name="course_img_e" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                    <div class="form-group" style="border:1px solid orange">
                                        <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_e" value="<?php echo $stud_e; ?>"/>
                                     </div>                            
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_e" value="<?php echo $cour_e; ?>"/>
                             </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $course_img_f; ?> " name="course_img_f" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small> 
                                <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_f" value="<?php echo $stud_f; ?>"/>
                                </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a> 
                            <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_f" value="<?php echo $cour_f; ?>"/>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->


    <!-- Registration Start 
    <div class="container-fluid bg-registration py-5" style="margin: 90px 0;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="mb-4">
                        <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Need Any Courses</h5>
                        <h1 class="text-white">30% Off For New Students</h1>
                    </div>
                    <p class="text-white">Invidunt lorem justo sanctus clita. Erat lorem labore ea, justo dolor lorem ipsum ut sed eos,
                        ipsum et dolor kasd sit ea justo. Erat justo sed sed diam. Ea et erat ut sed diam sea ipsum est
                        dolor</p>
                    <ul class="list-inline text-white m-0">
                        <li class="py-2"><i class="fa fa-check text-primary mr-3"></i>Labore eos amet dolor amet diam</li>
                        <li class="py-2"><i class="fa fa-check text-primary mr-3"></i>Etsea et sit dolor amet ipsum</li>
                        <li class="py-2"><i class="fa fa-check text-primary mr-3"></i>Diam dolor diam elitripsum vero.</li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0">
                        <div class="card-header bg-light text-center p-4">
                            <h1 class="m-0">Sign Up Now</h1>
                        </div>
                        <div class="card-body rounded-bottom bg-primary p-5">
                            <form>
                                <div class="form-group">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" required="required" />
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control border-0 p-4" placeholder="Your email" required="required" />
                                </div>
                                <div class="form-group">
                                    <select class="custom-select border-0 px-4" style="height: 47px;">
                                        <option selected>Select a course</option>
                                        <option value="1">Course 1</option>
                                        <option value="2">Course 1</option>
                                        <option value="3">Course 1</option>
                                    </select>
                                </div>
                                <div>
                                    <button class="btn btn-dark btn-block border-0 py-3" type="submit">Sign Up Now</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   Registration End -->


    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Teachers</h5>
                <h1>Meet Our Teachers</h1>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="E_Learning_Images/<?php echo $staff_img_a; ?> " name="staff_img_a" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name"  name="team_a" value="<?php echo $team_a; ?>"/>
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_a" value="<?php echo $desi_a; ?>"/>
                             </div>  
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="E_Learning_Images/<?php echo $staff_img_b; ?> " name="staff_img_b" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name" name="team_b" value="<?php echo $team_b; ?>"/>
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_b" value="<?php echo $desi_b; ?>"/>
                             </div>  
                        </div>
                    </div>
                </div>           
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="E_Learning_Images/<?php echo $staff_img_c; ?> " name="staff_img_c" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name" name="team_c" value="<?php echo $team_c; ?>"/>
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_c" value="<?php echo $desi_c; ?>"/>
                             </div>  
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="E_Learning_Images/<?php echo $staff_img_d; ?> " name="staff_img_d" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name" name="team_d" value="<?php echo $team_d; ?>"/>
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_d" value="<?php echo $desi_d; ?>"/>
                             </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


    <!-- Testimonial Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Testimonial</h5>
                <h1>What Say Our Students</h1>
            </div>
            

<div class="row justify-content-center">
                <div class="col-lg-8">
                    
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-normal mb-4">Dolor eirmod diam stet kasd sed. Aliqu rebum est eos. Rebum elitr dolore et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</h4>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type" name="testi_para_a" value="<?php echo $testi_para_a; ?>"/>
                             </div>  
                            <img class="img-fluid mx-auto mb-3" src="E_Learning_Images/<?php echo $testi_img_a; ?> " name="testi_img_a" alt="">
                            <h5 class="m-0">Client Name</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="user_a" value="<?php echo $user_a; ?>"/>
                             </div>  
                            <span>Profession</span>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="profession_a" value="<?php echo $profession_a; ?>"/>
                             </div>  
                        </div>
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-normal mb-4">Dolor eirmod diam stet kasd sed. Aliqu rebum est eos. Rebum elitr dolore et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</h4>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="testi_para_b" value="<?php echo $testi_para_b; ?>"/>
                             </div>  
                            <img class="img-fluid mx-auto mb-3" src="E_Learning_Images/<?php echo $testi_img_b; ?> " name="testi_img_b" alt="">
                            <h5 class="m-0">Client Name</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="user_b" value="<?php echo $user_b; ?>"/>
                             </div>  
                            <span>Profession</span>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="profession_b" value="<?php echo $profession_b; ?>"/>
                             </div>  
                       
                        
    </div>

            
               </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->


    <!-- Blog Start -->
    <div class="container-fluid py-5">
        <div class="container pt-5 pb-3">
            <div class="text-center mb-5">
                <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Our Blog</h5>
                <h1>Latest From Our Blog</h1>
            </div>
            <div class="row pb-3">
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $blog_img_a; ?> " name="blog_img_a" alt="">
                        <a class="blog-overlay text-decoration-none" >
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut clita</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type " name="blog_a"  value="<?php echo $blog_a; ?>"/>
                             </div>  
                            <p class="text-primary m-0">Jan 01, 2050</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="date" class="form-control border-0 p-4" placeholder="type"  name="date_a" value="<?php echo $date_a; ?>"/>
                             </div>  
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $blog_img_b; ?> " name="blog_img_b" alt="">
                        <a class="blog-overlay text-decoration-none" >
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut clita</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type" name="blog_b" value="<?php echo $blog_b; ?>"/>
                             </div>  
                            <p class="text-primary m-0">Jan 01, 2050</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="date" class="form-control border-0 p-4" placeholder="type" name="date_b"  value="<?php echo $date_b; ?>"/>
                             </div>  
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="E_Learning_Images/<?php echo $blog_img_c; ?> " name="blog_img_c" alt="">
                        <a class="blog-overlay text-decoration-none" >
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut clita</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type" name="blog_c" value="<?php echo $blog_c; ?>"/>
                             </div>  
                            <p class="text-primary m-0">Jan 01, 2050</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="date" class="form-control border-0 p-4" placeholder="type" name="date_c" value="<?php echo $date_c; ?>"/>
                             </div>  
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
        <div class="row pt-5">
            <div class="col-lg-7 col-md-12">
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Get In Touch</h5>
                        <p><i class="fa fa-map-marker-alt mr-2"></i>123 Street, New York, USA</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>+012 345 67890</p>
                        <p><i class="fa fa-envelope mr-2"></i>info@example.com</p>
                        <div class="d-flex justify-content-start mt-4">
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-outline-light btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Our Courses</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Web Design</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Apps Design</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Marketing</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Research</a>
                            <a class="text-white" href="#"><i class="fa fa-angle-right mr-2"></i>SEO</a>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>

    <input type="submit" name="submit" value="Submit" style="margin-left: 900px;">
    </div>

    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
                <p class="m-0 text-white">&copy; <a href="#">Domain Name</a>. All Rights Reserved. Designed by <a href="hdreamtech.in">Dream Technology</a>
                </p>
            </div>
            <div class="col-lg-6 text-center text-md-right">
                <ul class="nav d-inline-flex">
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Privacy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Terms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Help</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Footer End -->

</form>
    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>