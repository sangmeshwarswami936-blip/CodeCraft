<?php
//import functions
require_once('lib/functions.php');
$db= new class_functions(); 
$flag=0;
$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}

$back_img="";
$about_img_a="";
$about_img_b="";
$about_img_c="";
$about_img_d="";
$item_img_a="";
$item_img_b="";
$item_img_c="";
$item_img_d="";
$team_img_a="";
$team_img_b="";
$team_img_c="";
$team_img_d="";
$testimonial_img="";
$testimonial_img_a="";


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
   //$breakfast_box_a = $_POST['breakfast_box_a'];
   $breakfast_box_b = $_POST['breakfast_box_b'];
   $breakfast_box_c = $_POST['breakfast_box_c'];
   //$breakfast_box_d = $_POST['breakfast_box_d'];
   $breakfast_box_e = $_POST['breakfast_box_e'];
   $breakfast_box_f = $_POST['breakfast_box_f'];
  // $breakfast_box_g = $_POST['breakfast_box_g'];
   $breakfast_box_h = $_POST['breakfast_box_h'];
   $breakfast_box_i = $_POST['breakfast_box_i'];
   //$breakfast_box_j = $_POST['breakfast_box_j'];
   $breakfast_box_k = $_POST['breakfast_box_k'];
   $breakfast_box_l = $_POST['breakfast_box_l'];
   //$breakfast_box_m = $_POST['breakfast_box_m'];
   /*$breakfast_box_n = $_POST['breakfast_box_n'];
   $breakfast_box_o = $_POST['breakfast_box_o'];
   //$breakfast_box_p = $_POST['breakfast_box_p'];
   $breakfast_box_q = $_POST['breakfast_box_q'];
   $breakfast_box_r = $_POST['breakfast_box_r'];
   //$breakfast_box_s = $_POST['breakfast_box_s'];
   $breakfast_box_t = $_POST['breakfast_box_t'];
   $breakfast_box_u = $_POST['breakfast_box_u'];
  // $breakfast_box_v = $_POST['breakfast_box_v'];
   $breakfast_box_w = $_POST['breakfast_box_w'];
   $breakfast_box_x = $_POST['breakfast_box_x'];  */
   //$launch_box_a = $_POST['launch_box_a'];
   /*$launch_box_b = $_POST['launch_box_b'];
   $launch_box_c = $_POST['launch_box_c'];
   //$launch_box_d = $_POST['launch_box_d'];
   $launch_box_e = $_POST['launch_box_e'];
   $launch_box_f = $_POST['launch_box_f'];
  // $launch_box_g = $_POST['launch_box_g'];
   $launch_box_h = $_POST['launch_box_h'];
   $launch_box_i = $_POST['launch_box_i'];
   //$launch_box_j = $_POST['launch_box_j'];
   $launch_box_k = $_POST['launch_box_k'];
   $launch_box_l = $_POST['launch_box_l'];
   //$launch_box_m = $_POST['launch_box_m'];
   $launch_box_n = $_POST['launch_box_n'];
   $launch_box_o = $_POST['launch_box_o'];
   //$launch_box_p = $_POST['launch_box_p'];
   $launch_box_q = $_POST['launch_box_q'];
   $launch_box_r = $_POST['launch_box_r'];
   $launch_box_u = $_POST['launch_box_u'];
   //$launch_box_v = $_POST['launch_box_v'];
   $launch_box_w = $_POST['launch_box_w'];
   $launch_box_x = $_POST['launch_box_x'];   */
   //$dinner_a = $_POST['dinner_a'];
   /*$dinner_b = $_POST['dinner_b'];
   $dinner_c = $_POST['dinner_c'];
   //$dinner_d = $_POST['dinner_d'];
   $dinner_e = $_POST['dinner_e'];
   $dinner_f = $_POST['dinner_f'];
   //$dinner_g = $_POST['dinner_g'];
   $dinner_h = $_POST['dinner_h'];
   $dinner_i = $_POST['dinner_i'];
   //$dinner_j = $_POST['dinner_j'];
   $dinner_k = $_POST['dinner_k'];
   $dinner_l = $_POST['dinner_l'];
   //$dinner_m = $_POST['dinner_m'];
   $dinner_n = $_POST['dinner_n'];
   $dinner_o = $_POST['dinner_o'];
   //$dinner_p = $_POST['dinner_p'];
   $dinner_q = $_POST['dinner_q'];
   $dinner_r = $_POST['dinner_r'];
   $dinner_u = $_POST['dinner_u'];
   //$dinner_v = $_POST['dinner_v'];
   $dinner_w = $_POST['dinner_w'];
   $dinner_x = $_POST['dinner_x'];  */ 
   $cu_name  = $_POST['cu_name'];
   $cu_email = $_POST['cu_email'];
   $cu_date  = $_POST['cu_date'];
   $cu_people = $_POST['cu_people'];
   $special_request = $_POST['special_request'];  
   $team_one_a = $_POST['team_one_a'];
   $team_one_b = $_POST['team_one_b'];
  // $team_one_c = $_POST['team_one_c'];  
   $team_two_a = $_POST['team_two_a'];
   $team_two_b = $_POST['team_two_b'];
   //$team_two_c = $_POST['team_two_c']; 
   $team_three_a = $_POST['team_three_a'];
   $team_three_b = $_POST['team_three_b'];
   //$team_three_c = $_POST['team_three_c'];   
   $teteam_four_a = $_POST['teteam_four_a'];
   $teteam_four_b = $_POST['teteam_four_b'];
   //$teteam_four_c = $_POST['teteam_four_c'];   
   //$testimonial_img = $_POST['testimonial_img'];
   $testimonial_one_b = $_POST['testimonial_one_b'];
   $testimonial_one_c = $_POST['testimonial_one_c'];
   $testimonial_one_d = $_POST['testimonial_one_d']; 
   //$testimonial_two_a = $_POST['testimonial_two_a'];
   //$testimonial_two_b = $_POST['testimonial_two_b'];
   //$testimonial_two_c = $_POST['testimonial_two_c'];
   //$testimonial_two_d = $_POST['testimonial_two_d'];  
  // $testimonial_th_a = $_POST['testimonial_th_a'];
   ///$testimonial_th_b = $_POST['testimonial_th_b'];
   //$testimonial_th_c = $_POST['testimonial_th_c'];
   //$testimonial_th_d = $_POST['testimonial_th_d'];  
   //$testimonial_four_a = $_POST['testimonial_four_a'];
   $testimonial_two_b = $_POST['testimonial_two_b'];
   $testimonial_two_c = $_POST['testimonial_two_c'];
   $testimonial_two_d = $_POST['testimonial_two_d'];  
   $contact_a = $_POST['contact_a'];
   $contact_b = $_POST['contact_b'];
   $contact_c = $_POST['contact_c'];   
   $opening_a = $_POST['opening_a'];
   $opening_b = $_POST['opening_b'];
   $breakfast_title_a=$_POST['breakfast_title_a'];
   $breakfast_title_b=$_POST['breakfast_title_b'];
   $breakfast_title_c=$_POST['breakfast_title_c'];
   $breakfast_title_d=$_POST['breakfast_title_d'];
