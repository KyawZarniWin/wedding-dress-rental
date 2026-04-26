<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/css/mdb.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
   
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
</nav>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
  <div class="container mt-4">
    <h2>User Personal Info</h2>
    <form method="post" action="update.php">
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="md-form">
            <input type="text" id="username" name="username" class="form-control">
            <label for="username">Username</label>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="md-form">
            <input type="text" id="phone" name="phone" class="form-control">
            <label for="phone">Phone No</label>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="md-form">
            <input type="text" id="address" name="address" class="form-control">
            <label for="address">Address</label>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="md-form">
            <input type="text" id="city" name="city" class="form-control">
            <label for="city">City</label>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="md-form">
            <input type="email" id="email" name="email" class="form-control">
            <label for="email">Email</label>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <div class="md-form">
            <input type="password" id="password" name="password" class="form-control">
            <label for="password">Password</label>
          </div>
        </div>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.4/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.19.1/js/mdb.min.js"></script>
</body>
</html>
