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
 

if(isset($_POST['mobile_number']))
{
   $full_name = $_POST['full_name'];
   $mobile_number = $_POST['mobile_number'];
   $email_id = $_POST['email_id'];
   $dob = $_POST['dob'];
   $gender = $_POST['gender'];
   $password = $_POST['password'];


   $db->update_register_account($full_name,$mobile_number,$email_id,$dob,$gender,$password,$res_edit_id);
	
}

 $user_data= array();
 $user_data = $db->get_register_data_from_id($res_edit_id);
 
 if(!empty($user_data))
 {
	    $id = $user_data['id'];
		$full_name = $user_data['full_name'];
		$mobile_number = $user_data['mobile_number'];
		$email_id = $user_data['email_id'];
		$dob = $user_data['dob'];
		$gender = $user_data['gender'];
		$password = $user_data['password'];
		$date = $user_data['date'];
		$time = $user_data['time'];
 }

 
?>
	

<html>
	<head>
       <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registration</title>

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
				
		<h1>Edit Registration</h1>	
			<br>
			
		<div class="form-content">
			<form action="edit-registration.php" method="POST">
				
				<div class="input-field">
				  <label class="form-label">Enter Full name</label>
				  <input type="text" class="form-control" name="full_name" value="<?php echo $full_name ?>" placeholder="Enter full name" required>
				</div><br>

					<div class="input-field">
					  <label for="exampleFormControlInput2" class="form-label">Enter mobile number</label>
					  <input type="number" class="form-control" name="mobile_number"  value="<?php echo $mobile_number ?>" placeholder="Enter mobile number" required>
					</div><br>
					
					<div class="input-field">
					  <label for="exampleFormControlInput5" class="form-label">Enter Email Id</label>
					  <input type="text" class="form-control" name="email_id"  value="<?php echo $email_id ?>" placeholder="name@example.com" required>
					</div><br>
					
					
					<div class="input-field">
					  <label for="exampleFormControlInput3" class="form-label">Date Of Birt</label>
					  <input type="date" class="form-control" name="dob"  value="<?php echo $dob ?>" placeholder="Enter DOB" required>
					</div>
				<br>
				
				<div class="input-field">
						<label for="exampleFormControlInput8" class="form-label" >Select Gender</label>
						<input type="radio" name="gender"  required value="Male" <?php if($gender=="Male"){ ?>checked <?php } ?> />Male
						<input type="radio" name="gender" required value="Female"<?php if($gender=="Female"){?>checked <?php }?>/>Female
					
					</div> <br>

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
	
 </body>
</html>