<?php
/**
 * Lightweight backfill utility to run once per server start.
 * Ensures users with missing tokens get a token and expiry and attempts to send verification email (with mail() fallback).
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/EmailHelper.php';

class Backfill {
    // Run backfill; returns summary array
    public static function runOnce($limit = 50) {
        $db = Database::getInstance()->getConnection();
        $helper = new EmailHelper();

        $stmt = $db->prepare("SELECT id,email FROM users WHERE email_verified = 0 AND (email_verification_token IS NULL OR email_verification_expires IS NULL) LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $summary = ['checked' => count($users), 'updated' => 0, 'smtp_sent' => 0, 'mail_fallback' => 0, 'errors' => []];

        if (empty($users)) {
            return $summary;
        }

        $updateStmt = $db->prepare("UPDATE users SET email_verification_token = ?, email_verification_expires = ? WHERE id = ?");

        foreach ($users as $u) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));

            try {
                $ok = $updateStmt->execute([$token, $expires, $u['id']]);
                if ($ok) {
                    $summary['updated']++;
                } else {
                    $summary['errors'][] = "update_failed_{$u['id']}";
                    continue;
                }
            } catch (Exception $e) {
                $summary['errors'][] = "exception_update_{$u['id']}:" . $e->getMessage();
                continue;
            }

            // Try SMTP, fallback to mail()
            $sent = false;
            try {
                $sent = $helper->sendVerificationEmail($u['email'], $token);
            } catch (Exception $e) {
                // swallow, we log below
            }

            if ($sent) {
                $summary['smtp_sent']++;
            } else {
                $subject = "E-posta Doğrulama - Next Uni";
                $verifyUrl = "http://localhost:8000/verify-email?token=" . $token;
                $message = "Merhaba,\n\nE-posta adresinizi doğrulamak için: $verifyUrl\n";
                $headers = "From: Next Uni <no-reply@localhost>\r\nReply-To: no-reply@localhost\r\nX-Mailer: PHP/" . phpversion();
                $mailResult = @mail($u['email'], $subject, $message, $headers);
                if ($mailResult) {
                    $summary['mail_fallback']++;
                } else {
                    $summary['errors'][] = "mail_failed_{$u['id']}";
                }
            }
        }

        return $summary;
    }
}
