# 🚀 Installation Guide - 3D Portfolio Web Application

Panduan lengkap instalasi dan setup aplikasi web portfolio 3D Anda.

## 📋 Prerequisites

Sebelum memulai, pastikan Anda memiliki:

### Software Requirements
- ✅ **XAMPP/WAMP/LAMP** (atau web server lain dengan PHP & MySQL)
  - Download XAMPP: https://www.apachefriends.org/
- ✅ **PHP 7.4 atau lebih tinggi**
- ✅ **MySQL/MariaDB 5.7 atau lebih tinggi**
- ✅ **Web Browser Modern** (Chrome, Firefox, Edge, Safari)
- ✅ **Text Editor** (VSCode, Sublime, Notepad++ - optional)

### Knowledge Requirements
- Dasar HTML/CSS/JavaScript
- Dasar PHP & MySQL
- Familiar dengan phpMyAdmin

## 📦 Step-by-Step Installation

### Step 1: Download & Extract

1. **Download Project**
   ```bash
   # Jika menggunakan Git:
   git clone <repository-url>
   
   # Atau download ZIP dan extract
   ```

2. **Pindahkan ke Web Root**
   - **XAMPP**: `C:\xampp\htdocs\Projek`
   - **WAMP**: `C:\wamp64\www\Projek`
   - **LAMP**: `/var/www/html/Projek`

### Step 2: Setup Database

#### Menggunakan phpMyAdmin (Cara Mudah)

1. **Buka phpMyAdmin**
   ```
   http://localhost/phpmyadmin
   ```

2. **Import Database**
   - Klik tab "Import" di menu atas
   - Klik "Choose File" dan pilih `database.sql`
   - Scroll ke bawah dan klik "Go"
   - Tunggu hingga proses selesai

3. **Verifikasi Database**
   - Klik database "portfolio" di sidebar kiri
   - Pastikan ada 6 tables:
     - user
     - profile
     - project
     - contact_messages
     - settings
     - skills

#### Menggunakan Command Line (Alternative)

```bash
# Masuk ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE portfolio;

# Gunakan database
USE portfolio;

# Import file SQL
source /path/to/database.sql;

# Atau dari command line langsung:
mysql -u root -p portfolio < database.sql
```

### Step 3: Konfigurasi Database Connection

1. **Buka file `php/config.php`**

2. **Edit kredensial database:**
   ```php
   // Database Configuration
   define('DB_HOST', 'localhost');     // Biasanya localhost
   define('DB_USER', 'root');          // Username MySQL
   define('DB_PASS', '');              // Password MySQL (kosong untuk XAMPP default)
   define('DB_NAME', 'portfolio');     // Nama database
   ```

3. **Simpan file**

### Step 4: Setup Permissions (Linux/Mac)

Jika menggunakan Linux/Mac, set permissions untuk folder upload:

```bash
# Masuk ke direktori project
cd /path/to/Projek

# Set permission untuk folder images
chmod 755 assets/images/
chmod 644 assets/images/*

# Set permission untuk PHP files
find . -type f -name "*.php" -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
```

### Step 5: Tambahkan 3D Model

1. **Siapkan file 3D model** (format .glb)
   - Download dari Sketchfab, Poly Haven, dll
   - Atau gunakan placeholder

2. **Upload ke folder models**
   - Letakkan file `head.glb` di `assets/models/`
   - Atau buat placeholder dengan nama file yang sama

3. **Test model loading**
   - Buka website
   - Lihat browser console untuk error

### Step 6: Start Web Server

#### Menggunakan XAMPP

1. Buka XAMPP Control Panel
2. Start Apache
3. Start MySQL
4. Pastikan kedua service running (hijau)

#### Menggunakan WAMP

1. Klik icon WAMP di system tray
2. Pastikan icon berwarna hijau
3. Jika orange/merah, troubleshoot dulu

#### Menggunakan Built-in PHP Server (Development Only)

```bash
cd /path/to/Projek
php -S localhost:8000
```

### Step 7: Access Website

1. **Buka Browser**
   ```
   http://localhost/Projek/
   ```

2. **Test Landing Page**
   - Pastikan 3D model muncul
   - Test button "360° View"
   - Test button "3D Education"

3. **Test Admin Login**
   ```
   http://localhost/Projek/login.html
   ```
   - Username: `admin`
   - Password: `admin123`

## ✅ Post-Installation Setup

### 1. Ganti Password Admin (PENTING!)

#### Via Database
```sql
-- Buka phpMyAdmin dan jalankan query ini:
UPDATE user 
SET password = '$2y$10$YourNewHashedPassword' 
WHERE username = 'admin';
```

#### Generate Hash Password Baru
Buat file `generate_password.php`:
```php
<?php
echo password_hash('password_baru_anda', PASSWORD_DEFAULT);
?>
```

Jalankan file tersebut dan copy hasilnya ke query SQL di atas.

### 2. Upload Profile Picture

1. Login ke admin panel
2. Masuk ke "Edit Profile"
3. Upload foto profil Anda
4. Isi nama dan deskripsi
5. Klik "Simpan Perubahan"

### 3. Tambah Projects

1. Dari dashboard, klik "Manage Projects"
2. Klik "➕ Tambah Project"
3. Isi form:
   - Judul project
   - Deskripsi
   - Link project
   - Upload gambar
4. Klik "Simpan"

