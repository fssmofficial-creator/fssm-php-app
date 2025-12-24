<?php
require "../db.php";

$bill = $_POST['bill_no'];

$res = $conn->query("SELECT * FROM repurchase_bills WHERE bill_no='$bill'");

if ($res->num_rows == 0) die("Invalid Bill");

$b = $res->fetch_assoc();

if ($b['status']=='DELIVERED') die("Already Delivered");

$conn->query("
UPDATE repurchase_bills
SET status='DELIVERED'
WHERE bill_no='$bill'
");

$conn->query("
UPDATE repurchase_orders
SET status='DELIVERED'
WHERE id={$b['order_id']}
");

echo "Bill Delivered Successfully";
