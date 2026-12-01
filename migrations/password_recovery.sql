ALTER TABLE Credentials
    ADD COLUMN IF NOT EXISTS reset_code_hash CHAR(64) NULL AFTER password_salted,
    ADD COLUMN IF NOT EXISTS reset_expires_at DATETIME NULL AFTER reset_code_hash;
