<?php
include 'connection.php';
session_start();
if(isset($_POST['submit'])){
$name=$_SESSION['name'];
$phno=$_SESSION['phno'];
$address=$_SESSION['address'];
$city=$_SESSION['city'];
$email=$_SESSION['email'];
$password=$_SESSION['password'];
$bust = $_POST['bust'];
$waist = $_POST['waist'];
$hips = $_POST['hips'];
$armhole = $_POST['armhole'];
$shoulder= $_POST['shoulder'];
$arm_length = $_POST['arm_length'];
$biceps = $_POST['biceps'];
$length = $_POST['length'];
$re=mysqli_query($con,"INSERT INTO `users`(`username`, `Phone_No`, `UserAddress`, `City`, `email`, `UserPassword`) VALUES ('$name','$phno','$address','$city','$email','$password')");
if($re){
$user_id = mysqli_insert_id($con);
$_SESSION["id"]=$user_id;
$result= mysqli_query($con, "INSERT INTO `measurements`(`user_id`, `bust`, `waist`, `hips`, `armhole`, `shoulder`, `arm_length`, `biceps`, `length`) VALUES ('$user_id','$bust','$waist','$hips','$armhole','$shoulder','$arm_length','$biceps','$length')");

if($result){
    header("Location:UserInfoAd.php");
    exit();
} else {
    die(mysqli_error($con));
}
}

else{
    die(mysqli_error($con));
}
}
?>