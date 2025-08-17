<?php
include 'includes/db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Event Booking</title>
  <link rel="stylesheet" href="css/login.css">
  <style>
    .back-btn {
      display: inline-block;
      margin-top: 15px;
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
    }
    .back-btn:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Login to Your Account</h2>

    <?php
    $error = '';

    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role']; // customer or owner

        if ($role === 'customer') {
            $stmt = $conn->prepare("SELECT * FROM customers WHERE email = ?");
        } elseif ($role === 'owner') {
            $stmt = $conn->prepare("SELECT * FROM owners WHERE email = ?");
        } else {
            $error = "❌ Invalid role selected.";
        }

        if (isset($stmt)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email']; // ✅ Added line
                $_SESSION['role'] = $role;
                header("Location: dashboard.php");
                exit;
            } else {
                $error = " Invalid email or password.";
            }
        }
    }

    if (!empty($error)) {
        echo "<p class='error-msg'>$error</p>";
    }
    ?>

    <form method="post">
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="password" name="password" placeholder="Password" required>

      <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="customer">Customer</option>
        <option value="owner">Owner</option>
      </select>

      <button class="btn" type="submit" name="login">Login</button>
    </form>

    <p>Don't have an account? <a href="register.php">Register</a></p>
    <a href="index.php" class="back-btn">← Back to Home</a>
  </div>

</body>
</html>
