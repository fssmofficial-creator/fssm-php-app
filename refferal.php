<?php
function updateTeamCount($conn, $user_id) {

    $parent = $conn->query("
        SELECT referred_by FROM users
        WHERE user_id='$user_id'
    ")->fetch_assoc();

    if ($parent && $parent['referred_by']) {

        $pid = $parent['referred_by'];

        $conn->query("
            UPDATE users
            SET team_count = team_count + 1
            WHERE user_id='$pid'
        ");

        updateTeamCount($conn, $pid);
    }
}
