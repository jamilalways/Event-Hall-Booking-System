<?php
session_start();
include 'includes/db.php';

// Check if customer is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    $_SESSION['message'] = " You must be logged in as a customer to submit a review.";
    header("Location: view_halls.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = $_SESSION['user_id'];
    $hall_id = intval($_POST['hall_id'] ?? 0);
    $rating = intval($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    // Basic validation
    if ($hall_id <= 0 || $rating < 1 || $rating > 5 || empty($comment)) {
        $_SESSION['message'] = " Please fill all fields correctly.";
        header("Location: view_halls.php");
        exit;
    }

    // Insert into reviews table - use your column names exactly
    $stmt = $conn->prepare("INSERT INTO reviews (customer_id, hall_id, rating, comment, review_date) VALUES (?, ?, ?, ?, CURRENT_DATE())");
    $stmt->bind_param("iiis", $customer_id, $hall_id, $rating, $comment);

    if ($stmt->execute()) {
        $_SESSION['message'] = " Review submitted successfully!";
    } else {
        $_SESSION['message'] = " Failed to submit review. Please try again.";
    }

    $stmt->close();
} else {
    $_SESSION['message'] = " Invalid request method.";
}

header("Location: view_halls.php");
exit;
?>
