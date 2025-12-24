<?php
session_start();
require "../db.php";

$store_id = $_SESSION['store_id'];
$package  = (int)$_POST['package'];
$utr      = trim($_POST['utr']);
$mode     = $_POST['payment_mode'];

if ($package == 10) {
    $price = 52000;
    $cartons = 10;
    $sp = 13000;
    $percent = 8;
}
elseif ($package == 40) {
    $price = 208000;
    $cartons = 40;
    $sp = 52000;
    $percent = 12;
}
elseif ($package == 100) {
    $price = 520000;
    $cartons = 100;
    $sp = 130000;
    $percent = 15;
}
else {
    die("Invalid package");
}

$conn->query("
INSERT INTO store_packages
(store_id, package_name, cartons, price, total_sp, income_percent, payment_mode, utr)
VALUES
('$store_id','{$package} Carton','$cartons','$price','$sp','$percent','$mode','$utr')
");

echo "Package submitted. Waiting for admin approval.";
