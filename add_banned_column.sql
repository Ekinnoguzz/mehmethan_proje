-- Mevcut users tablosuna is_banned kolonu ekle
ALTER TABLE users 
ADD COLUMN is_banned TINYINT(1) DEFAULT 0 COMMENT '1 = Banned, 0 = Active' 
AFTER is_admin;
