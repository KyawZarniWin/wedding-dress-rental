<?php
session_start();
include 'connection.php';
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
    background-color: #DEDEDE;}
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
    <?php

$id=$_GET['productCode'];
$query = "SELECT * FROM design where Product_Code='$id'";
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
        
    <h2>Product Information</h2>
    <div class="row mt-4">
        <!-- Left side of the form -->
        <div class="col-md-6">
            <form action="imageUpdateActionD.php?updateId=<?php echo $id;?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="productCode">Product Code</label>
                    <input type="text" class="form-control" name="productCode" value='<?php echo $productCode;?>'/>
                </div>
                <div class="form-group">
                    <label for="productName">Product Name</label>
                    <input type="text" class="form-control" name="productName" value='<?php echo $productName;?>'/>
                </div>
                <div class="form-group">
                    <label for="fabric">Fabric</label>
                    <input type="text" class="form-control" name="fabric" value='<?php echo $fabric;?>'/>
                </div>
                <div class="form-group">
                    <label for="embellishment">Embellishment</label>
                    <input type="text" class="form-control" name="embellishment" value='<?php echo $embellishment;?>'/>
                </div>
                <div class="form-group">
                    <label for="silhouette">Silhouette</label>
                    <input type="text" class="form-control" name="silhouette" value='<?php echo $silhouette;?>'/>
                </div>
                <div class="form-group">
                    <label for="color">Color1</label>
                    <input type="text" class="form-control" name="color" value='<?php echo $color;?>'/>
                </div>
               
                <div class="form-group">
                    <label for="color">Color2</label>
                    <input type="text" class="form-control" name="color1" value='<?php echo $color2;?>'/>
                </div>
                <div class="form-group">
                    <label for="image">Image</label>
                    <input type="file" class="form-control" name="image"/>
                    <input type="hidden" class="form-control" name="image_old" value='<?php echo $imageURL;?>'/>
                    <img src="<?php echo "ImgUploads/".$imageURL;?>" alt="Product Image" class="img-fluid" style="max-width: 150px;">
                  </div>
        </div>
        <!-- Right side of the form -->
        <div class="col-md-6">
            <div class="form-group">
                <label for="length">Length</label>
                <input type="text" class="form-control" name="length" value='<?php echo $length;?>'/>
            </div>
            <div class="form-group">
                <label for="neckline">Neckline</label>
                <input type="text" class="form-control" name="neckline" value='<?php echo $neckline;?>'/>
            </div>
            <div class="form-group">
                <label for="straps_sleeves">Straps & Sleeves</label>
                <input type="text" class="form-control" name="straps_sleeves" value='<?php echo $straps_sleeves;?>'/>
            </div>
            <div class="form-group">
                <label for="back_style">Back Style</label> 
                <input type="text" class="form-control" name="back_style" value='<?php echo $back_style;?>'/>
            </div>
            <div class="form-group">
                <label for="fully_lined">Fully Lined</label>
                <input type="text" class="form-control" name="fully_lined" value='<?php echo $fully_lined;?>'/>
            </div>
            <div class="form-group">
                <label for="bra">Built-In Bra</label>
                <input type="text" class="form-control" name="bra" value='<?php echo $bra;?>'/>
            </div>
            <div class="form-group">
                    <label for="color">Color3</label>
                    <input type="text" class="form-control" name="color2" value='<?php echo $color1;?>'/>
                </div>
            <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" class="form-control" name="price" value='<?php echo $price;?>'/>
                </div>
            <div class="col-md-12">
                <button type="submit" name="update" class="btn btn-primary float-right">Submit</button>
            </div>
            </form>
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
