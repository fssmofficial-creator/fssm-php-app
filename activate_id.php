
<?php
require "auth.php";
require "../db.php";

?>

<h3>Activate Your ID</h3>
<p>Please select a package to activate your ID.</p>
<p>(Payment & packages next step)</p>

<?php

$pkgs = $conn->query("SELECT * FROM packages");
?>
<a href="payment.php?package_id=1">Buy Package 4500</a><br>
<a href="payment.php?package_id=2">Buy Package 5200</a><br>
<a href="payment.php?package_id=3">Buy Package 6000</a>

