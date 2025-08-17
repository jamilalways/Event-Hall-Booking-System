<?php
session_start();
include 'includes/db.php';

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<?php include 'includes/header.php'; ?>

<style>
  .bookings-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  }
  .message-box {
    background: #ffe5e5;
    color: #b00020;
    padding: 12px 16px;
    border-left: 5px solid #b00020;
    border-radius: 8px;
    margin-bottom: 20px;
    font-weight: 500;
  }
  .booking-item {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    border-bottom: 1px solid #ddd;
    padding-bottom: 15px;
  }
  .booking-item img {
    width: 120px;
    height: 90px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 20px;
  }
  .booking-info h3 {
    margin: 0;
    font-size: 20px;
    color: #0057b7;
  }
  .booking-info p {
    margin: 4px 0;
    color: #444;
  }
  .no-bookings {
    text-align: center;
    color: #888;
    font-size: 18px;
    margin-top: 40px;
  }
  .cancel-btn {
    margin-top: 10px;
    padding: 8px 14px;
    background-color: #e3342f;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
  }
  .cancel-btn:hover {
    background-color: #cc1f1a;
  }
</style>

<div class="bookings-container">
  <h2>Your Bookings </h2>

  <?php if (!empty($_SESSION['message'])): ?>
    <div class="message-box">
      <?= htmlspecialchars($_SESSION['message']) ?>
      <?php unset($_SESSION['message']); ?>
    </div>
  <?php endif; ?>

  <?php
  // Select only bookings NOT cancelled
  $sql = "SELECT b.id AS booking_id, b.status, h.*, e.event_name
          FROM bookings b
          JOIN halls h ON b.hall_id = h.id
          JOIN events e ON b.event_id = e.id
          WHERE b.customer_id = ?
            AND b.status != 'Cancelled'
          ORDER BY b.id DESC";

  $stmt = $conn->prepare($sql);
  if (!$stmt) {
      echo "<p class='no-bookings'>Error preparing statement.</p>";
      exit;
  }
  $stmt->bind_param("i", $user_id);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result && $result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
  ?>
      <div class="booking-item">
        <img src="uploads/hall_images/<?php echo htmlspecialchars($row['image']); ?>" alt="Hall Image">
        <div class="booking-info">
          <h3><?php echo htmlspecialchars($row['name']); ?></h3>
          <p><strong>Event:</strong> <?php echo htmlspecialchars($row['event_name']); ?></p>
          <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
          <p><strong>Capacity:</strong> <?php echo (int)$row['capacity']; ?></p>
          <p><strong>Price:</strong> ৳ <?php echo number_format($row['price'], 2); ?></p>

          <p>
            <strong>Status:</strong>
            <?php
            $status = $row['status'];
            if ($status === 'Approved') {
                echo '<span style="color: green; font-weight: bold;">Accepted</span>';
            } elseif ($status === 'Cancelled') {
                echo '<span style="color: red; font-weight: bold;">Cancelled</span>';
            } else {
                echo '<span style="color: orange; font-weight: bold;">Pending</span>';
            }
            ?>
          </p>

          <form action="cancel_booking.php" method="post" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
            <input type="hidden" name="booking_id" value="<?php echo (int)$row['booking_id']; ?>">
            <button type="submit" class="cancel-btn">Cancel Booking</button>
          </form>
        </div>
      </div>
  <?php
      endwhile;
  else:
  ?>
    <p class="no-bookings">You haven't booked any halls yet.</p>
  <?php
  endif;
  $stmt->close();
  ?>
</div>

<?php include 'includes/footer.php'; ?>
