<?php
namespace app\assets;
// lib/assets/Mailer.php
// Simple wrapper for PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

class Mailer {
    public static function sendMail($to, $subject, $body, $fromEmail, $fromName = null) {
        $mail = new PHPMailer(true);
        try {
            //Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; // Set your SMTP server
            $mail->SMTPAuth   = true;
            $mail->Username   = 'rabomuhammad60@gmail.com'; // SMTP username
            $mail->Password   = 'laysbpmthflvgqyc';   // SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            //Recipients
            $mail->setFrom($fromEmail, $fromName ?? $fromEmail);
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            echo 'Mailer Error: ' . $mail->ErrorInfo;
            return false;
        }
    }
}
