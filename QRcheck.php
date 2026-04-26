<?php
include 'connection.php';
session_start();
function sendMail($payId){
global $con;
    $query = "SELECT OrderID FROM payments WHERE PaymentID = $payId";
    $order1= mysqli_query($con, $query);
    $order=mysqli_fetch_array($order1);
    $orderid=$order['OrderID'];
    $sql="SELECT * FROM `uniqueorders` WHERE Order_Id=$orderid";
    $final1=mysqli_query($con,$sql);
    $final=mysqli_fetch_array($final1);
$receiver =$final['email'];
$subject = "Payment Complete";
$body = "Your payment has been successfully processed. Thanks a lot for choosing our website!"; 
$sender = "From:ayenyeinthu239@gmail.com";
if(mail($receiver, $subject, $body, $sender)){
    echo "Email sent successfully to $receiver";
}else{
    echo "Sorry, failed while sending mail!";
}
}


function sendFailMail($payId){
    global $con;
        $query = "SELECT OrderID FROM payments WHERE PaymentID = $payId";
        $order1= mysqli_query($con, $query);
        $order=mysqli_fetch_array($order1);
        $orderid=$order['OrderID'];
        $sql="SELECT * FROM `uniqueorders` WHERE Order_Id=$orderid";
        $final1=mysqli_query($con,$sql);
        $final=mysqli_fetch_array($final1);
    $receiver =$final['email'];
    $subject = "Payment Failed";
    $body = "Unfortunately, your payment could not be processed at this time. Please try again later."; 
    $sender = "From:ayenyeinthu239@gmail.com";
    if(mail($receiver, $subject, $body, $sender)){
        echo "Email sent successfully to $receiver";
    }else{
        echo "Sorry, failed while sending mail!";
    }
    }



function fetchPendingOrders() {
    global $con;
    $query = "SELECT * FROM payments WHERE Status ='checking'";
    $result = mysqli_query($con, $query);
    return $result;
}


function updateOrderStatus($payId, $status) {
    global $con;
    $query = "UPDATE payments SET Status = '$status' WHERE PaymentID = $payId";
    $result = mysqli_query($con, $query);
    return $result;
}



$pendingOrders = fetchPendingOrders();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payId = $_POST['payid'];
    $action = $_POST['action'];
    
 
    if ($action == 'approve') {
        $status = 'checked';
        sendMail($payId);unset($_SESSION['payment']);
   
    } elseif ($action == 'cancel') {
        $status = 'cancelled';
  
        sendFailMail($payId);unset($_SESSION['payment']);
    }
    
    if (updateOrderStatus($payId, $status)) {
       
        echo "$action successfully!";
     
        header("Location: {$_SERVER['PHP_SELF']}");
        exit();
    } else {
    
        echo "Error updating order status!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Designer Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
.circle-container {
  margin-top: 30px;
}

.neumorphic-card {
  border: none;
  background: #f0f0f0;
  box-shadow: 5px 5px 15px #c8c8c8, -5px -5px 15px #ffffff;
  height: 100%;
}

.neumorphic-circle {
  width: 150px;
  height: 150px;
  border-radius: 50%;
  background: #f0f0f0;
  box-shadow: 5px 5px 15px #c8c8c8, -5px -5px 15px #ffffff;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  margin: auto;
  transition: all 0.3s ease;
}

.neumorphic-circle:hover {
  box-shadow: inset 5px 5px 15px #c8c8c8, inset -5px -5px 15px #ffffff;
}

.neumorphic-circle h3 {
  margin-bottom: 5px;
}

.neumorphic-circle span {
  font-size: 24px;
  font-weight: bold;
  color: #333;
}

h2{
    margin-top:60px;
}


  .sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 100;
    padding: 48px 0 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
  }

  .profile-image {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    margin-bottom: 10px;
  }

  .sidebar-sticky {
    position: relative;
    top: 0;
    height: calc(100vh - 48px);
    padding-top: .5rem;
    overflow-x: hidden;
    overflow-y: auto; /* Scrollable contents if viewport is shorter than content. */
  }

  .table-container {
    margin-top: 60px; /* Adjust according to your sidebar height */
  }

  /* Updated button styles */
  .table-container .btn {
    margin-right: 5px;
    background-color: white; /* Set button background color */
    color: black; /* Set button text color */
    border: 1px solid black; /* Add border for better visibility */
  }

  /* Change button color on hover */
  .table-container .btn:hover {
    background-color:#DEDEDE; /* Change background color on hover */
    color: white; /* Change text color on hover */
  }
  .table-container .btn .fas {
    color: blue; /* Change color to blue */
  }
  .table-container .btn-success a {
    color: blue; /* Change text color to blue */
    text-decoration: none; /* Remove underline */
  }

  /* Change "Add" button color on hover */
  .table-container .btn-success:hover {
    background-color: #DEDEDE;
  }
  .submenu {
  display: none;
}

.submenu.show {
  display: block;
}
.submenu a:hover {
  text-decoration:none;
}

</style>
</head>

<body>

<nav class="col-md-2 d-none d-md-block bg-light sidebar">
  <div class="sidebar-sticky">
    <div class="profile text-center">
    <h3>Romanc#</h3>
      <p>Welcome!</p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link active" href="designerDash.php">
          Dashboard <span class="sr-only">(current)</span>
        </a>
      </li>
     
      <li class="nav-item">
        <a class="nav-link submenu-toggle" href="#">
          Designer Info
        </a>
        <ul class="submenu">
          <li><a href="designerDashboard.php">Personal Info</a></li>
          <li><a href="showImageDesignerD.php">Design Info</a></li>
          <li><a href="test2.php">Customize Design Info</a></li>
          <li><a href="QRcheck.php">Payment Checking</a></li>
          <li><a href="orderHis.php">Order History</a></li>
        </ul>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logout.php">
         Log out
        </a>
      </li>
    </ul>
  </div>
</nav>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
        <h2>Payment Checking</h2>
        <div class="row mt-4">
        <div class="container">
    <div class="row">
        <?php if (mysqli_num_rows($pendingOrders) > 0) { ?>
            <?php while ($pay = mysqli_fetch_assoc($pendingOrders)) { ?>
                <div class="col-md-6">
                    <div class="card mb-3">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="<?php echo "paymentQR/".$pay['PaymentQR'];?>" alt="PaymentQR" class="img-fluid">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">PaymentId #<?php echo $pay['PaymentID']; ?></h5>
                                    <p class="card-text">User Id: <?php echo $pay['UserID']; ?></p>
                                    <p class="card-text">Payment Name: <?php echo $pay['PaymentName']; ?></p>
                                    <p class="card-text">Payment Method: <?php echo $pay['PaymentMethod']; ?></p>
                                    <!-- Display other order details here -->
                                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                        <input type="hidden" name="payid" value="<?php echo $pay['PaymentID']; ?>">
                                        <button type="submit" class="btn btn-success" name="action" value="approve">Approve</button>
                                        <button type="submit" class="btn btn-danger" name="action" value="cancel">Cancel</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-md-12">
                <div class="alert alert-info" role="alert">
                  No Payment!
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</div>
    </main>
    <script>
document.addEventListener("DOMContentLoaded", function(){
  var submenuToggle = document.querySelectorAll('.submenu-toggle');
  submenuToggle.forEach(function(item) {
    item.addEventListener('click', function(e) {
      e.preventDefault();
      var submenu = item.nextElementSibling;
      submenu.classList.toggle('show');
    });
  });
});
</script>

  
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
