<?php
session_start();
require "../db.php";

$store_id = $_SESSION['store_id']; // store login required
?>

<h2>Buy Store Package</h2>

<form method="post" action="buy_package_submit.php">

<select name="package" required>
<option value="">Select Package</option>
<option value="10">10 Carton – ₹52000</option>
<option value="40">40 Carton – ₹208000</option>
<option value="100">100 Carton – ₹520000</option>
</select><br><br>

Payment Mode:
<select name="payment_mode">
<option>UPI</option>
<option>Bank</option>
</select><br><br>

UTR / Reference No:
<input type="text" name="utr" required><br><br>

<button type="submit">Submit Payment</button>
</form>
