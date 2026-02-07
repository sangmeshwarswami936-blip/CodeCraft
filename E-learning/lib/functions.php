<?php
	session_start();
	date_default_timezone_set('Asia/Kolkata');


	class class_functions
	{
		private $con;
		
		function __construct()
		{
			 $this->con=new mysqli("localhost","essaywritingweb_code_admin","rae8uzoozydn","essaywritingweb_code_craft");
			
		}
	/*function insert_user_restoran($box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_box_a,$breakfast_box_b,$breakfast_box_c,$breakfast_box_d,$breakfast_box_e,$breakfast_box_f,$breakfast_box_g,$breakfast_box_h,$breakfast_box_i,$breakfast_box_j,$breakfast_box_k,$breakfast_box_l,$breakfast_box_m ,$breakfast_box_n ,$breakfast_box_o,$breakfast_box_p,$breakfast_box_q ,$breakfast_box_r,$breakfast_box_s,$breakfast_box_t,$breakfast_box_u,$breakfast_box_v,$breakfast_box_w,$breakfast_box_x ,$launch_box_a ,$launch_box_b ,$launch_box_c ,$launch_box_d ,$launch_box_e ,$launch_box_f ,$launch_box_g ,$launch_box_h ,$launch_box_i ,$launch_box_j ,$launch_box_k,$launch_box_l ,$launch_box_m,$launch_box_n,$launch_box_o,$launch_box_p,$launch_box_q,$launch_box_r,$launch_box_u ,$launch_box_v ,$launch_box_w,$launch_box_x,$dinner_a ,$dinner_b ,$dinner_c  ,$dinner_d ,$dinner_e  ,$dinner_f  ,$dinner_g  ,$dinner_h ,$dinner_i  ,$dinner_j ,$dinner_k  ,$dinner_l  ,$dinner_m  ,$dinner_n  ,$dinner_o  ,$dinner_p  ,$dinner_q  ,$dinner_r  ,$dinner_u  ,$dinner_v  ,$dinner_w  ,$dinner_x  ,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b ,$team_one_c    ,$team_two_a  ,$team_two_b  ,$team_two_c   ,$team_three_a  ,$team_three_b  ,$team_three_c     ,$teteam_four_a  ,$teteam_four_b  ,$teteam_four_c ,$testimonial_one_a  ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d   ,$testimonial_two_a  ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d    ,$testimonial_th_a  ,$testimonial_th_b  ,$testimonial_th_c  ,$testimonial_th_d ,$testimonial_four_a ,$testimonial_four_b  ,$testimonial_four_c ,$testimonial_four_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b)
		{
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("INSERT INTO `hotal_restoran`(`box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_box_a`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_d`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_g`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_j`, `breakfast_box_k`, `breakfast_box_l`, `breakfast_box_m`, `breakfast_box_n`, `breakfast_box_o`, `breakfast_box_p`, `breakfast_box_q`, `breakfast_box_r`, `breakfast_box_s`, `breakfast_box_t`, `breakfast_box_u`, `breakfast_box_v`, `breakfast_box_w`, `breakfast_box_x`, `launch_box_a`, `launch_box_b`, `launch_box_c`, `launch_box_d`, `launch_box_e`, `launch_box_f`, `launch_box_g`, `launch_box_h`, `launch_box_i`, `launch_box_j`, `launch_box_k`, `launch_box_l`, `launch_box_m`, `launch_box_n`, `launch_box_o`, `launch_box_p`, `launch_box_q`, `launch_box_r`, `launch_box_u`, `launch_box_v`, `launch_box_w`, `launch_box_x`, `dinner_a`, `dinner_b`, `dinner_c`, `dinner_d`, `dinner_e`, `dinner_f`, `dinner_g`, `dinner_h`, `dinner_i`, `dinner_j`, `dinner_k`, `dinner_l`, `dinner_m`, `dinner_n`, `dinner_o`, `dinner_p`, `dinner_q`, `dinner_r`, `dinner_u`, `dinner_v`, `dinner_w`, `dinner_x`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_one_c`, `team_two_a`, `team_two_b`, `team_two_c`, `team_three_a`, `team_three_b`, `team_three_c`, `teteam_four_a`, `teteam_four_b`, `teteam_four_c`, `testimonial_one_a`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_a`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `testimonial_three_a`, `testimonial_three_b`, `testimonial_three_c`, `testimonial_three_d`, `testimonial_four_a`, `testimonial_four_b`, `testimonial_four_c`, `testimonial_four_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"))
			{ 
				$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss",$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_box_a,$breakfast_box_b,$breakfast_box_c,$breakfast_box_d,$breakfast_box_e,$breakfast_box_f,$breakfast_box_g,$breakfast_box_h,$breakfast_box_i,$breakfast_box_j,$breakfast_box_k,$breakfast_box_l,$breakfast_box_m ,$breakfast_box_n ,$breakfast_box_o,$breakfast_box_p,$breakfast_box_q ,$breakfast_box_r,$breakfast_box_s,$breakfast_box_t,$breakfast_box_u,$breakfast_box_v,$breakfast_box_w,$breakfast_box_x ,$launch_box_a ,$launch_box_b ,$launch_box_c ,$launch_box_d ,$launch_box_e ,$launch_box_f ,$launch_box_g ,$launch_box_h ,$launch_box_i ,$launch_box_j ,$launch_box_k,$launch_box_l ,$launch_box_m,$launch_box_n,$launch_box_o,$launch_box_p,$launch_box_q,$launch_box_r,$launch_box_u ,$launch_box_v ,$launch_box_w,$launch_box_x,$dinner_a ,$dinner_b ,$dinner_c  ,$dinner_d ,$dinner_e  ,$dinner_f  ,$dinner_g  ,$dinner_h ,$dinner_i  ,$dinner_j ,$dinner_k  ,$dinner_l  ,$dinner_m  ,$dinner_n  ,$dinner_o  ,$dinner_p  ,$dinner_q  ,$dinner_r  ,$dinner_u  ,$dinner_v  ,$dinner_w  ,$dinner_x  ,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b ,$team_one_c    ,$team_two_a  ,$team_two_b  ,$team_two_c   ,$team_three_a  ,$team_three_b  ,$team_three_c     ,$teteam_four_a  ,$teteam_four_b  ,$teteam_four_c     ,$testimonial_one_a  ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d   ,$testimonial_two_a  ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d    ,$testimonial_th_a  ,$testimonial_th_b  ,$testimonial_th_c  ,$testimonial_th_d ,$testimonial_four_a ,$testimonial_four_b  ,$testimonial_four_c ,$testimonial_four_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$date,$time);
				
				if($stmt_insert->execute())
				{ 
					return true;
				}
					return false;
			} 	
		}

		
    }*/
    function get_login_password($mobile_number)
	{
		if($stmt= $this->con->prepare("SELECT  `password` FROM `registration` WHERE `mobile_number`=?"))
		{
			$stmt->bind_param("s",$mobile_number);
			
			$stmt->bind_result($password);
			if($stmt->execute())
			{
				if($stmt->fetch())
				{
					return $password;
				}
				else
				{
					return false;
				}
			}
			
		}
		
	}
	
function insert_elearning_data($current_login_id,$logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$slider_img,$about_img,$sub_img_a,$sub_img_b,$sub_img_c,$sub_img_d,$sub_img_e,$sub_img_f,$sub_img_g,$sub_img_h,$course_img_a,$course_img_b,$course_img_c,$course_img_d,$course_img_e,$course_img_f,$staff_img_a,$staff_img_b,$staff_img_c,$staff_img_d,$testi_img_a,$testi_img_b,$blog_img_a,$blog_img_b,$blog_img_c)
		{
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("INSERT INTO `education`( `mobile_no`, `logo`, `address`, `email`, `contact`, `heading`, `head_para`, `about_head`, `about_para`, `sub_a`, `sub_b`, `sub_c`, `sub_d`, `sub_e`, `sub_f`, `sub_g`, `sub_h`, `stud_a`, `cour_a`, `stud_b`, `cour_b`, `stud_c`, `cour_c`, `stud_d`, `cour_d`, `stud_e`, `cour_e`, `stud_f`, `cour_f`, `team_a`, `desi_a`, `team_b`, `desi_b`, `team_c`, `desi_c`, `team_d`, `desi_d`, `testi_para_a`, `user_a`, `profession_a`, `testi_para_b`, `user_b`, `profession_b`, `blog_a`, `date_a`, `blog_b`, `date_b`, `blog_c`, `date_c`, `slider_img`, `about_img`, `sub_img_a`, `sub_img_b`, `sub_img_c`, `sub_img_d`, `sub_img_e`, `sub_img_f`, `sub_img_g`, `sub_img_h`, `course_img_a`, `course_img_b`, `course_img_c`, `course_img_d`, `course_img_e`, `course_img_f`, `staff_img_a`, `staff_img_b`, `staff_img_c`, `staff_img_d`, `testi_img_a`, `testi_img_b`, `blog_img_a`, `blog_img_b`, `blog_img_c`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"))
			{ 
				
				$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss",$current_login_id,$logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$slider_img,$about_img,$sub_img_a,$sub_img_b,$sub_img_c,$sub_img_d,$sub_img_e,$sub_img_f,$sub_img_g,$sub_img_h,$course_img_a,$course_img_b,$course_img_c,$course_img_d,$course_img_e,$course_img_f,$staff_img_a,$staff_img_b,$staff_img_c,$staff_img_d,$testi_img_a,$testi_img_b,$blog_img_a,$blog_img_b,$blog_img_c,$date,$time);
				
				if($stmt_insert->execute())
				{ 
					return $stmt_insert->insert_id;
				}
					return false;
			} 	
		}
	function get_all_elearning_details($current_login_id)
		{
			if($stmt_insert = $this->con->prepare("SELECT `id`,`mobile_no`, `logo`, `address`, `email`, `contact`, `heading`, `head_para`, `about_head`, `about_para`, `sub_a`, `sub_b`, `sub_c`, `sub_d`, `sub_e`, `sub_f`, `sub_g`, `sub_h`, `stud_a`, `cour_a`, `stud_b`, `cour_b`, `stud_c`, `cour_c`, `stud_d`, `cour_d`, `stud_e`, `cour_e`, `stud_f`, `cour_f`, `team_a`, `desi_a`, `team_b`, `desi_b`, `team_c`, `desi_c`, `team_d`, `desi_d`, `testi_para_a`, `user_a`, `profession_a`, `testi_para_b`, `user_b`, `profession_b`, `blog_a`, `date_a`, `blog_b`, `date_b`, `blog_c`, `date_c`, `date`, `time` FROM `education` WHERE `mobile_no`=? "))
			{	
				
				$stmt_insert->bind_param("s",$current_login_id);
				$stmt_insert->bind_result($res_id,$current_login_id,$logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$date,$time);
				
				if($stmt_insert->execute())
				{
					$counter	=	0;
					$details	=	array();
					while($stmt_insert->fetch())
					{
						$details[$counter][0]	=	$res_id;
						$details[$counter][1]	=	$logo;
						$details[$counter][2]	=	$address;
						
						$details[$counter][3]	=	$email;
						$details[$counter][4]	=	$contact;
						$details[$counter][5]	=	$heading;
						$details[$counter][6]	=	$head_para;
						$details[$counter][7]	=	$about_head;
						$details[$counter][8]	=	$about_para;

						$details[$counter][9]	=	$sub_a;
						$details[$counter][10]	=	$sub_b;				
						$details[$counter][11]	=	$sub_c;
						$details[$counter][12]	=	$sub_d;							
						$details[$counter][13]	=	$sub_e;
						$details[$counter][14]	=	$sub_f;
						$details[$counter][15]	=	$sub_g;
						$details[$counter][16]	=	$sub_h;

						$details[$counter][17]	=	$stud_a;
						$details[$counter][18]	=	$cour_a;
						$details[$counter][19]	=	$stud_b;
						$details[$counter][20]	=	$cour_b;				
						$details[$counter][21]	=	$stud_c;
						$details[$counter][22]	=	$cour_c;							
						$details[$counter][23]	=	$stud_d;
						$details[$counter][24]	=	$cour_d;
						$details[$counter][25]	=	$stud_e;
						$details[$counter][26]	=	$cour_e;
						$details[$counter][27]	=	$stud_f;
						$details[$counter][28]	=	$cour_f;

						$details[$counter][29]	=	$team_a;						
						$details[$counter][30]	=	$desi_a;
						$details[$counter][31]	=	$team_b;
						$details[$counter][32]	=	$desi_b;
						$details[$counter][33]	=	$team_c;
						$details[$counter][34]	=	$desi_c;
						$details[$counter][35]	=	$team_d;
						$details[$counter][36]	=	$desi_d;

						$details[$counter][37]	=	$testi_para_a;
						$details[$counter][38]	=	$user_a;						
						$details[$counter][39]	=	$profession_a;
						$details[$counter][40]	=	$testi_para_b;
						$details[$counter][41]	=	$user_b;
						$details[$counter][42]	=	$profession_b;

						$details[$counter][43]	=	$blog_a;
						$details[$counter][44]	=	$date_a;
						$details[$counter][45]	=	$blog_b;
						$details[$counter][46]	=	$date_b;						
						$details[$counter][47]	=	$blog_c;
						$details[$counter][48]	=	$date_c;
						
							
						$details[$counter][49]	=	$date;
						$details[$counter][50]	=	$time;
						$details[$counter][51]	=	$current_login_id;
					
						$counter++;
					}
					if(!empty($details))	
					{
						return $details;
					}
					return false;
				}	
			}
		}
		

		function get_elearning_data_from_id($res_edit_id)
		{
        if($stmt = $this->con->prepare("SELECT `id`, `logo`, `address`, `email`, `contact`, `heading`, `head_para`, `about_head`, `about_para`, `sub_a`, `sub_b`, `sub_c`, `sub_d`, `sub_e`, `sub_f`, `sub_g`, `sub_h`, `stud_a`, `cour_a`, `stud_b`, `cour_b`, `stud_c`, `cour_c`, `stud_d`, `cour_d`, `stud_e`, `cour_e`, `stud_f`, `cour_f`, `team_a`, `desi_a`, `team_b`, `desi_b`, `team_c`, `desi_c`, `team_d`, `desi_d`, `testi_para_a`, `user_a`, `profession_a`, `testi_para_b`, `user_b`, `profession_b`, `blog_a`, `date_a`, `blog_b`, `date_b`, `blog_c`, `date_c`,`slider_img`, `about_img`, `sub_img_a`, `sub_img_b`, `sub_img_c`, `sub_img_d`, `sub_img_e`, `sub_img_f`, `sub_img_g`, `sub_img_h`, `course_img_a`, `course_img_b`, `course_img_c`, `course_img_d`, `course_img_e`, `course_img_f`, `staff_img_a`, `staff_img_b`, `staff_img_c`, `staff_img_d`, `testi_img_a`, `testi_img_b`, `blog_img_a`, `blog_img_b`, `blog_img_c`,  `date`, `time` FROM `education` WHERE  `id`=?"))		
		{
            $stmt->bind_param("i",$res_edit_id);
            $stmt->bind_result($res_id,$logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$slider_img,$about_img,$sub_img_a,$sub_img_b,$sub_img_c,$sub_img_d,$sub_img_e,$sub_img_f,$sub_img_g,$sub_img_h,$course_img_a,$course_img_b,$course_img_c,$course_img_d,$course_img_e,$course_img_f,$staff_img_a,$staff_img_b,$staff_img_c,$staff_img_d,$testi_img_a,$testi_img_b,$blog_img_a,$blog_img_b,$blog_img_c,$date,$time);
			if($stmt->execute())
			{
				$users_data = array();
				$counter = 0;
			
			while($stmt->fetch())
			{ 
            $users_data['id'] 					    = $res_id;
            $users_data['logo'] 					= $logo;
            $users_data['address'] 					= $address;
            $users_data['email'] 					= $email;
            $users_data['contact'] 					= $contact;
            $users_data['heading'] 					= $heading;
            $users_data['head_para'] 				= $head_para	;
            $users_data['about_head'] 				= $about_head;
            $users_data['about_para'] 				= $about_para;
            $users_data['sub_a'] 					= $sub_a;
            $users_data['sub_b'] 					= $sub_b;
            $users_data['sub_c'] 					= $sub_c;
            $users_data['sub_d'] 					= $sub_d;
            $users_data['sub_e'] 					= $sub_e;
            $users_data['sub_f'] 					= $sub_f;
            $users_data['sub_g'] 					= $sub_g;
            $users_data['sub_h'] 					= $sub_h;
            $users_data['stud_a'] 					= $stud_a;
            $users_data['cour_a'] 					= $cour_a;
            $users_data['stud_b'] 					= $stud_b;
            $users_data['cour_b'] 					= $cour_b;
            $users_data['stud_c'] 					= $stud_c;
            $users_data['cour_c'] 					= $cour_c;
            $users_data['stud_d'] 					= $stud_d;
            $users_data['cour_d'] 					= $cour_d;
            $users_data['stud_e'] 					= $stud_e;
            $users_data['cour_e'] 					= $cour_e;
            $users_data['stud_f'] 					= $stud_f;
            $users_data['cour_f'] 					= $cour_f;
            $users_data['team_a'] 					= $team_a;
            $users_data['desi_a'] 					= $desi_a;
            $users_data['team_b'] 					= $team_b;
            $users_data['desi_b'] 					= $desi_b;
            $users_data['team_c'] 					= $team_c;
            $users_data['desi_c'] 					= $desi_c;
            $users_data['team_d'] 					= $team_d;
            $users_data['desi_d'] 					= $desi_d;
            $users_data['testi_para_a'] 			= $testi_para_a;
            $users_data['user_a'] 					= $user_a;
            $users_data['profession_a'] 			= $profession_a;
            $users_data['testi_para_b'] 			= $testi_para_b;
            $users_data['user_b'] 					= $user_b;
            $users_data['profession_b'] 			= $profession_b;
            $users_data['blog_a'] 					= $blog_a;
            $users_data['date_a'] 					= $date_a;
            $users_data['blog_b'] 					= $blog_b;
            $users_data['date_b'] 					= $date_b;
            $users_data['blog_c'] 					= $blog_c;
            $users_data['date_c'] 					= $date_c;
$users_data['slider_img']=$slider_img;
$users_data['about_img']=$about_img;
$users_data['sub_img_a']=$sub_img_a;
$users_data['sub_img_b']=$sub_img_b;
$users_data['sub_img_c']=$sub_img_c;
$users_data['sub_img_d']=$sub_img_d;
$users_data['sub_img_e']=$sub_img_e;
$users_data['sub_img_f']=$sub_img_f;
$users_data['sub_img_g']=$sub_img_g;
$users_data['sub_img_h']=$sub_img_h;
$users_data['course_img_a']=$course_img_a;
$users_data['course_img_b']=$course_img_b;
$users_data['course_img_c']=$course_img_c;
$users_data['course_img_d']=$course_img_d;
$users_data['course_img_e']=$course_img_e;
$users_data['course_img_f']=$course_img_f;
$users_data['staff_img_a']=$staff_img_a;
$users_data['staff_img_b']=$staff_img_b;
$users_data['staff_img_c']=$staff_img_c;
$users_data['staff_img_d']=$staff_img_d;
$users_data['testi_img_a']=$testi_img_a;
$users_data['testi_img_b']=$testi_img_b;
$users_data['blog_img_a']=$blog_img_a;
$users_data['blog_img_b']=$blog_img_b;
$users_data['blog_img_c']=$blog_img_c;
			$users_data['date']					    = $date;
			$users_data['time'] 				    = $time;
            }
				if(!empty($users_data))
				{
                    return $users_data;
                }
                else
				{
                    return false;
                }
		}
                
        }

}
function delete_elearning_record($delete_id)
		{
			if($stmt_select = $this->con->prepare("DELETE FROM `education` WHERE `id`=?"))
			{
				$stmt_select->bind_param("i",$delete_id);
			
				if($stmt_select->execute())
				{					
						return true;
				}
					return false;
			}
		}
	function edit_elearning_data($logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$res_edit_id)
		{ 
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("UPDATE `education` SET `logo`=?,`address`=?,`email`=?,`contact`=?,`heading`=?,`head_para`=?,`about_head`=?,`about_para`=?,`sub_a`=?,`sub_b`=?,`sub_c`=?,`sub_d`=?,`sub_e`=?,`sub_f`=?,`sub_g`=?,`sub_h`=?,`stud_a`=?,`cour_a`=?,`stud_b`=?,`cour_b`=?,`stud_c`=?,`cour_c`=?,`stud_d`=?,`cour_d`=?,`stud_e`=?,`cour_e`=?,`stud_f`=?,`cour_f`=?,`team_a`=?,`desi_a`=?,`team_b`=?,`desi_b`=?,`team_c`=?,`desi_c`=?,`team_d`=?,`desi_d`=?,`testi_para_a`=?,`user_a`=?,`profession_a`=?,`testi_para_b`=?,`user_b`=?,`profession_b`=?,`blog_a`=?,`date_a`=?,`blog_b`=?,`date_b`=?,`blog_c`=?,`date_c`=?,`date`=?,`time`=? WHERE `id`=?"))
			{ 
				$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssi",$logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$date,$time,$res_edit_id);
				
				if($stmt_insert->execute())
				{	
					return true;
				}
				return false;
			} 	
		}

	}//End Of Class
?>