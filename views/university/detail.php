<?php
$title = htmlspecialchars($university['name']) . ' - Next Uni';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .university-detail {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .university-header {
        display: flex;
        gap: 2rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
    }

    .university-header img {
        width: 300px;
        height: 200px;
        object-fit: contain;
        object-position: center;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 1rem;
    }

    .university-info {
        flex: 1;
    }

    .university-info h1 {
        color: var(--navy);
        font-size: 2rem;
        margin-bottom: 1rem;
    }

    .university-info p {
        color: #555;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .university-actions {
        margin-top: 1.5rem;
    }

    .stars {
        color: var(--orange);
        font-size: 1.5rem;
        display: inline-block;
        vertical-align: middle;
        margin-left: 1rem;
    }

    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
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

    .reviews {
        margin-top: 3rem;
    }

    .reviews h2 {
        color: var(--navy);
        margin-bottom: 1.5rem;
    }

    .review-form {
        background: #fdf2e9;
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .review-form h3 {
        color: var(--navy);
        margin-bottom: 1rem;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--navy);
    }

    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .btn-submit {
        padding: 0.75rem 1.5rem;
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

    .review {
        display: block;
        padding: 1.5rem;
        background: #f9f9f9;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .review-avatar {
        display: none;
    }

    .review-content {
        width: 100%;
    }

    .review-name {
        font-weight: 600;
        color: var(--navy);
        margin-bottom: 0.5rem;
    }

    .review-content p {
        color: #555;
        line-height: 1.6;
        margin: 0.5rem 0;
    }

    .alert {
        padding: 0.75rem;
        margin-bottom: 1rem;
        border-radius: 6px;
    }

    .alert-success {
        color: #155724;
        background: #d4edda;
        border: 1px solid #c3e6cb;
    }
    
    .alert-warning {
        color: #856404;
        background: #fff3cd;
        border: 1px solid #ffeeba;
    }
    
    .alert-danger {
        color: #721c24;
        background: #f8d7da;
        border: 1px solid #f5c6cb;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .university-detail {
            padding: 1.5rem;
        }

        .university-header {
            flex-direction: column;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .university-header img {
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            display: block;
        }

        .university-info h1 {
            font-size: 1.5rem;
        }

        .reviews h2 {
            font-size: 1.5rem;
        }

        .review-form {
            padding: 1rem;
        }

        .form-group select,
        .form-group textarea {
            font-size: 0.95rem;
        }
    }

    @media (max-width: 480px) {
        .university-detail {
            padding: 1rem;
        }

        .university-info h1 {
            font-size: 1.3rem;
        }

        .university-header img {
            height: 150px;
        }

        .stars {
            font-size: 1.2rem;
        }

        .review {
            padding: 1rem;
        }
    }
</style>

<section class="university-detail">
    <div class="university-header">
        <img src="<?php echo htmlspecialchars($university['image_url']); ?>" 
             alt="<?php echo htmlspecialchars($university['name']); ?>"
             onerror="this.src='https://via.placeholder.com/300x200?text=<?php echo urlencode($university['name']); ?>';">
        <div class="university-info">
            <h1><?php echo htmlspecialchars($university['name']) . ' - ' . htmlspecialchars($university['city']); ?></h1>
            <p><?php echo nl2br(htmlspecialchars($university['description'])); ?></p>
            <div class="university-actions">
                <div class="stars">
                    <?php
                    $rating = (float)$university['rating'];
                    $fullStars = floor($rating);
                    $halfStar = ($rating - $fullStars) >= 0.5;
                    
                    for ($i = 0; $i < $fullStars; $i++) {
                        echo '★';
                    }
                    if ($halfStar) {
                        echo '⯨'; // half star
                    }
                    for ($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++) {
                        echo '☆';
                    }
                    echo ' <span style="font-size: 1.2rem; color: var(--navy);">' . number_format($rating, 1) . '/5.0</span>';
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="reviews">
        <h2>Yorumlar</h2>
        
        <?php if (isset($auth) && $auth->isLoggedIn()): ?>
            <div class="review-form">
                <h3>Yeni Yorum Ekle</h3>
                
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <p><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['warning'])): ?>
                    <div class="alert alert-warning">
                        <p><?php echo htmlspecialchars($_SESSION['warning']); unset($_SESSION['warning']); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <p><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['admin_alert']) && $auth->isAdmin()): ?>
                    <div class="alert alert-danger">
                        <p><strong><?php echo htmlspecialchars($_SESSION['admin_alert']); unset($_SESSION['admin_alert']); ?></strong></p>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/university/<?php echo $university['id']; ?>/review">
                    <div class="form-group">
                        <label>Puan (1-5)</label>
                        <select name="rating" required>
                            <option value="">Seçiniz</option>
                            <option value="1">1 Yıldız</option>
                            <option value="2">2 Yıldız</option>
                            <option value="3">3 Yıldız</option>
                            <option value="4">4 Yıldız</option>
                            <option value="5">5 Yıldız</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bu üniversite ile bağlantınız nedir?</label>
                        <select name="connection_type" id="connectionType" required onchange="toggleConnectionDetails()">
                            <option value="">Seçiniz</option>
                            <option value="student">Öğrenciyim</option>
                            <option value="graduate">Mezunum</option>
                            <option value="faculty">Akademisyenim (Hoca/Araştırmacı)</option>
                            <option value="staff">Çalışanım (İdari Personel/Memur)</option>
                            <option value="none">Bağlantım yok (Genel bilgiye göre)</option>
                        </select>
                    </div>
                    
                    <!-- Öğrenci için -->
                    <div class="form-group connection-details" id="studentDetails" style="display: none;">
                        <label>Kaçıncı sınıftasınız?</label>
                        <select name="student_year">
                            <option value="">Seçiniz</option>
                            <option value="1">1. Sınıf (Hazırlık)</option>
                            <option value="2">1. Sınıf</option>
                            <option value="3">2. Sınıf</option>
                            <option value="4">3. Sınıf</option>
                            <option value="5">4. Sınıf</option>
                            <option value="6">5. Sınıf ve üzeri</option>
                        </select>
                    </div>
                    
                    <!-- Mezun için -->
                    <div class="form-group connection-details" id="graduateDetails" style="display: none;">
                        <label>Kaç yıl önce mezun oldunuz?</label>
                        <select name="graduate_years">
                            <option value="">Seçiniz</option>
                            <option value="1">Bu yıl (2025)</option>
                            <option value="2">1-2 yıl önce</option>
                            <option value="3">3-5 yıl önce</option>
                            <option value="4">6-10 yıl önce</option>
                            <option value="5">10+ yıl önce</option>
                        </select>
                    </div>
                    
                    <!-- Akademisyen için -->
                    <div class="form-group connection-details" id="facultyDetails" style="display: none;">
                        <label>Kaç yıldır bu üniversitede görev yapıyorsunuz?</label>
                        <select name="faculty_years">
                            <option value="">Seçiniz</option>
                            <option value="1">1 yıldan az</option>
                            <option value="2">1-3 yıl</option>
                            <option value="3">4-7 yıl</option>
                            <option value="4">8-15 yıl</option>
                            <option value="5">15+ yıl</option>
                        </select>
                    </div>
                    
                    <!-- Çalışan için -->
                    <div class="form-group connection-details" id="staffDetails" style="display: none;">
                        <label>Kaç yıldır bu üniversitede çalışıyorsunuz?</label>
                        <select name="staff_years">
                            <option value="">Seçiniz</option>
                            <option value="1">1 yıldan az</option>
                            <option value="2">1-3 yıl</option>
                            <option value="3">4-7 yıl</option>
                            <option value="4">8-15 yıl</option>
                            <option value="5">15+ yıl</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Yorumunuz</label>
                        <textarea name="content" required placeholder="Üniversite hakkındaki deneyimlerinizi paylaşın..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Gönder</button>
                </form>
                
                <script>
                function toggleConnectionDetails() {
                    const connectionType = document.getElementById('connectionType').value;
                    const allDetails = document.querySelectorAll('.connection-details');
                    
                    // Hide all details first
                    allDetails.forEach(detail => {
                        detail.style.display = 'none';
                        // Clear the select value
                        const select = detail.querySelector('select');
                        if (select) select.value = '';
                    });
                    
                    // Show relevant detail based on selection
                    if (connectionType === 'student') {
                        document.getElementById('studentDetails').style.display = 'block';
                    } else if (connectionType === 'graduate') {
                        document.getElementById('graduateDetails').style.display = 'block';
                    } else if (connectionType === 'faculty') {
                        document.getElementById('facultyDetails').style.display = 'block';
                    } else if (connectionType === 'staff') {
                        document.getElementById('staffDetails').style.display = 'block';
                    }
                }
                </script>
            </div>
        <?php else: ?>
            <p><a href="/login" style="color: var(--orange); font-weight: 600;">Giriş yaparak yorum yazabilirsiniz.</a></p>
        <?php endif; ?>

        <?php if (!empty($reviews)): ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review">
                    <div class="review-avatar">👤</div>
                    <div class="review-content">
                        <div class="review-name"><?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></div>
                        <?php if (!empty($review['connection_type'])): ?>
                            <div style="font-size: 0.85rem; color: #666; margin-top: 0.2rem;">
                                <?php 
                                $badges = [
                                    'student' => 'Öğrenci',
                                    'graduate' => 'Mezun',
                                    'faculty' => 'Akademisyen',
                                    'staff' => 'Çalışan',
                                    'none' => 'Gözlemci'
                                ];
                                echo $badges[$review['connection_type']] ?? '';
                                
                                if (!empty($review['connection_years'])) {
                                    $yearTexts = [
                                        'student' => [
                                            '1' => 'Hazırlık',
                                            '2' => '1. Sınıf',
                                            '3' => '2. Sınıf',
                                            '4' => '3. Sınıf',
                                            '5' => '4. Sınıf',
                                            '6' => '5. Sınıf ve üzeri'
                                        ],
                                        'graduate' => [
                                            '1' => 'Bu yıl mezun',
                                            '2' => '1-2 yıl önce mezun',
                                            '3' => '3-5 yıl önce mezun',
                                            '4' => '6-10 yıl önce mezun',
                                            '5' => '10+ yıl önce mezun'
                                        ],
                                        'faculty' => [
                                            '1' => '1 yıldan az',
                                            '2' => '1-3 yıl',
                                            '3' => '4-7 yıl',
                                            '4' => '8-15 yıl',
                                            '5' => '15+ yıl'
                                        ],
                                        'staff' => [
                                            '1' => '1 yıldan az',
                                            '2' => '1-3 yıl',
                                            '3' => '4-7 yıl',
                                            '4' => '8-15 yıl',
                                            '5' => '15+ yıl'
                                        ]
                                    ];
                                    
                                    if (isset($yearTexts[$review['connection_type']][$review['connection_years']])) {
                                        echo ' - ' . $yearTexts[$review['connection_type']][$review['connection_years']];
                                    }
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                        <div class="stars">
                            <?php
                            for ($i = 0; $i < 5; $i++) {
                                echo $i < $review['rating'] ? '★' : '☆';
                            }
                            ?>
                        </div>
                        <p><?php echo nl2br(htmlspecialchars($review['content'])); ?></p>
                        <small style="color: #888;"><?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color: #888; text-align: center; padding: 2rem;">Henüz yorum yok. İlk yorumu siz yazın!</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
