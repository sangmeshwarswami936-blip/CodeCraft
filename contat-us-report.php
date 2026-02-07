<?php
require_once('lib/functions.php');
$db= new class_function();
if(isset($_GET['delete_id']))
{
    $id = $_GET['delete_id'];
	
	$db->delete_register_record($id);
}
?>

<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Registration Report</title>
</head>

<body>
<h1 class="Heading">Registration Report</h1>
<center><table class="table" border="2" collspacing="1" cellpadding="20">
<thead>
	<th>Sr no</th>
	<th>Full name</th>
	<th>Mobile Number</th>
	<th>Email Id</th>
	<th>Date of birth</th>
	<th>Gender</th>
	<th>Password</th>
	<th>Date</th>
	<th>Time</th>
	<th>Edit</th>
	<th>Delete</th>
</thead>
<tbody></center>

<?php
$user_data = array();
$user_data = $db->get_register_data();

//print_r($user_data);

if(!empty($user_data))
{
	$counter=0;
	foreach($user_data as $reacord)
	{
		$id = $user_data[$counter]['id'];
		$full_name = $user_data[$counter]['full_name'];
		$mobile_number = $user_data[$counter]['mobile_number'];
		$email_id = $user_data[$counter]['email_id'];
		$dob = $user_data[$counter]['dob'];
		$gender = $user_data[$counter]['gender'];
		$password = $user_data[$counter]['password'];
		$date = $user_data[$counter]['date'];
		$time = $user_data[$counter]['time'];
		?>
		
		<tr>
		
		<td><?php echo $counter+1;?></td>
		<td><?php echo $full_name;?></td>
		<td><?php echo $mobile_number;?></td>
		<td><?php echo $email_id;?></td>
		<td><?php echo $dob;?></td>
		<td><?php echo $gender;?></td>
		<td><?php echo $password;?></td>
		<td><?php echo $date;?></td>
		<td><?php echo $time;?></td>
		<td><a href="edit-registration.php?edit_id=<?php echo $id;?>">Edit</td>
		<td><a href="registration-report.php?delete_id=<?php echo $id;?>">Delete</td>
		</tr>
		</tr>
		<?php
		
		$counter++;
	}
}

?>

</tbody>	
</body>
</html><?php
require_once('lib/functions.php');
$db= new class_function();
if(isset($_GET['delete_id']))
{
    $id = $_GET['delete_id'];
	
	$db->delete_register_record($id);
}
?>

<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Registration Report</title>
</head>

<body>
<h1 class="Heading">Registration Report</h1>
<center><table class="table" border="2" collspacing="1" cellpadding="20">
<thead>
	<th>Sr no</th>
	<th>Full name</th>
	<th>Mobile Number</th>
	<th>Email Id</th>
	<th>Date of birth</th>
	<th>Gender</th>
	<th>Password</th>
	<th>Date</th>
	<th>Time</th>
	<th>Edit</th>
	<th>Delete</th>
</thead>
<tbody></center>

<?php
$user_data = array();
$user_data = $db->get_register_data();

//print_r($user_data);

if(!empty($user_data))
{
	$counter=0;
	foreach($user_data as $reacord)
	{
		$id = $user_data[$counter]['id'];
		$full_name = $user_data[$counter]['full_name'];
		$mobile_number = $user_data[$counter]['mobile_number'];
		$email_id = $user_data[$counter]['email_id'];
		$dob = $user_data[$counter]['dob'];
		$gender = $user_data[$counter]['gender'];
		$password = $user_data[$counter]['password'];
		$date = $user_data[$counter]['date'];
		$time = $user_data[$counter]['time'];
		?>
		
		<tr>
		
		<td><?php echo $counter+1;?></td>
		<td><?php echo $full_name;?></td>
		<td><?php echo $mobile_number;?></td>
		<td><?php echo $email_id;?></td>
		<td><?php echo $dob;?></td>
		<td><?php echo $gender;?></td>
		<td><?php echo $password;?></td>
		<td><?php echo $date;?></td>
		<td><?php echo $time;?></td>
		<td><a href="edit-registration.php?edit_id=<?php echo $id;?>">Edit</td>
		<td><a href="registration-report.php?delete_id=<?php echo $id;?>">Delete</td>
		</tr>
		</tr>
		<?php
		
		$counter++;
	}
}

?>

</tbody>	
</body>
</html>