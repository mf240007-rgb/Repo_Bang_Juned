# LexiQuest - English Learning Game

LexiQuest adalah game belajar bahasa Inggris berbasis Laravel. Pemain memilih level, menjawab soal kosakata atau menyusun kalimat, mengumpulkan skor, lalu melihat hasilnya di leaderboard. Halaman CRUD soal digunakan untuk mengelola bank pertanyaan.

## Teknologi

- PHP 8.3+
- Laravel 13
- SQLite secara default; MySQL juga dapat digunakan
- Blade dan Tailwind CSS

## Menjalankan secara lokal

Dari folder proyek ini:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env; php artisan key:generate }
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite }
php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`; siswa dapat langsung bermain. Guru dapat memilih **Login Guru** lalu **Buat akun guru**. Pendaftaran memakai nama pengguna unik dan kata sandi minimal 12 karakter—email tidak diperlukan. Setelah mendaftar, guru langsung masuk dan dapat mengelola bank soal.

Pendaftaran guru saat ini terbuka untuk semua pengunjung. Siapa pun yang membuat akun memperoleh akses CRUD; batasi pendaftaran atau tambahkan persetujuan/invite code sebelum aplikasi digunakan secara publik.

Seeder menyediakan tujuh level tematik dan pertanyaan contoh. Data awal aman untuk di-seed ulang; pertanyaan dengan petunjuk yang sama pada level yang sama akan diperbarui, bukan digandakan.

Untuk memakai MySQL, buat database terlebih dahulu, lalu ubah pengaturan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`. Setelah itu jalankan migrasi dan seeder seperti di atas.

## Menjalankan tes

```powershell
php artisan test
```

Tes menggunakan SQLite in-memory dan mencakup gameplay, validasi jawaban, CRUD pertanyaan, leaderboard, serta data level dari seeder.
