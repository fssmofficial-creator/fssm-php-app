<?php
session_start();
require "../db.php";
?>
<!DOCTYPE html>
<html>

<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$user = $conn->query("SELECT id_status FROM users WHERE user_id='$uid'")->fetch_assoc();

if ($user['id_status'] !== 'ACTIVE') {
    die("Your ID is not active.");
}

include "header.php";
?>
<h2>Repurchase</h2>

<?php
if (!isset($_SESSION['user_id'])) die("Login required");

$user_id = $_SESSION['user_id'];

$user = $conn->query("SELECT status FROM users WHERE user_id='$user_id'")->fetch_assoc();

if ($user['status'] != 'ACTIVE') {
    die("Activate ID first");
}
?>

<h2>Repurchase Boxes</h2>



<form method="post" action="repurchase_submit.php">
    Boxes:
    <input type="number" name="boxes" min="5" required><br><br>

    Price Per Box:
    <select name="price" required>
        <option value="225">₹225 / Box (Upto 20% Level)</option>
        <option value="260">₹260 / Box (All Levels)</option>
    </select><br><br>

    
</form>


<h3>Payment Details</h3>

<p><b>UPI ID:</b> fssm@upi</p>

<img src="../assets/qr.png" width="200">

<p><b>Bank Details:</b></p>
<p>
Account Name: F S Sales Marketing<br>
Account No: 1234567890<br>
IFSC: ABCD0123456<br>
Bank: SBI
</p>

<hr>


<form method="post" action="repurchase_submit.php">
Boxes:
<input type="number" name="boxes" min="5" required>

Price:
<select name="price">
  <option value="225">₹225 / Box</option>
  <option value="260">₹260 / Box</option>
</select>

Payment Mode:
<select name="mode">
  <option>UPI</option>
  <option>Bank</option>
</select>


<!-- 🔴 VERY IMPORTANT -->
    <input type="hidden" name="price_per_box" value="225">
<label>UTR / Reference No</label>
    <input type="text" name="utr" required>

<button type="submit">Submit Payment</button>
</form>
