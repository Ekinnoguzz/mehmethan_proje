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
    $stmt = $pdo->query("SELECT * FROM universities ORDER BY rating DESC LIMIT 4");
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
    
    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = "Puan 1-5 arasında olmalı.";
        header("Location: /university/$id");
        exit;
    }
    
    // Moderasyon kontrolü
    $status = $moderator->moderateContent($content);
    
    // Yorum kaydet (status ile birlikte)
    $stmt = $pdo->prepare("INSERT INTO reviews (university_id, user_id, content, rating, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$id, $userId, $content, $rating, $status]);
    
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
        $_SESSION['error'] = 'Bu sayfaya erişim yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    // İstatistikler
    $statsQuery = "
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
        FROM reviews
    ";
    $stats = $pdo->query($statsQuery)->fetch();
    
    // Bekleyen yorumlar
    $pendingQuery = "
        SELECT r.*, u.first_name, u.last_name, 
               CONCAT(u.first_name, ' ', u.last_name) as user_name,
               uni.name as university_name
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN universities uni ON r.university_id = uni.id
        WHERE r.status = 'pending'
        ORDER BY r.created_at DESC
    ";
    $pendingReviews = $pdo->query($pendingQuery)->fetchAll();
    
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

// Admin - Moderation Actions (POST)
$router->post('/admin/moderation', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    $reviewId = (int)$_POST['review_id'];
    $action = $_POST['action']; // approve, reject, delete
    
    if ($action === 'delete') {
        // Yorumu sil
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$reviewId]);
        $_SESSION['success'] = "Yorum silindi.";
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
        $_SESSION['success'] = $message;
    }
    
    header("Location: /admin/moderation");
    exit;
});

// Admin - User Management (GET)
$router->get('/admin/users', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['error'] = 'Bu sayfaya erişim yetkiniz yok.';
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
        $_SESSION['error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    $userId = (int)$_POST['user_id'];
    
    // Kendi kendini banlayamasın
    if ($userId == $_SESSION['user_id']) {
        $_SESSION['error'] = 'Kendi hesabınızı engelleyemezsiniz!';
        header("Location: /admin/users");
        exit;
    }
    
    // Ban user
    $stmt = $pdo->prepare("UPDATE users SET is_banned = 1 WHERE id = ? AND is_admin = 0");
    $stmt->execute([$userId]);
    
    // Kullanıcının beklemedeki tüm yorumlarını reddet
    $rejectStmt = $pdo->prepare("UPDATE reviews SET status = 'rejected' WHERE user_id = ? AND status = 'pending'");
    $rejectStmt->execute([$userId]);
    
    $_SESSION['success'] = 'Kullanıcı engellendi ve bekleyen yorumları reddedildi.';
    header("Location: /admin/users");
    exit;
});

// Admin - Unban User (POST)
$router->post('/admin/users/unban', function() use ($pdo, $auth) {
    if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
        $_SESSION['error'] = 'Bu işlemi yapmaya yetkiniz yok.';
        header("Location: /");
        exit;
    }
    
    $userId = (int)$_POST['user_id'];
    
    // Unban user
    $stmt = $pdo->prepare("UPDATE users SET is_banned = 0 WHERE id = ?");
    $stmt->execute([$userId]);
    
    $_SESSION['success'] = 'Kullanıcının engeli kaldırıldı.';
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
