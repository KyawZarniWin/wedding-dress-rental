<?php
session_start();
if (isset($_SESSION["user"])) {
    header("Location:index.html");
 }
?>
<!DOCTYPE html>
<html lang="en" class="no-js" >
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Romanc#</title>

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

</head>

<body id="top">
    <div class="row entry-wrap">
        <div class="column lg-12">

            <article class="entry">



                <div class="content-primary">

                    <div class="entry__content">

                        <h4>User Login</h4>

                        <form name="cForm" id="cForm" class="entry__form" method="POST" action="login.php" autocomplete="off">
                            <fieldset class="row">
                            <div class="column lg-12 form-field">
                                    <input name="email" id="email" class="u-fullwidth" placeholder="Your Email" value="" type="email" required>
                                </div>
                                <div class="column lg-12 form-field">
                                    <input name="password" id="password" class="u-fullwidth" placeholder="Password" value="" type="password" required>
                                </div>
                                
                                <div class="column lg-12">
                                    <input name="submit" id="submit" class="btn btn--primary btn-wide btn--large u-fullwidth" value="Login" type="submit">
                                </div>    
                            </fieldset>
                        </form> <!-- end form -->
                        <div><p>Not registered yet <a href="register.php">Register Here</a></p></div>
<?php
include 'connection.php';
if(isset($_POST['submit'])){
$email=$_POST["email"];$pass=$_POST["password"];
$result=mysqli_query($con,"select * from users where email='$email'");
$user = mysqli_fetch_array($result,MYSQLI_ASSOC);
if($user) {
    if ($pass==$user["UserPassword"]) {
        $_SESSION["user"]=$user["username"];
        $_SESSION["id"]=$user["id"];
        header("Location:index.php");
        die();
    }else{
        echo "<div>Password does not match</div>";
    }
}else{
    echo "<div class='alert alert-danger'>Email does not match</div>";
}



if($email=="admin@gmail.com" && $pass="admin"){
    header("Location:adminDash.php");
}
if($email=="john@gmail.com" && $pass="john"){
    header("Location:designerDash.php");
}
}



?>
<?php
if(isset($_SESSION['emailforcheck'])){
    echo "<div class='alert alert-danger'>Already Registered!</div>";
    unset($_SESSION['emailforcheck']);
}
?>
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