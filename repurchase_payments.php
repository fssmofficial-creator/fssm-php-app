<?php
require "../db.php";

/* PENDING REPURCHASE ORDERS */
$res = $conn->query("
    SELECT r.*, u.name
    FROM repurchase_orders r
    JOIN users u ON u.user_id = r.user_id
    WHERE r.status = 'PENDING'
    ORDER BY r.id DESC
");
?>

<h2>Repurchase Payments (Pending)</h2>

<?php
if ($res->num_rows == 0) {
    echo "<p>No pending repurchase orders</p>";
}

while ($row = $res->fetch_assoc()) {
    ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <p><b>User:</b> <?=htmlspecialchars($row['name'])?></p>
        <p><b>User ID:</b> <?=$row['user_id']?></p>

        <p><b>Boxes:</b> <?=$row['boxes']?></p>
        <p><b>Price / Box:</b> ₹<?=$row['price_per_box']?></p>
        <p><b>Total Amount:</b> ₹<?=$row['total_amount']?></p>
        <p><b>SP Earned:</b> <?=$row['sp_earned']?></p>
        <p><b>UTR:</b> <?=$row['utr']?></p>

        <a href="approve_repurchase.php?id=<?=$row['id']?>">Approve</a> |
        <a href="reject_repurchase.php?id=<?=$row['id']?>">Reject</a>
    </div>
    <?php
}
?>
