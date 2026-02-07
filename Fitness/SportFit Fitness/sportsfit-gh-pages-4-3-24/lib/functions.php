<?php
	session_start();
	date_default_timezone_set('Asia/Kolkata');
	
	class class_functions
	{
		private $con;
		
		function __construct()
		{
			 $this->con=new mysqli("localhost","essaywritingweb_code_admin","rae8uzoozydn","essaywritingweb_code_craft");
			//$this->con	=	new mysqli("localhost","bravemy8_yash_admin","JpWX^EpK_?lO","bravemy8_yash_developer_mis");
		}


function insert_new_customer($current_login_id,$main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$back_img,$about_img,$testi_a,$testi_b,$testi_c,$galary_a,$galary_b,$galary_c,$galary_d,$galary_e,$blog_a,$blog_b,$blog_c)
		{
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("INSERT INTO `sport_fit`(`mobile_no`, `main_heading`, `main_para`, `title_a`, `para_a`, `title_b`, `para_b`, `title_c`, `para_c`, `about_title`, `about_heading`, `about_para`, `testimonial_name_a`, `testimonial_title_a`, `testimonial_para_a`, `testimonial_name_b`, `testimonial_title_b`, `testimonial_para_b`, `testimonial_name_c`, `testimonial_title_c`, `testimonial_para_c`, `our_courses`, `our_course_title_a`, `our_course_para_a`, `our_course_title_b`, `our_course_para_b`, `our_course_title_c`, `our_course_para_c`, `our_course_title_d`, `our_course_para_d`, `our_course_title_e`, `our_course_para_e`, `our_course_title_f`, `our_course_para_f`, `blog_heading`, `blog_title_a`, `blog_post_a`, `blog_title_b`, `blog_post_b`, `blog_title_c`, `blog_post_c`, `back_img`, `about_img`, `testi_a`, `testi_b`, `testi_c`, `galary_a`, `galary_b`, `galary_c`, `galary_d`, `galary_e`, `blog_a`, `blog_b`, `blog_c`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"))
			{
				$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssssssss",$current_login_id,$main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$back_img,$about_img,$testi_a,$testi_b,$testi_c,$galary_a,$galary_b,$galary_c,$galary_d,$galary_e,$blog_a,$blog_b,$blog_c,$date,$time);
				
				if($stmt_insert->execute())
				{
					return $stmt_insert->insert_id;
				}
					return false;
			} 	
		}
		function get_all_customer_details($current_login_id)
		{

			if($stmt_insert = $this->con->prepare("SELECT `id`,`mobile_no`,`main_heading`, `main_para`, `title_a`, `para_a`, `title_b`, `para_b`, `title_c`, `para_c`, `about_title`, `about_heading`, `about_para`, `testimonial_name_a`, `testimonial_title_a`, `testimonial_para_a`, `testimonial_name_b`, `testimonial_title_b`, `testimonial_para_b`, `testimonial_name_c`, `testimonial_title_c`, `testimonial_para_c`, `our_courses`, `our_course_title_a`, `our_course_para_a`, `our_course_title_b`, `our_course_para_b`, `our_course_title_c`, `our_course_para_c`, `our_course_title_d`, `our_course_para_d`, `our_course_title_e`, `our_course_para_e`, `our_course_title_f`, `our_course_para_f`, `blog_heading`, `blog_title_a`, `blog_post_a`, `blog_title_b`, `blog_post_b`, `blog_title_c`, `blog_post_c` , `date`, `time` FROM `sport_fit` WHERE `mobile_no`=? "))
			{	
				$stmt_insert->bind_param("s",$current_login_id);
				$stmt_insert->bind_result($res_id,$current_login_id,$main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$date,$time);
				
				if($stmt_insert->execute())
				{
					$counter	=	0;
					$details	=	array();
					while($stmt_insert->fetch())
					{
						$details[$counter][0]	=	$res_id;
						$details[$counter][1]	=	$main_heading;
						$details[$counter][2]	=	$main_para;
						$details[$counter][3]	=	$title_a;
						$details[$counter][4]	=	$para_a;
						$details[$counter][5]	=	$title_b;
						$details[$counter][6]	=	$para_b;
						$details[$counter][7]	=	$title_c;
						$details[$counter][8]	=	$para_c;
						$details[$counter][9]	=	$about_title;
						$details[$counter][10]	=	$about_heading;
						$details[$counter][11]	=	$about_para;
						$details[$counter][12]	=	$testimonial_name_a;
						$details[$counter][13]	=	$testimonial_title_a;
						$details[$counter][14]	=	$testimonial_para_a;
						$details[$counter][15]	=	$testimonial_name_b;
						$details[$counter][16]	=	$testimonial_title_b;
						$details[$counter][17]	=	$testimonial_para_b;
						$details[$counter][18]	=	$testimonial_name_c;
						$details[$counter][19]	=	$testimonial_title_c;
						$details[$counter][20]	=	$testimonial_para_c;
						$details[$counter][21]	=	$our_courses;
						$details[$counter][22]	=	$our_course_title_a;
						$details[$counter][23]	=	$our_course_para_a;
						$details[$counter][24]	=	$our_course_title_b;
						$details[$counter][25]	=	$our_course_para_b;
						$details[$counter][26]	=	$our_course_title_c;
						$details[$counter][27]	=	$our_course_para_c;
						$details[$counter][28]	=	$our_course_title_d;
						$details[$counter][29]	=	$our_course_para_d;
						$details[$counter][30]	=	$our_course_title_e;
						$details[$counter][31]	=	$our_course_para_e;
						$details[$counter][32]	=   $our_course_title_f;
						$details[$counter][33]	=	$our_course_para_f;
						$details[$counter][34]	=	$blog_heading;
						$details[$counter][35]	=	$blog_title_a;
						$details[$counter][36]	=	$blog_post_a;
						$details[$counter][37]	=	$blog_title_b;
						$details[$counter][38]	=	$blog_post_b;
						$details[$counter][39]	=	$blog_title_c;
						$details[$counter][40]	=	$blog_post_c;

						$details[$counter][41]	=	$date;
						$details[$counter][42]	=	$time;
						$details[$counter][43]	=   $current_login_id;
					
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
		function delete_customer_details($delete_id)
		{
			if($stmt_select = $this->con->prepare("DELETE FROM `sport_fit` WHERE `id`=?"))
			{
				$stmt_select->bind_param("i",$delete_id);
			
				if($stmt_select->execute())
				{					
						return true;
				}
					return false;
			}
		}
		

 function update_customer_data($main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$res_edit_id)
		{ 
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("UPDATE `sport_fit` SET `main_heading`=?,`main_para`=?,`title_a`=?,`para_a`=?,`title_b`=?,`para_b`=?,`title_c`=?,`para_c`=?,`about_title`=?,`about_heading`=?,`about_para`=?,`testimonial_name_a`=?,`testimonial_title_a`=?,`testimonial_para_a`=?,`testimonial_name_b`=?,`testimonial_title_b`=?,`testimonial_para_b`=?,`testimonial_name_c`=?,`testimonial_title_c`=?,`testimonial_para_c`=?,`our_courses`=?,`our_course_title_a`=?,`our_course_para_a`=?,`our_course_title_b`=?,`our_course_para_b`=?,`our_course_title_c`=?,`our_course_para_c`=?,`our_course_title_d`=?,`our_course_para_d`=?,`our_course_title_e`=?,`our_course_para_e`=?,`our_course_title_f`=?,`our_course_para_f`=?,`blog_heading`=?,`blog_title_a`=?,`blog_post_a`=?,`blog_title_b`=?,`blog_post_b`=?,`blog_title_c`=?,`blog_post_c`=?,`date`=?,`time`=? WHERE `id`=?"))
			{ 
				$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssi",$main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$date,$time,$res_edit_id);
				
				if($stmt_insert->execute())
				{
					return true;
				}
				return false;
			} 	
		}

		function get_customer_details($res_edit_id)
		{ 
			
        if($stmt = $this->con->prepare("SELECT `id`,`main_heading`, `main_para`, `title_a`, `para_a`, `title_b`, `para_b`, `title_c`, `para_c`, `about_title`, `about_heading`, `about_para`, `testimonial_name_a`, `testimonial_title_a`, `testimonial_para_a`, `testimonial_name_b`, `testimonial_title_b`, `testimonial_para_b`, `testimonial_name_c`, `testimonial_title_c`, `testimonial_para_c`, `our_courses`, `our_course_title_a`, `our_course_para_a`, `our_course_title_b`, `our_course_para_b`, `our_course_title_c`, `our_course_para_c`, `our_course_title_d`, `our_course_para_d`, `our_course_title_e`, `our_course_para_e`, `our_course_title_f`, `our_course_para_f`, `blog_heading`, `blog_title_a`, `blog_post_a`, `blog_title_b`, `blog_post_b`, `blog_title_c`, `blog_post_c`, `back_img`, `about_img`, `testi_a`, `testi_b`, `testi_c`, `galary_a`, `galary_b`, `galary_c`, `galary_d`, `galary_e`, `blog_a`, `blog_b`, `blog_c`, `date`, `time` FROM `sport_fit` WHERE  `id`=?"))
		{
            $stmt->bind_param("i",$res_edit_id);
            $stmt->bind_result($res_id,$main_heading,$main_para,$title_a,$para_a,$title_b,$para_b,$title_c,$para_c,$about_title,$about_heading,$about_para,$testimonial_name_a, $testimonial_title_a, $testimonial_para_a, $testimonial_name_b, $testimonial_title_b, $testimonial_para_b, $testimonial_name_c, $testimonial_title_c, $testimonial_para_c, $our_courses, $our_course_title_a, $our_course_para_a, $our_course_title_b, $our_course_para_b, $our_course_title_c, $our_course_para_c, $our_course_title_d, $our_course_para_d, $our_course_title_e, $our_course_para_e, $our_course_title_f, $our_course_para_f, $blog_heading, $blog_title_a, $blog_post_a, $blog_title_b, $blog_post_b, $blog_title_c, $blog_post_c,$back_img,$about_img,$testi_a,$testi_b,$testi_c,$galary_a,$galary_b,$galary_c,$galary_d,$galary_e,$blog_a,$blog_b,$blog_c,$date,$time);
				
			if($stmt->execute())
			{
				$users_data = array();
				$counter = 0;
			}
			while($stmt->fetch())
			{ 
            $users_data['id'] 					= $res_id;
			$users_data['main_heading'] 		= $main_heading;
			$users_data['main_para'] 		    = $main_para;
			$users_data['title_a'] 		        = $title_a;
			$users_data['para_a'] 			    = $para_a;
			$users_data['title_b'] 				= $title_b;
			$users_data['para_b'] 	            = $para_b;
			$users_data['title_c'] 				= $title_c;
			$users_data['para_c'] 	            = $para_c;
			$users_data['about_title'] 	        = $about_title;
			$users_data['about_heading'] 	    = $about_heading;
			$users_data['about_para'] 	        = $about_para;
			$users_data['testimonial_name_a']   = $testimonial_name_a;
			$users_data['testimonial_title_a']  = $testimonial_title_a;
			$users_data['testimonial_para_a']   = $testimonial_para_a;
			$users_data['testimonial_name_b']   = $testimonial_name_b;
			$users_data['testimonial_title_b']  = $testimonial_title_b;
			$users_data['testimonial_para_b']   = $testimonial_para_b;
			$users_data['testimonial_name_c']   = $testimonial_name_c;
			$users_data['testimonial_title_c']  = $testimonial_title_c;
			$users_data['testimonial_para_c']   = $testimonial_para_c;
			$users_data['our_courses'] 	        = $our_courses;
			$users_data['our_course_title_a'] 	= $our_course_title_a;
			$users_data['our_course_para_a']    = $our_course_para_a;
			$users_data['our_course_title_b']    = $our_course_title_b;
			$users_data['our_course_para_b']    = $our_course_para_b;
			$users_data['our_course_title_c']    = $our_course_title_c;
			$users_data['our_course_para_c']    = $our_course_para_c;
			$users_data['our_course_title_d']    = $our_course_title_d;
			$users_data['our_course_para_d']    = $our_course_para_d;
			$users_data['our_course_title_e']    = $our_course_title_e;
			$users_data['our_course_para_e']    = $our_course_para_e;
			$users_data['our_course_title_f']    = $our_course_title_f;
			$users_data['our_course_para_f']    = $our_course_para_f;
			

 	   $users_data['blog_heading']= $blog_heading ;
	   $users_data['blog_title_a']= $blog_title_a ;
	   $users_data['blog_post_a']= $blog_post_a ;
	   $users_data['blog_title_b']= $blog_title_b; 	
	   $users_data['blog_post_b']= $blog_post_b ;	
	   $users_data['blog_title_c']= $blog_title_c ;	
	   $users_data['blog_post_c']= $blog_post_c ;	
	   	$users_data['back_img']=$back_img;
		$users_data['about_img']=$about_img;
		$users_data['testi_a']=$testi_a;
		$users_data['testi_b']=$testi_b;
		$users_data['testi_c']=$testi_c;
		$users_data['galary_a']=$galary_a;
		$users_data['galary_b']=$galary_b;
		$users_data['galary_c']=$galary_c;
		$users_data['galary_d']=$galary_d;
		$users_data['galary_e']=$galary_e;
		$users_data['blog_a']=$blog_a;
		$users_data['blog_b']=$blog_b;
		$users_data['blog_c']=$blog_c;
			$users_data['date']					= $date;
			$users_data['time'] 				= $time;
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
    

}//End of Class
?>