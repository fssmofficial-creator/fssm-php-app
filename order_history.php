<?php
require "auth.php";
require "../db.php";

$res = $conn->query("
SELECT o.*, p.name 
FROM orders o
JOIN packages p ON p.id=o.package_id
WHERE o.user_id='{$_SESSION['user_id']}'
");
?>

<h3>My Orders</h3>

<?php while($o=$res->fetch_assoc()) { ?>
<p>
Order: <?=$o['order_no']?> |
<?=$o['name']?> |
Status: <?=$o['status']?> |
Bill: <?=$o['bill_no']?>
</p>
<?php } ?>
