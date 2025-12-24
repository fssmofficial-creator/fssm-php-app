<?php
session_start();
require "../db.php";

if (!isset($_GET['id'])) {
    die("User ID missing");
}

$root = $_GET['id'];

function showDownline($conn, $uid, $level = 0) {

    $res = $conn->query("
        SELECT user_id, name, mobile, level_name, current_month_sp
        FROM users
        WHERE referred_by = '$uid'
    ");

    while ($row = $res->fetch_assoc()) {

        echo "<div style='margin-left:" . ($level*30) . "px; padding:6px;'>";

        echo "👤 <b>{$row['name']}</b> 
              (ID: {$row['user_id']}) 
              | Level: {$row['level_name']} 
              | SP: {$row['current_month_sp']} 
              | <a href='tel:{$row['mobile']}'>📞 Call</a>";

        echo "</div>";

        showDownline($conn, $row['user_id'], $level + 1);
    }
}
?>

<h2>Downline Tree</h2>

<?php showDownline($conn, $root); ?>

<br>
<a href="direct_downline.php">⬅ Back</a>
