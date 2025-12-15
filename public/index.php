<?php
/**
 * Main Entry Point
 * All requests are routed through this file
 */

// Load core dependencies
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Router.php';

// Initialize services
$db = Database::getInstance();
$pdo = $db->getConnection();
$auth = new Auth();
$router = new Router();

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
    $cityFilter = $_GET['city'] ?? '';
    $minRating = $_GET['min_rating'] ?? 0;
    $sortBy = $_GET['sort'] ?? 'name'; // name, rating, city
    
    // Build dynamic query
    $query = "SELECT * FROM universities WHERE 1=1";
    $params = [];
    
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
    
    // Get reviews
    $reviewsStmt = $pdo->prepare("
        SELECT r.*, u.first_name, u.last_name 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        WHERE r.university_id = ? 
        ORDER BY r.created_at DESC
    ");
    $reviewsStmt->execute([$id]);
    $reviews = $reviewsStmt->fetchAll();
    
    require_once __DIR__ . '/../views/university/detail.php';
});

// Add Review (POST)
$router->post('/university/:id/review', function($id) use ($pdo, $auth) {
    if (!$auth->isLoggedIn()) {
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
    
    $stmt = $pdo->prepare("INSERT INTO reviews (university_id, user_id, content, rating, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$id, $userId, $content, $rating]);
    
    $_SESSION['success'] = "Yorumunuz başarıyla eklendi!";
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
    
    $result = $auth->login($email, $password);
    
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
