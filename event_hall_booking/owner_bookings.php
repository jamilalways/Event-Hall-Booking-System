<?php
include 'includes/db.php';
session_start();

// Only owner can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Requests - Owner</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .container {
      max-width: 1000px;
      margin: 30px auto;
      padding: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }
    .booking-card {
      border: 1px solid #ddd;
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      background: #f9f9f9;
    }
    .booking-card h3 {
      margin: 0;
      color: #0057b7;
    }
    .booking-card p {
      margin: 6px 0;
    }
    .status {
      font-weight: bold;
      margin-top: 10px;
    }
    .status.pending { color: orange; }
    .status.approved { color: green; }
    .status.cancelled { color: red; }
    form {
      display: inline-block;
      margin-top: 10px;
    }
    button {
      padding: 6px 12px;
      border: none;
      background: #0057b7;
      color: white;
      border-radius: 6px;
      cursor: pointer;
    }
    button.cancel {
      background: #cc0000;
    }
  </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
  <h2>Customer Booking Requests</h2>

  <?php
  $sql = "SELECT b.id AS booking_id, b.status,
                 e.event_name, e.event_date,
                 c.name AS customer_name, c.email AS customer_email,
                 h.name AS hall_name, h.location, h.price,
                 p.trx_id
          FROM bookings b
          JOIN customers c ON b.customer_id = c.id
          JOIN halls h ON b.hall_id = h.id
          JOIN events e ON b.event_id = e.id
          LEFT JOIN payments p ON b.id = p.booking_id
          WHERE h.owner_id = ?
          ORDER BY e.event_date DESC";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $owner_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
  ?>
    <div class="booking-card">
      <h3><?php echo htmlspecialchars($row['hall_name']); ?> </h3>
      <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
      <p><strong>Price:</strong> ৳ <?php echo number_format($row['price'], 2); ?></p>
      <p><strong>Event:</strong> <?php echo htmlspecialchars($row['event_name']); ?></p>
      <p><strong>Event Date:</strong> <?php echo $row['event_date']; ?></p>
      <p><strong>Customer:</strong> <?php echo htmlspecialchars($row['customer_name']); ?> (<?php echo $row['customer_email']; ?>)</p>
      <p><strong>Transaction ID:</strong> <?php echo !empty($row['trx_id']) ? htmlspecialchars($row['trx_id']) : 'N/A'; ?></p>
      <p class="status <?php echo strtolower($row['status']); ?>">Status: <?php echo ucfirst($row['status']); ?></p>

      <?php if (strtolower($row['status']) === 'pending'): ?>
        <form method="post" action="update_booking_status.php">
          <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
          <button type="submit" name="action" value="approve"> Approve</button>
          <button type="submit" name="action" value="cancel" class="cancel"> Cancel</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endwhile; else: ?>
    <p style="text-align:center; color: gray;">No booking requests yet.</p>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
