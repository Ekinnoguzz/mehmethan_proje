<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Next Uni - Öğrenci Platformu'; ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        :root {
            --navy: #1e3a5f;
            --orange: #ff6b35;
            --cream: #fdf2e9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--cream);
            color: var(--navy);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: var(--orange);
            background: var(--navy);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            color: var(--navy);
            font-weight: 500;
            transition: color 0.3s;
        }

        nav a:hover {
            color: var(--orange);
        }

        .user-icon {
            font-size: 1.5rem;
            position: relative;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            transition: background 0.3s;
        }
        
        .user-menu:hover {
            background: var(--cream);
        }
        
        .user-name {
            font-weight: 600;
            color: var(--navy);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">N</div>
        <nav>
            <ul>
                <li><a href="/">Ana Sayfa</a></li>
                <li><a href="/universities">Üniversiteler</a></li>
                <li><a href="/about">Hakkımızda</a></li>
                <li><a href="/contact">İletişim</a></li>
                <?php if (isset($auth) && $auth->isLoggedIn() && $auth->isAdmin()): ?>
                    <li><a href="/admin/moderation" style="color: #f57c00;">🛡️ Moderasyon</a></li>
                    <li><a href="/admin/users" style="color: #f57c00;">👥 Kullanıcılar</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="user-icon">
            <?php if (isset($auth) && $auth->isLoggedIn()): ?>
                <div class="user-menu">
                    <span class="user-name">👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Kullanıcı'); ?></span>
                    <a href="/logout" style="color: var(--orange); text-decoration: none; margin-left: 1rem;" title="Çıkış Yap">Çıkış</a>
                </div>
            <?php else: ?>
                <a href="/login" class="user-menu" style="text-decoration: none;">
                    <span style="color: var(--navy);">👤 Giriş Yap</span>
                </a>
            <?php endif; ?>
        </div>
    </header>
    <main class="container">
