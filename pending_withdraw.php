$res = $conn->query("
SELECT * FROM withdrawal_requests
WHERE status='PENDING'
");
