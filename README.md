# SMK EXCELLENT 1 TANGERANG — Starter Website

## Teknologi
- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP Native (diperlukan untuk login dan konten dinamis)
- Database: MySQL / MariaDB
- Tidak menggunakan framework.

## Isi fitur pada paket awal
- Halaman depan responsif.
- Berita: tambah, edit, hapus, draft/terbit, unggah gambar.
- Pengumuman: tambah dan hapus.
- Dashboard admin dengan ringkasan jumlah konten.
- Login admin menggunakan password_hash/password_verify dan session.
- Gambar logo dan gedung sekolah.

## Menjalankan secara lokal (XAMPP)
1. Ekstrak folder `SMK-EXCELLENT-1` ke `C:\\xampp\\htdocs\\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin dan buat database bernama `smk_excellent`, atau impor `database.sql`.
4. Sesuaikan `config/database.php` dengan username/password MySQL lokal.
5. Buka `http://localhost/SMK-EXCELLENT-1/install.php`.
6. Buat username admin dan password minimal 12 karakter.
7. Setelah berhasil, HAPUS `install.php` dari folder proyek.
8. Buka `http://localhost/SMK-EXCELLENT-1/admin/login.php`.

## Hosting
- Hosting harus mendukung PHP 8.0+ (disarankan PHP 8.1+) dan MySQL/MariaDB.
- Buat database dan user database melalui panel hosting.
- Impor `database.sql` melalui phpMyAdmin.
- Ubah `config/database.php` sesuai detail database hosting.
- Unggah isi folder proyek ke document root domain (umumnya `public_html`).
- Pastikan folder `uploads/` dapat ditulisi oleh PHP.
- Jalankan `install.php` sekali untuk membuat admin jika tabel admins masih kosong, lalu segera hapus file tersebut.
- Aktifkan SSL/HTTPS.

## Catatan penting
Paket ini adalah fondasi fungsional, bukan sistem informasi sekolah penuh. Modul guru, siswa, jurusan, akademik, PPDB, galeri, pengaturan sekolah, dan manajemen peran admin masih perlu dibangun pada tahap berikutnya. Sebelum dipublikasikan, lakukan pengujian keamanan dan backup.
Jangan gunakan password contoh atau membagikan kredensial hosting melalui chat.
