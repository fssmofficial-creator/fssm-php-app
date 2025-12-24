<?php
require "../db.php";

$id = $_GET['id'];

$row = $conn->query("SELECT * FROM store_packages WHERE id='$id'")->fetch_assoc();
if (!$row) die("Invalid");

$store_id = $row['store_id'];

$conn->query("
UPDATE store_packages
SET status='APPROVED'
WHERE id='$id'
");

$conn->query("
UPDATE stores
SET 
total_sp = total_sp + {$row['total_sp']},
income_percent = {$row['income_percent']}
WHERE store_id='$store_id'
");

$conn->query("
INSERT INTO store_sp_history
(store_id, sp, type, remark)
VALUES
('$store_id','{$row['total_sp']}','CREDIT','Package Approved')
");

echo "Approved Successfully";
