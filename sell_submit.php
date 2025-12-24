<?php
session_start();
require "../db.php";

$store_id = $_SESSION['store_id'];
$user_id  = $_POST['user_id'];
$boxes    = (int)$_POST['boxes'];

$sp = $boxes * 65;

/* CHECK STORE SP */
$store = $conn->query("SELECT total_sp FROM stores WHERE store_id='$store_id'")->fetch_assoc();
if ($store['total_sp'] < $sp) die("Not enough SP");

/* USER CHECK */
$u = $conn->query("SELECT user_id FROM users WHERE user_id='$user_id'");
if ($u->num_rows == 0) die("User not found");

/* DEDUCT STORE SP */
$conn->query("UPDATE stores SET total_sp = total_sp - $sp WHERE store_id='$store_id'");

/* ADD USER SP */
$conn->query("UPDATE users SET total_sp = total_sp + $sp WHERE user_id='$user_id'");

/* HISTORY */
$conn->query("
INSERT INTO store_sp_history (store_id, sp, type, remark)
VALUES ('$store_id','$sp','DEBIT','Sold to user $user_id')
");

$conn->query("
INSERT INTO user_sp_history (user_id, sp, source, source_id)
VALUES ('$user_id','$sp','STORE','$store_id')
");

$conn->query("
INSERT INTO user_store_sales (store_id, user_id, boxes, sp_given)
VALUES ('$store_id','$user_id','$boxes','$sp')
");

echo "Sale successful. SP transferred.";
