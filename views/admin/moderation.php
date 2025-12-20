<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yorum Moderasyonu - HEDSS</title>
    <link rel="stylesheet" href="/css/style.css">
    <style>
        :root {
            --navy: #1e3a5f;
            --orange: #ff6b35;
            --cream: #fdf2e9;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--navy) 0%, #2c5282 100%);
            color: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(30, 58, 95, 0.2);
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-top: 3px solid var(--orange);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .stat-card h3 {
            font-size: 2rem;
            color: var(--navy);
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

        /* Flagged tab specific padding */
        .tab.flagged-tab {
            padding-left: 1.5rem;
            padding-right: 2.5rem;
        }
        
        .tab.active {
            color: var(--orange);
            border-bottom-color: var(--orange);
            font-weight: 600;
        }
        
        /* .review-list styles moved to public/css/style.css for global consistency */
        
        /* .review-card styles moved to public/css/style.css for global consistency */
        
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
            color: var(--orange);
            margin-top: 0.25rem;
            font-weight: 500;
        }
        
        .review-date {
            color: #999;
            font-size: 0.875rem;
        }
        
        .review-rating {
            color: var(--orange);
            font-size: 1.25rem;
        }
        
        .review-content {
            background: var(--cream);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            line-height: 1.6;
            border: 1px solid #f0e6d6;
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
            font-weight: 500;
        }
        
        .btn-approve {
            background: #4caf50;
            color: white;
        }
        
        .btn-approve:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }
        
        .btn-reject {
            background: #f44336;
            color: white;
        }
        
        .btn-reject:hover {
            background: #da190b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(244, 67, 54, 0.3);
        }
        
        .btn-delete {
            background: var(--navy);
            color: white;
        }
        
        .btn-delete:hover {
            background: #152a45;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(30, 58, 95, 0.3);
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
            background: #fff4e6;
            color: var(--orange);
            border: 1px solid #ffdfb8;
        }
        
        .status-badge.approved {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .status-badge.rejected {
            background: #ffebee;
            color: #c62828;
        }

        .status-badge.flagged {
            background: #fff7e6;
            color: #b45309;
            border: 1px solid #ffd8a8;
        }
        
        .hidden {
            display: none;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .admin-container {
                margin: 1rem auto;
                padding: 0 0.5rem;
            }

            .admin-header {
                padding: 1.5rem;
            }

            .admin-header h1 {
                font-size: 1.5rem;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.8rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .stat-card h3 {
                font-size: 1.5rem;
            }

            .tabs {
                overflow-x: auto;
                flex-wrap: nowrap;
            }

            .tab {
                padding: 0.8rem 1.2rem;
                font-size: 0.9rem;
                white-space: nowrap;
            }

            .tab.flagged-tab {
                padding-left: 0.8rem;
                padding-right: 1.6rem;
            }

            .review-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .review-meta {
                flex-direction: column;
                align-items: flex-start;
            }

            .review-actions {
                flex-wrap: wrap;
            }

            .btn-approve, .btn-reject, .btn-delete {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 480px) {
            .admin-header h1 {
                font-size: 1.3rem;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .stat-card h3 {
                font-size: 1.3rem;
            }

            /* mobile .review-card styles moved to public/css/style.css for global consistency */

            .review-actions {
                flex-direction: column;
            }

            .btn-approve, .btn-reject, .btn-delete {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../layout/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Yorum Moderasyon Paneli</h1>
            <p>Kullanıcı yorumlarını yönetin ve uygunsuz içerikleri filtreleyin</p>
        </div>
        <?php if (isset($_SESSION['admin_success'])): ?>
            <div style="padding: 1rem; background: #d4edda; color: #155724; border-radius: 6px; margin: 1rem 0;">
                <?php echo htmlspecialchars($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['admin_error'])): ?>
            <div style="padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 6px; margin: 1rem 0;">
                <?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?>
            </div>
        <?php endif; ?>
        
        <!-- İstatistikler -->
        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $stats['pending']; ?></h3>
                <p>Bekleyen Yorum</p>
            </div>
            <div class="stat-card">
                <h3><?php echo (int)($stats['flagged'] ?? 0); ?></h3>
                <p>İşaretlenen</p>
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
            <button class="tab active" data-tab="pending" onclick="showTab('pending', this)">Bekleyen (<?php echo $stats['pending']; ?>)</button>
            <button class="tab flagged-tab" data-tab="flagged" onclick="showTab('flagged', this)">İşaretlenen Yorumlar (<?php echo (int)($stats['flagged'] ?? 0); ?>)</button>
            <button class="tab" data-tab="approved" onclick="showTab('approved', this)">Onaylı (<?php echo $stats['approved']; ?>)</button>
            <button class="tab" data-tab="rejected" onclick="showTab('rejected', this)">Reddedilen (<?php echo $stats['rejected']; ?>)</button>
            <button class="tab" data-tab="all" onclick="showTab('all', this)">Tümü (<?php echo $stats['total']; ?>)</button>
        </div>
        
        <!-- Bekleyen Yorumlar -->
        <div id="tab-pending" class="review-list">

            <!-- Normal (işaretsiz) bekleyenler -->
            <h3 style="margin:0 0 0.5rem 0; padding-top:0.25rem;">Bekleyen Yorumlar</h3>
            <?php if (empty($normalPending)): ?>
                <div class="empty-state">
                    <p>Bekleyen yorum yok</p>
                </div>
            <?php else: ?>
                <form method="POST" id="bulk-normal-actions" action="/admin/moderation/bulk">
                    <input type="hidden" name="bulk_action" value="">
                    <input type="hidden" name="return_tab" value="pending">
                    <div style="display:flex; gap:0.5rem; margin-bottom:1rem;">
                        <button type="button" onclick="submitBulk('approve','normal')" class="btn btn-approve">Seçilenleri Onayla</button>
                        <button type="button" onclick="submitBulk('reject','normal')" class="btn btn-reject">Seçilenleri Reddet</button>
                        <button type="button" onclick="submitBulk('delete','normal')" class="btn btn-delete">Seçilenleri Sil</button>
                    </div>
                    <?php foreach ($normalPending as $review): ?>
                        <div class="review-card pending">
                            <label style="display:block;">
                                <input type="checkbox" name="review_ids[]" value="<?php echo $review['id']; ?>"> 
                                <strong><?php echo htmlspecialchars($review['user_name']); ?></strong> — <small><?php echo htmlspecialchars($review['university_name']); ?></small>
                            </label>
                            <div class="review-header">
                                <div class="review-info">
                                    <div class="review-user"><?php echo htmlspecialchars($review['user_name']); ?></div>
                                    <div class="review-uni"><?php echo htmlspecialchars($review['university_name']); ?></div>
                                    <div class="review-date"><?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></div>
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
                                <button type="button" class="btn btn-approve" onclick="submitAction(<?php echo $review['id']; ?>, 'approve', this)">✓ Onayla</button>
                                <button type="button" class="btn btn-reject" onclick="submitAction(<?php echo $review['id']; ?>, 'reject', this)">✗ Reddet</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </form>
            <?php endif; ?>
        </div>
        
        <!-- İşaretlenen Yorumlar (separate tab) -->
        <div id="tab-flagged" class="review-list hidden">
            <h3 style="margin-bottom:0.5rem;">İşaretlenen Yorumlar</h3>
            <?php if (empty($flaggedPending)): ?>
                <div class="empty-state">
                    <p>İşaretlenen yorum yok</p>
                </div>
            <?php else: ?>
                <form method="POST" id="bulk-flagged-actions" action="/admin/moderation/bulk">
                    <input type="hidden" name="bulk_action" value="">
                    <input type="hidden" name="return_tab" value="flagged">
                    <div style="display:flex; gap:0.5rem; margin-bottom:1rem;">
                        <button type="button" onclick="submitBulk('approve','flagged')" class="btn btn-approve">Seçilenleri Onayla</button>
                        <button type="button" onclick="submitBulk('reject','flagged')" class="btn btn-reject">Seçilenleri Reddet</button>
                        <button type="button" onclick="submitBulk('delete','flagged')" class="btn btn-delete">Seçilenleri Sil</button>
                    </div>
                    <?php foreach ($flaggedPending as $review): ?>
                        <div class="review-card pending">
                            <label style="display:block;">
                                <input type="checkbox" name="review_ids[]" value="<?php echo $review['id']; ?>"> 
                                <strong><?php echo htmlspecialchars($review['user_name']); ?></strong> — <small><?php echo htmlspecialchars($review['university_name']); ?></small>
                            </label>
                            <div class="review-header">
                                <div class="review-info">
                                    <div class="review-user"><?php echo htmlspecialchars($review['user_name']); ?></div>
                                    <div class="review-uni"><?php echo htmlspecialchars($review['university_name']); ?></div>
                                    <div class="review-date"><?php echo date('d.m.Y H:i', strtotime($review['created_at'])); ?></div>
                                </div>
                                <div>
                                    <div class="review-rating">★ <?php echo $review['rating']; ?>/5</div>
                                    <span class="status-badge flagged">İşaretlendi</span>
                                </div>
                            </div>

                            <div class="review-content">
                                <?php echo nl2br(htmlspecialchars($review['content'])); ?>
                            </div>

                            <div class="review-actions">
                                <button type="button" class="btn btn-approve" onclick="submitAction(<?php echo $review['id']; ?>, 'approve', this)">✓ Onayla</button>
                                <button type="button" class="btn btn-reject" onclick="submitAction(<?php echo $review['id']; ?>, 'reject', this)">✗ Reddet</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </form>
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
                            <input type="hidden" name="return_tab" value="approved">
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
                            <input type="hidden" name="return_tab" value="rejected">
                            <button type="submit" class="btn btn-approve">✓ Onayla</button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="return_tab" value="rejected">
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
        function showTab(tabName, btn) {
            // hide all tabs and contents
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.review-list').forEach(list => list.classList.add('hidden'));

            // activate button if provided, otherwise find by data-tab
            if (btn) {
                btn.classList.add('active');
            } else {
                var b = document.querySelector('.tab[data-tab="' + tabName + '"]');
                if (b) b.classList.add('active');
            }

            var el = document.getElementById('tab-' + tabName);
            if (el) el.classList.remove('hidden');

            // update URL hash without jumping
            try { history.replaceState(null, '', '#tab-' + tabName); } catch (e) { /* ignore */ }
        }

        function submitBulk(action, type) {
            // action: approve/reject/delete
            // type: 'flagged' veya 'normal' (form id'lerini seçmek için)
            var formId = (type === 'flagged') ? 'bulk-flagged-actions' : 'bulk-normal-actions';
            var form = document.getElementById(formId);
            if (!form) return;

            var checkboxes = form.querySelectorAll('input[name="review_ids[]"]:checked');
            if (checkboxes.length === 0) {
                alert('Lütfen önce en az bir yorum seçin.');
                return;
            }

            form.querySelector('input[name="bulk_action"]').value = action;
            var returnInput = form.querySelector('input[name="return_tab"]');
            if (returnInput) returnInput.value = (type === 'flagged') ? 'flagged' : 'pending';
            form.submit();
        }

        function submitAction(reviewId, action, btn) {
            // Create a form and submit a single review action (avoid nested forms)
            var f = document.createElement('form');
            f.method = 'POST';
            f.action = '/admin/moderation';

            var idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'review_id';
            idInput.value = reviewId;
            f.appendChild(idInput);

            var actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = action;
            f.appendChild(actionInput);

            var tab = 'pending';
            if (btn && btn.closest) {
                var parent = btn.closest('.review-list');
                if (parent && parent.id && parent.id.indexOf('tab-') === 0) tab = parent.id.replace('tab-', '');
            }
            var returnInput = document.createElement('input');
            returnInput.type = 'hidden';
            returnInput.name = 'return_tab';
            returnInput.value = tab;
            f.appendChild(returnInput);

            document.body.appendChild(f);
            f.submit();
        }

        // on load: open tab from hash if present
        document.addEventListener('DOMContentLoaded', function() {
            var h = (window.location.hash || '');
            if (h.indexOf('#tab-') === 0) {
                var t = h.replace('#tab-', '');
                var btn = document.querySelector('.tab[data-tab="' + t + '"]');
                if (btn) showTab(t, btn); else showTab('pending', document.querySelector('.tab[data-tab="pending"]'));
            } else {
                // default to pending
                showTab('pending', document.querySelector('.tab[data-tab="pending"]'));
            }
        });
    </script>
    
    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>
