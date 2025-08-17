<?php
include 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<?php if (isset($_SESSION['message'])): ?>
  <p style="text-align: center; color: green; font-weight: bold;">
    <?php 
      echo $_SESSION['message']; 
      unset($_SESSION['message']); 
    ?>
  </p>
<?php endif; ?>

<style>
  .cart-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    background-color: #fff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
  }

  .cart-hall {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
  }

  .cart-hall img {
    width: 120px;
    height: 90px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 20px;
  }

  .cart-info h3 {
    margin: 0;
    font-size: 20px;
    color: #0057b7;
  }

  .cart-info p {
    margin: 4px 0;
    color: #444;
  }

  .empty {
    text-align: center;
    color: #888;
    font-size: 18px;
    margin-top: 40px;
  }

  .remove-btn {
    margin-left: 20px;
    margin-top:20px;
    padding: 6px 12px;
    background-color: #dc3545;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
  }

  .remove-btn:hover {
    background-color: #b02a37;
  }

  form {
    text-align: left;
    margin-top: 20px;
    font-family: Arial, sans-serif;
  }

  input[type="date"],
  input[type="text"],
  select {
    padding: 10px;
    font-size: 16px;
    border: 2px solid #ccc;
    border-radius: 5px;
    margin-top: 5px;
    width: 100%;
  }

  .cart-button {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 5px;
    margin-top: 15px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .cart-button:hover {
    background-color: #218838;
  }
</style>

<div class="cart-container">
  <h2>Your Cart </h2>

  <?php
  if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
      echo "<p class='empty'> Your cart is empty.</p>";
  } else {
      $ids = implode(',', array_map('intval', $_SESSION['cart']));
      $sql = "SELECT * FROM halls WHERE id IN ($ids)";
      $result = $conn->query($sql);

      $total = 0;
      while ($hall = $result->fetch_assoc()):
          $total += $hall['price'];
  ?>
      <div class="cart-hall">
        <img src="uploads/hall_images/<?php echo htmlspecialchars($hall['image']); ?>" alt="Hall Image">
        <div class="cart-info">
          <h3><?php echo htmlspecialchars($hall['name']); ?></h3>
          <p><strong>Location:</strong> <?php echo htmlspecialchars($hall['location']); ?></p>
          <p><strong>Price:</strong> ৳ <?php echo number_format($hall['price'], 2); ?></p>
          <!-- Removed Available Date -->
        </div>
        <form method="post" action="remove_from_cart.php">
          <input type="hidden" name="hall_id" value="<?php echo $hall['id']; ?>">
          <button type="submit" class="remove-btn"> Remove</button>
        </form>
      </div>
  <?php endwhile; ?>

    <div style="margin-top: 30px; text-align: left; font-size: 18px;">
      <strong>Total Cost: ৳ <?php echo number_format($total, 2); ?></strong>
    </div>

    <!-- Booking and Payment Form -->
    <form method="post" action="confirm_booking.php">
      <label><strong>Event Name:</strong></label>
      <input type="text" name="event_name" placeholder="e.g. Wedding, Birthday" required><br><br>

      <label><strong>Event Date:</strong></label>
      <input type="date" name="event_date" required><br><br>

      <label><strong>Payment Method:</strong></label>
      <select name="method" required>
        <option value="">-- Select Payment Method --</option>
        <option value="Bkash">Bkash</option>
        <option value="Nagad">Nagad</option>
        <option value="Cash">Cash</option>
      </select><br><br>

      <label><strong>Transaction ID:</strong></label>
      <input type="text" name="trx_id" placeholder="Enter TrxID" required><br><br>

      <input type="hidden" name="amount" value="<?php echo $total; ?>">

      <button type="submit" class="cart-button"> Confirm Booking & Pay</button>
    </form>

  <?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
