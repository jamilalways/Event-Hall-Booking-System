<?php
include 'includes/db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Halls - Event Booking</title>
    <link rel="stylesheet" href="css/view_hall.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<?php if (isset($_SESSION['message'])): ?>
    <p style="text-align:center; color:green; font-weight:bold;">
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
    </p>
<?php endif; ?>

<form method="get" style="text-align:center; margin:20px;">
    <input type="text" name="search" placeholder="Search by name, location, or ID"
        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
        style="padding: 8px; width: 300px;">
    <button type="submit" style="padding: 8px 12px;cursor:pointer;"> Search</button>
</form>

<div class="halls-container">
<?php
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if (!empty($search)) {
    $searchParam = "%$search%";
    // Removed available_date from query
    $stmt = $conn->prepare("SELECT * FROM halls WHERE name LIKE ? OR location LIKE ? OR id = ?");
    $stmt->bind_param("ssi", $searchParam, $searchParam, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Removed available_date from query
    $result = $conn->query("SELECT * FROM halls");
}

if ($result->num_rows > 0):
    while ($hall = $result->fetch_assoc()):
        ?>
        <div class="hall-card">
            <img src="uploads/hall_images/<?php echo htmlspecialchars($hall['image']); ?>" alt="Hall Image">
            <div class="info">
                <h3><?php echo htmlspecialchars($hall['name']); ?></h3>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($hall['location']); ?></p>
                <p><strong>Capacity:</strong> <?php echo (int)$hall['capacity']; ?> people</p>
                <p class="price">৳ <?php echo number_format($hall['price'], 2); ?></p>
                <!-- Removed Available Date line -->
                <p><?php echo nl2br(htmlspecialchars($hall['description'])); ?></p>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                    <form action="add_to_cart.php" method="post">
                        <input type="hidden" name="hall_id" value="<?php echo $hall['id']; ?>">
                        <button type="submit" class="cart-button">🛒 Add to Cart</button>
                    </form>

                    <!-- Review Form -->
                    <form action="submit_review.php" method="post" style="margin-top: 15px;">
                        <input type="hidden" name="hall_id" value="<?php echo $hall['id']; ?>">
                        <label><strong>Rating:</strong></label><br>
                        <select name="rating" required>
                            <option value="">-- Select --</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                            <?php endfor; ?>
                        </select><br><br>

                        <label><strong>Comment:</strong></label><br>
                        <textarea name="comment" rows="3" style="width: 100%;" required></textarea><br><br>

                        <button type="submit" class="cart-button">Submit Review</button>
                    </form>
                <?php endif; ?>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'owner' && $_SESSION['user_id'] == $hall['owner_id']): ?>
                    <form action="delete_hall.php" method="post" onsubmit="return confirm('Are you sure?');" style="margin-top:10px;">
                        <input type="hidden" name="hall_id" value="<?php echo $hall['id']; ?>">
                        <button type="submit" class="delete-button">Delete Hall</button>
                    </form>
                    <a href="edit_hall.php?hall_id=<?php echo $hall['id']; ?>" class="edit-button" style="display:inline-block; margin-top:10px;">✏️ Edit Hall</a>
                <?php endif; ?>

                <!-- Show existing reviews -->
                <div style="margin-top: 20px;">
                    <h4>Reviews:</h4>
                    <?php
                    $review_q = $conn->prepare("SELECT r.rating, r.comment, r.review_date, c.name 
                                                FROM reviews r 
                                                JOIN customers c ON r.customer_id = c.id 
                                                WHERE r.hall_id = ? 
                                                ORDER BY r.review_date DESC");
                    $review_q->bind_param("i", $hall['id']);
                    $review_q->execute();
                    $reviews = $review_q->get_result();

                    if ($reviews->num_rows > 0):
                        while ($review = $reviews->fetch_assoc()):
                            ?>
                            <p>
                                <strong><?php echo htmlspecialchars($review['name']); ?>:</strong>
                                (Rating: <?php echo (int)$review['rating']; ?>)<br>
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?><br>
                                <em><?php echo date('F j, Y, g:i a', strtotime($review['review_date'])); ?></em>
                            </p>
                            <?php
                        endwhile;
                    else:
                        echo "<p>No reviews yet.</p>";
                    endif;
                    ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style='text-align:center;'>No halls available.</p>
<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
