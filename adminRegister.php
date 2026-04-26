<?php
include 'connection.php';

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
                        <h4>Add new user</h4>

                        <form name="cForm" id="cForm" class="entry__form" method="post" action="adminRegisterBody.php" autocomplete="off">
                            <fieldset class="row">

                                <div class="column lg-6 tab-12 form-field">
                                    <input name="name" id="name" class="u-fullwidth" placeholder="Name" value="" type="text" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                    <input name="email" id="email" class="u-fullwidth" placeholder="Email" value="" type="email" required>
                                </div>

                                <div class="column lg-12 form-field">
                                    <input name="phno" id="phno" class="u-fullwidth" placeholder="Phone No" value="" type="text" required>
                                </div>

                                <div class="column lg-12 form-field">
                                    <input name="address" id="address" class="u-fullwidth" placeholder="Address" value="" type="text" required>
                                </div>

                                <div class="column lg-12 form-field">
                                    <input name="city" id="city" class="u-fullwidth" placeholder="City" value="" type="text" required>
                                </div>
                                <div class="column lg-12 form-field">
                                    <input name="password" id="password" class="u-fullwidth" placeholder="Password" value="" type="password" required>
                                </div>
                                
                                <div class="column lg-12">
                                    <input name="submit" id="submit" class="btn btn--primary btn-wide btn--large u-fullwidth" value="Next" type="submit">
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