<?php
$title = 'Profilim - Next Uni';
require_once __DIR__ . '/../layout/header.php';
?>

<style>
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .profile-header {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .profile-header h1 {
        color: var(--navy);
        margin-bottom: 1rem;
    }

    .profile-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .profile-info-item {
        padding: 0.5rem 0;
    }

    .profile-info-label {
        font-weight: 600;
        color: var(--navy);
        display: block;
        margin-bottom: 0.3rem;
    }

    .profile-info-value {
        color: #666;
    }

    .profile-section {
        background: white;
        padding: 2rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .profile-section h2 {
        color: var(--navy);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .review-item {
        border-left: 4px solid var(--orange);
        padding: 1rem;
        margin-bottom: 1rem;
        background: #f9f9f9;
        border-radius: 5px;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .review-university {
        font-weight: 600;
        color: var(--navy);
        text-decoration: none;
    }

    .review-university:hover {
        color: var(--orange);
    }

    .review-rating {
        color: #ffa500;
        font-size: 1.1rem;
    }

    .review-content {
        color: #555;
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }

    .review-date {
        font-size: 0.85rem;
        color: #999;
    }

    .review-status {
        display: inline-block;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .status-approved {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-pending {
        background: #fff3e0;
        color: #e65100;
    }

    .status-flagged {
        background: #ffebee;
        color: #c62828;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn {
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-primary {
        background: var(--orange);
        color: white;
    }

    .btn-primary:hover {
        background: #e55a2b;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: var(--navy);
        color: white;
    }

    .btn-secondary:hover {
        background: #152a45;
        transform: translateY(-2px);
    }

    .no-reviews {
        text-align: center;
        padding: 2rem;
        color: #999;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .profile-header, .profile-section {
            padding: 1.5rem;
        }

        .profile-info {
            grid-template-columns: 1fr;
            gap: 0.8rem;
        }

        .profile-header h1 {
            font-size: 1.5rem;
        }

        .profile-section h2 {
            font-size: 1.3rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .review-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }

    @media (max-width: 480px) {
        .profile-container {
            padding: 0 0.5rem;
        }

        .profile-header, .profile-section {
            padding: 1rem;
        }

        .profile-header h1 {
            font-size: 1.3rem;
        }

        .profile-section h2 {
            font-size: 1.1rem;
        }

        .btn {
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
        }

        .review-item {
            padding: 0.8rem;
        }
    }
</style>

<div class="profile-container">
    <div class="profile-header">
        <h1>👤 Profilim</h1>
        <div class="profile-info">
            <div class="profile-info-item">
                <span class="profile-info-label">Ad Soyad:</span>
                <span class="profile-info-value"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></span>
            </div>
            <div class="profile-info-item">
                <span class="profile-info-label">E-posta:</span>
                <span class="profile-info-value"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="profile-info-item">
                <span class="profile-info-label">Üyelik Tarihi:</span>
                <span class="profile-info-value"><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></span>
            </div>
            <div class="profile-info-item">
                <span class="profile-info-label">Toplam Yorum:</span>
                <span class="profile-info-value"><?php echo count($reviews); ?> yorum</span>
            </div>
        </div>
        <div class="action-buttons">
            <a href="/change-password" class="btn btn-primary">🔒 Şifremi Değiştir</a>
        </div>
    </div>

    <div class="profile-section">
        <h2>💬 Yorumlarım</h2>
        <?php if (empty($reviews)): ?>
            <div class="no-reviews">
                <p>Henüz yorum yapmadınız.</p>
                <a href="/universities" class="btn btn-primary" style="margin-top: 1rem;">Üniversitelere Göz At</a>
            </div>
        <?php else: ?>
            <?php foreach ($reviews as $review): ?>
                <div class="review-item">
                    <div class="review-header">
                        <a href="/university/<?php echo $review['university_id']; ?>" class="review-university">
                            <?php echo htmlspecialchars($review['university_name']); ?>
                        </a>
                        <div>
                            <span class="review-rating">
                                <?php 
                                $rating = (int)$review['rating'];
                                echo str_repeat('⭐', $rating); 
                                ?>
                            </span>
                            <?php
                            if ($review['status'] === 'pending' && !empty($review['is_flagged'])) {
                                $statusClass = 'status-flagged';
                                $text = 'İnceleniyor';
                            } else {
                                $statusClass = 'status-' . $review['status'];
                                $statusText = [
                                    'approved' => 'Onaylandı',
                                    'pending' => 'Beklemede',
                                    'rejected' => 'Reddedildi'
                                ];
                                $text = $statusText[$review['status']] ?? $review['status'];
                            }
                            ?>
                            <span class="review-status <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($text); ?>
                            </span>
                        </div>
                    </div>
                    <?php if (!empty($review['connection_type'])): ?>
                        <div style="font-size: 0.85rem; color: #666; margin-bottom: 0.5rem;">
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
                    <div class="review-content">
                        <?php echo nl2br(htmlspecialchars($review['content'])); ?>
                    </div>
                    <div class="review-date">
                        📅 <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
