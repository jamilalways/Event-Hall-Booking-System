<?php
include 'includes/db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Event & Hall Booking System</title>
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/view_hall.css" />
  <style>
    /* Header */
    .header-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #0057b7;
      padding: 10px 20px;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .header-logo img {
      height: 60px;
      border-radius: 5px;
      cursor: pointer;
    }
    .header-buttons a {
      margin-left: 10px;
      padding: 8px 15px;
      background: #008cba;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s;
    }
    .header-buttons a:hover {
      background: #005f8b;
    }

    /* Banner */
    .banner {
      background: linear-gradient(to right, #0057b7, #008cba);
      color: white;
      text-align: center;
      padding: 20px 20px;
      padding-bottom: 30px;
    }
    .banner h1 {
      font-size: 35px;
      margin-bottom: 10px;
    }
    .banner p {
      font-size: 1.2rem;
      max-width: 600px;
      margin: 0 auto;
    }

    /* Footer */
    footer {
      background-color: #1a67b9ff;
      color: white;
      text-align: center;
      padding: 20px 10px;
      margin-top: 40px;
      position: relative;
    }
    footer p {
      margin: 0;
      font-size: 14px;
    }
    footer .footer-links {
      margin-bottom: 10px;
    }
    footer .footer-links a {
      color: white;
      margin: 0 8px;
      text-decoration: none;
      font-size: 14px;
      transition: color 0.3s;
    }
    footer .footer-links a:hover {
      color: #ffcc00;
    }
  </style>
</head>
<body>

<div class="form-container homepage-container">

  <!-- Header -->
  <header class="header-container">
    <div class="header-logo">
      <a href="index.php"> <img src="uploads/logo.jpeg" alt="EventReserve Logo"></a>
    </div>
    <div class="header-buttons">
      <a href="register.php">Register</a>
      <a href="login.php">Login</a>
    </div>
  </header>

  <!-- Banner Section -->
  <section class="banner">
    <h1>Welcome to EventReserve</h1>
    <p>Find and book your perfect venue easily.</p>
  </section>

  <!-- Hall Listings -->
  <section style="margin-top: 20px;">
    <div class="halls-container">
      <?php
      // Updated query (removed available_date column)
      $result = $conn->query("SELECT * FROM halls");
      if ($result->num_rows > 0):
        while ($hall = $result->fetch_assoc()):
      ?>
      <div class="hall-card">
        <img src="uploads/hall_images/<?php echo htmlspecialchars($hall['image']); ?>" alt="Hall Image">
        <div class="info">
          <h3><?php echo htmlspecialchars($hall['name']); ?></h3>
          <p><strong>Location:</strong> <?php echo htmlspecialchars($hall['location']); ?></p>
          <p><strong>Capacity:</strong> <?php echo (int)$hall['capacity']; ?> people</p>
          <p class="price">৳ <?php echo number_format($hall['price'], 2); ?></p>
          <p><?php echo nl2br(htmlspecialchars($hall['description'])); ?></p>

          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
            <form action="add_to_cart.php" method="post">
              <input type="hidden" name="hall_id" value="<?php echo $hall['id']; ?>">
              <button type="submit" class="cart-button">🛒 Add to Cart</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
      <?php
        endwhile;
      else:
        echo "<p style='text-align:center;'>No halls available.</p>";
      endif;
      ?>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date('Y'); ?> Event & Hall Booking System. All Rights Reserved.</p>
  </footer>
</div>

</body>
</html>
