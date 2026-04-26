<?php
session_start();
include "connection.php";
$id=$_SESSION['id'];
$did=$_GET["did"];

if(isset($_POST["sub"]))
{
    $name=$_SESSION["namefororder"];
    $phone=$_SESSION["phnofororder"];
    $address=$_SESSION["addressfororder"];
    $city=$_SESSION["cityfororder"];
    $email=$_SESSION["emailfororder"];
    $color=$_SESSION["colorfororder"];
    $price=$_SESSION["pricefororder"];
    $bust=$_POST['bust'];
    $waist=$_POST['waist'];
    $hips=$_POST['hips'];
    $armhole=$_POST['armhole'];
    $shoulder=$_POST['shoulder'];
    $arm_length=$_POST['arm_length'];
    $biceps=$_POST['biceps'];
    $length=$_POST['length'];
$order_status="Approved";


function insertOrder($id,$did,$color,$name, $email, $phone, $address,$city, $bust,$waist,$hips,$armhole,$shoulder,$arm_length,$biceps,$length, $order_status,$price) {
    global $con;
    $query1 = "INSERT INTO `uniqueorders` (`User_Id`, `Dress_Id`, `Color`, `name`, `email`, `phone`, `address`, `city`, `bust`, `waist`, `hips`, `armhole`, `shoulder`, `arm_length`, `biceps`, `length`, `Order_Status`,`Price`) VALUES ('$id', '$did','$color', '$name', '$email', '$phone', '$address', '$city', '$bust', '$waist', '$hips', '$armhole', '$shoulder', '$arm_length', '$biceps', '$length', '$order_status','$price')";

    $result1 = mysqli_query($con, $query1);
    return $result1;
}

     
if(insertOrder($id,$did,$color,$name, $email, $phone, $address,$city, $bust,$waist,$hips,$armhole,$shoulder,$arm_length,$biceps,$length, $order_status,$price)) {
 
} else {
    echo "Failed to place order. Please try again.";
}

}



$result=mysqli_query($con,"select * from uniqueorders where User_Id=$id");
$num= mysqli_num_rows($result);
for($i=0;$i<$num;$i++){
$user=mysqli_fetch_array($result);
$id=$user["User_Id"];

          }
?>

<!DOCTYPE html>
<html lang="en" class="no-js" >
<head>

  
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
   <style> 
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif
}

.container {
    margin: 30px auto;
}

.container .card {
    width: 100%;
    box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    background: #fff;
    border-radius: 0px;
}

body {
    background: #eee
}



.btn.btn-primary {
    background-color: #ddd;
    color: black;
    box-shadow: none;
    border: none;
    font-size: 20px;
    width: 100%;
    height: 100%;
}

.btn.btn-primary:focus {
    box-shadow: none;
}

.container .card .img-box {
    width: 80px;
    height: 50px;
}

.container .card img {
    width: 100%;
    object-fit: fill;
}

.container .card .number {
    font-size: 24px;
}

.container .card-body .btn.btn-primary .fab.fa-cc-paypal {
    font-size: 32px;
    color: #3333f7;
}

.fab.fa-cc-amex {
    color: #1c6acf;
    font-size: 32px;
}

.fab.fa-cc-mastercard {
    font-size: 32px;
    color: red;
}

.fab.fa-cc-discover {
    font-size: 32px;
    color: orange;
}

.c-green {
    color: green;
}

.box {
    height: 40px;
    width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #ddd;
}

.btn.btn-primary.payment {
    background-color: #1c6acf;
    color: white;
    border-radius: 0px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 24px;
}


.form__div {
    height: 50px;
    position: relative;
    margin-bottom: 24px;
}

.form-control {
    width: 100%;
    height: 45px;
    font-size: 14px;
    border: 1px solid #DADCE0;
    border-radius: 0;
    outline: none;
    padding: 2px;
    background: none;
    z-index: 1;
    box-shadow: none;
}

.form__label {
    position: absolute;
    left: 16px;
    top: 10px;
    background-color: #fff;
    color: #80868B;
    font-size: 16px;
    transition: .3s;
    text-transform: uppercase;
}

.form-control:focus+.form__label {
    top: -8px;
    left: 12px;
    color: #1A73E8;
    font-size: 12px;
    font-weight: 500;
    z-index: 10;
}

.form-control:not(:placeholder-shown).form-control:not(:focus)+.form__label {
    top: -8px;
    left: 12px;
    font-size: 12px;
    font-weight: 500;
    z-index: 10;
}

.form-control:focus {
    border: 1.5px solid #1A73E8;
    box-shadow: none;
}
.back-button {
    position: absolute;
    top: 20px;
    left: 20px;
    z-index: 9999;
    text-align:center; /* Ensure it's above other elements */
}

/* Optional styles for button */
.back-button button {
   
    border: 1px solid #000000;
   padding:10px;
    font-size: 20px;
    cursor: pointer;
}
.container {
    margin: 78px auto;
}
</style>
</head>
<body>

<div class="container">
        
<div class="back-button">
    <button type="button" onclick="goBack()">Back</button>
</div>
        <div class="row">
        <div class="col-lg-4 mb-lg-0 mb-3">
    <div class="card p-3">
        <div class="row">
            <!-- Left side (image) -->
            <div class="col-md-4">
                <div class="img-box">
                    <img src="kpay1.png" width="100px" height="90px" alt="">
                </div>
            </div>
            <!-- Right side (text) -->
            <div class="col-md-8">
                <div>
                    <small><span class="fw-bold">KBZ Pay</span></small>
                </div>
                <div class="number">
                    <label class="fw-bold">09-261714102</label>
                </div>
                <div>
                    <small><span class="fw-bold">Name:</span> <span>Aye Nyein Thu</span></small>
                </div>
            </div>
        </div>
    </div>
