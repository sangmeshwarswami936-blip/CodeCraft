
<?php
//import functions
require_once('lib/functions.php');
$db= new class_function(); 


if(isset($_POST['submit_btn']))
{
   $full_name = $_POST['full_name'];
   $mobile_number = $_POST['mobile_number'];
   $email_id = $_POST['email_id'];
   $dob = $_POST['dob'];
   $gender = $_POST['gender'];
   $password = $_POST['password'];
   $var_captcha=$_POST['system_captcha'];
   $var_user_captcha=$_POST['user_captcha'];
   if($var_captcha==$var_user_captcha)
   {
    
  



   if($db->insert_users_account($full_name,$mobile_number,$email_id,$dob,$gender,$password))

   {

    // $whatspp_message="\n 
    //     "Dream Technology "
    //     Dear $full_name,
    //     Thank you For Your Time\n
    //     \n Note:Automatic Software Message",
    //     "\n";



    //        // $forwarURL='https://sms.bulksmsind.in/sendSMS?'.http_build_query(array(

    //        //  'username' => 'abc',
    //        //  'sendername' => 'Dream Tech',
    //        //  'smstype' => 'TRANS',
    //        //  'numbers' => $contact_no,
    //        //  'message' => $user_message,
    //        //  'apikey' => "1b4a8d6a-5760-40c7-b7eb-e31119e19cad",

    //        //  ));
    echo '<script>alert("Successfully submited");</script>';
 }
 else
 {

echo '<script>alert("Invalid Captcha Code... Refill Details");</script>';
 }
}
	
}
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <!--CSS-->  

    <link rel="stylesheet" href="css/mdb.dark.min.css">
    <link rel="stylesheet" href="css/mdb.rtl.min.css">
    <link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
<style type="text/css">
               h1,
        h2,
        h3,
        h4,
        h5,
        h6 {}
        a,
        a:hover,
        a:focus,
        a:active {
            text-decoration: none;
            outline: none;
        }
        
        a,
        a:active,
        a:focus {
            color: #6f6f6f;
            text-decoration: none;
            transition-timing-function: ease-in-out;
            -ms-transition-timing-function: ease-in-out;
            -moz-transition-timing-function: ease-in-out;
            -webkit-transition-timing-function: ease-in-out;
            -o-transition-timing-function: ease-in-out;
            transition-duration: .2s;
            -ms-transition-duration: .2s;
            -moz-transition-duration: .2s;
            -webkit-transition-duration: .2s;
            -o-transition-duration: .2s;
        }
        
        ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        img {
    max-width: 100%;
    height: auto;
}
        section {
            padding: 60px 0;
           /* min-height: 100vh;*/
        }

.sec-title{
  position:relative;
  z-index: 1;
  margin-bottom:60px;
}

.sec-title .title{
  position: relative;
  display: block;
  font-size: 18px;
  line-height: 24px;
  color: #00aeef;
  font-weight: 500;
  margin-bottom: 15px;
}

.sec-title h2{
  position: relative;
  display: block;
  font-size:40px;
  line-height: 1.28em;
  color: #222222;
  font-weight: 600;
  padding-bottom:18px;
}

.sec-title h2:before{
  position:absolute;
  content:'';
  left:0px;
  bottom:0px;
  width:50px;
  height:3px;
  background-color:#d1d2d6;
}

.sec-title .text{
  position: relative;
  font-size: 16px;
  line-height: 26px;
  color: #848484;
  font-weight: 400;
  margin-top: 35px;
}

.sec-title.light h2{
  color: #ffffff;
}

.sec-title.text-center h2:before{
  left:50%;
  margin-left: -25px;
}

.list-style-one{
  position:relative;
}

.list-style-one li{
  position:relative;
  font-size:16px;
  line-height:26px;
  color: #222222;
  font-weight:400;
  padding-left:35px;
  margin-bottom: 12px;
}

.list-style-one li:before {
    content: "\f058";
    position: absolute;
    left: 0;
    top: 0px;
    display: block;
    font-size: 18px;
    padding: 0px;
    color: #ff2222;
    font-weight: 600;
    -moz-font-smoothing: grayscale;
    -webkit-font-smoothing: antialiased;
    font-style: normal;
    font-variant: normal;
    text-rendering: auto;
    line-height: 1.6;
    font-family: "Font Awesome 5 Free";
}

.list-style-one li a:hover{
  color: #44bce2;
}

.btn-style-one{
  position: relative;
  display: inline-block;
  font-size: 17px;
  line-height: 30px;
  color: #ffffff;
  padding: 10px 30px;
  font-weight: 600;
  overflow: hidden;
  letter-spacing: 0.02em;
  background-color: #00aeef;
}

.btn-style-one:hover{
  background-color: #0794c9;
  color: #ffffff;
}
.about-section{
  position: relative;
  padding: 120px 0 70px;
}

.about-section .sec-title{
  margin-bottom: 45px;
}

.about-section .content-column{
  position: relative;
  margin-bottom: 50px;
}

.about-section .content-column .inner-column{
  position: relative;
  padding-left: 30px;
}

.about-section .text{
  margin-bottom: 20px;
  font-size: 16px;
  line-height: 26px;
  color: #848484;
  font-weight: 400;
}

.about-section .list-style-one{
  margin-bottom: 45px;
}

