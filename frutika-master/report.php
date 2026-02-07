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
      
      if($db->delete_ecommerce_details($delete_id))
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
   
     

 <button class="category_button" role="button"><a href="index.php" style="color:white; font-weight: 900;">Add New E-Commerce Templates</a></button>
     
 <div class="card-header d-flex justify-content-between flex-wrap">
    <br>
                <div class="header-title">
                    <h2 class="card-title mb-0" style="margin: auto;">E-Commerce Projects</h2>
                </div>
    <br>
    <a style="color:green;font-weight: 600; font-family:sans-serif; ">To Download The Project Press  Ctrl+S (PC) or ⌘ Cmd+S (Mac)</a><br>
                <br>
                <div class="card-body" style="overflow:scroll;">
                <div class="table-responsive">
                    <table class="table table-bordered" border="1">
        <thead style="background: #47476b; color: white;">
            <tr>
                        <th>Sr No</th>
                        <th>Mobile Number</th>
                        <th>subtitle</th>
                        <th>main_heading</th>
                         <!--<th>services_a</th>
                        <th>para_a</th>
                        <th>services_b</th>
                        <th>para_b</th>
                        <th>services_c</th>
                        <th>para_c</th>

                        <th>feature_heading</th>
                        <th>feature_title_a</th>
                        <th>feature_para_a</th>

                        <th>feature_title_b</th>
                        <th>feature_para_b</th>
                        <th>feature_title_c</th>
                        <th>feature_para_c</th>
                        <th>feature_title_d</th>
                        <th>feature_para_d</th>


                        <th>our_team</th>
                        <th>our_team_para</th>
                        <th>team_person_a</th> 
                        <th>person_desig_a</th>
                        <th>team_person_b</th>
                        <th>person_desig_b</th>
                        <th>team_person_c</th>
                        <th>person_desig_c</th>

                        <th>our_products_heading</th>
                        <th>our_product_para</th>
                        <th>product_one</th>
                        <th>one_product_price</th>
                        <th>product_two</th>
                        <th>two_product_price</th>
                        <th>product_three</th>
                        <th>three_product_price</th>
                        <th>product_four</th>
                        <th>four_product_price</th>
                        <th>product_five</th>
                        <th>five_product_price</th>
                        <th>product_six</th>
                        <th>six_product_price</th>
                        <th>product_seven</th>
                        <th>seven_product_price</th>
                        <th>product_eight</th>
                        <th>eight_product_price</th>
                        <th>product_nine</th>
                        <th>nine_product_price</th>
                        <th>product_ten</th>
                        <th>ten_product_price</th>
                        
                        <th>product_eleven</th>
                        <th>eleven_product_price</th>
                        <th>product_twelve</th>
                        <th>twelve_product_price</th>
                        <th>product_thirteen</th>
                        <th>thirteen_product_price</th>
                        <th>product_forteen</th>
                        <th>forteen_product_price</th>
                        <th>product_fifteen</th>
                        <th>fifteen_product_price</th>
                        <th>discount_price</th>
                        <th>discout_product</th>

                        <th>discount_para</th>
                        <th>testimonial_person_a</th>
                        <th>testimonial_desig_a</th>
                        <th>testimonial_para_a</th>
                        <th>testimonial_person_b</th>
                        <th>testimonial_desig_b</th>
                        <th>testimonial_para_b</th>
                        <th>testimonial_person_c</th>
                        <th>testimonial_desig_c</th>
                        <th>testimonial_para_c</th>

                        <th>advertise_heading</th>
                        <th>advertise_para</th>
                        <th>discount_month</th>
                        <th>discount_percentage</th>
                        <th>our_news</th>
                        <th>our_news_para</th>
                        <th>news_heading_a</th>
                        <th>news_para_a</th>
                        <th>news_heading_b</th>
                        <th>news_para_b</th>
                        <th>news_heading_c</th>
                        <th>news_para_c</th>

                        <th>address_heading</th>
                        <th>complete_address</th>
                        <th>shop_hrs</th>
                        <th>mon_sun_timing</th>
                        <th>contact_heading</th>
                        <th>Main Heading image</th>-->





                        

                        <th>Date</th>
                        <th>Time</th>
                        <th>View Original Page</th>
                        <th>View Edited Page</th>
                
                <th class="text-center">Edit</th>
                <th class="text-center">Delete</th>
            </tr>
        </thead>
                        <tbody>
                     <?php
                        $groups_data   =  array();
                        $groups_data   =  $db->get_all_ecommerce_details($current_login_id);
                        $counter = 1;
                        if(!empty($groups_data))
                        {
                           foreach($groups_data as $record)
                           {
                              $res_id                           =  $record[0];
                              $subtitle                         =  $record[1];
                              $main_heading                     =  $record[2];
                              $services_a                       =  $record[3];
                              $para_a                           =  $record[4];
                              $services_b                       =  $record[5];
                              $para_b                           =  $record[6];
                              $services_c                       =  $record[7];
                              $para_c                           =  $record[8];

                              $feature_heading                  =  $record[9];


                              $feature_title_a                  =  $record[10];
                              $feature_para_a                   =  $record[11];


                              $feature_title_b                  =  $record[12];
                              $feature_para_b                   =  $record[13];
                              $feature_title_c                 =  $record[14];
                              $feature_para_c                   =  $record[15];
                              $feature_title_d                 =  $record[16];
                              $feature_para_d                   =  $record[17];



                              $our_team                         =  $record[18];
                              $our_team_para                    =  $record[19];
                              $team_person_a                    =  $record[20];

                              $person_desig_a                   =  $record[21];
                               $team_person_b                   =  $record[22];
                              $person_desig_b                   =  $record[23];
                               $team_person_c                   =  $record[24];
                              $person_desig_c                   =  $record[25];


                              $our_products_heading             =  $record[26];
                              $our_product_para                 =  $record[27];

                              $product_one                      =  $record[28];
                              $one_product_price                =  $record[29];
                              $product_two                      =  $record[30];
                              $two_product_price                =  $record[31];
                              $product_three                    =  $record[32];
                              $three_product_price              =  $record[33];
                              $product_four                     =  $record[34];
                              $four_product_price               =  $record[35];
                              $product_five                     =  $record[36];
                              $five_product_price               =  $record[37];
                              $product_six                      =  $record[38];
                              $six_product_price                =  $record[39];
                              $product_seven                    =  $record[40];
                              $seven_product_price              =  $record[41];
                              $product_eight                    =  $record[42];
                              $eight_product_price              =  $record[43];
                              $product_nine                     =  $record[44];
                              $nine_product_price               =  $record[45];
                              $product_ten                      =  $record[46];
                              $ten_product_price                =  $record[47];
                              $product_eleven                   =  $record[48];
                              $eleven_product_price             =  $record[49];
                              $product_twelve                   =  $record[50];
                              $twelve_product_price             =  $record[51];
                              $product_thirteen                 =  $record[52];
                              $thirteen_product_price           =  $record[53];
                              $product_forteen                 =  $record[54];
                              $forteen_product_price           =  $record[55];
                              $product_fifteen                  =  $record[56];
                              $fiteen_product_price             =  $record[57];

                              $discount_price                   =  $record[58];
                              $discout_product                  =  $record[59];
                              $discount_para                    =  $record[60];
                              $testimonial_person_a             =  $record[61];
                              $testimonial_desig_a              =  $record[62];
                              $testimonial_para_a               =  $record[63];
                              $testimonial_person_b             =  $record[64];
                              $testimonial_desig_b              =  $record[65];
                              $testimonial_para_b               =  $record[66];
                              $testimonial_person_c             =  $record[67];
                              $testimonial_desig_c              =  $record[68];
                              $testimonial_para_c               =  $record[69];
                              $advertise_heading                =  $record[70];
                              $advertise_para                   =  $record[71];
                              $discount_month                   =  $record[72];
                              $discount_percentage              =  $record[73];
                              $our_news                         =  $record[74];
                              $our_news_para                    =  $record[75];
                              $news_heading_a                   =  $record[76];
                              $news_para_a                      =  $record[77];                               
                              $news_heading_b                   =  $record[78];
                              $news_para_b                      =  $record[79];
                              $news_heading_c                   =  $record[80];
                              $news_para_c                      =  $record[81];
                              $address_heading                  =  $record[82];
                              $complete_address                 =  $record[83];
                              $shop_hrs                         =  $record[84];
                              $mon_sun_timing                   =  $record[85];
                              $contact_heading                  =  $record[86];                            
                              $date                             =  $record[87];
                              $time                             =  $record[88];
                              $current_login_id                 =  $record[89];
                             
                     ?>
                           <tr class="">
                        <td class=""><?php echo $counter++; ?></td>

                        <td class=""><?php echo $current_login_id    ;            ?></td>

                        <td class=""><?php echo $subtitle    ;            ?></td>
                        <!--<td><a href="view_page.php?viewpage_id=<?php echo $res_id; ?>">Download Project </a> </td>-->
                        <td class=""><?php echo $main_heading;           ?></td>
                       <!-- <td class=""><?php echo $services_a  ;            ?></td>
                        <td class=""><?php echo $para_a      ;           ?></td>
                        <td class=""><?php echo $services_b  ;            ?></td>
                        <td class=""><?php echo $para_b      ;           ?></td>
                        <td class=""><?php echo $services_c  ;               ?></td>
                        <td class=""><?php echo $para_c      ;               ?></td>


                        <td class=""><?php echo $feature_heading; ?></td>
                        <td class=""><?php echo $feature_title_a; ?></td>
                        <td class=""><?php echo $feature_para_a ; ?></td>
                        <td class=""><?php echo $feature_title_b  ; ?></td>
                        <td class=""><?php echo $feature_para_b   ; ?></td>
                        <td class=""><?php echo $feature_title_c  ; ?></td>
                        <td class=""><?php echo $feature_para_c   ; ?></td>
                        <td class=""><?php echo $feature_title_d  ; ?></td>
                        <td class=""><?php echo $feature_para_d   ; ?></td>

                       <td class=""><?php echo $our_team     ; ?></td>
                        <td class=""><?php echo $our_team_para     ; ?></td>
                        <td class=""><?php echo $team_person_a     ; ?></td>
                        <td class=""><?php echo $person_desig_a     ; ?></td>
                        <td class=""><?php echo $team_person_b     ; ?></td>
                        <td class=""><?php echo $person_desig_b     ; ?></td>
                        <td class=""><?php echo $team_person_c     ; ?></td>
                        <td class=""><?php echo $person_desig_c     ; ?></td>
                        <td class=""><?php echo $our_products_heading; ?></td>
                        <td class=""><?php echo $our_product_para    ; ?></td>
                        <td class=""><?php echo $product_one           ; ?></td>
                        <td class=""><?php echo $one_product_price     ; ?></td>
                        <td class=""><?php echo $product_two           ; ?></td>
                        <td class=""><?php echo $two_product_price     ; ?></td>
                        <td class=""><?php echo $product_three         ; ?></td>
                        <td class=""><?php echo $three_product_price   ; ?></td>
                        <td class=""><?php echo $product_four          ; ?></td>
                        <td class=""><?php echo $four_product_price    ; ?></td>
                        <td class=""><?php echo $product_five          ; ?></td>
                        <td class=""><?php echo $five_product_price    ; ?></td>
                        <td class=""><?php echo $product_six           ; ?></td>
                        <td class=""><?php echo $six_product_price     ; ?></td>
                        <td class=""><?php echo $product_seven         ; ?></td>
                        <td class=""><?php echo $seven_product_price   ; ?></td>
                        <td class=""><?php echo $product_eight         ; ?></td>
                        <td class=""><?php echo $eight_product_price   ; ?></td>
                        <td class=""><?php echo $product_nine          ; ?></td>
                        <td class=""><?php echo $nine_product_price    ; ?></td>
                        <td class=""><?php echo $product_ten           ; ?></td>
                        <td class=""><?php echo $ten_product_price     ; ?></td>
                        <td class=""><?php echo $product_eleven        ; ?></td>
                        <td class=""><?php echo $eleven_product_price  ; ?></td>
                        <td class=""><?php echo $product_twelve        ; ?></td>
                        <td class=""><?php echo $twelve_product_price  ; ?></td>
                        <td class=""><?php echo $product_thirteen      ; ?></td>
                        <td class=""><?php echo $thirteen_product_price; ?></td>
                        <td class=""><?php echo $product_forteen       ; ?></td>
                        <td class=""><?php echo $forteen_product_price ; ?></td>
                        <td class=""><?php echo $product_fifteen       ; ?></td>
                        <td class=""><?php echo $fiteen_product_price  ; ?></td>
                        <td class=""><?php echo $discount_price      ; ?></td>
                        <td class=""><?php echo $discout_product     ; ?></td>
                        <td class=""><?php echo $discount_para       ; ?></td>
                        <td class=""><?php echo $testimonial_person_a; ?></td>
                        <td class=""><?php echo $testimonial_desig_a ; ?></td>
                        <td class=""><?php echo $testimonial_para_a  ; ?></td>
                        <td class=""><?php echo $testimonial_person_b; ?></td>
                        <td class=""><?php echo $testimonial_desig_b ; ?></td>
                        <td class=""><?php echo $testimonial_para_b  ; ?></td>
                        <td class=""><?php echo $testimonial_person_c; ?></td>
                        <td class=""><?php echo $testimonial_desig_c ; ?></td>
                        <td class=""><?php echo $testimonial_para_c  ; ?></td>
                        <td class=""><?php echo $advertise_heading   ; ?></td>
                        <td class=""><?php echo $advertise_para      ; ?></td>
                        <td class=""><?php echo $discount_month      ; ?></td>
                        <td class=""><?php echo $discount_percentage ; ?></td>
                        <td class=""><?php echo $our_news            ; ?></td>
                        <td class=""><?php echo $our_news_para       ; ?></td>
                        <td class=""><?php echo $news_heading_a      ; ?></td>
                        <td class=""><?php echo $news_para_a         ; ?></td>
                        <td class=""><?php echo $news_heading_b      ; ?></td>
                        <td class=""><?php echo $news_para_b         ; ?></td>
                        <td class=""><?php echo $news_heading_c      ; ?></td>
                        <td class=""><?php echo $news_para_c         ; ?></td>
                        <td class=""><?php echo $address_heading     ; ?></td>
                        <td class=""><?php echo $complete_address    ; ?></td>
                        <td class=""><?php echo $shop_hrs            ; ?></td>
                        <td class=""><?php echo $mon_sun_timing      ; ?></td>
                        <td class=""><?php echo $contact_heading     ; ?></td>-->
           

                        <td class=""><?php echo $date; ?></td>
                        <td class=""><?php echo $time; ?></td>
                        
                        
                   <td class=""><a href="index.php">view page</a></td>
                        <td class=""><a href="view_page.php?viewpage_id=<?php echo $res_id; ?>">View Page</a> </td>
                       

                                <td class="text-center">
                                    <a class="btn btn-sm btn-icon text-primary flex-end" data-bs-toggle="tooltip" title="Edit User" href="Edit_eco.php?edit_id=<?php echo $res_id; ?>">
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