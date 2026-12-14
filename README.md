# SIKAS — Sistem Informasi Kehadiran Siswa

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

<p align="center">
  <img src="public/img/logo-smk.png" alt="Logo SMKN 1 Barumun" width="180">
</p>

**SIKAS** adalah aplikasi web untuk mengelola kehadiran siswa di SMKN 1 Barumun. Aplikasi ini membantu admin dan guru dalam mengelola data kelas, data siswa, pencatatan kehadiran harian, ringkasan dashboard, serta laporan rekap kehadiran dalam format PDF.

---

## Fitur Utama

- Autentikasi pengguna dan manajemen sesi
- Role **Admin** dan **Guru**
- Dashboard statistik kehadiran
- Pengelompokan data berdasarkan kelas dan siswa
- Manajemen data kelas
- Manajemen data siswa berdasarkan kelas
- Pencatatan kehadiran harian
- Status kehadiran: **Hadir, Izin, Sakit, dan Alpa**
- Rekapitulasi kehadiran
- Ekspor laporan rekap kehadiran ke PDF
- Pembatasan data kelas untuk akun guru

## Teknologi

- [Laravel 10](https://laravel.com/)
- PHP 8.1+
- MySQL/MariaDB
- Blade Template
- Vite
- [Laravel DOMPDF](https://github.com/barryvdh/laravel-dompdf)
- Bootstrap/CSS

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP 8.1 atau lebih baru
- Composer
- Node.js dan npm
- MySQL atau MariaDB
- Ekstensi PHP yang dibutuhkan Laravel

## Instalasi

1. Clone repository:

```bash
git clone https://github.com/AzizGusman/sikas-smkn1-barumun.git
cd sikas-smkn1-barumun
```

2. Instal dependency PHP:

```bash
composer install
```

3. Instal dependency frontend:

```bash
npm install
```

4. Buat file konfigurasi lingkungan:

```bash
cp .env.example .env
```

Pada Windows Command Prompt:

```cmd
copy .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sikas
DB_USERNAME=root
DB_PASSWORD=
```

7. Jalankan migrasi database:

```bash
php artisan migrate
```

Untuk membuat data awal secara otomatis, jalankan juga:

```bash
php artisan db:seed
```

8. Jalankan server aplikasi:

```bash
php artisan serve
```

9. Jalankan Vite pada terminal terpisah:

```bash
npm run dev
```

Buka aplikasi melalui alamat yang ditampilkan oleh `php artisan serve`, biasanya `http://127.0.0.1:8000`.

## Penggunaan

1. Login menggunakan akun yang tersedia atau daftar melalui halaman register.
2. Admin dapat mengelola seluruh data kelas dan siswa.
3. Guru dapat melihat dan mengelola kehadiran pada kelas yang menjadi tanggung jawabnya.
4. Pilih kelas atau siswa untuk melihat ringkasan kehadiran.
5. Catat kehadiran harian dengan status Hadir, Izin, Sakit, atau Alpa.
6. Buka halaman rekap untuk meninjau data dan mengunduh laporan PDF.

## Struktur Database

Tabel utama yang digunakan oleh aplikasi:

| Tabel | Keterangan |
|---|---|
| `users` | Akun pengguna beserta role |
| `kelas` | Data kelas dan wali/guru pengampu |
| `siswa` | Data siswa beserta kelas |
| `kehadiran` | Kehadiran harian siswa |

## Struktur Proyek

```text
app/
├── Http/Controllers/   # Logika autentikasi, dashboard, dan laporan
├── Models/             # Model pengguna, kelas, siswa, dan kehadiran
database/
├── migrations/         # Struktur tabel database
├── seeders/            # Data awal
public/
└── img/                # Aset gambar, termasuk logo sekolah
resources/views/        # Tampilan Blade
routes/web.php          # Route aplikasi
```

## Perintah Berguna

```bash
# Jalankan migration
php artisan migrate

# Hapus dan buat ulang database beserta seeder
php artisan migrate:fresh --seed

# Jalankan server development
php artisan serve

# Jalankan assets development
npm run dev

# Build assets untuk production
npm run build
```

## Kontribusi

Kontribusi sangat diterima. Silakan fork repository ini, buat branch baru untuk perubahan Anda, lalu kirimkan pull request.

## Lisensi

Project ini menggunakan lisensi MIT.

---

<p align="center">
  Dikembangkan untuk mendukung pencatatan kehadiran siswa SMKN 1 Barumun.
</p>
