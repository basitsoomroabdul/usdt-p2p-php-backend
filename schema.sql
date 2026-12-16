CREATE DATABASE IF NOT EXISTS usdt_p2p CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE usdt_p2p;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 referral_code VARCHAR(20) NOT NULL UNIQUE,
 referred_by BIGINT UNSIGNED NULL,
 status ENUM('active','suspended') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_referrer FOREIGN KEY (referred_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE wallets (
 user_id BIGINT UNSIGNED PRIMARY KEY,
 available DECIMAL(20,8) NOT NULL DEFAULT 0,
 reserved DECIMAL(20,8) NOT NULL DEFAULT 0,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_wallet_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 order_code VARCHAR(32) NOT NULL UNIQUE,
 user_id BIGINT UNSIGNED NOT NULL,
 order_type ENUM('buy','sell') NOT NULL,
 network ENUM('TRC20','BEP20') NOT NULL,
 amount DECIMAL(20,8) NOT NULL,
 status ENUM('pending','awaiting_review','approved','rejected','paid','cancelled') NOT NULL DEFAULT 'pending',
 deposit_address VARCHAR(128) NULL,
 tx_hash VARCHAR(128) NULL,
 proof_note TEXT NULL,
 admin_note TEXT NULL,
 reviewed_by BIGINT UNSIGNED NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_orders_user (user_id, created_at),
 CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id),
 CONSTRAINT fk_order_admin FOREIGN KEY (reviewed_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE ledger (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 entry_type VARCHAR(40) NOT NULL,
 amount DECIMAL(20,8) NOT NULL,
 direction ENUM('credit','debit','reserve','release') NOT NULL,
 reference VARCHAR(40) NOT NULL,
 note VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_ledger_user (user_id, created_at),
 CONSTRAINT fk_ledger_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE settings (
 setting_key VARCHAR(80) PRIMARY KEY,
 setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO settings(setting_key,setting_value) VALUES
('minimum_buy','10'),('minimum_sell','10'),('referral_bonus','0')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
