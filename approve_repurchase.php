<?php
require "../db.php";

if (!isset($_GET['id'])) {
    die("Order ID missing");
}

$order_id = (int)$_GET['id'];

/* FETCH ORDER */
$res = $conn->query("
    SELECT * FROM repurchase_orders
    WHERE id = $order_id AND status = 'PENDING'
");

if ($res->num_rows == 0) {
    die("Order not found or already processed");
}

$order = $res->fetch_assoc();

$user_id   = $order['user_id'];
$sp_earned = (int)$order['sp_earned'];

/* 1️⃣ UPDATE ORDER STATUS */
$conn->query("
    UPDATE repurchase_orders
    SET status = 'APPROVED'
    WHERE id = $order_id
");

/* 2️⃣ ADD SP TO USER (CURRENT MONTH) */
$conn->query("
    UPDATE users
    SET current_month_sp = current_month_sp + $sp_earned
    WHERE user_id = '$user_id'
");

/* SUCCESS */
echo "<h2>Repurchase Approved</h2>";
echo "<p>User ID: $user_id</p>";
echo "<p>SP Added: $sp_earned</p>";
echo "<a href='repurchase_payments.php'>Back</a>";
