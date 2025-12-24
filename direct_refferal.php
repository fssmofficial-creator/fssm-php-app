<?php
session_start();
require "../db.php";
$uid = $_SESSION['user_id'];

$res = $conn->query("
SELECT user_id, name, phone, total_sp, team_count
FROM users
WHERE sponsor_id='$uid'
");
?>

<h2>My Direct Referrals</h2>

<table border="1" cellpadding="8">
<tr>
<th>ID</th><th>Name</th><th>SP</th><th>Team</th><th>Call</th>
</tr>

<?php while($u=$res->fetch_assoc()): ?>
<tr>
<td><?=$u['user_id']?></td>
<td><?=$u['name']?></td>
<td><?=$u['total_sp']?></td>
<td><?=$u['team_count']?></td>
<td><a href="tel:<?=$u['phone']?>">Call</a></td>
</tr>
<?php endwhile; ?>
</table>
