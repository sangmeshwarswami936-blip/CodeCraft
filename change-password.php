<?php
require_once('lib/functions.php');
$db= new class_function(); 

if (isset($_GET['logout'])) {
    unset($_SESSION['login_mobile_no']);
}

elseif(isset($_SESSION['login_mobile_no']))
	{
		$mobile_no	=	$_SESSION['login_mobile_no'];
	}
		$flag=0;
		$confirm_password_error = "";
		$current_password_error = "";
//For Change Password
if(isset($_POST['submit_btn']))
{
	
	
    $current_password          = $_POST['current_password'];
    $new_password       = $_POST['new_password'];
    $confirm_password   = $_POST['confirm_password'];
	$result_password = $db-> get_password_user_mail($mobile_no);
	
	if($confirm_password!=$new_password)
	{
		$confirm_password_error = "Entered password does not match";
		$flag = 1;
	}
	else if($flag==0)
	{
		if($result_password==$current_password)
		{	
			$db->change_password($mobile_no,$new_password);
			$success_msg	=	1;	
			?>
			<script>alert("Password changed successfully")</script>
			<?php
			//  header("location:index.php");
		}
		else
		{
			$current_password_error	=	"Please enter correct current password";
		}
	}
}


// $mobile_no = $_SESSION['login_mobile_no'];

// if(isset($_POST['submit_btn']))
// 	{

// 	   $current_password = $_POST['current_password'];
// 	   $new_password = $_POST['new_password'];
//        $confirm_password = $_POST['confirm_password'];




	   
// 	    $db_password = $db->get_login_password($mobile_number);
// 		$var_captcha=$_POST['system_captcha'];
//         $var_user_captcha=$_POST['user_captcha'];
//    if($var_captcha==$var_user_captcha)
//    {
// 	   if($db_password =="")
// 	   {
// 		   echo "This user is not registered with us Check Email Id  password";
// 	   }
// 	   else
// 	   {
// 		   if($password==$db_password)
// 		   {
// 			   //echo"login success";
// 			   $_SESSION['login_mobile_no'] = $mobile_number;
			   
// 			   header("location:category.php");
// 		   }
// 		   else
// 		   {
// 			   echo "incorrect password";
// 		   }
// 	   }
// 	}
// 	else{
// 		echo '<script>alert("Invalid Captcha Code... Refill Details");</script>';

		
// 	}
   

// 	}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!--CSS-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/mdb.dark.min.css">
    <link rel="stylesheet" href="css/mdb.rtl.min.css">
    <link rel="stylesheet" href="css/style.css">
	
    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.2.1/css/fontawesome.min.css"
        integrity="sha384-QYIZto+st3yW+o8+5OHfT6S482Zsvz2WfOzpFSXMF9zqeLcFV0/wlZpMtyFcZALm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css" />
    <!-- Google Fonts Roboto -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
    <!-- MDB -->
    <link rel="stylesheet" href="css/mdb.min.css" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<style type="text/css">
	  .back {
            text-align: left;
            margin-top: 10px;
            margin-right: 100px; 
            width: 150px;
            border: 1px solid white;
            border-radius: 10px;
            margin-left: 50px;
            margin-top: 30px;
        }

        .back a {
            text-decoration: none;
            color:white; 
            font-weight: 600;
        }
</style>

</head>

<body style="background: url(img/5.jpg)";>
    <?php
   require_once('category-navbar.php'); 
   ?>
 <!-- <div class="back">
         <i style="color: white;" class="fa-solid fa-circle-left"></i>
        <a style="color: white;" href="index.php">Back To Home</a>
       
    </div> -->
<br>
<br>
	<div class="col-md-6" style="margin:auto">
	 
   <div class="contactform" style="margin: 70px; margin-left: 100px; margin-top: 80px;">
   <h1>Change Password</h1>	
   <br>
		<div class="form-content">
				<form action="change-password.php" method="POST">

					<div class="input-field">
					  <label for="exampleFormControlInput5" class="form-label">Current Password</label>
					  <input type="text" class="form-control" name="current_password" placeholder="Enter Current Password" required>
                      <?php echo $current_password_error; ?>
					</div><br>
						
					<div class="input-field">
					  <label for="exampleFormControlInput6" class="form-label">New Password</label>
					  <input type="text" class="form-control" name="new_password"  placeholder="Enter New Password" >
					</div><br>
                    <div class="input-field">
					  <label for="exampleFormControlInput6" class="form-label">Confirm Password</label>
					  <input type="text" class="form-control" name="confirm_password"  placeholder="Enter Confirm Password" >
                      <?php echo $confirm_password_error; ?>
					</div><br>


      	<!-- <?php 
		$random = rand(50000,99000);
     	 ?>
      <div class="input_field captch_box">
        <input type="text" value="<?php echo $random; ?>" name="system_captcha"  />
        <button class="refresh_button">
          <i class="fa-solid fa-rotate-right"></i>
        </button>
      </div>
      <br>
      <div class="input_field captch_input">
        <input type="text" class="form-control" name="user_captcha" placeholder="Enter captcha" />
      </div>
      -->
                    <div class="inputbox" >
                            <input  type="submit" name="submit_btn" value="Update">
          			</div>

                     <!-- <a href="forgot_pass.php" id="signup-link">Forgot Password</a> -->
                     
                </form>
				<!-- <div class="bottom-link">
                    Don't have an account?
                    <a href="registration.php" id="signup-link">Signup</a>
                </div>	 -->
                
        </div>
    </div>
	</div> 
	<!--<div class="d-flex mb-4 contact_details">
        <div class="col subDetails">Get in touch</div>
        <div class="col contact_col">
            <i class="fa fa-envelope" style="color: #ffffff;"></i><text>Email to us</text><br>
            <h4><a href="codecraft0910@gmail.com" style="color: #000;">codecraft0910@gmail.com</a></h4>
        </div>
        <div class="col contact_col">
            <i class="fa fa-light fa-location-dot" style="color: #ffffff;"></i><text>Office Address</text>
            <h4>Government Polytechnic, Akkalkot Road, Shanti Chowk, Solapur, Maharashtra</h4>
        </div>
        <div class="col contact_col">
            <i class="fa fa-light fa-phone" style="color: #ffffff;"></i><text>Phone</text>
            <h4>+91 9112447876</h4>
        </div>
    </div>
    <div>
        <h3 style="margin-left: 20px;">Directions to reach here</h3>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d9606.143518852277!2d75.9228865240514!3d17.675574728432096!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc5da5dc381e2b5%3A0x74dd6309403c8258!2sGovernment%20Polytechnic%2C%20Solapur!5e0!3m2!1sen!2sin!4v1704557002458!5m2!1sen!2sin"
            width="500" height="450" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
-->
</body>

</html>