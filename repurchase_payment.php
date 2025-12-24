<?php
require "auth.php";
require "../db.php";

$user_id = $_SESSION['user_id'];
$pkg_id  = $_POST['pkg_id'];

$pkg = $conn->query("SELECT * FROM repurchase_packages WHERE id=$pkg_id")->fetch_assoc();
$month = date('F-Y');
$order_no = "RP".time();

if (isset($_POST['submit_payment'])) {

    $mode = $_POST['mode'];
    $ref  = $_POST['ref'];

    $conn->query("
        INSERT INTO repurchase_orders
        (order_no, user_id, package_id, boxes, amount, system_point, month)
        VALUES
        ('$order_no','$user_id','$pkg_id','{$pkg['boxes']}',
         '{$pkg['price']}','{$pkg['system_point']}','$month')
    ");

    echo "Payment submitted. Waiting for admin approval.";
    exit;
}
?>

<h3>Pay ₹<?=$pkg['price']?></h3>

<p><b>UPI:</b> fssm@upi</p>
<p><b>Bank:</b> F S Sales Marketing</p>

<form method="post">
<input name="mode" placeholder="UPI / Bank" required>
<input name="ref" placeholder="UTR / Transaction No" required>
<button name="submit_payment">Submit Payment</button>
</form>
