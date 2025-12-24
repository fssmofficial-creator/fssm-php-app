<?php
require "../db.php";

$id = $_GET['id'];

$order = $conn->query("SELECT * FROM repurchase_orders WHERE id=$id")->fetch_assoc();
$bill  = "BILLRP".rand(10000,99999);

if (isset($_GET['ok'])) {

    // approve order
    $conn->query("
    UPDATE repurchase_orders SET
    status='APPROVED',
    bill_no='$bill'
    WHERE id=$id
    ");

    // system point add (current month)
    $sp = $conn->query("
    SELECT * FROM system_points
    WHERE user_id='{$order['user_id']}' AND month='{$order['month']}'
    ");

    if ($sp->num_rows == 0) {
        $conn->query("
        INSERT INTO system_points (user_id, month, current_sp)
        VALUES ('{$order['user_id']}','{$order['month']}','{$order['system_point']}')
        ");
    } else {
        $conn->query("
        UPDATE system_points SET
        current_sp = current_sp + {$order['system_point']}
        WHERE user_id='{$order['user_id']}' AND month='{$order['month']}'
        ");
    }

    echo "Repurchase Approved & Bill Generated";
}

if (isset($_GET['rej'])) {
    $conn->query("
    UPDATE repurchase_orders SET
    status='REJECTED'
    WHERE id=$id
    ");
    echo "Repurchase Rejected";
}
