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

        html {
            height: 100%;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            padding: 1.5rem 5%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        /* inner wrapper constrains width and controls layout */
        .header-inner {
            max-width: 1400px;
            width: calc(100% - 2rem);
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            flex: 0 0 auto;
            margin-right: 0.5rem;
        }

        nav {
            flex: 1;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 0.5rem;
            margin-left: 0; /* removed left offset so centering works */
        }

        .user-icon {
            flex: 0 0 auto;
        }

        .logo img {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            object-fit: cover;
            transition: all 0.3s;
            border: 2px solid var(--orange);
        }

        .logo img:hover {
            transform: translateY(-2px);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
            flex-wrap: nowrap;
            overflow: hidden; /* prevent wrapping; show scrolling on small containers */
            -webkit-overflow-scrolling: touch;
        }

        .nav-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
        }

        nav a {
            white-space: nowrap;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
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
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
            flex: 1;
        }

        /* Mobile/Small screens: collapse menu earlier to avoid wrapping */
        @media (max-width: 920px) {

            header {
                /* keep logo, toggle, user on one row */
                flex-direction: row;
                align-items: center;
                gap: 0.4rem;
                padding: 0.5rem;
                position: relative; /* for positioning dropdown */
            }

            .logo {
                flex: 0 0 auto;
            }

            .logo img {
                width: 38px;
                height: 38px;
            }

            nav {
                order: 2;
                width: auto;
                position: static;
                transform: none;
                margin-left: 0.4rem;
            }

            .nav-toggle {
                display: block;
                font-size: 1.2rem;
                padding: 0.25rem;
            }

            /* Dropdown style: hidden by default and appears below the header */
            nav ul {
                display: none;
                flex-direction: column;
                gap: 0.25rem;
                align-items: center;
                position: absolute;
                left: 0;
                right: 0;
                top: 100%;
                margin-top: 0.35rem;
                background: white;
                padding: 0.4rem 0;
                box-shadow: 0 6px 20px rgba(0,0,0,0.08);
                border-radius: 0 0 8px 8px;
                z-index: 999;
            }

            header.nav-open nav ul {
                display: flex;
            }

            header.nav-open nav a {
                display: block;
                width: 100%;
                text-align: center;
                padding: 0.35rem 0.6rem;
            }

            nav a {
                font-size: 0.92rem;
                padding: 0.2rem 0.5rem;
                white-space: nowrap;
            }

            .user-icon {
                order: 3;
                width: auto;
                display: flex;
                justify-content: flex-end;
            }

            .user-menu {
                font-size: 0.92rem;
                gap: 0.25rem;
                padding: 0.2rem 0.6rem;
            }

            .container {
                padding: 1rem;
            }

            /* Dropdown style: hidden by default and appears below the header (slide animation) */
            nav ul {
                display: flex;
                flex-direction: column;
                gap: 0.25rem;
                align-items: center;
                position: absolute;
                left: 0;
                right: 0;
                top: 100%;
                margin-top: 0.35rem;
                background: white;
                padding: 0;
                box-shadow: 0 6px 20px rgba(0,0,0,0.08);
                border-radius: 0 0 8px 8px;
                z-index: 999;
                max-height: 0;
                overflow: hidden;
                opacity: 0;
                transform: translateY(-6px);
                transition: max-height 0.32s ease, opacity 0.24s ease, transform 0.32s ease, padding 0.32s;
            }

            header.nav-open nav ul {
                max-height: 480px;
                padding: 0.4rem 0;
                opacity: 1;
                transform: translateY(0);
            }

            /* ensure links inside dropdown look correct when opened */
            header.nav-open nav a {
                display: block;
                width: 100%;
                text-align: center;
                padding: 0.35rem 0.6rem;
            }

        }

        /* Medium screens (≤1280px): keep nav centered and allow wrapping to avoid left-shift */
        @media (max-width: 1280px) {
            .header-inner {
                grid-template-columns: auto 1fr auto;
            }

            nav {
                justify-self: center;
                flex: 1 1 auto;
                width: auto;
                text-align: center;
            }

            nav ul {
                display: inline-flex;
                justify-content: center;
                gap: 1.2rem;
                flex-wrap: wrap;
                overflow: visible;
                margin: 0 auto;
            }

            nav li { text-align: center; }
        }

        /* Desktop (≥921px): center nav using .header-inner grid so menu sits perfectly centered on wide screens */
        @media (min-width: 921px) {
            .header-inner {
                display: grid;
                /* constrain the middle column so nav is centered within a sensible width */
                grid-template-columns: auto minmax(400px, 1100px) auto;
                align-items: center;
                gap: 2rem;
            }

            /* center nav by default inside the middle column */
            nav {
                position: static;
                margin: 0 auto;
                justify-self: center;
                justify-content: center;
                flex: 0 1 auto;
                max-width: 1100px;
                width: auto;
                box-sizing: border-box;
            }

            /* nav UL: ensure it's an inline flex block centered inside nav */
            nav ul {
                display: inline-flex;
                margin: 0 auto;
                gap: 1.8rem;
                overflow: visible;
                justify-content: center;
            }

            /* make sure logo and user stay at ends and above the nav */
            .logo { justify-self: start; position: relative; z-index: 2; }
            .user-icon { justify-self: end; position: relative; z-index: 2; }
        }

        /* Large screens (≥1280px): absolutely center the nav links inside the header so they stay visually centered on wide viewports */
        @media (min-width: 1280px) {
            .header-inner { position: relative; }

            /* keep nav static but absolutely center the link list inside the header-inner */
            nav { position: static; }
            nav ul {
                position: absolute;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
                display: flex;
                gap: 2rem;
                background: transparent;
                padding: 0;
                margin: 0;
                z-index: 1;
            }

            /* hide the mobile toggle on large screens to avoid layout shifts */
            .nav-toggle { display: none; }
        }

        /* Extra large screens (≥1600px): ensure nav is always centered in the viewport */
        @media (min-width: 1600px) {
            /* allow header-inner to expand a bit on very wide screens */
            .header-inner {
                max-width: 1600px;
                width: calc(100% - 4rem);
            }

            /* Make nav a centered block with a sensible max-width */
            nav {
                max-width: 1100px;
                margin-left: auto;
                margin-right: auto;
                width: 100%;
                justify-content: center;
            }

            nav ul {
                justify-content: center;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
        <a href="/" class="logo" style="text-decoration: none;">
            <img src="/images/logo.png" alt="NextUni Logo" onerror="this.style.display='none';">
        </a>

        <button class="nav-toggle" aria-expanded="false" aria-controls="main-nav" onclick="toggleNav()" title="Menü">
            ☰ <span class="sr-only">Menü</span>
        </button>

        <nav id="main-nav">
            <ul>
                <li><a href="/">Ana Sayfa</a></li>
                <li><a href="/universities">Üniversiteler</a></li>
                <li><a href="/about">Hakkımızda</a></li>
                <li><a href="/contact">İletişim</a></li>
                <?php if (isset($auth) && $auth->isLoggedIn() && $auth->isAdmin()): ?>
                    <li><a href="/admin/moderation" style="color: var(--orange);">Moderasyon</a></li>
                    <li><a href="/admin/users" style="color: var(--orange);">Kullanıcılar</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="user-icon">
            <?php if (isset($auth) && $auth->isLoggedIn()): ?>
                <div class="user-menu">
                    <a href="/profile" style="text-decoration: none;">
                        <span class="user-name">👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Kullanıcı'); ?></span>
                    </a>
                    <a href="/logout" style="color: var(--orange); text-decoration: none; margin-left: 1rem;" title="Çıkış Yap">Çıkış</a>
                </div>
            <?php else: ?>
                <a href="/login" class="user-menu" style="text-decoration: none;">
                    <span style="color: var(--navy);">👤 Giriş Yap</span>
                </a>
            <?php endif; ?>
        </div>
        </div>
    </header>

    <script>
        function toggleNav() {
            var header = document.querySelector('header');
            var btn = document.querySelector('.nav-toggle');
            header.classList.toggle('nav-open');
            var expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', (!expanded).toString());
        }
    </script>
    <main class="container">
