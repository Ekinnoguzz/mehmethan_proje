-- Mevcut reviews tablosuna status kolonu ekle
ALTER TABLE reviews 
ADD COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT 'Moderation status' 
AFTER content;

-- Mevcut tüm yorumları onaylı yap
UPDATE reviews SET status = 'approved' WHERE status = 'pending';
