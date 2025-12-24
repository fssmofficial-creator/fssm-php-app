<?php
function checkReferralIncome($conn, $user) {

    $levels = [
        1 => ['team'=>5, 'income'=>1000],
        2 => ['team'=>25, 'income'=>2500],
        3 => ['team'=>125, 'income'=>7500],
        4 => ['team'=>625, 'income'=>25000],
        5 => ['team'=>3125, 'income'=>62500],
        6 => ['team'=>15625, 'income'=>156250]
    ];

    foreach ($levels as $level => $data) {

        if ($user['team_count'] >= $data['team']
            && $user['achieved_level'] < $level) {

            /* CREDIT INCOME */
            $conn->query("
            UPDATE users SET
                wallet_balance = wallet_balance + {$data['income']},
                referral_income = referral_income + {$data['income']},
                achieved_level = $level
            WHERE user_id='{$user['user_id']}'
            ");

            /* SAVE HISTORY */
            $conn->query("
            INSERT INTO referral_income_history
            (user_id, level, team_required, income)
            VALUES
            ('{$user['user_id']}', $level, {$data['team']}, {$data['income']})
            ");
        }
    }
}
