# 📂 Complete File Structure & Mapping

Dokumentasi lengkap tentang semua file yang ada di proyek Sistem ERP.

## 🏗️ Struktur Direktori Lengkap

```
ERP/
│
├── 📄 Root Configuration Files
│   ├── .env                     ← Database & App Configuration
│   ├── .env.example             ← Template environment file
│   ├── .gitignore              ← Git ignore rules
│   ├── .editorconfig           ← Code style settings
│   ├── composer.json           ← PHP dependencies list
│   ├── composer.lock           ← Locked dependency versions
│   ├── artisan                 ← Laravel CLI tool
│   └── vite.config.js          ← Vite bundler config
│
├── 📚 Documentation Files (NEW)
│   ├── README.md                ← Project overview
│   ├── SETUP.md                ← Installation guide
│   ├── DEVELOPER_GUIDE.md       ← Developer reference
│   ├── PROJECT_SUMMARY.md       ← Feature summary
│   └── INSTALLATION_CHECKLIST.md ← Verification checklist
│
├── app/                         ← Application Core
│   ├── Models/
│   │   ├── User.php             ← User model (role: admin/staff)
│   │   ├── Department.php       ← Department model
│   │   └── Employee.php         ← Employee model
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           ← Login/Register/Logout
│   │   │   ├── DashboardController.php      ← Dashboard logic
│   │   │   ├── DepartmentController.php     ← Department CRUD
│   │   │   └── EmployeeController.php       ← Employee CRUD
│   │   │
│   │   └── Middleware/
│   │       ├── Authenticate.php            ← Default auth middleware
│   │       ├── Kernel.php                  ← Middleware registry
│   │       └── CheckRole.php               ← Role-based access
│   │
│   ├── Exceptions/
│   │   └── Handler.php          ← Exception handling
│   │
│   └── Providers/
│       ├── AppServiceProvider.php
│       ├── AuthServiceProvider.php
│       ├── BroadcastServiceProvider.php
│       └── RouteServiceProvider.php
│
├── resources/                   ← Frontend Assets
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php              ← Master layout
│   │   │
│   │   ├── auth/
│   │   │   ├── login.blade.php            ← Login form
│   │   │   └── register.blade.php         ← Register form
│   │   │
│   │   ├── dashboard/
│   │   │   └── index.blade.php            ← Dashboard
│   │   │
│   │   ├── departments/
│   │   │   ├── index.blade.php            ← Department list
│   │   │   ├── create.blade.php           ← Add department form
│   │   │   ├── edit.blade.php             ← Edit department form
│   │   │   └── show.blade.php             ← Department details
│   │   │
│   │   └── employees/
│   │       ├── index.blade.php            ← Employee list
│   │       ├── create.blade.php           ← Add employee form
│   │       ├── edit.blade.php             ← Edit employee form
│   │       └── show.blade.php             ← Employee details
│   │
│   ├── css/
│   │   └── (Bootstrap via CDN in views)
│   │
│   └── js/
│       └── (Bootstrap via CDN in views)
│
├── routes/
│   ├── web.php                  ← All web routes
│   ├── api.php                  ← API routes (not used yet)
│   ├── channels.php             ← Broadcasting channels
│   └── console.php              ← Console commands
│
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2014_10_12_100000_create_password_resets_table.php
│   │   ├── 2019_08_19_000000_create_failed_jobs_table.php
│   │   ├── 2019_12_14_000001_create_personal_access_tokens_table.php
│   │   ├── 2026_02_04_013406_create_departments_table.php
│   │   └── 2026_02_04_013420_create_employees_table.php
│   │
│   ├── seeders/
│   │   ├── DatabaseSeeder.php             ← Main seeder
│   │   ├── UserSeeder.php                 ← Demo users (admin/staff)
│   │   ├── DepartmentSeeder.php           ← Sample departments
│   │   └── EmployeeSeeder.php             ← Sample employees
│   │
│   └── factories/                ← Model factories (unused)
│
├── config/
│   ├── app.php                  ← App configuration
│   ├── auth.php                 ← Authentication config
│   ├── broadcasting.php         ← Broadcasting config
│   ├── cache.php                ← Cache config
│   ├── database.php             ← Database config
│   ├── filesystems.php          ← File storage config
│   ├── hashing.php              ← Hash driver config
│   ├── logging.php              ← Logging config
│   ├── mail.php                 ← Mail config
│   ├── queue.php                ← Queue config
│   ├── sanctum.php              ← API token config
│   ├── services.php             ← 3rd party services
│   ├── session.php              ← Session config
│   └── view.php                 ← View config
│
├── bootstrap/
│   ├── app.php                  ← Application bootstrap
│   ├── cache/                   ← Cache files
│   └── providers.php            ← Provider bootstrapping
│
├── storage/
│   ├── app/                     ← Application files
│   ├── framework/               ← Framework files
│   ├── logs/                    ← Application logs
│   └── (readable by web server)
│
├── public/
│   ├── index.php                ← Application entry point
│   ├── .htaccess               ← Apache rewrite rules
│   └── (Publicly accessible files)
│
├── tests/
│   ├── Feature/                 ← Feature tests
│   ├── Unit/                    ← Unit tests
│   └── TestCase.php             ← Test base class
│
├── vendor/                      ← Composer packages (auto-generated)
│   └── (All Laravel & dependencies)
│
├── lang/
│   └── en/                      ← English translations
│
├── node_modules/                ← NPM packages (if used)
│   └── (Not used in this project)
│
└── phpunit.xml                  ← PHPUnit configuration
```

