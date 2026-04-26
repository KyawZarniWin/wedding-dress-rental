<?php
include 'connection.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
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
        <a class="nav-link active" href="adminDash.php">
          Dashboard <span class="sr-only">(current)</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link submenu-toggle" href="#">
          User Info
        </a>
        <ul class="submenu">
          <li><a href="userInfoAd.php">Personal Info</a></li>
          <li><a href="adminbody.php">Body Chart</a></li>
        </ul>
      </li>
      <li class="nav-item">
        <a class="nav-link submenu-toggle" href="#">
          Designer Info
        </a>
        <ul class="submenu">
          <li><a href="designer.php">Personal Info</a></li>
          <li><a href="showImage.php">Design Info</a></li>
         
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
  
<button class="btn btn-primary float-right mr-3 mt-3"><a href="insertImage.php" class='text-light' style="text-decoration:none;"><i class="fas fa-plus"></i> Add</a></button>
  <h2>Design Info</h2>
  <div class="row mt-4">
  <?php
include 'connection.php';

$query = "SELECT * FROM design"; 
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $productCode = $row['Product_Code'];
        $productName=$row['Product_Name'];
        $fabric = $row['Fabric'];
        $embellishment = $row['Embellishment'];
        $silhouette = $row['Silhouette'];
        $length=$row['Length'];
        $neckline=$row['Neckline'];
        $straps_sleeves=$row['Straps_Sleeves'];
        $back_style=$row['Back_Style'];
        $fully_lined=$row['Fully_Lined'];
        $bra=$row['Built_In_Bra'];
        $color=$row['Color'];
        $color1=$row['Color1'];
        $color2=$row['Color2'];
        $price=$row['Price'];
        $imageURL = $row['Image'];
?>
        
        

    <div class="col-md-12 mb-4">
    <div class="card neumorphic-card">
        <div class="card-body d-flex align-items-center">
            <!-- Left side: Image -->
            <div class="mr-3">
                <img src="<?php echo "ImgUploads/".$imageURL;?>" alt="Product Image" class="img-fluid" style="max-width: 200px;">
            </div>
            <!-- Right side: Information -->
            <div class="d-flex flex-column">
                <h5 class="card-title mb-2">Product Code: <?php echo $productCode; ?></h5>
                <div class="d-flex">
                    <div>
                        <p class="card-text">Product Name: <?php echo $productName;?></p>
                        <p class="card-text">Embellishment: <?php echo $embellishment; ?></p>
                        <p class="card-text">Length: <?php echo $length;?></p>
                        <p class="card-text">Neckline: <?php echo $neckline; ?></p>
                        <p class="card-text">Fully Lined: <?php echo $fully_lined; ?></p>
                        <p class="card-text">Color: <?php echo $color."/".$color1."/".$color2; ?></p>
                        <a href="editimg.php?productCode=<?php echo $productCode; ?>" class="btn btn-primary mt-3">Edit</a>
                    </div>
                    <div class="ml-4">
                        <p class="card-text">Fabric: <?php echo $fabric;?></p>
                        <p class="card-text">Silhouette: <?php echo $silhouette; ?></p>
                        <p class="card-text">Straps & Sleeves: <?php echo $straps_sleeves; ?></p>
                        <p class="card-text">Back Style: <?php echo $back_style;?></p>
                        <p class="card-text">Built-In Bra: <?php echo $bra; ?></p>
                        <p class="card-text">Price: <?php echo $price."$"; ?></p>
                        <a href="deleteimg.php?productCode=<?php echo $productCode; ?>" class="btn btn-primary mt-3">Delete</a>
                    </div>
                </div>
             

            </div>
        </div>
    </div>
</div>

<?php
    }
} else {
    echo "No data found.";
}
?>



    
   
   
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
