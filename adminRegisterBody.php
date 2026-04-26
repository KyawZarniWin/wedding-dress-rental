<?php

include 'connection.php';
session_start();

$_SESSION['name']=$_POST['name'];
$_SESSION['phno']=$_POST['phno'];
$_SESSION['address']=$_POST['address'];
$_SESSION['city']=$_POST['city'];
$_SESSION['email']=$_POST['email'];
$_SESSION['password']=$_POST['password'];

?>


<!DOCTYPE html>
<html lang="en" class="no-js" >
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - Spurgeon</title>

    <script>
        document.documentElement.classList.remove('no-js');
        document.documentElement.classList.add('js');
    </script>

    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="css/vendor.css">
    <link rel="stylesheet" href="css/styles.css">

    <!-- favicons
    ================================================== -->
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">
    <style>
.back-button {
    position: absolute;
    top: 20px;
    left: 20px;
    z-index: 9999;
    text-align:center; 
}


.back-button button {
    background-color: #ffffff;
    border: 1px solid #000000;
   
    font-size: 16px;
    cursor: pointer;
}
</style>
</head>

<body id="top">
    <div class="row entry-wrap">
        <div class="column lg-12">

            <article class="entry">



                <div class="content-primary">

                    <div class="entry__content">
                    <div class="back-button">
    <button type="button" onclick="window.history.back()">Back</button>
</div>
                        <h4>Body Chart</h4>

                        <form name="cForm" id="cForm" class="entry__form" method="post" action="adminRegisterAction.php" autocomplete="off">
                            <fieldset class="row">

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="bust" name="bust" placeholder="Bust" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="waist" name="waist" placeholder="Waist" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="hips" name="hips" placeholder="Hips" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="armhole" name="armhole" placeholder="Armhole" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="shoulder" name="shoulder" placeholder="Shoulder" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="arm_length" name="arm_length" placeholder="Arm Length" required>
                                </div>
                                
                                <div class="column lg-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="biceps" name="biceps" placeholder="Biceps" required>
                                </div>

                                <div class="column lg-12 form-field">
                                <input type="number" class="u-fullwidth" step='0.01' id="length" name="length" placeholder="Hollow to Follow (length that you want)" required>
                                </div>
                                <div class="column lg-12">
                                    <input name="submit" id="submit" class="btn btn--primary btn-wide btn--large u-fullwidth" value="Submit" type="submit">
                                </div>
                                
                            </fieldset>
                        </form> <!-- end form -->

                </div> <!-- end content-primary -->

            </article> <!-- end entry -->

        </div>
    </div> 


   


    <!-- Java Script
    ================================================== -->
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>

</body>
</html>