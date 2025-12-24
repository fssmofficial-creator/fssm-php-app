<?php
session_start();
require "../db.php";

if (!isset($_SESSION['user_id'])) {
    die("Login required");
}

/* SAFE INPUT */
$user_id = $_SESSION['user_id'];
$boxes   = isset($_POST['boxes']) ? (int)$_POST['boxes'] : 0;
$price   = isset($_POST['price_per_box']) ? (int)$_POST['price_per_box'] : 0;
$utr     = isset($_POST['utr']) ? trim($_POST['utr']) : '';

/* VALIDATION */
if ($boxes < 5) {
    die("Minimum 5 boxes required");
}

if ($price <= 0) {
    die("Invalid price");
}

if ($utr == '') {
    die("UTR is required");
}

/* CALCULATIONS */
$total_amount = $boxes * $price;
$sp_earned    = $boxes * 65;

/* INSERT ORDER */
$sql = "
INSERT INTO repurchase_orders
(user_id, boxes, price_per_box, total_amount, sp_earned, utr, status)
VALUES
('$user_id', '$boxes', '$price', '$total_amount', '$sp_earned', '$utr', 'PENDING')
";

if (!$conn->query($sql)) {
    die("DB Error: " . $conn->error);
}

/* SUCCESS OUTPUT */
echo "<h2>Repurchase Submitted Successfully</h2>";
echo "<p><b>Boxes:</b> $boxes</p>";
echo "<p><b>Total Amount:</b> ₹$total_amount</p>";
echo "<p><b>SP Earned:</b> $sp_earned</p>";
echo "<p><b>Status:</b> Pending Admin Approval</p>";
echo "<br><a href='dashboard.php'>Back to Dashboard</a>";

