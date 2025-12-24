<?php
function updateTeamCount($conn, $referrer) {

    while ($referrer) {

        $conn->query("
        UPDATE users 
        SET team_count = team_count + 1 
        WHERE user_id = '$referrer'
        ");

        $res = $conn->query("
        SELECT referral_id FROM users WHERE user_id='$referrer'
        ");
        $row = $res->fetch_assoc();

        $referrer = $row['referral_id'] ?? null;
    }
}
function updateTeamCount($conn, $user_id) {
    $level = 0;
    $current = $user_id;

    while ($level < 5) {
        $row = $conn->query("
        SELECT sponsor_id FROM users WHERE user_id='$current'
        ")->fetch_assoc();

        if (!$row || !$row['sponsor_id']) break;

        $sponsor = $row['sponsor_id'];

        $conn->query("
        UPDATE users 
        SET team_count = team_count + 1 
        WHERE user_id='$sponsor'
        ");

        $current = $sponsor;
        $level++;
    }
}
function updateTeamCount($conn, $user_id) {
    $level = 0;
    $current = $user_id;

    while ($level < 5) {
        $row = $conn->query("
        SELECT sponsor_id FROM users WHERE user_id='$current'
        ")->fetch_assoc();

        if (!$row || !$row['sponsor_id']) break;

        $sponsor = $row['sponsor_id'];

        $conn->query("
        UPDATE users 
        SET team_count = team_count + 1 
        WHERE user_id='$sponsor'
        ");

        $current = $sponsor;
        $level++;
    }
}
function getReferralPercent($team) {
    if ($team >= 3125) return 15;
    if ($team >= 625)  return 12;
    if ($team >= 125)  return 10;
    if ($team >= 25)   return 7;
    if ($team >= 5)    return 5;
    return 0;
}
