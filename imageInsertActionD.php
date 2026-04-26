<?php

include 'connection.php';
if(isset($_POST['submit']))

{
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
$image=$_FILES['image']['name'];

$query="INSERT INTO `design`(`Product_Code`,`Product_Name`, `Fabric`, `Embellishment`, `Silhouette`, `Length`,`Color`,`Color1`,`Color2`, `Neckline`, `Straps_Sleeves`, `Back_Style`, `Fully_Lined`, `Built_In_Bra`, `Price`, `Image`) VALUES ('$productCode','$productName','$fabric','$embellishment','$silhouette','$length','$color','$color1','$color2','$neckline','$straps_sleeves','$back_style','$fully_lined','$bra','$price','$image')";
$sql=mysqli_query($con,$query);
if ($sql) {
    move_uploaded_file($_FILES["image"]["tmp_name"],"ImgUploads/".$_FILES['image']['name']);
  header("Location:showImageDesignerD.php");
  
} else {
    echo "Data not inserted successfully!";

}

mysqli_close($con);
}


?>