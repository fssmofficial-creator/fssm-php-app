<?php
require "../db.php";

/* ✅ ID CHECK */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Payment ID missing");
}

$id = (int)$_GET['id'];

/* ✅ PAYMENT FETCH */
$res = $conn->query("SELECT * FROM orders WHERE id = $id");

if ($res->num_rows == 0) {
    die("Payment not found");
}

$order = $res->fetch_assoc();

/* ✅ USER ACTIVATE + SP ADD */
$user_id = $order['user_id'];
$amount  = $order['amount'];

/* USER ID ACTIVATE */
$conn->query("
UPDATE users
SET id_status='ACTIVE'
WHERE user_id='$user_id';


/* SYSTEM POINT CALCULATION (FIRST TIME) */
$sp = 0;
if ($amount == 4500) $sp = 1300;
if ($amount == 5200) $sp = 1500;
if ($amount == 6000) $sp = 1800;

/* ADD SP */
$conn->query("
UPDATE users
SET total_sp = total_sp + $sp
WHERE user_id='$user_id'
");

/* ORDER APPROVE */
$conn->query("
UPDATE orders
SET status='APPROVED'
WHERE id=$id
");

echo "✅ Payment verified & ID activated";
