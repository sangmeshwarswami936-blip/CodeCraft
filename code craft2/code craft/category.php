<?php
   require_once('lib/functions.php');
   $db      =  new class_function();
   $flag =  0;
   
   if (!isset($_SESSION['login_mobile_no'])) 
   {
    header("Location:login.php");
    exit; 
   }

?>

<!DOCTYPE html>

<head>
  <title>Category - CodeCraft</title>

  <!-- MDB icon -->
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
    <style type="text/css">
                  ul li{
                    list-style: none;
                  }
                  .img-card {
        width:300px;
        position: relative;
        border-radius: 5px;
        text-align: left;

        -webkit-box-shadow: 0px 5px 5px 0px rgba(0,0,0,0.3);
        -moz-box-shadow: 0px 5px 5px 0px rgba(0,0,0,0.3);
        -o-box-shadow: 0px 5px 5px 0px rgba(0,0,0,0.3);
        box-shadow: 0px 5px 5px 0px rgba(0,0,0,0.3);        
    }

        .img-card .card-image {
            position: relative;
            margin: auto;
            overflow: hidden;
            border-radius: 5px 5px 0px 0px;
            height: 200px;
        }

        .img-card .card-image img {
            width:100%;
            border-radius: 5px 5px 0px 0px;
            
            -webkit-transition: all 0.8s;
            -moz-transition: all 0.8s;
            -o-transition: all 0.8s;
            transition: all 0.8s;
        }

        .img-card .card-image:hover img {
            -webkit-transform: scale(1.1);
            -moz-transform: scale(1.1);
            -o-transform: scale(1.1);
            transform: scale(1.1);
        }        

        .img-card .card-text {
            padding: 0 15px 15px;
            line-height: 1.5;   
        }

        .img-card .card-link {
            padding: 20px 15px 30px;
            width: -webkit-fill-available;
        }

            .img-card .card-link a {
                text-decoration: none;
                position: relative;
                padding: 10px 0;
            }

            .img-card .card-link a:after {
                top: 30px;
                content: "";
                display: block;
                height: 2px;
                left: 50%;
                position: absolute;
                width: 0;

                -webkit-transition: width 0.3s ease 0s, left 0.3s ease 0s;
                -moz-transition: width 0.3s ease 0s, left 0.3s ease 0s;
                -o-transition: width 0.3s ease 0s, left 0.3s ease 0s;
                transition: width 0.3s ease 0s, left 0.3s ease 0s;
            }

            .img-card .card-link a:hover:after { 
                width: 100%; 
                left: 0; 
            }        
        
        .img-card.iCard-style1 .card-title {
            position: absolute;
            font-family: 'Open Sans', sans-serif;
            z-index: 1;
            top: 10px;
            left: 10px;
            font-size: 30px;
            color: #fff;
        }
        
        .img-card.iCard-style1 .card-text {            
            color: #795548;
        }

        .img-card.iCard-style1 .card-link a {
            color: #FF9800;                
        }

        .img-card.iCard-style1 .card-link a:after {            
            background: #FF9800;
        }

        .img-card.iCard-style2 .card-title {
            padding: 15px;
            font-size: 25px;
            font-family: 'Roboto', sans-serif;
        }

        .img-card.iCard-style2 .card-image {
            margin-bottom: 15px;
        }
        
        .img-card.iCard-style2 .card-caption {
            text-align: center;
            top: 80%;
            font-size: 17px;
            color: #fff;
            position: absolute;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            z-index: 1;
        }
        
        .img-card.iCard-style2 .card-link a {
            border: 1px solid;
            padding: 8px;
            border-radius: 3px;
            color: black;
            font-size: 13px;

            -webkit-transition: all 0.4s;
            -moz-transition: all 0.4s;
            -o-transition: all 0.4s;
            transition: all 0.4s;
        }

        .img-card.iCard-style2 .card-link a:hover {            
            background: black;
        }

        .img-card.iCard-style2 .card-link a:hover span {            
            color:#fff;            
        }

        .img-card.iCard-style3 {
            text-align: center;
        }

        .img-card.iCard-style3 .card-title {
            top: 80%;
            font-size: 30px;
            color: #fff;
            position: absolute;
            width: 100%;
            font-family: 'Roboto', sans-serif;
            z-index: 1;
        }

        .img-card.iCard-style3 .card-text {
            color: #636060;
        }

        .img-card.iCard-style3 .card-link {
            border-top: 1px solid #e8e8e8;
        }
            .img-card.iCard-style3 .card-link a {
                color: #585858;
            }
            .img-card.iCard-style3 .card-link a:after {            
                background: #585858;
            }

    .img-card.iCard-style4 {
        text-align: right;
    }

    .img-card.iCard-style4 .card-caption {
        position: absolute;
        width: 100%;
        font-family: 'Open Sans', sans-serif;
        z-index: 1;
        top: 10px;
        right: 10px;
        color: #fff;
    }

    .img-card.iCard-style4 .card-title {
        width: 100%;
        padding: 20px 0px 12px 0;
        color: #E91E63;
    }

        .img-card.iCard-style4 .card-title span {
            font-size: 25px;
            margin-right: 12px;
        }

    .img-card.iCard-style4 .toggle {
        cursor: pointer;
        padding: 8px 0px 13px 0px;
        width: 55px;
    }
                </style>
    
