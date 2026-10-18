# KontribusiKu

KontribusiKu adalah aplikasi Laravel untuk mengelola proyek kelompok, tugas, bukti kerja, review kolaboratif, dan laporan kontribusi anggota.

## Teknologi yang digunakan

- Laravel 10
- PHP 8.1
- MySQL 8
- Blade + Tailwind CSS
- Vite
- Breeze authentication

## Fitur utama

- Autentikasi multi-role: administrator, ketua proyek, dan anggota
- Manajemen proyek dan anggota proyek
- Manajemen tugas dengan status, prioritas, dan tenggat
- Dokumentasi bukti kerja
- Proses review dan revisi
- Activity log
- Laporan kontribusi berbasis data
- Seeder demo proyek "Pengembangan Website Informasi Kampus"

## Instalasi lokal

1. Pastikan PHP, Composer, Node.js, npm, dan MySQL sudah tersedia.
2. Salin file environment:
    - copy .env.example .env
3. Buat database MySQL jika belum ada:
    - CREATE DATABASE laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
4. Pastikan konfigurasi database di .env sesuai:
    - DB_CONNECTION=mysql
    - DB_HOST=127.0.0.1
    - DB_PORT=3306
    - DB_DATABASE=-
    - DB_USERNAME=-
    - DB_PASSWORD=
5. Jalankan perintah:
    - composer install
    - npm install
    - php artisan key:generate
    - php artisan migrate --seed
    - npm run build
6. Jalankan aplikasi:
    - php artisan serve
    - Akses http://127.0.0.1:8000

## Kredensial demo

Seeder menyediakan akun berikut:

- Admin
    - Email: admin@kontribusiku.test
    - Password: password123
- Ketua Proyek
    - Email: ketua@kontribusiku.test
    - Password: password123
- Anggota
    - Email: analisis@kontribusiku.test
    - Password: password123
- Anggota lain tersedia dengan format yang serupa.

## Pengujian

Pengujian memakai database MySQL terpisah bernama `kontribusiku_testing` agar test yang membersihkan tabel tidak menghapus data aplikasi. Buat database ini satu kali sebelum menjalankan test:

```sql
CREATE DATABASE kontribusiku_testing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Lalu jalankan:

```bash
php artisan test
```

## Struktur fokus aplikasi

- app/Models: model Eloquent terkait proyek, tugas, bukti, review, dan aktivitas
- app/Http/Controllers: dashboard, proyek, tugas, bukti, dan laporan
- app/Policies: otorisasi per proyek, tugas, dan bukti kerja
- database/migrations: skema relasional utama
- database/seeders: data demo
- resources/views: tampilan Blade untuk dashboard, proyek, tugas, bukti, dan laporan

## Catatan keamanan

- Semua operasi penting tetap divalidasi di backend.
- File bukti disimpan di Laravel storage private.
- Akses proyek dan tugas dibatasi oleh policy.
- Tugas yang sudah disetujui perlu alasan pembukaan ulang sebelum status diubah.
