<?php
/**
 * Main Entry Point
 * All requests are routed through this file
 */

// Load core dependencies
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Moderator.php';
require_once __DIR__ . '/../core/SessionSecurity.php';

// Initialize services
$db = Database::getInstance();
$pdo = $db->getConnection();
$auth = new Auth();
$router = new Router();
$moderator = new Moderator();
$sessionSec = new SessionSecurity();

// Run a lightweight backfill once per server boot to auto-fix missing verification tokens
// Use a lock file so this does NOT run on every request in development (prevents repeated runs).
try {
    $lockDir = __DIR__ . '/../storage';
    if (!is_dir($lockDir)) {
        @mkdir($lockDir, 0755, true);
    }

    $lockFile = $lockDir . '/.backfill_done';

    // Allow forcing a backfill by setting BACKFILL_FORCE=1 in env
    $force = getenv('BACKFILL_FORCE') === '1';

    if ($force || !file_exists($lockFile)) {
        require_once __DIR__ . '/../core/Backfill.php';
        $backfillSummary = Backfill::runOnce(50); // update up to 50 missing rows per run
        if ($backfillSummary['updated'] > 0) {
            error_log('[Backfill] Updated ' . $backfillSummary['updated'] . ' users, smtp_sent=' . $backfillSummary['smtp_sent'] . ', mail_fallback=' . $backfillSummary['mail_fallback']);
        }

        // create the lock file to avoid repeated runs
        @file_put_contents($lockFile, json_encode(['ts' => time(), 'summary' => $backfillSummary]));
    }
} catch (Exception $e) {
    error_log('[Backfill] Exception: ' . $e->getMessage());
}

// Check for session expiry
if ($sessionSec->isExpired()) {
    $_SESSION['error'] = 'Oturumunuz zaman aşımına uğradı. Lütfen tekrar giriş yapın.';
    $sessionSec->clearExpiredFlag();
    if ($auth->isLoggedIn()) {
        $auth->logout();
    }
}

// ============================================
// ROUTES DEFINITION
// ============================================

// Home Page
$router->get('/', function() use ($pdo, $auth) {
    $stmt = $pdo->query("SELECT * FROM universities ORDER BY rating DESC LIMIT 3");
    $universities = $stmt->fetchAll();
    
    require_once __DIR__ . '/../views/home.php';
});

