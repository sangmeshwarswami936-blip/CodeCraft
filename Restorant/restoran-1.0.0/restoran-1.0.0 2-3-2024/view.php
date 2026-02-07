<?php
//import functions
require_once('lib/functions.php');
$db= new class_functions(); 

$res_edit_id="";
    if(isset($_GET['viewpage_id']))
   {
      $res_edit_id =  $_GET['viewpage_id'];
      $_SESSION['viewpage_id'] =  $res_edit_id;
   }
   else if(isset($_SESSION['viewpage_id']))
   {
      $res_edit_id =  $_SESSION['viewpage_id'];
   }
  
/*$res_edit_id = "";
if(isset($_GET['viewpage_id']))
{
    $res_edit_id = $_GET['viewpage_id'];
    $_SESSION['viewpage_id'] = $res_edit_id;  
}
else if(isset($_SESSION['viewpage_id']))
{
	$res_edit_id = $_SESSION['viewpage_id'];
}

if(isset($_POST['submit_btn']))
{
   $box_a = $_POST['box_a'];
   $box_b = $_POST['box_b'];
   $master_chefs_a = $_POST['master_chefs_a'];
   $master_chefs_b = $_POST['master_chefs_b']; 
   $quality_food_a = $_POST['quality_food_a'];
   $quality_food_b = $_POST['quality_food_b'];  
   $online_order_a = $_POST['online_order_a'];
   $online_order_b = $_POST['online_order_b'];  
   $service_a = $_POST['service_a'];
   $service_b = $_POST['service_b'];   
   $about_us_a = $_POST['about_us_a'];
   $about_us_b = $_POST['about_us_b'];
   $about_us_c = $_POST['about_us_c'];
   $about_us_d = $_POST['about_us_d'];   
   $breakfast_box_a = $_POST['breakfast_box_a'];
   $breakfast_box_b = $_POST['breakfast_box_b'];
   $breakfast_box_c = $_POST['breakfast_box_c'];
   $breakfast_box_d = $_POST['breakfast_box_d'];
   $breakfast_box_e = $_POST['breakfast_box_e'];
   $breakfast_box_f = $_POST['breakfast_box_f'];
   $breakfast_box_g = $_POST['breakfast_box_g'];
   $breakfast_box_h = $_POST['breakfast_box_h'];
   $breakfast_box_i = $_POST['breakfast_box_i'];
   $breakfast_box_j = $_POST['breakfast_box_j'];
   $breakfast_box_k = $_POST['breakfast_box_k'];
   $breakfast_box_l = $_POST['breakfast_box_l'];
   $breakfast_box_m = $_POST['breakfast_box_m'];
   $breakfast_box_n = $_POST['breakfast_box_n'];
   $breakfast_box_o = $_POST['breakfast_box_o'];
   $breakfast_box_p = $_POST['breakfast_box_p'];
   $breakfast_box_q = $_POST['breakfast_box_q'];
   $breakfast_box_r = $_POST['breakfast_box_r'];
   $breakfast_box_s = $_POST['breakfast_box_s'];
   $breakfast_box_t = $_POST['breakfast_box_t'];
   $breakfast_box_u = $_POST['breakfast_box_u'];
   $breakfast_box_v = $_POST['breakfast_box_v'];
   $breakfast_box_w = $_POST['breakfast_box_w'];
   $breakfast_box_x = $_POST['breakfast_box_x'];  
   $launch_box_a = $_POST['launch_box_a'];
   $launch_box_b = $_POST['launch_box_b'];
   $launch_box_c = $_POST['launch_box_c'];
   $launch_box_d = $_POST['launch_box_d'];
   $launch_box_e = $_POST['launch_box_e'];
   $launch_box_f = $_POST['launch_box_f'];
   $launch_box_g = $_POST['launch_box_g'];
   $launch_box_h = $_POST['launch_box_h'];
   $launch_box_i = $_POST['launch_box_i'];
   $launch_box_j = $_POST['launch_box_j'];
   $launch_box_k = $_POST['launch_box_k'];
   $launch_box_l = $_POST['launch_box_l'];
   $launch_box_m = $_POST['launch_box_m'];
   $launch_box_n = $_POST['launch_box_n'];
   $launch_box_o = $_POST['launch_box_o'];
   $launch_box_p = $_POST['launch_box_p'];
   $launch_box_q = $_POST['launch_box_q'];
   $launch_box_r = $_POST['launch_box_r'];
   $launch_box_u = $_POST['launch_box_u'];
   $launch_box_v = $_POST['launch_box_v'];
   $launch_box_w = $_POST['launch_box_w'];
   $launch_box_x = $_POST['launch_box_x'];   
   $dinner_a = $_POST['dinner_a'];
   $dinner_b = $_POST['dinner_b'];
   $dinner_c = $_POST['dinner_c'];
   $dinner_d = $_POST['dinner_d'];
   $dinner_e = $_POST['dinner_e'];
   $dinner_f = $_POST['dinner_f'];
   $dinner_g = $_POST['dinner_g'];
   $dinner_h = $_POST['dinner_h'];
   $dinner_i = $_POST['dinner_i'];
   $dinner_j = $_POST['dinner_j'];
   $dinner_k = $_POST['dinner_k'];
   $dinner_l = $_POST['dinner_l'];
   $dinner_m = $_POST['dinner_m'];
   $dinner_n = $_POST['dinner_n'];
   $dinner_o = $_POST['dinner_o'];
   $dinner_p = $_POST['dinner_p'];
   $dinner_q = $_POST['dinner_q'];
   $dinner_r = $_POST['dinner_r'];
   $dinner_u = $_POST['dinner_u'];
   $dinner_v = $_POST['dinner_v'];
   $dinner_w = $_POST['dinner_w'];
   $dinner_x = $_POST['dinner_x'];   
   $cu_name  = $_POST['cu_name'];
   $cu_email = $_POST['cu_email'];
   $cu_date  = $_POST['cu_date'];
   $cu_people = $_POST['cu_people'];
   $special_request = $_POST['special_request'];  
   $team_one_a = $_POST['team_one_a'];
   $team_one_b = $_POST['team_one_b'];
   $team_one_c = $_POST['team_one_c'];  
   $team_two_a = $_POST['team_two_a'];
   $team_two_b = $_POST['team_two_b'];
   $team_two_c = $_POST['team_two_c']; 
   $team_three_a = $_POST['team_three_a'];
   $team_three_b = $_POST['team_three_b'];
   $team_three_c = $_POST['team_three_c'];   
   $teteam_four_a = $_POST['teteam_four_a'];
   $teteam_four_b = $_POST['teteam_four_b'];
   $teteam_four_c = $_POST['teteam_four_c'];   
   $testimonial_one_a = $_POST['testimonial_one_a'];
   $testimonial_one_b = $_POST['testimonial_one_b'];
   $testimonial_one_c = $_POST['testimonial_one_c'];
   $testimonial_one_d = $_POST['testimonial_one_d']; 
   $testimonial_two_a = $_POST['testimonial_two_a'];
   $testimonial_two_b = $_POST['testimonial_two_b'];
   $testimonial_two_c = $_POST['testimonial_two_c'];
   $testimonial_two_d = $_POST['testimonial_two_d'];  
   $testimonial_th_a = $_POST['testimonial_th_a'];
   $testimonial_th_b = $_POST['testimonial_th_b'];
   $testimonial_th_c = $_POST['testimonial_th_c'];
   $testimonial_th_d = $_POST['testimonial_th_d'];  
   $testimonial_four_a = $_POST['testimonial_four_a'];
   $testimonial_four_b = $_POST['testimonial_four_b'];
   $testimonial_four_c = $_POST['testimonial_four_c'];
   $testimonial_four_d = $_POST['testimonial_four_d'];  
   $contact_a = $_POST['contact_a'];
   $contact_b = $_POST['contact_b'];
   $contact_c = $_POST['contact_c'];   
   $opening_a = $_POST['opening_a'];
   $opening_b = $_POST['opening_b'];

   $db->update($box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_box_a,$breakfast_box_b,$breakfast_box_c,$breakfast_box_d,$breakfast_box_e,$breakfast_box_f,$breakfast_box_g,$breakfast_box_h,$breakfast_box_i,$breakfast_box_j,$breakfast_box_k,$breakfast_box_l,$breakfast_box_m ,$breakfast_box_n ,$breakfast_box_o,$breakfast_box_p,$breakfast_box_q ,$breakfast_box_r,$breakfast_box_s,$breakfast_box_t,$breakfast_box_u,$breakfast_box_v,$breakfast_box_w,$breakfast_box_x ,$launch_box_a ,$launch_box_b ,$launch_box_c ,$launch_box_d ,$launch_box_e ,$launch_box_f ,$launch_box_g ,$launch_box_h ,$launch_box_i ,$launch_box_j ,$launch_box_k,$launch_box_l ,$launch_box_m,$launch_box_n,$launch_box_o,$launch_box_p,$launch_box_q,$launch_box_r,$launch_box_u ,$launch_box_v ,$launch_box_w,$launch_box_x,$dinner_a ,$dinner_b ,$dinner_c  ,$dinner_d ,$dinner_e  ,$dinner_f  ,$dinner_g  ,$dinner_h ,$dinner_i  ,$dinner_j ,$dinner_k  ,$dinner_l  ,$dinner_m  ,$dinner_n  ,$dinner_o  ,$dinner_p  ,$dinner_q  ,$dinner_r  ,$dinner_u  ,$dinner_v  ,$dinner_w  ,$dinner_x  ,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b ,$team_one_c    ,$team_two_a  ,$team_two_b  ,$team_two_c   ,$team_three_a  ,$team_three_b  ,$team_three_c     ,$teteam_four_a  ,$teteam_four_b  ,$teteam_four_c,$testimonial_one_a  ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d   ,$testimonial_two_a  ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d,$testimonial_th_a,$testimonial_th_b,$testimonial_th_c,$testimonial_th_d ,$testimonial_four_a ,$testimonial_four_b  ,$testimonial_four_c ,$testimonial_four_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b);



	
}*/

