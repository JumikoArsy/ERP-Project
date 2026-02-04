# 🔍 Quick Reference Guide - Sistem ERP

## 🎯 Untuk Developers

Panduan cepat untuk memahami dan mengembangkan Sistem ERP.

## 📍 Lokasi File Penting

### Authentication & User Management
```
AuthController.php          → app/Http/Controllers/AuthController.php
User Model                  → app/Models/User.php
Login View                  → resources/views/auth/login.blade.php
Register View              → resources/views/auth/register.blade.php
```

### Dashboard
```
DashboardController.php     → app/Http/Controllers/DashboardController.php
Dashboard View             → resources/views/dashboard/index.blade.php
```

### Departments Module
```
DepartmentController.php    → app/Http/Controllers/DepartmentController.php
Department Model           → app/Models/Department.php
Migration                  → database/migrations/*create_departments_table.php
Seeder                     → database/seeders/DepartmentSeeder.php
Views                      → resources/views/departments/
```

### Employees Module
```
EmployeeController.php      → app/Http/Controllers/EmployeeController.php
Employee Model             → app/Models/Employee.php
Migration                  → database/migrations/*create_employees_table.php
Seeder                     → database/seeders/EmployeeSeeder.php
Views                      → resources/views/employees/
```

## 🛣️ Routing Map

```
┌─ Public Routes (Guest Only)
│  GET  /login              → Show login form
│  POST /login              → Process login
│  GET  /register           → Show register form
│  POST /register           → Process registration
│
└─ Protected Routes (Auth Required)
   POST /logout             → Logout user
   
   GET  /dashboard          → Show dashboard
   
   GET  /departments        → List all departments
   POST /departments        → Create department
   GET  /departments/{id}   → Show department details
   GET  /departments/{id}/edit → Edit form
   PUT  /departments/{id}   → Update department
   DELETE /departments/{id} → Delete department
   
   GET  /employees          → List all employees
   POST /employees          → Create employee
   GET  /employees/{id}     → Show employee details
   GET  /employees/{id}/edit → Edit form
   PUT  /employees/{id}     → Update employee
   DELETE /employees/{id}   → Delete employee
```

## 🔑 Key Controller Methods

### AuthController
```php
showLogin()         // Display login form
login()             // Process login request
logout()            // Process logout
showRegister()      // Display register form
register()          // Process registration
```

### DashboardController
```php
index()             // Display dashboard with statistics
```

### DepartmentController (Resource)
```php
index()             // List all departments
create()            // Show create form
store()             // Save new department
show()              // Show department details
edit()              // Show edit form
update()            // Update department
destroy()           // Delete department
```

### EmployeeController (Resource)
```php
index()             // List all employees
create()            // Show create form (with departments dropdown)
store()             // Save new employee
show()              // Show employee details
edit()              // Show edit form (with departments dropdown)
update()            // Update employee
destroy()           // Delete employee
```

## 📊 Model Relationships

### User Model
```php
// No relationships yet, but can add:
// - hasMany Department (if needed)
// - hasMany Employee (if needed)
```

### Department Model
```php
// Relationship
employees()         // One-to-many with Employee
```

### Employee Model
```php
// Relationship
department()        // Belongs-to Department
```

## 🎨 View Structure

### Layouts
```
layouts/app.blade.php
├── Sidebar Navigation
├── Top Bar (with logout)
├── Main Content Area
└── Footer (if needed)
```

### Authentication Views
```
auth/login.blade.php        (Standalone, no layout)
auth/register.blade.php     (Standalone, no layout)
```

### Module Views
```
{module}/
├── index.blade.php         (List view - table)
├── create.blade.php        (Create form)
├── edit.blade.php          (Edit form)
└── show.blade.php          (Detail view)
```

## 🚀 Common Artisan Commands

```bash
# Development
php artisan serve                   # Start dev server
php artisan tinker                  # PHP REPL

# Database
php artisan migrate                 # Run migrations
php artisan migrate:refresh         # Reset & re-migrate
php artisan migrate:reset           # Reset migrations
php artisan db:seed                 # Run seeders
php artisan db:seed --class=UserSeeder  # Run specific seeder

# Cache & Optimization
php artisan cache:clear             # Clear cache
php artisan route:clear             # Clear route cache
php artisan config:cache            # Cache config

# Generation
php artisan make:controller Name    # Create controller
php artisan make:model Name -m      # Create model with migration
php artisan make:middleware Name    # Create middleware

# Utilities
php artisan route:list              # List all routes
php artisan storage:link            # Link storage
```

## 💾 Database Queries Examples

### Via Tinker
```bash
php artisan tinker
```