### 4. Customize Content

Edit file `index.html` untuk mengubah:
- Title website
- Welcome text
- Education cards (opsional)
- Meta tags SEO

### 5. Setup Email (Optional)

Jika ingin notifikasi email untuk contact form:

1. Edit `php/contact_handler.php`
2. Uncomment baris email sending
3. Konfigurasi SMTP settings
4. Test contact form

## 🔧 Troubleshooting

### Problem: Database Connection Failed

**Solusi:**
1. Cek MySQL service running di XAMPP/WAMP
2. Verifikasi kredensial di `php/config.php`
3. Cek database "portfolio" sudah ada
4. Test connection langsung via MySQL command line

```bash
mysql -u root -p
# Masukkan password
SHOW DATABASES;
# Pastikan "portfolio" ada dalam list
```

### Problem: 3D Model Tidak Muncul

**Solusi:**
1. Cek browser console (F12) untuk error
2. Verifikasi path file: `assets/models/head.glb`
3. Test model di online viewer dulu
4. Cek format file harus `.glb` bukan `.gltf`
5. Cek file size tidak terlalu besar (< 10MB)

```javascript
// Tambahkan error handling di index.html:
loader.load(
    './assets/models/head.glb',
    (gltf) => { console.log('Model loaded!', gltf); },
    (progress) => { console.log('Loading:', progress); },
    (error) => { console.error('Error:', error); }
);
```

### Problem: Tidak Bisa Upload Gambar

**Solusi:**
1. Cek permission folder `assets/images/` (harus writable)
2. Cek size limit di `php.ini`:
   ```ini
   upload_max_filesize = 2M
   post_max_size = 2M
   ```
3. Restart Apache setelah edit `php.ini`
4. Cek error di browser network tab

### Problem: Session/Login Issues

**Solusi:**
1. Cek `session_start()` ada di semua PHP files yang butuh
2. Clear browser cookies
3. Cek `php.ini` session settings:
   ```ini
   session.save_path = "/tmp"
   session.gc_maxlifetime = 1800
   ```
4. Restart Apache

### Problem: Blank Page / White Screen

**Solusi:**
1. Enable error reporting sementara:
   ```php
   // Tambahkan di awal file PHP:
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```
2. Cek PHP error log di XAMPP/WAMP
3. Cek browser console untuk JavaScript errors
4. Verifikasi semua file PHP syntax correct

### Problem: Port Already in Use

**Solusi untuk Apache (Port 80):**
1. Stop Skype (uses port 80)
2. Stop IIS if installed
3. Change Apache port di `httpd.conf`:
   ```
   Listen 8080
   ```

**Solusi untuk MySQL (Port 3306):**
1. Stop other MySQL instances
2. Change MySQL port di `my.ini`

## 🎯 Testing Checklist

Pastikan semua fitur berfungsi:

- [ ] Landing page load dengan 3D model
- [ ] Button "360° View" berfungsi
- [ ] Button "3D Education" berfungsi
- [ ] Tab navigation berfungsi
- [ ] Login admin berhasil
- [ ] Dashboard muncul dengan stats
- [ ] Edit profile & upload foto berfungsi
- [ ] Add/Edit/Delete project berfungsi
- [ ] Contact form berfungsi
- [ ] View messages di admin panel
- [ ] Logout berfungsi

## 📱 Mobile Testing

Test di berbagai device:
- [ ] Desktop (1920x1080)
- [ ] Laptop (1366x768)
- [ ] Tablet (768x1024)
- [ ] Mobile (375x667)

## 🚀 Deployment to Production

Ketika siap deploy ke hosting:

1. **Backup semua files dan database**
2. **Update `php/config.php` dengan kredensial production**
3. **Disable error display:**
   ```php
   ini_set('display_errors', 0);
   ```
4. **Enable HTTPS redirect di `.htaccess`**
5. **Test semua fitur di production environment**
6. **Setup automated backups**

## 📚 Additional Resources

- Three.js Documentation: https://threejs.org/docs/
- PHP Manual: https://www.php.net/manual/
- MySQL Documentation: https://dev.mysql.com/doc/
- XAMPP Documentation: https://www.apachefriends.org/docs.html

## 💡 Tips

1. **Development**: Gunakan localhost/development database
2. **Testing**: Test di multiple browsers
3. **Backup**: Backup database dan files regularly
4. **Security**: Ganti semua default passwords
5. **Updates**: Keep PHP, MySQL, dan libraries updated
6. **Performance**: Optimize images dan 3D models

## 🆘 Need Help?

Jika masih ada masalah:
1. Cek error log di XAMPP/WAMP
2. Baca dokumentasi di README.md
3. Search error message di Google
4. Ask in PHP/Three.js communities
5. Check Stack Overflow

## ✨ Success!

Jika semua berjalan lancar, Anda sekarang memiliki:
- ✅ Portfolio 3D interaktif yang berfungsi penuh
- ✅ Admin panel untuk manage content
- ✅ Contact form yang terintegrasi
- ✅ Database yang terstruktur dengan baik

**Selamat! Portfolio website Anda sudah siap! 🎉**

---

**Pro Tips:**
- Customize warna dan content sesuai brand Anda
- Tambahkan lebih banyak projects
- Upload 3D model yang unik
- Optimize untuk SEO
- Share di social media!

Happy Coding! 💻✨
