<?php
include 'connection.php';
session_start();




function fetchPendingOrders() {
    global $con;
    $query = "SELECT * FROM uniqueorders WHERE order_status ='pending'";
    $result = mysqli_query($con, $query);
    return $result;
}




function updateOrderStatus($orderId, $status, $price = null) {
    global $con;
    $query = "UPDATE uniqueorders SET order_status = '$status'";
    if ($price !== null) {
        $query .= ", price = '$price'";
    }
    $query .= " WHERE Order_Id = $orderId";
    $result = mysqli_query($con, $query);
    return $result;
}

// Function to delete cancelled order
function deleteOrder($orderId) {
    global $con;
    $query = "DELETE FROM uniqueorders WHERE Order_Id = $orderId";
    $result = mysqli_query($con, $query);
    return $result;
}


$pendingOrders = fetchPendingOrders();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = $_POST['order_id'];
    $action = $_POST['action'];
   
    if ($action == 'approve') {
        $status = 'Approved';
   
        if (isset($_POST['price']) && !empty($_POST['price'])) {
            $price = $_POST['price'];
            $_SESSION['payment']="ha";

$sql="SELECT * FROM `uniqueorders` WHERE Order_Id=$orderId";
$final1=mysqli_query($con,$sql);
$final=mysqli_fetch_array($final1);
$name=$final['name'];
$receiver =$final['email'];
$subject = "Order Confirm!";
$body = "We're on it.
Hey $name,
This is just a quick email to say we've received your order.
Once everything is confirmed and ready to ship, please check your account! 
Your shipping ETA applies from the time you receive that email, which should be about one working day from now. We'll follow up as quickly as possible!
In the meantime, if you have any questions, send us an email at ayenyeinthu232@gmail.com and we'll be happy to help.
Best regards, Romanc#"; 
$sender = "From:ayenyeinthu239@gmail.com";
if(mail($receiver, $subject, $body, $sender)){
    echo "Email sent successfully to $receiver";
}else{
    echo "Sorry, failed while sending mail!";
}

              

        } else {
           
            header("Location: {$_SERVER['PHP_SELF']}?error=Price not set");
            
            exit();
        }
        
        if (updateOrderStatus($orderId, $status, $price)) {
           
            echo "Order $action successfully!";
        
            header("Location: {$_SERVER['PHP_SELF']}");
            exit();
        } else {
         
            echo "Error updating order status!";
        }
    
    
    
    
    
    
    
      }elseif ($action == 'cancel') {
        $status = 'Cancelled';
        $sql="SELECT * FROM `uniqueorders` WHERE Order_Id=$orderId";
        $final1=mysqli_query($con,$sql);
        $final=mysqli_fetch_array($final1);
    $receiver =$final['email'];
    $subject = "Order Failed";
    $body = "Unfortunately, your order could not be processed at this time. Please try again later."; 
    $sender = "From:ayenyeinthu239@gmail.com";
    if(mail($receiver, $subject, $body, $sender)){
        echo "Email sent successfully to $receiver";
    }else{
        echo "Sorry, failed while sending mail!";
    }
    
        if (deleteOrder($orderId)) {
           
            echo "Order $action successfully!";
            
            header("Location: {$_SERVER['PHP_SELF']}");
            exit();
        } else {
            // Error deleting order
            echo "Error deleting order!";
        }
    }}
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
        <h2>Designer Dashboard</h2>
        <div class="row mt-4">
            <div class="container">
                <div class="row">
                <?php if (mysqli_num_rows($pendingOrders) > 0) { ?>
    <?php while ($order = mysqli_fetch_assoc($pendingOrders)) { ?>
      
        <div class="col-md-12"> <!-- Adjusted for a wider card -->
            <div class="card mb-4"> <!-- Removed max-width for full width within the column -->
            <?php 
$odid = $order['Dress_Id'];
$ouid = $order['User_Id'];
$q = mysqli_query($con, "SELECT * FROM `uniquedesign` WHERE id=$odid AND user_id=$ouid");

$n=mysqli_num_rows($q);
for($i=0;$i<$n;$i++){
  $dressDetail = mysqli_fetch_assoc($q);

?>

                <div class="row g-0">
                    <div class="col-md-6">
                        <img src="<?php echo "UniqueImg/".$dressDetail['front_image']; ?>" class="img-fluid rounded-start" alt="Dress Front Image" style="width: 100%; height:100%;">
                    </div>
                    <div class="col-md-6">
                        <img src="<?php echo "UniqueImg/".$dressDetail['back_image']; ?>" class="img-fluid rounded-start" alt="Dress Back Image" style="width: 100%; height: 100%;">
                    </div>
                </div>
                <!-- Text content row -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <h5 class="card-title">Order #<?php echo $order['Order_Id']; ?></h5>
                            <p class="card-text">Dress ID: <?php echo $order['Dress_Id']; ?></p>
                            <p class="card-text">Customer: <?php echo $order['name']; ?></p>
                            <p class="card-text">Email: <?php echo $order['email']; ?></p>
                            <p class="card-text">Phone: <?php echo $order['phone']; ?></p>
                            <p class="card-text">Address: <?php echo $order['address']; ?></p>
                            <p class="card-text">City: <?php echo $order['city']; ?></p>
                            
                        </div>
                        <div class="col-md-4">
                        <h5 class="card-title">Design Details</h5>
                          
                            <p class="card-text">Color: <?php echo $dressDetail['color']; ?></p>
                            <p class="card-text">Fabric: <?php echo $dressDetail['fabric']; ?></p>
                            <p class="card-text">Embellishment: <?php echo $dressDetail['embellishment']; ?></p>
                            <p class="card-text">Silhouette: <?php echo $dressDetail['silhouette']; ?></p>
                            <p class="card-text">Length: <?php echo $dressDetail['length']; ?></p>
                            <p class="card-text">Neckline: <?php echo $dressDetail['neckline']; ?></p>
                            <p class="card-text">Straps_Sleeves: <?php echo $dressDetail['straps_sleeves']; ?></p>
                            <p class="card-text">Back_style: <?php echo $dressDetail['back_style']; ?></p>
                            <p class="card-text">Fully_Line: <?php echo $dressDetail['fully_lined']; ?></p>
                            <p class="card-text">Built-in-bra: <?php echo $dressDetail['bra']; ?></p>
                            <p class="card-text">Note: <?php echo $dressDetail['notes']; ?></p>
                          
                          </div>
                        <div class="col-md-4">
                        <h5 class="card-title">Body Chart</h5>
                        <p class="card-text">Bust: <?php echo $order['bust']; ?></p>
                            <p class="card-text">Waist: <?php echo $order['waist']; ?></p>
                            <p class="card-text">Hips: <?php echo $order['hips']; ?></p>
                            <p class="card-text">Armhole: <?php echo $order['armhole']; ?></p>
                            <p class="card-text">Shoulder: <?php echo $order['shoulder']; ?></p>
                            <p class="card-text">Arm Length:: <?php echo $order['arm_length']; ?></p>
                       <p class="card-text">Biceps: <?php echo $order['biceps']; ?></p>
                       <p class="card-text">Length: <?php echo $order['length']; ?></p>
                          
                            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                                <input type="hidden" name="order_id" value="<?php echo $order['Order_Id']; ?>">
                                <div class="form-group">
                                    <label for="price">Price:</label>
                                    <input type="text" class="form-control" id="price" name="price">
                                </div>
                                <button type="submit" class="btn btn-success" name="action" value="approve">Approve</button>
                                <button type="submit" class="btn btn-danger" name="action" value="cancel">Cancel</button>
                            </form>
                       
                </div> 
            </div>
      
          </div>
        <?php }} ?>
<?php } else { ?>
   
    <div class="col-md-12">
        <div class="alert alert-info" role="alert">
            No pending orders.
        </div>
    </div>
<?php }?>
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
