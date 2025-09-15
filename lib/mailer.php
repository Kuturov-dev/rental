<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

function send_email($toEmail, $toName, $subject, $htmlBody) {
    $mail = new PHPMailer(true);
    try {
        // Mailpit (Laragon) – SMTP local
        $mail->isSMTP();
        $mail->Host       = '127.0.0.1';
        $mail->Port       = 1025;
        $mail->SMTPAuth   = false;
        $mail->SMTPSecure = false;

        $mail->setFrom('no-reply@smarthome.local', 'Smart Home');
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;

        $mail->send();
        return [true, null];
    } catch (Exception $e) {
        return [false, $mail->ErrorInfo];
    }
}
