<?php
require "../db.php";

/*
 Ye file sirf ADMIN chalayega
 Month end par
*/

$month = date('F-Y'); // current month

// 1️⃣ Saare users ke current month SP lao
$res = $conn->query("
SELECT * FROM system_points
WHERE month='$month' AND current_sp > 0
");

while ($row = $res->fetch_assoc()) {

    $user_id    = $row['user_id'];
    $current_sp = $row['current_sp'];

    // 2️⃣ Total SP me add
    $conn->query("
    UPDATE system_points SET
    total_sp = total_sp + $current_sp,
    current_sp = 0
    WHERE id='{$row['id']}'
    ");

    // 3️⃣ New TOTAL SP nikaalo
    $total = $conn->query("
    SELECT total_sp FROM system_points
    WHERE user_id='$user_id'
    ORDER BY id DESC LIMIT 1
    ")->fetch_assoc()['total_sp'];

    // 4️⃣ LEVEL & INCOME % decide
    $level = 0;
    $percent = 0;

    if ($total >= 10000 && $total < 50000) {
        $level = 1;
        $percent = 10;
    }

    if ($total >= 50000) {
        $level = 2;
        $percent = 15;
    }

    // 5️⃣ users table update
    $conn->query("
    UPDATE users SET
    level='$level',
    income_percent='$percent'
    WHERE user_id='$user_id'
    ");
}

echo "✅ Month Closed Successfully";
