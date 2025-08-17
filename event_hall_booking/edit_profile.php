<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$table = $role === 'owner' ? 'owners' : 'customers';

$message = '';

// Fetch current user info
$stmt = $conn->prepare("SELECT name, phone, profile_image FROM $table WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $phone, $profile_image);
$stmt->fetch();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['name']);
    $new_phone = trim($_POST['phone']);
    $new_image = $profile_image;

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['profile_image']['tmp_name'];
        $fileName = $_FILES['profile_image']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {
            $uploadDir = 'uploads/profile_images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newFileName = uniqid('profile_', true) . '.' . $ext;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmp, $destPath)) {
                $new_image = $newFileName;
            } else {
                $message = "<p style='color:red;'>Failed to upload image.</p>";
            }
        } else {
            $message = "<p style='color:red;'>Invalid image format. Allowed: jpg, png, gif.</p>";
        }
    }

    if (empty($message)) {
        $stmt = $conn->prepare("UPDATE $table SET name = ?, phone = ?, profile_image = ? WHERE id = ?");
        $stmt->bind_param("sssi", $new_name, $new_phone, $new_image, $user_id);
        if ($stmt->execute()) {
            $_SESSION['user_name'] = $new_name;
            $message = "<p style='color:green;'>Profile updated successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Update failed. Please try again.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Profile</title>
  <style>
    body {
      background: #f4f8fb;
      font-family: Arial, sans-serif;
    }

    .edit-profile-container {
      max-width: 500px;
      margin: 60px auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      text-align: center;
    }

    .edit-profile-container h2 {
      margin-bottom: 20px;
    }

    input[type="text"],
    input[type="file"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .edit-profile-container button {
      background: #007bff;
      color: white;
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
    }

    .edit-profile-container button:hover {
      background: #0056b3;
    }

    .message {
      margin-top: 10px;
      font-size: 15px;
    }

    .profile-preview {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin: 10px auto;
      border: 3px solid #007bff;
    }
  </style>
</head>
<body>
  <div class="edit-profile-container">
    <h2>Edit Profile</h2>

    <?php if ($profile_image): ?>
      <img src="uploads/profile_images/<?php echo htmlspecialchars($profile_image); ?>" class="profile-preview" alt="Current Profile">
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="Name" required>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="Phone" required>
      <input type="file" name="profile_image" accept="image/*">
      <button type="submit">Update Profile</button>
    </form>

    <div class="message"><?php echo $message; ?></div>

    <br>
    <a href="dashboard.php">← Back to Dashboard</a>
  </div>
</body>
</html>
