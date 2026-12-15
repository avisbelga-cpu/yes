-- Run this ONCE in phpMyAdmin for an existing SK Carolina database.
-- Skip this migration if you created the database using the updated database.sql.
ALTER TABLE member_accounts
ADD COLUMN password_hash VARCHAR(255) DEFAULT NULL AFTER term;
