# SIM-RAGA — Sistem Informasi Manajemen dan Reservasi Gelanggang Olahraga
**Dinas Pariwisata, Pemuda dan Olahraga (DISPARPORA) Kabupaten Karawang**

Portal reservasi dan manajemen Gelanggang Olahraga (GOR) berbasis **Laravel 13**, **Tailwind CSS v4**, **Alpine.js**, **FullCalendar.js**, **Chart.js**, **DomPDF**, dan **Laravel Excel**.

---

## Fitur Utama

1. **Multi-GOR & Multi-Unit Lapangan Dinamis**
   - 3 GOR terdaftar: **GOR Panatayudha Karawang**, **GOR Adiarsa Karawang**, dan **GOR Singaperbangsa Karawang**.
   - 5 Cabang Olahraga di tiap GOR (Badminton, Futsal, Basket, Sepak Bola, Voli) dengan jumlah unit lapangan dinamis.
2. **Sistem Multi-Role & Isolasi Akses**
   - **Super Admin**: Manajemen penuh seluruh GOR, pengguna, petugas, kategori, tarif, laporan, pengaturan, dan log aktivitas.
   - **Admin GOR**: Manajemen terbatas pada GOR yang ditugaskan (lapangan, jam operasional, verifikasi pembayaran, pembatalan, laporan GOR).
   - **Petugas**: Jadwal harian, pencarian kode booking/nama pelanggan, verifikasi kedatangan & check-in.
   - **Pelanggan**: Registrasi, booking online, pembayaran, riwayat, unduh invoice/tiket PDF, pengajuan pembatalan & refund.
3. **Booking Engine Anti Double-Booking**
   - 8 langkah booking interaktif (GOR → Olahraga → Lapangan → Tanggal → Slot Real-Time → Data → Ringkasan → Konfirmasi).
   - Menggunakan `DB::transaction()` + pessimistic locking (`lockForUpdate()`).
   - Batas waktu pembayaran otomatis & pelepasan slot kedaluwarsa (`php artisan bookings:expire-unpaid`).
   - Pemblokiran otomatis saat jadwal **Maintenance** atau di luar **Jam Operasional**.
4. **Pembayaran & Laporan**
   - Transfer Bank (upload bukti), QRIS, Pembayaran di Lokasi, dan opsi integrasi **Midtrans Snap + Webhook Signature Verification**.
   - Export Invoice PDF, E-Tiket PDF, Laporan PDF, dan Laporan Excel (`.xlsx`).

---

## Instalasi & Konfigurasi Lokal

### 1. Prasyarat
- PHP 8.3+
- Composer 2.x
- Node.js 20+ & NPM
- MySQL 8.0+ / MariaDB 10.6+ (atau SQLite untuk pengujian cepat)

### 2. Langkah Instalasi
```bash
# 1. Install dependencies
composer install
npm install

# 2. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 3. Konfigurasi Database MySQL di .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=sim_raga
# DB_USERNAME=root
# DB_PASSWORD=

# 4. Migrasi & Seeding Data Awal
php artisan migrate --seed
php artisan storage:link

# 5. Build aset frontend
npm run build
```

### 3. Menjalankan Aplikasi & Scheduler
```bash
php artisan serve
# Untuk menjalankan scheduler kedaluwarsa booking otomatis:
php artisan schedule:work
```

### 4. Pengujian Otomatis
```bash
php artisan test
```

---

## Akun Demo (Hasil Seeder)
Seluruh akun demo menggunakan password: `password`

| Role | Email | Akses |
| :--- | :--- | :--- |
| Super Admin | `superadmin@disparpora-karawang.go.id` | Seluruh sistem & 3 GOR |
| Admin GOR 1 | `admingor1@disparpora-karawang.go.id` | GOR Panatayudha Karawang |
| Admin GOR 2 | `admingor2@disparpora-karawang.go.id` | GOR Adiarsa Karawang |
| Admin GOR 3 | `admingor3@disparpora-karawang.go.id` | GOR Singaperbangsa Karawang |
| Petugas 1 | `petugas1@disparpora-karawang.go.id` | Check-In GOR Panatayudha |
| Pelanggan | `pelanggan@example.com` | Portal Pelanggan |
