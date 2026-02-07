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
		
		
		function insert_user_restoran($current_login_id,$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$back_img,$about_img_a,$about_img_b,$about_img_c,$about_img_d,$item_img_a,$item_img_b,$item_img_c,$item_img_d,$team_img_a,$team_img_b,$team_img_c,$team_img_d,$testimonial_img,$testimonial_img_a)
		{
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("INSERT INTO `hotal_restoran` ( `mobile_no`, `box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_title_a`, `breakfast_title_b`, `breakfast_title_c`, `breakfast_title_d`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_k`, `breakfast_box_l`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_two_a`, `team_two_b`, `team_three_a`, `team_three_b`, `teteam_four_a`, `teteam_four_b`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `back_img`, `about_img_a`, `about_img_b`, `about_img_c`, `about_img_d`, `item_img_a`, `item_img_b`, `item_img_c`, `item_img_d`, `team_img_a`, `team_img_b`, `team_img_c`, `team_img_d`, `testimonial_img`, `testimonial_img_a`, `date`, `time`)  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"))
			{ 
			$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss",$current_login_id,$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d ,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$back_img,$about_img_a,$about_img_b,$about_img_c,$about_img_d,$item_img_a,$item_img_b,$item_img_c,$item_img_d,$team_img_a,$team_img_b,$team_img_c,$team_img_d,$testimonial_img,$testimonial_img_a, $date,$time);
				
				if($stmt_insert->execute())
				{ 
					return $stmt_insert->insert_id;
				}
					return false;
			} 	
		}
function delete_restorant_record($delete_id)
		{
			if($stmt_select = $this->con->prepare("DELETE FROM `hotal_restoran` WHERE `id`=?"))
			{
				$stmt_select->bind_param("i",$delete_id);
			
				if($stmt_select->execute())
				{					
						return true;
				}
					return false;
			}
		}
