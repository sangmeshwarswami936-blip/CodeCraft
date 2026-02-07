
<?php
//import functions
require_once('lib/functions.php');
$db= new class_function(); 


if(isset($_POST['submit_btn'])){
   $full_name = $_POST['full_name'];
   $mobile_number = $_POST['mobile_number'];
   $email_id = $_POST['email_id'];
   $dob = $_POST['dob'];
   $gender = $_POST['gender'];
   $password = $_POST['password'];
   $db->insert_users_account($full_name,$mobile_number,$email_id,$dob,$gender,$password);
	
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeCraft - Contact us</title>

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
    <center>
        <div>
            <h1>Registration</h1>
    </center>
    </div>
    <div class="container" style="margin-left: 150px; margin-top: 100px;">
        <div class="row">
            <div class="col-md-6">

            </div>
            <div class="col-md-6">
                <div class="contactform" style="margin: 70px; margin-left: 100px; margin-top: 80px;">
				<form action="registrS.php" method="POST" >
					<h2>Registration Form</h2>
					 <div class="inputbox">
                            <input type="text" name="full_name" required="required">
                            <span>Full Name</span>
                        </div><br>

					<div class="inputbox">
					  <input type="number"  name="mobile_number" required="required">
						<span>Enter mobile number</span>
					</div><br>
					
					<div class="inputbox">
					  
					  <input type="text" name="email_id"  required="required">
					  <span>Enter Email Id</span>
					</div><br>
					
					
					<div class="inputbox">
					  
					  <input type="date"  name="dob"  required="required">
					  <span>Enter Date Of Birth</span><br>
					</div><br>
				
				<div class="inputbox">
					<span>Select Gender</span><br>
						<input type="radio" name="gender" required="required" />Male
						<input type="radio" name="gender" required="required" />Female
					</div>  <br>

					<div class="inputbox">
					  <input type="password" name="password"  required="required">
					  <span>Enter password</span>
					</div>
					<br>
					
					<div class="inputbox">
                            <input type="submit" name="submit_btn" value="submit">
                        </div>
					</form>
                </div>
            </div>
        </div>
    </div>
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