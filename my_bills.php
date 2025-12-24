<?php
session_start();
require "../db.php";

$uid = $_SESSION['user_id'];

$res = $conn->query("
SELECT * FROM repurchase_bills WHERE user_id='$uid'
");

while($b=$res->fetch_assoc()){
echo "
Bill: {$b['bill_no']} |
Boxes: {$b['boxes']} |
SP: {$b['sp']} |
Status: {$b['status']}
<hr>";
}
