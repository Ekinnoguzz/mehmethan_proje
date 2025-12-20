<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi - HEDSS</title>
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
        
        .users-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: var(--navy);
            color: white;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
        }
        
        tbody tr:nth-child(even) {
            background: var(--cream);
        }
        
        tbody tr:hover {
            background: #ffefd9;
        }
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        .badge-admin {
            background: var(--orange);
            color: white;
        }
        
        .badge-banned {
            background: #f44336;
            color: white;
        }
        
        .badge-active {
            background: #4caf50;
            color: white;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
        }
        
        .btn-ban {
            background: #f44336;
            color: white;
        }
        
        .btn-ban:hover {
            background: #da190b;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(244, 67, 54, 0.3);
        }
        
        .btn-unban {
            background: #4caf50;
            color: white;
        }
        
        .btn-unban:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(76, 175, 80, 0.3);
        }
        
        .btn-view {
            background: var(--navy);
            color: white;
        }
        
        .btn-view:hover {
            background: #152a45;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(30, 58, 95, 0.3);
        }

            /* Actions column: buttons wrap with consistent gaps and don't overlap */
            .users-table tbody td.actions {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                flex-wrap: wrap;
                min-width: 180px;
            }

            .users-table tbody td.actions form { margin: 0; }

            @media (max-width: 768px) {
                .users-table tbody td.actions { gap: 0.4rem; min-width: 140px; }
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

            .users-table {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }

            th, td {
                padding: 0.75rem 0.5rem;
                font-size: 0.9rem;
            }

            .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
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

            table {
                min-width: 100%;
                font-size: 0.85rem;
            }

            th, td {
                padding: 0.5rem 0.3rem;
            }

            .btn {
                padding: 0.3rem 0.6rem;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../layout/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Kullanıcı Yönetimi</h1>
            <p>Kullanıcıları yönetin ve spam yapanları engelleyin</p>
        </div>
        
        <!-- İstatistikler -->
        <div class="stats">
            <div class="stat-card">
                <h3><?php echo $stats['total']; ?></h3>
                <p>Toplam Kullanıcı</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['active']; ?></h3>
                <p>Aktif Kullanıcı</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['banned']; ?></h3>
                <p>Engellenen Kullanıcı</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $stats['admins']; ?></h3>
                <p>Admin</p>
            </div>
        </div>
        
        <?php if (isset($_SESSION['admin_success'])): ?>
            <div style="padding: 1rem; background: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($_SESSION['admin_success']); unset($_SESSION['admin_success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['admin_error'])): ?>
            <div style="padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 6px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($_SESSION['admin_error']); unset($_SESSION['admin_error']); ?>
            </div>
        <?php endif; ?>
        
        <!-- Kullanıcı Listesi -->
        <div class="users-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Kayıt Tarihi</th>
                        <th>Yorum Sayısı</th>
                        <th>Durum</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td>
                                <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                <?php if ($user['is_admin']): ?>
                                    <span class="badge badge-admin">ADMIN</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></td>
                            <td><?php echo $user['review_count']; ?> yorum</td>
                            <td>
                                <?php if ($user['is_banned']): ?>
                                    <span class="badge badge-banned">ENGELLİ</span>
                                <?php else: ?>
                                    <span class="badge badge-active">AKTİF</span>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <?php if (!$user['is_admin']): ?>
                                    <?php if ($user['is_banned']): ?>
                                        <form method="POST" action="/admin/users/unban" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-unban">✓ Engeli Kaldır</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="/admin/users/ban" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-ban" onclick="return confirm('Bu kullanıcıyı engellemek istediğinize emin misiniz?')">🚫 Engelle</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($user['email_verified'] == 0): ?>
                                        <form method="POST" action="/admin/users/resend-verification" style="display:inline;">
                                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                                            <button type="submit" class="btn btn-view">🔁 Doğrulama Gönder</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span style="color: #999;">Admin</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php require_once __DIR__ . '/../layout/footer.php'; ?>
</body>
</html>
