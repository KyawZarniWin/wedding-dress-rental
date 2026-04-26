<?php
include 'connection.php';

if(isset($_POST['submit'])){
   $id=$_GET['upId'];
    $name=$_POST['name'];
    $phno=$_POST['phno'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $sql="UPDATE users SET username='$name', Phone_No='$phno', UserAddress='$address', City='$city', email='$email', UserPassword='$password' WHERE id=$id";

    
$result=mysqli_query($con,$sql);
if($result){
   header("Location:UserInfoAd.php");
    
}
else{
    die(mysqli_error($con));
}
}?>