<?php
require "../db.php";

$month = date('F-Y');

$res = $conn->query("
SELECT user_id, amount FROM income
WHERE month='$month'
");

while ($row = $res->fetch_assoc()) {

    $user_id = $row['user_id'];
    $amount  = $row['amount'];

    $conn->query("
    UPDATE wallet
    SET balance = balance + $amount
    WHERE user_id='$user_id'
    ");
}

echo "✅ Income added to wallet";
