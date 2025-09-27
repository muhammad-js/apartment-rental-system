<?php
// test_mail.php
require_once __DIR__ . '/lib/assets/Mailer.php';

// Update these values before testing:
$recipient = 'rabomuhammad60@gmail.com'; // Change to your email address
$sender = 'rabomuhammad60@gmail.com';    // Must match your SMTP username
$senderName = 'Landlord';     // Your name or company name

$result = Mailer::sendMail(
    $recipient,
    'Tenant Invitation',
    '<h1>This is a test email</h1><p>If you see this, PHPMailer is working!</p>',
    $sender,
    $senderName
);

if ($result) {
    echo 'Email sent successfully!';
} else {
    echo 'Failed to send email.';
}
