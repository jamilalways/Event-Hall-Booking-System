<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trx_id = $_POST['trx_id'];
    $amount = $_POST['amount'];
    $user_id = $_SESSION['user_id'];

    // Save payment info to database (example logic)
    include 'includes/db.php';

    $stmt = $conn->prepare("INSERT INTO payments (user_id, method, trx_id, amount, status) VALUES (?, 'bKash', ?, ?, 'pending')");
    $stmt->bind_param("isd", $user_id, $trx_id, $amount);
    $stmt->execute();

    $_SESSION['message'] = "📨 Your payment is under review. We'll confirm shortly.";
    header("Location: my_bookings.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Pay with bKash</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f7f7;
      padding: 30px;
    }
    .bkash-payment-box {
      max-width: 500px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #d62d2d;
    }
    .bkash-info {
      background: #ffe5e5;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 16px;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-top: 5px;
    }
    button {
      margin-top: 20px;
      padding: 12px 20px;
      background: #d62d2d;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
    }
    button:hover {
      background: #b52222;
    }
  </style>
</head>
<body>

<div class="bkash-payment-box">
  <h2>📱 Pay with bKash</h2>
  <div class="bkash-info">
    Send <strong>exact amount</strong> to this bKash number:<br>
    <strong> 01796876066</strong><br>
    (Type: Personal)
  </div>

  <form method="POST">
    <label for="trx_id">bKash Transaction ID:</label>
    <input type="text" name="trx_id" id="trx_id" placeholder="Enter your trxID (e.g., TX12345)" required>

    <label for="amount">Amount Paid (৳):</label>
    <input type="number" name="amount" id="amount" required min="1" step="0.01" placeholder="Enter amount you sent">

    <button type="submit"> Submit Payment</button>
  </form>
</div>

</body>
</html>
