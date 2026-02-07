
<?php
   require_once('lib/functions.php');
   $db      =  new class_function();
   $flag =  0;
   if(!isset($_SESSION['login_mobile_no']))
{
    header("Location:login.php");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code Craft</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" href="img/mdb-favicon.ico" type="image/x-icon" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://fonts.googleapis.com/css?family=Popins:300,400,500,700&display=swap" rel="stylesheet" />

  <!-- MDB -->
  <link href="css/mdb.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/category.css">

  <script src="js/index.js"></script>
  <script src="js/script.js"></script>

  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .button1
        {
            height: 50px;
            width: 150px;
            border-radius: 20px;
            outline: none;
            border: none;
            margin-top: 20px;
            margin-left: 570px ;
            color: whitesmoke;
            background: linear-gradient(#3b71ca,pink);
        }

        .img {
            max-width: 200%;
            height: auto;
            display: block;
            margin: 0 auto;
            max-height: 100px; 
        }

     .text-blk.headingText {
            font-size: 1.5rem;
            text-align: center;
            font-weight: 600;
            font-family: sans-serif;
            color: white;
            margin-top: 20px;
        }


ul {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
}
.bg-gray {
    background-color: #f9f9f9;
}

.site-heading h2 {
  display: block;
  font-weight: 700;
  margin-bottom: 10px;
  text-transform: uppercase;
}

.site-heading h2 span {
  color: #3b71ca;;
}

.site-heading h4 {
  display: inline-block;
  padding-bottom: 20px;
  position: relative;
  text-transform: capitalize;
  z-index: 1;
}

.site-heading h4::before {
  background: #3b71ca; none repeat scroll 0 0;
  bottom: 0;
  content: "";
  height: 2px;
  left: 50%;
  margin-left: -25px;
  position: absolute;
  width: 50px;
}

.site-heading {
  margin-bottom: 60px;
  overflow: hidden;
  margin-top: -5px;
}

.item {
    background-color: lightblue;
    padding: 20px; 
    text-align: center; 
    border-radius: 5px; 
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px; 
    width: 250px;

}

.item::before {
    content: "✔️"; 
    display: block; 
    font-size: 24px; 
    margin-bottom: 10px;
    font-weight: 700;
    color: #28a745;
}


    </style>
</head>
<body>
 <!--Navbar-->
<?php
   require_once('category-navbar.php'); 
   ?>
<!--Navbar-->
 <section class="we-offer-area text-center bg-gray" style="display:flex; gap: 0px;">


      

        <div class="container" style="margin: auto;"  >
            <br><br><br>
            <div class="row">
                <div class="col-md-12">
                    <div class="site-heading text-center" style="margin-top:40px; margin:30px auto;">
                        <h2>Premium <span>Service</span></h2>
                        <h4>If you want your customize Domain & Hosting server, then contact us on <a href="mailto:contact@contact.com">contact@contact.com</a>  </h4>
                    </div>
                </div>
            </div>
            <br><br>
            <h2>Features <span></span></h2>
                <div class="row our-offer-items less-carousel" style="display:flex; margin: auto;">

                    <!-- Single Item -->
                  
                    <div class="col-md-3 col-sm-6 equal-height">
                        <br>
                        <div class="item">
                           
                            <h4>Website as per your Requirement </h4>
                           
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 equal-height">
                        <br>
                        <div class="item">
                            <h4>Your Company Domain</h4>
                          
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 equal-height">
                        <br>
                        <div class="item">
                            
                            <h4>Seperate Hosting Website</h4>
                           
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 equal-height">
                        <br>
                        <div class="item">
                            
                            <h4>SEO Friendly Website</h4>
                            
                        </div>
                    </div>
                    <!-- End Single Item -->

                    
                    <!-- End Single Item -->

                   
                </div>
        </div>


    </section>

    <div class="container">
     <div class="album">
        <div class="responsive-container-block Container">
            <p class="text-blk headingText" id="w-c-s-fc_p-1-dm-id">
                Pay Advance Payment To Stant Work
            </p>
        </div>
    </div>

    <div class="responsive-container-block bg">
        <div class="responsive-container-block img-cont">
            <img style=" max-width: 200%;
            height: auto;
            display: block;
            border-radius: 20px;
            margin: 0 auto;
            max-height: 600px; " class="img" src="img/qr.jpeg" alt="QR Code">
        </div>
    </div>

    <button class="button1">Scan Now</button>
<br>
<br>
   
</div>



<?php
require_once('footer.php');

?>
</body>
</html>
