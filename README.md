# PresensiPro – Sistem Absensi & Manajemen Kehadiran Karyawan

<p align="center">
  <strong>Modern Employee Attendance & Workforce Management System</strong>
  <br>
  Aplikasi web manajemen kehadiran karyawan berbasis Laravel dengan fitur enterprise, GPS Geofencing, Selfie Attendance, Shift Management, Leave Management, dan Reporting.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="Database">
  <img src="https://img.shields.io/badge/License-Proprietary-lightgrey?style=for-the-badge" alt="License">
</p>


---

## 🚀 Tentang PresensiPro

**PresensiPro** adalah aplikasi web untuk mengelola sistem absensi dan kehadiran karyawan perusahaan secara modern, terintegrasi, dan terpusat.

Aplikasi ini dirancang untuk membantu perusahaan dalam mengelola aktivitas kehadiran karyawan, mulai dari presensi masuk dan pulang, validasi lokasi GPS, pengaturan shift kerja, pengajuan cuti, izin, sakit, lembur, hingga laporan kehadiran eksekutif.

Dibangun menggunakan **Laravel 13 dan PHP 8.3**, PresensiPro menghadirkan sistem manajemen kehadiran dengan pendekatan enterprise yang mengutamakan efisiensi operasional, keamanan data, serta kemudahan penggunaan.

## ✨ Fitur Unggulan

### 1. Multi-Role & Role-Based Access Control

Sistem memiliki beberapa tingkatan hak akses pengguna:

| Role | Hak Akses |
|---|---|
| Super Admin | Akses penuh terhadap seluruh sistem, konfigurasi, master data, dan audit log. |
| Admin HR | Mengelola karyawan, cabang, departemen, shift, dan laporan kehadiran. |
| Manager | Monitoring kehadiran tim serta approval cuti, izin, sakit, dan lembur. |
| Karyawan | Melakukan presensi mandiri, melihat riwayat, serta mengajukan cuti dan lembur. |

### 2. 📸 Live Selfie Attendance

Fitur presensi menggunakan kamera perangkat secara langsung melalui Browser Camera API.

- Pengambilan foto selfie saat presensi masuk dan pulang.
- Penggunaan kamera depan perangkat.
- Watermark otomatis berisi identitas sistem dan tanggal/jam WIB.
- Penyimpanan foto presensi di storage aplikasi.
- Foto dapat ditinjau oleh Admin HR dan Manager.
- Membantu mengurangi praktik titip absen melalui dokumentasi foto.

### 3. 📍 GPS Geofencing & Interactive Map

Validasi lokasi karyawan menggunakan teknologi GPS dan peta interaktif.

- Validasi koordinat Latitude dan Longitude.
- Perhitungan jarak menggunakan formula Haversine.
- Pengaturan radius presensi kantor, misalnya 150 meter.
- Peta interaktif berbasis Leaflet.js dan OpenStreetMap.
- Menampilkan lokasi kantor dan posisi GPS karyawan.
- Deteksi jarak otomatis dalam satuan meter.
- Indikator status di dalam atau di luar radius kantor.
- Pengaturan kebijakan Strict GPS dan Flexible GPS.
- Dukungan presensi Work From Home (WFH).
- Dukungan presensi Dinas Luar.

**Catatan:** Validasi GPS berbasis browser tidak dapat menjamin pencegahan GPS spoofing secara mutlak. Penguatan keamanan lokasi memerlukan mekanisme validasi tambahan.

### 4. ⏰ Shift Management & Attendance Calculation

Pengelolaan jadwal kerja karyawan secara fleksibel.

- Pengaturan jam masuk dan jam pulang.
- Pengaturan toleransi keterlambatan.
- Dukungan shift pagi, siang, dan malam.
- Deteksi keterlambatan otomatis (Late).
- Perhitungan total menit keterlambatan.
- Deteksi pulang lebih awal (Early Leave).
- Perhitungan durasi jam kerja efektif.

