<form method="post">
  Amount:
  <input type="number" name="amount" required>

  UPI ID:
  <input type="text" name="upi">

  OR Bank Details:
  <textarea name="bank"></textarea>

  <button name="withdraw">Request Withdrawal</button>
</form>


<?php
if (isset($_POST['withdraw'])) {

    $amt = $_POST['amount'];
    $uid = $_SESSION['user_id'];

    $bal = $conn->query("
    SELECT balance FROM wallet WHERE user_id='$uid'
    ")->fetch_assoc()['balance'];

    if ($amt < 500) {
        die("❌ Minimum withdrawal ₹500");
    }

    if ($amt > $bal) {
        die("❌ Insufficient balance");
    }

    $conn->query("
    INSERT INTO withdrawal_requests
    (user_id, amount, upi_id, bank_details)
    VALUES
    ('$uid','$amt','{$_POST['upi']}','{$_POST['bank']}')
    ");

    echo "✅ Withdrawal request submitted";
}
