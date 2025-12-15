<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yorum Moderasyonu - HEDSS</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            color: #667eea;
            margin: 0;
        }
        
        .stat-card p {
            color: #666;
            margin: 0.5rem 0 0 0;
        }
        
        .tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .tab {
            padding: 1rem 2rem;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }
        
        .review-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .review-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #ddd;
        }
        
        .review-card.pending {
            border-left-color: #ffa726;
        }
        
        .review-card.approved {
            border-left-color: #66bb6a;
        }
        
        .review-card.rejected {
            border-left-color: #ef5350;
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }
        
        .review-info {
            flex: 1;
        }
        
        .review-user {
            font-weight: bold;
            color: #333;
        }
        
        .review-uni {
            color: #667eea;
            margin-top: 0.25rem;
        }
        
        .review-date {
            color: #999;
            font-size: 0.875rem;
        }
        
        .review-rating {
            color: #ffa726;
            font-size: 1.25rem;
        }
        
        .review-content {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .review-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.3s;
        }
        
        .btn-approve {
            background: #66bb6a;
            color: white;
        }
        
        .btn-approve:hover {
            background: #57a95b;
        }
        
        .btn-reject {
            background: #ef5350;
            color: white;
        }
        
        .btn-reject:hover {
            background: #e53935;
        }
        
        .btn-delete {
            background: #666;
            color: white;
        }
        
        .btn-delete:hover {
            background: #555;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-badge.pending {
            background: #fff3e0;
            color: #f57c00;
        }
        
        .status-badge.approved {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .status-badge.rejected {
            background: #ffebee;
            color: #c62828;
        }
        
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../layout/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>🛡️ Yorum Moderasyon Paneli</h1>
            <p>Kullanıcı yorumlarını yönetin ve uygunsuz içerikleri filtreleyin</p>
        </div>
        
        <!-- İstatistikler -->
        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $stats['pending']; ?></h3>
                <p>Bekleyen Yorum</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['approved']; ?></h3>
                <p>Onaylı Yorum</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['rejected']; ?></h3>
                <p>Reddedilen Yorum</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['total']; ?></h3>
                <p>Toplam Yorum</p>
            </div>
        </div>
        
        <!-- Sekmeler -->
        <div class="tabs">
            <button class="tab active" onclick="showTab('pending')">Bekleyen (<?php echo $stats['pending']; ?>)</button>
            <button class="tab" onclick="showTab('approved')">Onaylı (<?php echo $stats['approved']; ?>)</button>
            <button class="tab" onclick="showTab('rejected')">Reddedilen (<?php echo $stats['rejected']; ?>)</button>
            <button class="tab" onclick="showTab('all')">Tümü (<?php echo $stats['total']; ?>)</button>
        </div>
        
        <!-- Bekleyen Yorumlar -->
        <div id="tab-pending" class="review-list">
            <?php if (empty($pendingReviews)): ?>
                <div class="empty-state">
                    <h3>✓ Bekleyen yorum yok</h3>
                    <p>Tüm yorumlar kontrol edildi!</p>
                </div>
            <?php else: ?>
                <?php foreach ($pendingReviews as $review): ?>
                    <div class="review-card pending">
                        <div class="review-header">
                            <div class="review-info">
                                <div class="review-user">👤 <?php echo htmlspecialchars($review['user_name']); ?></div>
                                <div class="review-uni">🎓 <?php echo htmlspecialchars($review['university_name']); ?></div>
                                <div class="review-date">📅 <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></div>
                            </div>
                            <div>
                                <div class="review-rating">★ <?php echo $review['rating']; ?>/5</div>
                                <span class="status-badge pending">Beklemede</span>
                            </div>
                        </div>
                        
                        <div class="review-content">
                            <?php echo nl2br(htmlspecialchars($review['content'])); ?>
                        </div>
                        
                        <div class="review-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                <input type="hidden" name="action" value="approve">
                                <button type="submit" class="btn btn-approve">✓ Onayla</button>
                            </form>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="btn btn-reject">✗ Reddet</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Onaylı Yorumlar -->
        <div id="tab-approved" class="review-list hidden">
            <?php foreach ($approvedReviews as $review): ?>
                <div class="review-card approved">
                    <div class="review-header">
                        <div class="review-info">
                            <div class="review-user">👤 <?php echo htmlspecialchars($review['user_name']); ?></div>
                            <div class="review-uni">🎓 <?php echo htmlspecialchars($review['university_name']); ?></div>
                            <div class="review-date">📅 <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></div>
                        </div>
                        <div>
                            <div class="review-rating">★ <?php echo $review['rating']; ?>/5</div>
                            <span class="status-badge approved">Onaylı</span>
                        </div>
                    </div>
                    
                    <div class="review-content">
                        <?php echo nl2br(htmlspecialchars($review['content'])); ?>
                    </div>
                    
                    <div class="review-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Bu yorumu silmek istediğinize emin misiniz?')">🗑️ Sil</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Reddedilen Yorumlar -->
        <div id="tab-rejected" class="review-list hidden">
            <?php foreach ($rejectedReviews as $review): ?>
                <div class="review-card rejected">
                    <div class="review-header">
                        <div class="review-info">
                            <div class="review-user">👤 <?php echo htmlspecialchars($review['user_name']); ?></div>
                            <div class="review-uni">🎓 <?php echo htmlspecialchars($review['university_name']); ?></div>
                            <div class="review-date">📅 <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></div>
                        </div>
                        <div>
                            <div class="review-rating">★ <?php echo $review['rating']; ?>/5</div>
                            <span class="status-badge rejected">Reddedildi</span>
                        </div>
                    </div>
                    
                    <div class="review-content">
                        <?php echo nl2br(htmlspecialchars($review['content'])); ?>
                    </div>
                    
                    <div class="review-actions">
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn btn-approve">✓ Onayla</button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Bu yorumu silmek istediğinize emin misiniz?')">🗑️ Sil</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Tüm Yorumlar -->
        <div id="tab-all" class="review-list hidden">
            <?php foreach ($allReviews as $review): ?>
                <div class="review-card <?php echo $review['status']; ?>">
                    <div class="review-header">
                        <div class="review-info">
                            <div class="review-user">👤 <?php echo htmlspecialchars($review['user_name']); ?></div>
                            <div class="review-uni">🎓 <?php echo htmlspecialchars($review['university_name']); ?></div>
                            <div class="review-date">📅 <?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></div>
                        </div>
                        <div>
                            <div class="review-rating">★ <?php echo $review['rating']; ?>/5</div>
                            <span class="status-badge <?php echo $review['status']; ?>">
                                <?php 
                                    echo $review['status'] === 'pending' ? 'Beklemede' : 
                                         ($review['status'] === 'approved' ? 'Onaylı' : 'Reddedildi'); 
                                ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="review-content">
                        <?php echo nl2br(htmlspecialchars($review['content'])); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script>
        function showTab(tabName) {
            // Tüm sekmeleri ve içerikleri gizle
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.review-list').forEach(list => list.classList.add('hidden'));
            
            // Seçili sekmeyi aktif yap
            event.target.classList.add('active');
            document.getElementById('tab-' + tabName).classList.remove('hidden');
        }
    </script>
    
    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>
