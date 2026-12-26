# PresensiPro - Sistem Absensi & Manajemen Kehadiran Karyawan Perusahaan

Aplikasi web presensi & manajemen kehadiran karyawan perusahaan modern yang dibangun menggunakan **Laravel 13** dan **PHP 8.3**, dengan fitur enterprise lengkap (*Full Feature*).

---

## 🚀 Fitur Unggulan Sistem (Full Feature)

### 1. 👥 Multi-Role & Hak Akses Pengguna
* **Super Admin**: Akses penuh ke seluruh fitur, konfigurasi perusahaan, master data, dan audit logs.
* **Admin HR**: Manajemen data karyawan, kantor cabang, jadwal shift, departemen, dan rekapitulasi laporan.
* **Manager**: Monitoring presensi tim, approval pengajuan cuti, izin, sakit, dan lembur karyawan.
* **Karyawan**: Portal presensi mandiri (Self-Service), absen masuk & pulang dengan kamera selfie & GPS radar, riwayat presensi, pengajuan cuti & lembur.

### 2. 📸 Presensi Live Kamera Selfie (Webcam Capture)
* Pengambilan foto potret wajah otomatis saat absen masuk dan pulang menggunakan browser Camera API.
* Watermark otomatis (nama sistem dan tanggal/jam WIB) pada foto selfie.
* Pencegahan kecurangan (titip absen). Foto selfie tersimpan aman di storage dan dapat ditinjau langsung oleh Admin/Manager.

### 3. 📍 Geofencing GPS & Peta Interaktif (Leaflet.js)
* Validasi radius kantor berbasis koordinat GPS (Latitude & Longitude) menggunakan formula matematika **Haversine**.
* Peta interaktif OpenStreetMap yang menampilkan pin kantor, lingkaran radius aman (contoh: 150 meter), dan posisi real-time GPS karyawan.
* Deteksi jarak otomatis dalam satuan meter beserta status badge (*"Di Dalam Radius Kantor"* vs *"Di Luar Radius Kantor"*).
* Opsi kebijakan *Strict GPS* atau *Fleksibel* di pengaturan sistem.
* Dukungan mode **Work From Home (WFH)** dan **Dinas Luar**.

### 4. ⏰ Manajemen Jadwal Shift & Deteksi Otomatis Keterlambatan
* Konfigurasi jadwal shift kerja (Jam Mulai, Jam Pulang, Toleransi Menit Keterlambatan, Shift Malam/Siang).
* Perhitungan otomatis status keterlambatan (*Late*) dan durasi menit terlambat.
* Deteksi otomatis pulang cepat (*Early Leave*) dan kalkulasi durasi jam kerja efektif.

### 5. 🏖️ Manajemen Cuti, Izin & Sakit (Workflow Approval)
* Kategori pengajuan: Cuti Tahunan, Sakit, Izin Mendesak, WFH, dan Tugas Dinas Luar.
* Validasi kuota sisa cuti tahunan karyawan secara real-time.
* Upload lampiran dokumen atau surat keterangan dokter (PDF / JPG / PNG).
* Persetujuan / Penolakan 1-klik oleh Manager/HR dengan catatan persetujuan.
* Otomatis sinkronisasi dengan catatan presensi harian jika cuti/izin telah disetujui.

### 6. ⏱️ Manajemen Pengajuan Lembur (Overtime)
* Pengajuan lembur kerja karyawan dengan jam mulai, jam selesai, durasi jam, dan rincian tugas.
* Alur verifikasi dan persetujuan oleh atasan.

### 7. 📊 Rekapitulasi & Laporan Eksekutif
* Filter laporan berdasarkan rentang tanggal, departemen, kantor cabang, dan karyawan.
* Rekap kehadiran: Tepat Waktu, Terlambat, WFH, Sakit, Cuti, Izin, Alpa, Total Menit Telat, Total Jam Kerja, dan Persentase Kehadiran.
* **Ekspor ke Excel (CSV)** dengan encoding UTF-8 BOM yang rapi saat dibuka di Microsoft Excel.
* **Cetak Lembar Laporan (Print / PDF Ready)** format resmi lengkap dengan kolom tanda tangan HR, Manager, dan Direktur.

### 8. 🏢 Master Data & Pengaturan Perusahaan
* Master Departemen / Divisi.
* Master Kantor Cabang & Geofencing (dengan penentu titik GPS di peta interaktif).
* Master Jadwal Shift Kerja.
* Master Hari Libur Nasional & Cuti Bersama.
* Konfigurasi Profil Perusahaan & Kebijakan Absensi.
* **Security Audit Logs** (Merekam jejak login, presensi, persetujuan cuti, perubahan data beserta timestamp dan alamat IP).

### 9. 💾 Backup & Restore Lengkap (Siap Update Aplikasi)
* **1-Klik Backup (.zip)**: Mengarsipkan seluruh tabel database (`database.json` + `raw_database.sqlite` + `manifest.json`) beserta seluruh file media (`storage/app/public/` seperti foto selfie, avatar, dan lampiran surat dokter).
* **Upload & Restore (.zip)**: Tinggal unggah file `.zip` backup sebelumnya untuk memulihkan data dan file media, kompatibel lintas versi & lintas database (SQLite/MySQL), lengkap dengan **auto pre-restore safety backup**.

---

## 🔑 Akun Demo Cepat (1-Click Login)

Pada halaman login terdapat tombol cepat 1-klik untuk mencoba seluruh role:

| Role | Email | Password |
|---|---|---|
| **Super Admin** | `admin@nusantara.com` | `password123` |
| **Admin HR** | `hr@nusantara.com` | `password123` |
| **Manager IT** | `manager.it@nusantara.com` | `password123` |
| **Karyawan Staff** | `ahmad@nusantara.com` | `password123` |

---

## 🛠️ Cara Menjalankan Aplikasi

Jalankan perintah berikut di terminal:

```bash
cd "D:\absensi-perusahaan"
php artisan serve
```

Aplikasi akan berjalan dan dapat diakses di browser:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**
