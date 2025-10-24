# 🚀 XAMPP + MySQL Setup Guide

Panduan lengkap setup project 3D Portfolio dengan XAMPP dan MySQL.

---

## 📋 Prerequisites

- **XAMPP** (Apache + MySQL + PHP)
- **Web Browser** (Chrome, Firefox, Edge)
- **Text Editor** (VS Code recommended)

---

## 📦 Step 1: Install XAMPP

### Download XAMPP

1. Kunjungi [https://www.apachefriends.org](https://www.apachefriends.org)
2. Download XAMPP untuk Windows (PHP 7.4 atau 8.0+)
3. Install XAMPP ke `C:\xampp` (default location)

### Verify Installation

1. Buka **XAMPP Control Panel**
2. Start **Apache** module
3. Start **MySQL** module
4. Pastikan status kedua module **Running** (hijau)

---

## 🗄️ Step 2: Setup Database

### 2.1 Open phpMyAdmin

1. Buka browser
2. Navigate ke: `http://localhost/phpmyadmin`
3. Login (default: username `root`, no password)

### 2.2 Create Database

**Option A: Via phpMyAdmin Interface**
1. Click **"New"** di sidebar kiri
2. Database name: `portfolio_db`
3. Collation: `utf8mb4_unicode_ci`
4. Click **"Create"**

**Option B: Via SQL**
1. Click **"SQL"** tab
2. Paste query ini:
```sql
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
3. Click **"Go"**

### 2.3 Import Database Schema

1. Click database **"portfolio_db"** di sidebar
2. Click **"Import"** tab
3. Click **"Choose File"**
4. Pilih file: `database.sql` dari project folder
5. Click **"Go"** di bawah
6. Tunggu hingga muncul "Import has been successfully finished"

### 2.4 Verify Tables Created

1. Click database **"portfolio_db"**
2. Pastikan 6 tables terlihat:
   - ✅ users
   - ✅ profile
   - ✅ project
   - ✅ contact_messages
   - ✅ settings
   - ✅ skills

### 2.5 Verify Default Data

1. Click table **"users"**
2. Click **"Browse"** tab
3. Pastikan admin user ada:
   - Username: `admin`
   - Email: `admin@portfolio.com`

---

## 📁 Step 3: Setup Project Files

### 3.1 Copy Project ke XAMPP

**Option A: Manual Copy**
```
1. Copy folder project "Projek"
2. Paste ke: C:\xampp\htdocs\
3. Rename folder ke "portfolio" (optional, untuk URL lebih pendek)
```

**Option B: Symbolic Link** (Advanced)
```powershell
# Buka PowerShell as Administrator
cd C:\xampp\htdocs\
New-Item -ItemType SymbolicLink -Name "portfolio" -Target "d:\Semester 5\Cloud Computing\Projek"
```

Setelah copy, struktur folder:
```
C:\xampp\htdocs\portfolio\
├── index.html
├── login.html
├── admin/
├── php/
├── assets/
└── js/
```

### 3.2 Create Upload Folders

Buat folders untuk upload images:

**Via File Explorer:**
```
C:\xampp\htdocs\portfolio\assets\images\uploads\
C:\xampp\htdocs\portfolio\assets\images\profile\
C:\xampp\htdocs\portfolio\assets\images\projects\
```

**Via Command Prompt:**
```cmd
cd C:\xampp\htdocs\portfolio\assets\images\
mkdir uploads
mkdir profile
mkdir projects
```

---

## ⚙️ Step 4: Configure PHP

### 4.1 Update Database Config

Edit file: `php/config.php`

```php
<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_db');
define('DB_USER', 'root');
define('DB_PASSWORD', ''); // Kosongkan jika default XAMPP

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8mb4");
?>
```

**Note**: XAMPP default MySQL password adalah **kosong** untuk user `root`.

### 4.2 Update Environment Config

Edit file: `php/config_env.php`

```php
<?php
// Set environment untuk local development
define('APP_ENV', 'development'); // Tetap development untuk XAMPP

// Debug mode (aktif untuk development)
define('DEBUG_MODE', true);

// Error reporting
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}

// Load MySQL configuration (bukan Supabase)
require_once __DIR__ . '/config.php';
define('USING_SUPABASE', false);
define('BACKEND_TYPE', 'MySQL');
?>
```

### 4.3 PHP.ini Configuration (Optional)

Jika upload file besar, edit `C:\xampp\php\php.ini`:

```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 300
memory_limit = 256M
```

Restart Apache setelah edit php.ini.

---

## ✅ Step 5: Testing

### 5.1 Test Database Connection

Buat file test: `C:\xampp\htdocs\portfolio\test_db.php`

```php
<?php
require_once 'php/config.php';

