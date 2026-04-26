<?php
include "connection.php";
session_start();
$id=$_SESSION['id'];

$result=mysqli_query($con,"select * from users where id=$id");
$user=mysqli_fetch_array($result);
$measurement=mysqli_query($con,"select * from measurements where user_id=$id");
$m=mysqli_fetch_array($measurement);





?>

<!DOCTYPE html>
<html lang="en" class="no-js" >
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ROMANC#</title>

    <script>
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');
    </script>
        
 
    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- favicons
    ================================================== -->
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">
    <style>
       
   
    .large-text {
        font-size: 20px; /* Adjust the font size as needed */
    }

        .sec{
            margin-top: 20px;
        }
        .box{
            height: 43rem;
        }
        .btn-edit {
        padding: 15px; /* Remove default padding */
        line-height: 1; /* Adjust line height */
    }

    .btn-edit i {
        font-size: 20px; /* Adjust icon size */
    }
        /* .top{
            padding-bottom: 0!important;
        } */
        .head{
            font-size: 20px;
        }
        .head-a{
            font-size: 20px;
            padding-left: 10px;
        }
        .text{
            padding-top: 0px;
            text-align: left;
        }
        .s-header__nav{
           display: flex;
           justify-content: space-between;
           padding-left: 250px;
        }
        a{
            text-decoration: none;
        }
        .head{
            padding-top: 120px!important;
            padding-bottom: 0!important;
            margin: 0 auto;
        }
        .headg{
          padding-top: 15px!important;
            padding-bottom: 0!important;
            margin: 0 auto;
            font-size: 25px;
        }
        .headga{
          font-size: 20px;
          padding-top: 15px!important;
        }
        .headgb{
          font-size: 20px;
          font-color: black;
          padding-top: 10px!important;
        }
        .row{

          width:103%;
        } 
        .s-header__nav{
           display: flex;
           justify-content: space-between;
           padding-left: 20px;
           text-align: center;
          
        }
    </style>

</head>

<body id="top">


    <!-- preloader
    ================================================== -->
    <div id="preloader">
        <div id="loader" class="dots-fade">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>


    <!-- page wrap
    ================================================== -->
    <div id="page" class="s-pagewrap">


        <!-- # site header 
        ================================================== -->
        <header id="masthead" class="s-header">

            <div class="s-header__branding">
                <p class="site-title">
                    <a href="index.html" rel="home">ROMANC#</a>
                </p>
            </div>

            <div class="row s-header__navigation">

                <nav class="s-header__nav-wrap">
    
                    <h3 class="s-header__nav-heading">Navigate to</h3>
    
                    <ul class="s-header__nav">
                        <li><a href="index.php" title="">Home</a></li>
                        
                            <li><a href="category.php">Design</a></li>
                            
                        
                            <li><a href="single-standard.html">Guide</a></li>
                           
                        <li><a href="single-video.html" title="">Blog</a></li>
                        <li><a href="single-audio.html" title="">Portfolio</a></li>
                        <li><a href="about.html" title="">About</a></li>
                       
                        <li><a href="contact.html" title="">Contact</a></li>
                        <li><a href="contact.php" title="">Contact</a></li>
                <li class="has-children float-end">
                 <a href="#0" title="" class="">
                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                  <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
                  </svg>
                 </a>
                    <ul class="sub-menu">
                     <li><a href="profile.php">Profile</a></li>
                     <li><a href="logout.php">LOGOUT</a></li>
                     <?php if (isset($_SESSION['payment'])) { ?>
                     <li>
                     <a href="paymentTest.php">Payment</a>
                     </li>
                    <?php } ?>
                 </ul>
             </li> 
                        
                
                </ul>
                     <!-- end s-header__nav -->

                </nav> 
                <!-- end s-header__nav-wrap -->
    
            </div> <!-- end s-header__navigation -->
            

         
   

        </header> <!-- end s-header -->
        <div class="s-pageheader head">
            <div class="row">
                <div class="column large-12">
                    <h1 class="page-title">
                        <span class="page-title__small-type">ROMANC#</span>
                       PROFILE
                        <P></P>
                    </h1>
                   
                </div>
            </div>
        </div>
<section class="sec">
<div class="container py-5">
        <div class="row">
        <div class="col-lg-4">
    <div class="card mb-4">
        <div class="card-body box position-relative">
        <button id="editButton" type="button" class="btn btn-primary btn-sm position-absolute top-0 end-0 m-2 btn-edit">
        <a href="userUpdateBody.php" style="color:white;text-decoration:none;">
        <i class="fas fa-edit"></i></a>
</button>
            <div class="text">
                <h5 class="my-3 headg">Body Chart</h5>
                <p class="text headgb mb-1">Bust: <?php echo $m["bust"];?></p>
                <p class="text headgb mb-1">Waist: <?php echo $m["waist"];?></p>
                <p class="text headgb mb-1">Hips: <?php echo $m["hips"]; ?></p>
                <p class="text headgb mb-1">Armhole: <?php echo $m["armhole"]; ?></p>
                <p class="text headgb mb-1">Shoulder: <?php echo $m["shoulder"]; ?></p>
                <p class="text headgb mb-1">Arm Length: <?php echo $m["arm_length"]; ?></p>
                <p class="text headgb mb-1">Biceps: <?php echo $m["biceps"]; ?></p>
                <p class="text headgb mb-1">Length: <?php echo $m["length"]; ?></p>
            </div>
        </div>
    </div>
</div>
<div class="col-lg-8">
    <div class="card mb-4 position-relative">
        <div class="card-body">
            <div class="row">
                <div class="col-sm-3">
                    <h5 class="my-3 headg">&nbsp;&nbsp;Personal Info</h5>
                </div>
                
                <div class="col-sm-3">
    <button id="editButton" type="button" class="btn btn-primary btn-sm position-absolute top-0 end-0 m-2 btn-edit">
        <a href="userUpdateInfo.php" style="color:white;text-decoration:none;">  
            <i class="fas fa-edit"></i>
        </a>
    </button>

                </div>
            </div>
                  <br><br>
                  <div class="row">
                    <div class="col-sm-3">
                      <p class="mb-0 head-a">Name</p>
                    </div>
                    <div class="col-sm-9">
                      <p class="text-muted head-a mb-0"><?php echo $user['username'];?> </p>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3 top">
                      <p class="mb-0 head-a">Email</p>
                    </div>
                    <div class="col-sm-9">
                      <p class="text-muted head-a mb-0"><?php echo $user['email'];?></p>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <p class="mb-0 head-a">Phone</p>
                    </div>
                    <div class="col-sm-9">
                      <p class="text-muted head-a mb-0"><?php echo $user['Phone_No'];?></p>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <p class="mb-0 head-a">Address</p>
                    </div>
                    <div class="col-sm-9">
                      <p class="text-muted head-a mb-0"><?php echo $user['UserAddress'];?></p>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <p class="mb-0 head-a">City</p>
                    </div>
                    <div class="col-sm-9">
                      <p class="text-muted head-a mb-0"><?php echo $user['City'];?></p>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-sm-3">
                      <p class="mb-0 head-a">Password</p>
                    </div>
                    <div class="col-sm-9">
                      <p class="text-muted head-a mb-0"><?php echo $user['UserPassword'];?><br><br></p>
                    </div>
                    
                  </div>
                  
                </div>
              </div>
      
    </div>
</section>


    <!-- Java Script
    ================================================== -->
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>

</body>
</html>