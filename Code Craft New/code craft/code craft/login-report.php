<?php
require_once('lib/functions.php');
$db= new class_function();
if(isset($_GET['delete_id']))
{
    $id = $_GET['delete_id'];
	
	$db->delete_login_record($id);
}
?>

<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Login Report</title>
</head>

<body>
<h1 class="Heading">Login Report</h1>
<center><table class="table" border="2" collspacing="1" cellpadding="20">
<thead>
	<th>Sr no</th>
	<th>Email Id</th>
	<th>Password</th>
	<th>Date</th>
	<th>Time</th>
	<th>Edit</th>
	<th>Delete</th>
</thead>
<tbody></center>

<?php
$user_data = array();
$user_data = $db->get_login_data();

//print_r($user_data);

if(!empty($user_data))
{
	$counter=0;
	foreach($user_data as $reacord)
	{
		$id = $user_data[$counter]['id'];
		$email_id = $user_data[$counter]['email_id'];
		$password = $user_data[$counter]['password'];
		$date = $user_data[$counter]['date'];
		$time = $user_data[$counter]['time'];
		?>
		
		<tr>
		
		<td><?php echo $counter++;?></td>
		<td><?php echo $email_id;?></td>
		<td><?php echo $password;?></td>
		<td><?php echo $date;?></td>
		<td><?php echo $time;?></td>
		<td><a href="edit-login.php?edit_id=<?php echo $id;?>">Edit</td>
		<td><a href="login-report.php?delete_id=<?php echo $id;?>">Delete</td>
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