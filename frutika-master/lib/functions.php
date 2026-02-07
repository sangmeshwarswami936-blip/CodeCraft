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
      function insert_new_ecommerce_data($current_login_id ,$subtitle,$main_headget_all_ecommerce_detailsing,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d, $feature_para_d, $our_team, $our_team_para, $team_person_a, $person_desig_a, $team_person_b, $person_desig_b, $team_person_c, $person_desig_c, $our_products_heading,$our_product_para, $product_one, $one_product_price, $product_two, $two_product_price, $product_three, $three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten,$ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen, $thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing, $contact_heading,$main_img,$team_one,$team_two,$team_three,$product_one_img,$product_two_img,$product_three_img,$product_four_img,$product_five_img,$product_six_img,$product_seven_img,$product_eight_img,$product_nine_img,$product_ten_img,$product_eleven_img,$product_twelve_img,$product_thirteen_img,$product_forteen_img,$product_fifteen_img,$deal_month_img,$testimonial_image_a,$testimonial_image_b,$testimonial_image_c,$about_product_img,$sale_img,$blog_img_a,$blog_img_b,$blog_img_c)
		{ 
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
						
			if($stmt_insert = $this->con->prepare("INSERT INTO `fruitka_table`(`mobile_no`,`subtitle`, `main_heading`, `services_a`, `para_a`, `services_b`, `para_b`, `services_c`, `para_c`, `feature_heading`, `feature_title_a`, `feature_para_a`, `feature_title_b`, `feature_para_b`, `feature_title_c`, `feature_para_c`, `feature_title_d`, `feature_para_d`, `our_team`, `our_team_para`, `team_person_a`, `person_desig_a`, `team_person_b`, `person_desig_b`, `team_person_c`, `person_desig_c`, `our_products_heading`, `our_product_para`, `product_one`, `one_product_price`, `product_two`, `two_product_price`, `product_three`, `three_product_price`, `product_four`, `four_product_price`, `product_five`, `five_product_price`, `product_six`, `six_product_price`, `product_seven`, `seven_product_price`, `product_eight`, `eight_product_price`, `product_nine`, `nine_product_price`, `product_ten`, `ten_product_price`, `product_eleven`, `eleven_product_price`, `product_twelve`, `twelve_product_price`, `product_thirteen`, `thirteen_product_price`, `product_forteen`, `forteen_product_price`, `product_fifteen`, `fifteen_product_price`, `discount_price`, `discout_product`, `discount_para`, `testimonial_person_a`, `testimonial_desig_a`, `testimonial_para_a`, `testimonial_person_b`, `testimonial_desig_b`, `testimonial_para_b`, `testimonial_person_c`, `testimonial_desig_c`, `testimonial_para_c`, `advertise_heading`, `advertise_para`, `discount_month`, `discount_percentage`, `our_news`, `our_news_para`, `news_heading_a`, `news_para_a`, `news_heading_b`, `news_para_b`, `news_heading_c`, `news_para_c`, `address_heading`, `complete_address`, `shop_hrs`, `mon_sun_timing`, `contact_heading`,`main_img`, `team_one`, `team_two`, `team_three`, `product_one_img`, `product_two_img`, `product_three_img`, `product_four_img`, `product_five_img`,`product_six_img`, `product_seven_img`, `product_eight_img`, `product_nine_img`, `product_ten_img`, `product_eleven_img`, `product_twelve_img`, `product_thirteen_img`, `product_forteen_img`, `product_fifteen_img`, `deal_month_img`, `testimonial_image_a`, `testimonial_image_b`, `testimonial_image_c`, `about_product_img`, `sale_img`, `blog_img_a`, `blog_img_b`, `blog_img_c`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"))
			{ 
				$stmt_insert->bind_param("sssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss",$current_login_id ,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d, $feature_para_d, $our_team, $our_team_para, $team_person_a, $person_desig_a, $team_person_b, $person_desig_b, $team_person_c, $person_desig_c, $our_products_heading,$our_product_para, $product_one, $one_product_price, $product_two, $two_product_price, $product_three, $three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten,$ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen, $thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing, $contact_heading,$main_img,$team_one,$team_two,$team_three,$product_one_img,$product_two_img,$product_three_img,$product_four_img,$product_five_img,$product_six_img,$product_seven_img,$product_eight_img,$product_nine_img,$product_ten_img,$product_eleven_img,$product_twelve_img,$product_thirteen_img,$product_forteen_img,$product_fifteen_img,$deal_month_img,$testimonial_image_a,$testimonial_image_b,$testimonial_image_c,$about_product_img,$sale_img,$blog_img_a,$blog_img_b,$blog_img_c,$date,$time);
				
				if($stmt_insert->execute())
				{ 
					return $stmt_insert->insert_id;
				} 
				return false;
			} 	
		}
    function delete_ecomerce_details($delete_id)
		{
			if($stmt_select = $this->con->prepare("DELETE FROM ` fruitka_table` WHERE `id`=?"))
			{
				$stmt_select->bind_param("i",$delete_id);
			
				if($stmt_select->execute())
				{					
						return true;
				}
					return false;
			}
		}



		function get_all_ecommerce_details($current_login_id)
		{
			if($stmt_insert = $this->con->prepare("SELECT `id`,`mobile_no`, `subtitle`, `main_heading`, `services_a`, `para_a`, `services_b`, `para_b`, `services_c`, `para_c`, `feature_heading`, `feature_title_a`, `feature_para_a`, `feature_title_b`, `feature_para_b`, `feature_title_c`, `feature_para_c`, `feature_title_d`, `feature_para_d`, `our_team`, `our_team_para`, `team_person_a`, `person_desig_a`, `team_person_b`, `person_desig_b`, `team_person_c`, `person_desig_c`, `our_products_heading`, `our_product_para`, `product_one`, `one_product_price`, `product_two`, `two_product_price`, `product_three`, `three_product_price`, `product_four`, `four_product_price`, `product_five`, `five_product_price`, `product_six`, `six_product_price`, `product_seven`, `seven_product_price`, `product_eight`, `eight_product_price`, `product_nine`, `nine_product_price`, `product_ten`, `ten_product_price`, `product_eleven`, `eleven_product_price`, `product_twelve`, `twelve_product_price`, `product_thirteen`, `thirteen_product_price`, `product_forteen`, `forteen_product_price`, `product_fifteen`, `fifteen_product_price`, `discount_price`, `discout_product`, `discount_para`, `testimonial_person_a`, `testimonial_desig_a`, `testimonial_para_a`, `testimonial_person_b`, `testimonial_desig_b`, `testimonial_para_b`, `testimonial_person_c`, `testimonial_desig_c`, `testimonial_para_c`, `advertise_heading`, `advertise_para`, `discount_month`, `discount_percentage`, `our_news`, `our_news_para`, `news_heading_a`, `news_para_a`, `news_heading_b`, `news_para_b`, `news_heading_c`, `news_para_c`, `address_heading`, `complete_address`, `shop_hrs`, `mon_sun_timing`, `contact_heading`,`date`, `time` FROM `fruitka_table` where `mobile_no`=?"))
			{	
			    	$stmt_insert->bind_param('s',$current_login_id);
				$stmt_insert->bind_result($res_id,$current_login_id,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d,$feature_para_d,$our_team,$our_team_para,$team_person_a,$person_desig_a,$team_person_b,$person_desig_b,$team_person_c,$person_desig_c,$our_products_heading,$our_product_para,$product_one,$one_product_price,$product_two, $two_product_price, $product_three,$three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten, $ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen, $thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing, $contact_heading,$date,$time);
				
				if($stmt_insert->execute())
				{
					$counter	=	0;
					$details	=	array();
					while($stmt_insert->fetch())
					{
						$details[$counter][0]	=	$res_id;

						$details[$counter][1]	=	$subtitle;
						$details[$counter][2]	=	$main_heading;
						$details[$counter][3]	=	$services_a;
						$details[$counter][4]	=	$para_a;
						$details[$counter][5]	=	$services_b;
						$details[$counter][6]	=	$para_b;
						$details[$counter][7]	=	$services_c;
						$details[$counter][8]	=	$para_c;						
						$details[$counter][9]	=	$feature_heading;
						$details[$counter][10]	=	$feature_title_a;
						$details[$counter][11]	=	$feature_para_a;
						$details[$counter][12]	=	$feature_title_b;
						$details[$counter][13]	=	$feature_para_b;
						$details[$counter][14]	=	$feature_title_c;
						$details[$counter][15]	=	$feature_para_c;
						$details[$counter][16]	=	$feature_title_d;
						$details[$counter][17]	=	$feature_para_d;
						$details[$counter][18]	=	$our_team;
						$details[$counter][19]	=	$our_team_para;
						$details[$counter][20]	=	$team_person_a;
						$details[$counter][21]	=	$person_desig_a;
						$details[$counter][22]	=	$team_person_b;
						$details[$counter][23]	=	$person_desig_b;
						$details[$counter][24]	=	$team_person_c;
						$details[$counter][25]	=	$person_desig_c;
						$details[$counter][26]	=	$our_products_heading;
						$details[$counter][27]	=	$our_product_para;
						$details[$counter][28]	=	$product_one;
						$details[$counter][29]	=	$one_product_price;
						$details[$counter][30]	=	$product_two;
						$details[$counter][31]	=	$two_product_price;
						$details[$counter][32]	=	$product_three;
						$details[$counter][33]	=	$three_product_price;
						$details[$counter][34]	=	$product_four;
						$details[$counter][35]	=	$four_product_price;
						$details[$counter][36]	=	$product_five;
						$details[$counter][37]	=	$five_product_price;
						$details[$counter][38]	=	$product_six;
						$details[$counter][39]	=	$six_product_price;
						$details[$counter][40]	=	$product_seven;
						$details[$counter][41]	=	$seven_product_price;
						$details[$counter][42]	=	$product_eight;
						$details[$counter][43]	=	$eight_product_price;
						$details[$counter][44]	=	$product_nine;
						$details[$counter][45]	=	$nine_product_price;
						$details[$counter][46]	=	$product_ten;
						$details[$counter][47]	=	$ten_product_price;
						$details[$counter][48]	=	$product_eleven;
						$details[$counter][49]	=	$eleven_product_price;
						$details[$counter][50]	=	$product_twelve;
						$details[$counter][51]	=	$twelve_product_price;
						$details[$counter][52]	=	$product_thirteen;
						$details[$counter][53]	=	$thirteen_product_price;
						$details[$counter][54]	=	$product_forteen;
						$details[$counter][55]	=	$forteen_product_price;
						$details[$counter][56]	=	$product_fifteen;
						$details[$counter][57]	=	$fifteen_product_price;
						$details[$counter][58]	=	$discount_price;
						$details[$counter][59]	=	$discout_product;
						$details[$counter][60]	=	$discount_para;
						$details[$counter][61]	=	$testimonial_person_a;
						$details[$counter][62]	=	$testimonial_desig_a;
						$details[$counter][63]	=	$testimonial_para_a;
						$details[$counter][64]	=	$testimonial_person_b;
						$details[$counter][65]	=	$testimonial_desig_b;
						$details[$counter][66]	=	$testimonial_para_b;
						$details[$counter][67]	=	$testimonial_person_c;
						$details[$counter][68]	=	$testimonial_desig_c;
						$details[$counter][69]	=	$testimonial_para_c;
						$details[$counter][70]	=	$advertise_heading;
						$details[$counter][71]	=	$advertise_para;
						$details[$counter][72]	=	$discount_month;
						$details[$counter][73]	=	$discount_percentage;
						$details[$counter][74]	=	$our_news;
						$details[$counter][75]	=   $our_news_para;
						$details[$counter][76]	=	$news_heading_a;
						$details[$counter][77]	=	$news_para_a;
						$details[$counter][78]	=	$news_heading_b;
						$details[$counter][79]	=	$news_para_b;
						$details[$counter][80]	=	$news_heading_c;
						$details[$counter][81]	=	$news_para_c;
						$details[$counter][82]	=	$address_heading;
						$details[$counter][83]	=	$complete_address;
						$details[$counter][84]	=	$shop_hrs;
						$details[$counter][85]	=	$mon_sun_timing;
						$details[$counter][86]	=	$contact_heading;
						$details[$counter][87]	=	$date;
						$details[$counter][88]	=	$time;
						$details[$counter][89]	=	$current_login_id;				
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

function get_ecommerce_details($res_edit_id)
		{ 
			
        if($stmt = $this->con->prepare("SELECT `id`, `subtitle`, `main_heading`, `services_a`, `para_a`, `services_b`, `para_b`, `services_c`, `para_c`, `feature_heading`, `feature_title_a`, `feature_para_a`, `feature_title_b`, `feature_para_b`, `feature_title_c`, `feature_para_c`, `feature_title_d`, `feature_para_d`, `our_team`, `our_team_para`, `team_person_a`, `person_desig_a`, `team_person_b`, `person_desig_b`, `team_person_c`, `person_desig_c`, `our_products_heading`, `our_product_para`, `product_one`, `one_product_price`, `product_two`, `two_product_price`, `product_three`, `three_product_price`, `product_four`, `four_product_price`, `product_five`, `five_product_price`, `product_six`, `six_product_price`, `product_seven`, `seven_product_price`, `product_eight`, `eight_product_price`, `product_nine`, `nine_product_price`, `product_ten`, `ten_product_price`, `product_eleven`, `eleven_product_price`, `product_twelve`, `twelve_product_price`, `product_thirteen`, `thirteen_product_price`, `product_forteen`, `forteen_product_price`, `product_fifteen`, `fifteen_product_price`, `discount_price`, `discout_product`, `discount_para`, `testimonial_person_a`, `testimonial_desig_a`, `testimonial_para_a`, `testimonial_person_b`, `testimonial_desig_b`, `testimonial_para_b`, `testimonial_person_c`, `testimonial_desig_c`, `testimonial_para_c`, `advertise_heading`, `advertise_para`, `discount_month`, `discount_percentage`, `our_news`, `our_news_para`, `news_heading_a`, `news_para_a`, `news_heading_b`, `news_para_b`, `news_heading_c`, `news_para_c`, `address_heading`, `complete_address`, `shop_hrs`, `mon_sun_timing`, `contact_heading`,`main_img`,`team_one`,`team_two`,`team_three`,`product_one_img`,`product_two_img`,`product_three_img`,`product_four_img`,`product_five_img`,`product_six_img`, `product_seven_img`, `product_eight_img`, `product_nine_img`, `product_ten_img`, `product_eleven_img`, `product_twelve_img`, `product_thirteen_img`, `product_forteen_img`, `product_fifteen_img`,`deal_month_img`,`testimonial_image_a`, `testimonial_image_b`, `testimonial_image_c`,`about_product_img`,`sale_img`,`blog_img_a`, `blog_img_b`, `blog_img_c`,`date`, `time` FROM `fruitka_table` WHERE `id`=?"))
		{
            $stmt->bind_param("i",$res_edit_id);
            $stmt->bind_result($res_id,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d,$feature_para_d,$our_team,$our_team_para,$team_person_a,$person_desig_a,$team_person_b,$person_desig_b,$team_person_c,$person_desig_c,$our_products_heading,$our_product_para,$product_one,$one_product_price,$product_two, $two_product_price, $product_three,$three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten, $ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen, $thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing, $contact_heading,$main_img,$team_one,$team_two,$team_three,$product_one_img,$product_two_img,$product_three_img,$product_four_img,$product_five_img,$product_six_img,$product_seven_img,$product_eight_img,$product_nine_img,$product_ten_img,$product_eleven_img,$product_twelve_img,$product_thirteen_img,$product_forteen_img,$product_fifteen_img,$deal_month_img,$testimonial_image_a,$testimonial_image_b,$testimonial_image_c,$about_product_img,$sale_img,$blog_img_a,$blog_img_b,$blog_img_c,$date,$time);
				
			if($stmt->execute())
			{
				$users_data = array();
				$counter = 0;
			}
			while($stmt->fetch())
			{ 
            				  $users_data['id'] 					= $res_id;
			 
                              $users_data['subtitle']=$subtitle      ;
                              $users_data['main_heading']=$main_heading  ;
                              $users_data['services_a']=$services_a    ;
                              $users_data['para_a']=$para_a        ;
                              $users_data['services_b']=$services_b    ;
                              $users_data['para_b']=$para_b        ;
                              $users_data['services_c']=$services_c    ;
                              $users_data['para_c']=$para_c        ;
                              $users_data['feature_heading']=$feature_heading   ;  
                              $users_data['feature_title_a']=$feature_title_a     ;
                              $users_data['feature_para_a']=$feature_para_a      ;
                              $users_data['feature_title_b']=$feature_title_b     ;
                              $users_data['feature_para_b']=$feature_para_b      ;
                              $users_data['feature_title_c']=$feature_title_c    ;
                              $users_data['feature_para_c']=$feature_para_c      ;
                              $users_data['feature_title_d']=$feature_title_d    ;
                              $users_data['feature_para_d']=$feature_para_d      ;
                              $users_data['our_team']=$our_team            ;
                              $users_data['our_team_para']=$our_team_para       ;
                              $users_data['team_person_a']=$team_person_a       ;
                              $users_data['person_desig_a']=$person_desig_a      ;
                              $users_data['team_person_b']=$team_person_b      ;
                              $users_data['person_desig_b']=$person_desig_b      ;
                              $users_data['team_person_c']=$team_person_c      ;
                              $users_data['person_desig_c']=$person_desig_c      ;
                              $users_data['our_products_heading']=$our_products_heading;
                              $users_data['our_product_para']=$our_product_para    ;
                              $users_data['product_one']=$product_one         ;
                              $users_data['one_product_price']=$one_product_price   ;
                              $users_data['product_two']=$product_two         ;
                              $users_data['two_product_price']=$two_product_price   ;
                              $users_data['product_three']=$product_three       ;
                              $users_data['three_product_price']=$three_product_price ;
                              $users_data['product_four']=$product_four        ;
                              $users_data['four_product_price']=$four_product_price  ;
                              $users_data['product_five']=$product_five        ;
                              $users_data['five_product_price']=$five_product_price  ;
                              $users_data['product_six']=$product_six                   ;
                              $users_data['six_product_price']=$six_product_price             ;
                              $users_data['product_seven']=$product_seven                 ;
                              $users_data['seven_product_price']=$seven_product_price           ;
                              $users_data['product_eight']=$product_eight                 ;
                              $users_data['eight_product_price']=$eight_product_price           ;
                              $users_data['product_nine']=$product_nine                  ;
                              $users_data['nine_product_price']=$nine_product_price            ;
                              $users_data['product_ten']=$product_ten                   ;
                              $users_data['ten_product_price']=$ten_product_price             ;
                              $users_data['product_eleven']=$product_eleven                ;
                              $users_data['eleven_product_price']=$eleven_product_price          ;
                              $users_data['product_twelve']=$product_twelve                ;
                              $users_data['twelve_product_price']=$twelve_product_price          ;
                              $users_data['product_thirteen']=$product_thirteen              ;
                              $users_data['thirteen_product_price']=$thirteen_product_price        ;
                              $users_data['product_forteen']=$product_forteen               ;
                              $users_data['forteen_product_price']=$forteen_product_price         ;
                              $users_data['product_fifteen']=$product_fifteen               ;
                              $users_data['fifteen_product_price']=$fifteen_product_price          ;
                              $users_data['discount_price']=$discount_price                ;
                              $users_data['discout_product']=$discout_product               ;
                              $users_data['discount_para']=$discount_para                 ;
                              $users_data['testimonial_person_a']=$testimonial_person_a          ;
                              $users_data['testimonial_desig_a']=$testimonial_desig_a           ;
                              $users_data['testimonial_para_a']=$testimonial_para_a            ;
                              $users_data['testimonial_person_b']=$testimonial_person_b          ;
                              $users_data['testimonial_desig_b']=$testimonial_desig_b           ;
                              $users_data['testimonial_para_b']=$testimonial_para_b            ;
                              $users_data['testimonial_person_c']=$testimonial_person_c          ;
                              $users_data['testimonial_desig_c']=$testimonial_desig_c           ;
                              $users_data['testimonial_para_c']=$testimonial_para_c            ;
                              $users_data['advertise_heading']=$advertise_heading             ;
                              $users_data['advertise_para']=$advertise_para                ;
                              $users_data['discount_month']=$discount_month                ;
                              $users_data['discount_percentage']=$discount_percentage           ;
                              $users_data['our_news']=$our_news                      ;
                              $users_data['our_news_para']=$our_news_para                 ;
                              $users_data['news_heading_a']=$news_heading_a                ;
                              $users_data['news_para_a']=$news_para_a                   ;                               
                              $users_data['news_heading_b']=$news_heading_b                ;                              
                              $users_data['news_para_b']=$news_para_b                   ;
                              $users_data['news_heading_c']=$news_heading_c                ;
                              $users_data['news_para_c']=$news_para_c                   ;
                              $users_data['address_heading']=$address_heading               ;
                              $users_data['complete_address']=$complete_address              ;
                              $users_data['shop_hrs']=$shop_hrs                      ;
                              $users_data['mon_sun_timing']=$mon_sun_timing                ;
                              $users_data['contact_heading']=$contact_heading;
                              $users_data['main_img']=$main_img;
                               $users_data['team_one']=$team_one;
                               $users_data['team_two']=$team_two;
                               $users_data['team_three']=$team_three;
                              $users_data['product_one_img']=$product_one_img;
                              $users_data['product_two_img']=$product_two_img;
                              $users_data['product_three_img']=$product_three_img;
                              $users_data['product_four_img']=$product_four_img;
                              $users_data['product_five_img']=$product_five_img; 
                              $users_data['product_six_img']=$product_six_img;
                              $users_data['product_seven_img']=$product_seven_img;
                              $users_data['product_eight_img']=$product_eight_img;
                              $users_data['product_nine_img']=$product_nine_img;
                              $users_data['product_ten_img']=$product_ten_img;

                              $users_data['product_eleven_img']=$product_eleven_img;
                              $users_data['product_twelve_img']=$product_twelve_img;
                              $users_data['product_thirteen_img']=$product_thirteen_img;
                              $users_data['product_forteen_img']=$product_forteen_img;
                              $users_data['product_fifteen_img']=$product_fifteen_img;
                              $users_data['deal_month_img']=$deal_month_img;
                               $users_data['testimonial_image_a']=$testimonial_image_a;
      							$users_data['testimonial_image_b']=$testimonial_image_b;
      							$users_data['testimonial_image_c']=$testimonial_image_c;
                              $users_data['about_product_img']=$about_product_img;
                              $users_data['sale_img']=$sale_img;
                              $users_data['blog_img_a']=$blog_img_a;
                              $users_data['blog_img_b']=$blog_img_b;
                              $users_data['blog_img_c']=$blog_img_c;
                               
                              $users_data['date']=$date                          ;
                              $users_data['time']=$time                          ;       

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

    function delete_ecommerce_details($delete_id)
		{
			if($stmt_select = $this->con->prepare("DELETE FROM `fruitka_table` WHERE `id`=?"))
			{
				$stmt_select->bind_param("i",$delete_id);
			
				if($stmt_select->execute())
				{					
						return true;
				}
					return false;
			}
		}
		function update_ecommerce_data($current_login_id,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d,$feature_para_d, $our_team,$our_team_para,$team_person_a,$person_desig_a,$team_person_b,$person_desig_b,$team_person_c,$person_desig_c,$our_products_heading,$our_product_para, $product_one, $one_product_price,$product_two,$two_product_price,$product_three,$three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten,$ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen,$thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing,$contact_heading,$res_edit_id)
		{ 
			$date = date("Y-m-d");
			$time = date("H-i-s A");
			
			if($stmt_insert = $this->con->prepare("UPDATE `fruitka_table` SET  `mobile_no`=?, `subtitle`=?,`main_heading`=?,`services_a`=?,`para_a`=?,`services_b`=?,`para_b`=?,`services_c`=?,`para_c`=?,`feature_heading`=?,`feature_title_a`=?,`feature_para_a`=?,`feature_title_b`=?,`feature_para_b`=?,`feature_title_c`=?,`feature_para_c`=?,`feature_title_d`=?,`feature_para_d`=?,`our_team`=?,`our_team_para`=?,`team_person_a`=?,`person_desig_a`=?,`team_person_b`=?,`person_desig_b`=?,`team_person_c`=?,`person_desig_c`=?,`our_products_heading`=?,`our_product_para`=?,`product_one`=?,`one_product_price`=?,`product_two`=?,`two_product_price`=?,`product_three`=?,`three_product_price`=?,`product_four`=?,`four_product_price`=?,`product_five`=?,`five_product_price`=?,`product_six`=?,`six_product_price`=?,`product_seven`=?,`seven_product_price`=?,`product_eight`=?,`eight_product_price`=?,`product_nine`=?,`nine_product_price`=?,`product_ten`=?,`ten_product_price`=?,`product_eleven`=?,`eleven_product_price`=?,`product_twelve`=?,`twelve_product_price`=?,`product_thirteen`=?,`thirteen_product_price`=?,`product_forteen`=?,`forteen_product_price`=?,`product_fifteen`=?,`fifteen_product_price`=?,`discount_price`=?,`discout_product`=?,`discount_para`=?,`testimonial_person_a`=?,`testimonial_desig_a`=?,`testimonial_para_a`=?,`testimonial_person_b`=?,`testimonial_desig_b`=?,`testimonial_para_b`=?,`testimonial_person_c`=?,`testimonial_desig_c`=?,`testimonial_para_c`=?,`advertise_heading`=?,`advertise_para`=?,`discount_month`=?,`discount_percentage`=?,`our_news`=?,`our_news_para`=?,`news_heading_a`=?,`news_para_a`=?,`news_heading_b`=?,`news_para_b`=?,`news_heading_c`=?,`news_para_c`=?,`address_heading`=?,`complete_address`=?,`shop_hrs`=?,`mon_sun_timing`=?,`contact_heading`=?,`date`=?,`time`=? WHERE `id`=?"))
			{ 
				$stmt_insert->bind_param("sssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssi",$current_login_id,$subtitle,$main_heading,$services_a,$para_a,$services_b,$para_b,$services_c,$para_c,$feature_heading,$feature_title_a,$feature_para_a,$feature_title_b,$feature_para_b,$feature_title_c,$feature_para_c,$feature_title_d,$feature_para_d, $our_team,$our_team_para,$team_person_a,$person_desig_a,$team_person_b,$person_desig_b,$team_person_c,$person_desig_c,$our_products_heading,$our_product_para, $product_one, $one_product_price,$product_two,$two_product_price,$product_three,$three_product_price,$product_four,$four_product_price,$product_five,$five_product_price,$product_six,$six_product_price,$product_seven,$seven_product_price,$product_eight,$eight_product_price,$product_nine,$nine_product_price,$product_ten,$ten_product_price,$product_eleven,$eleven_product_price,$product_twelve,$twelve_product_price,$product_thirteen,$thirteen_product_price,$product_forteen,$forteen_product_price,$product_fifteen,$fifteen_product_price,$discount_price,$discout_product,$discount_para,$testimonial_person_a,$testimonial_desig_a,$testimonial_para_a,$testimonial_person_b,$testimonial_desig_b,$testimonial_para_b,$testimonial_person_c,$testimonial_desig_c,$testimonial_para_c,$advertise_heading,$advertise_para,$discount_month,$discount_percentage,$our_news,$our_news_para,$news_heading_a,$news_para_a,$news_heading_b,$news_para_b,$news_heading_c,$news_para_c,$address_heading,$complete_address,$shop_hrs, $mon_sun_timing,$contact_heading,$date,$time,$res_edit_id);
				
				if($stmt_insert->execute())
				{
					return true;
				}
				return false;
			} 	
		}
}//End of Class
?>