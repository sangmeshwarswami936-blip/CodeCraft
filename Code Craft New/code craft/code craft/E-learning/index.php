<?php
//import functions
require_once('lib/functions.php');
$db= new class_functions(); 
$flag=0;

$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}

$slider_img="";
$about_img="";
$sub_img_a="";
$sub_img_b="";
$sub_img_c="";
$sub_img_d="";
$sub_img_e="";
$sub_img_f="";
$sub_img_g="";
$sub_img_h="";
$course_img_a="";
$course_img_b="";
$course_img_c="";
$course_img_d="";
$course_img_e="";
$course_img_f="";
$staff_img_a="";
$staff_img_b="";
$staff_img_c="";
$staff_img_d="";
$testi_img_a="";
$testi_img_b="";
$blog_img_a="";
$blog_img_b="";
$blog_img_c="";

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


 
/*$slider_img=$_POST['slider_img'];
$about_img=$_POST['about_img'];
$sub_img_a=$_POST['sub_img_a'];
$sub_img_b=$_POST['sub_img_b'];
$sub_img_c=$_POST['sub_img_c'];
$sub_img_d=$_POST['sub_img_d'];
$sub_img_e=$_POST['sub_img_e'];
$sub_img_f=$_POST['sub_img_f'];
$sub_img_g=$_POST['sub_img_g'];
$sub_img_h=$_POST['sub_img_h'];
$course_img_a=$_POST['course_img_a'];
$course_img_b=$_POST['course_img_b'];
$course_img_c=$_POST['course_img_c'];
$course_img_d=$_POST['course_img_d'];
$course_img_e=$_POST['course_img_e'];
$course_img_f=$_POST['course_img_f'];
$staff_img_a=$_POST['staff_img_a'];
$staff_img_b=$_POST['staff_img_b'];
$staff_img_c=$_POST['staff_img_c'];
$staff_img_d=$_POST['staff_img_d'];

$testi_img_a=$_POST['testi_img_a'];
$testi_img_b=$_POST['testi_img_b'];
$blog_img_a=$_POST['blog_img_a'];
$blog_img_b=$_POST['blog_img_b'];
$blog_img_c=$_POST['blog_img_c'];*/

