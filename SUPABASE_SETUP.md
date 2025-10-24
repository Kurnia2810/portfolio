# 🚀 Supabase Setup Guide

Panduan lengkap untuk mengonfigurasi project dengan Supabase (PostgreSQL cloud database).

## 📋 Prerequisites

- Akun Supabase (gratis di [supabase.com](https://supabase.com))
- PHP 7.4+ dengan cURL extension
- Web server (Apache/Nginx)

---

## 🔧 Step 1: Setup Supabase Project

### 1.1 Create New Project
1. Login ke [Supabase Dashboard](https://app.supabase.com)
2. Click **"New Project"**
3. Isi detail project:
   - **Name**: Portfolio Project
   - **Database Password**: Buat password yang kuat (simpan dengan aman!)
   - **Region**: Pilih yang terdekat (Southeast Asia recommended)
4. Click **"Create new project"**
5. Tunggu ~2 menit hingga project ready

### 1.2 Get API Keys
1. Di dashboard project, buka **Settings** → **API**
2. Copy credentials berikut:
   - **Project URL** (contoh: `https://xxxxx.supabase.co`)
   - **anon/public key** (Key yang aman untuk frontend)
   - **service_role key** (Key rahasia untuk backend - JANGAN EXPOSE!)

---

## 🗄️ Step 2: Setup Database Schema

### 2.1 Run SQL Schema
1. Di Supabase Dashboard, buka **SQL Editor**
2. Click **"New Query"**
3. Copy seluruh isi file `database_supabase.sql`
4. Paste ke SQL Editor
5. Click **"Run"** atau tekan `Ctrl+Enter`
6. Tunggu hingga selesai (akan membuat 6 tables, functions, triggers, dll)

### 2.2 Verify Tables Created
1. Buka **Table Editor**
2. Pastikan tables berikut ada:
   - ✅ users
   - ✅ profile
   - ✅ project
   - ✅ contact_messages
   - ✅ settings
   - ✅ skills

### 2.3 Insert Sample Data (Optional)
SQL schema sudah include sample data:
- Default admin user: `admin` / `admin123`
- Sample profile data
- Sample projects
- Sample skills

---

## 🪣 Step 3: Setup Storage Bucket

### 3.1 Create Storage Bucket
1. Di Supabase Dashboard, buka **Storage**
2. Click **"Create a new bucket"**
3. Isi detail:
   - **Name**: `portfolio-images`
   - **Public bucket**: ✅ Check this (untuk akses public)
4. Click **"Create bucket"**

### 3.2 Configure Bucket Policies
1. Click bucket **"portfolio-images"**
2. Go to **Policies** tab
3. Pastikan policies berikut ada (jika tidak, buat manual):

**Policy untuk Public Read:**
```sql
CREATE POLICY "Public Access"
ON storage.objects FOR SELECT
USING ( bucket_id = 'portfolio-images' );
```

**Policy untuk Authenticated Upload:**
```sql
CREATE POLICY "Authenticated Upload"
ON storage.objects FOR INSERT
WITH CHECK ( bucket_id = 'portfolio-images' AND auth.role() = 'authenticated' );
```

**Policy untuk Authenticated Update:**
```sql
CREATE POLICY "Authenticated Update"
ON storage.objects FOR UPDATE
USING ( bucket_id = 'portfolio-images' );
```

**Policy untuk Authenticated Delete:**
```sql
CREATE POLICY "Authenticated Delete"
ON storage.objects FOR DELETE
USING ( bucket_id = 'portfolio-images' );
```

---

## ⚙️ Step 4: Configure PHP Application

### 4.1 Update Config File
Edit file `php/config_supabase.php`:

```php
// Ganti dengan credentials Supabase Anda
define('SUPABASE_URL', 'https://xxxxx.supabase.co');
define('SUPABASE_ANON_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...');
define('SUPABASE_SERVICE_KEY', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...');
```

⚠️ **PENTING:**
- Ganti `xxxxx` dengan Project URL Anda
- Ganti `SUPABASE_ANON_KEY` dengan anon key Anda
- Ganti `SUPABASE_SERVICE_KEY` dengan service_role key Anda
- **JANGAN COMMIT** service key ke Git!

### 4.2 Create .env File (Recommended)
Untuk keamanan lebih baik, gunakan `.env` file:

1. Create file `.env` di root project:
```env
SUPABASE_URL=https://xxxxx.supabase.co
SUPABASE_ANON_KEY=your_anon_key_here
SUPABASE_SERVICE_KEY=your_service_key_here
```

2. Update `config_supabase.php` untuk load dari .env:
```php
// Load environment variables
$dotenv = parse_ini_file(__DIR__ . '/../.env');
define('SUPABASE_URL', $dotenv['SUPABASE_URL']);
define('SUPABASE_ANON_KEY', $dotenv['SUPABASE_ANON_KEY']);
define('SUPABASE_SERVICE_KEY', $dotenv['SUPABASE_SERVICE_KEY']);
```

3. Add `.env` ke `.gitignore`:
```
.env
```

---

## 🔐 Step 5: Setup Row Level Security (RLS)

RLS policies sudah dibuat di `database_supabase.sql`, tapi verify:

### 5.1 Check RLS Status
1. Di Supabase Dashboard, buka **Authentication** → **Policies**
2. Pastikan RLS enabled untuk tables:
   - `profile` - Public read
   - `project` - Public read
   - `skills` - Public read
   - `contact_messages` - Public insert

### 5.2 Anonymous Access for Public Tables
Karena website menggunakan anon key untuk public access:
1. Buka **SQL Editor**
2. Run query ini untuk verify policies:

```sql
-- Check RLS policies
SELECT schemaname, tablename, policyname, permissive, roles, cmd, qual 
FROM pg_policies 
WHERE schemaname = 'public';
```

---

## 📝 Step 6: Update Admin Panel Files

### 6.1 Switch to Supabase Version
Update file admin panel untuk menggunakan Supabase:

**admin/dashboard.php:**
```php
// Ganti include
require_once '../php/config_supabase.php';  // Bukan config.php
```

**admin/edit_profile.php:**
```php
// Update form action
<form id="profileForm" action="../php/profile_crud_supabase.php" method="POST">
```

**admin/manage_projects.php:**
```php
// Update CRUD endpoints
fetch('../php/project_crud_supabase.php?action=get')
```

**admin/view_messages.php:**
```php
// Update contact CRUD
fetch('../php/contact_crud_supabase.php', { ... })
```

### 6.2 Update Login Page
**login.html:**
```html
<!-- Update form action -->
<form action="php/login_supabase.php" method="POST">
```

### 6.3 Update Index Page
**index.html:**
```javascript
// Update contact form handler
fetch('php/contact_handler_supabase.php', { ... })

// Update loadProjects function
fetch('php/project_crud_supabase.php?action=get')
```

---

## ✅ Step 7: Testing

### 7.1 Test Database Connection
Create file `test_connection.php`:
```php
<?php
require_once 'php/config_supabase.php';

$result = supabase_query('users', ['limit' => 1]);
if ($result['success']) {
    echo "✅ Connection successful!";
    print_r($result['data']);
} else {
    echo "❌ Connection failed!";
    print_r($result);
}
?>
```

### 7.2 Test Admin Login
1. Buka `login.html`
2. Login dengan:
   - Username: `admin`
   - Password: `admin123`
3. Verify redirect ke dashboard

### 7.3 Test Profile Upload
1. Di dashboard, klik **Edit Profile**
2. Upload foto baru
3. Check di Supabase Storage → portfolio-images
4. Verify foto muncul di website

### 7.4 Test Project CRUD
1. Di dashboard, klik **Manage Projects**
2. Add new project dengan gambar
3. Edit project
4. Delete project
5. Verify semua operasi berhasil

### 7.5 Test Contact Form
1. Buka homepage (index.html)
2. Isi contact form
3. Submit
4. Check di admin → View Messages
5. Mark as read dan delete

---

## 🌍 Step 8: Environment Configuration

### 8.1 Development vs Production
Buat file `php/config_env.php` untuk switch environment:

```php
<?php
// Environment configuration
define('APP_ENV', 'production'); // 'development' or 'production'

if (APP_ENV === 'production') {
    // Use Supabase
    require_once 'config_supabase.php';
    define('USING_SUPABASE', true);
} else {
    // Use local MySQL
    require_once 'config.php';
    define('USING_SUPABASE', false);
}
?>
```

### 8.2 Update All PHP Files
Ganti include di semua file PHP:
```php
// Before
require_once 'config.php';

// After
require_once 'config_env.php';
```

---

## 🚨 Troubleshooting

### Error: "Invalid API key"
**Solution:**
- Verify API keys di `config_supabase.php`
- Pastikan tidak ada extra spaces atau line breaks
- Regenerate keys di Supabase Dashboard jika perlu

### Error: "Failed to upload file"
**Solution:**
1. Check bucket name: `portfolio-images`
2. Verify bucket adalah public
3. Check storage policies (Step 3.2)
4. Verify file size < 5MB (sesuai validation)

### Error: "Connection refused"
**Solution:**
- Verify SUPABASE_URL benar (harus `https://`)
- Check internet connection
- Verify Supabase project is active (not paused)

### Error: "Permission denied"
**Solution:**
- Check RLS policies (Step 5)
- Verify anon key digunakan untuk public access
- Verify service key digunakan untuk admin operations

### Database queries return empty
**Solution:**
1. Check data exists di Table Editor
2. Verify RLS policies allow read
3. Run sample data insert dari `database_supabase.sql`

### Images not loading from Storage
**Solution:**
1. Check bucket is public
2. Verify file uploaded successfully di Storage
3. Check URL format: `{SUPABASE_URL}/storage/v1/object/public/portfolio-images/{filename}`
4. Verify browser can access URL directly

---

## 📊 Performance Optimization

### Enable Connection Pooling
Di Supabase Dashboard → **Settings** → **Database**:
- Connection pooling: ✅ Enable
- Mode: Transaction (recommended untuk PHP)

### Add Database Indexes
Indexes sudah included di `database_supabase.sql`:
- `project(status, created_at)`
- `contact_messages(status, created_at)`
- `skills(category)`

### Enable Caching
Update PHP files untuk cache query results:
```php
// Cache profile query for 5 minutes
$cache_key = 'profile_data';
$cache_ttl = 300;

if ($cached = apcu_fetch($cache_key)) {
    echo json_encode(['success' => true, 'data' => $cached]);
    exit;
}

$result = supabase_query('profile');
if ($result['success']) {
    apcu_store($cache_key, $result['data'], $cache_ttl);
}
```

---

## 🔒 Security Best Practices

### 1. Never Expose Service Key
❌ **DON'T:**
```javascript
// NEVER do this in frontend!
const serviceKey = 'eyJhbG...';
```

✅ **DO:**
```php
// Only use in backend PHP
define('SUPABASE_SERVICE_KEY', 'eyJhbG...');
```

### 2. Validate All Input
```php
// Always clean and validate
$email = clean_input($_POST['email']);
if (!is_valid_email($email)) {
    die('Invalid email');
}
```

### 3. Use Prepared Statements
Supabase REST API automatically escapes values, tapi tetap validate:
```php
if (!is_valid_uuid($id)) {
    die('Invalid ID format');
}
```

### 4. Enable HTTPS
- Supabase sudah HTTPS by default
- Untuk production, enable HTTPS di web server

### 5. Rate Limiting
Configure di Supabase Dashboard → **Settings** → **API**:
- Rate limiting: ✅ Enable
- Requests per second: 100 (adjust sesuai needs)

---

## 🚀 Deployment to Production

### 1. Update Environment Variables
```php
// Production config
define('APP_ENV', 'production');
define('DEBUG_MODE', false);
```

### 2. Enable Error Logging
```php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/path/to/php-errors.log');
```

### 3. Setup Backup
Di Supabase Dashboard → **Settings** → **Database**:
- Daily backups: ✅ Enable
- Retention: 7 days (free tier)

### 4. Monitor Usage
Dashboard → **Settings** → **Usage**:
- Check database size
- Monitor API requests
- Track storage usage

---

## 📚 Additional Resources

### Supabase Documentation
- [Official Docs](https://supabase.com/docs)
- [REST API Reference](https://supabase.com/docs/reference/javascript/rest)
- [Storage Guide](https://supabase.com/docs/guides/storage)

### PHP Integration
- [cURL Documentation](https://www.php.net/manual/en/book.curl.php)
- [JSON Handling](https://www.php.net/manual/en/book.json.php)

### Community
- [Supabase Discord](https://discord.supabase.com)
- [GitHub Discussions](https://github.com/supabase/supabase/discussions)

---

## 💡 Tips & Tricks

### 1. Use Supabase CLI
Install untuk development:
```bash
npm install -g supabase
supabase login
supabase link --project-ref xxxxx
```

### 2. Database Migrations
```bash
supabase db pull  # Pull schema dari cloud
supabase db push  # Push local changes
```

### 3. Local Development
```bash
supabase start    # Start local Supabase
# Update config untuk local:
define('SUPABASE_URL', 'http://localhost:54321');
```

### 4. Real-time Subscriptions (Future)
Supabase supports real-time, bisa ditambahkan nanti:
```javascript
const subscription = supabase
  .from('project')
  .on('INSERT', payload => {
    console.log('New project!', payload);
  })
  .subscribe();
```

---

## ✅ Checklist

Setup completion checklist:

- [ ] Supabase project created
- [ ] API keys copied dan configured
- [ ] Database schema executed (database_supabase.sql)
- [ ] Tables verified (6 tables)
- [ ] Storage bucket created (portfolio-images)
- [ ] Storage policies configured
- [ ] RLS policies enabled
- [ ] PHP config updated (config_supabase.php)
- [ ] Admin panel files updated
- [ ] Login page updated
- [ ] Index page updated
- [ ] Database connection tested
- [ ] Admin login tested
- [ ] Profile upload tested
- [ ] Project CRUD tested
- [ ] Contact form tested
- [ ] .env file created (optional)
- [ ] .gitignore updated
- [ ] Error logging configured
- [ ] HTTPS enabled
- [ ] Backup configured

---

## 📞 Support

Jika ada masalah:
1. Check troubleshooting section
2. Verify semua steps dilakukan
3. Check Supabase Dashboard logs
4. Check browser console errors
5. Check PHP error logs

**Selamat! Project Anda sekarang menggunakan Supabase! 🎉**
