<?php
$title = 'Ana Sayfa - Next Uni';
require_once __DIR__ . '/layout/header.php';
?>

<style>
    .hero {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, var(--navy), #2c5282);
        border-radius: 12px;
        color: white;
        margin-bottom: 3rem;
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .hero p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .hero .btn {
        display: inline-block;
        padding: 1rem 2rem;
        background: var(--orange);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: background 0.3s;
    }

    .hero .btn:hover {
        background: #e55a2b;
    }

    .hand-icon {
        margin-left: 0.5rem;
    }

    .universities {
        padding: 2rem 0;
    }

    .universities h2 {
        color: var(--navy);
        font-size: 2rem;
        margin-bottom: 2rem;
        text-align: center;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    @media (max-width: 768px) {
        .card-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 480px) {
        .card-grid {
            grid-template-columns: 1fr;
        }
    }

    .see-all-btn {
        text-align: center;
        margin-top: 2rem;
    }

    .see-all-btn .btn {
        display: inline-block;
        padding: 1rem 3rem;
        background: var(--navy);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s;
    }

    .see-all-btn .btn:hover {
        background: var(--orange);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .card img {
        width: 100%;
        height: 200px;
        object-fit: contain;
        object-position: center;
        background: #f8f9fa;
        padding: 1rem;
    }

    .card-body {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        color: var(--navy);
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    .card-city {
        color: #666;
        margin-bottom: 0.5rem;
    }

    .stars {
        color: var(--orange);
        font-size: 1.2rem;
        margin: 0.5rem 0;
    }

    .card-desc {
        color: #555;
        margin: 1rem 0;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }

    .btn {
        display: block;
        padding: 0.75rem 1.5rem;
        background: var(--orange);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        transition: background 0.3s;
        text-align: center;
        margin-top: auto;
    }

    .btn:hover {
        background: #e55a2b;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .hero {
            padding: 2.5rem 1.5rem;
            margin-bottom: 2rem;
        }

        .hero h1 {
            font-size: 2rem;
        }

        .hero p {
            font-size: 1rem;
        }

        .hero .btn {
            padding: 0.85rem 1.5rem;
            font-size: 1rem;
        }

        .universities h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .card-grid {
            gap: 1rem;
        }
    }

    @media (max-width: 480px) {
        .hero {
            padding: 2rem 1rem;
        }

        .hero h1 {
            font-size: 1.75rem;
        }

        .hero p {
            font-size: 0.95rem;
        }

        .see-all-btn .btn {
            padding: 0.85rem 2rem;
            font-size: 1rem;
        }

        .card img {
            height: 150px;
        }

        .card-title {
            font-size: 1.1rem;
        }
    }
</style>

<section class="hero">
    <h1>Hayalindeki üniversiteyi keşfet!</h1>
    <p>Tüm üniversiteleri puanlarıyla gör, karar vermek çok daha kolay olsun.</p>
    <a href="/universities" class="btn">
        Hemen Başla <span class="hand-icon">👉</span>
    </a>
</section>

<section class="universities">
    <h2>En İyi Üniversiteler</h2>
    <div class="card-grid">
        <?php 
        // Ensure $universities is defined and is an array
        if (!isset($universities)) {
            $universities = [];
        }
        foreach ($universities as $uni): 
        ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($uni['image_url']); ?>" alt="<?php echo htmlspecialchars($uni['name']); ?>">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($uni['name']); ?></h3>
                    <p class="card-city"><?php echo htmlspecialchars($uni['city']); ?></p>
                    <div class="stars">
                        <?php
                        $stars = (int)$uni['rating'];
                        for ($i = 0; $i < 5; $i++) {
                            echo $i < $stars ? '★' : '☆';
                        }                        # mevcut origin'i kaldır (varsa) ve yeni remote ekle
                        ?>
                    </div>
                    <p class="card-desc"><?php echo htmlspecialchars(substr($uni['description'], 0, 100)); ?>...</p>
                    <a href="/university/<?php echo $uni['id']; ?>" class="btn">Detayları Gör</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="see-all-btn">
        <a href="/universities" class="btn">Tümünü Gör</a>
    </div>
</section>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