$users_data = array();
$users_data = $db->get_restoran_data_from_id($res_edit_id);
//print_r($users_data);
if(!empty($users_data))
{
	
   $res_id = $users_data['id'];
   $box_a = $users_data['box_a'];
   $box_b = $users_data['box_b'];
   $master_chefs_a = $users_data['master_chefs_a'];
   $master_chefs_b = $users_data['master_chefs_b']; 
   $quality_food_a = $users_data['quality_food_a'];
   $quality_food_b = $users_data['quality_food_b'];  
   $online_order_a = $users_data['online_order_a'];
   $online_order_b = $users_data['online_order_b'];  
   $service_a = $users_data['service_a'];
   $service_b = $users_data['service_b'];   
   $about_us_a = $users_data['about_us_a'];
   $about_us_b = $users_data['about_us_b'];
   $about_us_c = $users_data['about_us_c'];
   $about_us_d = $users_data['about_us_d'];   

    $breakfast_title_a=$users_data['breakfast_title_a'];
    $breakfast_title_b=$users_data['breakfast_title_b'];
    $breakfast_title_c=$users_data['breakfast_title_c'];
    $breakfast_title_d=$users_data['breakfast_title_d'];
   //$breakfast_box_a = $users_data['breakfast_box_a'];
   $breakfast_box_b = $users_data['breakfast_box_b'];
   $breakfast_box_c = $users_data['breakfast_box_c'];
   //$breakfast_box_d = $users_data['breakfast_box_d'];
   $breakfast_box_e = $users_data['breakfast_box_e'];
   $breakfast_box_f = $users_data['breakfast_box_f'];
  // $breakfast_box_g = $users_data['breakfast_box_g'];
   $breakfast_box_h = $users_data['breakfast_box_h'];
   $breakfast_box_i = $users_data['breakfast_box_i'];
  // $breakfast_box_j = $users_data['breakfast_box_j'];
   $breakfast_box_k = $users_data['breakfast_box_k'];
   $breakfast_box_l = $users_data['breakfast_box_l'];
  // $breakfast_box_m = $users_data['breakfast_box_m'];
   
   $cu_name  = $users_data['cu_name'];
   $cu_email = $users_data['cu_email'];
   $cu_date  = $users_data['cu_date'];
   $cu_people = $users_data['cu_people'];
   $special_request = $users_data['special_request'];  
   $team_one_a = $users_data['team_one_a'];
   $team_one_b = $users_data['team_one_b'];
 //  $team_one_c = $users_data['team_one_c'];  
   $team_two_a = $users_data['team_two_a'];
   $team_two_b = $users_data['team_two_b'];
 //  $team_two_c = $users_data['team_two_c']; 
   $team_three_a = $users_data['team_three_a'];
   $team_three_b = $users_data['team_three_b'];
 //  $team_three_c = $users_data['team_three_c'];   
   $teteam_four_a = $users_data['teteam_four_a'];
   $teteam_four_b = $users_data['teteam_four_b'];
 //  $teteam_four_c = $users_data['teteam_four_c'];   
 //  $testimonial_one_a = $users_data['testimonial_one_a'];
   $testimonial_one_b = $users_data['testimonial_one_b'];
   $testimonial_one_c = $users_data['testimonial_one_c'];
   $testimonial_one_d = $users_data['testimonial_one_d']; 
 //  $testimonial_two_a = $users_data['testimonial_two_a'];
   $testimonial_two_b = $users_data['testimonial_two_b'];
   $testimonial_two_c = $users_data['testimonial_two_c'];
   $testimonial_two_d = $users_data['testimonial_two_d'];  
 //  $testimonial_th_a = $users_data['testimonial_th_a'];
   
   $contact_a = $users_data['contact_a'];
   $contact_b = $users_data['contact_b'];
   $contact_c = $users_data['contact_c'];   
   $opening_a = $users_data['opening_a'];
   $opening_b = $users_data['opening_b'];
   
$back_img= $users_data['back_img'];
$about_img_a= $users_data['about_img_a'];
$about_img_b= $users_data['about_img_b'];
$about_img_c= $users_data['about_img_c'];
$about_img_d= $users_data['about_img_d'];
    $item_img_a=$users_data['item_img_a'];
    $item_img_b=$users_data['item_img_b'];
    $item_img_c=$users_data['item_img_c'];
    $item_img_d=$users_data['item_img_d'];
$team_img_a= $users_data['team_img_a'];
$team_img_b= $users_data['team_img_b'];
$team_img_c= $users_data['team_img_c'];
$team_img_d= $users_data['team_img_d'];
$testimonial_img=$users_data['testimonial_img'];

    $testimonial_img_a=$users_data['testimonial_img_a'];

   $date = $users_data['date'];
   $time = $users_data['time'];
}

