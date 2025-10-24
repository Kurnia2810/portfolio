# ⚡ Quick Supabase Setup

Project sudah dikonfigurasi untuk Supabase! Ikuti langkah mudah ini.

---

## ✅ Status Configuration

**Environment**: ✅ Set to **PRODUCTION** (Supabase mode)  
**Files**: ✅ All files updated to use `_supabase.php` versions  

---

## 🚀 Setup Steps (15 minutes)

### Step 1: Create Supabase Project (5 min)

1. **Go to** [supabase.com](https://supabase.com)
2. **Sign up/Login** dengan email atau GitHub
3. **Click** "New Project"
4. **Fill in**:
   - Name: `Portfolio Project`
   - Database Password: `[create strong password]`
   - Region: `Southeast Asia (Singapore)` ← recommended
5. **Click** "Create new project"
6. **Wait** ~2 minutes untuk project ready

---

### Step 2: Get API Keys (2 min)

1. **Go to** Settings (gear icon) → **API**
2. **Copy** these 3 values:
   - **Project URL**: `https://xxxxx.supabase.co`
   - **anon/public key**: `eyJhbGciOiJI...` (starts with eyJ)
   - **service_role key**: `eyJhbGciOiJI...` (longer, SECRET!)

3. **Update** `php/config_supabase.php`:
   ```php
   define('SUPABASE_URL', 'https://xxxxx.supabase.co'); // Your URL
   define('SUPABASE_ANON_KEY', 'eyJ...'); // Your anon key
   define('SUPABASE_SERVICE_KEY', 'eyJ...'); // Your service key
   ```

---

### Step 3: Import Database (3 min)

1. **Go to** SQL Editor (left sidebar)
2. **Click** "New Query"
3. **Open** file `database_supabase.sql` di VS Code
4. **Copy ALL** content (Ctrl+A, Ctrl+C)
5. **Paste** ke Supabase SQL Editor
6. **Click** "Run" atau tekan `Ctrl+Enter`
7. **Wait** for success message

8. **Verify** - Go to **Table Editor**:
   - ✅ users
   - ✅ profile  
   - ✅ project
   - ✅ contact_messages
   - ✅ settings
   - ✅ skills

---

### Step 4: Create Storage Bucket (2 min)

1. **Go to** Storage (left sidebar)
2. **Click** "Create a new bucket"
3. **Fill in**:
   - Name: `portfolio-images`
   - Public bucket: ✅ **CHECK THIS!**
4. **Click** "Create bucket"

5. **Set Policies** (if not auto-created):
   - Go to bucket → Policies tab
   - Add policy: "Allow public read"
   - Add policy: "Allow authenticated upload"

---

### Step 5: Test Connection (3 min)

1. **Open browser** → `http://localhost/portfolio/test_supabase.php`

2. **Check results**:
   - ✅ Configuration: All green
   - ✅ API Connection: Success
   - ✅ Storage: Bucket found

3. **If all ✅ GREEN** → You're ready!

4. **If ❌ RED**:
   - Check API keys (no typos)
   - Check database imported
   - Check bucket created

---

## 🎯 Quick Test

### Test 1: Homepage
```
http://localhost/portfolio/index.html
```
- [ ] 3D model loads
- [ ] Projects section works
- [ ] Contact form submits

### Test 2: Admin Login
```
http://localhost/portfolio/login.html
```
- [ ] Login with: `admin` / `admin123`
- [ ] Redirects to dashboard

### Test 3: Upload Image
- [ ] Go to Edit Profile
- [ ] Upload photo
- [ ] Check Storage bucket in Supabase Dashboard

---

## 🔧 Troubleshooting

### ❌ "Connection Failed"
**Solution**:
1. Check SUPABASE_URL format: `https://xxxxx.supabase.co`
2. No spaces or line breaks in keys
3. Check internet connection
4. Verify project not paused

### ❌ "Table not found"
**Solution**:
1. Re-run `database_supabase.sql`
2. Check SQL Editor for errors
3. Verify 6 tables exist

### ❌ "Upload failed"
**Solution**:
1. Verify bucket name: `portfolio-images`
2. Check bucket is PUBLIC
3. Verify storage policies

### ❌ "Unauthorized"
**Solution**:
1. Check ANON_KEY is correct
2. Check SERVICE_KEY is correct
3. Regenerate keys if needed

---

## 📊 File Summary

**Files now using Supabase:**
- ✅ `php/config_env.php` → APP_ENV = 'production'
- ✅ `login.html` → login_supabase.php
- ✅ `index.html` → project_crud_supabase.php, contact_handler_supabase.php
- ✅ `admin/dashboard.php` → Uses config_env.php
- ✅ `admin/edit_profile.php` → profile_crud_supabase.php
- ✅ `admin/manage_projects.php` → project_crud_supabase.php
- ✅ `admin/view_messages.php` → contact_crud_supabase.php

**Database:**
- ✅ Schema: `database_supabase.sql` (PostgreSQL)
- ✅ Storage: `portfolio-images` bucket

---

## 🎉 Success Checklist

- [ ] Supabase project created
- [ ] API keys copied to config_supabase.php
- [ ] database_supabase.sql imported (6 tables)
- [ ] Storage bucket created (portfolio-images)
- [ ] test_supabase.php shows all green
- [ ] Homepage loads projects
- [ ] Admin login works
- [ ] Profile upload works
- [ ] Contact form works

---

## 📚 Next Steps

After setup complete:

1. **Change admin password** (via phpMyAdmin or Supabase Dashboard)
2. **Add your content** (profile, projects)
3. **Test all features** thoroughly
4. **Deploy** (optional - see DEPLOYMENT.md)

---

## 🆘 Need Help?

### Test Your Setup
Run: `http://localhost/portfolio/test_supabase.php`

### Detailed Guide
Read: [SUPABASE_SETUP.md](SUPABASE_SETUP.md)

### API Reference
Read: [API_REFERENCE.md](API_REFERENCE.md)

---

**Total Time**: ~15 minutes  
**Difficulty**: Medium  
**Result**: Cloud-ready portfolio! ☁️🚀

---

*Jika semua checklist ✅, project Anda sudah running dengan Supabase!*
