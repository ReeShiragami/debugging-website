# Menjalankan scan kartu

## Pasang perubahan
1. Salin isi zip ke folder utama proyek (timpa file lama).
2. Jalankan:

       composer install
       npm install
       npm run build
       php artisan migrate
       php artisan serve

Proyek yang baru dipasang: sebelum `migrate`, salin `.env.example` ke `.env`,
jalankan `php artisan key:generate`, lalu `php artisan migrate --seed`.

## Laptop dengan webcam
Buka http://localhost:8000, masuk sebagai pengurus, buka Absensi,
tekan "Nyalakan kamera", izinkan akses kamera.

## HP
HP butuh alamat HTTPS. Untuk uji coba bisa memakai tunnel, misalnya:

    cloudflared tunnel --url http://localhost:8000

Sebelum membuka tunnel, atur di `.env`:

    TRUSTED_PROXIES=*
    APP_DEBUG=false
    DEMO_LOGIN=false

Ganti juga password akun bawaan: isi `SEED_DEFAULT_PASSWORD` lalu jalankan
`php artisan db:seed`. Perintah ini juga menulis ulang data contoh,
jadi lakukan hanya sebelum ada data asli.

## Di server
`APP_ENV=production`, `APP_DEBUG=false`, `DEMO_LOGIN=false`,
isi `SEED_DEFAULT_PASSWORD`, dan pakai HTTPS.

## Login demo
Tombol akses cepat sekarang hanya muncul bila `APP_ENV=local` dan `DEMO_LOGIN=true`.
