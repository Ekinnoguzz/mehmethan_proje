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
    public function login($email, $password) {
        $errors = [];

        if (empty($email) || empty($password)) {
            $errors[] = "E-posta ve şifre gereklidir.";
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && verifyPassword($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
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
        return true;
    }

    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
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
