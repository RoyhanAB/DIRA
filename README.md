# DIRA - Digital Attendance & Reporting Assistant

DIRA adalah aplikasi absensi karyawan berbasis Laravel untuk check-in/check-out dengan validasi GPS, bukti selfie, pengajuan izin/cuti, monitoring admin, dan ekspor laporan.

## Fitur Utama

- Dashboard admin untuk ringkasan hadir, terlambat, izin/cuti/sakit, dan belum check-in.
- Dashboard karyawan mobile-first untuk check-in, check-out, riwayat absensi, dan pengajuan izin.
- Validasi lokasi kantor berbasis latitude, longitude, dan radius.
- Upload selfie check-in/check-out.
- Review admin untuk absensi di luar radius.
- Audit log untuk aksi admin penting seperti reset password, validasi absensi luar radius, approval izin, dan nonaktif karyawan.
- Manajemen karyawan, divisi, jabatan, shift, dan lokasi kantor.
- Laporan absensi dengan filter tanggal, karyawan, divisi, status, status lokasi, ekspor Excel, dan ekspor PDF.

## Stack

- Laravel 13
- Blade + Alpine.js
- Tailwind CSS
- Vite
- SQLite/MySQL/PostgreSQL sesuai konfigurasi `.env`

## Setup Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Untuk mode pengembangan asset:

```bash
npm run dev
```

## Akun Demo

Semua akun demo memakai password `password`.

| Role | Email |
| --- | --- |
| Owner | owner@dira.test |
| Admin | admin@dira.test |
| Employee | employee@dira.test |

## Perintah Verifikasi

```bash
php artisan test
npm run build
vendor/bin/pint --dirty
```

Jika test penuh terlalu lama di mesin lokal, jalankan test DIRA yang paling relevan:

```bash
php artisan test tests/Feature/DiraSmokeTest.php tests/Feature/AdminAttendanceReviewTest.php
```

## Catatan Operasional

- Jalankan `php artisan storage:link` jika foto absensi tidak tampil dari storage publik.
- Pastikan browser mengizinkan akses lokasi untuk fitur absensi karyawan.
- Data seed menggunakan lokasi demo Jakarta Pusat dengan radius kantor 150 meter.
