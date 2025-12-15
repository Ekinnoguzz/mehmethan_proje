<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Yönetimi - HEDSS</title>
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
        
        .users-table {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #667eea;
            color: white;
        }
        
        th, td {
            padding: 1rem;
            text-align: left;
        }
        
        tbody tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        tbody tr:hover {
            background: #e9ecef;
        }
        
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
        }
        
        .badge-admin {
            background: #ffa726;
            color: white;
        }
        
        .badge-banned {
            background: #ef5350;
            color: white;
        }
        
        .badge-active {
            background: #66bb6a;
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
        }
        
        .btn-ban {
            background: #ef5350;
            color: white;
        }
        
        .btn-ban:hover {
            background: #e53935;
        }
        
        .btn-unban {
            background: #66bb6a;
            color: white;
        }
        
        .btn-unban:hover {
            background: #57a95b;
        }
        
        .btn-view {
            background: #42a5f5;
            color: white;
        }
        
        .btn-view:hover {
            background: #1e88e5;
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
    </style>
</head>
<body>
    <?php require_once __DIR__ . '/../layout/header.php'; ?>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>👥 Kullanıcı Yönetimi</h1>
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
        
        <?php if (isset($_SESSION['success'])): ?>
            <div style="padding: 1rem; background: #d4edda; color: #155724; border-radius: 6px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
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
                            <td>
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
