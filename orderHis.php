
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
        <h2>Order History</h2>
        <div class="row mt-4">
            <div class="container">
                <div class="row">
          
                <?php
include 'connection.php';




$q="SELECT uniqueorders.*, payments.*
FROM uniqueorders
INNER JOIN payments ON uniqueorders.Dress_Id = payments.DesignID 
                    AND uniqueorders.Order_Id = payments.OrderID 
                    AND uniqueorders.User_Id = payments.UserID
WHERE payments.Status = 'checked';
";

$sql=mysqli_query($con,$q);
if($sql){
$n=mysqli_num_rows($sql);

for($i=0;$i<$n;$i++){
$order=mysqli_fetch_array($sql);
   
?>
      



        <div class="col-md-12"> <!-- Adjusted for a wider card -->
            <div class="card mb-4"> <!-- Removed max-width for full width within the column -->
   
<?php  if($order['frontImg'] && $order['backImg']){?>
                <div class="row g-0">
                    <div class="col-md-6">
                        <img src="<?php echo "UniqueImg/".$order['frontImg']; ?>" class="img-fluid rounded-start" alt="Dress Front Image" style="width: 100%; height:100%;">
                    </div>
                    <div class="col-md-6">
                        <img src="<?php echo "UniqueImg/".$order['backImg']; ?>" class="img-fluid rounded-start" alt="Dress Back Image" style="width: 100%; height: 100%;">
                    </div>
                </div><?php  }?>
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
                            <?php if($order['Color']){ ?><p class="card-text">Color: <?php echo  $order['Color']; ?></p><?php }?>
                            <p class="card-text">Amount: <?php echo $order['Amount']; ?></p>
                            
                        </div>
                        <?php  if($order['frontImg'] && $order['backImg']){?>
                        <div class="col-md-4">
                        <h5 class="card-title">Design Details</h5>
                        
                  <?php 
                  $did=$order['Dress_Id'];$user=$order['User_Id'];
                  $sql2="select * from uniquedesign where id=$did and user_id=$user";
                  $r=mysqli_query($con,$sql2);
                  $row=mysqli_fetch_array($r);
                  ?>



                          <p class="card-text">Color: <?php echo  $row['color']; ?></p>
                            <p class="card-text">Fabric: <?php echo  $row['fabric']; ?></p>
                            <p class="card-text">Embellishment: <?php echo $row['embellishment']; ?></p>
                            <p class="card-text">Silhouette: <?php echo $row['silhouette']; ?></p>
                            <p class="card-text">Length: <?php echo $row['length']; ?></p>
                            <p class="card-text">Neckline: <?php echo $row['neckline']; ?></p>
                            <p class="card-text">Straps_Sleeves: <?php echo $row['straps_sleeves']; ?></p>
                            <p class="card-text">Back_style: <?php echo $row['back_style']; ?></p>
                            <p class="card-text">Fully_Line: <?php echo $row['fully_lined']; ?></p>
                            <p class="card-text">Built-in-bra: <?php echo $row['bra']; ?></p>
                            <p class="card-text">Note: <?php echo $row['notes']; ?></p>
                           
                         <?php   ?>


                          </div>
                        
                          <?php }?>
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
                           
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php }}else { ?>

   

                        <div class="col-md-12">
                            <div class="alert alert-info" role="alert">
                                No orders.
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
