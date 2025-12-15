-- Mevcut users tablosuna is_admin kolonu ekle
ALTER TABLE users 
ADD COLUMN is_admin TINYINT(1) DEFAULT 0 COMMENT '1 = Admin, 0 = Regular User' 
AFTER password;

-- Kendini admin yap (email adresini kendi emailinle değiştir)
UPDATE users SET is_admin = 1 WHERE email = 'admin@example.com';
