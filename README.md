<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🚀 Fitur Utama

-   Autentikasi User (Login/Register) menggunakan Laravel Sanctum/JWT.
-   CRUD Data User (Create, Read, Update, Delete).

## 🛠️ Teknologi yang Digunakan

-   **Framework:** Laravel 12
-   **Bahasa:** PHP 8.4
-   **Database:** MySQL
-   **Authentication:** Laravel Sanctum
-   **Tools:** Postman

## ⚙️ Prasyarat (Prerequisites)

Sebelum memulai, pastikan Anda telah menginstal:

-   [Composer](https://getcomposer.org/)
-   [PHP](https://www.php.net/) (sesuai versi laravel)
-   Database Server (Laragon/MySQL/PostgreSQL)

## 💻 Cara Instalasi (Installation)

Ikuti langkah-langkah di bawah ini untuk menjalankan projek di lokal:

1.  **Clone repositori ini**

    ```bash
    git clone [https://github.com/username-anda/nama-repo.git](https://github.com/username-anda/nama-repo.git)
    cd nama-repo
    ```

2.  **Install dependensi PHP**

    ```bash
    composer install
    ```

3.  **Setup Environment Variable**
    Duplikat file `.env.example` menjadi `.env`:

    ```bash
    cp .env.example .env
    ```

    _Atau jika di Windows (CMD):_ `copy .env.example .env`

4.  **Konfigurasi Database**
    Buka file `.env` dan sesuaikan koneksi database Anda:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_anda
    DB_USERNAME=root
    DB_PASSWORD=
    ```

    _Pastikan Anda sudah membuat database kosong dengan nama tersebut di phpMyAdmin/SQL Client._

5.  **Generate Application Key**

    ```bash
    php artisan key:generate
    ```

6.  **Jalankan Migrasi dan Seeder (Opsional)**
    Untuk membuat tabel dan mengisi data dummy:

    ```bash
    php artisan migrate --seed
    ```

7.  **Link Storage (Jika ada fitur upload file)**

    ```bash
    php artisan storage:link
    ```

8.  **Jalankan Server**
    ```bash
    php artisan serve
    ```

Projek sekarang berjalan di `http://localhost:8000`.

## 📖 Dokumentasi API

Anda dapat mengimpor file koleksi Postman yang tersedia di folder `/docs` atau klik link di bawah ini:
[Link ke Dokumentasi Postman](https://postman.co/workspace/Mini-Project-IDSM~139777db-2974-4b3e-b132-89af64ab8a2c/collection/31552254-e2c53041-1f09-4ea3-9d81-12f4d23a15cc?action=share&creator=31552254)
