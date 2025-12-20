<?php
$title = 'E-posta Doğrulama - Next Uni';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .verification-container {
        max-width: 600px;
        margin: 3rem auto;
        background: white;
        padding: 3rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    .verification-container h1 {
        color: var(--navy);
        margin-bottom: 1rem;
    }

    .verification-container p {
        color: #555;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .success-icon {
        font-size: 4rem;
        color: #28a745;
        margin-bottom: 1rem;
    }

    .error-icon {
        font-size: 4rem;
        color: #dc3545;
        margin-bottom: 1rem;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 2rem;
        background: var(--orange);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        transition: background 0.3s;
    }

    .btn:hover {
        background: #e55a2b;
    }
</style>

<div class="verification-container">
    <?php if ($success): ?>
        <div class="success-icon">✓</div>
        <h1>E-posta Doğrulandı!</h1>
        <p><?php echo htmlspecialchars($message); ?></p>
        <a href="/login" class="btn">Giriş Yap</a>
    <?php else: ?>
        <div class="error-icon">✗</div>
        <h1>Doğrulama Başarısız</h1>
        <p><?php echo htmlspecialchars($message); ?></p>
        <a href="/" class="btn">Ana Sayfaya Dön</a>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
