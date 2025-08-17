<?php
include 'includes/db.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Handle image upload
    $profileImage = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['profile_image']['tmp_name'];
        $fileName = $_FILES['profile_image']['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed)) {
            $uploadDir = 'uploads/profile_images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = uniqid('profile_', true) . '.' . $fileExt;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmp, $destPath)) {
                $profileImage = $newFileName;
            } else {
                $message = "<p style='color:red;'>Failed to upload profile image.</p>";
            }
        } else {
            $message = "<p style='color:red;'>Invalid file type. Allowed: jpg, jpeg, png, gif.</p>";
        }
    }

    if (empty($message)) {
        if ($role === 'customer') {
            $check = $conn->prepare("SELECT id FROM customers WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $message = "<p style='color:red;'>Email already registered as customer.</p>";
            } else {
                $stmt = $conn->prepare("INSERT INTO customers (name, email, phone, password, profile_image) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $email, $phone, $password, $profileImage);
                if ($stmt->execute()) {
                    $message = "<p style='color:green;'>Customer registered successfully. <a href='login.php'>Login here</a>.</p>";
                } else {
                    $message = "<p style='color:red;'>Failed to register customer.</p>";
                }
            }
        } elseif ($role === 'owner') {
            $check = $conn->prepare("SELECT id FROM owners WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $message = "<p style='color:red;'>Email already registered as owner.</p>";
            } else {
                $stmt = $conn->prepare(query: "INSERT INTO owners (name, email, phone, password, profile_image) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $email, $phone, $password, $profileImage);
                if ($stmt->execute()) {
                    $message = "<p style='color:green;'>Owner registered successfully. <a href='login.php'>Login here</a>.</p>";
                } else {
                    $message = "<p style='color:red;'>Failed to register owner.</p>";
                }
            }
        } else {
            $message = "<p style='color:red;'>Invalid role selected.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .register-container {
      max-width: 500px;
      margin: 50px auto;
      padding: 30px;
      background: #fff;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      border-radius: 10px;
      text-align: center;
    }

    .register-container h2 {
      margin-bottom: 25px;
    }

    .register-container input,
    .register-container select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 15px;
    }

    .register-container button {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
    }

    .register-container button:hover {
      background: #0056b3;
    }

    .message {
      margin-top: 10px;
      font-size: 15px;
    }

    .back-home-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #555;
      color: #fff;
      border-radius: 8px;
      text-decoration: none;
      transition: background-color 0.3s ease;
      font-weight: 500;
    }

    .back-home-btn:hover {
      background-color: #333;
    }
    .register-container h2{
      color:#007bff;
    }
    
  </style>
</head>
<body>

<div class="register-container">
  <h2>Registration</h2>
  <div class="message"><?php echo $message; ?></div>

  <form method="post" enctype="multipart/form-data">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="text" name="phone" placeholder="Phone Number" required>
  <input type="password" name="password" placeholder="Password" required>
  <input type="file" id="profile_image" name="profile_image" accept="image/*" required>

  <select name="role" required>
    <option value="">-- Select Role --</option>
    <option value="customer">Customer</option>
    <option value="owner">Owner</option>
  </select>

  <button type="submit">Register</button>
</form>


  <!-- Back to Home Button -->
  <a href="index.php" class="back-home-btn">← Back to Home</a>
</div>

</body>
</html>
