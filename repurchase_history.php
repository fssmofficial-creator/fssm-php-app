<?php
require "auth.php";
require "../db.php";

$res = $conn->query("
SELECT r.*, p.name
FROM repurchase_orders r
JOIN repurchase_packages p ON p.id=r.package_id
WHERE r.user_id='{$_SESSION['user_id']}'
ORDER BY r.id DESC
");
?>

<h3>My Repurchase History</h3>

<?php while($r = $res->fetch_assoc()) { ?>
<p>
<?=$r['order_no']?> |
<?=$r['name']?> |
₹<?=$r['amount']?> |
SP: <?=$r['system_point']?> |
Status: <?=$r['status']?> |
Bill: <?=$r['bill_no']?>
</p>
<?php } ?>
