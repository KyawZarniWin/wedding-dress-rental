<?php
include 'connection.php';
session_start();
$id=$_SESSION['id'];
$sql="select * from users where id=$id";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
$name=$row['username'];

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
                        <h4>Personal Info</h4>

                        <form name="cForm" id="cForm" class="entry__form" method="post" action="userUpdateInfo.php" autocomplete="off">
                            <fieldset class="row">

                                <div class="column lg-6 tab-12 form-field">
                                    <input name="name" id="name" class="u-fullwidth" placeholder="Your Name" value="<?php echo $name;?>" type="text" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                    <input name="email" id="email" class="u-fullwidth" placeholder="Your Email" value="<?php echo $row['email'];?>" type="text" required>
                                </div>

                                <div class="column lg-12 form-field">
                                    <input name="phno" id="phno" class="u-fullwidth" placeholder="Your Phone No" value='<?php echo $row['Phone_No'];?>' type="text" required>
                                </div>

                                <div class="column lg-12 form-field">
                                    <input name="address" id="address" class="u-fullwidth" placeholder="Your Address" value="<?php echo $row['UserAddress'];?>" type="text" required>
                                </div>

                                <div class="column lg-12 form-field">
                                    <input name="city" id="city" class="u-fullwidth" placeholder="City" value="<?php echo $row['City'];?>" type="text" required>
                                </div>
                                <div class="column lg-12 form-field">
                                    <input name="password" id="password" class="u-fullwidth" placeholder="Password" value="<?php echo $row['UserPassword'];?>" type="password" required>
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

    <?php
include 'connection.php';

if(isset($_POST['submit'])){
  
    $name=$_POST['name'];
    $phno=$_POST['phno'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="UPDATE users SET username='$name', Phone_No='$phno', UserAddress='$address', City='$city', email='$email', UserPassword='$password' WHERE id=$id";

    
$result=mysqli_query($con,$sql);
if($result){
   header("Location:profile.php");
    
}
else{
    die(mysqli_error($con));
}
}?>
   


    <!-- Java Script
    ================================================== -->
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>

</body>
</html>