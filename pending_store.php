<?php
require "../db.php";

$result = $conn->query("SELECT * FROM stores WHERE status='PENDING'");
?>

<h2>Pending Stores</h2>

<?php while($row = $result->fetch_assoc()) { ?>
    <p>
        <?= $row['shop_name']; ?> (<?= $row['email']; ?>)

        <a href="verify_store.php?id=<?= $row['id']; ?>">Verify</a>
        |
        <a href="reject_store.php?id=<?= $row['id']; ?>">Reject</a>
    </p>
<?php } ?>

