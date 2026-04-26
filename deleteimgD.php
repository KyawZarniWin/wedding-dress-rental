
<?php
include 'connection.php';
if(isset($_GET['productCode']))
{
$id=$_GET['productCode'];
$delete=mysqli_query($con,"DELETE FROM design WHERE Product_Code=$id");
if($delete){

   header("Location:showImageDesignerD.php");
}

}else {
   echo "Error deleting measurements: " . mysqli_error($con);
   }



?>