if ($conn) {
    echo "✅ Database connection successful!<br>";
    
    // Test query
    $result = mysqli_query($conn, "SELECT * FROM users LIMIT 1");
    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        echo "✅ Admin user found: " . $user['username'] . "<br>";
    }
} else {
    echo "❌ Connection failed!";
}
?>
```

Akses: `http://localhost/portfolio/test_db.php`

**Expected Output:**
```
✅ Database connection successful!
✅ Admin user found: admin
```

### 5.2 Test Homepage

1. Buka: `http://localhost/portfolio/index.html`
2. Pastikan:
   - ✅ 3D head model muncul dan bisa dirotasi
   - ✅ Tab navigation works (Education | Portfolio | Contact)
   - ✅ Portfolio section shows projects
   - ✅ Contact form ada

### 5.3 Test Admin Login

1. Buka: `http://localhost/portfolio/login.html`
2. Login dengan:
   - **Username**: `admin`
   - **Password**: `admin123`
3. Klik **"Login"**
4. Harus redirect ke: `http://localhost/portfolio/admin/dashboard.php`

### 5.4 Test Dashboard

Di dashboard, pastikan:
- ✅ Statistics muncul (Total Projects, etc.)
- ✅ Menu cards muncul (Edit Profile, Manage Projects, View Messages)
- ✅ Nama admin muncul di welcome message

### 5.5 Test Profile Edit

1. Di dashboard, klik **"Edit Profile"**
2. Upload foto baru
3. Ubah nama dan deskripsi
4. Klik **"Save Changes"**
5. Pastikan:
   - ✅ Success message muncul
   - ✅ Foto tersimpan di `assets/images/profile/`
   - ✅ Data terupdate di database

### 5.6 Test Project CRUD

1. Di dashboard, klik **"Manage Projects"**
2. **Create**: Klik "Add New Project"
   - Isi form lengkap
   - Upload gambar
   - Klik "Save"
   - ✅ Project muncul di list
3. **Edit**: Klik "Edit" pada project
   - Ubah data
   - Upload gambar baru (optional)
   - Klik "Update"
   - ✅ Changes tersimpan
4. **Delete**: Klik "Delete" pada project
   - Confirm deletion
   - ✅ Project terhapus

### 5.7 Test Contact Form

1. Buka homepage: `http://localhost/portfolio/index.html`
2. Klik tab **"Contact"**
3. Isi form:
   - Name: Test User
   - Email: test@example.com
   - Subject: Testing
   - Message: This is a test message
4. Klik **"Send Message"**
5. Pastikan success message muncul

### 5.8 Test View Messages

1. Login ke admin
2. Klik **"View Messages"**
3. Pastikan message dari contact form muncul
4. Test **"Mark as Read"** button
5. Test **"Delete"** button

---

## 🔧 Troubleshooting

### Problem: Apache Won't Start

**Solution 1: Port 80 sudah digunakan**
```
1. Buka XAMPP Control Panel
2. Click "Config" di Apache
3. Pilih "httpd.conf"
4. Cari "Listen 80"
5. Ganti ke "Listen 8080"
6. Save dan restart Apache
7. Akses: http://localhost:8080/portfolio/
```

**Solution 2: Skype menggunakan port 80**
```
1. Close Skype
2. Atau change Skype port settings
3. Restart Apache
```

### Problem: MySQL Won't Start

**Solution: Port 3306 conflict**
```
1. Stop MySQL service di Windows Services
2. Atau change MySQL port di XAMPP Config
```

### Problem: 404 Not Found

**Check:**
- Folder name benar: `C:\xampp\htdocs\portfolio\`
- Apache running (hijau di XAMPP Control Panel)
- URL benar: `http://localhost/portfolio/index.html`

### Problem: Database Connection Failed

**Check:**
```php
// php/config.php
define('DB_HOST', 'localhost');  // Harus localhost
define('DB_USER', 'root');        // Default XAMPP
define('DB_PASSWORD', '');        // Kosong untuk default XAMPP
```

**Verify MySQL running:**
1. XAMPP Control Panel
2. MySQL status harus "Running" (hijau)

### Problem: Images Won't Upload

**Solution 1: Check folder permissions**
```
1. Right-click folder "assets/images/uploads/"
2. Properties → Security
3. Edit → Add → Everyone
4. Allow "Full Control"
5. Apply
```

**Solution 2: Check PHP settings**
```
Edit C:\xampp\php\php.ini:
upload_max_filesize = 10M
post_max_size = 10M
file_uploads = On
```

### Problem: 3D Model Not Loading

**Check:**
1. File exists: `assets/models/head.glb`
2. Browser console (F12) for errors
3. Path correct in `js/main.js`:
```javascript
loader.load('./assets/models/head.glb', function(gltf) {
```

### Problem: Admin Login Fails

**Reset admin password:**
```sql
-- Buka phpMyAdmin
-- Select database: portfolio_db
-- Click "SQL" tab
-- Run query:

UPDATE users 
SET password = '$2y$10$YourNewHashedPassword' 
WHERE username = 'admin';

-- Atau re-import database.sql
```

