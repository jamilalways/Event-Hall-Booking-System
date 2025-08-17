<?php
session_start();
include 'includes/db.php';

// Ensure customer is logged in and has items in cart
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer' || !isset($_SESSION['cart'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];
$hall_ids = $_SESSION['cart'];
$booking_date = $_POST['event_date'] ?? null;
$event_name = trim($_POST['event_name'] ?? '');
$method = $_POST['method'] ?? '';
$trx_id = $_POST['trx_id'] ?? '';
$amount = floatval($_POST['amount'] ?? 0);

if (!$booking_date || !$event_name || empty($hall_ids) || empty($method) || empty($trx_id)) {
    $_SESSION['message'] = "Please fill all event and payment fields.";
    header("Location: cart.php");
    exit;
}

$success = true;
$conflicts = [];

// Step 1: Check for conflicts
foreach ($hall_ids as $hall_id) {
    $check = $conn->prepare("SELECT b.id FROM bookings b 
                             JOIN events e ON b.event_id = e.id 
                             WHERE b.hall_id = ? AND e.event_date = ?");
    $check->bind_param("is", $hall_id, $booking_date);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $conflicts[] = $hall_id;
        $success = false;
    }
}

// Step 2: Insert event, bookings, and payments
if (empty($conflicts)) {
    // Insert into events
    $event_stmt = $conn->prepare("INSERT INTO events (customer_id, event_name, event_date) VALUES (?, ?, ?)");
    $event_stmt->bind_param("iss", $customer_id, $event_name, $booking_date);

    if ($event_stmt->execute()) {
        $event_id = $event_stmt->insert_id;

        // Insert bookings and payments
        $split_amount = $amount / count($hall_ids); // Even split of payment
        foreach ($hall_ids as $hall_id) {
            // Insert into bookings
            $booking_stmt = $conn->prepare("INSERT INTO bookings (event_id, hall_id, customer_id) VALUES (?, ?, ?)");
            $booking_stmt->bind_param("iii", $event_id, $hall_id, $customer_id);

            if ($booking_stmt->execute()) {
                $booking_id = $booking_stmt->insert_id;

                // Insert payment with booking_id
                $pay_stmt = $conn->prepare("INSERT INTO payments (customer_id, method, trx_id, amount, status, booking_id) 
                                            VALUES (?, ?, ?, ?, 'Paid', ?)");
                $pay_stmt->bind_param("issdi", $customer_id, $method, $trx_id, $split_amount, $booking_id);

                if (!$pay_stmt->execute()) {
                    $success = false;
                    break;
                }
            } else {
                $success = false;
                break;
            }
        }
    } else {
        $success = false;
    }
}

// Step 3: Set session message and redirect
if ($success && empty($conflicts)) {
    $_SESSION['cart'] = []; // Clear cart
    $_SESSION['message'] = "✅ Booking confirmed for '$event_name' and payment recorded!";
} elseif (!empty($conflicts)) {
    $_SESSION['message'] = "⚠️ Some halls are already booked on $booking_date. Try another date or hall.";
} else {
    $_SESSION['message'] = "❌ Booking failed. Please try again.";
}

header("Location: my_bookings.php");
exit;
?>
