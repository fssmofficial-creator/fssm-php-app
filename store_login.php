<?php
require "db.php";
session_start();

$id = $_POST['store_id'];
$pass = $_POST['password'];

$res = $conn->query("
SELECT * FROM stores 
WHERE store_id='$id' 
AND password='$pass' 
AND status='ACTIVE'
");

if ($res->num_rows == 1) {
    $_SESSION['store'] = $res->fetch_assoc();
    header("Location: store/dashboard.php");
} else {
    echo "Invalid Login";
}
