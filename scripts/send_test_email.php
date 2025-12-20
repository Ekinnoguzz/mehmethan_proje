<?php
// Test script to send a verification email using EmailHelper
require_once __DIR__ . '/../core/EmailHelper.php';

$email = 'uysbbhuys@gmail.com';
$token = 'test-token-'.bin2hex(random_bytes(8));
$helper = new EmailHelper();

echo "Sending verification email to: $email\n";
$result = $helper->sendVerificationEmail($email, $token);

if ($result) {
    var_dump(['sent' => true, 'token' => $token]);
    echo "Email sent via SMTP.\n";
} else {
    echo "SMTP send failed, attempting mail() fallback...\n";
    $subject = "E-posta Doğrulama - Next Uni";
    $verifyUrl = "http://localhost:8000/verify-email?token=" . $token;
    $message = "Merhaba,\n\nE-posta adresinizi doğrulamak için: $verifyUrl\n";
    $headers = "From: Next Uni <no-reply@localhost>\r\nReply-To: no-reply@localhost\r\nX-Mailer: PHP/" . phpversion();
    $mailResult = @mail($email, $subject, $message, $headers);
    var_dump(['smtp_sent' => false, 'mail_fallback' => $mailResult, 'token' => $token]);
}

echo "Done. Check server logs for SMTP details or errors.\n";