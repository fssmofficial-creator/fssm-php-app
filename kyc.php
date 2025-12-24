<?php
require "auth.php";
require "../db.php";
?>

<h3>KYC Form</h3>

<form method="post" action="save_kyc.php">
<input name="full_name" placeholder="Full Name" required>
<input type="date" name="dob" required>
<textarea name="address" placeholder="Address"></textarea>
<input name="aadhaar" placeholder="Aadhaar">
<input name="pan" placeholder="PAN">
<button>Submit KYC</button>
</form>