</div>

            <div class="col-lg-4 mb-lg-0 mb-3">
    <div class="card p-3">
        <div class="row">
            <!-- Left side (image) -->
            <div class="col-md-4">
                <div class="img-box">
                    <img src="w.png" width="100px" height="90px" alt="">
                </div>
            </div>
            <!-- Right side (text) -->
            <div class="col-md-8">
                <div>
                    <small><span class="fw-bold">WAve Money Pay</span></small>
                </div>
                <div class="number">
                    <label class="fw-bold">09-261714102</label>
                </div>
                <div>
                    <small><span class="fw-bold">Name:</span> <span>Aye Nyein Thu</span></small>
                </div>
            </div>
        </div>
    </div>
</div>

            <div class="col-lg-4 mb-lg-0 mb-3">
    <div class="card p-3">
        <div class="row">
            <!-- Left side (image) -->
            <div class="col-md-4">
                <div class="img-box">
                    <img src="aya1.png" width="100px" height="90px" alt="">
                </div>
            </div>
            <!-- Right side (text) -->
            <div class="col-md-8">
                <div>
                    <small><span class="fw-bold">AYA Pay</span></small>
                </div>
                <div class="number">
                    <label class="fw-bold">09-261714102</label>
                </div>
                <div>
                    <small><span class="fw-bold">Name:</span> <span>Aye Nyein Thu</span></small>
                </div>
            </div>
        </div>
    </div>
</div>






            <div class="col-12 mt-4">
                <div class="card p-3">
                    <p class="mb-0 fw-bold h4">Romanc#</p>
                </div>
            </div>
            <div class="col-12">
                <div class="card p-3">
                    <div class="card-body border p-0">
                       
                        
                    </div>
                    <div class="card-body border p-0">
                        <p>
                            <a class="btn btn-primary p-2 w-100 h-100 d-flex align-items-center justify-content-between"
                                data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="true"
                                aria-controls="collapseExample">
                                <span class="fw-bold">Your Order Payment</span>
                                <span class="">
                                    <span class="fab fa-cc-amex"></span>
                                    <span class="fab fa-cc-mastercard"></span>
                                    <span class="fab fa-cc-discover"></span>
                                </span>
                            </a>
                        </p>
                        <div class="collapse show p-3 pt-0" id="collapseExample">
                            <div class="row">
                                <div class="col-lg-5 mb-lg-0 mb-3">
                                    <p class="h4 mb-0">Order Details</p>
                                    <p class="mb-0"><span class="fw-bold">Name: </span><span class="c-green"><?php echo $user['name'];?></span>
                                    </p>
                                    <p class="mb-0">
                                        <span class="fw-bold">Email: </span>
                                        <span class="c-green"><?php echo $user['email'];?></span>
                                    </p>
                                    <p class="mb-0">
                                        <span class="fw-bold">Phone No: </span>
                                        <span class="c-green"><?php echo $user['phone'];?></span>
                                    </p>
                                    
                                    <p class="mb-0">
                                        <span class="fw-bold">Adddress:</span>
                                        <span class="c-green"><?php echo $user['address'];?></span>
                                    </p>
                                    <p class="mb-0">
                                        <span class="fw-bold">City:</span>
                                        <span class="c-green"><?php echo $user['city'];?></span>
                                    </p>
                                    <p class="mb-0">
                                        <span class="fw-bold">Price: </span>
                                        <span class="c-green"><?php echo $user['Price'];?></span>
                                    </p>
                                    </div>     
                                <div class="col-lg-7">
                                    <form action="paymentTestOrder.php" method="post" class="form" enctype="multipart/form-data">
                                        <div class="row">
                                            

                                            <div class="col-6">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" " name="paymethod" required>
                                                    <label for="" class="form__label">Your Payment Method</label>
                                                </div>
                                            </div>

                                            <div class="col-6">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" " name="payname" required>
                                                    <label for="" class="form__label">Your Payment Name</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                            <div class="form__div">

<label for="fileInput" class="custom-file-upload" required>Upload your E-Receipt</label>
<input type="file" id="payqr" name="payqr" placeholder=" ">
<span id="fileNameDisplay"></span>
                                          
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <input class="btn btn-primary w-100" name="submit" type="submit" value="submit">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
   
<?php
if(isset($_POST['submit']))
{

$payname=$_POST['payname'];
$paymethod=$_POST['paymethod'];
$payqr=$_FILES['payqr']['name'];
$orderid=$user['Order_Id'];
$userid=$user['User_Id'];
$dressid=$user['Dress_Id'];
$amount=$user['Price'];
$status='checking';
$query="INSERT INTO `payments`(`OrderID`, `UserID`, `DesignID`,  `Amount`, `PaymentMethod`, `PaymentName`, `PaymentQR`, `Status`) VALUES ('$orderid','$userid','$dressid','$amount','$paymethod','$payname','$payqr','$status')";
$sql=mysqli_query($con,$query);

if ($sql) {
   
    if (move_uploaded_file($_FILES["payqr"]["tmp_name"], "paymentQR/".$_FILES['payqr']['name'])) {
        
        echo "<script>alert('Thank you. Our team will check your payment and send you email after that.'); window.location.href='index.php';</script>";
       exit();
    } else {
        echo "Failed to move the uploaded file to the destination folder.";
    }
} else {
    echo "Data not inserted successfully!";
}}
?>
<script>
    function goBack() {
        if (confirm("Are you sure you want to cancel your order?")) {
            window.location.href = 'index.php';
            }
        }
    
</script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

</body>
</html>