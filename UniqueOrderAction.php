<?php
session_start();

    // Include the connection file
    include 'connection.php';
    



    if(isset($_POST['order'])) {
        $id=$_SESSION['id'];
        $did=$_GET['did'];
         $name = $_POST['name'];
         $email = $_POST['email'];
         $phone = $_POST['phno'];
         $address = $_POST['address'];
         $city=$_POST['city'];
         $bust = $_POST['bust'];
         $waist = $_POST['waist'];
         $hips = $_POST['hips'];
         $armhole = $_POST['armhole'];
         $shoulder= $_POST['shoulder'];
         $arm_length = $_POST['arm_length'];
         $biceps = $_POST['biceps'];
         $length = $_POST['length'];

         $img=mysqli_query($con,"select front_image,back_image from uniquedesign where id=$did and user_id=$id");
         $r=mysqli_fetch_array($img);
         $Fimage=$r["front_image"];
        $Bimage=$r["back_image"];
         $order_status ='pending'; 
     
         if(insertOrder($id,$did,$name, $email, $phone, $address,$city, $bust,$waist,$hips,$armhole,$shoulder,$arm_length,$biceps,$length, $order_status,$Fimage,$Bimage)) {
            echo '<script>alert("Your order has been reviewed by our team. You\'ll receive an email shortly with further details. Stay tuned!");</script>';
            echo '<script>window.location.replace("index.php");</script>';
         } else {
             echo "Failed to place order. Please try again.";
         }
     }
     
    function insertOrder($id,$did,$name, $email, $phone, $address,$city, $bust,$waist,$hips,$armhole,$shoulder,$arm_length,$biceps,$length, $order_status,$Fimage,$Bimage ) {
        global $con;
        $query1 = "INSERT INTO `uniqueorders` (`User_Id`, `Dress_Id`, `name`, `email`, `phone`, `address`, `city`, `bust`, `waist`, `hips`, `armhole`, `shoulder`, `arm_length`, `biceps`, `length`, `Order_Status`,`frontImg`,`backImg`) VALUES ('$id', '$did', '$name', '$email', '$phone', '$address', '$city', '$bust', '$waist', '$hips', '$armhole', '$shoulder', '$arm_length', '$biceps', '$length', '$order_status','$Fimage','$Bimage')";

        $result1 = mysqli_query($con, $query1);
        return $result1;
    }
    
    // Function to fetch pending orders for the designer dashboard
    function fetchPendingOrders() {
        global $con;
        $query2 = "SELECT * FROM orders WHERE order_status='pending'";
        $result2 = mysqli_query($con, $query2);
        return $result2;
    }
   
    function approveOrder($order_id){
        global $con;
        $query3 = "UPDATE orders SET order_status = 'approved' WHERE id = $order_id";
        $result3 = mysqli_query($con, $query3);
        return $result3;
    }
   
   
    // Handle designer approval
    if(isset($_POST['approve'])) {
        $order_id = $_POST['order_id'];
        if(approveOrder($order_id)) {
            echo "Order approved successfully.";
           
        } else {
            echo "Failed to approve order.";
        }
    }
    
    // Fetch pending orders for designer dashboard
    $pendingOrders = fetchPendingOrders();
    ?>
    


