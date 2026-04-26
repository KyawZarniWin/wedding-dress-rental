<?php

$con= mysqli_connect("localhost","root","","mydb");
if (!$con) {
    die("Something went wrong;");
}

$sql="select * from designer where id=1";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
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
    <style> .back-button {
    position: absolute;
    top: 20px;
    left: 20px;
    z-index: 9999;
    text-align:center; /* Ensure it's above other elements */
}

/* Optional styles for button */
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
                        <h4>Designer Personal Info</h4>

                        <form name="cForm" id="cForm" class="entry__form" method="post" action="designerUpdateSubmitD.php" autocomplete="off">
                            <fieldset class="row">

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="name" value="<?php echo $row['name'];?>" />
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="phno" value="<?php echo $row['phone'];?>" />
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="gender"value="<?php echo $row['gender'];?>" />
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="address" value="<?php echo $row['address'];?>"/>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="birth" value="<?php echo $row['birth'];?>" />
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="city" value="<?php echo $row['city'];?>" />
                                </div>
                                
                                <div class="column lg-6 tab-12 form-field">
                                <input type="email" class="u-fullwidth" name="email" value="<?php echo $row['email'];?>"/>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="number" class="u-fullwidth" name="exyear" value="<?php echo $row['experience_years'];?>"/>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="password" class="u-fullwidth" name="password" value="<?php echo $row['password'];?>"/>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <input type="text" class="u-fullwidth" name="country" value="<?php echo $row['country'];?>"/>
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


