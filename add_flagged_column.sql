-- Add is_flagged column to reviews
ALTER TABLE reviews
ADD COLUMN is_flagged TINYINT(1) DEFAULT 0 AFTER status;
