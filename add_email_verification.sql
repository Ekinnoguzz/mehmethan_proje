-- Add email verification columns to users table
ALTER TABLE users 
ADD COLUMN email_verified TINYINT(1) DEFAULT 0 AFTER email,
ADD COLUMN email_verification_token VARCHAR(255) DEFAULT NULL AFTER email_verified,
ADD COLUMN email_verification_expires TIMESTAMP NULL DEFAULT NULL AFTER email_verification_token;

-- Add index for verification token
ALTER TABLE users ADD INDEX idx_verification_token (email_verification_token);