// Universities List with Filtering
$router->get('/universities', function() use ($pdo, $auth) {
    // Get filter parameters
    $searchFilter = $_GET['search'] ?? '';
    $cityFilter = $_GET['city'] ?? '';
    $minRating = $_GET['min_rating'] ?? 0;
    $sortBy = $_GET['sort'] ?? 'name'; // name, rating, city
    
    // Build dynamic query
    $query = "SELECT * FROM universities WHERE 1=1";
    $params = [];
    
    // Apply search filter
    if (!empty($searchFilter)) {
        $query .= " AND name LIKE ?";
        $params[] = '%' . $searchFilter . '%';
    }
    
    // Apply city filter
    if (!empty($cityFilter)) {
        $query .= " AND city = ?";
        $params[] = $cityFilter;
    }
    
    // Apply rating filter
    if ($minRating > 0) {
        $query .= " AND rating >= ?";
        $params[] = $minRating;
    }
    
    // Apply sorting
    switch ($sortBy) {
        case 'rating':
            $query .= " ORDER BY rating DESC, name ASC";
            break;
        case 'city':
            $query .= " ORDER BY city ASC, name ASC";
            break;
        default:
            $query .= " ORDER BY name ASC";
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $universities = $stmt->fetchAll();
    
    // Get unique cities for filter dropdown
    $citiesStmt = $pdo->query("SELECT DISTINCT city FROM universities ORDER BY city ASC");
    $cities = $citiesStmt->fetchAll(PDO::FETCH_COLUMN);
    
    require_once __DIR__ . '/../views/university/list.php';
});

// University Detail
$router->get('/university/:id', function($id) use ($pdo, $auth) {
    $stmt = $pdo->prepare("SELECT * FROM universities WHERE id = ?");
    $stmt->execute([$id]);
    $university = $stmt->fetch();
    
    if (!$university) {
        header("Location: /universities");
        exit;
    }
    
    // Get reviews (sadece onaylı yorumları göster)
    $reviewsStmt = $pdo->prepare("
        SELECT r.*, u.first_name, u.last_name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.university_id = ? AND r.status = 'approved'
        ORDER BY r.created_at DESC
    ");
    $reviewsStmt->execute([$id]);
    $reviews = $reviewsStmt->fetchAll();
    
    require_once __DIR__ . '/../views/university/detail.php';
});

// Add Review (POST)
$router->post('/university/:id/review', function($id) use ($pdo, $auth, $moderator) {
    if (!$auth->isLoggedIn()) {
        header("Location: /login");
        exit;
    }
    
    // Check if user is banned
    $userCheck = $pdo->prepare("SELECT is_banned FROM users WHERE id = ?");
    $userCheck->execute([$_SESSION['user_id']]);
    $userData = $userCheck->fetch();
    
    if ($userData && $userData['is_banned'] == 1) {
        session_unset();
        session_destroy();
        $_SESSION['error'] = "Hesabınız engellenmiştir.";
        header("Location: /login");
        exit;
    }
    
    $rating = (int)$_POST['rating'];
    $content = sanitize($_POST['content']);
    $userId = $_SESSION['user_id'];
    
    // Connection details
    $connectionType = $_POST['connection_type'] ?? 'none';
    $connectionYears = null;
    
    // Map the specific year inputs to connection_years
    if ($connectionType === 'student' && !empty($_POST['student_year'])) {
        $connectionYears = (int)$_POST['student_year'];
    } elseif ($connectionType === 'graduate' && !empty($_POST['graduate_years'])) {
        $connectionYears = (int)$_POST['graduate_years'];
    } elseif ($connectionType === 'faculty' && !empty($_POST['faculty_years'])) {
        $connectionYears = (int)$_POST['faculty_years'];
    } elseif ($connectionType === 'staff' && !empty($_POST['staff_years'])) {
        $connectionYears = (int)$_POST['staff_years'];
    }
    
    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = "Puan 1-5 arasında olmalı.";
        header("Location: /university/$id");
        exit;
    }
    
    // Moderasyon kontrolü - flag kontrolü (yoruzlar artık admin onayına düşüyor)
    $isFlagged = $moderator->isClean($content) ? 0 : 1;
    $status = 'pending'; // tüm yorumlar önce admin onayına düşsün
    
    // Yorum kaydet (status, flagged ve connection bilgileri ile birlikte)
    $stmt = $pdo->prepare("INSERT INTO reviews (university_id, user_id, content, rating, connection_type, connection_years, status, is_flagged, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$id, $userId, $content, $rating, $connectionType, $connectionYears, $status, $isFlagged]);
    
    // Bilgilendirme mesajı
    $moderationMessage = $moderator->getModerationMessage($status);

    // Spam/Brigading kontrolü - 1 saat içinde 10+ yorum var mı?
    $spamCheck = $moderator->checkSpamActivity($pdo, $id, 10);
    
    if ($spamCheck['isSuspicious']) {
        // Şüpheli aktivite tespit edildi
        $_SESSION['warning'] = "⚠️ Bu üniversiteye kısa sürede çok fazla yorum yapıldı. Tüm yorumlar incelemeye alındı.";
        
        // Admin varsa bildirim ekle
        if ($auth->isAdmin()) {
            $_SESSION['admin_alert'] = "🚨 SPAM ALERT: {$spamCheck['count']} yorum/saat tespit edildi. {$spamCheck['flagged']} yorum incelemeye alındı.";
        }
    }
    
    // Sadece onaylı yorumlar ortalamaya dahil edilir
    $avgStmt = $pdo->prepare("
        UPDATE universities 
        SET rating = (
            SELECT ROUND(AVG(rating), 1) 
            FROM reviews 
            WHERE university_id = ? AND status = 'approved'
        )
        WHERE id = ?
    ");
    $avgStmt->execute([$id, $id]);
    
    // Kullanıcıya bilgi ver
    if (!isset($_SESSION['warning'])) {
        $_SESSION['success'] = $moderator->getModerationMessage($status);
    }
    header("Location: /university/$id");
    exit;
});

// Login Page (GET)
$router->get('/login', function() use ($auth) {
    if ($auth->isLoggedIn()) {
        header("Location: /");
        exit;
    }
    
    $errors = [];
    $success = '';
    
    require_once __DIR__ . '/../views/auth/login.php';
});

// Login Process (POST)
$router->post('/login', function() use ($auth) {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rememberMe = isset($_POST['remember_me']);
    
    $result = $auth->login($email, $password, $rememberMe);
    
    if ($result['success']) {
        header("Location: /");
        exit;
    } else {
        $errors = $result['errors'];
        $success = '';
        require_once __DIR__ . '/../views/auth/login.php';
    }
});

// Register Page (GET)
$router->get('/register', function() use ($auth) {
    if ($auth->isLoggedIn()) {
        header("Location: /");
        exit;
    }
    
    $errors = [];
    $success = '';
    
    require_once __DIR__ . '/../views/auth/register.php';
});

// Register Process (POST)
$router->post('/register', function() use ($auth) {
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $result = $auth->register($firstName, $lastName, $email, $password, $confirmPassword);
    
    if ($result['success']) {
        $errors = [];
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
        $success = '';
    }
    
    require_once __DIR__ . '/../views/auth/register.php';
});

// Logout
$router->get('/logout', function() use ($auth) {
    $auth->logout();
    header("Location: /");
    exit;
});

// Forgot Password Page (GET)
$router->get('/forgot-password', function() use ($auth) {
    if ($auth->isLoggedIn()) {
        header("Location: /");
        exit;
    }
    
    $errors = [];
    $success = '';
    
    require_once __DIR__ . '/../views/auth/forgot_password.php';
});

// Forgot Password Process (POST)
$router->post('/forgot-password', function() use ($auth) {
    $email = sanitize($_POST['email'] ?? '');
    
    $result = $auth->requestPasswordReset($email);
    
    if ($result['success']) {
        $errors = [];
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
        $success = '';
    }
    
    require_once __DIR__ . '/../views/auth/forgot_password.php';
});

// Reset Password Page (GET)
$router->get('/reset-password', function() use ($auth) {
    if ($auth->isLoggedIn()) {
        header("Location: /");
        exit;
    }
    
    $token = $_GET['token'] ?? '';
    
    if (empty($token)) {
        header("Location: /login");
        exit;
    }
    
    $errors = [];
    $success = '';

    // Validate token so we can show a friendly message on GET
    $tokenValidation = $auth->validatePasswordResetToken($token);
    $tokenValid = $tokenValidation['valid'];
    $tokenMessage = $tokenValidation['valid'] ? '' : $tokenValidation['reason'];
    
    require_once __DIR__ . '/../views/auth/reset_password.php';
});

// Reset Password Process (POST)
$router->post('/reset-password', function() use ($auth) {
    $token = $_GET['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $result = $auth->resetPassword($token, $password, $confirmPassword);
    
    if ($result['success']) {
        $errors = [];
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
        $success = '';
    }
    
    require_once __DIR__ . '/../views/auth/reset_password.php';
});

// Email Verification (GET)
$router->get('/verify-email', function() use ($auth) {
    $token = $_GET['token'] ?? '';
    
    if (empty($token)) {
        $success = false;
        $message = 'Doğrulama token\'ı bulunamadı.';
    } else {
        $result = $auth->verifyEmail($token);
        $success = $result['success'];
        $message = $result['message'];
    }
    
    require_once __DIR__ . '/../views/auth/verify_email.php';
});

// Resend Verification Email (GET)
$router->get('/resend-verification', function() use ($auth) {
    if ($auth->isLoggedIn()) {
        header("Location: /");
        exit;
    }
    
    $email = $_GET['email'] ?? '';
    
    if (empty($email)) {
        header("Location: /login");
        exit;
    }
    
    $result = $auth->resendVerificationEmail($email);
    
    $success = $result['success'];
    $message = $result['message'];
    
    require_once __DIR__ . '/../views/auth/verify_email.php';
});

// Change Password Page (GET)
$router->get('/change-password', function() use ($auth) {
    if (!$auth->isLoggedIn()) {
        header("Location: /login");
        exit;
    }
    
    $errors = [];
    $success = '';
    
    require_once __DIR__ . '/../views/auth/change_password.php';
});

// Change Password Process (POST)
$router->post('/change-password', function() use ($auth) {
    if (!$auth->isLoggedIn()) {
        header("Location: /login");
        exit;
    }
    
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $result = $auth->changePassword($_SESSION['user_id'], $currentPassword, $newPassword, $confirmPassword);
    
    if ($result['success']) {
        $errors = [];
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
        $success = '';
    }
    
    require_once __DIR__ . '/../views/auth/change_password.php';
});

// Profile Page (GET)
$router->get('/profile', function() use ($auth, $pdo) {
    if (!$auth->isLoggedIn()) {
        header("Location: /login");
        exit;
    }
    
    // Get user info
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    // Get user's reviews with university names
    $stmt = $pdo->prepare("
        SELECT r.*, u.name as university_name 
        FROM reviews r 
        JOIN universities u ON r.university_id = u.id 
        WHERE r.user_id = ? 
        ORDER BY r.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $reviews = $stmt->fetchAll();
    
    require_once __DIR__ . '/../views/auth/profile.php';
});

// Change Password Process (POST)
$router->post('/change-password', function() use ($auth) {
    if (!$auth->isLoggedIn()) {
        header("Location: /login");
        exit;
    }
    
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    $result = $auth->changePassword($_SESSION['user_id'], $currentPassword, $newPassword, $confirmPassword);
    
    if ($result['success']) {
        $errors = [];
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
        $success = '';
    }
    
    require_once __DIR__ . '/../views/auth/change_password.php';
});

// Resend Verification Email (GET)
$router->get('/resend-verification-old', function() use ($auth) {
    if ($auth->isLoggedIn()) {
        header("Location: /");
        exit;
    }
    
    $email = $_GET['email'] ?? '';
    
    if (empty($email)) {
        $_SESSION['error'] = 'E-posta adresi gereklidir.';
        header("Location: /login");
        exit;
    }
    
    $result = $auth->resendVerificationEmail($email);
    
    if ($result['success']) {
        $_SESSION['success'] = $result['message'];
    } else {
        $_SESSION['error'] = $result['message'];
    }
    
    header("Location: /login");
    exit;
});

// About Page
$router->get('/about', function() use ($auth) {
    $title = 'Hakkımızda - Next Uni';
    require_once __DIR__ . '/../views/layout/header.php';
    ?>
    <div style="background: white; padding: 3rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <h1 style="color: var(--navy); margin-bottom: 1.5rem;">Hakkımızda</h1>
        <p style="color: #555; line-height: 1.8; margin-bottom: 1rem;">
            Next Uni, öğrencilerin üniversite seçim süreçlerinde doğru kararlar alabilmeleri için geliştirilmiş bir platformdur.
        </p>
        <p style="color: #555; line-height: 1.8;">
            Amacımız, gerçek öğrenci deneyimlerini paylaşarak, geleceğin öğrencilerine rehberlik etmektir.
        </p>
    </div>
    <?php
    require_once __DIR__ . '/../views/layout/footer.php';
});

// Contact Page
$router->get('/contact', function() use ($auth) {
    $title = 'İletişim - Next Uni';
    require_once __DIR__ . '/../views/layout/header.php';
    ?>
    <div style="background: white; padding: 3rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <h1 style="color: var(--navy); margin-bottom: 1.5rem;">İletişim</h1>
        <p style="color: #555; line-height: 1.8; margin-bottom: 1rem;">
            <strong>E-posta:</strong> info@nextuni.com
        </p>
        <p style="color: #555; line-height: 1.8;">
            <strong>Telefon:</strong> +90 555 123 45 67
        </p>
    </div>
    <?php
    require_once __DIR__ . '/../views/layout/footer.php';
});

// Admin - Moderation Panel (GET)
$router->get('/admin/moderation', function() use ($pdo, $auth) {
    // Sadece admin kullanıcılar erişebilir
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu sayfaya erişim yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    // İstatistikler (flagged sayısını ekledik)
    $statsQuery = "
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' AND is_flagged = 0 THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN status = 'pending' AND is_flagged = 1 THEN 1 ELSE 0 END) as flagged
        FROM reviews
    ";
    $stats = $pdo->query($statsQuery)->fetch();
    
    // Bekleyen - İşaretlenen (flagged) yorumlar
    $flaggedPendingQuery = "
        SELECT r.*, u.first_name, u.last_name, 
               CONCAT(u.first_name, ' ', u.last_name) as user_name,
               uni.name as university_name
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN universities uni ON r.university_id = uni.id
        WHERE r.status = 'pending' AND r.is_flagged = 1
        ORDER BY r.created_at DESC
    ";
    $flaggedPending = $pdo->query($flaggedPendingQuery)->fetchAll();

    // Bekleyen - Normal yorumlar
    $normalPendingQuery = "
        SELECT r.*, u.first_name, u.last_name, 
               CONCAT(u.first_name, ' ', u.last_name) as user_name,
               uni.name as university_name
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN universities uni ON r.university_id = uni.id
        WHERE r.status = 'pending' AND r.is_flagged = 0
        ORDER BY r.created_at DESC
    ";
    $normalPending = $pdo->query($normalPendingQuery)->fetchAll();
    
    // Onaylı yorumlar (son 20)
    $approvedQuery = "
        SELECT r.*, u.first_name, u.last_name,
               CONCAT(u.first_name, ' ', u.last_name) as user_name,
               uni.name as university_name
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN universities uni ON r.university_id = uni.id
        WHERE r.status = 'approved'
        ORDER BY r.created_at DESC
        LIMIT 20
    ";
    $approvedReviews = $pdo->query($approvedQuery)->fetchAll();
    
    // Reddedilen yorumlar
    $rejectedQuery = "
        SELECT r.*, u.first_name, u.last_name,
               CONCAT(u.first_name, ' ', u.last_name) as user_name,
               uni.name as university_name
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN universities uni ON r.university_id = uni.id
        WHERE r.status = 'rejected'
        ORDER BY r.created_at DESC
    ";
    $rejectedReviews = $pdo->query($rejectedQuery)->fetchAll();
    
    // Tüm yorumlar (son 50)
    $allQuery = "
        SELECT r.*, u.first_name, u.last_name,
               CONCAT(u.first_name, ' ', u.last_name) as user_name,
               uni.name as university_name
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN universities uni ON r.university_id = uni.id
        ORDER BY r.created_at DESC
        LIMIT 50
    ";
    $allReviews = $pdo->query($allQuery)->fetchAll();
    
    require_once __DIR__ . '/../views/admin/moderation.php';
});

// Admin - Moderation Bulk Actions (POST)
$router->post('/admin/moderation/bulk', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }

    if (empty($_POST['review_ids']) || !is_array($_POST['review_ids'])) {
        $_SESSION['admin_error'] = 'Lütfen en az bir yorum seçin.';
        header('Location: /admin/moderation');
        exit;
    }

    $ids = array_map('intval', $_POST['review_ids']);
    $action = $_POST['bulk_action'] ?? '';

    if ($action === 'delete') {
        $in = implode(',', array_fill(0, count($ids), '?'));
        // find affected universities before deleting
        $uniStmt = $pdo->prepare("SELECT DISTINCT university_id FROM reviews WHERE id IN ($in)");
        $uniStmt->execute($ids);
        $unis = $uniStmt->fetchAll();

        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id IN ($in)");
        $stmt->execute($ids);

        // update ratings for affected universities
        foreach ($unis as $u) {
            $avgStmt = $pdo->prepare(
                "UPDATE universities SET rating = (
                    SELECT ROUND(AVG(rating), 1) FROM reviews WHERE university_id = ? AND status = 'approved'
                ) WHERE id = ?"
            );
            $avgStmt->execute([$u['university_id'], $u['university_id']]);
        }

        $_SESSION['admin_success'] = 'Seçilen yorumlar silindi.';
    } elseif (in_array($action, ['approve','reject'])) {
        $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
        $in = implode(',', array_fill(0, count($ids), '?'));
        $params = $ids;
        array_unshift($params, $newStatus);
        $updateStmt = $pdo->prepare("UPDATE reviews SET status = ? WHERE id IN ($in)");
        $updateStmt->execute($params);

        // Update universities ratings affected
        $uniStmt = $pdo->prepare("SELECT DISTINCT university_id FROM reviews WHERE id IN ($in)");
        $uniStmt->execute($ids);
        $unis = $uniStmt->fetchAll();
        foreach ($unis as $u) {
            $avgStmt = $pdo->prepare("\n                UPDATE universities \n                SET rating = (\n                    SELECT ROUND(AVG(rating), 1) \n                    FROM reviews \n                    WHERE university_id = ? AND status = 'approved'\n                )\n                WHERE id = ?\n            ");
            $avgStmt->execute([$u['university_id'], $u['university_id']]);
        }

        $_SESSION['admin_success'] = ($action === 'approve') ? 'Seçilen yorumlar onaylandı.' : 'Seçilen yorumlar reddedildi.';
    }

    $returnTab = $_POST['return_tab'] ?? '';
    $allowed = ['pending','flagged','approved','rejected','all'];
    $anchor = in_array($returnTab, $allowed) ? ('#tab-' . $returnTab) : '';
    header('Location: /admin/moderation' . $anchor);
    exit;
});
// Admin - Moderation Actions (POST)
$router->post('/admin/moderation', function() use ($pdo, $auth) {
        if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    $reviewId = (int)$_POST['review_id'];
    $action = $_POST['action']; // approve, reject, delete
    
    if ($action === 'delete') {
        // find university before deleting
        $uStmt = $pdo->prepare("SELECT university_id FROM reviews WHERE id = ?");
        $uStmt->execute([$reviewId]);
        $uRow = $uStmt->fetch();
        $uniId = $uRow['university_id'] ?? null;

        // Yorumu sil
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$reviewId]);

        // Update university rating if we have the id
        if ($uniId) {
            $avgStmt = $pdo->prepare("\n            UPDATE universities \n            SET rating = (\n                SELECT ROUND(AVG(rating), 1) \n                FROM reviews \n                WHERE university_id = ? AND status = 'approved'\n            )\n            WHERE id = ?\n        ");
            $avgStmt->execute([$uniId, $uniId]);
        }

        $_SESSION['admin_success'] = "Yorum silindi.";
    } else {
        // Durumu güncelle
        $newStatus = ($action === 'approve') ? 'approved' : 'rejected';
        $stmt = $pdo->prepare("UPDATE reviews SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $reviewId]);
        
        // Eğer onaylandıysa veya reddedildiyse, üniversite puanını güncelle
        $reviewData = $pdo->prepare("SELECT university_id FROM reviews WHERE id = ?");
        $reviewData->execute([$reviewId]);
        $uniId = $reviewData->fetch()['university_id'];
        
        $avgStmt = $pdo->prepare("
            UPDATE universities 
            SET rating = (
                SELECT ROUND(AVG(rating), 1) 
                FROM reviews 
                WHERE university_id = ? AND status = 'approved'
            )
            WHERE id = ?
        ");
        $avgStmt->execute([$uniId, $uniId]);
        
        $message = ($action === 'approve') ? 'Yorum onaylandı.' : 'Yorum reddedildi.';
        $_SESSION['admin_success'] = $message;
    }
    
    $returnTab = $_POST['return_tab'] ?? '';
    $allowed = ['pending','flagged','approved','rejected','all'];
    $anchor = in_array($returnTab, $allowed) ? ('#tab-' . $returnTab) : '';
    header("Location: /admin/moderation" . $anchor);
    exit;
});

// Admin - User Management (GET)
$router->get('/admin/users', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu sayfaya erişim yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    // İstatistikler
    $statsQuery = "
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN is_banned = 0 THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN is_banned = 1 THEN 1 ELSE 0 END) as banned,
            SUM(CASE WHEN is_admin = 1 THEN 1 ELSE 0 END) as admins
        FROM users
    ";
    $stats = $pdo->query($statsQuery)->fetch();
    
    // Kullanıcı listesi
    $usersQuery = "
        SELECT u.*, 
               (SELECT COUNT(*) FROM reviews WHERE user_id = u.id) as review_count
        FROM users u
        ORDER BY u.created_at DESC
    ";
    $users = $pdo->query($usersQuery)->fetchAll();
    
    require_once __DIR__ . '/../views/admin/users.php';
});