### 5. 🏖️ Leave, Permission & Sick Management

Sistem pengajuan dan persetujuan ketidakhadiran karyawan.

Kategori pengajuan:
- Cuti Tahunan.
- Izin Mendesak.
- Sakit.
- Work From Home (WFH).
- Tugas Dinas Luar.

Fitur pendukung:
- Validasi sisa kuota cuti secara otomatis.
- Upload dokumen pendukung PDF, JPG, dan PNG.
- Approval dan rejection oleh Manager atau HR.
- Catatan persetujuan atau penolakan.
- Sinkronisasi pengajuan yang disetujui dengan rekap presensi harian.

### 6. ⏱️ Overtime Management

Pengelolaan pengajuan kerja lembur karyawan.

- Pengajuan waktu mulai dan selesai lembur.
- Perhitungan durasi lembur.
- Rincian pekerjaan lembur.
- Verifikasi oleh atasan.
- Persetujuan atau penolakan pengajuan lembur.

### 7. 📊 Executive Reporting & Analytics

Laporan kehadiran karyawan dengan filter yang fleksibel.

**Filter laporan:**
- Rentang tanggal.
- Departemen atau divisi.
- Kantor cabang.
- Karyawan.

**Data rekapitulasi:**
- Total kehadiran tepat waktu.
- Total keterlambatan.
- Total WFH.
- Total sakit.
- Total cuti.
- Total izin.
- Total alpa.
- Total menit keterlambatan.
- Total jam kerja.
- Persentase kehadiran.

**Ekspor dan pencetakan:**
- Ekspor laporan CSV dengan encoding UTF-8 BOM.
- Format laporan yang kompatibel dengan Microsoft Excel.
- Print-ready report.
- Format laporan PDF-ready.
- Kolom tanda tangan HR, Manager, dan Direktur.

### 8. 🏢 Company Master Data & Configuration

Pengaturan data utama perusahaan.

- Master Departemen dan Divisi.
- Master Kantor Cabang.
- Konfigurasi koordinat dan radius Geofencing.
- Master Jadwal Shift Kerja.
- Master Hari Libur Nasional.
- Master Cuti Bersama.
- Profil dan identitas perusahaan.
- Konfigurasi kebijakan presensi.

**Security Audit Logs**

Mencatat aktivitas penting pengguna, meliputi:
- Aktivitas login.
- Aktivitas presensi.
- Persetujuan dan penolakan pengajuan.
- Perubahan data.
- Timestamp aktivitas.
- Alamat IP pengguna.

### 9. 💾 Backup & Restore Management

Sistem pencadangan dan pemulihan data aplikasi.

**One-Click Backup (.zip)**

- Backup seluruh tabel database.
- Penyimpanan database.json.
- Penyimpanan raw_database.sqlite.
- Penyimpanan manifest.json.
- Backup file media aplikasi.
- Backup foto selfie, avatar, dan dokumen lampiran.
- Pengarsipan menjadi satu file ZIP.

**Upload & Restore (.zip)**

- Upload file backup sebelumnya.
- Pemulihan database dan file media.
- Dukungan database SQLite dan MySQL sesuai mekanisme migrasi yang disediakan.
- Auto pre-restore safety backup.
- Validasi arsip sebelum proses restore.

---

## 🔑 Demo Account

PresensiPro menyediakan akun demo untuk mencoba fitur berdasarkan masing-masing role.

| Role | Email | Password |
|---|---|---|
| Super Admin | `admin@nusantara.com` | `password123` |
| Admin HR | `hr@nusantara.com` | `password123` |
| Manager IT | `manager.it@nusantara.com` | `password123` |
| Karyawan Staff | `ahmad@nusantara.com` | `password123` |

> **Security Warning:** Akun di atas hanya untuk lingkungan demo atau development. Jangan menggunakan kredensial tersebut pada lingkungan production. Ganti password default sebelum aplikasi dipublikasikan.

