# LexiQuest - English Learning Game

LexiQuest adalah game belajar bahasa Inggris berbasis Laravel. Pemain memilih level, menjawab soal kosakata atau menyusun kalimat, mengumpulkan skor, lalu melihat hasilnya di leaderboard. Halaman CRUD soal digunakan untuk mengelola bank pertanyaan.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL untuk penggunaan/hosting; SQLite in-memory untuk tes
- Blade dan Tailwind CSS

## Menjalankan secara lokal dengan XAMPP

1. Buka XAMPP Control Panel dan jalankan **MySQL**. Jalankan Apache juga bila ingin membuka phpMyAdmin, kemudian buat database bernama `lexiquest` (collation `utf8mb4_unicode_ci`).
2. Pastikan `.env` memakai pengaturan MySQL berikut. Sesuaikan kata sandi jika MySQL XAMPP Anda menggunakannya:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lexiquest
DB_USERNAME=root
DB_PASSWORD=
```

Jika `.env` belum ada, salin dari `.env.example`. Setelah itu, dari folder proyek jalankan:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`; pengunjung dapat bermain tanpa akun, sedangkan siswa dapat memilih **Login Siswa** untuk mendaftar atau masuk. Pendaftaran siswa memakai nama pengguna unik dan kata sandi minimal 12 karakter. Siswa yang masuk akan menyimpan skor dengan akun mereka. Guru dapat memilih **Login Guru** lalu **Buat akun guru**. Email tidak diperlukan.

Pendaftaran guru saat ini terbuka untuk semua pengunjung. Siapa pun yang membuat akun memperoleh akses CRUD; batasi pendaftaran atau tambahkan persetujuan/invite code sebelum aplikasi digunakan secara publik.

Seeder menyediakan tujuh level tematik dan pertanyaan contoh. Data awal aman untuk di-seed ulang; pertanyaan dengan petunjuk yang sama pada level yang sama akan diperbarui, bukan digandakan.

Untuk hosting, buat database MySQL/MariaDB pada penyedia hosting, lalu isi `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di konfigurasi environment hosting. Jangan commit kredensial database. Pada database hosting yang masih kosong, jalankan `php artisan migrate --seed --force`. Mengubah koneksi dari SQLite ke MySQL tidak menyalin data lama secara otomatis; pindahkan data SQLite secara terpisah jika perlu mempertahankannya.

## Menjalankan tes

```powershell
php artisan test
```

Tes menggunakan SQLite in-memory dan mencakup gameplay, autentikasi siswa/guru, penyimpanan skor akun siswa, validasi jawaban, CRUD pertanyaan, leaderboard, serta data level dari seeder.
