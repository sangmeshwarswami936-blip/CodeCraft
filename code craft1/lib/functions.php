<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

class class_function
{
    private $con;

    function __construct()
    {
        $this->con=new mysqli("localhost","root","","code_craft");
    }

    function insert_users_account($full_name,$mobile_number,$email_id,$dob,$gender,$password)
    {
		$date = date("Y-m-d");
		$time = date("H-i-s");
        if($stmt = $this->con->prepare("INSERT INTO `registration`(`full_name`, `mobile_number`, `email_id`, `dob`, `gender`, `password`, `date`, `time`) VALUES (?,?,?,?,?,?,?,?)"))
        {
            $stmt->bind_param("ssssssss",$full_name,$mobile_number,$email_id,$dob,$gender,$password,$date,$time);

            if($stmt->execute())
            {
                return true;
            }
            else
            {
                return false;
            }
        }
    }
	
	function delete_register_record($id)
	{
		if($stmt=$this->con->prepare("DELETE FROM `registration` WHERE`id`=?"))
		{
			$stmt->bind_param("i",$id);
		}
		if($stmt->execute())
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	
	function get_register_data()
	{
		if($stmt=$this->con->prepare("SELECT `id`, `full_name`, `mobile_number`, `email_id`, `dob`, `gender`, `password`, `date`, `time` FROM `registration`"))
		{
			$stmt->bind_result($id,$full_name,$mobile_number,$email_id,$dob,$gender,$password,$date,$time);
			if($stmt->execute())
			{
				$data = array();
				$counter = 0;
				
				while($stmt->fetch())
				{
				 $data[$counter]['id']  =   $id;
				 $data[$counter]['full_name']  =   $full_name;
				 $data[$counter]['mobile_number']  =   $mobile_number;
				 $data[$counter]['email_id']  =   $email_id;
				 $data[$counter]['dob']  =   $dob;
				 $data[$counter]['gender']  =   $gender;
				 $data[$counter]['password']  =   $password;
				 $data[$counter]['date']  =   $date;
				 $data[$counter]['time']  =   $time;
				 
				 $counter++;
					
				}
				if(!empty($data))
				{
					return $data;
					
				}
				else
				{
					return false;
				}
			}
		}
	}
	
	
	function update_register_account($full_name,$mobile_number,$email_id,$dob,$gender,$password,$res_edit_id)

	{
		$date = date("Y-m-d");
		$time = date("H-i-s");
		if($stmt=$this->con->prepare("UPDATE `registration` SET `full_name`=?,`mobile_number`=?,`email_id`=?,`dob`=?,`gender`=?,`password`=?,`date`=?,`time`=? WHERE  `id`=? "))
		{
			$stmt->bind_param("ssssssssi",$full_name,$mobile_number,$email_id,$dob,$gender,$password,$date,$time,$res_edit_id);
			if($stmt->execute())
			{
				return true;
			}
			else
			{
				return false;
			}
		}
	}
		
	function get_register_data_from_id($res_edit_id)
	{
		
		if($stmt=$this->con->prepare("SELECT `id`, `full_name`, `mobile_number`, `email_id`, `dob`, `gender`, `password`, `date`, `time` FROM `registration` WHERE `id`=?"))
		{
			$stmt->bind_param("i",$res_edit_id);
			
			$stmt->bind_result($id,$full_name,$mobile_number,$email_id,$dob,$gender,$password,$date,$time);
			if($stmt->execute())
			{
				$data = array();
				
				
				if($stmt->fetch())
				{
				 $data['id']  =   $id;
				 $data['full_name']  =   $full_name;
				 $data['mobile_number']  =   $mobile_number;
				 $data['email_id']  =   $email_id;
				 $data['dob']  =   $dob;
				 $data['gender']  =   $gender;
				 $data['password']  =   $password;
				 $data['date']  =   $date;
				 $data['time']  =   $time;
				 
		
					
				}
				if(!empty($data))
				{
					
					return $data;
					
				}
				else
				{
					return false;
				}
			}
		}
	}
	
	

/*function login_account($email_id,$password)
    {
		$date = date("Y-m-d");
		$time = date("H-i-s");
        if($stmt = $this->con->prepare("INSERT INTO `login`(`email_id`, `password`, `date`, `time`) VALUES (?,?,?,?)"))
        {
            $stmt->bind_param("ssss",$email_id,$password,$date,$time);

            if($stmt->execute())
            { 
                return true;
            }
            else
            {
                return false;
            }
        }
    }*/
 
 /*function delete_login_record($id)
	{
		if($stmt=$this->con->prepare("DELETE FROM `login` WHERE `id`=?"))
		{
			$stmt->bind_param("i",$id);
		}
		if($stmt->execute())
		{
			return true;
		}
		else
		{
			return false;
		}
	}*/
	
/*function get_login_data()
	{
		if($stmt=$this->con->prepare("SELECT `id`, `email_id`, `password`, `date`, `time` FROM `login`"))
		{
			$stmt->bind_result($id,$email_id,$password,$date,$time);
			if($stmt->execute())
			{
				$data = array();
				$counter = 0;
				
				while($stmt->fetch())
				{
				 $data[$counter]['id']  =   $id;
				 $data[$counter]['email_id']  =   $email_id;
				 $data[$counter]['password']  =   $password;
				 $data[$counter]['date']  =   $date;
				 $data[$counter]['time']  =   $time;
				 
				 $counter++;
					
				}
				if(!empty($data))
				{
					return $data;
					
				}
				else
				{
					return false;
				}
			}
		}
	}*/
	
	
	/*function update_login_account($email_id,$password,$res_edit_id)

	{
		$date = date("Y-m-d");
		$time = date("H-i-s");
		if($stmt=$this->con->prepare("UPDATE `login` SET `email_id`=?,`password`=?,`date`=?,`time`=? WHERE `id`=? "))
		{
			$stmt->bind_param("ssssi",$email_id,$password,$date,$time,$res_edit_id);
			if($stmt->execute())
			{
				return true;
			}
			else
			{
				return false;
			}
		}
	}*/
	
	/*function get_login_data_from_id($res_edit_id)
	{
		
		if($stmt=$this->con->prepare("SELECT `id`, `email_id`, `password`, `date`, `time` FROM `login` WHERE `id`=?"))
		{
			$stmt->bind_param("i",$res_edit_id);
			
			$stmt->bind_result($id,$email_id,$password,$date,$time);
			if($stmt->execute())
			{
				$data = array();
				
				
				if($stmt->fetch())
				{
				 $data['id']  =   $id;
				 $data['email_id']  =   $email_id;
				 $data['password']  =   $password;
				 $data['date']  =   $date;
				 $data['time']  =   $time;
				 
		
					
				}
				if(!empty($data))
				{
					
					return $data;
					
				}
				else
				{
					return false;
				}
			}
		}
	}*/
	
	function get_login_password($mobile_number)
	{
		if($stmt= $this->con->prepare("SELECT  `password` FROM `registration` WHERE `mobile_number`=?"))
		{
			$stmt->bind_param("s",$mobile_number);
			
			$stmt->bind_result($password);
			if($stmt->execute())
			{
				if($stmt->fetch())
				{
					return $password;
				}
				else
				{
					return false;
				}
			}
			
		}
		
	}
	
function check_user_existence($mobile_number)
{
    if ($stmt = $this->con->prepare("SELECT COUNT(*) FROM `registration` WHERE `mobile_number` = ?")) {
        $stmt->bind_param("s", $mobile_number);
        $stmt->execute();
        $stmt->bind_result($count);
        if ($stmt->fetch()) {
            $stmt->close();
            return $count > 0;
        } else {
            $stmt->close();
            return false;
        }
    } else {
        return false;
    }
}

function update_password($mobile_number, $new_password)
{
    if ($stmt = $this->con->prepare("UPDATE `registration` SET `password` = ? WHERE `mobile_number` = ?")) {
        $stmt->bind_param("ss", $new_password, $mobile_number);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            $stmt->close();
            return false; 
        }
    } else {
        return false; 
    }
}

function get_password_user_mail($mobile_no)
		 {
			 if($stmt_select = $this->con->prepare("SELECT `password` FROM `registration` WHERE `mobile_number`=? "))
			 {	
				echo 111;
				 $stmt_select->bind_param("s",$mobile_no);
			 
				 $stmt_select->bind_result($result_password);
			 
				 if($stmt_select->execute())
				 {
					 if($stmt_select->fetch())
					 {
						 return $result_password;
					 }
				 }
						 return false;
			 }
		 }

		 function change_password($mobile_no,$new_password)
			{ 
				$date = date("Y-m-d");
				$time = date("H:i:s A");
			
				if($stmt_select = $this->con->prepare("UPDATE `registration` SET `password`=? WHERE `mobile_number`=?"))
				{
					
					$stmt_select->bind_param("ss",$new_password,$mobile_no);				
				
					if($stmt_select->execute())
					{			
						
						return true;
					}
						return false;
				}
			}

	
}//End of Function
?>