### Problem: Blank Page / White Screen

**Enable error display:**
```php
// Add to top of PHP file
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

**Check Apache error log:**
```
C:\xampp\apache\logs\error.log
```

---

## 🔒 Security Tips for XAMPP

### 1. Set MySQL Root Password

**Via phpMyAdmin:**
```sql
SET PASSWORD FOR 'root'@'localhost' = PASSWORD('your_strong_password');
```

**Update config.php:**
```php
define('DB_PASSWORD', 'your_strong_password');
```

### 2. Disable Directory Listing

Edit `C:\xampp\htdocs\portfolio\.htaccess`:
```apache
Options -Indexes
```

### 3. Protect Admin Folder

Add to `.htaccess`:
```apache
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>
```

### 4. Change Default Admin Password

1. Login ke admin
2. Go to Edit Profile
3. Add password change feature (optional)

Or via phpMyAdmin:
```sql
UPDATE users 
SET password = '$2y$10$NewHashedPassword' 
WHERE username = 'admin';
```

---

## 📊 XAMPP Control Panel Guide

### Starting Services
```
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL
4. Wait for status "Running" (green)
```

### Stopping Services
```
Click "Stop" for each service when done
(Recommended untuk save resources)
```

### Accessing Logs
```
Apache Logs: Click "Logs" button → View error.log
MySQL Logs: Click "Logs" button → View mysql_error.log
```

### Opening Folders
```
Click "Explorer" button to open XAMPP folder
```

---

## 🚀 Quick Start Checklist

- [ ] XAMPP installed
- [ ] Apache & MySQL running (green status)
- [ ] Database `portfolio_db` created
- [ ] `database.sql` imported successfully
- [ ] Project copied to `C:\xampp\htdocs\portfolio\`
- [ ] Upload folders created (`uploads/`, `profile/`, `projects/`)
- [ ] `php/config.php` configured (DB_PASSWORD = '')
- [ ] `php/config_env.php` set to development
- [ ] Database connection tested
- [ ] Homepage loads: `http://localhost/portfolio/index.html`
- [ ] 3D model renders correctly
- [ ] Admin login works (admin/admin123)
- [ ] Dashboard displays correctly
- [ ] Profile edit works
- [ ] Project CRUD works
- [ ] Contact form works
- [ ] Images upload successfully

---

## 💡 Development Tips

### 1. Auto-Start Services

Configure XAMPP to auto-start:
```
1. XAMPP Control Panel
2. Config (top right)
3. Check "Apache" and "MySQL"
4. Save
```

### 2. Create Desktop Shortcut

Right-click `C:\xampp\htdocs\portfolio\index.html`
→ Send to → Desktop (create shortcut)

### 3. Browser Bookmarks

Bookmark these URLs:
- `http://localhost/portfolio/` - Homepage
- `http://localhost/portfolio/login.html` - Admin login
- `http://localhost/phpmyadmin` - phpMyAdmin

### 4. VS Code Integration

Install extensions:
- PHP Intelephense
- Apache Conf
- MySQL Syntax

### 5. Live Testing

Install browser extension:
- Live Server (for instant reload)
- Or use browser auto-refresh extension

---

## 📝 Common URLs

```
Homepage:     http://localhost/portfolio/index.html
Admin Login:  http://localhost/portfolio/login.html
Dashboard:    http://localhost/portfolio/admin/dashboard.php
phpMyAdmin:   http://localhost/phpmyadmin
XAMPP:        http://localhost/dashboard
```

---

## 🎯 Next Steps

After setup complete:

1. **Customize Content**
   - Login ke admin
   - Edit profile dengan info Anda
   - Upload foto profile
   - Add real projects

2. **Customize Design**
   - Edit CSS untuk colors/layout
   - Replace 3D model (optional)
   - Update education section in index.html

3. **Add Features** (Optional)
   - Blog system
   - Resume download
   - Skills section
   - Testimonials

4. **Backup Database**
   ```
   phpMyAdmin → Export → Go
   Save file untuk backup
   ```

---

## 📚 Additional Resources

- [XAMPP Documentation](https://www.apachefriends.org/docs/)
- [PHP Manual](https://www.php.net/manual/en/)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [phpMyAdmin Guide](https://docs.phpmyadmin.net/)

---

## 🆘 Need Help?

### Check Logs
- Apache: `C:\xampp\apache\logs\error.log`
- MySQL: `C:\xampp\mysql\data\mysql_error.log`
- PHP: Enable in `php/config_env.php`

### Common Resources
- [QUICKSTART.md](QUICKSTART.md) - Fast setup guide
- [API_REFERENCE.md](API_REFERENCE.md) - API documentation
- [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md) - Project overview

---

**🎉 Selamat! Portfolio Anda sudah running di XAMPP!**

Happy coding! 🚀
