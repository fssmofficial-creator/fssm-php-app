<?php
function getReferralPercent($team) {
    if ($team >= 3125) return 15;
    if ($team >= 625)  return 12;
    if ($team >= 125)  return 10;
    if ($team >= 25)   return 7;
    if ($team >= 5)    return 5;
    return 0;
}

function distributeIncome($conn, $from_user, $sp) {

    $current = $from_user;
    $level = 1;

    while ($level <= 5) {

        $row = $conn->query("
        SELECT sponsor_id FROM users WHERE user_id='$current'
        ")->fetch_assoc();

        if (!$row || !$row['sponsor_id']) break;

        $sponsor = $row['sponsor_id'];

        $team = $conn->query("
        SELECT team_count FROM users WHERE user_id='$sponsor'
        ")->fetch_assoc()['team_count'];

        $percent = getReferralPercent($team);
        if ($percent > 0) {

            $income = ($sp * $percent) / 100;

            $conn->query("
            INSERT INTO income_history
            (user_id, from_user, level, income)
            VALUES
            ('$sponsor','$from_user','$level','$income')
            ");

            $conn->query("
            UPDATE users
            SET 
            wallet_balance = wallet_balance + $income,
            referral_income = referral_income + $income
            WHERE user_id='$sponsor'
            ");
        }

        $current = $sponsor;
        $level++;
    }
}
