<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hall_id'])) {
    $hall_id = intval($_POST['hall_id']);

    if (isset($_SESSION['cart']) && in_array($hall_id, $_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], function ($id) use ($hall_id) {
            return $id != $hall_id;
        });
        $_SESSION['message'] = " Hall removed from cart.";
    }
}

header("Location: cart.php");
exit;
