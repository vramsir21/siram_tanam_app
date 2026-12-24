# Smart Siram

Aplikasi web penjadwalan penyiraman tanaman otomatis dan manual berbasis **CodeIgniter 3**, **Bootstrap 5**, dan **MySQL/MariaDB**. Dirancang agar mudah dijalankan sebagai template awal untuk proyek IoT kebun, rumah tangga, maupun prototipe sistem irigasi.

## Fitur Utama

- **Autentikasi & Mode Tamu (Akun Lokal):** Registrasi dan login aman menggunakan `bcrypt`, dilengkapi mode Tamu (trial 3 hari read-only) untuk mencoba tampilan dashboard tanpa membuat akun.
- **Dashboard Monitoring & Kontrol Alat:** Kelola status alat (`aktif`/`nonaktif`, maks. 3 alat aktif per akun), ringkasan tanaman yang dijadwalkan hari ini, dan grafik jadwal aktif.
- **Manajemen Tanaman & Area Tanaman:** CRUD penuh data tanaman dan pengelompokan area tanam per pengguna.
- **Sistem Waktu Penyiraman:** Penjadwalan berdasarkan tanaman atau area, pilihan hari, jam mulai/selesai, mode (`otomatis`/`manual`), dan status (`aktif`/`nonaktif`).
- **Standar Keamanan & Audit:** Proteksi CSRF aktif, output HTML ter-escape (`html_escape`), validasi kepemilikan data (anti-IDOR), audit trail (`created_at`, `created_by`, `updated_at`, `updated_by`), dan soft delete (`deleted_at`, `deleted_by`).

## Prasyarat

- PHP `7.4` – `8.2` (ekstensi `mysqli`, `mbstring`)
- MySQL `8.0+` atau MariaDB `10.4+`
- Apache dengan `mod_rewrite` aktif (XAMPP, Laragon, atau Docker)

## Instalasi Cepat (Quick Start)

1. **Clone atau gunakan sebagai template**
   ```bash
   git clone https://github.com/vramsir21/siram_tanam_app.git
   cd siram_tanam_app
   ```

2. **Siapkan konfigurasi environment**
   ```bash
   cp .env.example .env
   ```
   Sesuaikan nilai `BASE_URL`, `ENCRYPTION_KEY`, dan kredensial database (`DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, `DB_NAME`) di file `.env`.

3. **Import skema dan data demo database**
   Import file [siram_tanaman_app.sql](database/siram_tanaman_app.sql) ke MySQL/MariaDB:
   ```bash
   mysql -u root -p < database/siram_tanaman_app.sql
   ```

4. **Jalankan di web server**
   Pastikan `mod_rewrite` aktif dan arahkan DocumentRoot (atau taruh di `htdocs/siram_tanam_app/` sesuai `BASE_URL` pada `.env`).

## Akun Demo & Mode Tamu

- **Akun Demo Terdaftar:**
  - Email: `demo@smartsiram.local`
  - Password: `Demo1234!`
- **Mode Tamu (Akun Lokal):**
  - Akses melalui halaman utama (`/akun_lokal`), isi nama pengguna dan nomor HP untuk mencoba tampilan dashboard selama 3 hari (`GUEST_TRIAL_SECONDS=259200`) tanpa mengubah data database.

## Struktur Folder Utama

```text
.
├── .env.example
├── .htaccess
├── LICENSE
├── README.md
├── assets/
│   └── css/style.css
├── database/
│   ├── .htaccess
│   └── siram_tanaman_app.sql
└── application/
    ├── config/
    ├── controllers/
    │   ├── Auth.php
    │   ├── AreaTanaman.php
    │   ├── SistemWaktu.php
    │   ├── SmartSiram.php
    │   └── Tanaman.php
    ├── core/
    │   ├── MY_Controller.php
    │   └── MY_Model.php
    ├── helpers/
    │   └── text_format_helper.php
    ├── models/
    └── views/
```

## Lisensi

Proyek ini dirilis di bawah lisensi [MIT](LICENSE) &copy; 2025 Abdul Kuswardanu.
