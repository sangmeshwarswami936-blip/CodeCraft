<?php
   require_once('lib/functions.php');
   $db      =  new class_functions();
   $flag =  0;
$current_login_id  = $_SESSION['login_mobile_no'];
 if(!isset($_SESSION['login_mobile_no']))
{
   
}

   
   if(isset($_GET['delete_id']))
   {
      $delete_id  =  $_GET['delete_id'];
      
      if($db->delete_customer_details($delete_id))
      {
         $flag =  3;
      }
   }
?>


<!DOCTYPE html>
<html lang="en">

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
   
     

 <button class="category_button" role="button"><a href="index.php" style="color:white; font-weight: 900;">Add New Fitness Templates</a></button>
    <br>  
 <div class="card-header d-flex justify-content-between flex-wrap">
              <br>  <div class="header-title">
                    <h2 class="card-title mb-0" style="margin:auto;">Health And Fitness Projects</h2>
               <br>  </div>
               <a style="color:green;font-weight: 600; font-family:sans-serif; ">To Download The Project Press  Ctrl+S (PC) or ⌘ Cmd+S (Mac)</a><br>
                <br>    
                <div class="card-body" style="overflow:scroll;">
                <div class="table-responsive">
                    <table class="table table-bordered" border="1">
        <thead style="background: #47476b; color: white;">
            <tr>
                <th class="text-center">Sr No</th>
                <th class="text-center">Mobile Number</th>
                <th class="text-center">Main heading</th>
                      <!--  <th>Main Para</th>
                        <th>title_a</th>
                        <th>para_a</th>
                        <th>title_b</th>
                        <th>para_b</th>
                        <th>title_c</th>
                        <th>para_c</th>
                        <th>about_title</th>
                        <th>about_heading</th>
                        <th>about_para</th>
                        <th>testimonial_name_a</th>
                        <th>testimonial_title_a</th>
                        <th>testimonial_para_a</th>
                         <th>testimonial_name_b</th>
                        <th>testimonial_title_b</th>
                        <th>testimonial_para_b</th>
                         <th>testimonial_name_c</th>
                        <th>testimonial_title_c</th>
                        <th>testimonial_para_c</th>
                        <th>our_courses</th>
                        <th>our_course_title_a</th>
                        <th>our_course_para_a</th>
                        <th>our_course_title_b</th>
                        <th>our_course_para_b</th>
                        <th>our_course_title_c</th>
                        <th>our_course_para_c</th>
                        <th>our_course_title_d</th>
                        <th>our_course_para_d</th>
                        <th>our_course_title_e</th>
                        <th>our_course_para_e</th>
                        <th>our_course_title_f</th>
                        <th>our_course_para_f</th>
                         <th>blog_heading</th>
                        <th>blog_title_a</th>
                        <th>blog_post_a</th>
                        <th>blog_title_b</th>
                        <th>blog_post_b</th>
                        <th>blog_title_c</th>
                        <th>blog_post_c</th>-->


                <th class="text-center">Date</th>
                <th class="text-center">Time</th>
                <th class="text-center">View Real Page</th>
                <th class="text-center">View Edited Page</th>
                <th class="text-center">Edit</th>
                <th class="text-center">Delete</th>
            </tr>
        </thead>
                        <tbody>
                     <?php
                        $groups_data   =  array();
                        $groups_data   =  $db->get_all_customer_details($current_login_id);
                        $counter = 1;
                        if(!empty($groups_data))
                        {
                           foreach($groups_data as $record)
                           {
                              $res_id              =  $record[0];
                              $main_heading        =  $record[1];
                              $main_para           =  $record[2];
                              $title_a             =  $record[3];
                              $para_a              =  $record[4];
                              $title_b             =  $record[5];
                              $para_b              =  $record[6];
                              $title_c             =  $record[7];
                              $para_c              =  $record[8];
                              $about_title         =  $record[9];
                              $about_heading       =  $record[10];
                              $about_para          =  $record[11];
                              $testimonial_name_a  =  $record[12];
                              $testimonial_title_a =  $record[13];
                              $testimonial_para_a  =  $record[14];
                              $testimonial_name_b  =  $record[15];
                              $testimonial_title_b =  $record[16];
                              $testimonial_para_b =  $record[17];
                              $testimonial_name_c =  $record[18];
                              $testimonial_title_c=  $record[19];
                              $testimonial_para_c =  $record[20];
                              $our_courses        =  $record[21];
                              $our_course_title_a =  $record[22];
                              $our_course_para_a  =  $record[23];
                              $our_course_title_b =  $record[24];
                              $our_course_para_b  =  $record[25];
                              $our_course_title_c =  $record[26];
                              $our_course_para_c  =  $record[27];
                              $our_course_title_d =  $record[28];
                              $our_course_para_d  =  $record[29];
                              $our_course_title_e =  $record[30];
                              $our_course_para_e  =  $record[31];
                              $our_course_title_f =  $record[32];
                              $our_course_para_f  =  $record[33];
                              $blog_heading       =  $record[34];
                              $blog_title_a       =  $record[35];
                              $blog_post_a        =  $record[36];
                              $blog_title_b       =  $record[37];
                              $blog_post_b        =  $record[38];
                              $blog_title_c       =  $record[39];
                              $blog_post_c        =  $record[40];
                              
                              $date       =  $record[41];
                              $time       =  $record[42];
                              $current_login_id=$record[43];

                     ?>
                           <tr class="">

                        <td class=""><?php echo $counter++; ?></td>
                        <td class=""><?php echo $current_login_id; ?></td>
                        <td class=""><?php echo $main_heading; ?></td>

                     <!--   <td class=""><?php echo $main_para; ?></td>

                        <td class=""><?php echo $title_a; ?></td>
                        <td class=""><?php echo $para_a; ?></td>
                        <td class=""><?php echo $title_b; ?></td>
                        <td class=""><?php echo $para_b; ?></td>
                        <td class=""><?php echo $title_c; ?></td>
                        <td class=""><?php echo $para_c; ?></td>
                        <td class=""><?php echo $about_title; ?></td>
                        <td class=""><?php echo $about_heading; ?></td>
                        <td class=""><?php echo $about_para; ?></td>
                        <td class=""><?php echo $testimonial_name_a; ?></td>
                        <td class=""><?php echo $testimonial_title_a; ?></td>
                        <td class=""><?php echo $testimonial_para_a; ?></td>
                        <td class=""><?php echo $testimonial_name_b; ?></td>
                        <td class=""><?php echo $testimonial_title_b; ?></td>
                        <td class=""><?php echo $testimonial_para_b; ?></td>
                        <td class=""><?php echo $testimonial_name_c; ?></td>
                        <td class=""><?php echo $testimonial_title_c; ?></td>
                        <td class=""><?php echo $testimonial_para_c; ?></td>
                        <td class=""><?php echo $our_courses; ?></td>
                        <td class=""><?php echo $our_course_title_a; ?></td>
                        <td class=""><?php echo $our_course_para_a; ?></td>
                        <td class=""><?php echo $our_course_title_b; ?></td>
                        <td class=""><?php echo $our_course_para_b; ?></td>
                        <td class=""><?php echo $our_course_title_c; ?></td>
                        <td class=""><?php echo $our_course_para_c; ?></td>
                        <td class=""><?php echo $our_course_title_d; ?></td>
                        <td class=""><?php echo $our_course_para_d; ?></td>
                        <td class=""><?php echo $our_course_title_e; ?></td>
                        <td class=""><?php echo $our_course_para_e; ?></td>
                        <td class=""><?php echo $our_course_title_f; ?></td>
                        <td class=""><?php echo $our_course_para_f; ?></td>
                        <td class=""><?php echo $blog_heading; ?></td>
                        <td class=""><?php echo $blog_title_a; ?></td>
                        <td class=""><?php echo $blog_post_a; ?></td>
                        <td class=""><?php echo $blog_title_b; ?></td>
                        <td class=""><?php echo $blog_post_b; ?></td>
                        <td class=""><?php echo $blog_title_c; ?></td>

                        <td class=""><?php echo $blog_post_c; ?></td>-->



                    
                        
                        
                        <td class=""><?php echo $date; ?></td>
                        <td class=""><?php echo $time; ?></td>

                        <td class=""><a href="index.php">view page</a></td>
                        <td class=""><a href="view_page.php?viewpage_id=<?php echo $res_id; ?>">view page</a></td>
                               
                        
                  

                                <td class="text-center">
                                    <a class="btn btn-sm btn-icon text-primary flex-end" data-bs-toggle="tooltip" title="Edit User" href="edit-fitness.php?edit_id=<?php echo $res_id; ?>">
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
                                    <a class="btn btn-sm btn-icon text-danger "  data-bs-toggle="tooltip" title="Delete User" onclick="return confirm('Are You Sure To Delete?');" href="<?php echo $_SERVER['PHP_SELF']."?delete_id=".$res_id; ?>">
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

  <br>
  <br>
  <br>
  <br>
<br>  

   
    

    


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
    <script src="lib/twentytwenty/jquery.event.move.js"></script>
    <script src="lib/twentytwenty/jquery.twentytwenty.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>