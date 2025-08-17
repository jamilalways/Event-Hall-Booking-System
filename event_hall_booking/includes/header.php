


<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Event & Hall Booking</title>
  <link rel="stylesheet" href="/css/style.css"> <!-- or adjust your path -->
  <style>
    /* Navbar */
    .navbar {
      background-color: #0057b7;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      margin: 0 12px;
      font-weight: bold;
    }

    .navbar a:hover {
      text-decoration: underline;
    }

    .navbar .nav-links {
      display: flex;
      align-items: center;
    }
    .delete-button {
  background-color: #e74c3c;
  color: white;
  border: none;
  padding: 8px 12px;
  margin-top: 10px;
  font-size: 14px;
  border-radius: 6px;
  cursor: pointer;
}

.delete-button:hover {
  background-color: #c0392b;
}

.edit-button {
  background-color: #3498db;
  color: white;
  padding: 6px 12px;
  text-decoration: none;
  display: inline-block;
  margin-top: 10px;
  border-radius: 5px;
  font-size: 14px;
}

.edit-button:hover {
  background-color: #2980b9;
}

  </style>
  
</head>
<body>

<div class="navbar">
  
  <div><a href="index.php"> Event Booking</a></div>
  <div class="nav-links">
    <a href="view_halls.php"> View Halls</a>
    <a href="cart.php"> Cart</a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="dashboard.php"> Dashboard</a>
      <a href="logout.php"> Logout</a>
    <?php else: ?>
      <a href="login.php"> Login</a>
      <a href="register.php"> Register</a>
    <?php endif; ?>
  </div>
</div>
