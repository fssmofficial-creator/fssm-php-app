<?php
session_start();
if (!isset($_SESSION['store'])) {
    header("Location: ../store_login.html");
}
?>

<h2>Welcome <?= $_SESSION['store']['shop_name']; ?></h2>
<p>Store ID: <?= $_SESSION['store']['store_id']; ?></p>