/*$back_img= $_POST['back_img'];
$about_img_a= $_POST['about_img_a'];
$about_img_b= $_POST['about_img_b'];
$about_img_c= $_POST['about_img_c'];
$about_img_d= $_POST['about_img_d'];
$item_img= $_POST['item_img'];
$team_img_a= $_POST['team_img_a'];
$team_img_b= $_POST['team_img_b'];
$team_img_c= $_POST['team_img_c'];
$team_img_d= $_POST['team_img_d'];*/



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
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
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
         $name              =   $_FILES['about_img_a']['name'];
         $size              =   $_FILES['about_img_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $about_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['about_img_a']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$about_img_a))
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
         $name              =   $_FILES['about_img_b']['name'];
         $size              =   $_FILES['about_img_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $about_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['about_img_b']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$about_img_b))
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
         $name              =   $_FILES['about_img_c']['name'];
         $size              =   $_FILES['about_img_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $about_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['about_img_c']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$about_img_c))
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
         $name              =   $_FILES['about_img_d']['name'];
         $size              =   $_FILES['about_img_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $about_img_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['about_img_d']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$about_img_d))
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
         $name              =   $_FILES['item_img_a']['name'];
         $size              =   $_FILES['item_img_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $item_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['item_img_a']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$item_img_a))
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
         $name              =   $_FILES['item_img_b']['name'];
         $size              =   $_FILES['item_img_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $item_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['item_img_b']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$item_img_b))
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
         $name              =   $_FILES['item_img_c']['name'];
         $size              =   $_FILES['item_img_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $item_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['item_img_c']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$item_img_c))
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
         $name              =   $_FILES['item_img_d']['name'];
         $size              =   $_FILES['item_img_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $item_img_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['item_img_d']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$item_img_d))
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
         $name              =   $_FILES['team_img_a']['name'];
         $size              =   $_FILES['team_img_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_img_a']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_img_a))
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
         $name              =   $_FILES['team_img_b']['name'];
         $size              =   $_FILES['team_img_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_img_b']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_img_b))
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
         $name              =   $_FILES['team_img_c']['name'];
         $size              =   $_FILES['team_img_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_img_c']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_img_c))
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
         $name              =   $_FILES['team_img_d']['name'];
         $size              =   $_FILES['team_img_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $team_img_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['team_img_d']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$team_img_d))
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
         $name              =   $_FILES['testimonial_img']['name'];
         $size              =   $_FILES['testimonial_img']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testimonial_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testimonial_img']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testimonial_img))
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
         $name              =   $_FILES['testimonial_img_a']['name'];
         $size              =   $_FILES['testimonial_img_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testimonial_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testimonial_img_a']['tmp_name'];
                  
                  $img_Dir = "Restorant_Image_Gallary/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testimonial_img_a))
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
   



   if($inserted_id=$db->insert_user_restoran($current_login_id,$box_a,$box_b,$master_chefs_a,$master_chefs_b,$quality_food_a,$quality_food_b,$online_order_a,$online_order_b,$service_a,$service_b,$about_us_a,$about_us_b,$about_us_c,$about_us_d,$breakfast_title_a,$breakfast_title_b,$breakfast_title_c,$breakfast_title_d,$breakfast_box_b,$breakfast_box_c,$breakfast_box_e,$breakfast_box_f,$breakfast_box_h,$breakfast_box_i,$breakfast_box_k,$breakfast_box_l,$cu_name  ,$cu_email  ,$cu_date  ,$cu_people,$special_request ,$team_one_a ,$team_one_b     ,$team_two_a  ,$team_two_b     ,$team_three_a  ,$team_three_b      ,$teteam_four_a  ,$teteam_four_b   ,$testimonial_one_b  ,$testimonial_one_c  ,$testimonial_one_d     ,$testimonial_two_b  ,$testimonial_two_c  ,$testimonial_two_d ,$contact_a ,$contact_b ,$contact_c ,$opening_a  ,$opening_b,$back_img,$about_img_a,$about_img_b,$about_img_c,$about_img_d,$item_img_a,$item_img_b,$item_img_c,$item_img_d,$team_img_a,$team_img_b,$team_img_c,$team_img_d,$testimonial_img,$testimonial_img_a ))
   {
    $flag=1;
    $whatsapp_message = "*Code Craft* \n\n"."Dear User Your Website Theme Is Created Successfully , Here Is Your Website Link"
."\nLink : https://codecraft.essaywritingweb.com/Restorant/restoran-1.0.0/restoran-1.0.0%202-3-2024/view.php?viewpage_id=".$inserted_id;
$url =   "http://web.cloudwhatsapp.com/wapp/api/send?apikey=9af4d5c938814f26979d0daf4875b8f0&mobile=$current_login_id&msg=".urlencode($whatsapp_message);
$response = file_get_contents($url);
   }

	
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
                window.location = "report.php"
                </script>
            <?php
                }
            ?>
  <form action="index.php" method="POST" enctype="multipart/form-data">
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
            
            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container my-5 py-5">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 text-center text-lg-start">
                            <h1 class="display-3 text-white animated slideInLeft">Enjoy Our<br>Delicious Meal</h1>
                            <p class="text-white animated slideInLeft mb-4 pb-2">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p>
                         <span style="color:white" > User Id: </span> <a class="btn btn-primary" style="width:150px" href=""><?php echo $_SESSION['login_mobile_no']; ?></a><br>   
						<br>     	<div class="input-field">
								<input type="text" class="form-control
								animated slideInLeft" name="box_a" placeholder="Title" >
							</div><br>
							<div class="input-field" >
								<input type="text" class="form-resize animated slideInLeft" name="box_b" placeholder="Paragraph" >
							</div><br>
							
							<!--<a href="" class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft">Book A Table</a>-->
                            <div class="btn btn-primary py-sm-3 px-sm-5 me-3 animated slideInLeft"> 

                                <input type="file" name="back_img"></div>
                        </div>
                        <div class="col-lg-6 text-center text-lg-end overflow-hidden">
                            <img class="img-fluid" src="img/hero.png" alt="">
                        </div>

                        <br> 
                        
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
                                <h5>Master Chefs</h5>
                                <p>Diam elitr kasd sed at elitr sed ipsum justo dolor sed clita amet diam</p>
							<div class="input-field ">
								<input type="text" class="form-size" name="master_chefs_a" placeholder="Title" >
							</div><br>
							<div class="input-field">
								<input type="text" class="form-paragraph" name="master_chefs_b" placeholder="Paragraph" >
							</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-utensils text-primary mb-4"></i>
                                <h5>Quality Food</h5>
                                <p>Diam elitr kasd sed at elitr sed ipsum justo dolor sed clita amet diam</p>
								
							<div class="input-field">
								<input type="text" class="form-size" name="quality_food_a" placeholder="Title" >
							</div><br>
							<div class="input-field">
								<input type="text" class="form-paragraph" name="quality_food_b" placeholder="Paragraph" >
							</div>
								
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-cart-plus text-primary mb-4"></i>
                                <h5>Online Order</h5>
                                <p>Diam elitr kasd sed at elitr sed ipsum justo dolor sed clita amet diam</p>
								
							<div class="input-field">
								<input type="text" class="form-size" name="online_order_a" placeholder="Title" >
							</div><br>
							<div class="input-field">
								<input type="text" class="form-paragraph" name="online_order_b" placeholder="Paragraph" >
							</div>
								
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="service-item rounded pt-3">
                            <div class="p-4">
                                <i class="fa fa-3x fa-headset text-primary mb-4"></i>
                                <h5>24/7 Service</h5>
                                <p>Diam elitr kasd sed at elitr sed ipsum justo dolor sed clita amet diam</p>
								
							<div class="input-field">
								<input type="text" class="form-size" name="service_a" placeholder="Title" >
							</div><br>
							<div class="input-field">
								<input type="text" class="form-paragraph" name="service_b" placeholder="Paragraph" >
							</div>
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
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.1s" src="img/about-1.jpg"><br>
                                <br><input type="file" name="about_img_a">
                            </div>

                            <div class="col-6 text-start">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.3s" src="img/about-2.jpg" style="margin-top: 25%;"><br>
                                <br><input type="file" name="about_img_b">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-75 wow zoomIn" data-wow-delay="0.5s" src="img/about-3.jpg"><br>
                                <br><input type="file" name="about_img_c">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid rounded w-100 wow zoomIn" data-wow-delay="0.7s" src="img/about-4.jpg"><br>
                                <br><input type="file" name="about_img_d">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="section-title ff-secondary text-start text-primary fw-normal">About Us</h5>
                        <h1 class="mb-4">Welcome to <i class="fa fa-utensils text-primary me-2"></i>Restoran</h1>
                        <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos erat ipsum et lorem et sit, sed stet lorem sit.</p>
                        <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet</p>
                        <div class="row g-4 mb-4">
							<div class="input-field">
								<input type="text" class="max-width" name="about_us_a" placeholder="Title" >
							</div><br>
							<div class="input-field" >
									<input type="text" class="max-hight" name="about_us_b" placeholder="Paragraph" >
							    </div>
								<br><br>
			
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">15</h1>
                                    <div class="ps-4">
                                        <p class="mb-0">Years of</p>
                                        <h6 class="text-uppercase mb-0">Experience</h6>
										<div class="input-field">
												<input type="text" class="field" name="about_us_c" placeholder="Experience" >
											</div>
                                    </div>
                                </div>											
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center border-start border-5 border-primary px-3">
                                    <h1 class="flex-shrink-0 display-5 text-primary mb-0" data-toggle="counter-up">50</h1>
                                    <div class="placeholder">
                                        <p class="mb-0">Popular</p>
                                        <h6 class="placeholder mb-0">Master Chefs</h6>
											<div class="input-field">
												<input type="text" class="field" name="about_us_d" placeholder="Master Chefs" >
											</div>
                                    </div>
                                </div>
                            </div><br><br><br>

                        <a class="btn btn-primary py-3 px-5 mt-2" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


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
                                        <img class="flex-shrink-0 img-fluid rounded" src="img/menu-1.jpg" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                <span>Chicken Burger 1</span>
											<div class="input-field">
												<input type="text" class="field" name="breakfast_title_a" placeholder="Title" >
											</div>
                                                <span class="text-primary" class="field" >$115</span>
											<div class="input-field">
												<input type="number" class="field-width" name="breakfast_box_b" placeholder="" >
											</div>
                                            </h5>
                                            <small class="fst-italic">Ipsum ipsum clita erat amet dolor justo diam</small>
											<div class="input-field">
												<input type="text" class="field" name="breakfast_box_c" placeholder="Paragraph" >

											</div>
                                             <br><input type="file" name="item_img_a">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="img/menu-2.jpg" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                <span>Chicken Burger 2</span>
												<div class="input-field">
													<input type="text" class="field" name="breakfast_title_b" placeholder="Title" >
												</div>
                                                <span class="text-primary">$115</span>
												<div class="input-field">
													<input type="number" class="field-width" name="breakfast_box_e" placeholder="" >
												</div>
                                            </h5>
                                            <small class="fst-italic">Ipsum ipsum clita erat amet dolor justo diam</small>
											<div class="input-field">
												<input type="text" class="field" name="breakfast_box_f" placeholder="Paragraph" >
											</div>
                                            <br><input type="file" name="item_img_b">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="img/menu-3.jpg" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                <span>Chicken Burger 3</span>
												<div class="input-field">
													<input type="text" class="field" name="breakfast_title_c" placeholder="Title" >
												</div>
                                                <span class="text-primary">$115</span>
												<div class="input-field">
													<input type="number" class="field-width" name="breakfast_box_h" placeholder="" >
												</div>
                                            </h5>
                                            <small class="fst-italic">Ipsum ipsum clita erat amet dolor justo diam</small>
											<div class="input-field">
												<input type="text" class="field" name="breakfast_box_i" placeholder="Paragraph" >
											</div>
                                             <br><input type="file" name="item_img_c">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-center">
                                        <img class="flex-shrink-0 img-fluid rounded" src="img/menu-4.jpg" alt="" style="width: 80px;">
                                        <div class="w-100 d-flex flex-column text-start ps-4">
                                            <h5 class="d-flex justify-content-between border-bottom pb-2">
                                                <span>Chicken Burger 4</span>
												<div class="input-field">
													<input type="text" class="field" name="breakfast_title_d" placeholder="Title" >
												</div>
                                                <span class="text-primary">$115</span>
												<div class="input-field">
													<input type="number" class="field-width" name="breakfast_box_k" placeholder="" >
												</div>
                                            </h5>
                                            <small class="fst-italic">Ipsum ipsum clita erat amet dolor justo diam</small>
												<div class="input-field">
												<input type="text" class="field" name="breakfast_box_l" placeholder="Paragraph" >
											</div>
                                            <br><input type="file" name="item_img_d">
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
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="cu_name" class="form-controls" id="name" >
                                        <label >Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" name="cu_email" class="form-controls" id="email" >
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating date" id="date3" data-target-input="nearest">
                                        <input type="text" class="form-controls datetimepicker-input" id="datetime" name="cu_date" data-target="#date3" data-toggle="datetimepicker" />
                                        <label for="datetime">Date & Time</label>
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
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="special_request" placeholder="Special Request" id="message" style="height: 100px"></textarea>
                                        <label for="message">Special Request</label>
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
                                <img class="img-fluid"  src="img/team-1.jpg" alt="">
                            </div>
                            <h5 class="mb-0">Full Name</h5>
							
                            <small>Designation</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                           </div>
							
							  <div class="d-flex justify-content-center mt-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="team_one_a" id="name" >
                                        <label >Your Name</label>
                                    </div>
								</div>
								
							  <div class="d-flex justify-content-center mt-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="team_one_b" id="name" >
                                        <label >Designation</label>
                                    </div>
								</div>
								<br>
								<div class="col-md-4">
                                    <div class="form-floating">
                                       
                                    </div>
								</div>
		
                        </div>
                         <input type="file" name="team_img_a" class="form-controls">
                    </div>

                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="img/team-2.jpg" alt="">
                            </div>
                            <h5 class="mb-0">Full Name</h5>
                            <small>Designation</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
							
							  <div class="d-flex justify-content-center mt-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="team_two_a" id="name" >
                                        <label >Your Name</label>
                                    </div>
								</div>
								
							  <div class="d-flex justify-content-center mt-3 ">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="team_two_b" id="name" >
                                        <label >Designation</label>
                                    </div>
								</div>
								<br>
								<div class="col-md-4 justify-content-center">
                                    <div class="form-floating">
                                       
									
                                    </div>
								</div>
 
                        </div>
                         <input type="file" name="team_img_b" class="form-controls">
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle overflow-hidden m-4">
                                <img class="img-fluid" src="img/team-3.jpg" alt="">
                            </div>
                            <h5 class="mb-0">Full Name</h5>
                            <small>Designation</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
							
							  <div class="d-flex justify-content-center mt-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="team_three_a" id="name" >
                                        <label >Your Name</label>
                                    </div>
								</div>
								
							  <div class="d-flex justify-content-center mt-3 ">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="team_three_b" id="name" >
                                        <label >Designation</label>
                                    </div>
								</div>
								<br>
								<div class="col-md-4 justify-content-center">
                                    <div class="form-floating">
									  
                                    </div>
								</div>
                        </div>
                        <input type="file" name="team_img_c" class="form-controls">
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                        <div class="team-item text-center rounded overflow-hidden">
                            <div class="rounded-circle  overflow-hidden m-4">
                                <img class="img-fluid" src="img/team-4.jpg" alt="">
								
                            </div>
                            <h5 class="mb-0">Full Name</h5>
                            <small>Designation</small>
                            <div class="d-flex justify-content-center mt-3">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
								  <div class="d-flex justify-content-center mt-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="teteam_four_a" id="name" >
                                        <label >Your Name</label>
                                    </div>
								</div>
								
							  <div class="d-flex justify-content-center mt-3 ">
                                    <div class="form-floating">
                                        <input type="text" class="form-controls" name="teteam_four_b" id="name" >
                                        <label >Designation</label>
                                    </div>
								</div>
								<br>
								<div class="col-md-4 justify-content-center">
                                    <div class="form-floating">
									  
                                    </div>
								</div>
                        </div>
                        <input type="file" name="team_img_d" class="form-controls">
                    </div>
                </div>
            </div>
        </div>
        <!-- Team End -->

<br>
<br>
<br>
<br>
<br>
        <!-- Testimonial Start -->
        <div class="container-xxl py-1 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="text-center">
                    <h5 class="section-title ff-secondary text-center text-primary fw-normal">Testimonial</h5>
                    <h1 class="mb-5">Our Clients Say!!!</h1>
                </div>
                <div class="">
                    <div class="testimonial-item bg-transparent border rounded p-4">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <p>Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</p>
                        <div class="d-flex align-items-center">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="img/testimonial-1.jpg" style="width: 50px; height: 50px;">
                            <div class="ps-3">
									<div class="col-md-4 ">
                                    <div class="form-floating">
                                       
                                    </div>
								</div>
                                 <input type="file" name="testimonial_img" class="form-controls"/>
                                <h5 class="mb-1">Client Name:1</h5>
                                <small>Profession</small>
                            </div>
                        </div>
							<div class="d-flex justify-content-center mt-2 placeholder">
                                    <div class="form-floating"> 
                                        <input type="text" name="testimonial_one_b" class="field" id="name"/>
                                        <label >Your Name</label>
                                    </div>
								</div>
							  <div class="d-flex justify-content-center mt-2 placeholder">
                                    <div class="form-floating">
                                        <input type="text" name="testimonial_one_c" class="field" id="name" />
                                        <label >Profession</label>
                                    </div>
								</div>
								 <div class="d-flex justify-content-center mt-2 placeholder">
                                    <div class="form-floating">
                                        <input type="text" name="testimonial_one_d" class="field" id="name" />
                                        <label >Passage</label>
                                    </div>
								</div>
					
                    </div>
                    <br>
                    <div class="">
                    <div class="testimonial-item bg-transparent border rounded p-4">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <p>Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</p>
                        <div class="d-flex align-items-center">
                            <img class="img-fluid flex-shrink-0 rounded-circle" src="img/testimonial-1.jpg" style="width: 50px; height: 50px;">
                            <div class="ps-3">
                                    <div class="col-md-4 ">
                                    <div class="form-floating">
                                        <input type="file" name="testimonial_img_a" class="form-controls"/>
                                    </div>
                                </div>
                                <h5 class="mb-1">Client Name:2</h5>
                                <small>Profession</small>
                            </div>
                        </div>
                            <div class="d-flex justify-content-center mt-2 placeholder">
                                    <div class="form-floating">
                                        <input type="text" name="testimonial_two_b" class="field" id="name"/>
                                        <label >Your Name</label>
                                    </div>
                                </div>
                              <div class="d-flex justify-content-center mt-2 placeholder">
                                    <div class="form-floating">
                                        <input type="text" name="testimonial_two_c" class="field" id="name" />
                                        <label >Profession</label>
                                    </div>
                                </div>
                                 <div class="d-flex justify-content-center mt-2 placeholder">
                                    <div class="form-floating">
                                        <input type="text" name="testimonial_two_d" class="field" id="name" />
                                        <label >Passage</label>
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

                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
						<div class=" placeholders">
						<div class="form-floating">
                            <input type="text" name="contact_a" class="field" id="name" />
                                        
                        </div>
						</div>
						<div class="form-floating">
                            <input type="text" name="contact_b" class="field" id="name" />

                        </div>
						<div class="form-floating">
                            <input type="text" name="contact_c" class="field" id="name" />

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
                        <h5 class="text-light fw-normal">Monday - Saturday</h5>
                        <p>09AM - 09PM</p>
                        <h5 class="text-light fw-normal">Sunday</h5>
                        <p>10AM - 08PM</p>
						<div class=" placeholders">
                                    <div class="form-floating">
                                        <input type="text" name="opening_a" class="field" />
                                        <label ></label>
                                    </div>
						</div>
						  <div class="form-floating">
                                        <input type="text" name="opening_b" class="field"  />
                                       
                           </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Location</h4>
							<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60828.1517779856!2d75.87741768867666!3d17.66154680460015!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc5d082b54ac5d5%3A0x3c719de6c83710d0!2sSolapur%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1709278224942!5m2!1sen!2sin" 
							width="500" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
						
						<center><div class="inputbox">
                            <input type="submit" class="btn-primary btn" name="submit_btn" value="Submit"/>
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