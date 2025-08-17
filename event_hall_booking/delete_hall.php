<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hall_id'])) {
    $hall_id = intval($_POST['hall_id']);
    $owner_id = $_SESSION['user_id'];

    // Make sure this hall belongs to the logged-in owner
    $check = $conn->prepare("SELECT * FROM halls WHERE id = ? AND owner_id = ?");
    $check->bind_param("ii", $hall_id, $owner_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 1) {
        $hall = $result->fetch_assoc();
        
        // Delete image file
        $image_path = "uploads/" . $hall['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }

        // Delete from database
        $delete = $conn->prepare("DELETE FROM halls WHERE id = ?");
        $delete->bind_param("i", $hall_id);
        if ($delete->execute()) {
            $_SESSION['message'] = " Hall deleted successfully.";
        } else {
            $_SESSION['message'] = " Failed to delete hall.";
        }
    } else {
        $_SESSION['message'] = " You are not authorized to delete this hall.";
    }
}

header("Location: view_halls.php");
exit;
