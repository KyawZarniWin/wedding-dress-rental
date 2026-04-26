<?php

$con= mysqli_connect("localhost","root","","mydb");
if (!$con) {
    die("Something went wrong;");
}

if(isset($_POST['submit'])){
   
    $name=$_POST['name'];
    $birth=$_POST['birth'];
    $phno=$_POST['phno'];
    $gender=$_POST['gender'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $country=$_POST['country'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $exyear=$_POST['exyear'];
    $sql="UPDATE `designer` SET `name`='$name',`gender`='$gender',`birth`='$birth',`email`='$email',`password`='$password',`address`='$address',`city`='$city',`country`='$country',`phone`='$phno',`experience_years`='$exyear' WHERE 1";

    
$result=mysqli_query($con,$sql);
if($result){
   header("Location:designerDashboard.php");
    
}
else{
    die(mysqli_error($con));
}
}?>