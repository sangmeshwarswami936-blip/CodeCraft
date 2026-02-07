<?php

require_once('lib/functions.php');
$db= new class_function();

 

 $res_edit_id="";
 if(isset($_GET['edit_id']))
 {
	 $res_edit_id=$_GET['edit_id'];
	 $_SESSION['edit_id'] = $res_edit_id;
	 
 }
 else if(isset($_SESSION['edit_id']))
 {
	$res_edit_id = $_SESSION['edit_id']; 
 }
 

if(isset($_POST['email_id']))
{
   $email_id = $_POST['email_id'];
   $password = $_POST['password'];


   $db->update_login_account($email_id,$password,$res_edit_id);
	
}

 $user_data= array();
 /*$user_data = $db->get_login_data_from_id($res_edit_id);*/
 
 if(!empty($user_data))
 {
	    $id = $user_data['id'];
		$email_id = $user_data['email_id'];
		$password = $user_data['password'];
		$date = $user_data['date'];
		$time = $user_data['time'];
 }

 
?>
	

<html>
	<head>
       <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Login</title>

    <!--CSS-->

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


	
</head>
<body>
		<div class="col-md-6">
         <div class="contactform" style="margin: 70px; margin-left: 100px; margin-top: 80px;">
            <div class="col-md-6">
				
		<h1>Edit Login</h1>	
			<br>
			
		<div class="form-content">
			<form action="edit-login.php" method="POST">
				
					<div class="input-field">
					  <label for="exampleFormControlInput5" class="form-label">Enter Email Id</label>
					  <input type="text" class="form-control" name="email_id"  value="<?php echo $email_id ?>" placeholder="name@example.com" required>
					</div><br>

					<div class="input-field">
					  <label for="exampleFormControlInput6" class="form-label">Enter password</label>
					  <input type="text" class="form-control" name="password"  value="<?php echo $password ?>" id="exampleFormControlInput6" placeholder="Enter password" required>
					</div><br>
					
					<div class="inputbox">
                            <input type="submit" name="submit_btn" value="Update">
                        </div>
              </form>
			  </div>
			   </div>
			    </div>
		</div>
    
    
	</center>
	
	
<div class="d-flex mb-4 contact_details">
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

 </body>
</html>