<?php

$con= mysqli_connect("localhost","root","","mydb");
if (!$con) {
    die("Something went wrong;");
}

$sql="select * from designer where id=1";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_array($result);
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
        <a class="nav-link" href="#">
         Log out
        </a>
      </li>
    </ul>
  </div>
</nav>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <h2>Designer Personal Info</h2>
  <div class="row">
    <div class="col-md-12">
      <div class="card neumorphic-card">
        <div class="card-body row">
          <!-- Left side of the form -->
          <div class="col-md-6">
            <form>
              <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" name="name" value="<?php echo $row['name'];?>" readonly/>
              </div>
              <div class="form-group">
                <label for="gender">Gender</label>
                <input type="text" class="form-control" name="gender" value="<?php echo $row['gender'];?>" readonly/>
              </div>
              <div class="form-group">
                <label for="birth">Birthday</label>
                <input type="text" class="form-control" name="birth" value="<?php echo $row['birth'];?>" readonly/>
              </div>
              <div class="form-group">
              <label for="Email">Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo $row['email'];?>" readonly/>
             </div>
             <div class="form-group">
              <label for="password">Password</label>
              <input type="password" class="form-control" name="password" value="<?php echo $row['password'];?>" readonly/>
             </div>
            </form>
          </div>
          <!-- Right side of the form -->
          <div class="col-md-6">
            <form action="designerUpdate.php" method="POST">
              <div class="form-group">
                <label for="phno">Phone Number</label>
                <input type="text" class="form-control" name="phno" value="<?php echo $row['phone'];?>" readonly/>
              </div>
              <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" name="address" value="<?php echo $row['address'];?>" readonly/>
              </div>
              <div class="form-group">
                <label for="city">City</label>
                <input type="text" class="form-control" name="city" value="<?php echo $row['city'];?>" readonly/>
              </div>
              <div class="form-group">
                <label for="exyear">Experience Years</label>
                <input type="number" class="form-control" name="exyear" value="<?php echo $row['experience_years'];?>" readonly/>
              </div>
              <div class="form-group">
                <label for="country">Country</label>
                <input type="text" class="form-control" name="country" value="<?php echo $row['country'];?>" readonly/>
              </div>
              <div class="col-md-12">
            <button type="submit" name="submit" class="btn btn-primary float-right">Edit</button>
          </div>
            </form>
          </div>
          
        </div>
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