.about-section .btn-box{
  position: relative;
}

.about-section .btn-box a{
  padding: 15px 50px;
}

.about-section .image-column{
  position: relative;
}

.about-section .image-column .text-layer{
    position: absolute;
    right: -110px;
    top: 50%;
    font-size: 325px;
    line-height: 1em;
    color: #ffffff;
    margin-top: -175px;
    font-weight: 500;
}

.about-section .image-column .inner-column{
  position: relative;
  padding-left: 80px;
  padding-bottom: 0px;
}
.about-section .image-column .inner-column .author-desc{
    position: absolute;
    bottom: 16px;
    z-index: 1;
    background: orange;
    padding: 10px 15px;
    left: 96px;
    width: calc(100% - 152px);
    border-radius: 50px;
}
.about-section .image-column .inner-column .author-desc h2{
    font-size: 21px;
    letter-spacing: 1px;
    text-align: center;
    color: #fff;
  margin: 0;
}
.about-section .image-column .inner-column .author-desc span{
    font-size: 16px;
    letter-spacing: 6px;
    text-align: center;
    color: #fff;
  display: block;
  font-weight: 400;
}
.about-section .image-column .inner-column:before{
    content: '';
    position: absolute;
    width: calc(50% + 80px);
    height: calc(100% + 160px);
    top: -80px;
    left: -3px;
    background: transparent;
    z-index: 0;
    border: 44px solid #00aeef;
}

.about-section .image-column .image-1{
  position: relative;
}
.about-section .image-column .image-2{
  position: absolute;
  left: 0;
  bottom: 0;
}

.about-section .image-column .image-2 img,
.about-section .image-column .image-1 img{
  box-shadow: 0 30px 50px rgba(8,13,62,.15);
      border-radius: 46px;
}

.about-section .image-column .video-link{
  position: absolute;
  left: 70px;
  top: 170px;
}

.about-section .image-column .video-link .link{
  position: relative;
  display: block;
  font-size: 22px;
  color: #191e34;
  font-weight: 400;
  text-align: center;
  height: 100px;
  width: 100px;
  line-height: 100px;
  background-color: #ffffff;
  border-radius: 50%;
  box-shadow: 0 30px 50px rgba(8,13,62,.15);
  -webkit-transition: all 300ms ease;
  -moz-transition: all 300ms ease;
  -ms-transition: all 300ms ease;
  -o-transition: all 300ms ease;
  transition: all 300ms ease;
}

.about-section .image-column .video-link .link:hover{
  background-color: #191e34;
  color: #f
    </style>

</head>

<body style="background: url(img/5.jpg)";>  
 <!-- Navbar -->
  <?php
   require_once('index-navbar.php'); 
   ?> 
<<!-- div class="back">
         <i style="color: white;" class="fa-solid fa-circle-left"></i>
        <a style="color: white;" href="index.php">Back To Home</a>
       
    </div>

 -->

<br>
<br>


<br>

	 <div class="col-md-6" style="margin:auto">
	 
   <div class="contactform" style="margin: 70px; margin-left: 100px; margin-top: 40px;">
   <h1>Registration</h1>	
   <br>
                <div class="form-content">
				<form action="registration.php" method="POST">
				
				<div class="input-field">
				  <label class="form-label">Enter Full name</label>
				  <input type="text" class="form-control" name="full_name" placeholder="Enter full name" required>
				</div><br>

					<div class="input-field">
					  <label for="exampleFormControlInput2" class="form-label">Enter mobile number</label>
					  <input type="number" class="form-control" name="mobile_number"  placeholder="Enter mobile number" required>
					</div><br>
					
					<div class="input-field">
					  <label for="exampleFormControlInput5" class="form-label">Enter Email Id</label>
					  <input type="text" class="form-control" name="email_id" placeholder="name@example.com" required>
					</div><br>
					
					
					<div class="input-field">
					  <label for="exampleFormControlInput3" class="form-label">Date Of Birt</label>
					  <input type="date" class="form-control" name="dob" placeholder="Enter DOB" required>
					</div>
				<br>
				
				<div class="input-field">
						<label for="exampleFormControlInput8" class="form-label" >Select Gender</label>
						<input type="radio" name="gender" required="required" />Male
						<input type="radio" name="gender" required="required" />Female
					
					</div> <br>

					<div class="input-field">
					  <label for="exampleFormControlInput6" class="form-label">Enter password</label>
					  <input type="text" class="form-control" name="password" id="exampleFormControlInput6" placeholder="Enter password" required>
					</div>




                   
    
      <br>

      <?php 
$random = rand(50000,99000);
      ?>
      <div class="input_field captch_box">
        <input type="text" value="<?php echo $random; ?>" name="system_captcha"  readonly />
        <button class="refresh_button">
          <i class="fa-solid fa-rotate-right"></i>
        </button>
      </div>
      <br>
      <div class="input_field captch_input">
        <input type="text" class="form-control" name="user_captcha" placeholder="Enter captcha" />
      </div>
      





					<div class="inputbox" >
                            <input  class="nav-link active" type="submit" name="submit_btn" value="Submit">
          </div>
          <div class="bottom-link">
                    Already Have An Account!
                     
                    <a href="login.php" id="signup-link">Login</a>
                </div>  
						
                </div>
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
    </div>-->

</body>

</html>