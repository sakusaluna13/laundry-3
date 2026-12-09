LAUNDRY KITA — PHP NATIVE + MYSQL + BOOTSTRAP 5
Tema: Modern Glassmorphism

PERSYARATAN
- XAMPP dengan PHP 8.1+ dan MySQL/MariaDB
- Browser modern; koneksi internet untuk Bootstrap CDN dan Google Fonts

INSTALASI
1. Ekstrak folder LaundryKu ke C:\\xampp\\htdocs\\LaundryKu
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Import database.sql (database laundry_kita dibuat otomatis).
5. Periksa app/config/config.php: host 127.0.0.1, database laundry_kita, user root, password kosong (default XAMPP).
6. Buka http://localhost/LaundryKu
7. Login admin: username admin, password password
8. Segera ganti password admin melalui phpMyAdmin atau jalankan:
   UPDATE users SET password = '<HASH_PASSWORD_BCRYPT>' WHERE username='admin';
   Buat hash dengan PHP: password_hash('PasswordBaruKuat', PASSWORD_DEFAULT).

FITUR TERSEDIA
- Login admin berbasis session, password_hash/password_verify, regenerasi session ID, CSRF token.
- Dashboard ringkasan pesanan dan tagihan.
- CRUD layanan.
- Form pemesanan pelanggan tersimpan di MySQL.
- Berat aktual, hitung ulang tagihan, update status laundry.
- Penandaan pembayaran lunas secara manual.
- Invoice siap cetak / Save as PDF dari browser.
- Tracking publik dengan kode pesanan.
- Spin Wheel dan Scratch Card visual sisi admin.
- CRUD dasar voucher (penyimpanan kode dan nilai diskon).
- Laporan rentang tanggal.
- Pengaturan nama toko dan kredensial konfigurasi WhatsApp.

CATATAN PENTING / BATASAN
- Password awal: password (hash bcrypt sudah diverifikasi). Ganti segera.
- Invoice PDF memakai fitur Print browser (pilih Save as PDF); tidak memerlukan library PDF.
- WhatsApp belum mengirim pesan: URL/token disimpan sebagai konfigurasi, tetapi format endpoint dan payload berbeda antar provider. Integrasikan sesuai dokumentasi provider sebelum mengaktifkan.
- Pembayaran online belum terhubung payment gateway; admin dapat menandai pembayaran lunas secara manual.
- Voucher saat ini dikelola dan disimpan admin, tetapi belum diterapkan otomatis pada transaksi.
- Spin Wheel/Scratch Card di halaman admin saat ini animasi sisi browser; pembatasan per pelanggan per hari dan pencatatan hadiah belum diaktifkan pada UI. Tabel game_plays sudah disiapkan.
- Gunakan HTTPS, batasi akses folder konfigurasi, backup database, dan ganti password admin sebelum dipakai publik.
- Pengaturan DB saat ini menggunakan file config PHP. .env.example disediakan sebagai template dokumentasi; pembacaan .env belum diaktifkan agar tanpa dependensi tambahan.


PEMBAYARAN MANUAL (PENAMBAHAN)
- Menu admin: Pembayaran.
- Metode: tunai, transfer bank, dan QRIS manual. Tidak terhubung ke payment gateway.
- Transfer dan QRIS mewajibkan bukti JPG/PNG/WEBP/PDF maksimal 3 MB.
- Mendukung pembayaran sebagian; status pesanan berubah menjadi lunas setelah jumlah pembayaran mencapai total tagihan.
- Struk dapat dicetak atau disimpan sebagai PDF dari browser.
- Untuk database yang SUDAH ADA, impor database_payment_migration.sql satu kali melalui phpMyAdmin. Jangan impor ulang database.sql karena file itu berisi DROP TABLE.
- Pastikan folder uploads/payments dapat ditulisi oleh Apache.


## Permainan pelanggan & voucher
1. Impor database_games_migration.sql melalui phpMyAdmin pada database laundry_kita.
2. Halaman permainan publik: http://localhost/LaundryKu/index.php?page=games_customer.
3. Pelanggan dapat memainkan Spin Wheel dan Scratch Card masing-masing satu kali per hari per nomor HP.
4. Hadiah voucher dipilih di server dan disimpan di tabel customer_game_plays serta game_vouchers.
5. Admin mengelola hadiah dan riwayat di menu Permainan. Admin dapat menandai voucher sebagai ditukar.
6. Pelanggan dapat memasukkan kode voucher saat membuat pesanan. Voucher harus cocok dengan nomor HP, berstatus aktif, dan hanya dapat digunakan sekali. Potongan dicatat di game_voucher_redemptions.
7. Peluang hadiah diatur melalui kolom weight; semakin besar bobot, semakin besar peluang hadiah tersebut terpilih.


PUZZLE DISKON (PENAMBAHAN)
1. Impor database_puzzle_migration.sql satu kali ke database laundry_kita yang sudah memiliki tabel game_prizes dan customer_game_plays.
2. Customer membuka http://localhost/LaundryKu/index.php?page=puzzle atau menu Puzzle Diskon.
3. Geser kotak yang bersebelahan dengan ruang kosong hingga urutan 1–8 tersusun dan ruang kosong berada di akhir.
4. Masukkan nomor HP untuk menerbitkan voucher. Satu nomor HP hanya mendapat satu kesempatan Puzzle per hari.
5. Hadiah diundi oleh server memakai bobot (weight) pada game_prizes. Admin mengatur hadiah Puzzle dari menu Permainan dengan memilih jenis permainan Puzzle Geser.
6. Riwayat dan voucher Puzzle tampil bersama riwayat Spin Wheel dan Scratch Card. Voucher tetap menggunakan mekanisme game_vouchers dan game_voucher_redemptions.