## 🛠️ Technology Stack

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3 | Backend Programming Language |
| Laravel 13 | Backend Framework |
| MySQL | Database Management |
| SQLite | Lightweight Database |
| JavaScript | Frontend Interaction |
| Leaflet.js | Interactive Map |
| OpenStreetMap | Map Provider |
| Browser Camera API | Selfie Attendance |
| HTML5 | Web Structure |
| CSS3 | Interface Styling |

## 📋 System Requirements

Pastikan perangkat telah memenuhi persyaratan berikut:

- PHP 8.3 atau versi yang kompatibel dengan dependensi aplikasi.
- Composer.
- Node.js dan NPM.
- MySQL atau SQLite.
- Web browser modern.
- Ekstensi PHP yang dibutuhkan Laravel dan dependensi aplikasi.
- Koneksi internet untuk layanan peta OpenStreetMap.

## ⚙️ Installation Guide

### 1. Clone Repository

```bash
git clone https://github.com/USERNAME/REPOSITORY.git
```

### 2. Masuk ke Direktori Project

```bash
cd absensi-perusahaan
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Untuk Windows:

```bash
copy .env.example .env
```

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`.

Contoh konfigurasi MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=absensi_perusahaan
DB_USERNAME=root
DB_PASSWORD=
```

### 8. Jalankan Migration

```bash
php artisan migrate --seed
```

> Jalankan perintah seeder hanya jika repository menyediakan seeder untuk data demo.

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui browser:

**http://127.0.0.1:8000**

Untuk pengembangan frontend:

```bash
npm run dev
```

---

## 📂 Project Structure

Struktur direktori utama Laravel:

```text
absensi-perusahaan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

*Struktur di atas merupakan gambaran umum struktur Laravel dan dapat disesuaikan dengan implementasi repository.*

## 🔐 Security & Data Protection

PresensiPro dirancang dengan memperhatikan aspek keamanan aplikasi.

Beberapa aspek keamanan yang perlu diterapkan dan dikonfigurasi:

- Role-Based Access Control.
- Validasi input pada sisi server.
- Proteksi CSRF.
- Password hashing.
- Validasi file upload.
- Pembatasan akses file sensitif.
- Security Audit Logs.
- Backup dan restore dengan validasi arsip.
- Pengamanan konfigurasi environment.
- Pembatasan akses berdasarkan role dan kepemilikan data.

**Penting:** Jangan pernah mengunggah file `.env`, kredensial database, application key, atau backup database produksi ke repository publik.

## 🗺️ Application Roadmap

Pengembangan PresensiPro dapat diarahkan pada beberapa peningkatan berikut:

- [ ] Penguatan validasi anti GPS spoofing.
- [ ] Face Recognition untuk verifikasi identitas.
- [ ] Liveness Detection untuk mengurangi penggunaan foto palsu.
- [ ] Notifikasi WhatsApp dan Email.
- [ ] Dashboard analitik HR yang lebih komprehensif.
- [ ] Integrasi perangkat fingerprint.
- [ ] Employee Performance Monitoring.
- [ ] REST API untuk integrasi sistem eksternal.
- [ ] PWA untuk pengalaman penggunaan mobile.

## 📄 License

Hak cipta dan ketentuan penggunaan PresensiPro mengikuti lisensi yang ditetapkan oleh pemilik repository.

Jika repository bersifat proprietary, seluruh hak penggunaan, distribusi, modifikasi, dan komersialisasi mengikuti izin tertulis dari pemilik aplikasi.

## 👨‍💻 Developer

**PresensiPro – Employee Attendance & Management System**

Built with ❤️ using Laravel 13 and PHP 8.3.

---

<p align="center">
  <strong>PresensiPro</strong>
  <br>
  Smart Attendance. Better Workforce Management.
</p>