//Send WhatsApp SMS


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
         $name              =   $_FILES['slider_img']['name'];
         $size              =   $_FILES['slider_img']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $slider_img = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['slider_img']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$slider_img))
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
                  
                  $img_Dir = "E_Learning_Images/";
                  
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
         $name              =   $_FILES['sub_img_a']['name'];
         $size              =   $_FILES['sub_img_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_a']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_a))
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
         $name              =   $_FILES['sub_img_b']['name'];
         $size              =   $_FILES['sub_img_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_b']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_b))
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
         $name              =   $_FILES['sub_img_c']['name'];
         $size              =   $_FILES['sub_img_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_c']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_c))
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
         $name              =   $_FILES['sub_img_d']['name'];
         $size              =   $_FILES['sub_img_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_d']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_d))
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
         $name              =   $_FILES['sub_img_e']['name'];
         $size              =   $_FILES['sub_img_e']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_e = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_e']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_e))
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
         $name              =   $_FILES['sub_img_f']['name'];
         $size              =   $_FILES['sub_img_f']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_f = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_f']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_f))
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
         $name              =   $_FILES['sub_img_g']['name'];
         $size              =   $_FILES['sub_img_g']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_g = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_g']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_g))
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
         $name              =   $_FILES['sub_img_h']['name'];
         $size              =   $_FILES['sub_img_h']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $sub_img_h = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['sub_img_h']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$sub_img_h))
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
         $name              =   $_FILES['course_img_a']['name'];
         $size              =   $_FILES['course_img_a']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $course_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['course_img_a']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$course_img_a))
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
         $name              =   $_FILES['course_img_b']['name'];
         $size              =   $_FILES['course_img_b']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $course_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['course_img_b']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$course_img_b))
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
         $name              =   $_FILES['course_img_c']['name'];
         $size              =   $_FILES['course_img_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $course_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['course_img_c']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$course_img_c))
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
         $name              =   $_FILES['course_img_d']['name'];
         $size              =   $_FILES['course_img_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $course_img_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['course_img_d']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$course_img_d))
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
         $name              =   $_FILES['course_img_e']['name'];
         $size              =   $_FILES['course_img_e']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $course_img_e = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['course_img_e']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$course_img_e))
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
         $name              =   $_FILES['course_img_f']['name'];
         $size              =   $_FILES['course_img_f']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $course_img_f = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['course_img_f']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$course_img_f))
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
         $name              =   $_FILES['staff_img_a']['name'];
         $size              =   $_FILES['staff_img_a']['size'];
    
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $staff_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['staff_img_a']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$staff_img_a))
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
         $name              =   $_FILES['staff_img_b']['name'];
         $size              =   $_FILES['staff_img_b']['size'];
     
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $staff_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['staff_img_b']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$staff_img_b))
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
         $name              =   $_FILES['staff_img_c']['name'];
         $size              =   $_FILES['staff_img_c']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $staff_img_c = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['staff_img_c']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$staff_img_c))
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
         $name              =   $_FILES['staff_img_d']['name'];
         $size              =   $_FILES['staff_img_d']['size'];
      
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $staff_img_d = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['staff_img_d']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$staff_img_d))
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
         $name              =   $_FILES['testi_img_a']['name'];
         $size              =   $_FILES['testi_img_a']['size'];
      echo 444;
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testi_img_a = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testi_img_a']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testi_img_a))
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
         $name              =   $_FILES['testi_img_b']['name'];
         $size              =   $_FILES['testi_img_b']['size'];
      echo 555;
         if(strlen($name))
            {               
               list($txt, $ext) = explode(".", $name);
               
               if(in_array($ext,$valid_formats))
               {
                  $current_random_string = generateRandomString();
                  
                  $testi_img_b = $name."-".$current_random_string.".".strtolower($ext);
                  
                  $tmp = $_FILES['testi_img_b']['tmp_name'];
                  
                  $img_Dir = "E_Learning_Images/";
                  
                  if(!file_exists($img_Dir))
                  {
                     mkdir($img_Dir);
                  }
                  
                  if(move_uploaded_file($tmp,$img_Dir.$testi_img_b))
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
           $name              =   $_FILES['blog_img_a']['name'];
           $size              =   $_FILES['blog_img_a']['size'];
        
           if(strlen($name))
              {               
                 list($txt, $ext) = explode(".", $name);
                 
                 if(in_array($ext,$valid_formats))
                 {
                    $current_random_string = generateRandomString();
                    
                    $blog_img_a = $name."-".$current_random_string.".".strtolower($ext);
                    
                    $tmp = $_FILES['blog_img_a']['tmp_name'];
                    
                    $img_Dir = "E_Learning_Images/";
                    
                    if(!file_exists($img_Dir))
                    {
                       mkdir($img_Dir);
                    }
                    
                    if(move_uploaded_file($tmp,$img_Dir.$blog_img_a))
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
             $name              =   $_FILES['blog_img_b']['name'];
             $size              =   $_FILES['blog_img_b']['size'];
          
             if(strlen($name))
                {               
                   list($txt, $ext) = explode(".", $name);
                   
                   if(in_array($ext,$valid_formats))
                   {
                      $current_random_string = generateRandomString();
                      
                      $blog_img_b = $name."-".$current_random_string.".".strtolower($ext);
                      
                      $tmp = $_FILES['blog_img_b']['tmp_name'];
                      
                      $img_Dir = "E_Learning_Images/";
                      
                      if(!file_exists($img_Dir))
                      {
                         mkdir($img_Dir);
                      }
                      
                      if(move_uploaded_file($tmp,$img_Dir.$blog_img_b))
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
           $name              =   $_FILES['blog_img_c']['name'];
           $size              =   $_FILES['blog_img_c']['size'];
        
           if(strlen($name))
              {               
                 list($txt, $ext) = explode(".", $name);
                 
                 if(in_array($ext,$valid_formats))
                 {
                    $current_random_string = generateRandomString();
                    
                    $blog_img_c = $name."-".$current_random_string.".".strtolower($ext);
                    
                    $tmp = $_FILES['blog_img_c']['tmp_name'];
                    
                    $img_Dir = "E_Learning_Images/";
                    
                    if(!file_exists($img_Dir))
                    {
                       mkdir($img_Dir);
                    }
                    
                    if(move_uploaded_file($tmp,$img_Dir.$blog_img_c))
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

         
 if($inserted_id=$db->insert_elearning_data($current_login_id,$logo,$address,$email,$contact,$heading,$head_para,$about_head,$about_para,$sub_a,$sub_b,$sub_c,$sub_d,$sub_e,$sub_f,$sub_g,$sub_h,$stud_a,$cour_a,$stud_b,$cour_b,$stud_c,$cour_c,$stud_d,$cour_d,$stud_e,$cour_e,$stud_f,$cour_f,$team_a,$desi_a,$team_b,$desi_b,$team_c,$desi_c,$team_d,$desi_d,$testi_para_a,$user_a,$profession_a,$testi_para_b,$user_b,$profession_b,$blog_a,$date_a,$blog_b,$date_b,$blog_c,$date_c,$slider_img,$about_img,$sub_img_a,$sub_img_b,$sub_img_c,$sub_img_d,$sub_img_e,$sub_img_f,$sub_img_g,$sub_img_h,$course_img_a,$course_img_b,$course_img_c,$course_img_d,$course_img_e,$course_img_f,$staff_img_a,$staff_img_b,$staff_img_c,$staff_img_d,$testi_img_a,$testi_img_b,$blog_img_a,$blog_img_b,$blog_img_c))
 {
   
$flag=1;
$whatsapp_message = "*Code Craft* \n\n"."Dear User Your Website Theme Is Created Successfully , Here Is Your Website Link"
 ."\nLink : https://codecraft.essaywritingweb.com/E-learning/view_page.php?viewpage_id=".$inserted_id;
$url="http://web.cloudwhatsapp.com/wapp/api/send?apikey=9af4d5c938814f26979d0daf4875b8f0&mobile=$current_login_id&msg=".urlencode($whatsapp_message);
$response = file_get_contents($url);
}
    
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
                    <span> Record Saved Successfully</span>
                    <button type="submit" class="btn-close btn-close-white" data-bs-dismiss="alert" ></button>
                </div>
                <script> 
               alert ("Record Saved Successfully");
                //window.location = "index.php"
                </script>
            <?php
                }
            ?>
    <!-- Topbar Start -->
    <form action="index.php" method="post" enctype="multipart/form-data">

    <div class="container-fluid d-none d-lg-block">
        <div class="row align-items-center py-4 px-xl-5">
            <div class="col-lg-3">

                <a href="" class="text-decoration-none">
                    <h1 class="m-0"><span class="text-primary">E</span>COURSES</h1>
                </a>
                <div class="form-group" style="border:1px solid orange">
                    <input type="text" class="form-control border-0 p-4" placeholder="Enter Logo Name" name="logo" />
                </div>
            </div>

            <div class="col-lg-3 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-map-marker-alt text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Our Office</h6>
                        <small>123 Street, New York, USA</small>
                         <div class="form-group" style="border:1px solid orange">
                            <input type="text" class="form-control border-0 p-4" placeholder="Address" name="address" />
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
                                    <input type="text" class="form-control border-0 p-4" placeholder="Email Id" name="email"  />
                </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-right">
                <div class="d-inline-flex align-items-center">
                    <i class="fa fa-2x fa-phone text-primary mr-3"></i>
                    <div class="text-left">
                        <h6 class="font-weight-semi-bold mb-1">Call Us</h6>
                        <small>+91 9988665544</small>
                         <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Contact Number" name="contact"  />
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


   


    <!-- Carousel Start -->
    <div class="container-fluid p-0 pb-5 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade" data-ride="carousel">
            <ol class="carousel-indicators">
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active" style="min-height: 300px;">
                    <img class="position-relative w-100" src="img/carousel-1.jpg" style="min-height: 300px; object-fit: cover;">
                    <div class="carousel-caption d-flex align-items-center justify-content-center">
                        <div class="p-5" style="width: 100%; max-width: 900px;">
                            <h5 class="text-white text-uppercase mb-md-3">Best Online Courses</h5>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="Your Headding" name="heading"  />
                             </div>
                            <h1 class="display-3 text-white mb-md-4">Best Education From Your Home</h1>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="Your Paragraph" name="head_para"  />
                             </div>
                <div class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2"> <input type="file"  name="slider_img" ></div>
                           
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
                    <img class="img-fluid rounded mb-4 mb-lg-0" src="img/about.jpg" alt="">
                </div>
                <div class="col-lg-7">
                    <div class="text-left mb-4">
                        <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">About Us</h5>
                        <h1>Innovative Way To Learn</h1>
                         <div class="form-group" style="border:1px solid orange">
                            <input type="text" class="form-control border-0 p-4" placeholder="About " name="about_head" />
                         </div>
                    </div>
                    <p>Aliquyam accusam clita nonumy ipsum sit sea clita ipsum clita, ipsum dolores amet voluptua duo dolores et sit ipsum rebum, sadipscing et erat eirmod diam kasd labore clita est. Diam sanctus gubergren sit rebum clita amet, sea est sea vero sed et. Sadipscing labore tempor at sit dolor clita consetetur diam. Diam ut diam tempor no et, lorem dolore invidunt no nonumy stet ea labore, dolor justo et sit gubergren diam sed sed no ipsum. Sit tempor ut nonumy elitr dolores justo aliquyam ipsum stet</p>
                    <div class="form-group" style="border:1px solid orange">
                        <input type="text" class="form-control border-0 p-4" placeholder="About us paragraph" name="about_para" />
                    </div>
                            <div class="btn btn-primary py-md-2 px-md-4 font-weight-semi-bold mt-2"> <input type="file"  name="about_img" ></div>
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
                        <img class="img-fluid" src="img/cat-1.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none" >
                            <h4 class="text-white font-weight-medium">Web Design</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_a" />
                             </div>



                        </a>
                    </div>
                    <input type="file"  name="sub_img_a" >

                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-2.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Development</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_b" />
                             </div>
                           
                        </a>
                    </div>

                    <input type="file"  name="sub_img_b" >
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-3.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Game Design</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_c" />
                             </div>
                            
                        </a>
                    </div>

                    <input type="file"  name="sub_img_c" >
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-4.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Apps Design</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_d" />
                             </div>
                        </a>
                    </div>

                    <input type="file"  name="sub_img_d" >
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-5.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Marketing</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_e" />
                             </div>
                            
                        </a>
                    </div> <input type="file"  name="sub_img_e" >
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-6.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Research</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_f" />
                             </div>
                           
                        </a>
                    </div> <input type="file"  name="sub_img_f" >
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-7.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">Content Writing</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_g" />
                             </div>
                           
                        </a>
                    </div> <input type="file"  name="sub_img_g" >
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="cat-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/cat-8.jpg" alt="">
                        <a class="cat-overlay text-white text-decoration-none">
                            <h4 class="text-white font-weight-medium">SEO</h4>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="subject name" name="sub_h" />
                             </div>
                            
                        </a>
                    </div> <input type="file"  name="sub_img_h" >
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
                        <img class="img-fluid" src="img/course-1.jpg" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                 <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_a" />
                                 </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a>
                             <div class="form-group" style="border:1px solid orange">
                                <input type="text" class="form-control border-0 p-4" placeholder="Course Name" name="cour_a" />
                             </div>
                             <input type="file"  name="course_img_a" >
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="img/course-2.jpg" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small> 
                                <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name"  name="stud_b" />
                                </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_b" />
                             </div>
                            <input type="file"  name="course_img_b" >
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="img/course-3.jpg" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small> <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_c" />
                                 </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a> 
                            <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_c" />
                            </div>
                             <input type="file"  name="course_img_c" >
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="img/course-4.jpg" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                    <div class="form-group" style="border:1px solid orange">
                                        <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_d" />
                                    </div>                              
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a> 
                                <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_d" />
                                </div> 
                                 <input type="file"  name="course_img_d" > 
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="img/course-5.jpg" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small>
                                    <div class="form-group" style="border:1px solid orange">
                                        <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_e" />
                                     </div>                            
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_e" />
                             </div>
                              <input type="file"  name="course_img_e" >
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        <img class="img-fluid" src="img/course-6.jpg" alt="">
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>25 Students</small> 
                                <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Student name" name="stud_f" />
                                </div>
                            </div>
                            <a class="h5" href="">Web design & development courses for beginner</a> 
                            <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Course name" name="cour_f" />
                            </div>
                            <input type="file"  name="course_img_f" >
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
                            <img class="img-fluid" src="img/team-1.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name"  name="team_a" />
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_a" />
                             </div>  
                             <input type="file"  name="staff_img_a" >
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="img/team-2.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name" name="team_b" />
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_b" />
                             </div> 
                             <input type="file"  name="staff_img_b" > 
                        </div>
                    </div>
                </div>           
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="img/team-3.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name" name="team_c" />
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_c" />
                             </div>  
                             <input type="file"  name="staff_img_c" >
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img position-relative">
                            <img class="img-fluid" src="img/team-4.jpg" alt="">
                            <div class="team-social">
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="#"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>Jhon Doe</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Teacher name" name="team_d" />
                             </div>  
                            <p class="m-0">Web Designer</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Designation" name="desi_d" />
                             </div>  
                             <input type="file"  name="staff_img_d" >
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
                                    <input type="text" class="form-control border-0 p-4" placeholder="type" name="testi_para_a" />
                             </div>  
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-1.jpg" alt="">
                            <h5 class="m-0">Client Name</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="user_a" />
                             </div>  
                            <span>Profession</span>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="profession_a" />
                             </div>                                                       
                        </div>
                                  <input type="file"  name="testi_img_a" >
                        </div>
                        
                        <div class="text-center">
                            <i class="fa fa-3x fa-quote-left text-primary mb-4"></i>
                            <h4 class="font-weight-normal mb-4">Dolor eirmod diam stet kasd sed. Aliqu rebum est eos. Rebum elitr dolore et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</h4>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="testi_para_b" />
                             </div>  
                            <img class="img-fluid mx-auto mb-3" src="img/testimonial-2.jpg" alt="">
                            <h5 class="m-0">Client Name</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="user_b" />
                             </div>  
                            <span>Profession</span>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="Your name" name="profession_b" />
                             </div>  
                        </div>
                                  <input type="file"  name="testi_img_b" >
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
                        <img class="img-fluid" src="img/blog-1.jpg" alt="">
                        <a class="blog-overlay text-decoration-none" >
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut clita</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type " name="blog_a"  />
                             </div>  
                            <p class="text-primary m-0">Jan 01, 2050</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="date" class="form-control border-0 p-4" placeholder="type"  name="date_a" />
                             </div>  
                            
                        </a>

                    </div>
                     <input type="file"  name="blog_img_a" >
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/blog-2.jpg" alt="">
                        <a class="blog-overlay text-decoration-none" >
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut clita</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type" name="blog_b" />
                             </div>  
                            <p class="text-primary m-0">Jan 01, 2050</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="date" class="form-control border-0 p-4" placeholder="type" name="date_b"  />
                             </div>  
                             
                        </a>
                    </div>
                    <input type="file"  name="blog_img_b" >
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="blog-item position-relative overflow-hidden rounded mb-2">
                        <img class="img-fluid" src="img/blog-3.jpg" alt="">
                        <a class="blog-overlay text-decoration-none" >
                            <h5 class="text-white mb-3">Lorem elitr magna stet eirmod labore amet labore clita at ut clita</h5>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="text" class="form-control border-0 p-4" placeholder="type" name="blog_c" />
                             </div>  
                            <p class="text-primary m-0">Jan 01, 2050</p>
                             <div class="form-group" style="border:1px solid orange">
                                    <input type="date" class="form-control border-0 p-4" placeholder="type" name="date_c" />
                             </div>
                             
                        </a>
                    </div>
                    <input type="file"  name="blog_img_c" >  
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
                    

                </div>
            </div>
            
        </div>

    <input type="submit" name="submit" class="btn btn-primary" value="Submit" style="margin-left: 900px;">
    </div>

    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            
            <div class="col-lg-6 text-center text-md-right">
                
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