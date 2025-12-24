<?php
require "../db.php";

$res = $conn->query("
SELECT r.*, u.name
FROM repurchase_orders r
JOIN users u ON u.user_id=r.user_id
WHERE r.status='PENDING'
");

while ($row = $res->fetch_assoc()) {
    echo "
    User: {$row['name']} |
    Boxes: {$row['boxes']} |
    SP: {$row['sp']} |
    Amount: {$row['total_amount']}
    <a href='approve_repurchase.php?id={$row['id']}'>Approve</a>
    <a href='reject_repurchase.php?id={$row['id']}'>Reject</a>
    <hr>
    ";
}
