<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit;
}

$owner_id = $_SESSION['user_id'];
$hall_id = isset($_GET['hall_id']) ? intval($_GET['hall_id']) : 0;

// Fetch hall details
$stmt = $conn->prepare("SELECT * FROM halls WHERE id = ? AND owner_id = ?");
$stmt->bind_param("ii", $hall_id, $owner_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Hall not found or access denied.";
    exit;
}

$hall = $result->fetch_assoc();
$message = "";

// Update hall if form submitted
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $location = $_POST['location'];
    $capacity = $_POST['capacity'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    $new_image = $hall['image']; // Default to existing image

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($ext, $allowed)) {
            $upload_dir = "uploads/hall_images/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            $new_image = uniqid("hall_", true) . '.' . $ext;
            $upload_path = $upload_dir . $new_image;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image if it exists
                $old_path = "uploads/hall_images/" . $hall['image'];
                if (!empty($hall['image']) && file_exists($old_path)) {
                    unlink($old_path);
                }
            } else {
                $message = "<p style='color:red;'> Image upload failed.</p>";
            }
        } else {
            $message = "<p style='color:red;'> Invalid image format. Allowed: jpg, jpeg, png, gif.</p>";
        }
    }

    // Updated query without available_date
    $update = $conn->prepare("UPDATE halls SET name=?, location=?, capacity=?, price=?, description=?, image=? WHERE id=? AND owner_id=?");
    $update->bind_param("ssidssii", $name, $location, $capacity, $price, $desc, $new_image, $hall_id, $owner_id);

    if ($update->execute()) {
        $_SESSION['message'] = "Hall updated successfully!";
        header("Location: view_halls.php");
        exit;
    } else {
        $message = "<p style='color:red;'> Update failed: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Hall</title>
  <link rel="stylesheet" href="css/edit_hall.css">
</head>
<body>

<div class="form-container">
  <h2>Edit Hall</h2>
  <?php echo $message; ?>
  <form method="post" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo htmlspecialchars($hall['name']); ?>" required>
    <input type="text" name="location" value="<?php echo htmlspecialchars($hall['location']); ?>" required>
    <input type="number" name="capacity" value="<?php echo $hall['capacity']; ?>" required>
    <input type="number" step="0.01" name="price" value="<?php echo $hall['price']; ?>" required>
    <textarea name="description"><?php echo htmlspecialchars($hall['description']); ?></textarea>

    <p>Current Image:</p>
    <img src="uploads/hall_images/<?php echo htmlspecialchars($hall['image']); ?>" width="150" alt="Hall Image">
    <br><br>
    <input type="file" name="image" accept="image/*">
    <br><br>
    <button type="submit" name="update"> Update Hall</button>
  </form>
</div>

</body>
</html>
