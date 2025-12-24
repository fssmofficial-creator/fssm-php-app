<?php
require "../db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pending Payments</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; }
        .box {
            background:#fff;
            padding:15px;
            margin:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }
        a {
            padding:5px 10px;
            text-decoration:none;
            margin-right:10px;
        }
        .approve { background:green; color:#fff; }
        .reject { background:red; color:#fff; }
    </style>
</head>
<body>

<h2>Pending Payments</h2>

<?php
$res = $conn->query("
    SELECT o.id, o.user_id, o.amount, o.utr, o.created_at, u.name
    FROM orders o
    JOIN users u ON u.user_id = o.user_id
    WHERE o.status = 'PENDING'
    ORDER BY o.id DESC
");

if ($res->num_rows == 0) {
    echo "<p>No pending payments</p>";
}

while ($row = $res->fetch_assoc()) {
?>
    <div class="box">
        <p><b>User ID:</b> <?= $row['user_id']; ?></p>
        <p><b>Name:</b> <?= $row['name']; ?></p>
        <p><b>Amount:</b> ₹<?= $row['amount']; ?></p>
        <p><b>UTR:</b> <?= $row['utr']; ?></p>
        <p><b>Date:</b> <?= $row['created_at']; ?></p>

        <a class="approve" href="verify_payment.php?id=<?= $row['id']; ?>">
            Approve
        </a>

        <a class="reject" href="reject_payment.php?id=<?= $row['id']; ?>">
            Reject
        </a>
    </div>
<?php } ?>

</body>
</html>


