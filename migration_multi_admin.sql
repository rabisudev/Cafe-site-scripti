-- Multi-admin + author + password reset (also auto-applied by ensureAdminsSchema in config.php)
-- Safe to run manually on production if preferred.

ALTER TABLE admins
  ADD COLUMN IF NOT EXISTS email VARCHAR(180) DEFAULT NULL AFTER username,
  ADD COLUMN IF NOT EXISTS display_name VARCHAR(120) DEFAULT NULL AFTER email,
  ADD COLUMN IF NOT EXISTS avatar VARCHAR(255) DEFAULT NULL AFTER display_name,
  ADD COLUMN IF NOT EXISTS bio TEXT DEFAULT NULL AFTER avatar,
  ADD COLUMN IF NOT EXISTS active TINYINT(1) NOT NULL DEFAULT 1 AFTER bio,
  ADD COLUMN IF NOT EXISTS is_super TINYINT(1) NOT NULL DEFAULT 0 AFTER active;

UPDATE admins SET is_super=1 WHERE id=(SELECT id FROM (SELECT MIN(id) AS id FROM admins) t) AND is_super=0;

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  token VARCHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_token (token),
  KEY idx_admin (admin_id),
  KEY idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE blogs ADD COLUMN IF NOT EXISTS author_id INT DEFAULT NULL AFTER category_id;
UPDATE blogs SET author_id=(SELECT id FROM (SELECT MIN(id) AS id FROM admins) t) WHERE author_id IS NULL;
