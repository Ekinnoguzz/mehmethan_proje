<?php
$title = 'Şifre Değiştir - Next Uni';
require_once __DIR__ . '/../layout/header.php';

if (!isset($auth) || !$auth->isLoggedIn()) {
    header("Location: /login");
    exit;
}
?>

<style>
    .change-password-container {
        max-width: 500px;
        margin: 3rem auto;
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .change-password-container h1 {
        color: var(--navy);
        margin-bottom: 2rem;
        text-align: center;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--navy);
    }

    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        box-sizing: border-box;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--orange);
    }

    .btn-submit {
        width: 100%;
        padding: 0.75rem;
        background: var(--orange);
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-submit:hover {
        background: #e55a2b;
    }

    .alert {
        padding: 0.75rem;
        margin-bottom: 1rem;
        border-radius: 6px;
    }

    .alert-error {
        color: #721c24;
        background: #f8d7da;
        border: 1px solid #f5c6cb;
    }

    .alert-success {
        color: #155724;
        background: #d4edda;
        border: 1px solid #c3e6cb;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .change-password-container {
            margin: 2rem auto;
            padding: 1.5rem;
        }

        .change-password-container h1 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .change-password-container {
            margin: 1rem auto;
            padding: 1rem;
        }

        .change-password-container h1 {
            font-size: 1.3rem;
        }

        .form-group input {
            font-size: 0.95rem;
        }
    }
</style>

<div class="change-password-container">
    <h1>Şifre Değiştir</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="/change-password">
        <div class="form-group">
            <label for="current_password">Mevcut Şifre</label>
            <input type="password" id="current_password" name="current_password" required>
        </div>

        <div class="form-group">
            <label for="new_password">Yeni Şifre</label>
            <input type="password" id="new_password" name="new_password" required minlength="6">
        </div>

        <div class="form-group">
            <label for="confirm_password">Yeni Şifre Tekrar</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        </div>

        <button type="submit" class="btn-submit">Şifreyi Değiştir</button>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
