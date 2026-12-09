USE laundry_kita;

-- Jalankan satu kali pada database Laundry Kita yang sudah berisi tabel game.
ALTER TABLE game_prizes MODIFY game_type ENUM('spin','scratch','puzzle') NOT NULL;
ALTER TABLE customer_game_plays MODIFY game_type ENUM('spin','scratch','puzzle') NOT NULL;

INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'puzzle','Voucher Diskon 5%','percent',5,40,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='puzzle' AND title='Voucher Diskon 5%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'puzzle','Voucher Diskon 10%','percent',10,30,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='puzzle' AND title='Voucher Diskon 10%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'puzzle','Voucher Diskon 15%','percent',15,10,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='puzzle' AND title='Voucher Diskon 15%');
INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active)
SELECT 'puzzle','Voucher Rp5.000','fixed',5000,20,1 WHERE NOT EXISTS (SELECT 1 FROM game_prizes WHERE game_type='puzzle' AND title='Voucher Rp5.000');
