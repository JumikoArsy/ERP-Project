# ✅ Installation & Deployment Checklist

Gunakan checklist ini untuk memastikan aplikasi Sistem ERP terinstall dan berjalan dengan sempurna.

## 🔍 Pre-Installation Checks

- [ ] PHP 8.0+ installed (`php --version`)
- [ ] Composer installed (`composer --version`)
- [ ] MySQL Server running (via XAMPP Control Panel)
- [ ] Apache running (via XAMPP Control Panel)
- [ ] Text Editor/IDE installed
- [ ] Minimum 2GB free disk space

## 📥 Installation Steps

### Step 1: Prepare Environment
- [ ] Locate project at `c:\xampp\htdocs\ERP`
- [ ] Open Command Prompt/PowerShell
- [ ] Navigate: `cd c:\xampp\htdocs\ERP`
- [ ] Verify file structure exists

### Step 2: Install Dependencies
- [ ] Run: `composer install`
- [ ] Wait for completion (may take 2-3 minutes)
- [ ] No errors should appear
- [ ] Verify: `composer --version` works

### Step 3: Configure Environment
- [ ] File `.env` exists (check content)
- [ ] APP_KEY is set (not empty)
- [ ] DB_HOST = 127.0.0.1
- [ ] DB_PORT = 3306
- [ ] DB_DATABASE = erp_system
- [ ] DB_USERNAME = root
- [ ] DB_PASSWORD = (empty or set as needed)

### Step 4: Create Database
**Option A: Via phpMyAdmin**
- [ ] Open browser → http://localhost/phpmyadmin
- [ ] Login with credentials
- [ ] Click "New" → Create database "erp_system"
- [ ] Verify database created

**Option B: Via MySQL Client**
- [ ] Open MySQL Command Line Client
- [ ] Run: `CREATE DATABASE erp_system;`
- [ ] Verify: `SHOW DATABASES;`

### Step 5: Database Migration
- [ ] Run: `php artisan migrate`
- [ ] Check for success message: "Migration completed"
- [ ] No errors should appear
- [ ] Verify tables created in phpMyAdmin

### Step 6: Database Seeding (Optional)
- [ ] Run: `php artisan db:seed`
- [ ] Verify: Demo data inserted
- [ ] Check: 2 users, 5 departments, 8 employees

## 🚀 Running the Application

