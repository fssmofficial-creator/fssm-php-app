<?php
session_start();
require "../db.php";

if (!isset($_SESSION['user_id'])) {
    die("Login required");
}

$uid = $_SESSION['user_id'];

$res = $conn->query("
    SELECT user_id, name, mobile, level_name, current_month_sp
    FROM users
    WHERE referred_by = '$uid'
");
?>

<h2>My Direct Referrals</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Name</th>
    <th>User ID</th>
    <th>Level</th>
    <th>Current SP</th>
    <th>Call</th>
    <th>View Downline</th>
</tr>

<?php while($row = $res->fetch_assoc()): ?>
<tr>
    <td><?=htmlspecialchars($row['name'])?></td>
    <td><?=$row['user_id']?></td>
    <td><?=$row['level_name']?></td>
    <td><?=$row['current_month_sp']?></td>
    <td>
        <a href="tel:<?=$row['mobile']?>">📞 Call</a>
    </td>
    <td>
        <a href="downline_tree.php?id=<?=$row['user_id']?>">View</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="dashboard.php">⬅ Back</a>
