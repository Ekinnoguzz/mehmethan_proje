<?php
$title = 'Kayıt Ol - Next Uni';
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
    <h2>Kayıt Ol</h2>
    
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

    <form method="POST" action="/register">
        <div class="form-group">
            <label>Ad</label>
            <input type="text" name="first_name" required value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Soyad</label>
            <input type="text" name="last_name" required value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>E-posta</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Şifre Tekrar</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn-submit">Kayıt Ol</button>
    </form>
    
    <p style="margin-top: 1rem; text-align: center;">
        Zaten hesabın var mı? <a href="/login" style="color: var(--orange); font-weight: 600;">Giriş Yap</a>
    </p>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
