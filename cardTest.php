<?php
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
</style>
</head>
<body>

<nav class="col-md-2 d-none d-md-block bg-light sidebar">
  <div class="sidebar-sticky">
    <div class="profile text-center">
      <img src="profile.png" alt="Profile Image" class="profile-image">
      <p>Admin</p>
    </div>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link active" href="#">
          Dashboard <span class="sr-only">(current)</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">
          Users
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">
          Settings
        </a>
      </li>
    </ul>
  </div>
</nav><main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <h2>User Personal Info</h2>
  <div class="row">
    <div class="col-md-4">
      <div class="card neumorphic-card">
        <div class="card-body">
          <h5 class="card-title">Total Users</h5>
          <p class="card-text">
            <?php
              $result = mysqli_query($con, "SELECT COUNT(*) AS totalUsers FROM users");
              $data = mysqli_fetch_assoc($result);
              echo $data['totalUsers'];
            ?>
          </p>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card neumorphic-card">
        <div class="card-body">
          <h5 class="card-title">Total Orders</h5>
          <p class="card-text">
          <?php
              $result = mysqli_query($con, "SELECT COUNT(*) AS totalUsers FROM users");
              $data = mysqli_fetch_assoc($result);
              echo $data['totalUsers'];
            ?>
          </p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card neumorphic-card">
        <div class="card-body">
          <h5 class="card-title">Total Designs</h5>
          <p class="card-text">
          <?php
              $result = mysqli_query($con, "SELECT COUNT(*) AS totalUsers FROM users");
              $data = mysqli_fetch_assoc($result);
              echo $data['totalUsers'];
            ?>
          </p>
        </div>
      </div>
    </div>
  </div>
  <div class="row mt-4">
    <div class="col-md-4 offset-md-2">
      <div class="card neumorphic-card">
      <h5 class="card-title">Total Designs</h5>
        <div class="card-body">
        <?php
              $result = mysqli_query($con, "SELECT COUNT(*) AS totalUsers FROM users");
              $data = mysqli_fetch_assoc($result);
              echo $data['totalUsers'];
            ?>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card neumorphic-card">
      <h5 class="card-title">Total Designs</h5>
        <div class="card-body">
        <?php
              $result = mysqli_query($con, "SELECT COUNT(*) AS totalUsers FROM users");
              $data = mysqli_fetch_assoc($result);
              echo $data['totalUsers'];
            ?>
        </div>
      </div>
    </div>
    
  </div>
</main>




<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