?>
<html lang="en">
<style>
.form-control
{
	    width: 50% !important;
		height: 60px;
		font-size: 2rem;
}
.form-controls
{
	 width: 100% !important;
		height: 50px;
		
}
.form-resize
{
	 width: 80% !important;
		height: 70px;
}
.form-size
{
	 width: 50% !important;
		height: 30px;
		font-size: 1rem;
}
.form-paragraph
{
	 width: 90% !important;
		height: 50px;
		font-size: 1rem;
	color: #black;
}
.max-hight
{
	width: 50% !important;
	height: 70px;
}
.max-width
{
	width: 30% !important;
	height: 40px;
}
.field
{
	width: 70% !important;
	height: 40px;
	font-size: 1rem;
}
.field-width
{
	width: 30% !important;
	height: 20px;
	font-size: 1rem;
	
}
.placeholder
{
	color:black;
}
.placeholders
{
	color:black;
}
.inputbox
{
	color:pink;
}

/********** Template CSS **********/
:root {
    --primary: #FEA116;
    --light: #F1F8FF;
    --dark: #0F172B;
}

.ff-secondary {
    font-family: 'Pacifico', cursive;
}

.fw-medium {
    font-weight: 600 !important;
}

.fw-semi-bold {
    font-weight: 700 !important;
}