## 📊 Database Schema Files

### Locations of Migration Files
```
database/migrations/
│
├── 2014_10_12_000000_create_users_table.php
│   └── Creates: users table
│       Fields: id, name, email, password, role, is_active, tokens, timestamps
│
├── 2026_02_04_013406_create_departments_table.php
│   └── Creates: departments table
│       Fields: id, name, description, location, is_active, timestamps
│
└── 2026_02_04_013420_create_employees_table.php
    └── Creates: employees table
        Fields: id, name, email, phone, position, department_id(FK), hire_date,
                salary, address, is_active, timestamps
```

## 🎯 Feature Implementation Files

### Authentication System
```
AuthController.php              ← Login/Register logic
│
├── showLogin()                 ← Display login page
├── login()                     ← Process login form
├── showRegister()              ← Display register page
├── register()                  ← Process registration
└── logout()                    ← Handle logout

Views:
├── resources/views/auth/login.blade.php
└── resources/views/auth/register.blade.php
```

### Dashboard
```
DashboardController.php         ← Dashboard logic
├── index()                     ← Get stats & display dashboard

User Model                      ← User data
Department Model               ← Department data
Employee Model                ← Employee data

Views:
└── resources/views/dashboard/index.blade.php
```

### Department Management
```
DepartmentController.php        ← All department operations
├── index()                     ← List departments
├── create()                    ← Show create form
├── store()                     ← Save new department
├── show()                      ← Show details
├── edit()                      ← Show edit form
├── update()                    ← Update department
└── destroy()                   ← Delete department

Department Model                ← Data model with relationships

Views:
├── resources/views/departments/index.blade.php
├── resources/views/departments/create.blade.php
├── resources/views/departments/edit.blade.php
└── resources/views/departments/show.blade.php
```

### Employee Management
```
EmployeeController.php          ← All employee operations
├── index()                     ← List employees
├── create()                    ← Show create form
├── store()                     ← Save new employee
├── show()                      ← Show details
├── edit()                      ← Show edit form
├── update()                    ← Update employee
└── destroy()                   ← Delete employee

Employee Model                  ← Data model with relationships

Views:
├── resources/views/employees/index.blade.php
├── resources/views/employees/create.blade.php
├── resources/views/employees/edit.blade.php
└── resources/views/employees/show.blade.php
```

## 🔐 Security Files

```
CheckRole.php                   ← Role validation middleware
Authenticate.php                ← Authentication middleware
Handler.php                     ← Exception handling
auth.php (config)               ← Auth configuration
```

## 📱 UI/Frontend Files

```
Bootstrap 5.1 (via CDN)         ← CSS Framework
Bootstrap Icons (via CDN)       ← Icons library

Master Layout:
├── resources/views/layouts/app.blade.php
│   └── Contains: Navigation, Top bar, Footer structure
│
Authentication Pages:
├── resources/views/auth/login.blade.php
└── resources/views/auth/register.blade.php
    └── Standalone pages (no layout inheritance)

Dashboard Page:
└── resources/views/dashboard/index.blade.php

Module Pages:
├── resources/views/departments/*.blade.php
└── resources/views/employees/*.blade.php
    └── All inherit from app.blade.php layout
```

## 🛣️ Routing

