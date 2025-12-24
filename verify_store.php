<?php
require "../db.php";
require "../send_email.php";

if (!isset($_GET['id'])) die("ID missing");

$id = (int)$_GET['id'];

$res = $conn->query("SELECT * FROM stores WHERE id=$id");
if ($res->num_rows == 0) die("Store not found");

$data = $res->fetch_assoc();

$rand = rand(10000,99999);
$store_id = "FSSMST".$rand;
$password = "fsmu@".$rand;

$conn->query("
UPDATE stores SET 
store_id='$store_id',
password='$password',
status='ACTIVE'
WHERE id=$id
");

sendStoreEmail($data['email'], $store_id, $password);

echo "Store Verified<br>
Store ID: $store_id<br>
Password sent to email";