.back-to-top {
    position: fixed;
    display: none;
    right: 45px;
    bottom: 45px;
    z-index: 99;
}


/*** Spinner ***/
#spinner {
    opacity: 0;
    visibility: hidden;
    transition: opacity .5s ease-out, visibility 0s linear .5s;
    z-index: 99999;
}

#spinner.show {
    transition: opacity .5s ease-out, visibility 0s linear 0s;
    visibility: visible;
    opacity: 1;
}


/*** Button ***/
.btn {
    font-family: 'Nunito', sans-serif;
    font-weight: 500;
    text-transform: uppercase;
    transition: .5s;
}

.btn.btn-primary,
.btn.btn-secondary {
    color: #FFFFFF;
}

.btn-square {
    width: 38px;
    height: 38px;
}

.btn-sm-square {
    width: 32px;
    height: 32px;
}

.btn-lg-square {
    width: 48px;
    height: 48px;
}

.btn-square,
.btn-sm-square,
.btn-lg-square {
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: normal;
    border-radius: 2px;
}


/*** Navbar ***/
.navbar-dark .navbar-nav .nav-link {
    position: relative;
    margin-left: 25px;
    padding: 35px 0;
    font-size: 15px;
    color: var(--light) !important;
    text-transform: uppercase;
    font-weight: 500;
    outline: none;
    transition: .5s;
}

.sticky-top.navbar-dark .navbar-nav .nav-link {
    padding: 20px 0;
}

.navbar-dark .navbar-nav .nav-link:hover,
.navbar-dark .navbar-nav .nav-link.active {
    color: var(--primary) !important;
}

.navbar-dark .navbar-brand img {
    max-height: 60px;
    transition: .5s;
}

.sticky-top.navbar-dark .navbar-brand img {
    max-height: 45px;
}

@media (max-width: 991.98px) {
    .sticky-top.navbar-dark {
        position: relative;
    }

    .navbar-dark .navbar-collapse {
        margin-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, .1)
    }

    .navbar-dark .navbar-nav .nav-link,
    .sticky-top.navbar-dark .navbar-nav .nav-link {
        padding: 10px 0;
        margin-left: 0;
    }

    .navbar-dark .navbar-brand img {
        max-height: 45px;
    }
}

@media (min-width: 992px) {
    .navbar-dark {
        position: absolute;
        width: 100%;
        top: 0;
        left: 0;
        z-index: 999;
        background: transparent !important;
    }
    
    .sticky-top.navbar-dark {
        position: fixed;
        background: var(--dark) !important;
    }
}


/*** Hero Header ***/
.hero-header {
    background: linear-gradient(rgba(15, 23, 43, .9), rgba(15, 23, 43, .9)), url(../img/bg-hero.jpg);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
}

