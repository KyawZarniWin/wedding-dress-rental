<?php
include 'connection.php';
session_start();
if (isset($_POST['submit'])) {
    $name = $_SESSION['name'];
    $phno = $_SESSION['phno'];
    $address = $_SESSION['address'];
    $city = $_SESSION['city'];
    $email = $_SESSION['email'];
    $password = $_SESSION['password']; 
    $bust = $_POST['bust'];
    $waist = $_POST['waist'];
    $hips = $_POST['hips'];
    $armhole = $_POST['armhole'];
    $shoulder= $_POST['shoulder'];
    $arm_length = $_POST['arm_length'];
    $biceps = $_POST['biceps'];
    $length = $_POST['length'];
    
    $stmt = $con->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['emailforcheck']='111';
        header('Location: login.php');
        exit();
    } else {
        // Email does not exist, proceed with insertion
        $stmt = $con->prepare("INSERT INTO `users`(`username`, `Phone_No`, `UserAddress`, `City`, `email`, `UserPassword`) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $phno, $address, $city, $email, $password);
        if ($stmt->execute()) {
            $user_id = $con->insert_id;
            $_SESSION["id"] = $user_id;

            // Insert measurements...
            $stmt = $con->prepare("INSERT INTO `measurements`(`user_id`, `bust`, `waist`, `hips`, `armhole`, `shoulder`, `arm_length`, `biceps`, `length`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiiiiiii", $user_id, $bust, $waist, $hips, $armhole, $shoulder, $arm_length, $biceps, $length);
            if ($stmt->execute()) {
                header("Location: index.php");
                exit();
            } else {
                die("Error inserting measurements: " . $stmt->error);
            }
        } else {
            die("Error inserting user: " . $stmt->error);
        }
    }
}
?>
