<?php
require_once __DIR__ . '/../config/db.php';
$db = Database::getInstance();
$pdo = $db->getConnection();

$stmt = $pdo->query("SELECT id, email, email_verification_token, email_verification_expires, created_at FROM users ORDER BY id DESC LIMIT 10");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($rows)) {
    echo "No users found.\n";
    exit(0);
}

foreach ($rows as $r) {
    echo "ID: {$r['id']} | Email: {$r['email']} | Token: " . ($r['email_verification_token'] ?? 'NULL') . " | Expires: " . ($r['email_verification_expires'] ?? 'NULL') . " | Created: {$r['created_at']}\n";
}