.hero-header img {
    animation: imgRotate 50s linear infinite;
}

@keyframes imgRotate { 
    100% { 
        transform: rotate(360deg); 
    } 
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, .5);
}


/*** Section Title ***/
.section-title {
    position: relative;
    display: inline-block;
}

.section-title::before {
    position: absolute;
    content: "";
    width: 45px;
    height: 2px;
    top: 50%;
    left: -55px;
    margin-top: -1px;
    background: var(--primary);
}

.section-title::after {
    position: absolute;
    content: "";
    width: 45px;
    height: 2px;
    top: 50%;
    right: -55px;
    margin-top: -1px;
    background: var(--primary);
}

.section-title.text-start::before,
.section-title.text-end::after {
    display: none;
}


/*** Service ***/
.service-item {
    box-shadow: 0 0 45px rgba(0, 0, 0, .08);
    transition: .5s;
}

.service-item:hover {
    background: var(--primary);
}

.service-item * {
    transition: .5s;
}

.service-item:hover * {
    color: var(--light) !important;
}


/*** Food Menu ***/
.nav-pills .nav-item .active {
    border-bottom: 2px solid var(--primary);
}


/*** Youtube Video ***/
.video {
    position: relative;
    height: 100%;
    min-height: 500px;
    background: linear-gradient(rgba(15, 23, 43, .1), rgba(15, 23, 43, .1)), url(../img/video.jpg);
    background-position: center center;
    background-repeat: no-repeat;
    background-size: cover;
}

.video .btn-play {
    position: absolute;
    z-index: 3;
    top: 50%;
    left: 50%;
    transform: translateX(-50%) translateY(-50%);
    box-sizing: content-box;
    display: block;
    width: 32px;
    height: 44px;
    border-radius: 50%;
    border: none;
    outline: none;
    padding: 18px 20px 18px 28px;
}

.video .btn-play:before {
    content: "";
    position: absolute;
    z-index: 0;
    left: 50%;
    top: 50%;
    transform: translateX(-50%) translateY(-50%);
    display: block;
    width: 100px;
    height: 100px;
    background: var(--primary);
    border-radius: 50%;
    animation: pulse-border 1500ms ease-out infinite;
}

.video .btn-play:after {
    content: "";
    position: absolute;
    z-index: 1;
    left: 50%;
    top: 50%;
    transform: translateX(-50%) translateY(-50%);
    display: block;
    width: 100px;
    height: 100px;
    background: var(--primary);
    border-radius: 50%;
    transition: all 200ms;
}

.video .btn-play img {
    position: relative;
    z-index: 3;
    max-width: 100%;
    width: auto;
    height: auto;
}

.video .btn-play span {
    display: block;
    position: relative;
    z-index: 3;
    width: 0;
    height: 0;
    border-left: 32px solid var(--dark);
    border-top: 22px solid transparent;
    border-bottom: 22px solid transparent;
}

@keyframes pulse-border {
    0% {
        transform: translateX(-50%) translateY(-50%) translateZ(0) scale(1);
        opacity: 1;
    }

    100% {
        transform: translateX(-50%) translateY(-50%) translateZ(0) scale(1.5);
        opacity: 0;
    }
}

#videoModal {
    z-index: 99999;
}

#videoModal .modal-dialog {
    position: relative;
    max-width: 800px;
    margin: 60px auto 0 auto;
}

#videoModal .modal-body {
    position: relative;
    padding: 0px;
}

#videoModal .close {
    position: absolute;
    width: 30px;
    height: 30px;
    right: 0px;
    top: -30px;
    z-index: 999;
    font-size: 30px;
    font-weight: normal;
    color: #FFFFFF;
    background: #000000;
    opacity: 1;
}


/*** Team ***/
.team-item {
    box-shadow: 0 0 45px rgba(0, 0, 0, .08);
    height: calc(100% - 38px);
    transition: .5s;
}

.team-item img {
    transition: .5s;
}

.team-item:hover img {
    transform: scale(1.1);
}

.team-item:hover {
    height: 100%;
}

.team-item .btn {
    border-radius: 38px 38px 0 0;
}


/*** Testimonial ***/
.testimonial-carousel .owl-item .testimonial-item,
.testimonial-carousel .owl-item.center .testimonial-item * {
    transition: .5s;
}

.testimonial-carousel .owl-item.center .testimonial-item {
    background: var(--primary) !important;
    border-color: var(--primary) !important;
}

.testimonial-carousel .owl-item.center .testimonial-item * {
    color: var(--light) !important;
}

.testimonial-carousel .owl-dots {
    margin-top: 24px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
}

.testimonial-carousel .owl-dot {
    position: relative;
    display: inline-block;
    margin: 0 5px;
    width: 15px;
    height: 15px;
    border: 1px solid #CCCCCC;
    border-radius: 15px;
    transition: .5s;
}