```
routes/web.php                  ← Contains all routes
│
├── Public Routes (auth.guest middleware)
│   ├── /login                  → AuthController@showLogin
│   ├── POST /login             → AuthController@login
│   ├── /register               → AuthController@showRegister
│   └── POST /register          → AuthController@register
│
└── Protected Routes (auth middleware)
    ├── POST /logout            → AuthController@logout
    ├── /dashboard              → DashboardController@index
    ├── /departments (resource)  → DepartmentController
    └── /employees (resource)    → EmployeeController
```

## 📦 Dependencies

### Composer Dependencies (in composer.json)
```
Laravel Framework 9.x           ← Core framework
Laravel Sanctum                 ← API token authentication
Laravel Tinker                  ← REPL for debugging
PHP 8.0+                        ← Required PHP version
```

### Frontend Dependencies (via CDN in views)
```
Bootstrap 5.1.3                 ← CSS Framework
Bootstrap Icons 1.7.2           ← Icon library
```

## 💾 Important File Purposes

| File | Purpose | Edit? |
|------|---------|-------|
| .env | Database & app config | ✓ Yes (config) |
| routes/web.php | Define all routes | ✓ Yes (add routes) |
| Controllers | Business logic | ✓ Yes (modify logic) |
| Models | Database queries | ✓ Yes (add relations) |
| Views | HTML/UI | ✓ Yes (customize UI) |
| Migrations | Database schema | ✗ No (once run) |
| Seeders | Test data | ✓ Yes (modify data) |
| Config files | System settings | ⚠️ Careful |
| Vendor directory | 3rd party libs | ✗ No (auto-managed) |

## 🔄 File Relationships

```
Route (web.php)
    └── Controller (AuthController, etc)
        ├── Model (User, Department, etc)
        │   ├── Migration (defines schema)
        │   └── Seeder (populates data)
        └── View (.blade.php)
            ├── Layout (app.blade.php)
            ├── Assets (CSS/JS via CDN)
            └── Other Views (includes)
```

## 📈 Adding New Files

### To Add New Module
1. **Create Model & Migration**
   ```bash
   php artisan make:model ModuleName -m
   ```
   Files created:
   - `app/Models/ModuleName.php`
   - `database/migrations/xxxx_create_moduleNames_table.php`

2. **Create Controller**
   ```bash
   php artisan make:controller ModuleController --resource
   ```
   File created:
   - `app/Http/Controllers/ModuleController.php`

3. **Create Views**
   ```
   resources/views/modules/
   ├── index.blade.php
   ├── create.blade.php
   ├── edit.blade.php
   └── show.blade.php
   ```

4. **Add Routes**
   - Edit: `routes/web.php`
   - Add: `Route::resource('modules', ModuleController::class);`

5. **Run Migration**
   ```bash
   php artisan migrate
   ```

## 🔍 Quick File Lookup

**Need to change...**

| What | File | Location |
|-----|------|----------|
| App name | .env | Root |
| Database | .env | Root |
| Routes | web.php | routes/ |
| Login logic | AuthController | app/Http/Controllers/ |
| Department CRUD | DepartmentController | app/Http/Controllers/ |
| Employee CRUD | EmployeeController | app/Http/Controllers/ |
| User data model | User.php | app/Models/ |
| Department data | Department.php | app/Models/ |
| Employee data | Employee.php | app/Models/ |
| Login view | login.blade.php | resources/views/auth/ |
| Dashboard view | index.blade.php | resources/views/dashboard/ |
| Department forms | *.blade.php | resources/views/departments/ |
| Employee forms | *.blade.php | resources/views/employees/ |
| Layout | app.blade.php | resources/views/layouts/ |
| Migrations | *.php | database/migrations/ |
| Demo data | *Seeder.php | database/seeders/ |

## 📊 File Statistics

```
Total Files: ~100+ (including vendor)

Project Files (custom):
├── Controllers: 4 files
├── Models: 3 files
├── Views: 13 files
├── Migrations: 6 files
├── Seeders: 4 files
├── Middleware: 1 file
├── Routes: 1 file
└── Documentation: 5 files

Total Custom: ~40 files
```

## 🎯 Most Important Files

```
1. routes/web.php               ← All routing happens here
2. AuthController.php           ← Authentication logic
3. DepartmentController.php     ← Business logic example
4. EmployeeController.php       ← CRUD example
5. app.blade.php               ← UI layout
6. .env                        ← Configuration
7. Migrations                  ← Database schema
```

---

**Last Updated**: Februari 2026  
**Framework**: Laravel 9.x  
**Version**: 1.0
