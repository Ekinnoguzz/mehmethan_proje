<?php
/**
 * Authentication Class
 * Handles User Login, Registration, and Session Management
 */

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/EmailHelper.php';

class Auth {
    private $db;
    private $pdo;
    private $emailHelper;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->pdo = $this->db->getConnection();
        $this->emailHelper = new EmailHelper();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check for remember me cookie
        if (!$this->isLoggedIn() && isset($_COOKIE['remember_user'])) {
            $this->loginFromCookie();
        }
    }

    /**
     * Register a new user
     */
    public function register($firstName, $lastName, $email, $password, $confirmPassword) {
        $errors = [];

        // Validation
        if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
            $errors[] = "Tüm alanları doldurun.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Geçerli bir e-posta adresi girin.";
        }

        if ($password !== $confirmPassword) {
            $errors[] = "Şifreler eşleşmiyor.";
        }

        if (strlen($password) < 6) {
            $errors[] = "Şifre en az 6 karakter olmalıdır.";
        }

        // Check if email already exists
        if (empty($errors)) {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = "Bu e-posta zaten kayıtlı.";
            }
        }

        // If validation passes, create user
        if (empty($errors)) {
            $hashedPassword = hashPassword($password);
            
            // Generate email verification token
            $verificationToken = bin2hex(random_bytes(32));
            $verificationExpires = date('Y-m-d H:i:s', strtotime('+24 hours'));
            
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (first_name, last_name, email, password, email_verified, email_verification_token, email_verification_expires, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
            );
            
            // Log token for debugging (server logs) — remove or disable in production
            error_log("[Auth::register] Generated verification token for {$email}: {$verificationToken}");

            try {
                $executed = $stmt->execute([$firstName, $lastName, $email, $hashedPassword, 0, $verificationToken, $verificationExpires]);
                if ($executed) {
                    // Verify token was saved
                    try {
                        $checkStmt = $this->pdo->prepare("SELECT email_verification_token, email_verification_expires FROM users WHERE email = ?");
                        $checkStmt->execute([$email]);
                        $savedRow = $checkStmt->fetch(PDO::FETCH_ASSOC);
                        $savedToken = $savedRow['email_verification_token'] ?? null;
                        $savedExpires = $savedRow['email_verification_expires'] ?? null;
                        error_log("[Auth::register] Saved token for {$email}: " . ($savedToken ?: 'NULL') . " expires: " . ($savedExpires ?: 'NULL'));

                        // Defensive fallback: if token wasn't saved for any reason, try an explicit UPDATE and re-check
                        if (empty($savedToken)) {
                            error_log("[Auth::register] Token missing after insert for {$email}, attempting UPDATE fallback.");
                            try {
                                $updateStmt = $this->pdo->prepare("UPDATE users SET email_verification_token = ?, email_verification_expires = ? WHERE email = ?");
                                $updated = $updateStmt->execute([$verificationToken, $verificationExpires, $email]);
                                if ($updated) {
                                    error_log("[Auth::register] UPDATE fallback succeeded for {$email}");
                                    $checkStmt->execute([$email]);
                                    $savedRow = $checkStmt->fetch(PDO::FETCH_ASSOC);
                                    $savedToken = $savedRow['email_verification_token'] ?? null;
                                    $savedExpires = $savedRow['email_verification_expires'] ?? null;
                                    error_log("[Auth::register] After UPDATE fallback token for {$email}: " . ($savedToken ?: 'NULL') . " expires: " . ($savedExpires ?: 'NULL'));
                                } else {
                                    $err = $updateStmt->errorInfo();
                                    error_log("[Auth::register] UPDATE fallback failed for {$email}: " . json_encode($err));
                                }
                            } catch (Exception $ue) {
                                error_log("[Auth::register] Exception during UPDATE fallback: " . $ue->getMessage());
                            }
                        }
                    } catch (Exception $e) {
                        error_log("[Auth::register] Error checking saved token: " . $e->getMessage());
                    }

                    // E-posta gönder (use EmailHelper if configured)
                    $verifyUrl = "http://" . $_SERVER['HTTP_HOST'] . "/verify-email?token=" . $verificationToken;
                    $subject = "E-posta Doğrulama - Next Uni";
                    $message = "Merhaba,\n\nNext Uni'ye hoş geldiniz!\n\nE-posta adresinizi doğrulamak için aşağıdaki linke tıklayın:\n\n$verifyUrl\n\nBu link 24 saat geçerlidir.\n\nİyi günler,\nNext Uni Ekibi";

                    // Try to use EmailHelper (SMTP) if configured, fallback to mail()
                    $emailSent = false;
                    try {
                        $emailSent = $this->emailHelper->sendVerificationEmail($email, $verificationToken);
                        if (!$emailSent) {
                            $mailResult = @mail($email, $subject, $message, "From: Next Uni <ekinoguz1@gmail.com>\r\nReply-To: ekinoguz1@gmail.com\r\nX-Mailer: PHP/" . phpversion());
                            if (!$mailResult) {
                                error_log("[Auth::register] mail() fallback failed for {$email}");
                            } else {
                                $emailSent = true;
                            }
                        }
                    } catch (Exception $e) {
                        error_log("[Auth::register] EmailHelper error: " . $e->getMessage());
                    }

                    if (!$emailSent) {
                        error_log("[Auth::register] Email sending failed for {$email}");
                    }

                    return [
                        'success' => true, 
                        'message' => 'Kayıt başarılı! E-posta adresinize doğrulama bağlantısı gönderildi. Giriş yapmadan önce e-postanızı doğrulayın.'
                    ];
                } else {
                    $err = $stmt->errorInfo();
                    error_log("[Auth::register] Insert failed: " . json_encode($err));
                    return ['success' => false, 'errors' => ['Kayıt sırasında bir hata oluştu.']];
                }
            } catch (PDOException $e) {
                error_log("[Auth::register] Exception during insert: " . $e->getMessage());
                return ['success' => false, 'errors' => ['Kayıt sırasında bir hata oluştu.']];
            }
        }

        return ['success' => false, 'errors' => $errors];
    }

    /**
     * Login user
     */
    public function login($email, $password, $rememberMe = false) {
        $errors = [];

        if (empty($email) || empty($password)) {
            $errors[] = "E-posta ve şifre gereklidir.";
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && verifyPassword($password, $user['password'])) {
            // Check if user is banned
            if ($user['is_banned'] == 1) {
                $errors[] = "Hesabınız engellenmiştir. Lütfen site yöneticisi ile iletişime geçin.";
                return ['success' => false, 'errors' => $errors];
            }
            
            // Check if email is verified
            if ($user['email_verified'] == 0) {
                $errors[] = "E-posta adresiniz doğrulanmamış. Lütfen e-postanızdaki doğrulama bağlantısına tıklayın.";
                return ['success' => false, 'errors' => $errors];
            }
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['is_admin'] = $user['is_admin'] ?? 0;
            
            // Set remember me cookie if requested
            if ($rememberMe) {
                $token = bin2hex(random_bytes(32));
                $hashedToken = hash('sha256', $token);
                
                // Store hashed token in database (you'd need a remember_tokens table)
                // For now, storing user_id in cookie (not recommended for production)
                setcookie('remember_user', $user['id'], time() + (30 * 24 * 60 * 60), '/', '', false, true); // 30 days
            }
            
            return ['success' => true, 'message' => 'Giriş başarılı!'];
        } else {
            $errors[] = "E-posta veya şifre hatalı.";
            return ['success' => false, 'errors' => $errors];
        }
    }

    /**
     * Logout user
     */
    public function logout() {
        session_unset();
        session_destroy();
        
        // Delete remember me cookie
        if (isset($_COOKIE['remember_user'])) {
            setcookie('remember_user', '', time() - 3600, '/', '', false, true);
        }
        
        return true;
    }
    
    /**
     * Login from remember me cookie
     */
    private function loginFromCookie() {
        $userId = $_COOKIE['remember_user'];
        
        if (!is_numeric($userId)) {
            return false;
        }
        
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Don't auto-login if banned
            if ($user['is_banned'] == 1) {
                return false;
            }
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['is_admin'] = $user['is_admin'] ?? 0;
            return true;
        }
        
        return false;
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Check if user is admin
     */
    public function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    }

    /**
     * Get current logged-in user
     */
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetch();
        }
        return null;
    }

    /**
     * Get user by ID
     */
    public function getUserById($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    /**
     * Redirect to a page
     */
    public function redirect($url) {
        header("Location: $url");
        exit();
    }

    /**
     * Require login - redirect if not logged in
     */
    public function requireLogin($redirectUrl = '/login') {
        if (!$this->isLoggedIn()) {
            $this->redirect($redirectUrl);
        }
    }

    /**
     * Request password reset
     */
    public function requestPasswordReset($email) {
        $errors = [];

        if (empty($email)) {
            $errors[] = "E-posta adresi gereklidir.";
            return ['success' => false, 'errors' => $errors];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Geçerli bir e-posta adresi girin.";
            return ['success' => false, 'errors' => $errors];
        }

        // Check if user exists
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            // Don't reveal if email exists or not for security
            return ['success' => true, 'message' => 'Eğer bu e-posta kayıtlıysa, şifre sıfırlama bağlantısı gönderildi.'];
        }

        // Generate reset token
        $token = bin2hex(random_bytes(32));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Store token in database
        $stmt = $this->pdo->prepare(
            "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)"
        );
        $stmt->execute([$email, $token, $expiresAt]);

        // E-posta gönder
        $resetUrl = "http://" . $_SERVER['HTTP_HOST'] . "/reset-password?token=" . $token;
        $subject = "Şifre Sıfırlama - Next Uni";
        $message = "Merhaba,\n\nŞifrenizi sıfırlamak için aşağıdaki linke tıklayın:\n\n$resetUrl\n\nBu link 1 saat geçerlidir.\n\nİyi günler,\nNext Uni Ekibi";
        $headers = "From: Next Uni <ekinoguz1@gmail.com>\r\n" .
                  "Reply-To: ekinoguz1@gmail.com\r\n" .
                  "X-Mailer: PHP/" . phpversion();
        
        mail($email, $subject, $message, $headers);

        return [
            'success' => true, 
            'message' => 'Şifre sıfırlama bağlantısı e-posta adresinize gönderildi.'
        ];
    }

    /**
     * Validate a password reset token and return details
     */
    public function validatePasswordResetToken($token) {
        if (empty($token)) {
            return ['valid' => false, 'reason' => 'Token gereklidir.'];
        }

        $stmt = $this->pdo->prepare("SELECT * FROM password_resets WHERE token = ?");
        $stmt->execute([$token]);
        $record = $stmt->fetch();

        if (!$record) {
            return ['valid' => false, 'reason' => 'Geçersiz token.'];
        }

        if ($record['used'] == 1) {
            return ['valid' => false, 'reason' => 'Bu token zaten kullanılmış.'];
        }

        // Compare expires_at properly
        if (!empty($record['expires_at']) && strtotime($record['expires_at']) < time()) {
            return ['valid' => false, 'reason' => 'Token süresi dolmuş.'];
        }

        return ['valid' => true, 'email' => $record['email']];
    }

    /**
     * Reset password with token
     */
    public function resetPassword($token, $newPassword, $confirmPassword) {
        $errors = [];

        if (empty($token) || empty($newPassword) || empty($confirmPassword)) {
            $errors[] = "Tüm alanları doldurun.";
            return ['success' => false, 'errors' => $errors];
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = "Şifreler eşleşmiyor.";
            return ['success' => false, 'errors' => $errors];
        }

        if (strlen($newPassword) < 6) {
            $errors[] = "Şifre en az 6 karakter olmalıdır.";
            return ['success' => false, 'errors' => $errors];
        }

        // Use the validator to get more specific reasons
        $validation = $this->validatePasswordResetToken($token);
        if (!$validation['valid']) {
            $errors[] = $validation['reason'];
            return ['success' => false, 'errors' => $errors];
        }

        // Update user password
        $hashedPassword = hashPassword($newPassword);
        $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$hashedPassword, $validation['email']]);

        // Mark token as used
        $stmt = $this->pdo->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
        $stmt->execute([$token]);

        return ['success' => true, 'message' => 'Şifreniz başarıyla sıfırlandı. Giriş yapabilirsiniz.'];
    }

    /**
     * Verify email with token
     */
    public function verifyEmail($token) {
        if (empty($token)) {
            return ['success' => false, 'message' => 'Doğrulama token\'ı gereklidir.'];
        }

        // Find user with this token
        $stmt = $this->pdo->prepare(
            "SELECT * FROM users WHERE email_verification_token = ? AND email_verified = 0 AND email_verification_expires > NOW()"
        );
        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Geçersiz veya süresi dolmuş doğrulama bağlantısı.'];
        }

        // Mark email as verified
        $stmt = $this->pdo->prepare(
            "UPDATE users SET email_verified = 1, email_verification_token = NULL, email_verification_expires = NULL WHERE id = ?"
        );
        $stmt->execute([$user['id']]);

        return ['success' => true, 'message' => 'E-posta adresiniz başarıyla doğrulandı. Artık giriş yapabilirsiniz.'];
    }

    /**
     * Resend verification email
     */
    public function resendVerificationEmail($email) {
        if (empty($email)) {
            return ['success' => false, 'message' => 'E-posta adresi gereklidir.'];
        }

        // Check if user exists and is not verified
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['success' => false, 'message' => 'Bu e-posta adresi kayıtlı değil.'];
        }

        if ($user['email_verified'] == 1) {
            return ['success' => false, 'message' => 'E-posta adresi zaten doğrulanmış.'];
        }

        // Generate new token
        $verificationToken = bin2hex(random_bytes(32));
        $verificationExpires = date('Y-m-d H:i:s', strtotime('+24 hours'));

        $stmt = $this->pdo->prepare(
            "UPDATE users SET email_verification_token = ?, email_verification_expires = ? WHERE id = ?"
        );
        try {
            $updated = $stmt->execute([$verificationToken, $verificationExpires, $user['id']]);
            if (!$updated) {
                $err = $stmt->errorInfo();
                error_log("[Auth::resendVerificationEmail] UPDATE failed for user {$user['id']}: " . json_encode($err));
            } else {
                error_log("[Auth::resendVerificationEmail] UPDATE succeeded for user {$user['id']}");
            }
        } catch (Exception $e) {
            error_log("[Auth::resendVerificationEmail] Exception during UPDATE: " . $e->getMessage());
        }

        // Gerçek e-posta gönder
        $emailSent = $this->emailHelper->sendVerificationEmail($email, $verificationToken);

        if ($emailSent) {
            return [
                'success' => true, 
                'message' => 'Doğrulama bağlantısı e-posta adresinize tekrar gönderildi. Lütfen e-postanızı kontrol edin.'
            ];
        } else {
            return [
                'success' => true, 
                'message' => 'Doğrulama isteği alındı ancak e-posta gönderilemedi. Lütfen site yöneticisi ile iletişime geçin.'
            ];
        }
    }

    /**
     * Change user password (for logged in users)
     */
    public function changePassword($userId, $currentPassword, $newPassword, $confirmPassword) {
        $errors = [];

        // Validation
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $errors[] = "Tüm alanları doldurun.";
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = "Yeni şifreler eşleşmiyor.";
        }

        if (strlen($newPassword) < 6) {
            $errors[] = "Yeni şifre en az 6 karakter olmalıdır.";
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        try {
            // Get user and verify current password
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user) {
                return ['success' => false, 'errors' => ['Kullanıcı bulunamadı.']];
            }

            if (!password_verify($currentPassword, $user['password'])) {
                return ['success' => false, 'errors' => ['Mevcut şifre yanlış.']];
            }

            // Update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);

            return ['success' => true, 'message' => 'Şifreniz başarıyla değiştirildi.'];

        } catch (PDOException $e) {
            error_log("Change password error: " . $e->getMessage());
            return ['success' => false, 'errors' => ['Bir hata oluştu. Lütfen tekrar deneyin.']];
        }
    }
}