.testimonial-carousel .owl-dot.active {
    background: var(--primary);
    border-color: var(--primary);
}


/*** Footer ***/
.footer .btn.btn-social {
    margin-right: 5px;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--light);
    border: 1px solid #FFFFFF;
    border-radius: 35px;
    transition: .3s;
}

.footer .btn.btn-social:hover {
    color: var(--primary);
}

.footer .btn.btn-link {
    display: block;
    margin-bottom: 5px;
    padding: 0;
    text-align: left;
    color: #FFFFFF;
    font-size: 15px;
    font-weight: normal;
    text-transform: capitalize;
    transition: .3s;
}

.footer .btn.btn-link::before {
    position: relative;
    content: "\f105";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    margin-right: 10px;
}

.footer .btn.btn-link:hover {
    letter-spacing: 1px;
    box-shadow: none;
}

.footer .copyright {
    padding: 25px 0;
    font-size: 15px;
    border-top: 1px solid rgba(256, 256, 256, .1);
}

.footer .copyright a {
    color: var(--light);
}

.footer .footer-menu a {
    margin-right: 15px;
    padding-right: 15px;
    border-right: 1px solid rgba(255, 255, 255, .1);
}

.footer .footer-menu a:last-child {
    margin-right: 0;
    padding-right: 0;
    border-right: none;
}
</style>
<head>
    <meta charset="utf-8">
    <title>Restoran - Bootstrap Restaurant Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
</head>

<body>
    <a id="downloadLink" href="download_page.php" download>Download page</a>

    <script>
        $(document).ready(function() {
            // Get the current page URL
            var currentPageURL = window.location.href;

            // Update the href attribute of the download link to the current page URL
            $('#downloadLink').attr('href', currentPageURL);
        });
    </script>
  <form action="view.php" method="POST">
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar & Hero Start -->
        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><i class="fa fa-utensils me-3"></i>Restoran</h1>
                    <!-- <img src="img/logo.png" alt="Logo"> -->
                </a>
		
                
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0 pe-4">
                        <a href="index.html" class="nav-item nav-link active">Home</a>
                        <a href="about.html" class="nav-item nav-link">About</a>
                        <a href="service.html" class="nav-item nav-link">Service</a>
                        <a href="menu.html" class="nav-item nav-link">Menu</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="booking.html" class="dropdown-item">Booking</a>
                                <a href="team.html" class="dropdown-item">Our Team</a>
                                <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            </div>
                        </div>
                        <a href="contact.html" class="nav-item nav-link">Contact</a>
                    </div>
                    <a href="" class="btn btn-primary py-2 px-4">Book A Table</a>
                </div>
            </nav>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container my-5 py-5">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 text-center text-lg-start">
                            <h1 class="display-3 text-white animated slideInLeft"><?php echo $box_a; ?></h1>
                            <p class="text-white animated slideInLeft mb-4 pb-2"><?php echo $box_b; ?></p>
                            
							
							
							<a href="" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Book A Table</a>
                        </div>
                        <div class="col-lg-6 text-center text-lg-end overflow-hidden">
                            <img class="img-fluid" src="Restorant_Image_Gallary/<?php echo $back_img; ?>" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4 placeholder">
                                <i class="fa fa-3x fa-user-tie text-primary mb-4"></i>
                                <h5><?php echo $master_chefs_a; ?></h5>
                                <p><?php echo $master_chefs_b; ?></p>
							
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-utensils text-primary mb-4"></i>
                                <h5><?php echo $quality_food_a; ?></h5>
                                <p><?php echo $quality_food_b; ?></p>
								
							
								
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-cart-plus text-primary mb-4"></i>
                                <h5><?php echo $online_order_a; ?></h5>
                                <p><?php echo $online_order_b; ?></p>
								
							
								
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-headset text-primary mb-4"></i>
                                <h5><?php echo $service_a; ?></h5>
                                <p><?php echo $service_b; ?></p>
								
							
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="row g-3">
                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="Restorant_Image_Gallary/<?php echo $about_img_a; ?>">
                            </div>
                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.3s" src="Restorant_Image_Gallary/<?php echo $about_img_b; ?>"  style="margin-top: 25%;">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.5s" src="Restorant_Image_Gallary/<?php echo $about_img_c; ?>" >
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.7s" src="Restorant_Image_Gallary/<?php echo $about_img_d; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">About Us</h5>
                        <h1 class="mb-4">WelCome to <?php echo $about_us_a; ?> <i class="fa fa-utensils text-primary me-2"></i>Restoran</h1>
                        <p class="mb-4"><?php echo $about_us_b; ?>.</p>
                        <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p>
                        <div class="row g-4 mb-4">
							
			
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">15</h1>
                                    <div class="ps-4">
                                        <p class="mb-0">Years of</p>
                                        <h6 class="text-uppercase mb-0">Experience: <br> <?php echo $about_us_c; ?></h6>
										
                                    </div>
                                </div>											
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">50</h1>
                                    <div class="placeholder">
                                        <p class="mb-0">Popular</p>
                                        <h6 class="placeholder mb-0">Master Chefs: <br> <?php echo $about_us_d; ?></h6>
											
                                    </div>
                                </div>
                            </div><br><br><br>

                        <a class="btn btn-primary py-3 px-5 mt-2" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->
