<?php
session_start();
require "../db.php";

$store_id = $_SESSION['store_id'];
?>

<h2>Sell Boxes to User</h2>

<form method="post" action="sell_submit.php">
User ID:
<input type="text" name="user_id" required><br><br>

Boxes:
<input type="number" name="boxes" min="1" required><br><br>

<button type="submit">Submit</button>
</form>
