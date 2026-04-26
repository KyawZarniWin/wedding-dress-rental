<?php
include 'connection.php';

if(isset($_POST['submit'])){
   $id=$_GET['upId'];
   $m_id=$_POST['measurement_id'];
   $name=$_POST['name'];
   $bust=$_POST['bust'];
    $waist=$_POST['waist'];
    $hips=$_POST['hips'];
    $armhole=$_POST['armhole'];
    $shoulder=$_POST['shoulder'];
    $arm_length=$_POST['arm_length'];
    $biceps=$_POST['biceps'];
    $length=$_POST['length'];
  mysqli_query($con,"UPDATE users set username='$name' where id=$id");
    $sql="UPDATE `measurements` SET `bust`='$bust',`waist`='$waist',`hips`='$hips',`armhole`='$armhole',`shoulder`='$shoulder',`arm_length`='$arm_length',`biceps`='$biceps',`length`='$length' WHERE id=$m_id";
    
$result=mysqli_query($con,$sql);
if($result){
   header("Location:adminbody.php");
    
}
else{
    die(mysqli_error($con));
}
}?>