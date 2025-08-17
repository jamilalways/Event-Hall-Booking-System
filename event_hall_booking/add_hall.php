<?php
include 'includes/db.php';
session_start();

// Redirect if not logged in or not owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header('Location: login.php');
    exit;
}

$message = '';

if (isset($_POST['submit'])) {
    $owner_id = $_SESSION['user_id'];
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $capacity = intval($_POST['capacity']);
    $price = floatval($_POST['price']);
    $desc = trim($_POST['description']);

    // Check if owner exists
    $check_owner = $conn->prepare("SELECT id FROM owners WHERE id = ?");
    $check_owner->bind_param("i", $owner_id);
    $check_owner->execute();
    $result = $check_owner->get_result();

    if ($result->num_rows === 0) {
        $message = "<p style='color:red;'> You are not registered as an owner in the system.</p>";
    } else {
        // Handle file upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_name = basename($_FILES['image']['name']);
            $image_size = $_FILES['image']['size'];
            $image_type = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));

            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($image_type, $allowed)) {
                $message = "<p style='color:red;'> Invalid image type. Allowed types: jpg, jpeg, png, gif.</p>";
            } elseif ($image_size > 2 * 1024 * 1024) {
                $message = "<p style='color:red;'> Image size exceeds 2MB limit.</p>";
            } else {
                $upload_dir = 'uploads/hall_images/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true); // Create folder if it doesn't exist
                }
                $new_image_name = uniqid('hall_', true) . '.' . $image_type;
                $upload_path = $upload_dir . $new_image_name;

                if (move_uploaded_file($image_tmp, $upload_path)) {
                    // Updated INSERT without available_date
                    $stmt = $conn->prepare("INSERT INTO halls (owner_id, name, location, capacity, price, description, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("issidss", $owner_id, $name, $location, $capacity, $price, $desc, $new_image_name);
                    if ($stmt->execute()) {
                        $message = "<p style='color:green;'> Hall added successfully!</p>";
                    } else {
                        $message = "<p style='color:red;'> Database error: " . $stmt->error . "</p>";
                        unlink($upload_path); // Clean up image if DB fails
                    }
                } else {
                    $message = "<p style='color:red;'> Failed to move uploaded image.</p>";
                }
            }
        } else {
            $message = "<p style='color:red;'> Please upload an image.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add New Hall - Event Booking</title>
  <link rel="stylesheet" href="css/add_hall.css" />
</head>
<body>

  <form method="post" enctype="multipart/form-data">
    <h2>Add New Hall</h2>
    <?php echo $message; ?>

    <input type="text" name="name" placeholder="Hall Name" required />
    <input type="text" name="location" placeholder="Location" required />
    <input type="number" name="capacity" placeholder="Capacity" required min="1" />
    <input type="number" step="0.01" name="price" placeholder="Price" required min="0" />
    <textarea name="description" placeholder="Description"></textarea>
    <input type="file" name="image" accept="image/*" required />

    <button type="submit" name="submit">Add Hall</button>
    <button class="jamil" type="button" onclick="history.back()">Back</button>
  </form>

</body>
</html>
