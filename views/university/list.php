<?php
$title = 'Üniversiteler - Next Uni';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .universities {
        padding: 2rem 0;
    }

    .universities h2 {
        color: var(--navy);
        font-size: 2rem;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    /* Filter Section Styles */
    .filter-section {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }

    .filter-title {
        color: var(--navy);
        font-size: 1.3rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
    }

    .filter-group label {
        font-weight: 500;
        color: var(--navy);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .filter-group select {
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        background: white;
        cursor: pointer;
        transition: border-color 0.3s;
    }

    .filter-group select:focus {
        outline: none;
        border-color: var(--orange);
    }

    .filter-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-filter {
        padding: 0.75rem 1.5rem;
        background: var(--orange);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-filter:hover {
        background: #e55a2b;
    }

    .btn-clear {
        padding: 0.75rem 1.5rem;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .btn-clear:hover {
        background: #5a6268;
    }

    .results-count {
        text-align: center;
        color: #666;
        margin-bottom: 1rem;
        font-size: 0.95rem;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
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
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .empty-state h3 {
        color: var(--navy);
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .empty-state p {
        color: #666;
        margin-bottom: 1.5rem;
    }
    
    .sort-indicator {
        display: inline-block;
        margin-left: 0.5rem;
        color: var(--orange);
        font-weight: bold;
    }
    
    @media (max-width: 1200px) {
        .card-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .card-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .filter-form {
            grid-template-columns: 1fr;
        }
        
        .filter-buttons {
            justify-content: stretch;
        }
        
        .btn-filter, .btn-clear {
            flex: 1;
        }

        .universities h2 {
            font-size: 1.5rem;
        }

        .filter-section {
            padding: 1.5rem;
        }
    }
    
    @media (max-width: 480px) {
        .card-grid {
            grid-template-columns: 1fr;
        }
        
        .universities h2 {
            font-size: 1.3rem;
        }

        .filter-section {
            padding: 1rem;
        }

        .card img {
            height: 150px;
        }

        .card-title {
            font-size: 1.1rem;
        }
    }

    .no-results {
        text-align: center;
        padding: 3rem;
        color: #666;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .no-results h3 {
        color: var(--navy);
        margin-bottom: 1rem;
    }
</style>

<section class="universities">
    <h2>Tüm Üniversiteler</h2>
    
    <!-- Advanced Filter Section -->
    <div class="filter-section">
        <div class="filter-title">
            🔍 Gelişmiş Filtreleme
        </div>
        <form method="GET" action="/universities" class="filter-form">
            <div class="filter-group">
                <label>Üniversite Ara</label>
                <input type="text" name="search" placeholder="Üniversite adı..." 
                    value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                    style="padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; width: 100%;">
            </div>
            
            <div class="filter-group">
                <label>Şehir</label>
                <select name="city">
                    <option value="">Tüm Şehirler</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?php echo htmlspecialchars($city); ?>" 
                            <?php echo (isset($_GET['city']) && $_GET['city'] === $city) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($city); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Minimum Puan</label>
                <select name="min_rating">
                    <option value="0" <?php echo (!isset($_GET['min_rating']) || $_GET['min_rating'] == 0) ? 'selected' : ''; ?>>Tümü</option>
                    <option value="4" <?php echo (isset($_GET['min_rating']) && $_GET['min_rating'] == 4) ? 'selected' : ''; ?>>4+ Yıldız</option>
                    <option value="4.5" <?php echo (isset($_GET['min_rating']) && $_GET['min_rating'] == 4.5) ? 'selected' : ''; ?>>4.5+ Yıldız</option>
                    <option value="5" <?php echo (isset($_GET['min_rating']) && $_GET['min_rating'] == 5) ? 'selected' : ''; ?>>5 Yıldız</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Sıralama</label>
                <select name="sort">
                    <option value="name" <?php echo (!isset($_GET['sort']) || $_GET['sort'] === 'name') ? 'selected' : ''; ?>>
                        İsme Göre (A-Z) <?php echo (!isset($_GET['sort']) || $_GET['sort'] === 'name') ? '↓' : ''; ?>
                    </option>
                    <option value="rating" <?php echo (isset($_GET['sort']) && $_GET['sort'] === 'rating') ? 'selected' : ''; ?>>
                        Puana Göre <?php echo (isset($_GET['sort']) && $_GET['sort'] === 'rating') ? '↓' : ''; ?>
                    </option>
                    <option value="city" <?php echo (isset($_GET['sort']) && $_GET['sort'] === 'city') ? 'selected' : ''; ?>>
                        Şehre Göre <?php echo (isset($_GET['sort']) && $_GET['sort'] === 'city') ? '↓' : ''; ?>
                    </option>
                </select>
            </div>
            
            <div class="filter-group filter-buttons">
                <button type="submit" class="btn-filter">Filtrele</button>
                <a href="/universities" class="btn-clear">Temizle</a>
            </div>
        </form>
    </div>

    <!-- Results Count -->
    <div class="results-count">
        <strong><?php echo count($universities); ?></strong> üniversite bulundu
        <?php if (!empty($_GET['search'])): ?>
            <span style="color: var(--orange);">"<?php echo htmlspecialchars($_GET['search']); ?>" için</span>
        <?php endif; ?>
    </div>

    <!-- University Cards -->
    <?php if (empty($universities)): ?>
        <div class="empty-state">
            <h3>🔍 Sonuç Bulunamadı</h3>
            <p>Arama kriterlerinize uygun üniversite bulunamadı.</p>
            <p style="color: #999; font-size: 0.9rem;">Filtreleri değiştirip tekrar deneyin veya tüm üniversiteleri görüntüleyin.</p>
            <a href="/universities" class="btn" style="margin-top: 1rem;">Tüm Üniversiteleri Göster</a>
        </div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($universities as $uni): ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($uni['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($uni['name']); ?>"
                         onerror="this.src='https://via.placeholder.com/300x200?text=<?php echo urlencode($uni['name']); ?>';">
                    <div class="card-body">
                        <h3 class="card-title"><?php echo htmlspecialchars($uni['name']); ?></h3>
                        <p class="card-city"><?php echo htmlspecialchars($uni['city']); ?></p>
                        <div class="stars">
                            <?php
                            $rating = (float)$uni['rating'];
                            $fullStars = floor($rating);
                            $halfStar = ($rating - $fullStars) >= 0.5;
                            
                            for ($i = 0; $i < $fullStars; $i++) {
                                echo '★';
                            }
                            if ($halfStar) {
                                echo '⯨';
                            }
                            for ($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++) {
                                echo '☆';
                            }
                            if ($rating > 0) {
                                echo ' <span style="font-size: 0.9rem; color: var(--navy);">' . number_format($rating, 1) . '</span>';
                            }
                            ?>
                        </div>
                        <p class="card-desc"><?php echo htmlspecialchars(substr($uni['description'], 0, 80)); ?>...</p>
                        <a href="/university/<?php echo $uni['id']; ?>" class="btn">Detayları Gör</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
