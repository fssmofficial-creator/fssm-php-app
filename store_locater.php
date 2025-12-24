<?php
require "db.php";

/*
 Only VERIFIED stores:
 store_id sirf verify ke baad banti hai
*/
$sql = "
SELECT 
    name,
    shop_name,
    mobile,
    shop_address,
    address
FROM stores
WHERE store_id IS NOT NULL
ORDER BY id DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Stores | F S Sales Marketing</title>
<style>
    body{
        font-family: Arial, sans-serif;
        background:#f2f2f2;
        margin:0;
    }
    h2{
        text-align:center;
        padding:20px;
        background:#203a43;
        color:#fff;
        margin:0;
    }
    .store{
        background:#fff;
        margin:15px auto;
        padding:15px;
        width:90%;
        max-width:750px;
        border-radius:6px;
        box-shadow:0 2px 8px rgba(0,0,0,0.15);
    }
    .store h3{
        margin:0 0 10px;
        color:#203a43;
    }
    .label{
        font-weight:bold;
        color:#555;
    }
</style>
</head>
<body>

<h2>Our Active Stores</h2>

<?php
if ($result->num_rows == 0) {
    echo "<p style='text-align:center;padding:20px;'>No active stores available</p>";
}

while ($row = $result->fetch_assoc()) {
?>
    <div class="store">
        <h3><?= htmlspecialchars($row['shop_name']); ?></h3>

        <p><span class="label">Owner:</span>
           <?= htmlspecialchars($row['name']); ?></p>

        <p><span class="label">Mobile:</span>
           <?= htmlspecialchars($row['mobile']); ?></p>

        <p><span class="label">Shop Address:</span><br>
           <?= nl2br(htmlspecialchars($row['shop_address'])); ?></p>

        <p><span class="label">Full Address:</span><br>
           <?= nl2br(htmlspecialchars($row['address'])); ?></p>
    </div>
<?php } ?>

</body>
</html>
