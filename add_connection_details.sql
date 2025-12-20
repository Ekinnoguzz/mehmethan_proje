-- Add connection type and details columns to reviews table
ALTER TABLE reviews 
ADD COLUMN connection_type VARCHAR(50) DEFAULT NULL AFTER rating,
ADD COLUMN connection_years INT DEFAULT NULL AFTER connection_type,
ADD COLUMN connection_details VARCHAR(200) DEFAULT NULL AFTER connection_years;

-- Update existing reviews to have a default connection type
UPDATE reviews SET connection_type = 'other' WHERE connection_type IS NULL;
