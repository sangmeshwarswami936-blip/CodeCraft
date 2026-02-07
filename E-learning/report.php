<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

	require_once('lib/functions.php');
	$db		=	new class_functions();
	
	$flag	=	0;
$current_login_id  = $_SESSION['login_mobile_no'];
if(!isset($_SESSION['login_mobile_no']))
{
    
}

	if(isset($_GET['delete_id']))
	{
		$delete_id	=	$_GET['delete_id'];
		
		if($db->delete_elearning_record($delete_id))
		{
			$flag	=	3;
		}
	}
	if(isset($_GET['excel_export']))
{

$developers_records=$users_data;
$filename="E-Learning-report".date('Ymd') . ".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
$show_column=false;
if(!empty($developers_records))
{
    foreach($developers_records as $record)
    {
        if (!$show_column) {
            // code...
            echo implode("\t", array_keys($record)) . "\n";
            $show_column = true;

        }
        echo implode("\t", array_values($record)) . "\n";
    }
}
exit;
}

?>


<html lang="en" dir="ltr">
  <head>
  	<title>Category - CodeCraft</title>
  	<style type="text/css">
  		.card-title
        {
            margin-left: 850px;
            font-size: 35px;
        }
        .custom-table{
            margin-left: 200px;
            margin-top: 30px;
        }
    .custom-table th,
    .custom-table td {
        transition: background-color 0.3s ease;
        
    }

    /* Hover effect for table cells */
    .custom-table th:hover,
    .custom-table td:hover 
    {
        background-color: #06A3DA; 
        color: white;
    }
    .custom-table th
    {
        color: white;	
        background-color: #06A3DA;

    }
    .custom-table td {
        border-color: white; /* Border color */
        padding: 8px; /* Padding for content */
        text-align: center; /* Center align content */

    }
  		.category_button {
  margin: 10px;
  padding: 15px 30px;
  text-align: center;
  text-transform: uppercase;
  transition: 0.8s;
  background-size: 200% auto;
  color: white;
  border-radius: 10px;
  display: block;
  border: 0px;
  font-weight: 700;
  box-shadow: 0px 0px 14px -7px #f09819;
background-image: linear-gradient(45deg, #FF512F 0%, #F09819 51%, #FF512F 100%);
  cursor: pointer;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
}

.category_button:hover {
  background-position: right center;
  /* change the direction of the change here */
  color: #fff;
  text-decoration: none;
}

.category_button:active {
  transform: scale(0.95);
}
table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        font-family: sans-serif;
    }

th, td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
     tr:nth-child(even) {
        background-color: #f2f2f2;

      font-style: Georgia;
      
    }

  
    tr {
        animation: fade-in 0.5s ease-in-out;

    }
    a{
        color: black;
    }
    a:hover
    {
        color: orange;
    }
  	</style>
  	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  </head>
 
 <body style="background: lightblue; color: black;">		
 	<br> 