function get_all_restoran_project($current_login_id)
		{


			if($stmt_insert = $this->con->prepare("SELECT `id`, `mobile_no`, `box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_title_a`, `breakfast_title_b`, `breakfast_title_c`, `breakfast_title_d`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_k`, `breakfast_box_l`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_two_a`, `team_two_b`, `team_three_a`, `team_three_b`, `teteam_four_a`, `teteam_four_b`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `back_img`, `about_img_a`, `about_img_b`, `about_img_c`, `about_img_d`, `item_img_a`, `item_img_b`, `item_img_c`, `item_img_d`, `team_img_a`, `team_img_b`, `team_img_c`, `team_img_d`, `testimonial_img`, `testimonial_img_a`, `date`, `time` FROM `hotal_restoran`  WHERE `mobile_no`=?"))
			{	

				$stmt_insert->bind_param("s",$current_login_id);
				$stmt_insert->bind_result($res_id,$current_login_id,$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d ,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$back_img,$about_img_a,$about_img_b,$about_img_c,$about_img_d,$item_img_a,$item_img_b,$item_img_c,$item_img_d,$team_img_a,$team_img_b,$team_img_c,$team_img_d,$testimonial_img,$testimonial_img_a, $date,$time);
				
				if($stmt_insert->execute())
				{
					$counter	=	0;
					$details	=	array();
					while($stmt_insert->fetch())
					{
						$details[$counter][0]	=	$res_id;
						$details[$counter][1]	=	$box_a;
						$details[$counter][2]	=	$box_b;
						
						$details[$counter][3]	=	$master_chefs_a;
						$details[$counter][4]	=	$master_chefs_b;
						$details[$counter][5]	=	$quality_food_a;
						$details[$counter][6]	=	$quality_food_b;
						$details[$counter][7]	=	$online_order_a;
						$details[$counter][8]	=	$online_order_b;
						
						$details[$counter][9]	=	$service_a;
						$details[$counter][10]	=	$service_b;
						
						$details[$counter][11]	=	$about_us_a;
						$details[$counter][12]	=	$about_us_b;				
						$details[$counter][13]	=	$about_us_c;
						$details[$counter][14]	=	$about_us_d;							
						//$details[$counter][15]	=	$breakfast_box_a;
						$details[$counter][16]	=	$breakfast_box_b;
						$details[$counter][17]	=	$breakfast_box_c;
						//$details[$counter][18]	=	$breakfast_box_d;
						$details[$counter][19]	=	$breakfast_box_e;
						$details[$counter][20]	=	$breakfast_box_f;
						//$details[$counter][21]	=	$breakfast_box_g;						
						$details[$counter][22]	=	$breakfast_box_h;
						$details[$counter][23]	=	$breakfast_box_i;
						//$details[$counter][24]	=	$breakfast_box_j;
						$details[$counter][25]	=	$breakfast_box_k;
						$details[$counter][26]	=	$breakfast_box_l;
						//$details[$counter][27]	=	$breakfast_box_m;
					
						$details[$counter][83]	=	$cu_name;
						$details[$counter][84]	=	$cu_email;
						$details[$counter][85]	=	$cu_date;
						$details[$counter][86]	=	$cu_people;
						$details[$counter][87]	=	$special_request;
						$details[$counter][88]	=	$team_one_a;
						$details[$counter][89]	=	$team_one_b;
						//$details[$counter][90]	=	$team_one_c;
						$details[$counter][91]	=	$team_two_a;
						$details[$counter][92]	=	$team_two_b;
						//$details[$counter][93]	=	$team_two_c;
						$details[$counter][94]	=	$team_three_a;
						$details[$counter][95]	=	$team_three_b;
						//$details[$counter][96]	=	$team_three_c;
						$details[$counter][97]	=	$teteam_four_a;
						$details[$counter][98]	=	$teteam_four_b;
						//$details[$counter][99]	=	$teteam_four_c;
						//$details[$counter][100]	=	$testimonial_one_a;					
						$details[$counter][101]	=	$testimonial_one_b;
						$details[$counter][102]	=	$testimonial_one_c;
						$details[$counter][103]	=	$testimonial_one_d;
						//$details[$counter][104]	=	$testimonial_two_a;
						$details[$counter][105]	=	$testimonial_two_b;
						$details[$counter][106]	=	$testimonial_two_c;
						$details[$counter][107]	=	$testimonial_two_d;
						//$details[$counter][108]	=	$testimonial_th_a;
											
						$details[$counter][116]	=	$contact_a;
						$details[$counter][117]	=	$contact_b;
						$details[$counter][118]	=	$contact_c;
						$details[$counter][119]	=	$opening_a;
						$details[$counter][120]	=	$opening_b;					
						$details[$counter][121]	=	$date;
						$details[$counter][122]	=	$time;
						$details[$counter][124]	=   $current_login_id;

					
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
		function get_restoran_data_from_id($res_edit_id)
		{
        if($stmt = $this->con->prepare("SELECT `id`, `mobile_no`, `box_a`, `box_b`, `master_chefs_a`, `master_chefs_b`, `quality_food_a`, `quality_food_b`, `online_order_a`, `online_order_b`, `service_a`, `service_b`, `about_us_a`, `about_us_b`, `about_us_c`, `about_us_d`, `breakfast_title_a`, `breakfast_title_b`, `breakfast_title_c`, `breakfast_title_d`, `breakfast_box_b`, `breakfast_box_c`, `breakfast_box_e`, `breakfast_box_f`, `breakfast_box_h`, `breakfast_box_i`, `breakfast_box_k`, `breakfast_box_l`, `cu_name`, `cu_email`, `cu_date`, `cu_people`, `special_request`, `team_one_a`, `team_one_b`, `team_two_a`, `team_two_b`, `team_three_a`, `team_three_b`, `teteam_four_a`, `teteam_four_b`, `testimonial_one_b`, `testimonial_one_c`, `testimonial_one_d`, `testimonial_two_b`, `testimonial_two_c`, `testimonial_two_d`, `contact_a`, `contact_b`, `contact_c`, `opening_a`, `opening_b`, `back_img`, `about_img_a`, `about_img_b`, `about_img_c`, `about_img_d`, `item_img_a`, `item_img_b`, `item_img_c`, `item_img_d`, `team_img_a`, `team_img_b`, `team_img_c`, `team_img_d`, `testimonial_img`, `testimonial_img_a`, `date`, `time` FROM `hotal_restoran`  WHERE `id`=?"))		
		{
			
            $stmt->bind_param("i",$res_edit_id);
            $stmt->bind_result($res_id,$current_login_id,$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d ,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$back_img,$about_img_a,$about_img_b,$about_img_c,$about_img_d,$item_img_a,$item_img_b,$item_img_c,$item_img_d,$team_img_a,$team_img_b,$team_img_c,$team_img_d,$testimonial_img,$testimonial_img_a, $date,$time);
			if($stmt->execute())
			{
				$users_data = array();
				$counter = 0;
			
			while($stmt->fetch())
			{ 
            $users_data['id'] 					= $res_id;
			
            $users_data['box_a'] 					= $box_a;
            $users_data['box_b'] 					= $box_b;
            $users_data['master_chefs_a'] 					= $master_chefs_a;
            $users_data['master_chefs_b'] 					= $master_chefs_b;
            $users_data['quality_food_a'] 					= $quality_food_a;
            $users_data['quality_food_b'] 					= $quality_food_b;
            $users_data['online_order_a'] 					= $online_order_a;
            $users_data['online_order_b'] 					= $online_order_b;
            $users_data['service_a'] 					= $service_a;
            $users_data['service_b'] 					= $service_b;
            $users_data['about_us_a'] 					= $about_us_a;
            $users_data['about_us_b'] 					= $about_us_b;
            $users_data['about_us_c'] 					= $about_us_c;
            $users_data['about_us_d'] 					= $about_us_d;

	$users_data['breakfast_title_a']=$breakfast_title_a;
	$users_data['breakfast_title_b']=$breakfast_title_b;
	$users_data['breakfast_title_c']=$breakfast_title_c;
	$users_data['breakfast_title_d']=$breakfast_title_d;
           // $users_data['breakfast_box_a'] 					= $breakfast_box_a;
            $users_data['breakfast_box_b'] 					= $breakfast_box_b;
            $users_data['breakfast_box_c'] 					= $breakfast_box_c;
            //$users_data['breakfast_box_d'] 					= $breakfast_box_d;
            $users_data['breakfast_box_e'] 					= $breakfast_box_e;
            $users_data['breakfast_box_f'] 					= $breakfast_box_f;
           // $users_data['breakfast_box_g'] 					= $breakfast_box_g;
            $users_data['breakfast_box_h'] 					= $breakfast_box_h;
            $users_data['breakfast_box_i'] 					= $breakfast_box_i;
            //$users_data['breakfast_box_j'] 					= $breakfast_box_j;
            $users_data['breakfast_box_k'] 					= $breakfast_box_k;
            $users_data['breakfast_box_l'] 					= $breakfast_box_l;
           // $users_data['breakfast_box_m'] 					= $breakfast_box_m;
           
            $users_data['cu_name'] 						= $cu_name;
            $users_data['cu_email'] 					= $cu_email;
            $users_data['cu_date'] 						= $cu_date;
            $users_data['cu_people'] 					= $cu_people;
            $users_data['special_request'] 				= $special_request;
            $users_data['team_one_a'] 					= $team_one_a;
            $users_data['team_one_b'] 					= $team_one_b;
           // $users_data['team_one_c'] 					= $team_one_c;
            $users_data['team_two_a'] 					= $team_two_a;
            $users_data['team_two_b'] 					= $team_two_b;
            //$users_data['team_two_c'] 					= $team_two_c;
            $users_data['team_three_a'] 					= $team_three_a;
            $users_data['team_three_b'] 					= $team_three_b;
           // $users_data['team_three_c'] 					= $team_three_c;
            $users_data['teteam_four_a'] 					= $teteam_four_a;
            $users_data['teteam_four_b'] 					= $teteam_four_b;
           // $users_data['teteam_four_c'] 					= $teteam_four_c;
          //  $users_data['testimonial_one_a'] 					= $testimonial_one_a;
            $users_data['testimonial_one_b'] 					= $testimonial_one_b;
            $users_data['testimonial_one_c'] 					= $testimonial_one_c;
            $users_data['testimonial_one_d'] 					= $testimonial_one_d;
           // $users_data['testimonial_two_a'] 					= $testimonial_two_a;
            $users_data['testimonial_two_b'] 					= $testimonial_two_b;
            $users_data['testimonial_two_c'] 					= $testimonial_two_c;
            $users_data['testimonial_two_d'] 					= $testimonial_two_d;
           
          
            $users_data['contact_a'] 					= $contact_a;
            $users_data['contact_b'] 					= $contact_b;
            $users_data['contact_c'] 					= $contact_c;
            $users_data['opening_a'] 					= $opening_a;
            $users_data['opening_b'] 					= $opening_b;
	$users_data['back_img']=$back_img 	;
 	$users_data['about_img_a']=$about_img_a;
 	$users_data['about_img_b']=$about_img_b;
 	$users_data['about_img_c']=$about_img_c;
 	$users_data['about_img_d']=$about_img_d;

 	$users_data['item_img_a']=$item_img_a;
 	$users_data['item_img_b']=$item_img_b;
 	$users_data['item_img_c']=$item_img_c;
 	$users_data['item_img_d']=$item_img_d;

	$users_data['team_img_a']=$team_img_a;
	$users_data['team_img_b']=$team_img_b;
	$users_data['team_img_c']=$team_img_c;
	$users_data['team_img_d']=$team_img_d;

	$users_data['testimonial_img']=$testimonial_img;

	$users_data['testimonial_img_a']=$testimonial_img_a;

       
			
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
    }
function update_user_restoran($box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$res_edit_id)
		{ 
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("UPDATE `hotal_restoran` SET `box_a`=?,`box_b`=?,`master_chefs_a`=?,`master_chefs_b`=?,`quality_food_a`=?,`quality_food_b`=?,`online_order_a`=?,`online_order_b`=?,`service_a`=?,`service_b`=?,`about_us_a`=?,`about_us_b`=?,`about_us_c`=?,`about_us_d`=?,`breakfast_title_a`=?,`breakfast_title_b`=?,`breakfast_title_c`=?,`breakfast_title_d`=?,`breakfast_box_b`=?,`breakfast_box_c`=?,`breakfast_box_e`=?,`breakfast_box_f`=?,`breakfast_box_h`=?,`breakfast_box_i`=?,`breakfast_box_k`=?,`breakfast_box_l`=?,`cu_name`=?,`cu_email`=?,`cu_date`=?,`cu_people`=?,`special_request`=?,`team_one_a`=?,`team_one_b`=?,`team_two_a`=?,`team_two_b`=?,`team_three_a`=?,`team_three_b`=?,`teteam_four_a`=?,`teteam_four_b`=?,`testimonial_one_b`=?,`testimonial_one_c`=?,`testimonial_one_d`=?,`testimonial_two_b`=?,`testimonial_two_c`=?,`testimonial_two_d`=?,`contact_a`=?,`contact_b`=?,`contact_c`=?,`opening_a`=?,`opening_b`=?, `date`=?,`time`=? WHERE `id`=?"))
			{ 
				$stmt_insert->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssssi",$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$date,$time,$res_edit_id);
				
				if($stmt_insert->execute())
				{	
					return true;
				}
				return false;
			} 	
		}

	}//End Of Class
?>