USE laundry_kita;

CREATE TABLE IF NOT EXISTS game_prizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_type ENUM('spin','scratch') NOT NULL,
    title VARCHAR(100) NOT NULL,
    discount_type ENUM('fixed','percent') NOT NULL,
    discount_value DECIMAL(12,2) NOT NULL,
    weight INT UNSIGNED NOT NULL DEFAULT 10,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_game_prizes_active (game_type,active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS customer_game_plays (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_phone VARCHAR(20) NOT NULL,
    game_type ENUM('spin','scratch') NOT NULL,
    prize_id INT NOT NULL,
    prize_title VARCHAR(100) NOT NULL,
    played_on DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_customer_daily_game (customer_phone,game_type,played_on),
    INDEX idx_customer_game_created (created_at),
    CONSTRAINT fk_customer_game_prize FOREIGN KEY (prize_id) REFERENCES game_prizes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS game_vouchers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_play_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(24) NOT NULL UNIQUE,
    customer_phone VARCHAR(20) NOT NULL,
    discount_type ENUM('fixed','percent') NOT NULL,
    discount_value DECIMAL(12,2) NOT NULL,
    status ENUM('aktif','ditukar','kedaluwarsa') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    redeemed_at DATETIME NULL,
    redeemed_by INT NULL,
    UNIQUE KEY uq_game_voucher_play (game_play_id),
    INDEX idx_game_voucher_phone (customer_phone,status),
    CONSTRAINT fk_game_voucher_play FOREIGN KEY (game_play_id) REFERENCES customer_game_plays(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'spin','Voucher Diskon 5%','percent',5,35,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='spin');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'spin','Voucher Diskon 10%','percent',10,25,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='spin' AND title='Voucher Diskon 10%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'spin','Voucher Diskon 15%','percent',15,15,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='spin' AND title='Voucher Diskon 15%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'spin','Voucher Rp5.000','fixed',5000,25,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='spin' AND title='Voucher Rp5.000');

INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'scratch','Voucher Diskon 5%','percent',5,35,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='scratch');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'scratch','Voucher Diskon 10%','percent',10,25,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='scratch' AND title='Voucher Diskon 10%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'scratch','Voucher Diskon 15%','percent',15,15,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='scratch' AND title='Voucher Diskon 15%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'scratch','Voucher Rp5.000','fixed',5000,25,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='scratch' AND title='Voucher Rp5.000');

CREATE TABLE IF NOT EXISTS game_voucher_redemptions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    game_voucher_id BIGINT UNSIGNED NOT NULL,
    order_id BIGINT NOT NULL,
    discount_amount DECIMAL(12,2) NOT NULL,
    redeemed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_game_voucher_redemption (game_voucher_id),
    INDEX idx_game_voucher_redemption_order (order_id),
    CONSTRAINT fk_game_redemption_voucher FOREIGN KEY (game_voucher_id) REFERENCES game_vouchers(id),
    CONSTRAINT fk_game_redemption_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
