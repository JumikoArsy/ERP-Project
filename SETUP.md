# 🚀 Panduan Setup Sistem ERP

Dokumen ini berisi langkah-langkah lengkap untuk menginstall dan menjalankan Sistem ERP di lingkungan lokal Anda.

## 📋 Persyaratan Sistem

Sebelum memulai, pastikan komputer Anda memiliki:

- **Windows 7 atau lebih tinggi** (atau Linux/macOS)
- **XAMPP** (PHP 8.0+, MySQL)
- **Composer** (dependency manager untuk PHP)
- **Text Editor** atau IDE (VS Code, PHPStorm, dll)
- **Browser Modern** (Chrome, Firefox, Edge)

## 🔧 Instalasi Awal

### Langkah 1: Instal XAMPP

1. Download XAMPP dari [xampp.org](https://www.apachefriends.org/)
2. Pilih versi dengan PHP 8.0 atau lebih tinggi
3. Jalankan installer dan ikuti langkah-langkahnya
4. Default instalasi di `C:\xampp`

### Langkah 2: Instal Composer

1. Download Composer dari [getcomposer.org](https://getcomposer.org/download/)
2. Pilih "Installer" untuk Windows
3. Jalankan installer dan ikuti langkah-langkahnya
4. Composer akan otomatis terinstall di PATH sistem

### Langkah 3: Verifikasi Instalasi

Buka Command Prompt/PowerShell dan jalankan:

```bash
php --version
composer --version
```

Jika kedua perintah menampilkan versi, instalasi berhasil.

## 📥 Setup Proyek

### Langkah 1: Jalankan XAMPP

1. Buka **XAMPP Control Panel**
2. Klik **"Start"** pada **Apache**
3. Klik **"Start"** pada **MySQL**
4. Tunggu hingga status menjadi "Running"

### Langkah 2: Navigasi ke Direktori Proyek

```bash
cd c:\xampp\htdocs\ERP
```

### Langkah 3: Instal Dependencies

```bash
composer install
```

Proses ini akan mengunduh dan menginstall semua dependencies Laravel.

### Langkah 4: Konfigurasi Environment

File `.env` sudah disiapkan. Verifikasi konfigurasi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=erp_system
DB_USERNAME=root
DB_PASSWORD=
```

Jika menggunakan password MySQL, ubah `DB_PASSWORD` sesuai kebutuhan.

### Langkah 5: Buat Database

**Opsi 1: Menggunakan phpMyAdmin**

1. Buka browser dan akses `http://localhost/phpmyadmin`
2. Login dengan username: `root` (password kosong atau sesuai konfigurasi)
3. Klik **"New"** untuk membuat database baru
4. Masukkan nama: `erp_system`
5. Klik **"Create"**

**Opsi 2: Menggunakan Command Line**

```bash
cd c:\xampp\htdocs\ERP
php artisan tinker
```

Ketik di console:

```php
DB::statement('CREATE DATABASE IF NOT EXISTS erp_system');
exit
```

### Langkah 6: Jalankan Migration

```bash
cd c:\xampp\htdocs\ERP
php artisan migrate
```

Perintah ini akan membuat semua tabel di database.

### Langkah 7: Jalankan Seeder (Opsional)

Untuk mengisi data demo:

```bash
php artisan db:seed
```

Data yang dimasukkan:
- 2 user (admin dan staff)
- 5 departemen
- 8 karyawan

## 🎯 Menjalankan Aplikasi

### Opsi 1: Menggunakan PHP Artisan Server

```bash
cd c:\xampp\htdocs\ERP
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

### Opsi 2: Menggunakan Apache (via XAMPP)

Aplikasi dapat diakses di `http://localhost/ERP`

## 🔐 Login

Gunakan akun demo berikut:

### Admin Account
- Email: `admin@erp.test`
- Password: `password`

### Staff Account
- Email: `staff@erp.test`
- Password: `password`

## ✅ Verifikasi Instalasi

Setelah login berhasil, Anda harus melihat:

1. ✓ Halaman Dashboard dengan statistik
2. ✓ Menu Departemen di sidebar
3. ✓ Menu Karyawan di sidebar
4. ✓ Data demo terlihat (jika seed berhasil)

## 🛠️ Troubleshooting

### Error: "Database connection refused"

**Penyebab**: MySQL tidak berjalan

**Solusi**:
1. Buka XAMPP Control Panel
2. Pastikan MySQL sudah "Start"
3. Tunggu hingga status menjadi "Running"

### Error: "Class not found"

**Penyebab**: Dependencies belum diinstall

**Solusi**:
```bash
composer install
composer dump-autoload
```

### Error: "No application encryption key"

**Penyebab**: APP_KEY belum di-generate

**Solusi**:
```bash
php artisan key:generate
```

### Error: "Table 'erp_system' doesn't exist"

**Penyebab**: Database belum di-create atau migration belum berjalan

**Solusi**:
1. Pastikan database `erp_system` ada di MySQL
2. Jalankan: `php artisan migrate`

### Error: "SQLSTATE[42S02]"

**Penyebab**: Tabel belum dibuat

**Solusi**:
```bash
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### Port 8000 sudah digunakan

**Penyebab**: Port 8000 sedang digunakan aplikasi lain

**Solusi**:
```bash
php artisan serve --port=8001
```

Akses di `http://localhost:8001`

## 📝 Perintah Artisan Berguna

```bash
# Tampilkan semua routes
php artisan route:list

# Buat user baru via Tinker
php artisan tinker

# Clear cache
php artisan cache:clear

# Regenerate autoload
composer dump-autoload

# Jalankan specific migration
php artisan migrate --path=/database/migrations/2014_10_12_000000_create_users_table.php

# Reset semua migrations
php artisan migrate:reset

# Refresh migrations dan seed
php artisan migrate:refresh --seed
```

## 🔄 Reset Database (Jika Diperlukan)

Jika ada masalah dengan database, Anda dapat me-reset semuanya:

```bash
cd c:\xampp\htdocs\ERP

# Reset dan re-migrate
php artisan migrate:refresh --seed

# atau manual reset
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

## 📚 Struktur File Penting

```
ERP/
├── .env                          # Konfigurasi environment
├── app/
│   ├── Models/                   # Database models
│   └── Http/
│       ├── Controllers/          # Business logic
│       └── Middleware/           # Middleware
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Data seed
├── routes/
│   └── web.php                   # Route definitions
├── resources/
│   └── views/                    # Blade templates
└── public/
    ├── css/                      # Stylesheet
    ├── js/                       # JavaScript
    └── index.php                 # Entry point
```

## 🔒 Tips Keamanan

1. **Ubah APP_KEY** di `.env`
   ```bash
   php artisan key:generate
   ```

2. **Ubah default password** di seeder sebelum production

3. **Jangan commit `.env` ke git** (sudah ada di `.gitignore`)

4. **Gunakan HTTPS di production**

5. **Selalu update dependencies**
   ```bash
   composer update
   ```

## 📞 Butuh Bantuan?

Jika mengalami masalah:

1. Baca pesan error dengan seksama
2. Cek file `.env` configuration
3. Cek status MySQL di XAMPP Control Panel
4. Lihat Laravel documentation di [laravel.com](https://laravel.com)
5. Bersihkan cache: `php artisan cache:clear`

## ✨ Selamat!

Jika semua langkah berhasil, Sistem ERP sudah siap digunakan. Selamat menggunakan aplikasi!

---

**Version**: 1.0  
**Last Updated**: Februari 2026