</head>

<body style="background:none;">
<!--Navbar-->
<?php
   require_once('category-navbar.php'); 
   ?>
<!--Navbar-->
  <center>
    <div class="d-flex align-items-start bg-light mb-5 category_container" style="margin-top:200px; background: white;">
     

     <ul style="display: flex; gap: 50px; margin: auto;">
                <li >

                    <div class="img-card iCard-style1">
                        <div class="card-content">
                            <div class="card-image">
                                <span class="card-title">Education</span>
                                <img src="img/education1.jpg"/>
                            </div>
                            
                            <div class="card-text">
                                <p>
                                   An education template offers a ready-made layout for educational institution websites, highlighting programs, faculty profiles, and admissions information.
                                </p>
                            </div>
                            
                        </div>
                        
                        <div class="card-link">
                            <a href="E-learning\report.php" title="Read Full"><span>Click Here</span></a>
                        </div>
                    </div>                    
                </li>

                <li >
                    <div class="img-card iCard-style1">
                        <div class="card-content">
                            <div class="card-image">
                                <span class="card-title">E-Comerce</span>
                                <img src="img/ecommerce2.jpeg"/>
                            </div>
                            
                            <div class="card-text">
                                <p>
                                    An e-commerce template is a pre-designed layout for building an online store, featuring product showcases, secure checkout systems, and customizable design elements. 
                                </p>
                            </div>
                            
                        </div>
                        
                        <div class="card-link">
                            <a href="frutika-master\report.php" title="Read Full"><span>Click Here</span></a>
                        </div>
                    </div>                    
                </li>

                <li >
                    <div class="img-card iCard-style1">
                        <div class="card-content">
                            <div class="card-image">
                                <span class="card-title">Food & Restaurant</span>
                                <img src="img/restorant.png"/>
                            </div>
                            
                            <div class="card-text">
                                <p>
                                     A restaurant template is a pre-designed layout for creating a professional website showcasing the restaurant's brand, menu, and services.
                                </p>
                            </div>
                            
                        </div>
                        
                        <div class="card-link">
                            <a href="Restorant\restoran-1.0.0\restoran-1.0.0 2-3-2024\report.php" title="Read Full"><span>Click Here</span></a>
                        </div>
                    </div>                    
                </li>

                <li >
                    <div class="img-card iCard-style1">
                        <div class="card-content">
                            <div class="card-image">
                                <span class="card-title">Health And Fitnessy</span>
                                <img src="img/health.webp"/>
                            </div>
                            
                            <div class="card-text">
                                <p>
                                  A fitness template provides a pre-designed framework for websites focused on health and wellness, featuring workout routines, nutrition tips, and class schedules.
                                </p>
                            </div>
                            
                        </div>
                        
                        <div class="card-link">
                            <a href="Fitness\SportFit Fitness\sportsfit-gh-pages-4-3-24\report-fitness.php" title="Read Full"><span>Click Here</span></a>
                        </div>
                    </div>                    
                </li>
              </ul>
              
  </center>
  <br><br><br><br><br>
<?php
require_once('footer.php');

?>
    
</body>

</html>