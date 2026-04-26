<?php
session_start();
include 'connection.php';
if(isset($_POST['update']))
{
$id=$_GET['updateId'];
$productCode=$_POST['productCode'];
$productName=$_POST['productName'];
$fabric = $_POST['fabric'];
$embellishment = $_POST['embellishment'];
$silhouette = $_POST['silhouette'];
$length=$_POST['length'];
$neckline=$_POST['neckline'];
$straps_sleeves=$_POST['straps_sleeves'];
$back_style=$_POST['back_style'];
$fully_lined=$_POST['fully_lined'];
$bra=$_POST['bra'];
$color=$_POST['color'];
$color1=$_POST['color1'];
$color2=$_POST['color2'];
$price=$_POST['price'];
$new_image=$_FILES['image']['name'];
$old_image=$_POST['image_old'];
if($new_image!=''){
    $update_filename=$new_image;
    if(file_exists("ImgUploads/".$_FILES['image']['name'])){
        $filename=$_FILES['image']['name'];
      
        header('location:editimg.php');
      }
    
    
}
else {
    $update_filename=$old_image;
}
$query="UPDATE `design` SET `Product_Code`='$productCode',`Product_Name`='$productName',`Fabric`='$fabric',`Embellishment`='$embellishment',`Silhouette`='$silhouette',`Length`='$length',`Color`='$color',`Color1`='$color1',`Color2`='$color2',`Neckline`='$neckline',`Straps_Sleeves`='$straps_sleeves',`Back_Style`='$back_style',`Fully_Lined`='$fully_lined',`Built_In_Bra`='$bra',`Price`='$price',`Image`='$update_filename' WHERE Product_Code='$id'";
$sql=mysqli_query($con,$query);
if($sql)
{
    if($_FILES['image']['name']!='')
    {
        move_uploaded_file($_FILES['image']['tmp_name'],"ImgUploads/".$_FILES['image']['name']);
        unlink("ImgUploads/".$old_image);
    }

header("Location:showImageDesigner.php");
}
else{

header("Location:editimg.php");
}}