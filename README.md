# SIPAR — Full-Stack Laravel 11 + Blade + MySQL
Pondok Pesantren Abu Dzarrin Al Ridlwan (Kendal, Dander, Bojonegoro)

Folder `/laravel/` berisi aplikasi **Laravel 11** lengkap (**Backend + Frontend Blade Views**) dengan tampilan bergaya super-app Islami **PUSAKA (emerald & emas)**, logo resmi pondok, **Alpine.js**, **Chart.js**, **Lucide Icons**, dan **Tailwind CSS**.

> **Catatan Lingkungan:** Pratinjau langsung di AI Studio berjalan pada container **Node.js / Vite** sehingga tidak dapat mengeksekusi PHP/Composer/Artisan secara langsung. Seluruh kode Blade, Controller, Model, Seeder, Middleware, dan Routing Laravel sudah disiapkan siap pakai di folder `/laravel/` untuk dijalankan di komputer/server Laravel Anda.

## Isi Paket Lengkap (Tanpa Modul Pembayaran)
1. **Frontend Blade Views (`resources/views/`)**:
   - `layouts/guest.blade.php` & `layouts/app.blade.php` (Sidebar emerald desktop, Bottom Navigation mobile dengan tombol Scan tengah, Toast, dan Modal Konfirmasi kustom pengganti `confirm()`)
   - `components/brand-mark.blade.php` (Logo resmi dari `public/images/logo-pondok.png`) & `components/badge-status.blade.php`
   - `auth/login.blade.php` (Tampilan mobile **satu layar tanpa scroll**, desktop split layout, akses cepat demo khusus mode `local`)
   - `dashboard/index.blade.php` (Hero & grid shortcut mobile ala Pusaka + 4 grafik Chart.js)
   - `absensi/index.blade.php` (Scan Barcode/QR, Input Manual, Tutup Sesi) & `absensi/cards.blade.php` (Cetak Kartu CR80)
   - `santri/index.blade.php` (Filter, pencarian, tambah, pindah Alumni, hapus, Export CSV)
   - `perizinan/index.blade.php` (Sinkron otomatis ke tabel `absensi`)
   - `perpulangan/index.blade.php` (Wajib centang sowan, unggah bukti foto, deteksi terlambat)
   - `pelanggaran/index.blade.php` (12 master item + progres eskalasi 25/50/75/100)
   - `tabungan/index.blade.php` (Setor/Tarik anti-minus dengan transaksi DB & `lockForUpdate`)
   - `laporan/index.blade.php` (Rekap bulanan siap cetak, tanpa kolom Pembayaran)
   - `kalender/index.blade.php` (Edit khusus `pengurus_putra_1`)
   - `pengasuh/index.blade.php` (Ringkasan Putra & Putri + modal keputusan)
   - `walisantri/index.blade.php` (Pemantauan 1 anak + log akses otomatis)
2. **Backend Laravel (`app/` & `routes/`)**:
   - 12 Eloquent Models (`User`, `Santri`, `Kegiatan`, `Absensi`, `Perizinan`, `Perpulangan`, `PelanggaranMaster`, `Pelanggaran`, `TabunganTx`, `KalenderKegiatan`, `KeputusanPengasuh`, `WalisantriAccessLog`)
   - Web Controllers (`AuthController`, `DashboardController`, `AbsensiController`, `SantriController`, `OperasionalWebController`)
   - Middleware isolasi peran & gender (`EnsureWebRole` untuk web, `EnsureGenderScope` untuk API Sanctum)
   - Rute lengkap di `routes/web.php` (Blade) dan `routes/api.php` (REST API)
3. **Database & Aset**:
   - `database/migrations/2026_12_25_000001_create_sipar_tables.php`
   - `database/seeders/DatabaseSeeder.php` (5 peran akun, 9 kegiatan, 12 master pelanggaran, data contoh Putra/Putri)
   - `public/images/logo-pondok.png` (Logo resmi Pondok Pesantren Abu Dzarrin Al Ridlwan)
   - `resources/css/app.css` & `resources/js/app.js`

## Cara Menjalankan Secara Lokal
```bash
composer create-project laravel/laravel sipar-laravel
cd sipar-laravel

# Salin seluruh isi folder laravel/ ke dalam root proyek sipar-laravel/
# Pastikan APP_ENV=local untuk melihat tombol akses cepat demo di halaman Login

# Konfigurasi database MySQL pada file .env:
# DB_CONNECTION=mysql
# DB_DATABASE=sipar_abudzarrin
# DB_USERNAME=root
# DB_PASSWORD=
# SEED_DEFAULT_PASSWORD=ganti_dengan_sandi_aman

php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000/login` di browser.

## Akun Demo (Hasil Seeder)
Gunakan kata sandi dari variabel `.env` `SEED_DEFAULT_PASSWORD` (bawaan contoh lokal: `sipar12345` — **wajib diganti sebelum produksi**):
- `putra1` — Pengurus Putra 1 (akses edit Kalender)
- `putra2` — Pengurus Putra 2
- `putri1` — Pengurus Putri 1
- `pengasuh` — Pengasuh Pondok (Putra & Putri + Keputusan)
- `wali.siti` — Walisantri (Siti Nurhayati)

## Perlindungan Keamanan yang Diterapkan
- Autentikasi sesi Laravel dengan regenerasi sesi saat login & invalidasi saat logout, kata sandi di-hash dengan bcrypt.
- Seluruh form Blade dilindungi token `@csrf`, output di-escape otomatis via `{{ ... }}` untuk mencegah injeksi script, dan validasi file upload membatasi tipe gambar (`jpg,jpeg,png,webp`).
- Isolasi data Putra/Putri/Walisantri dan hak edit kalender ditegakkan di sisi server via middleware `EnsureWebRole` dan Eloquent `Santri::forUser($user)`.
- Transaksi tabungan menggunakan `DB::transaction` + `lockForUpdate()` untuk mencegah saldo minus akibat permintaan bersamaan.