// Admin - Ban User (POST)
$router->post('/admin/users/ban', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    $userId = (int)$_POST['user_id'];
    
    // Kendi kendini banlayamasın
    if ($userId == $_SESSION['user_id']) {
        $_SESSION['admin_error'] = 'Kendi hesabınızı engelleyemezsiniz!';
        header("Location: /admin/users");
        exit;
    }
    
    // Ban user
    $stmt = $pdo->prepare("UPDATE users SET is_banned = 1 WHERE id = ? AND is_admin = 0");
    $stmt->execute([$userId]);
    
    // Kullanıcının beklemedeki tüm yorumlarını reddet
    $rejectStmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE user_id = ? AND status = 'pending'");
    $rejectStmt->execute([$userId]);
    
    $_SESSION['admin_success'] = 'Kullanıcı engellendi ve bekleyen yorumları reddedildi.';
    header("Location: /admin/users");
    exit;
});

// Admin - Resend Verification Email for User (POST)
$router->post('/admin/users/resend-verification', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /admin/users");
        exit;
    }

    $email = $_POST['email'] ?? '';
    if (empty($email)) {
        $_SESSION['admin_error'] = 'E-posta adresi gerekli.';
        header("Location: /admin/users");
        exit;
    }

    $result = $auth->resendVerificationEmail($email);
    if ($result['success']) {
        $_SESSION['admin_success'] = $result['message'];
    } else {
        $_SESSION['admin_error'] = $result['message'];
    }

    header("Location: /admin/users");
    exit;
});

// Admin - Unban User (POST)
$router->post('/admin/users/unban', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['admin_error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    $userId = (int)$_POST['user_id'];
    
    // Unban user
    $stmt = $pdo->prepare("UPDATE users SET is_banned = 0 WHERE id = ?");
    $stmt->execute([$userId]);
    
    $_SESSION['admin_success'] = 'Kullanıcının engeli kaldırıldı.';
    header("Location: /admin/users");
    exit;
});

// 404 Not Found Handler
$router->notFound(function() use ($auth) {
    http_response_code(404);
    $title = '404 - Sayfa Bulunamadı';
    require_once __DIR__ . '/../views/layout/header.php';
    ?>
    <div style="text-align: center; padding: 5rem 0;">
        <h1 style="color: var(--navy); font-size: 5rem;">404</h1>
        <p style="color: #555; font-size: 1.5rem; margin: 1rem 0;">Sayfa Bulunamadı</p>
        <a href="/" style="color: var(--orange); font-weight: 600; text-decoration: none;">Ana Sayfaya Dön</a>
    </div>
    <?php
    require_once __DIR__ . '/../views/layout/footer.php';
});

// ============================================
// DISPATCH THE REQUEST
// ============================================
$router->dispatch();
