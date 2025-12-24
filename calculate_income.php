<?php
require "../db.php";
require "../functions/level.php";

/* GET ALL ACTIVE USERS */
$res = $conn->query("SELECT * FROM users WHERE current_month_sp > 0");

while ($user = $res->fetch_assoc()) {

    $uid = $user['user_id'];
    $current_sp = $user['current_month_sp'];
    $total_sp   = $user['total_sp'];

    /* TOTAL SP UPDATE */
    $new_total_sp = $total_sp + $current_sp;

    /* LEVEL CALC */
    list($level, $percent) = calculateLevel($new_total_sp);

    /* INCOME CALC */
    $income = ($current_sp * $percent) / 100;

    /* UPDATE USER */
    $conn->query("
        UPDATE users SET
            total_sp = $new_total_sp,
            current_month_sp = 0,
            level_name = '$level',
            income_percent = $percent,
            wallet_balance = wallet_balance + $income
        WHERE user_id = '$uid'
    ");

    /* SAVE INCOME HISTORY */
    $conn->query("
        INSERT INTO income_history (user_id, sp, income, created_at)
        VALUES ('$uid', '$current_sp', '$income', NOW())
    ");
}

echo "Income calculated successfully";
