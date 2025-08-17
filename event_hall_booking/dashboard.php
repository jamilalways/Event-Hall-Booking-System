<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$profileImage = 'default.png';
$userId = $_SESSION['user_id'];
$role = $_SESSION['role'];

$stmt = $conn->prepare(
    $role === 'owner'
        ? "SELECT profile_image FROM owners WHERE id = ?"
        : "SELECT profile_image FROM customers WHERE id = ?"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->bind_result($image);
if ($stmt->fetch() && $image) {
    $profileImage = $image;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Event Booking</title>
  <style>
    :root {
      --bg-light: #f9fcff;
      --bg-dark: #121212;
      --text-light: #333;
      --text-dark: #e0e0e0;
      --card-bg-light: white;
      --card-bg-dark: #1f1f1f;
      --sidebar-light: #fff;
      --sidebar-dark: #1a1a1a;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: var(--bg-light);
      color: var(--text-light);
      transition: 0.3s ease;
    }

    body.dark {
      background: var(--bg-dark);
      color: var(--text-dark);
    }

    .top-bar {
      display: flex;
      justify-content: flex-end;
      padding: 15px 30px;
      background-color: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    body.dark .top-bar {
      background-color: #1c1c1c;
    }

    .top-bar a,
    .top-bar button {
      margin-left: 15px;
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 8px;
      background: #007bff;
      color: white;
      font-weight: 500;
      transition: 0.3s;
      border: none;
      cursor: pointer;
    }

    .top-bar a:hover,
    .top-bar button:hover {
      background: #0056b3;
    }

    .logout-btn { background: #dc3545 !important; }
    .logout-btn:hover { background: #a71d2a !important; }

    .dashboard-wrapper {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 260px;
      background: var(--sidebar-light);
      padding: 30px 20px;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
      transition: background 0.3s;
    }

    body.dark .sidebar {
      background: var(--sidebar-dark);
    }

    .sidebar img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #007bff;
      margin-bottom: 15px;
    }

    .sidebar h3, .sidebar p {
      margin: 0;
    }

    .sidebar a {
      display: block;
      text-decoration: none;
      margin: 10px 0;
      padding: 10px 15px;
      border-radius: 6px;
      transition: 0.3s;
      color: #007bff;
      background: rgba(255, 255, 255, 1);
    }

    body.dark .sidebar a {
      background: #333;
      color: #66b2ff;
    }

    .main-content {
      flex-grow: 1;
      padding: 40px;
      background: var(--bg-light);
    }

    body.dark .main-content {
      background: var(--bg-dark);
    }

    .card-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background: var(--card-bg-light);
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: 0.3s;
    }

    body.dark .card {
      background: var(--card-bg-dark);
    }

    .card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }

    .card-content {
      padding: 15px;
    }

    .card-content h4 {
      margin: 0 0 8px;
      color: #007bff;
    }

    .card-content p {
      margin: 4px 0;
      font-size: 14px;
    }

    @media (max-width: 768px) {
      .dashboard-wrapper {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        text-align: center;
      }
      .main-content {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="top-bar">
  <button onclick="toggleMode()">Night Mode</button>
  <a href="dashboard.php"> Dashboard</a>
  <a href="edit_profile.php"> Edit Profile</a>
  <a href="logout.php" class="logout-btn"> Logout</a>
</div>

<div class="dashboard-wrapper">
  <div class="sidebar">
    <img src="uploads/profile_images/<?php echo htmlspecialchars($profileImage); ?>" alt="Profile Image">
    <h3><?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
    <p><?php echo ucfirst($role); ?></p>

    <?php if ($role === 'owner'): ?>
      <a href="add_hall.php"> Add Hall</a>
      <a href="view_halls.php"> My Halls</a>
      <a href="owner_bookings.php"> Customer Bookings</a>
    <?php elseif ($role === 'customer'): ?>
      <a href="view_halls.php"> View Halls</a>
      <a href="my_bookings.php"> My Bookings</a>
    <?php endif; ?>
  </div>

  <div class="main-content">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

    <?php if ($role === 'owner'): ?>
      <h3>Your Halls</h3>
      <div class="card-container">
        <?php
        $stmt = $conn->prepare("SELECT name, location, price FROM halls WHERE owner_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
        ?>
        <div class="card">
          <div class="card-content">
            <h4><?php echo htmlspecialchars($row['name']); ?></h4>
            <p>Location: <?php echo htmlspecialchars($row['location']); ?></p>
            <p>Price: ৳<?php echo htmlspecialchars($row['price']); ?></p>
          </div>
        </div>
        <?php endwhile; else: ?>
          <p>You haven't added any halls yet.</p>
        <?php endif; $stmt->close(); ?>
      </div>

    <?php elseif ($role === 'customer'): ?>
      <h3>Your Bookings</h3>
      <div class="card-container">
        <?php
        $stmt = $conn->prepare("
          SELECT b.id AS booking_id, b.status, b.created_at AS booking_date,
                 h.name AS hall_name, h.location, h.image,
                 e.event_name, e.event_date
          FROM bookings b
          JOIN halls h ON b.hall_id = h.id
          JOIN events e ON b.event_id = e.id
          WHERE b.customer_id = ? AND b.status != 'Cancelled'
          ORDER BY b.created_at DESC
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0):
          while ($row = $result->fetch_assoc()):
        ?>
        <div class="card">
          <div class="card-content">
            <h4><?php echo htmlspecialchars($row['hall_name']); ?></h4>
            <p><strong>Event:</strong> <?php echo htmlspecialchars($row['event_name']); ?></p>
            <p><strong>Event Date:</strong> <?php echo date("F j, Y", strtotime($row['event_date'])); ?></p>
            <p><strong>Booked On:</strong> <?php echo date("F j, Y, g:i a", strtotime($row['booking_date'])); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
            <p><strong>Status:</strong> 
              <?php 
                if ($row['status'] === 'Approved') {
                  echo '<span style="color: green; font-weight: bold;">Approved</span>';
                } elseif ($row['status'] === 'Pending') {
                  echo '<span style="color: orange; font-weight: bold;">Pending</span>';
                } else {
                  echo htmlspecialchars($row['status']);
                }
              ?>
            </p>
          </div>
        </div>
        <?php endwhile; else: ?>
          <p>You haven't booked any halls yet.</p>
        <?php endif; $stmt->close(); ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
  function toggleMode() {
    document.body.classList.toggle('dark');
    localStorage.setItem('mode', document.body.classList.contains('dark') ? 'dark' : 'light');
  }

  // Load saved mode on page load
  window.onload = () => {
    if (localStorage.getItem('mode') === 'dark') {
      document.body.classList.add('dark');
    }
  };
</script>

</body>
</html>
