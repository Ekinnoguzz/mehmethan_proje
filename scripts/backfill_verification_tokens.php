<?php
// Backfill script: set email verification tokens for users missing them and resend verification email.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/EmailHelper.php';

$pdo = Database::getInstance()->getConnection();
$helper = new EmailHelper();

echo "Starting backfill: finding users with missing token/expiry...\n";
$stmt = $pdo->prepare("SELECT id, email FROM users WHERE email_verified = 0 AND (email_verification_token IS NULL OR email_verification_expires IS NULL)");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($users)) {
    echo "No users need backfilling.\n";
    exit(0);
}

$updated = 0;
$emailsSent = 0;
$emailsFallback = 0;

$updateStmt = $pdo->prepare("UPDATE users SET email_verification_token = ?, email_verification_expires = ? WHERE id = ?");

foreach ($users as $u) {
    $id = $u['id'];
    $email = $u['email'];
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

    try {
        $ok = $updateStmt->execute([$token, $expires, $id]);
        if ($ok) {
            $updated++;
            echo "[OK] Updated user {$id} ({$email}) with token.\n";
        } else {
            $err = $updateStmt->errorInfo();
            echo "[ERR] Failed to update user {$id}: " . json_encode($err) . "\n";
            continue;
        }
    } catch (Exception $e) {
        echo "[EXC] Exception updating user {$id}: " . $e->getMessage() . "\n";
        continue;
    }

    // Try to send verification email (SMTP via EmailHelper). If it fails, fallback to PHP mail().
    $sent = false;
    try {
        $sent = $helper->sendVerificationEmail($email, $token);
    } catch (Exception $e) {
        echo "[WARN] EmailHelper threw for {$email}: " . $e->getMessage() . "\n";
    }

    if ($sent) {
        $emailsSent++;
        echo "[MAIL] Sent via SMTP to {$email}.\n";
    } else {
        // fallback
        $subject = "E-posta Doğrulama - Next Uni";
        $verifyUrl = "http://localhost:8000/verify-email?token=" . $token;
        $message = "Merhaba,\n\nE-posta adresinizi doğrulamak için: $verifyUrl\n";
        $headers = "From: Next Uni <no-reply@localhost>\r\nReply-To: no-reply@localhost\r\nX-Mailer: PHP/" . phpversion();
        $mailResult = @mail($email, $subject, $message, $headers);
        if ($mailResult) {
            $emailsFallback++;
            echo "[MAIL-FALLBACK] Sent via mail() to {$email}.\n";
        } else {
            echo "[MAIL-FAIL] Could not send verification to {$email} via SMTP or mail().\n";
        }
    }
}

echo "Backfill complete. Updated: {$updated}, SMTP sent: {$emailsSent}, mail() fallback sent: {$emailsFallback}\n";
