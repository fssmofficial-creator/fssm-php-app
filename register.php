



<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require "db.php";
require "send_mail.php";   // PHPMailer SMTP

$msg = "";

/* ================= FORM SUBMIT ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name   = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $ref_id = trim($_POST['referral_id'] ?? '');

    /* ================= BASIC VALIDATION ================= */
    if ($name === '' || $mobile === '' || $email === '' || $pass === '') {
        $msg = "All fields are required.";
    } else {

        /* ================= PASSWORD HASH ================= */
        $hashed_password = password_hash($pass, PASSWORD_BCRYPT);

        /* ================= UNIQUE USER ID ================= */
        do {
            $user_id = "FSSM" . rand(1000, 9999);
            $chk = $conn->prepare("SELECT user_id FROM users WHERE user_id=?");
            $chk->bind_param("s", $user_id);
            $chk->execute();
            $res = $chk->get_result();
        } while ($res->num_rows > 0);

        /* ================= REFERRAL CHECK ================= */
        $joined_under = null;
        if ($ref_id !== '') {
            $r = $conn->prepare("SELECT user_id FROM users WHERE user_id=?");
            $r->bind_param("s", $ref_id);
            $r->execute();
            if ($r->get_result()->num_rows > 0) {
                $joined_under = $ref_id;
            }
        }

        /* ================= INSERT USER ================= */
        $stmt = $conn->prepare("
            INSERT INTO users
            (user_id, name, mobile, email, password, joined_under, direct_count, created_at)
            VALUES (?, ?, ?, ?, ?, ?, 0, NOW())
        ");

        $stmt->bind_param(
            "ssssss",
            $user_id,
            $name,
            $mobile,
            $email,
            $hashed_password,
            $joined_under
        );

        if ($stmt->execute()) {

            /* ================= UPDATE DIRECT COUNT ================= */
            if ($joined_under) {
                $conn->query("
                    UPDATE users 
                    SET direct_count = direct_count + 1 
                    WHERE user_id = '$joined_under'
                ");
            }

            /* ================= SEND EMAIL (SMTP) ================= */
            $mailBody = "
                <h2>Welcome to FS Sales Marketing</h2>
                <p>Hello <b>$name</b>,</p>
                <p>Your account has been created successfully.</p>

                <p><b>User ID:</b> $user_id</p>
                <p><b>Password:</b> (the password you created)</p>

                <p><b>Referral Link:</b><br>
                https://fsssmbusiness.42web.io/register.php?ref=$user_id</p>

                <br>
                <p>Regards,<br>FS Sales Marketing Team</p>
            ";

            sendMail($email, "Registration Successful", $mailBody);

            $msg = "Registered Successfully. Your ID: <b>$user_id</b>";

        } else {
            $msg = "Registration failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>
<body>

<h2>User Registration</h2>

<?php if ($msg) echo "<p>$msg</p>"; ?>


</body>
</html>
