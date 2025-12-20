<?php
$title = 'Şifre Sıfırla - Next Uni';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .auth-container {
        max-width: 500px;
        margin: 3rem auto;
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .auth-container h1 {
        color: var(--navy);
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .auth-container p {
        text-align: center;
        color: #666;
        margin-bottom: 2rem;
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

    .error-list {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        border-radius: 6px;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .error-list ul {
        margin: 0;
        padding-left: 1.5rem;
    }

    .success-message {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        border-radius: 6px;
        padding: 1rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .links {
        text-align: center;
        margin-top: 1.5rem;
    }

    .links a {
        color: var(--orange);
        text-decoration: none;
        font-weight: 500;
    }

    .links a:hover {
        text-decoration: underline;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .auth-container {
            margin: 2rem auto;
            padding: 1.5rem;
        }

        .auth-container h1 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .auth-container {
            margin: 1rem auto;
            padding: 1rem;
        }

        .auth-container h1 {
            font-size: 1.3rem;
        }

        .form-group input {
            font-size: 0.95rem;
        }
    }
</style>

<div class="auth-container">
    <h1>Yeni Şifre Oluştur</h1>
    <p>Lütfen yeni şifrenizi girin.</p>

    <?php if (!empty($errors)): ?>
        <div class="error-list">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success-message">
            <?php echo htmlspecialchars($success); ?>
        </div>
        <div class="links">
            <a href="/login">Giriş Yap</a>
        </div>
    <?php else: ?>

        <?php if (isset($tokenValid) && !$tokenValid): ?>
            <div class="error-list">
                <ul>
                    <li><?php echo htmlspecialchars($tokenMessage ?? 'Geçersiz veya süresi dolmuş token.'); ?></li>
                </ul>
            </div>
            <div style="text-align:center; margin-top:1rem;">
                <a href="/forgot-password" class="btn" style="background:var(--orange); color:white; padding:0.5rem 0.9rem; border-radius:6px; text-decoration:none;">Yeni Sıfırlama İste</a>
            </div>
        <?php else: ?>
            <form method="POST" action="/reset-password?token=<?php echo htmlspecialchars($token); ?>">
                <div class="form-group">
                    <label for="password">Yeni Şifre</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Şifre Tekrar</label>
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                </div>

                <button type="submit" class="btn-submit">Şifreyi Sıfırla</button>
            </form>

            <div class="links">
                <a href="/login">Giriş Yap</a>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
