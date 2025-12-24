  <?php
require "../db.php";
require "../functions/level.php";

$users = $conn->query("SELECT user_id, current_month_sp, total_sp FROM users");

while ($u = $users->fetch_assoc()) {

    $new_total = $u['total_sp'] + $u['current_month_sp'];

    // LEVEL UPDATE
    if ($new_total >= 10000 && $new_total <= 49999) {
        $level = 1;
    } elseif ($new_total >= 50000) {
        $level = 2;
    } else {
        $level = 0;
    }

    $conn->query("
    UPDATE users
    SET 
        total_sp=$new_total,
        current_month_sp=0,
        level=$level
    WHERE user_id='{$u['user_id']}'
    ");
}

echo "Month end processed";
  

  <?php
require "../db.php";
require "../functions/level.php";

$users = $conn->query("SELECT * FROM users");

while($u = $users->fetch_assoc()){

    $cur_sp = $u['current_month_sp'];
    if ($cur_sp <= 0) continue;

    // 🔹 Income calculation
    $income = ($cur_sp * $u['income_percent']) / 100;

    // 🔹 Update total SP
    $new_total_sp = $u['total_sp'] + $cur_sp;

    // 🔹 New level check
    $level = getLevel($new_total_sp);

    // 🔹 Update user
    $conn->query("
    UPDATE users SET
        wallet_balance = wallet_balance + $income,
        total_sp = $new_total_sp,
        current_month_sp = 0,
        level_name = '{$level['name']}',
        income_percent = {$level['percent']}
    WHERE id = {$u['id']}
    ");

    // 🔹 Income history
    $conn->query("
    INSERT INTO income_history
    (user_id, sp, income, level, percent)
    VALUES
    ('{$u['user_id']}', $cur_sp, $income, '{$u['level_name']}', {$u['income_percent']})
    ");
}

echo "Month End Income Done";
