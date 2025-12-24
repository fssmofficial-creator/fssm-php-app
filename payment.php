<?php
session_start();
require "../db.php";

if (!isset($_SESSION['user_id'])) {
    die("Login required");
}

/* ✅ PACKAGE ID CHECK */
if (!isset($_GET['package_id']) || empty($_GET['package_id'])) {
    die("Invalid Package");
}

$package_id = (int)$_GET['package_id'];

/* ✅ PACKAGE FETCH */
$res = $conn->query("SELECT * FROM packages WHERE id = $package_id");

if ($res->num_rows == 0) {
    die("Package not found");
}

$package = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
</head>
<body>

<h2>Package: <?= $package['name']; ?></h2>
<p>Amount: ₹<?= $package['price']; ?></p>

<h3>Pay Using</h3>
<p>UPI: fssm@upi</p>
<p>Bank: SBI | IFSC: SBIN000123</p>

<form method="post">
    Enter UTR Number:
    <input type="text" name="utr" required>

    <button name="submit">Submit Payment</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $utr = $_POST['utr'];
    $uid = $_SESSION['user_id'];

    $conn->query("
        INSERT INTO orders
        (user_id, package_id, utr, status)
        VALUES
        ('$uid', '$package_id', '$utr', 'PENDING')
    ");

    echo "<p>✅ Payment submitted. Waiting for admin approval.</p>";
}
?>

</body>
</html>
