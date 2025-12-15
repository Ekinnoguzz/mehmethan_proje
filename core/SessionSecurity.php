<?php
/**
 * Session Security Manager
 * Handles session timeout, hijacking prevention, and CSRF tokens
 */

class SessionSecurity {
    private $sessionTimeout = 7200; // 2 hours
    private $tokenName = '_csrf_token';
    
    public function __construct() {
        $this->startSecureSession();
        $this->checkSessionTimeout();
        $this->regenerateSessionId();
    }
    
    /**
     * Start session with security flags
     */
    private function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
            ini_set('session.use_strict_mode', 1);
            session_start();
        }
    }
    
    /**
     * Check if session has timed out
     */
    private function checkSessionTimeout() {
        if (isset($_SESSION['LAST_ACTIVITY'])) {
            $inactive = time() - $_SESSION['LAST_ACTIVITY'];
            
            if ($inactive > $this->sessionTimeout) {
                // Session timed out
                session_unset();
                session_destroy();
                session_start();
                $_SESSION['session_expired'] = true;
                return false;
            }
        }
        
        $_SESSION['LAST_ACTIVITY'] = time();
        return true;
    }
    
    /**
     * Regenerate session ID periodically to prevent hijacking
     */
    private function regenerateSessionId() {
        if (!isset($_SESSION['CREATED'])) {
            $_SESSION['CREATED'] = time();
        } else if (time() - $_SESSION['CREATED'] > 1800) {
            // Regenerate every 30 minutes
            session_regenerate_id(true);
            $_SESSION['CREATED'] = time();
        }
    }
    
    /**
     * Generate CSRF token
     */
    public function generateToken() {
        if (!isset($_SESSION[$this->tokenName])) {
            $_SESSION[$this->tokenName] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$this->tokenName];
    }
    
    /**
     * Validate CSRF token
     */
    public function validateToken($token) {
        if (!isset($_SESSION[$this->tokenName])) {
            return false;
        }
        
        return hash_equals($_SESSION[$this->tokenName], $token);
    }
    
    /**
     * Get CSRF token input HTML
     */
    public function getTokenInput() {
        $token = $this->generateToken();
        return '<input type="hidden" name="' . $this->tokenName . '" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Check if session expired
     */
    public function isExpired() {
        return isset($_SESSION['session_expired']) && $_SESSION['session_expired'];
    }
    
    /**
     * Clear expired flag
     */
    public function clearExpiredFlag() {
        unset($_SESSION['session_expired']);
    }
}
