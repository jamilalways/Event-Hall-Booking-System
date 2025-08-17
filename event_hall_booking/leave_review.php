<?php
include 'includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$hall_id = $_GET['hall_id'] ?? 0;

// Check if customer has booked this hall
$check = $conn->prepare("SELECT * FROM bookings WHERE user_id = ? AND hall_id = ? AND status = 'approved'");
$check->bind_param("ii", $user_id, $hall_id);
$check->execute();
$booking_result = $check->get_result();

if ($booking_result->num_rows == 0) {
    echo "<p>You can only review halls you've booked and been approved for.</p>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO reviews (user_id, hall_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $user_id, $hall_id, $rating, $comment);

    if ($stmt->execute()) {
        $_SESSION['message'] = " Review submitted!";
        header("Location: view_halls.php");
        exit;
    } else {
        echo " Failed to submit review.";
    }
}
?>

<h2>Leave a Review</h2>
<form method="post">
    <label>Rating (1-5):</label><br>
    <input type="number" name="rating" min="1" max="5" required><br><br>

    <label>Comment:</label><br>
    <textarea name="comment" rows="5" cols="40" required></textarea><br><br>

    <button type="submit">Submit Review</button>
</form>
