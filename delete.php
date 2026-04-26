<?php
include 'connection.php';
if(isset($_GET['deId']))
{
$id=$_GET['deId'];
$deleteMeasurement=mysqli_query($con,"DELETE FROM measurements WHERE user_id = $id");
if($deleteMeasurement){
$result=mysqli_query($con,"delete from users where id=$id");
if($result){
   header("Location:UserInfoAd.php");
}
else {
die(mysqli_error($con));
}
}else {
   echo "Error deleting measurements: " . mysqli_error($con);
   }}



?>