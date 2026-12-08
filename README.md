# TemuBarang

**TemuBarang** adalah aplikasi web informasi barang hilang dan barang temuan. Aplikasi ini dikembangkan untuk membantu pengelolaan informasi barang sehingga data barang dapat dicatat dan dikelola melalui satu sistem.

## Teknologi yang Digunakan

- PHP
- CodeIgniter 4
- MySQL
- HTML
- CSS
- Bootstrap 5
- XAMPP

## Fitur Aplikasi

- Autentikasi administrator.
- Pengelolaan data barang.
- Pencatatan informasi barang.
- Tampilan antarmuka berbasis web.

## Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP sesuai persyaratan CodeIgniter 4.
- Composer.
- MySQL atau MariaDB.
- Web server Apache.
- Browser.

## Cara Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/RemixSheep/TemuBarang.git
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd TemuBarang
   ```

3. Instal dependensi:

   ```bash
   composer install
   ```

4. Salin file konfigurasi `env` menjadi `.env`, kemudian sesuaikan konfigurasi database.

5. Buat database dengan nama:

   ```text
   temubarang
   ```

6. Import file database SQL yang tersedia di repository melalui phpMyAdmin.

7. Jalankan aplikasi:

   ```bash
   php spark serve
   ```

8. Buka aplikasi melalui browser:

   ```text
   http://localhost:8080
   ```

## Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`:

```ini
database.default.hostname = localhost
database.default.database = temubarang
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan username, password, dan port apabila konfigurasi MySQL pada perangkat berbeda.

## Pengembang

**RemixSheep**

Repository: https://github.com/RemixSheep/TemuBarang

---

Proyek ini dikembangkan sebagai bagian dari tugas Ujian Akhir Semester (UAS).
