$id = $_GET['id'];

$req = $conn->query("
SELECT * FROM withdrawal_requests WHERE id=$id
")->fetch_assoc();

$conn->query("
UPDATE wallet
SET balance = balance - {$req['amount']}
WHERE user_id='{$req['user_id']}'
");

$conn->query("
UPDATE withdrawal_requests
SET status='APPROVED'
WHERE id=$id
");

echo "✅ Withdrawal Approved";
