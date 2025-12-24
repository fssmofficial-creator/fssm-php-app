<?php
require "../db.php";

$id = (int)$_GET['id'];

$conn->query("UPDATE stores SET status='REJECTED' WHERE id=$id");

echo "Store Rejected";
