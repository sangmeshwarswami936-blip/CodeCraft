
<?php
//import functions
require_once('lib/functions.php');
$db= new class_function(); 

if (isset($_GET['logout'])) {
    unset($_SESSION['login_mobile_no']);
}
if(isset($_POST['submit_btn'])) {
    $mobile_number = $_POST['mobile_number'];
    $db_password = $db->get_login_password($mobile_number);
    
$whatsapp_message = "*Code Craft* \n\n "."Dear User Use Below Password To Login To CodeCraft \n "
."*Password :*  $db_password";
$url =   "http://web.cloudwhatsapp.com/wapp/api/send?apikey=9af4d5c938814f26979d0daf4875b8f0&mobile=$mobile_number&msg=".urlencode($whatsapp_message);
$response = file_get_contents($url);
	}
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
 <div class="back">
         <i style="color: white;" class="fa-solid fa-circle-left"></i>
        <a style="color: white;" href="index.php">Back To Home</a>
       
    </div>

	<div class="col-md-6" style="margin:auto">
	 
   <div class="contactform" style="margin: 70px; margin-left: 100px; margin-top: 80px;">
   <h1>Update Password</h1>	
   <br>
		<div class="form-content">
				<form action="forgot_pass.php" method="POST">

					<div class="input-field">
					  <label for="exampleFormControlInput5" class="form-label">Enter Mobile Number </label>
					  <input type="text" class="form-control" name="mobile_number" placeholder="Enter Mobile Number" required>
					</div><br>
						
      	<?php 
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
     
      <div class="inputbox">
                            <input type="submit" name="submit_btn" value="Submit">
          			</div>

                    
                     
                </form>
				<div class="bottom-link">
                    Don't have an account?
                    <a href="registration.php" id="signup-link">Signup</a>
                </div>	<br>
                <div class="bottom-link">
                    Already have an account?
                    <a href="login.php" id="signup-link">Login</a>
                </div>  
                
        </div>
    </div>
	</div> 
	
</body>

</html>