<button class="category_button" role="button"><a href="index.php" style="color:white; font-weight: 900;">Add New Education Templates</a></button>
 	<!-- <button class="category_button" role="button"><a href="report.php?excel_export" style="color:white; font-weight: 900;">Export Report in Excel</a></button>-->
 	<br> 
 <div class="card-header d-flex justify-content-between flex-wrap">
                <div class="header-title">
                    <h3 class="card-title mb-0" style="margin:auto;">E-Learning Projects</h3>
                </div><br> 
				<a style="color:green;font-weight: 600; font-family:sans-serif; ">To Download The Project Press  Ctrl+S (PC) or ⌘ Cmd+S (Mac)</a><br>
				<br>

			    <div class="card-body" style="overflow:scroll;">
                <div class="table-responsive">
                    <table class="table table-bordered" border="1">
                        <thead style="background: #47476b; color: white;">
                            <tr>
								<th>Sr No</th>
								<th>Mobile Number</th>
                                <th>logo</th>
								<th>address</th>
								<th>email</th>
								<th>contact</th>
								<!--<th>heading</th>
								<th>head_para	</th>
								<th>about_head</th>
								<th>about_para</th>
								<th>sub_a</th>
								<th>sub_b</th>
								<th>sub_c</th>
								<th>sub_d</th>
								<th>sub_e</th>
								<th>sub_f</th>
								<th>sub_g</th>
								<th>sub_h</th>
								<th>stud_a</th>
								<th>cour_a</th>
								<th>stud_b</th>
								<th>cour_b</th>
								<th>stud_c</th>
								<th>cour_c</th>
								<th>stud_d</th>
								<th>cour_d</th>
								<th>stud_e</th>
								<th>cour_e</th>
								
								
								<th>stud_f</th>
								<th>cour_f</th>
								<th>team_a</th>
								<th>desi_a</th>
								<th>team_b</th>
								<th>desi_b</th>
								<th>team_c</th>
								<th>desi_c</th>
								<th>team_d</th>
								<th>desi_d</th>
								<th>testi_para_a</th>
								<th>user_a</th>
								<th>profession_a</th>
								<th>testi_para_b</th>
								<th>user_b</th>
								<th>profession_b</th>
								<th>blog_a</th>
								<th>date_a</th>
								<th>blog_b</th>
								<th>date_b</th>
								<th>blog_c</th>
								<th>date_c</th>-->
								<th>date</th>
								<th>time</th>
								<th>View Original Page</th>
								<th>View Edited Page</th>
								<th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
						
						
							<?php
								$data	=	array();
								$data	=	$db->get_all_elearning_details($current_login_id);
								$counter = 1;
								if(!empty($data))
								{
									foreach($data as $record)
									{	
										
										$res_id = $record[0];
										$logo   = $record[1];
										$address   = $record[2];
										$email   = $record[3];
										$contact   = $record[4];
										$heading   = $record[5];
										$head_para   = $record[6];
										$about_head   = $record[7];									
										$about_para   = $record[8];

										$sub_a   = $record[9];
										$sub_b   = $record[10];
										$sub_c   = $record[11];
										$sub_d   = $record[12];
										$sub_e   = $record[13];
										$sub_f   = $record[14];
										$sub_g   = $record[15];
										$sub_h   = $record[16];

										$stud_a   = $record[17];
										$cour_a   = $record[18];
										$stud_b   = $record[19];
										$cour_b   = $record[20];
										$stud_c   = $record[21];
										$cour_c   = $record[22];
										$stud_d   = $record[23];
										$cour_d   = $record[24];
										$stud_e   = $record[25];
										$cour_e   = $record[26];
										$stud_f   = $record[27];
										$cour_f   = $record[28];


										$team_a	=	$record[29];						
										$desi_a	=	$record[30];
										$team_b	=	$record[31];
										$desi_b	=	$record[32];
										$team_c	=	$record[33];
										$desi_c	=	$record[34];
										$team_d	=	$record[35];
										$desi_d	=	$record[36];

										$testi_para_a   = $record[37];
										$user_a   		= $record[38];
										$profession_a   = $record[39];
										$testi_para_b   = $record[40];
										$user_b   		= $record[41];
										$profession_b   = $record[42];
										$blog_a   = $record[43];
										$date_a   = $record[44];
										$blog_b   = $record[45];
										$date_b   = $record[46];
										$blog_c   = $record[47];
										$date_c   = $record[48];

										$date   = $record[49];
										$time   = $record[50];
										$current_login_id =$record[51];



										
							?>
                            <tr class="">
                                <td class=""><?php echo $counter++; ?></td>
                                
								<td class=""><?php echo $current_login_id; ?></td>
								<td class=""><?php echo $logo;?></td>
								<!--<td><a download="download_page" href="download_page.php?viewpage_id=<?php echo $res_id;; ?>" >Download Project</a> </td>-->
							
								<td class=""><?php echo $address;?></td>
								<td class=""><?php echo $email; ?></td>
								<td class=""><?php echo $contact; ?></td>
								<!--<td class=""><?php echo $heading; ?></td>
								<td class=""><?php echo $head_para; ?></td>
								<td class=""><?php echo $about_head; ?></td>
								<td class=""><?php echo $about_para; ?></td>

								
								<td class=""><?php echo $sub_a; ?></td>
								<td class=""><?php echo $sub_b; ?></td>
								<td class=""><?php echo $sub_c; ?></td>
								<td class=""><?php echo $sub_d; ?></td>
								<td class=""><?php echo $sub_e; ?></td>
								<td class=""><?php echo $sub_f; ?></td>
								<td class=""><?php echo $sub_g; ?></td>
								<td class=""><?php echo $sub_h; ?></td>

								<td class=""><?php echo $stud_a; ?></td>
								<td class=""><?php echo $cour_a; ?></td>
								<td class=""><?php echo $stud_b; ?></td>
								<td class=""><?php echo $cour_b; ?></td>
								<td class=""><?php echo $stud_c; ?></td>
								<td class=""><?php echo $cour_c; ?></td>
								<td class=""><?php echo $stud_d; ?></td>
								<td class=""><?php echo $cour_d; ?></td>
								<td class=""><?php echo $stud_e; ?></td>								
								<td class=""><?php echo $cour_e; ?></td>
								<td class=""><?php echo $stud_f; ?></td>
								<td class=""><?php echo $cour_f; ?></td>

								
								<td class=""><?php echo $team_a; ?></td>
								<td class=""><?php echo $desi_a; ?></td>
								<td class=""><?php echo $team_b; ?></td>
								<td class=""><?php echo $desi_b; ?></td>
								<td class=""><?php echo $team_c; ?></td>
								<td class=""><?php echo $desi_c; ?></td>
								<td class=""><?php echo $team_d; ?></td>
								<td class=""><?php echo $desi_d; ?></td>


								<td class=""><?php echo $testi_para_a; ?></td>
								<td class=""><?php echo $user_a; ?></td>
								<td class=""><?php echo $profession_a; ?></td>

								<td class=""><?php echo $testi_para_b; ?></td>
								<td class=""><?php echo $user_b; ?></td>
								<td class=""><?php echo $profession_b; ?></td>

								<td class=""><?php echo $blog_a; ?></td>
								<td class=""><?php echo $date_a; ?></td>
								<td class=""><?php echo $blog_b; ?></td>
								<td class=""><?php echo $date_b; ?></td>
								<td class=""><?php echo $blog_c; ?></td>
								<td class=""><?php echo $date_c; ?></td>-->
								<td class=""><?php echo $date; ?></td>
								
								<td class=""><?php echo $time; ?></td>
								<td class=""><a href="index.php">view Real page</a></td>
								
								<td class=""><a href="view_page.php?viewpage_id=<?php echo $res_id; ?>">view Edited page</a></td>

								
								
								 <td class="text-center">
                                    <a class="btn btn-sm btn-icon text-primary flex-end" data-bs-toggle="tooltip" title="Edit User" href="edit-elearning.php?edit_id=<?php echo $res_id; ?>">
                                            <span class="btn-inner">
                                                <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" >
                                                    <path d="M11.4925 2.78906H7.75349C4.67849 2.78906 2.75049 4.96606 2.75049 8.04806V16.3621C2.75049 19.4441 4.66949 21.6211 7.75349 21.6211H16.5775C19.6625 21.6211 21.5815 19.4441 21.5815 16.3621V12.3341" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.82812 10.921L16.3011 3.44799C17.2321 2.51799 18.7411 2.51799 19.6721 3.44799L20.8891 4.66499C21.8201 5.59599 21.8201 7.10599 20.8891 8.03599L13.3801 15.545C12.9731 15.952 12.4211 16.181 11.8451 16.181H8.09912L8.19312 12.401C8.20712 11.845 8.43412 11.315 8.82812 10.921Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M15.1655 4.60254L19.7315 9.16854" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </span>
                                        </a>
                                </td>
                                <td class="text-center">
                                    <a class="btn btn-sm btn-icon text-danger "  data-bs-toggle="tooltip" onclick="return confirm('Are You Sure To Delete?');" title="Delete Plot Project" href="<?php echo $_SERVER['PHP_SELF']."?delete_id=".$res_id; ?>">
                                            <span class="btn-inner">
                                                <svg class="icon-20" width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                    <path d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M20.708 6.23975H3.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M17.4406 6.23973C16.6556 6.23973 15.9796 5.68473 15.8256 4.91573L15.5826 3.69973C15.4326 3.13873 14.9246 2.75073 14.3456 2.75073H10.1126C9.53358 2.75073 9.02558 3.13873 8.87558 3.69973L8.63258 4.91573C8.47858 5.68473 7.80258 6.23973 7.01758 6.23973" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </span>
                                        </a>
                                </td>
                            </tr>
							
							<?php
									}
								}
								
							?>
						</tbody>
                    </table>
                  
                </div>
            </div>
	</div>
</div>
</div>
 
 </body>
</html>