-- MySQL trigger to ensure email verification token and expiry are set on INSERT
DELIMITER $$
CREATE TRIGGER trg_users_before_insert_verification
BEFORE INSERT ON users
FOR EACH ROW
BEGIN
    IF NEW.email_verification_token IS NULL OR NEW.email_verification_token = '' THEN
        SET NEW.email_verification_token = LOWER(CONCAT(HEX(UUID()), SUBSTRING(MD5(RAND()),1,16)));
    END IF;

    IF NEW.email_verification_expires IS NULL THEN
        SET NEW.email_verification_expires = DATE_ADD(NOW(), INTERVAL 24 HOUR);
    END IF;
END$$
DELIMITER ;

-- Note: Run this SQL in your MySQL client as a user with CREATE TRIGGER privileges.
