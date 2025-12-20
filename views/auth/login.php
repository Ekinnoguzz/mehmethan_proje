<?php
$title = 'Giriş Yap - Next Uni';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .form-container {
        max-width: 500px;
        margin: 3rem auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .form-container h2 {
        color: var(--navy);
        margin-bottom: 1.5rem;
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
    
    .btn-submit:disabled {
        background: #ccc;
        cursor: not-allowed;
    }
    
    .btn-submit.loading {
        position: relative;
        color: transparent;
    }
    
    .btn-submit.loading::after {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        top: 50%;
        left: 50%;
        margin-left: -8px;
        margin-top: -8px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spinner 0.6s linear infinite;
    }
    
    @keyframes spinner {
        to { transform: rotate(360deg); }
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
        .form-container {
            margin: 2rem auto;
            padding: 1.5rem;
        }

        .form-container h2 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .form-container {
            margin: 1rem auto;
            padding: 1rem;
        }

        .form-container h2 {
            font-size: 1.3rem;
        }

        .form-group input {
            font-size: 0.95rem;
        }
    }
</style>

<section class="form-container">
    <h2>Giriş Yap</h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <p><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></p>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <p><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></p>
        </div>
    <?php endif; ?>
    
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

    <form method="POST" action="/login">
        <div class="form-group">
            <label>E-posta</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="remember_me" id="remember_me" style="width: auto;">
            <label for="remember_me" style="margin-bottom: 0;">Beni Hatırla</label>
        </div>
        <button type="submit" class="btn-submit">Giriş Yap</button>
    </form>
    
    <p style="margin-top: 1rem; text-align: center;">
        <a href="/forgot-password" style="color: var(--navy); font-weight: 500;">Şifremi Unuttum</a>
    </p>
    
    <p style="margin-top: 0.5rem; text-align: center;">
        Hesabın yok mu? <a href="/register" style="color: var(--orange); font-weight: 600;">Kayıt Ol</a>
    </p>
</section>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const btn = this.querySelector('.btn-submit');
        btn.classList.add('loading');
        btn.disabled = true;
    });
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
