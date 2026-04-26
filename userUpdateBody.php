
<?php
include 'connection.php';
session_start();
$id=$_SESSION['id'];

$sql="select * from measurements where user_id=$id";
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
<style>/* Add this CSS to your existing stylesheet */
.back-button {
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
        <div class="content-primary">

        <div class="entry__content">
        <div class="back-button">
    <button type="button" onclick="window.history.back()">Back</button>
</div>
            <h4>Body Chart</h4>

                <form name="cForm" id="cForm" class="entry__form" method="post" action="userUpdateBody.php?mid=<?php echo $row['id'];?>" autocomplete="off">
                    <fieldset class="row">
                    

                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Bust</label>
                                    <input name="bust" class="u-fullwidth" placeholder="Your Email" value="<?php echo $row['bust'];?>" type="text" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Waist</label>
                                <input name="waist" class="u-fullwidth" placeholder="Your Phone No" value='<?php echo $row['waist'];?>' type="text" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Hips</label>
                                <input name="hips" class="u-fullwidth"  value="<?php echo $row['hips'];?>" type="text" required>
                                </div>
                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Armhole</label>
                                    <input name="armhole" class="u-fullwidth"value="<?php echo $row['armhole'];?>" type="text" required>
                                </div>
                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Shoulder</label>
                                    <input name="shoulder" class="u-fullwidth" value="<?php echo $row['shoulder'];?>" type="text" required>
                                </div>
                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Arm Length</label>
                                    <input name="arm_length" class="u-fullwidth"  value="<?php echo $row['arm_length'];?>" type="text" required>
                                </div>
                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Biceps</label>
                                    <input name="biceps"  class="u-fullwidth" value="<?php echo $row['biceps'];?>" type="text" required>
                                </div>
                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Length</label>
                                    <input name="length" class="u-fullwidth" value="<?php echo $row['length'];?>" type="text" required>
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
   
    $m_id=$_GET['mid'];
    $name=$_POST['name'];
    $bust=$_POST['bust'];
     $waist=$_POST['waist'];
     $hips=$_POST['hips'];
     $armhole=$_POST['armhole'];
     $shoulder=$_POST['shoulder'];
     $arm_length=$_POST['arm_length'];
     $biceps=$_POST['biceps'];
     $length=$_POST['length'];
  
     $sql="UPDATE `measurements` SET `bust`='$bust',`waist`='$waist',`hips`='$hips',`armhole`='$armhole',`shoulder`='$shoulder',`arm_length`='$arm_length',`biceps`='$biceps',`length`='$length' WHERE id=$m_id";
     
 $result=mysqli_query($con,$sql);
 if($result){
    header("Location:Profile.php");
     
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