### Option A: Using Laravel Serve
- [ ] Run: `php artisan serve`
- [ ] Wait for: "Started Laravel development server..."
- [ ] Note: Server URL (usually http://localhost:8000)
- [ ] Open browser and test

### Option B: Using Apache
- [ ] XAMPP Control Panel → Apache "Start"
- [ ] Open browser → http://localhost/ERP
- [ ] Verify: Login page appears

## 🔐 First Time Login

- [ ] Navigate to login page
- [ ] Email: `admin@erp.test`
- [ ] Password: `password`
- [ ] Click "Login"
- [ ] Verify: Dashboard appears
- [ ] Check: All menu items visible

## 📊 Post-Installation Verification

### Dashboard Check
- [ ] Dashboard loads without errors
- [ ] Statistics display correctly:
  - [ ] Total Departments shown
  - [ ] Total Employees shown
  - [ ] Total Users shown
- [ ] Recent employees list appears
- [ ] User info shows correctly

### Departments Module
- [ ] Click "Departemen" in sidebar
- [ ] Verify: Department list appears
- [ ] Click "Tambah Departemen"
- [ ] Fill form and submit
- [ ] Verify: New department appears in list
- [ ] Click "Edit" on department
- [ ] Modify data and update
- [ ] Verify: Changes saved
- [ ] Click "Hapus" (delete)
- [ ] Verify: Department removed (with confirmation)

### Employees Module
- [ ] Click "Karyawan" in sidebar
- [ ] Verify: Employee list appears
- [ ] Click "Tambah Karyawan"
- [ ] Fill all required fields
- [ ] Select department from dropdown
- [ ] Submit form
- [ ] Verify: New employee appears in list
- [ ] Click employee name for details
- [ ] Verify: All information displayed correctly
- [ ] Click "Edit"
- [ ] Modify data and update
- [ ] Verify: Changes saved

### Logout & Re-login
- [ ] Click "Logout" button (top right)
- [ ] Verify: Redirected to login page
- [ ] Try login with staff account:
  - [ ] Email: `staff@erp.test`
  - [ ] Password: `password`
- [ ] Verify: Access granted to staff
- [ ] Navigate through modules

## 🔒 Security Checks

- [ ] Password field shows dots (masked)
- [ ] Login with wrong credentials fails
- [ ] Session ends after logout
- [ ] Back button doesn't allow access without login
- [ ] All forms have CSRF tokens
- [ ] Email field accepts only valid emails

## 📱 Responsive Design Check

- [ ] Test on desktop (1920px width)
  - [ ] Layout looks good
  - [ ] All buttons clickable
  - [ ] Table scrollable if needed

- [ ] Test on tablet (768px width)
  - [ ] Sidebar responsive
  - [ ] Forms readable
  - [ ] Buttons accessible

- [ ] Test on mobile (375px width)
  - [ ] Navigation accessible
  - [ ] Tables show horizontal scroll
  - [ ] Forms display correctly

## 🐛 Common Issues Resolution

### Issue: Can't access login page
- [ ] Check: MySQL running in XAMPP
- [ ] Check: Apache running in XAMPP
- [ ] Check: URL correct (localhost:8000 or localhost/ERP)
- [ ] Try: Clear browser cache
- [ ] Try: Different browser

### Issue: Database connection error
- [ ] Check: MySQL Status in XAMPP (must be running)
- [ ] Check: `.env` DB_HOST = 127.0.0.1
- [ ] Check: Database `erp_system` exists
- [ ] Try: `php artisan migrate` again

### Issue: Missing tables
- [ ] Run: `php artisan migrate:reset`
- [ ] Run: `php artisan migrate`
- [ ] Check: phpMyAdmin for tables

### Issue: 404 Not Found
- [ ] Check: All routes in `routes/web.php`
- [ ] Run: `php artisan route:list`
- [ ] Verify: URL matches route

### Issue: SQLSTATE[42S02] table not found
- [ ] Run: `php artisan migrate:fresh --seed`
- [ ] This resets and re-creates everything

## 🎯 Performance Testing

- [ ] Load times are acceptable (< 2 seconds)
- [ ] No console errors in browser DevTools
- [ ] No memory warnings
- [ ] Responsive to user interactions

## 📝 Documentation Review

- [ ] README.md - Read and understand
- [ ] SETUP.md - Review setup process
- [ ] DEVELOPER_GUIDE.md - Understand structure
- [ ] PROJECT_SUMMARY.md - Review features

## 🚀 Ready for Development?

- [ ] Understand project structure
- [ ] Know how to run the app
- [ ] Understand CRUD operations
- [ ] Can create new features
- [ ] Familiar with Laravel routing
- [ ] Know how to use tinker

## 📊 Deployment Preparation

Before deploying to production:

- [ ] Update APP_URL in .env
- [ ] Set APP_DEBUG=false
- [ ] Generate new APP_KEY if needed
- [ ] Configure database for production
- [ ] Set up SSL/HTTPS
- [ ] Configure email settings (if needed)
- [ ] Review security settings
- [ ] Set up backup strategy
- [ ] Configure error logging

### Production Deployment
- [ ] Upload files to server
- [ ] Run: `composer install --optimize-autoloader --no-dev`
- [ ] Configure .env for production
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Run seeders (if needed): `php artisan db:seed --force`
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)
- [ ] Test all features
- [ ] Monitor error logs

## 🎓 Training & Knowledge Transfer

- [ ] Review code structure with team
- [ ] Conduct training on CRUD operations
- [ ] Explain database relationships
- [ ] Show how to add new features
- [ ] Demonstrate troubleshooting steps
- [ ] Document custom modifications
- [ ] Provide access credentials securely

## 📞 Support & Maintenance

- [ ] Document known issues
- [ ] Create backup schedule
- [ ] Monitor disk space
- [ ] Keep dependencies updated: `composer update`
- [ ] Monitor error logs regularly
- [ ] Plan for scaling if needed

## ✅ Final Approval Checklist

- [ ] All installation steps completed
- [ ] All verifications passed
- [ ] No errors or warnings
- [ ] All modules working correctly
- [ ] Documentation reviewed
- [ ] Team trained
- [ ] Ready for production use
- [ ] Backup strategy in place

## 📌 Post-Launch

- [ ] Monitor application for errors
- [ ] Check error logs regularly
- [ ] Collect user feedback
- [ ] Plan enhancements
- [ ] Schedule maintenance windows
- [ ] Update dependencies regularly
- [ ] Document changes made
- [ ] Keep backups current

---

**Approval:**
- [ ] Installation Verified by: _________________ Date: _______
- [ ] Testing Completed by: _________________ Date: _______
- [ ] Deployment Approved by: _________________ Date: _______

**Notes:**
```
_________________________________________________________________
_________________________________________________________________
_________________________________________________________________
```

---

**Last Updated**: Februari 2026  
**Version**: 1.0
