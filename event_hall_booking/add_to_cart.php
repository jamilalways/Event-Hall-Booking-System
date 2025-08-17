

<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hall_id'])) {
    $hall_id = intval($_POST['hall_id']);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (!in_array($hall_id, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $hall_id;
        $_SESSION['message'] = " Hall added to cart.";
    } else {
        $_SESSION['message'] = "ℹ Hall already in your cart.";
    }
}

header("Location: view_halls.php");
exit;
