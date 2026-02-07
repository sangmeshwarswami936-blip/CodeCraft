<?php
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
		
		if($db->delete_restorant_record($delete_id))
		{
			$flag	=	3;
		}
	}


if(isset($_GET['excel_export']))
{

$developers_records=$users_data;
$filename="restorant-report".date('Ymd') . ".xls";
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
<!--<button class="category_button" style="font-size: 15px;"  role="button"><i class="fa-solid fa-arrow-left"></i><a href="code-craft/category.php" style="color:white; font-weight: 900;">  Home</a></button>-->
 <br>	 
<button class="category_button" role="button"><a href="index.php" style="color:white; font-weight: 900;">Add New Restorant Templates</a></button>

 <div class="card-header d-flex justify-content-between flex-wrap">
                
 <div class="card-header d-flex justify-content-between flex-wrap">
                <br>	<div class="header-title">
                    <h2 class="card-title mb-0" style="margin:auto;">Restoran Projects</h2>
              <br>	  </div>
				<a style="color:green;font-weight: 600; font-family:sans-serif; ">To Download The Project Press  Ctrl+S (PC) or ⌘ Cmd+S (Mac)</a><br>
				<br>
			    <div class="card-body" style="overflow:scroll;">
                <div class="table-responsive">
                    <table class="table table-bordered" border="1">
                        <thead style="background: #47476b; color: white;">
                            <tr>
								<th>Sr No</th>
								<th>Mobile Number</th>
                                <th>box_a</th>
								<th>box_b</th>
								<!--<th>master_chefs_a</th>
								<th>master_chefs_b</th>
								<th>quality_food_a</th>
								<th>quality_food_b</th>
								<th>online_order_a</th>
								<th>online_order_b</th>
								<th>service_a</th>
								<th>service_b </th>
								<th>about_us_a</th>
								<th>about_us_b</th>
								<th>about_us_c</th>
								<th>about_us_d</th>
								<th>breakfast_box_a</th>
								<th>breakfast_box_b</th>
								<th>breakfast_box_c</th>
								<th>breakfast_box_d</th>
								<th>breakfast_box_e</th>
								<th>breakfast_box_f</th>
								<th>breakfast_box_g</th>
								<th>breakfast_box_h</th>
								<th>breakfast_box_i</th>
								<th>breakfast_box_j</th>
								<th>breakfast_box_k</th>
								<th>breakfast_box_l</th>
								<th>breakfast_box_m</th>
								<th>breakfast_box_n</th>
								<th>breakfast_box_o</th>
								<th>breakfast_box_p</th>
								<th>breakfast_box_q</th>
								<th>breakfast_box_r</th>
								<th>breakfast_box_s</th>
								<th>breakfast_box_t</th>
								<th>breakfast_box_u</th>
								<th>breakfast_box_v</th>
								<th>breakfast_box_w</th>
								<th>breakfast_box_x</th>
								<th>launch_box_a</th>
								<th>launch_box_b</th>
								<th>launch_box_c</th>
								<th>launch_box_d</th>
								<th>launch_box_e</th>
								<th>launch_box_f</th>
								<th>launch_box_g</th>
								<th>launch_box_h</th>
								<th>launch_box_i</th>
								<th>launch_box_j</th>
								<th>launch_box_k</th>
								<th>launch_box_l</th>
								<th>launch_box_m</th>
								<th>launch_box_n</th>
								<th>launch_box_o</th>
								<th>launch_box_p</th>
								<th>launch_box_q</th>
								<th>launch_box_r</th>
								<th>launch_box_u</th>
								<th>launch_box_v</th>
								<th>launch_box_w</th>
								<th>dinner_a</th>
								<th>dinner_b</th>
								<th>dinner_c</th>
								<th>dinner_d</th>
								<th>dinner_d</th>
								<th>dinner_f</th>
								<th>dinner_g</th>
								<th>dinner_h</th>
								<th>dinner_i</th>
								<th>dinner_j</th>
								<th>dinner_k</th>
								<th>dinner_l</th>
								<th>dinner_m</th>
								<th>dinner_n</th>
								<th>dinner_o</th>
								<th>dinner_p</th>
								<th>dinner_q</th>
								<th>dinner_r</th>
								<th>dinner_u</th>
								<th>dinner_v</th>
								<th>dinner_w</th>
								<th>dinner_x</th>
								<th>cu_name</th>
								<th>cu_email</th>
								<th>cu_date</th>
								<th>cu_people</th>
								<th>special_request</th>
								<th>team_one_a</th>
								<th>team_one_b</th>
								<th>team_two_a</th>
								<th>team_two_b</th>
								<th>team_three_a</th>
								<th>team_three_b</th>
								<th>teteam_four_a</th>
								<th>teteam_four_b</th>
								\								<th>testimonial_one_b</th>
								<th>testimonial_one_c</th>
								<th>testimonial_one_d</th>
								<th>testimonial_two_b</th>
								<th>testimonial_two_c</th>
								<th>testimonial_two_d</th>
								<th>testimonial_three_b</th>
								<th>testimonial_three_c</th>
								<th>testimonial_three_d</th>
								
								<th>testimonial_four_b</th>
								<th>testimonial_four_c</th>
								<th>testimonial_four_d</th>
								<th>contact_a</th>
								<th>contact_b</th>
								<th>contact_c</th>
								<th>opening_a</th>
								<th>opening_b</th>-->
								<th>date</th>
								<th>time</th>
								<th>View Real Page</th>
								<th>View Edited Page</th>
								                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
						
						
							<?php
								$data	=	array();
								$data	=	$db->get_all_restoran_project($current_login_id);
								$counter = 1;
								if(!empty($data))
								{
									foreach($data as $record)
									{	
										
										$res_id=$record[0];
																
										$box_a=$record[1];
																
										$box_b=$record[2];
																
								        		
                                        $master_chefs_a=$record[3];
										
                                        $master_chefs_b=$record[4];
                                        
                                        $quality_food_a=$record[5];
                                        
                                        
                                        $quality_food_b=$record[6];
                                        
                                        $online_order_a=$record[7];
                                        
                                        $online_order_b=$record[8];
                                        
                                        $service_a=$record[9];
                                        					
                                        $service_b=$record[10];
                                        					
                                        $about_us_a=$record[11];
                                        				
                                        $about_us_b=$record[12];
                                        				
                                        $about_us_c=$record[13];
                                        				
                                        $about_us_d=$record[14];	
                                      //$breakfast_box_a=$record[15];
                                        $breakfast_box_b=$record[16];
                                        $breakfast_box_c=$record[17];
                                        //$breakfast_box_d=$record[18];
                                        $breakfast_box_e=$record[19];
                                        $breakfast_box_f=$record[20];
                                       // $breakfast_box_g=$record[21];
                                        $breakfast_box_h=$record[22];
                                        $breakfast_box_i=$record[23];
                                      //  $breakfast_box_j=$record[24];
                                        $breakfast_box_l=$record[25];
                                        $breakfast_box_k=$record[26];
                                      //  $breakfast_box_m=$record[27];
                                       
                                     // $launch_box_a=$record[39];
                                        		
                                      
										$cu_name=$record[83];
                                        					      
                                        $cu_email=$record[84];
                                        					     
								        $cu_date=$record[85];
								        					      
								        $cu_people=$record[86];
								        					    
								        $special_request=$record[87];
								        			
								        $team_one_a=$record[88];
								        					   
								        $team_one_b=$record[89];
								        					   
								        //$team_one_c=$record[90];
								        					   
								        $team_two_a=$record[91];
								        					   
								        $team_two_b=$record[92];
								        					   
								       // $team_two_c=$record[93];
								        					   
								        $team_three_a=$record[94];
								        					 
								        $team_three_b=$record[95];
								        					 
								       // $team_three_c=$record[96];
								        					 
								        $teteam_four_a=$record[97];
								        					
								        $teteam_four_b=$record[98];
								        					
										//$teteam_four_c=$record[99];
										
								        //$testimonial_one_a=$record[100];
								        	
								        $testimonial_one_b=$record[101];
								        	
								        $testimonial_one_c=$record[102];
								        	
								        $testimonial_one_d=$record[103];
								        	
								        //$testimonial_two_a=$record[104];
								        	
								        $testimonial_two_b=$record[105];
								        	
								        $testimonial_two_c=$record[106];
								        	
								        $testimonial_two_d=$record[107];
								        	
								        //$testimonial_three_a=$record[108];
								      
								        $contact_a=$record[116];
								        						   
								        
								        $contact_b=$record[117];
								        						   
								        $contact_c=$record[118];
								        						   
								        $opening_a=$record[119];
								        						   
								        $opening_b=$record[120];
								       
								        					
								        		
								        $date=$record[121];
								        						        
								        $time=$record[122];	

										$current_login_id=$record[124];										
										
							?>
                            <tr class="">
                                <td class=""><?php echo $counter++; ?></td>

								<td class=""><?php echo $current_login_id; ?></td>
								<td class=""><?php echo $box_a;?></td>
                        <!--<td class=""><a href="view.php?viewpage_id=<?php echo $res_id; ?>">Download Project</a></td>-->

								<!--<td class=""><?php echo $master_chefs_a; ?></td>
								<td class=""><?php echo $master_chefs_b; ?></td>
								<td class=""><?php echo $quality_food_a; ?></td>
								<td class=""><?php echo $quality_food_b; ?></td>
								<td class=""><?php echo $online_order_a; ?></td>
								<td class=""><?php echo $online_order_b; ?></td>
								<td class=""><?php echo $service_a; ?></td>
								<td class=""><?php echo $service_b; ?></td>
								<td class=""><?php echo $about_us_a; ?></td>
								<td class=""><?php echo $about_us_b; ?></td>
								<td class=""><?php echo $about_us_c; ?></td>
								<td class=""><?php echo $about_us_d; ?></td>
								
								<td class=""><?php echo $breakfast_box_a; ?></td>
								<td class=""><?php echo $breakfast_box_b; ?></td>
								<td class=""><?php echo $breakfast_box_c; ?></td>
								<td class=""><?php echo $breakfast_box_d; ?></td>
								<td class=""><?php echo $breakfast_box_e; ?></td>
								<td class=""><?php echo $breakfast_box_f; ?></td>
								<td class=""><?php echo $breakfast_box_g; ?></td>
								<td class=""><?php echo $breakfast_box_h; ?></td>
								<td class=""><?php echo $breakfast_box_i; ?></td>
								<td class=""><?php echo $breakfast_box_j; ?></td>
								<td class=""><?php echo $breakfast_box_l; ?></td>
								<td class=""><?php echo $breakfast_box_k; ?></td>
								<td class=""><?php echo $breakfast_box_m; ?></td>
								<td class=""><?php echo $breakfast_box_n; ?></td>
								<td class=""><?php echo $breakfast_box_p; ?></td>
								<td class=""><?php echo $breakfast_box_o; ?></td>
								<td class=""><?php echo $breakfast_box_q; ?></td>								
								<td class=""><?php echo $breakfast_box_r; ?></td>
								<td class=""><?php echo $breakfast_box_s; ?></td>
								<td class=""><?php echo $breakfast_box_t; ?></td>
								<td class=""><?php echo $breakfast_box_u; ?></td>
								<td class=""><?php echo $breakfast_box_v; ?></td>
								<td class=""><?php echo $breakfast_box_w; ?></td>
								<td class=""><?php echo $breakfast_box_x; ?></td>
								
								<td class=""><?php echo $launch_box_a; ?></td>
								<td class=""><?php echo $launch_box_b; ?></td>
								<td class=""><?php echo $launch_box_c; ?></td>
								<td class=""><?php echo $launch_box_d; ?></td>
								<td class=""><?php echo $launch_box_e; ?></td>
								<td class=""><?php echo $launch_box_f; ?></td>
								<td class=""><?php echo $launch_box_g; ?></td>
								<td class=""><?php echo $launch_box_h; ?></td>
								<td class=""><?php echo $launch_box_i; ?></td>
								<td class=""><?php echo $launch_box_j; ?></td>
								<td class=""><?php echo $launch_box_k; ?></td>
								<td class=""><?php echo $launch_box_l; ?></td>
								<td class=""><?php echo $launch_box_m; ?></td>
								<td class=""><?php echo $launch_box_n; ?></td>
								<td class=""><?php echo $launch_box_o; ?></td>
								<td class=""><?php echo $launch_box_p; ?></td>
								<td class=""><?php echo $launch_box_q; ?></td>
								<td class=""><?php echo $launch_box_r; ?></td>								
								<td class=""><?php echo $launch_box_u; ?></td>
								<td class=""><?php echo $launch_box_v; ?></td>
								<td class=""><?php echo $launch_box_w; ?></td>
								
								<td class=""><?php echo $dinner_a; ?></td>
								<td class=""><?php echo $dinner_b; ?></td>
								<td class=""><?php echo $dinner_c; ?></td>
								<td class=""><?php echo $dinner_d; ?></td>
								<td class=""><?php echo $dinner_e; ?></td>
								<td class=""><?php echo $dinner_f; ?></td>
								<td class=""><?php echo $dinner_g; ?></td>
								<td class=""><?php echo $dinner_h; ?></td>
								<td class=""><?php echo $dinner_i; ?></td>
								<td class=""><?php echo $dinner_j; ?></td>
								<td class=""><?php echo $dinner_k; ?></td>
								<td class=""><?php echo $dinner_l; ?></td>
								<td class=""><?php echo $dinner_m; ?></td>
								<td class=""><?php echo $dinner_n; ?></td>
								<td class=""><?php echo $dinner_o; ?></td>
								<td class=""><?php echo $dinner_p; ?></td>
								<td class=""><?php echo $dinner_q; ?></td>
								<td class=""><?php echo $dinner_r; ?></td>
								<td class=""><?php echo $dinner_u; ?></td>
								<td class=""><?php echo $dinner_v; ?></td>
								<td class=""><?php echo $dinner_w; ?></td>
								<td class=""><?php echo $dinner_x; ?></td>
								<td class=""><?php echo $cu_name; ?></td>
								<td class=""><?php echo $cu_email; ?></td>
								<td class=""><?php echo $cu_date; ?></td>
								<td class=""><?php echo $cu_people; ?></td>
								<td class=""><?php echo $special_request; ?></td>
								<td class=""><?php echo $team_one_a; ?></td>

								<td class=""><?php echo $team_one_b; ?></td>
								
								<td class=""><?php echo $team_two_a; ?></td>
								<td class=""><?php echo $team_two_b; ?></td>
								
								<td class=""><?php echo $team_three_a; ?></td>
								<td class=""><?php echo $team_three_b; ?></td>
								
								<td class=""><?php echo $teteam_four_a; ?></td>
								<td class=""><?php echo $teteam_four_b; ?></td>
								
								<td class=""><?php echo $testimonial_one_b; ?></td>
								<td class=""><?php echo $testimonial_one_c; ?></td>
								<td class=""><?php echo $testimonial_one_d; ?></td>
								
								<td class=""><?php echo $testimonial_two_b; ?></td>
								<td class=""><?php echo $testimonial_two_c; ?></td>
								<td class=""><?php echo $testimonial_two_d; ?></td>
								
								
								<td class=""><?php echo $testimonial_three_b; ?></td>
								<td class=""><?php echo $testimonial_three_c; ?></td>
								<td class=""><?php echo $testimonial_three_d; ?></td>

								<td class=""><?php echo $testimonial_four_b; ?></td>
								<td class=""><?php echo $testimonial_four_c; ?></td>
								<td class=""><?php echo $testimonial_four_d; ?></td>								
								
								<td class=""><?php echo $contact_a; ?></td>
								<td class=""><?php echo $contact_b; ?></td>
								<td class=""><?php echo $contact_c; ?></td>
								<td class=""><?php echo $opening_a; ?></td>
								<td class=""><?php echo $opening_b; ?></td>-->
								<td></td>
								
								<td class=""><?php echo $date; ?></td>
								
								<td class=""><?php echo $time; ?></td>
								<!--<td class=""><?php echo $team_one_c; ?></td>-->
								
								<!--<td class=""><?php echo $team_two_c; ?></td>-->
								
								<!--<td class=""><?php echo $team_three_c; ?></td>-->
								
								<!--<td class=""><?php echo $teteam_four_c; ?></td>
								<td class=""><?php echo $testimonial_one_a; ?></td>-->
								
								<!--<td class=""><?php echo $testimonial_two_a; ?></td>-->
								
								<!--<td class=""><?php echo $testimonial_three_a; ?></td>-->
								
								<!--<td class=""><?php echo $testimonial_four_a; ?></td>-->

                  
                        <td class=""><a href="index.php">View Page</a></td>

                  
                        <td class=""><a href="view.php?viewpage_id=<?php echo $res_id; ?>">View Page</a></td>

                        		
                                <td class="text-center">
                                    <a class="btn btn-sm btn-icon text-primary flex-end" data-bs-toggle="tooltip" title="Edit booking" href="edit-restorant.php?edit_id=<?php echo $res_id; ?>">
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