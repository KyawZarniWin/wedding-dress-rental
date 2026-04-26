<?php
include 'connection.php';
session_start();
$id=$_GET['upId'];
$u=mysqli_query($con,"select username from users where id=$id");
$user=mysqli_fetch_array($u);
$name=$user['username'];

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

                        <form name="cForm" id="cForm" class="entry__form" method="post" action="updatebodyAction.php?upId=<?php echo $id;?>" autocomplete="off">
                            <fieldset class="row">

                          <input type="hidden" name="measurement_id" value="<?php echo $row['id'];?>">

                          <div class="column lg-12 form-field">
                                <label for="sampleInput">Name</label>
                                    <input name="name" class="u-fullwidth"  value="<?php echo $name;?>" type="text" required>
                                </div>
  
                              <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Bust</label>
                                    <input name="bust" class="u-fullwidth"  value="<?php echo $row['bust'];?>" type="text" required>
                                </div>

                                <div class="column lg-6 tab-12 form-field">
                                <label for="sampleInput">Waist</label>
                                <input name="waist" class="u-fullwidth" value='<?php echo $row['waist'];?>' type="text" required>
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
  
   


    <!-- Java Script
    ================================================== -->
    <script src="js/plugins.js"></script>
    <script src="js/main.js"></script>

</body>
</html>
