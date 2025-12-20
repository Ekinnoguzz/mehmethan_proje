<?php
/**
 * Email Helper Class
 * Gmail SMTP ile e-posta gönderimi
 */

class EmailHelper {
    private $gmailUser;
    private $gmailAppPassword;
    private $fromName;
    
    public function __construct() {
        // Load config from config/email.php or environment variables as a fallback
        $config = [];
        if (file_exists(__DIR__ . '/../config/email.php')) {
            $config = include __DIR__ . '/../config/email.php';
        }

        $this->gmailUser = $config['user'] ?? getenv('EMAIL_SMTP_USER') ?: 'sizin-gmail@gmail.com';
        $this->gmailAppPassword = $config['pass'] ?? getenv('EMAIL_SMTP_PASS') ?: 'xxxx xxxx xxxx xxxx';
        $this->fromName = $config['from_name'] ?? getenv('EMAIL_FROM_NAME') ?: 'Next Uni';
    }
    
    /**
     * E-posta gönder
     */
    public function sendEmail($to, $subject, $body, $isHtml = false) {
        $headers = [
            'From: ' . $this->fromName . ' <' . $this->gmailUser . '>',
            'Reply-To: ' . $this->gmailUser,
            'X-Mailer: PHP/' . phpversion(),
            'MIME-Version: 1.0'
        ];
        
        if ($isHtml) {
            $headers[] = 'Content-type: text/html; charset=utf-8';
        } else {
            $headers[] = 'Content-type: text/plain; charset=utf-8';
        }
        
        // Gmail SMTP ile gönder
        $success = $this->sendViaGmailSMTP($to, $subject, $body, $headers);
        
        return $success;
    }
    
    /**
     * Gmail SMTP ile gönder
     */
    private function sendViaGmailSMTP($to, $subject, $body, $headers) {
        $smtp_server = 'smtp.gmail.com';
        $smtp_port = 587;

        // Ensure credentials are configured
        if (empty($this->gmailUser) || empty($this->gmailAppPassword) || strpos($this->gmailAppPassword, 'xxxx') !== false) {
            error_log("[EmailHelper] SMTP credentials not configured or still placeholder values.");
            return false;
        }
        
        // SMTP bağlantısı kur
        $smtp = fsockopen($smtp_server, $smtp_port, $errno, $errstr, 30);
        
        if (!$smtp) {
            error_log("SMTP bağlantı hatası: $errstr ($errno)");
            return false;
        }
        
        // SMTP komutlarını gönder
        if (!$this->smtp_send($smtp, '', '220')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, 'EHLO ' . $_SERVER['SERVER_NAME'], '250')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, 'STARTTLS', '220')) { fclose($smtp); return false; }
        
        // TLS'i başlat
        stream_socket_enable_crypto($smtp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
        
        if (!$this->smtp_send($smtp, 'EHLO ' . $_SERVER['SERVER_NAME'], '250')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, 'AUTH LOGIN', '334')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, base64_encode($this->gmailUser), '334')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, base64_encode($this->gmailAppPassword), '235')) { fclose($smtp); return false; }
        
        if (!$this->smtp_send($smtp, 'MAIL FROM: <' . $this->gmailUser . '>', '250')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, 'RCPT TO: <' . $to . '>', '250')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, 'DATA', '354')) { fclose($smtp); return false; }
        
        // E-posta içeriği
        $email_content = "Subject: $subject\r\n";
        foreach ($headers as $header) {
            $email_content .= "$header\r\n";
        }
        $email_content .= "\r\n$body\r\n.\r\n";
        
        if (!$this->smtp_send($smtp, $email_content, '250')) { fclose($smtp); return false; }
        if (!$this->smtp_send($smtp, 'QUIT', '221')) { /* ignore quit failure */ }
        
        fclose($smtp);
        return true;
    }
    
    /**
     * SMTP komut gönder ve yanıt bekle
     */
    private function smtp_send($smtp, $command, $expected_code) {
        if (!empty($command)) {
            fputs($smtp, "$command\r\n");
        }
        
        $response = '';
        while ($line = fgets($smtp, 515)) {
            $response .= $line;
            if (substr($line, 3, 1) == ' ') break;
        }
        
        // Yanıtı kontrol et
        if (!empty($expected_code) && substr($response, 0, 3) != $expected_code) {
            error_log("SMTP Hata: Beklenen $expected_code, alınan: $response");
            return false;
        }
        
        return true;
    }
    
    /**
     * E-posta doğrulama maili gönder
     */
    public function sendVerificationEmail($email, $token) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        $verifyUrl = "http://" . $host . "/verify-email?token=" . $token;
        
        $subject = "E-posta Doğrulama - Next Uni";
        $body = "
Merhaba,

Next Uni'ye hoş geldiniz! E-posta adresinizi doğrulamak için aşağıdaki linke tıklayın:

$verifyUrl

Bu link 24 saat geçerlidir.

Eğer bu kaydı siz yapmadıysanız, bu e-postayı görmezden gelebilirsiniz.

İyi günler,
Next Uni Ekibi
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    /**
     * Şifre sıfırlama maili gönder
     */
    public function sendPasswordResetEmail($email, $token) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        $resetUrl = "http://" . $host . "/reset-password?token=" . $token;
        
        $subject = "Şifre Sıfırlama - Next Uni";
        $body = "
Merhaba,

Şifrenizi sıfırlamak için aşağıdaki linke tıklayın:

$resetUrl

Bu link 1 saat geçerlidir.

Eğer şifre sıfırlama talebinde bulunmadıysanız, bu e-postayı görmezden gelebilirsiniz.

İyi günler,
Next Uni Ekibi
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
}