<br>
<br>
<br>

        <!-- Menu Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Food Menu</h5>
                    <h1 class="mb-5">Most Popular Items</h1>
                </div>
                <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.1s">
                    <ul class="nav nav-pills d-inline-flex justify-content-center border-bottom mb-5">
                        <li class="nav-item">
                            <a class="d-flex align-items-center text-start mx-3 ms-0 pb-3 active" data-bs-toggle="pill" href="#tab-1">
                                <i class="fa fa-coffee fa-2x text-primary"></i>
                                <div class="ps-3">
                                    <small class="text-body">Popular</small>
                                    <h6 class="mt-n1 mb-0">Breakfast</h6>
                                </div>
                            </a>
                        </li>
                        
                    </ul>
                    <div class="tab-content">
                        <div id="tab-1" class="tab-pane fade show p-0 active">
                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="Restorant_Image_Gallary/<?php echo $item_img_a; ?>" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                               
											 <span class="text-primary"><?php echo $breakfast_title_a; ?></span>
                                                <span class="text-primary" class="field" ><?php echo $breakfast_box_b; ?></span>
											
                                            </h5>
                                            <small class="fst-italic"><?php echo $breakfast_box_c; ?></small>
											
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="Restorant_Image_Gallary/<?php echo $item_img_b; ?>" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                               
												 <span class="text-primary"><?php echo $breakfast_title_b; ?></span>
                                                <span class="text-primary"><?php echo $breakfast_box_e; ?></span>
												
                                            </h5>
                                            <small class="fst-italic"><?php echo $breakfast_box_f; ?></small>
											
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="Restorant_Image_Gallary/<?php echo $item_img_c; ?>" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                 <span class="text-primary"><?php echo $breakfast_title_c; ?></span>
												
                                                <span class="text-primary"><?php echo $breakfast_box_h; ?></span>
												
                                            </h5>
                                            <small class="fst-italic"><?php echo $breakfast_box_i; ?></small>
											
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="Restorant_Image_Gallary/<?php echo $item_img_d; ?>" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                               <span class="text-primary"><?php echo $breakfast_title_d; ?></span>
												
                                                <span class="text-primary"><?php echo $breakfast_box_k; ?></span>
												
                                            </h5>
                                            <small class="fst-italic"><?php echo $breakfast_box_l; ?></small>
												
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
        </div>
        <!-- Menu End -->


        <!-- Reservation Start -->
        <div class="container-xxl py-5 px-0 wow fadeInUp" data-wow-delay="0.1s">
            <div class="row g-0">
                <div class="col-md-6">
                    <div class="video">
                        <button type="button" class="btn-play" data-bs-toggle="modal" data-src="https://www.youtube.com/embed/DWRcNpR6Kdc" data-bs-target="#videoModal">
                            <span></span>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 bg-dark d-flex align-items-center">
                    <div class="p-5 wow fadeInUp" data-wow-delay="0.2s">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">Reservation</h5>
                        <h1 class="text-white mb-4">Book A Table Online</h1>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6"><label >Your Name</label>
                                    <div class="form-floating">
                                        <input type="text" name="cu_name" class="form-controls" id="name" value="<?php echo $cu_name; ?>">
                                        
                                    </div>
                                </div>
                                <div class="col-md-6"> <label for="email">Your Email</label>
                                    <div class="form-floating">
                                        <input type="email" name="cu_email" class="form-controls" id="email" value="<?php echo $cu_email; ?>">
                                       
                                    </div>
                                </div>
                                <div class="col-md-6"> <label for="datetime">Date & Time</label>
                                    <div class="form-floating date" id="date3" data-target-input="nearest">
                                        <input type="text" class="form-controls datetimepicker-input" id="datetime" name="cu_date" data-target="#date3" data-toggle="datetimepicker" value="<?php echo $cu_date; ?>" />
                                       
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select name="cu_people" class="form-controls" id="select1">
                                          <option value="1">People 1</option>
                                          <option value="2">People 2</option>
                                          <option value="3">People 3</option>
                                        </select>
                                        <label for="select1"></label>
                                      </div>
                                </div>
                                <div class="col-12">  <label for="message">Special Request</label>
                                    <div class="form-floating">
                                        <textarea class="form-control" name="special_request" placeholder="Special Request" id="message" style="height: 100px"><?php echo $special_request; ?></textarea>
                                      
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Book Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Youtube Video</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- 16:9 aspect ratio -->
                        <div class="ratio ratio-16x9">
                            <iframe class="embed-responsive-item" src="" id="video" allowfullscreen allowscriptaccess="always"
                                allow="autoplay"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Reservation Start -->


        <!-- Team Start -->
        <div class="container-xxl pt-5 pb-3">
            <div class="container">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Team Members</h5>
                    <h1 class="mb-5">Our Master Chefs</h1>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid"  src="Restorant_Image_Gallary/<?php echo $team_img_a; ?>" alt="">
                            </div>
                            <h5 class="mb-0"><?php echo $team_one_a; ?></h5>
							
                            <small><?php echo $team_one_b; ?></small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                           </div>
								<div class="col-md-4">
                                    <div class="form-floating">
									
                                    </div>
								</div>
		
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="Restorant_Image_Gallary/<?php echo $team_img_b; ?>" alt="">
                            </div>
                            <h5 class="mb-0"><?php echo $team_two_a; ?></h5>
                            <small><?php echo $team_two_b; ?></small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
							
							  
								<div class="col-md-4 justify-content-center">
                                    <div class="form-floating">
									
                                    </div>
								</div>
 
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="Restorant_Image_Gallary/<?php echo $team_img_c; ?>" alt="">
                            </div>
                            <h5 class="mb-0"><?php echo $team_three_a; ?></h5>
                            <small><?php echo $team_three_b; ?></small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
							
							 
								<div class="col-md-4 justify-content-center">
                                    <div class="form-floating">
									
                                    </div>
								</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle  overflow-hidden m-4">
                                <img class="img-fluid" src="Restorant_Image_Gallary/<?php echo $team_img_d; ?>" alt="">
								
                            </div>
                            <h5 class="mb-0"><?php echo $teteam_four_a; ?></h5>
                            <small><?php echo $teteam_four_b; ?></small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
								  
								<div class="col-md-4 justify-content-center">
                                    <div class="form-floating">
									
                                    </div>
								</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Team End -->


        <!-- Testimonial Start -->
        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="text-center">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Testimonial</h5>
                    <h1 class="mb-5">Our Clients Say!!!</h1>
                </div>
                <div class="owl-carousel testimonial-carousel">
                    <div class="testimonial-item bg-transparent border rounded p-4">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <p><?php echo $testimonial_one_d; ?></p>
                        <div class="d-flex align-items-center">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="Restorant_Image_Gallary/<?php echo $testimonial_img; ?>" style="width: 50px; height: 50px;">
                            <div class="ps-3">
									<div class="col-md-4 ">
                                    <div class="form-floating">
                                    </div>
								</div>
                                <h5 class="mb-1"><?php echo $testimonial_one_b; ?></h5>
                                <small><?php echo $testimonial_one_c; ?></small>
                            </div>
                        </div>
							
					
                    </div>
                    <div class="testimonial-item bg-transparent border rounded p-4">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <p><?php echo $testimonial_two_d; ?></p>
                        <div class="d-flex align-items-center">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="Restorant_Image_Gallary/<?php echo $testimonial_img; ?>" style="width: 50px; height: 50px;">
                            <div class="ps-3">
							    <div class="col-md-4 ">
                                    </div>
                                <h5 class="mb-1"><?php echo $testimonial_two_b; ?></h5>
                                <small><?php echo $testimonial_two_c; ?></small>
                            </div>
                        </div>
							
                    </div>
					    
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->
        

        <!-- Footer Start -->
        <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">

                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Contact</h4>

                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i> <?php echo $contact_a; ?> </p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i><?php echo $contact_b; ?></p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i><?php echo $contact_c; ?></p>
						<div class=" placeholders">
						<div class="form-floating">
                          
                                        
                        </div>
						</div>
						
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Opening</h4>
                        <h5 class="text-light fw-normal"><?php echo $opening_a; ?></h5>
                        <p>09AM - 09PM</p>
                        <h5 class="text-light fw-normal"><?php echo $opening_b; ?></h5>
                        <p>10AM - 08PM</p>
						

                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Location</h4>
							<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60828.1517779856!2d75.87741768867666!3d17.66154680460015!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc5d082b54ac5d5%3A0x3c719de6c83710d0!2sSolapur%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1709278224942!5m2!1sen!2sin" 
							width="500" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
						
						<center><div class="inputbox">
                           <!-- <input type="submit" name="submit_btn" value="Submit"/>-->
                        </div></center>
						
						<br><br><br><br>
			</div>	
      </div>
    </form>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>