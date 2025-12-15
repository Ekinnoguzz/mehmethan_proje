<?php
/**
 * Authentication Class
 * Handles User Login, Registration, and Session Management
 */

require_once __DIR__ . '/../config/db.php';

class Auth {
    private $db;
    private $pdo;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->pdo = $this->db->getConnection();
        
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
            $stmt = $this->pdo->prepare(
                "INSERT INTO users (first_name, last_name, email, password, created_at) VALUES (?, ?, ?, ?, NOW())"
            );
            
            if ($stmt->execute([$firstName, $lastName, $email, $hashedPassword])) {
                return ['success' => true, 'message' => 'Kayıt başarılı! Giriş yapabilirsiniz.'];
            } else {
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
}
