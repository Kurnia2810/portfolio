# 🚀 Quick Start Guide

Get your 3D Portfolio up and running in minutes!

## 🎯 Choose Your Setup

### Option 1: XAMPP + MySQL ⚡ RECOMMENDED
Perfect untuk local development dengan Windows.

**Time**: ~15 minutes

**📚 Full Guide**: [XAMPP_SETUP.md](XAMPP_SETUP.md)

**Quick Steps:**

1. **Install XAMPP**
   - Download dari [apachefriends.org](https://www.apachefriends.org)
   - Install ke `C:\xampp`
   - Start Apache & MySQL

2. **Setup Database**
   - Buka `http://localhost/phpmyadmin`
   - Create database: `portfolio_db`
   - Import file: `database.sql`

3. **Copy Project**
   - Copy folder ke: `C:\xampp\htdocs\portfolio\`
   - Create folders: `assets/images/uploads/`, `profile/`, `projects/`

4. **Configure**
   - Edit `php/config.php`:
     ```php
     define('DB_PASSWORD', ''); // Kosong untuk XAMPP default
     ```

5. **Test**
   - Open: `http://localhost/portfolio/index.html`
   - Login: `http://localhost/portfolio/login.html`
   - Username: `admin`, Password: `admin123`

✅ **Done! Portfolio running di XAMPP!**

---

### Option 2: Local Development (Command Line) ⚡ ALTERNATIVE
Jika tidak pakai XAMPP, bisa pakai MySQL terpisah.

**Time**: ~10 minutes

1. **Setup Database**
   ```bash
   # Import database
   mysql -u root -p < database.sql
   ```

2. **Update PHP Config**
   Edit `php/config.php` dengan database credentials Anda.

3. **Start Server**
   ```bash
   # Using PHP built-in server
   php -S localhost:8000
   ```

4. **Login**
   - Open: `http://localhost:8000/login.html`
   - Username: `admin`
   - Password: `admin123`

✅ **Done! Your portfolio is running locally!**

---

### Option 2: Cloud Production (Supabase) ☁️ RECOMMENDED
Perfect untuk production deployment dan cloud hosting.

**Time**: ~30 minutes

Follow lengkap di **[SUPABASE_SETUP.md](SUPABASE_SETUP.md)**

**Quick Summary:**
1. Create Supabase project
2. Run `database_supabase.sql`
3. Create storage bucket `portfolio-images`
4. Copy API keys ke `php/config_supabase.php`
5. Update `php/config_env.php`: `APP_ENV='production'`
6. Test connection

✅ **Done! Your portfolio is cloud-ready!**

---

## 📁 Project Structure

```
projek/
├── index.html              # Main landing page (3D model)
├── login.html              # Admin login page
│
├── admin/                  # Admin Panel
│   ├── dashboard.php       # Admin dashboard
│   ├── edit_profile.php    # Edit profile & upload photo
│   ├── manage_projects.php # CRUD projects
│   └── view_messages.php   # View contact messages
│
├── php/                    # Backend Logic
│   ├── config.php          # MySQL config
│   ├── config_supabase.php # Supabase config
│   ├── config_env.php      # Environment switcher
│   ├── login.php           # MySQL login
│   ├── login_supabase.php  # Supabase login
│   ├── logout.php          # Logout handler
│   ├── profile_crud.php    # MySQL profile CRUD
│   ├── profile_crud_supabase.php
│   ├── project_crud.php    # MySQL project CRUD
│   ├── project_crud_supabase.php
│   ├── contact_handler.php # MySQL contact form
│   ├── contact_handler_supabase.php
│   ├── contact_crud.php    # MySQL message management
│   └── contact_crud_supabase.php
│
├── assets/
│   ├── models/
│   │   └── head.glb        # 3D head model
│   └── images/             # Uploaded images
│
├── js/
│   ├── main.js             # Three.js initialization
│   └── three.min.js        # Three.js library
│
├── database.sql            # MySQL schema
├── database_supabase.sql   # PostgreSQL schema
├── .env.example            # Environment template
└── .gitignore              # Git ignore rules
```

---

## 🔄 Switch Between MySQL & Supabase

Edit `php/config_env.php`:

```php
// For Local MySQL
define('APP_ENV', 'development');

// For Cloud Supabase
define('APP_ENV', 'production');
```

That's it! The app automatically switches backends.

---

## 🎨 Features Overview

### Public Features
- ✨ **3D Interactive Landing**: Animated head model dengan Three.js
- 📚 **Education Section**: Timeline pendidikan
- 💼 **Portfolio Gallery**: Grid projects dengan filter
- 📧 **Contact Form**: Direct message ke admin
- 📱 **Responsive Design**: Mobile-friendly

### Admin Features
- 🔐 **Secure Login**: Session-based authentication
- 👤 **Profile Management**: Edit bio, nama, upload foto
- 📁 **Project CRUD**: Create, Read, Update, Delete projects
- 💬 **Message Management**: View & reply contact messages
- 📊 **Dashboard Stats**: Quick overview

---

## 🧪 Testing Your Setup

### 1. Test Frontend
```bash
# Open in browser
http://localhost:8000/index.html

# Should see:
✅ 3D head model rotating
✅ Tab navigation (Education | Portfolio | Contact)
✅ Portfolio projects loading
✅ Contact form working
```

### 2. Test Admin Login
```bash
# Open
http://localhost:8000/login.html

# Login with:
Username: admin
Password: admin123

# Should redirect to:
✅ Dashboard with stats
✅ Menu items visible
```

### 3. Test Profile Upload
```
Dashboard → Edit Profile → Upload Photo → Save
✅ Photo uploads successfully
✅ Shows in dashboard
✅ Shows on public profile
```

### 4. Test Project CRUD
```
Dashboard → Manage Projects
→ Add New Project (with image)
→ Edit Project
→ Delete Project
✅ All operations work
✅ Images upload correctly
```

### 5. Test Contact Form
```
Homepage → Contact Tab → Fill Form → Submit
✅ Success message shows
✅ Admin can see message in "View Messages"
```

---

## 🔧 Troubleshooting

### 3D Model Not Loading
**Problem**: Black screen or "Failed to load" error

**Solutions**:
```javascript
// Check file path in main.js
const modelPath = './assets/models/head.glb'; // Must be correct

// Check browser console for errors
// Press F12 → Console tab

// Verify file exists
ls assets/models/head.glb
```

### Database Connection Failed
**Problem**: "Connection refused" atau "Access denied"

**Solutions**:
```php
// For MySQL: Check php/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'portfolio_db');
define('DB_USER', 'root');
define('DB_PASSWORD', ''); // Your MySQL password

// Test connection
php -r "mysqli_connect('localhost', 'root', '', 'portfolio_db') or die('Failed');"
```

### Upload Fails
**Problem**: Images won't upload

**Solutions**:
```bash
# Check folder permissions
chmod 755 assets/images/
chmod 755 assets/images/uploads/

# Check PHP upload settings in php.ini
upload_max_filesize = 10M
post_max_size = 10M
file_uploads = On

# Verify upload folder exists
mkdir -p assets/images/uploads
mkdir -p assets/images/profile
mkdir -p assets/images/projects
```

### Admin Can't Login
**Problem**: Login redirects back or "Invalid credentials"

**Solutions**:
```sql
-- Check if admin user exists
SELECT * FROM users WHERE username = 'admin';

-- Reset admin password
UPDATE users 
SET password = '$2y$10$YourHashedPassword' 
WHERE username = 'admin';

-- Or re-run database.sql to recreate
mysql -u root -p portfolio_db < database.sql
```

### Supabase Connection Failed
**Problem**: 401 Unauthorized atau Connection error

**Solutions**:
```php
// Verify API keys in config_supabase.php
define('SUPABASE_URL', 'https://xxxxx.supabase.co');
define('SUPABASE_ANON_KEY', 'eyJ...'); // Check for typos

// Test with curl
curl https://xxxxx.supabase.co/rest/v1/users \
  -H "apikey: YOUR_ANON_KEY"

// Should return data, not error
```

---

## 📊 Default Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Email**: `admin@portfolio.com`

⚠️ **IMPORTANT**: Change these in production!

```sql
-- Change admin password in database
UPDATE users 
SET password = '$2y$10$NewHashedPassword' 
WHERE username = 'admin';
```

---

## 🎯 Next Steps

After basic setup:

1. **Customize Content**
   - Edit profile info in dashboard
   - Add your real projects
   - Update education section in `index.html`

2. **Customize Design**
   - Modify colors in CSS
   - Change 3D model (replace `head.glb`)
   - Update layout as needed

3. **Add Features**
   - Blog system
   - Skills/tech stack section
   - Testimonials
   - Analytics integration

4. **Deploy to Production**
   - Setup Supabase (see SUPABASE_SETUP.md)
   - Configure custom domain
   - Enable HTTPS
   - Setup backups

---

## 📚 Documentation

- **[README.md](README.md)** - Complete feature documentation
- **[SUPABASE_SETUP.md](SUPABASE_SETUP.md)** - Supabase cloud setup
- **[INSTALLATION.md](INSTALLATION.md)** - Detailed installation guide
- **[CHANGELOG.md](CHANGELOG.md)** - Version history
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Contribution guidelines

---

## 💡 Common Tasks

### Add New Project
```
1. Login to admin
2. Dashboard → Manage Projects
3. Click "Add New Project"
4. Fill form + upload image
5. Save
```

### Change Profile Photo
```
1. Login to admin
2. Dashboard → Edit Profile
3. Choose file → Upload
4. Save
```

### View Contact Messages
```
1. Login to admin
2. Dashboard → View Messages
3. Mark as read / Delete
```

### Backup Database
```bash
# MySQL
mysqldump -u root -p portfolio_db > backup.sql

# Supabase
# Automatic daily backups in Dashboard
# Or use Supabase CLI:
supabase db dump -f backup.sql
```

---

## 🆘 Need Help?

### Check Logs
```bash
# PHP errors
tail -f logs/php-errors.log

# Apache errors
tail -f /var/log/apache2/error.log

# Browser console
F12 → Console tab
```

### Debug Mode
```php
// Enable in config_env.php
define('DEBUG_MODE', true);

// Shows detailed errors
```

### Community Support
- Open issue on GitHub
- Check Supabase Discord
- Review documentation

---

## ✅ Setup Checklist

- [ok ] Database created (MySQL or Supabase)
- [ok ] Schema imported (database.sql or database_supabase.sql)
- [ ] Config files updated (php/config*.php)
- [ ] Environment configured (.env or config_env.php)
- [ ] Upload folders created with permissions
- [ ] Web server running
- [ ] 3D model loads on homepage
- [ ] Admin login works
- [ ] Profile edit works
- [ ] Project CRUD works
- [ ] Contact form works
- [ ] Images upload successfully
- [ ] Changed default admin password
- [ ] Reviewed security settings

---

**🎉 Congratulations! Your 3D Portfolio is ready!**

Start customizing and make it your own! 🚀
