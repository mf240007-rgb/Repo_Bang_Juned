# BRAVO - Brainy Riddles And Vocabulary Odyssey

BRAVO adalah game belajar bahasa Inggris berbasis Laravel. Pemain memilih level, menjawab soal kosakata atau menyusun kalimat, mengumpulkan skor, lalu melihat hasilnya di leaderboard. Halaman CRUD soal digunakan untuk mengelola bank pertanyaan.

## Teknologi

- PHP 8.3+
- Laravel 13
- MySQL untuk penggunaan/hosting; SQLite in-memory untuk tes
- Blade dan Tailwind CSS

## Menjalankan secara lokal dengan Laragon

1. Jalankan **MySQL** dari Laragon, buka phpMyAdmin, lalu buat database bernama `lexiquest` dengan collation `utf8mb4_unicode_ci`.
2. Pastikan `.env` memakai pengaturan MySQL berikut. Sesuaikan username atau kata sandi jika konfigurasi MySQL Laragon Anda berbeda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_TIMEZONE=+00:00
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

Buka `http://127.0.0.1:8000`; halaman awal meminta pengguna memilih login sebagai guru atau siswa. Pengguna harus masuk sebelum membuka permainan. Siswa dapat memilih **Login sebagai siswa** untuk mendaftar atau masuk; pendaftaran memakai nama pengguna unik dan kata sandi minimal 12 karakter. Skor siswa yang masuk akan tersimpan pada akun mereka.

## Sistem perhitungan skor

Setiap sesi mengambil 5 soal secara acak dari level yang memiliki minimal 5 soal. Jawaban benar mendapat 20 poin dan jawaban salah atau kosong mendapat 0 poin, sehingga skor maksimalnya 100. Permainan dapat berakhir lebih awal jika nyawa habis. Waktu dan streak tidak memengaruhi skor; timer hanya menjadi batas waktu menjawab.

Waktu pada laporan adalah waktu sesi permainan disimpan. Koneksi database MySQL menggunakan UTC, lalu browser menampilkannya dalam zona waktu lokal.

Akun guru hanya dapat dibuat oleh pihak sekolah atau pengelola aplikasi. Gunakan `php artisan teacher:create` untuk membuat akun secara internal; command ini meminta nama pengguna dan kata sandi (minimal 12 karakter). Guru kemudian masuk melalui **Login sebagai guru**. Email tidak diperlukan.

Dashboard guru menyediakan **Kelola Soal**, **Leaderboard**, dan **Data Siswa**. Rincian jawaban per nomor dan waktu menjawab mulai disimpan untuk permainan yang diselesaikan setelah migrasi fitur ini; riwayat permainan lama hanya memiliki ringkasan skor.

Seeder menyediakan tujuh level tematik dan pertanyaan contoh. Data awal aman untuk di-seed ulang; pertanyaan dengan petunjuk yang sama pada level yang sama akan diperbarui, bukan digandakan.

Untuk hosting, buat database MySQL/MariaDB pada penyedia hosting, lalu isi `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di konfigurasi environment hosting. Jangan commit kredensial database. Pada database hosting yang masih kosong, jalankan `php artisan migrate --seed --force`. Mengubah koneksi dari SQLite ke MySQL tidak menyalin data lama secara otomatis; pindahkan data SQLite secara terpisah jika perlu mempertahankannya.

## Menjalankan tes

```powershell
php artisan test
```

Tes menggunakan SQLite in-memory dan mencakup gameplay, autentikasi siswa/guru, penyimpanan skor akun siswa, validasi jawaban, CRUD pertanyaan, leaderboard, serta data level dari seeder.
