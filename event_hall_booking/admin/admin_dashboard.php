<?php
include 'includes/db.php';
session_start();

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/admin_dashboard.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="admin-container">
  <h2>🛠 Admin Dashboard</h2>

  <!-- Quick Links -->
  <p>
    <a href="admin_view_bookings.php" class="btn">📅 All Bookings</a>
    <a href="view_halls.php" class="btn">🏢 All Halls</a>
  </p>

  <h3>All Users</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Role</th>
      <th>Actions</th>
    </tr>
    <?php
      $sql = "SELECT * FROM users";
      $result = $conn->query($sql);
      while ($user = $result->fetch_assoc()):
    ?>
    <tr>
      <td><?= $user['id'] ?></td>
      <td><?= htmlspecialchars($user['name']) ?></td>
      <td><?= htmlspecialchars($user['email']) ?></td>
      <td><?= $user['role'] ?></td>
      <td>
        <?php if ($user['role'] === 'customer'): ?>
          <form method="post" action="promote_user.php" style="display:inline;">
            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
            <button class="promote">⬆ Promote</button>
          </form>
        <?php endif; ?>
        <form method="post" action="reset_password.php" style="display:inline;">
          <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
          <button class="reset">🔑 Reset</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>
