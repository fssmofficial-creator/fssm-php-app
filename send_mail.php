<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . "/mailer/PHPMailer.php";
require_once __DIR__ . "/mailer/SMTP.php";
require_once __DIR__ . "/mailer/Exception.php";

function sendMail($to, $subject, $body) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        // 👇 APNA GMAIL DETAILS
        $mail->Username = "fssm.official@gmail.com";
        $mail->Password = "gcnxfzukpiaszumv";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom("fssm.official@gmail.com", "FS Sales Marketing");
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}