```php
// Create department
$dept = Department::create([
    'name' => 'Marketing',
    'location' => 'Lantai 2'
]);

// Create employee
$emp = Employee::create([
    'name' => 'John Doe',
    'email' => 'john@company.com',
    'position' => 'Manager',
    'department_id' => 1,
    'hire_date' => '2023-01-01'
]);

// Get department with employees
$dept = Department::with('employees')->find(1);

// Get all active employees
$employees = Employee::where('is_active', true)->get();

// Get employees by department
$dept = Department::find(1);
$employees = $dept->employees;

// Create user
$user = User::create([
    'name' => 'Admin',
    'email' => 'admin@test.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);

// Update department
$dept = Department::find(1);
$dept->update(['location' => 'Lantai 3']);

// Delete employee
$emp = Employee::find(1);
$emp->delete();
```

## 🔐 Security Best Practices

### Password Hashing
```php
// When creating user
'password' => Hash::make($request->password)

// Verify password (automatic in Auth::attempt)
Hash::check($password, $hashedPassword)
```

### CSRF Protection
```blade
<!-- Always include in forms -->
@csrf

<!-- For PUT/DELETE requests -->
@method('PUT')
<!-- or -->
@method('DELETE')
```

### Input Validation
```php
$request->validate([
    'email' => 'required|email|unique:users',
    'name' => 'required|string|max:255',
    'position' => 'required|string'
]);
```

## 🐛 Common Issues & Solutions

### Issue: "Call to undefined relationship"
```php
// Make sure relationship method exists in model
public function department()
{
    return $this->belongsTo(Department::class);
}
```

### Issue: "Argument 1 passed to ... must be of type"
```php
// Check data types match migration
// Example: department_id should be INT
```

### Issue: "Duplicate entry for key 'email'"
```php
// Make sure email is unique in form validation
'email' => 'unique:users'
```

### Issue: Form not submitting
```blade
<!-- Check for @csrf token -->
@csrf
<!-- Check for correct method -->
<form method="POST" action="{{ route('...') }}">
```

## 📝 File Naming Conventions

```
Controllers         → PascalCase + "Controller"    (UserController)
Models              → PascalCase                   (Department)
Migrations          → snake_case                   (create_users_table)
Seeders             → PascalCase + "Seeder"        (UserSeeder)
Views               → snake_case.blade.php         (user_profile.blade.php)
Routes              → Defined in web.php           (route('users.index'))
Middleware          → PascalCase                   (CheckRole)
```

## 🎯 Adding New Features Checklist

```
[ ] Create Migration
    php artisan make:model ModelName -m

[ ] Update Migration (add fields)
    database/migrations/xxx_create_table.php

[ ] Create Model
    app/Models/ModelName.php
    - Define fillable []
    - Add relationships

[ ] Create Controller
    php artisan make:controller ModelNameController --resource

[ ] Add Routes
    routes/web.php
    - Route::resource('models', ModelController::class);

[ ] Create Views
    resources/views/models/index.blade.php
    resources/views/models/create.blade.php
    resources/views/models/edit.blade.php
    resources/views/models/show.blade.php

[ ] Run Migration
    php artisan migrate

[ ] Test functionality
    - Create
    - Read
    - Update
    - Delete
```

## 📚 Learning Resources

- **Laravel Documentation**: https://laravel.com/docs/9.x
- **Eloquent ORM**: https://laravel.com/docs/9.x/eloquent
- **Blade Templating**: https://laravel.com/docs/9.x/blade
- **Routing**: https://laravel.com/docs/9.x/routing
- **Controllers**: https://laravel.com/docs/9.x/controllers
- **Validation**: https://laravel.com/docs/9.x/validation

## 🔄 Git Workflow

```bash
# Clone repository
git clone <repo-url>
cd ERP

# Create feature branch
git checkout -b feature/new-feature

# Make changes and commit
git add .
git commit -m "Add new feature"

# Push changes
git push origin feature/new-feature

# Create Pull Request
# (via GitHub/GitLab interface)
```

## 📱 API Structure (if extended)

```php
// Potential REST API routes
Route::prefix('api')->group(function () {
    Route::apiResource('departments', DepartmentApiController::class);
    Route::apiResource('employees', EmployeeApiController::class);
});
```

## 🎓 Study Path for New Developers

1. **Understand Laravel Basics**
   - MVC architecture
   - Routing
   - Controllers

2. **Learn Database**
   - Migrations
   - Eloquent ORM
   - Relationships

3. **Study Views**
   - Blade templating
   - Form handling
   - Validation display

4. **Explore This Project**
   - Read controllers
   - Check models
   - Understand routes
   - Study views

5. **Try Modifications**
   - Add new fields
   - Create new features
   - Extend functionality

---

**Last Updated**: Februari 2026  
**For**: Laravel 9.x  
**Status**: Ready to Use
