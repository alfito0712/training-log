# RUNLOG --- Training Log for Runner

RUNLOG adalah aplikasi web untuk membantu pelari mencatat, mengelola,
dan mengevaluasi aktivitas latihan lari. Aplikasi ini menyediakan
pencatatan riwayat latihan, pengaturan jadwal, latihan kekuatan, serta
ringkasan dan insight perkembangan latihan.

## Fitur Utama

-   **Dashboard** --- menampilkan ringkasan aktivitas latihan.
-   **Running Schedule** --- mengelola jadwal latihan lari, termasuk
    jenis latihan dan target jarak/durasi.
-   **Training History** --- mencatat dan melihat riwayat latihan,
    seperti tanggal, jarak, durasi, pace, jumlah langkah, dan kalori.
-   **Training Insight** --- menyajikan ringkasan atau insight
    berdasarkan data latihan.
-   **Weight Training** --- mencatat sesi latihan kekuatan beserta
    daftar gerakan, set, repetisi, dan beban.
-   **Profile** --- menampilkan dan mengelola informasi profil serta
    target latihan mingguan.

## Teknologi

-   **Backend:** Laravel (PHP)
-   **Database:** MySQL
-   **Frontend:** Blade, HTML, CSS, dan JavaScript
-   **Build tools:** Vite dan npm

> Versi dependensi mengikuti konfigurasi yang tersedia pada repository
> (`composer.json` dan `package.json`).

## Persyaratan

Pastikan perangkat sudah memiliki:

-   PHP dan Composer
-   MySQL
-   Node.js dan npm
-   Git

Ekstensi PHP yang dibutuhkan mengikuti persyaratan Laravel dan paket
yang digunakan oleh proyek.

## Instalasi dan Menjalankan Aplikasi

### 1. Clone repository

``` bash
git clone https://github.com/alfito0712/training-log.git
cd training-log
```

### 2. Install dependensi PHP

``` bash
composer install
```

### 3. Buat file konfigurasi lingkungan

Salin `.env.example` menjadi `.env`.

Windows PowerShell:

``` powershell
Copy-Item .env.example .env
```

macOS/Linux:

``` bash
cp .env.example .env
```

### 4. Atur koneksi database

Buat database MySQL, misalnya dengan nama `training_log`, lalu sesuaikan
konfigurasi berikut pada file `.env`:

``` env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=training_log
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL di
komputer masing-masing.

### 5. Buat application key

``` bash
php artisan key:generate
```

### 6. Jalankan migrasi database

``` bash
php artisan migrate
```

### 7. Install dependensi frontend

``` bash
npm install
```

### 8. Build aset frontend

``` bash
npm run build
```

### 9. Jalankan server Laravel

``` bash
php artisan serve
```

Buka alamat berikut di browser:

``` text
http://127.0.0.1:8000
```

Untuk menjalankan server agar dapat diakses dari perangkat lain dalam
jaringan lokal:

``` bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Struktur Data

Secara umum, aplikasi mengelola data berikut:

-   **Users** --- akun pengguna dan target jarak latihan mingguan.
-   **Trainings** --- catatan aktivitas lari.
-   **Schedules** --- jadwal dan target latihan.
-   **Weight Trainings** --- sesi latihan kekuatan.
-   **Weight Training Exercises** --- detail gerakan pada setiap sesi
    latihan kekuatan.

## API

Repository ini juga memiliki endpoint REST API yang digunakan untuk
mendukung integrasi aplikasi Android. Endpoint API yang tersedia
mencakup autentikasi, jadwal lari, riwayat latihan, dan latihan
kekuatan. Endpoint yang memerlukan autentikasi menggunakan token Laravel
Sanctum.

## Catatan Pengembangan

-   Jangan mengunggah file `.env` atau kredensial database ke
    repository.
-   Gunakan `.env.example` sebagai acuan konfigurasi lokal.
-   Setelah mengubah dependensi PHP, jalankan `composer install` atau
    `composer update` sesuai kebutuhan.
-   Setelah mengubah dependensi frontend, jalankan `npm install` dan
    build ulang aset.
-   Untuk pengembangan lokal, pastikan layanan MySQL aktif sebelum
    menjalankan migrasi atau aplikasi.

## Lisensi

Lisensi proyek belum ditentukan. Silakan tambahkan file `LICENSE`
apabila proyek akan didistribusikan dengan lisensi tertentu.
