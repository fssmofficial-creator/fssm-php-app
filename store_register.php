<?php
require "db.php";

/* SAFE FETCH */
$name         = $_POST['name'] ?? '';
$shop_name    = $_POST['shop_name'] ?? '';
$mobile       = $_POST['mobile'] ?? '';
$aadhar       = $_POST['aadhar'] ?? '';
$email        = $_POST['email'] ?? '';
$gst          = $_POST['gst'] ?? '';
$address      = $_POST['address'] ?? '';
$shop_address = $_POST['shop_address'] ?? '';

/* DEBUG (TEMPORARY) */
// echo "<pre>";
// print_r($_POST);
// exit;

$stmt = $conn->prepare("
INSERT INTO stores
(name, shop_name, mobile, aadhar, email, gst, address, shop_address, status)
VALUES (?,?,?,?,?,?,?,?, 'PENDING')
");

$stmt->bind_param(
    "ssssssss",
    $name,
    $shop_name,
    $mobile,
    $aadhar,
    $email,
    $gst,
    $address,
    $shop_address
);

$stmt->execute();

echo "Store Registered Successfully. Waiting for admin approval.";
