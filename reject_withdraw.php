$conn->query("
UPDATE withdrawal_requests
SET status='REJECTED'
WHERE id=$id
");
