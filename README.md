# Portofolio Digital — Ziyan Akbar Ramadhan (NIM 125103088)

Aplikasi web portofolio berbasis **Laravel 13** dan **Tailwind CSS v4** dengan tema **Court Vision / Arena Scoreboard** untuk **Ziyan Akbar Ramadhan** (Mahasiswa Teknik Informatika Universitas Paramadina, domisili Tangerang Selatan, anggota aktif **SHARKS Paramadina**).

## Fitur Utama
- **Beranda (`/`)**: Player Scouting Card (`#08 SHARKS Paramadina`), profil mahasiswa & atlet basket, Skill Arsenal dengan rating bar, 4-Quarter Game Plan, riwayat Track Record & Pendidikan, proyek unggulan, Box-Score Project Matrix, dan formulir kontak.
- **Proyek (`/proyek`)**: Tabel spesifikasi proyek dan rincian fitur unggulan.
- **Kontak (`/kontak`)**: Informasi saluran komunikasi dan formulir pesan/sparing basket yang tersimpan ke database (`tbl_kontak`).
- **Backend Control Panel (`/admin`)**:
  - Login Admin (`/admin/login`)
  - Dashboard Scoreboard (`/admin`)
  - Kelola Profil & Identitas Atlet (`/admin/profil`)
  - CRUD Proyek (`/admin/proyek`), Skill (`/admin/skill`), Pendidikan (`/admin/pendidikan`), Pengalaman (`/admin/pengalaman`)
  - Inbox Pesan Kontak Masuk (`/admin/pesan`) dengan status baca/belum dibaca.

## Akun Admin Default (Lokal / Demo)
- **URL Login**: `/admin/login`
- **Email**: `admin@ziyanakbar.my.id`
- **Password**: `password123`

## Menjalankan Secara Lokal (SQLite Siap Pakai)
```sh
php artisan migrate:fresh --seed
npm run build
composer run dev
```

## File SQL Database
- `database.sql` — Skema & seed data untuk **PostgreSQL / Supabase**.
- `database_mysql.sql` — Skema untuk **MySQL / MariaDB** (Laragon / XAMPP / phpMyAdmin).
