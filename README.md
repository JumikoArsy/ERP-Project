# Sistem ERP - Aplikasi Administrasi Internal

Sistem ERP adalah aplikasi web administrasi internal yang dirancang untuk membantu pengelolaan data karyawan dan departemen secara terkomputerisasi. Aplikasi ini dibangun menggunakan framework Laravel dan dirancang untuk digunakan oleh pihak internal perusahaan seperti administrator dan staf.

## 📋 Fitur Utama

### 1. **Halaman Login (Autentikasi)**
- Sistem verifikasi identitas pengguna
- Pemisahan role (Admin dan Staff)
- Keamanan password dengan hashing
- Session management
- Opsi registrasi akun baru

### 2. **Dashboard**
- Ringkasan informasi penting:
  - Total departemen aktif
  - Total karyawan aktif
  - Total pengguna sistem
  - Role pengguna
- Menampilkan karyawan yang terbaru ditambahkan
- Informasi pengguna yang sedang login

### 3. **Manajemen Departemen**
- **Fitur CRUD (Create, Read, Update, Delete)**
  - Tambah departemen baru
  - Lihat detail departemen
  - Edit informasi departemen
  - Hapus departemen
- Field yang tersedia:
  - Nama departemen
  - Deskripsi
  - Lokasi
  - Status (Aktif/Nonaktif)
- Menampilkan jumlah karyawan per departemen

### 4. **Manajemen Karyawan**
- **Fitur CRUD (Create, Read, Update, Delete)**
  - Tambah karyawan baru
  - Lihat detail profil karyawan
  - Edit informasi karyawan
  - Hapus karyawan
- Field yang tersedia:
  - Nama lengkap
  - Email
  - Nomor telepon
  - Posisi/Jabatan
  - Departemen (dropdown dari database)
  - Tanggal masuk
  - Gaji
  - Alamat
  - Status (Aktif/Nonaktif)
- Menampilkan durasi bekerja otomatis

### 5. **Sistem Keamanan**
- Autentikasi berbasis session
- Proteksi CSRF token
- Enkripsi password
- Middleware untuk authentikasi
- Middleware untuk kontrol akses berdasarkan role

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 9.x
- **Frontend**: Bootstrap 5.1, HTML5, CSS3, JavaScript
- **Database**: MySQL
- **PHP**: 8.0+
- **Tools**: Composer, Artisan CLI

## 📁 Struktur Direktori

```
ERP/
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Department.php
│   │   └── Employee.php
│   └── Http/
│       ├── Controllers/
│       │   ├── AuthController.php
│       │   ├── DashboardController.php
│       │   ├── DepartmentController.php
│       │   └── EmployeeController.php
│       └── Middleware/
│           └── CheckRole.php
├── database/
│   └── migrations/
├── resources/
│   └── views/
│       ├── auth/
│       ├── dashboard/
│       ├── departments/
│       ├── employees/
│       └── layouts/
├── routes/
│   └── web.php
└── .env
```

## ⚡ Quick Start

### Prasyarat
- PHP 8.0+
- Composer
- MySQL Server
- XAMPP

### Instalasi

1. **Jalankan MySQL & Apache**
   - Buka XAMPP Control Panel
   - Klik "Start" pada MySQL dan Apache

2. **Migrate Database**
   ```bash
   cd c:\xampp\htdocs\ERP
   php artisan migrate
   ```

3. **Buat Demo User** (Optional)
   ```bash
   php artisan tinker
   ```
   ```php
   App\Models\User::create([
       'name' => 'Admin User',
       'email' => 'admin@erp.test',
       'password' => Hash::make('password'),
       'role' => 'admin',
       'is_active' => true
   ]);
   ```

4. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Akses: `http://localhost:8000` atau `http://localhost/ERP`

## 🔐 Login Default

- **Email**: admin@erp.test
- **Password**: password

## 📊 Database Schema

### Users Table
| Field | Type | Constraints |
|-------|------|------------|
| id | INT | PK, Auto Increment |
| name | VARCHAR(255) | - |
| email | VARCHAR(255) | UNIQUE |
| password | VARCHAR(255) | - |
| role | ENUM(admin, staff) | DEFAULT: staff |
| is_active | BOOLEAN | DEFAULT: true |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

### Departments Table
| Field | Type | Constraints |
|-------|------|------------|
| id | INT | PK, Auto Increment |
| name | VARCHAR(255) | UNIQUE |
| description | TEXT | Nullable |
| location | VARCHAR(255) | Nullable |
| is_active | BOOLEAN | DEFAULT: true |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

### Employees Table
| Field | Type | Constraints |
|-------|------|------------|
| id | INT | PK, Auto Increment |
| name | VARCHAR(255) | - |
| email | VARCHAR(255) | UNIQUE |
| phone | VARCHAR(20) | Nullable |
| position | VARCHAR(255) | - |
| department_id | INT | FK → departments.id |
| hire_date | DATE | - |
| salary | DECIMAL(12,2) | Nullable |
| address | TEXT | Nullable |
| is_active | BOOLEAN | DEFAULT: true |
| created_at | TIMESTAMP | - |
| updated_at | TIMESTAMP | - |

## 🚀 Routes

### Public Routes
```
GET  /login                 - Halaman login
POST /login                 - Proses login
GET  /register              - Halaman register
POST /register              - Proses registrasi
```

### Protected Routes
```
POST /logout                - Logout

GET  /dashboard             - Halaman dashboard
GET  /departments           - Daftar departemen
POST /departments           - Tambah departemen
GET  /departments/{id}/edit - Edit departemen
PUT  /departments/{id}      - Update departemen
DELETE /departments/{id}    - Hapus departemen

GET  /employees             - Daftar karyawan
POST /employees             - Tambah karyawan
GET  /employees/{id}/edit   - Edit karyawan
PUT  /employees/{id}        - Update karyawan
DELETE /employees/{id}      - Hapus karyawan
```

## 🔒 Keamanan

✅ Session-based Authentication  
✅ CSRF Protection  
✅ Password Encryption (bcrypt)  
✅ Input Validation  
✅ SQL Injection Prevention (Prepared Statements)  
✅ Role-based Access Control  
✅ Middleware Protection  

## ❓ Troubleshooting

**Error: Database connection refused**
- Solusi: Pastikan MySQL sudah running di XAMPP

**Error: Class not found**
- Solusi: Jalankan `composer install`

**Error: No application key**
- Solusi: Jalankan `php artisan key:generate`

## 📝 Catatan

- Aplikasi ini dirancang untuk penggunaan internal
- Setiap user account memiliki role (admin atau staff)
- Data yang dihapus tidak dapat dipulihkan
- Semua waktu menggunakan timezone default Laravel

## 🚀 Fitur Masa Depan

- [ ] Sistem laporan/reporting
- [ ] Export data ke Excel/PDF
- [ ] Manajemen user permissions
- [ ] Audit log
- [ ] Email notifications
- [ ] API REST
- [ ] Real-time dashboard

## 👨‍💻 Dikembangkan Dengan

- Laravel Framework 9.x
- Bootstrap 5.1
- PHP 8.0+

---

**Version**: 1.0  
**Release Date**: Februari 2026

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
