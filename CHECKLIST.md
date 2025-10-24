# ✅ Setup Checklist

Use this checklist untuk memastikan project setup dengan benar.

---

## 📋 Local Development Setup (MySQL)

### Step 1: Database Setup
- [ ] MySQL/MariaDB installed dan running
- [ ] Created database: `portfolio_db`
- [ ] Imported `database.sql` successfully
- [ ] Default admin user exists (username: `admin`)
- [ ] Sample data loaded (profile, projects, skills)

### Step 2: PHP Configuration
- [ ] PHP 7.4+ installed
- [ ] cURL extension enabled (`php -m | grep curl`)
- [ ] `php/config.php` updated dengan database credentials
- [ ] Tested database connection

### Step 3: File Permissions
- [ ] Created `assets/images/uploads/` folder
- [ ] Created `assets/images/profile/` folder
- [ ] Created `assets/images/projects/` folder
- [ ] Set writable permissions (755 or 775)

### Step 4: Environment Config
- [ ] Copied `.env.example` to `.env` (optional)
- [ ] Set `APP_ENV='development'` in `php/config_env.php`
- [ ] Set `DEBUG_MODE=true` for development

### Step 5: Testing
- [ ] Web server running (Apache/Nginx or `php -S localhost:8000`)
- [ ] Homepage loads: `http://localhost:8000/index.html`
- [ ] 3D head model renders correctly
- [ ] Login page works: `http://localhost:8000/login.html`
- [ ] Admin login successful (admin/admin123)
- [ ] Dashboard displays correctly
- [ ] Profile edit works
- [ ] Project CRUD works
- [ ] Contact form submits successfully
- [ ] Images upload correctly

---

## ☁️ Supabase Production Setup

### Step 1: Supabase Project
- [ ] Signed up at [supabase.com](https://supabase.com)
- [ ] Created new project
- [ ] Project is active (not paused)
- [ ] Noted Project URL
- [ ] Noted anon/public key
- [ ] Noted service_role key (**KEEP SECRET!**)

### Step 2: Database Schema
- [ ] Opened SQL Editor in Supabase Dashboard
- [ ] Copied entire `database_supabase.sql`
- [ ] Executed SQL query successfully
- [ ] Verified 6 tables created:
  - [ ] users
  - [ ] profile
  - [ ] project
  - [ ] contact_messages
  - [ ] settings
  - [ ] skills
- [ ] Verified functions created:
  - [ ] update_updated_at_column()
  - [ ] get_dashboard_stats()
  - [ ] search_projects()
- [ ] Verified views created:
  - [ ] recent_projects
  - [ ] unread_messages_count
  - [ ] dashboard_stats
- [ ] Sample data inserted (default admin user exists)

### Step 3: Storage Bucket
- [ ] Opened Storage in Supabase Dashboard
- [ ] Created bucket: `portfolio-images`
- [ ] Set bucket to Public
- [ ] Configured bucket policies:
  - [ ] Public Access (SELECT)
  - [ ] Authenticated Upload (INSERT)
  - [ ] Authenticated Update (UPDATE)
  - [ ] Authenticated Delete (DELETE)
- [ ] Tested bucket access

### Step 4: Row Level Security
- [ ] Verified RLS enabled on tables
- [ ] Verified policies exist:
  - [ ] profile: Public read access
  - [ ] project: Public read access
  - [ ] skills: Public read access
  - [ ] contact_messages: Public insert access
- [ ] Tested anon key access

### Step 5: PHP Configuration
- [ ] Updated `php/config_supabase.php`:
  - [ ] SUPABASE_URL set correctly
  - [ ] SUPABASE_ANON_KEY set correctly
  - [ ] SUPABASE_SERVICE_KEY set correctly (**NO TYPOS!**)
- [ ] Set `APP_ENV='production'` in `php/config_env.php`
- [ ] Set `DEBUG_MODE=false` for production
- [ ] Created `.env` file (optional but recommended)
- [ ] Added `.env` to `.gitignore`

### Step 6: Update Frontend
- [ ] Updated `admin/dashboard.php` to use Supabase config
- [ ] Updated `admin/edit_profile.php` form action to `_supabase.php`
- [ ] Updated `admin/manage_projects.php` endpoints to `_supabase.php`
- [ ] Updated `admin/view_messages.php` endpoints to `_supabase.php`
- [ ] Updated `login.html` form action to `login_supabase.php`
- [ ] Updated `index.html` contact form to `contact_handler_supabase.php`
- [ ] Updated `index.html` loadProjects() to `project_crud_supabase.php`

### Step 7: Connection Testing
- [ ] Created test file `test_connection.php`
- [ ] Tested Supabase connection
- [ ] Query returned data successfully
- [ ] No 401 Unauthorized errors
- [ ] No connection timeout errors

### Step 8: Feature Testing
- [ ] Homepage loads without errors
- [ ] 3D model renders
- [ ] Projects load from Supabase
- [ ] Contact form submits to Supabase
- [ ] Admin login works with Supabase
- [ ] Dashboard stats display correctly
- [ ] Profile edit works
- [ ] Profile photo uploads to Storage bucket
- [ ] Profile photo displays correctly
- [ ] Project CRUD works:
  - [ ] Create project with image
  - [ ] View project list
  - [ ] Edit project
  - [ ] Update project image
  - [ ] Delete project (and image)
- [ ] Contact messages display
- [ ] Mark message as read works
- [ ] Delete message works
- [ ] Logout redirects correctly

### Step 9: Browser Testing
- [ ] No console errors (F12 → Console)
- [ ] No 404 errors (Network tab)
- [ ] No CORS errors
- [ ] Images load from Supabase Storage
- [ ] API responses are JSON
- [ ] Success/error messages display

---

## 🌐 Production Deployment

### Pre-Deployment
- [ ] All local/Supabase tests passed
- [ ] Default admin password changed
- [ ] Sensitive credentials not in Git
- [ ] `.env` file excluded from Git
- [ ] `.gitignore` configured properly
- [ ] Code reviewed for security issues
- [ ] Database backup created

### Deployment (Choose One)

#### Option A: cPanel/Shared Hosting
- [ ] Uploaded files via FTP/File Manager
- [ ] Extracted files to `public_html/`
- [ ] Set file permissions (755 for folders, 644 for files)
- [ ] Updated `config_supabase.php` with credentials
- [ ] Verified `.htaccess` loaded
- [ ] Tested domain access

#### Option B: VPS/Cloud Server
- [ ] Server provisioned (Ubuntu/Debian/CentOS)
- [ ] Apache/Nginx installed
- [ ] PHP 7.4+ installed
- [ ] cURL extension installed
- [ ] Files uploaded via SSH/Git
- [ ] Virtual host configured
- [ ] Folder permissions set (www-data owner)
- [ ] Firewall configured (allow HTTP/HTTPS)
- [ ] Domain DNS pointed to server IP

### SSL Certificate
- [ ] SSL certificate installed (Let's Encrypt or paid)
- [ ] HTTPS working correctly
- [ ] HTTP → HTTPS redirect configured
- [ ] Mixed content warnings resolved

### Security Hardening
- [ ] `.env` file secured (chmod 600)
- [ ] PHP errors hidden (display_errors = Off)
- [ ] Error logging enabled
- [ ] Directory listing disabled (Options -Indexes)
- [ ] Sensitive files hidden (.htaccess rules)
- [ ] Admin directory protected (optional: HTTP auth)
- [ ] Rate limiting configured
- [ ] CSP headers set
- [ ] XSS protection headers set

### Performance
- [ ] Gzip compression enabled
- [ ] Browser caching configured
- [ ] Images optimized
- [ ] Apache modules enabled (mod_expires, mod_deflate)
- [ ] Database queries optimized
- [ ] Tested page load speed (<3s)

### Monitoring
- [ ] Uptime monitor configured (UptimeRobot, etc.)
- [ ] Error logging working
- [ ] Log rotation configured
- [ ] Backup system configured (daily/weekly)
- [ ] Analytics installed (Google Analytics, optional)

### Final Testing
- [ ] Homepage loads on production domain
- [ ] 3D model renders correctly
- [ ] All images load
- [ ] Admin login works
- [ ] All CRUD operations work
- [ ] Contact form works
- [ ] Mobile responsive (test on phone)
- [ ] Cross-browser tested (Chrome, Firefox, Safari, Edge)
- [ ] Lighthouse score >90 (performance, accessibility, SEO)

---

## 🔒 Security Checklist

### Credentials
- [ ] Admin password changed from default
- [ ] Strong password used (8+ chars, mixed case, numbers, symbols)
- [ ] Supabase service key never exposed to frontend
- [ ] `.env` file in `.gitignore`
- [ ] API keys not committed to Git

### Input Validation
- [ ] All user input sanitized (`clean_input()`)
- [ ] Email validation on contact form
- [ ] UUID validation for all IDs
- [ ] File upload validation (type, size)
- [ ] XSS prevention (htmlspecialchars)

### Session Security
- [ ] Session started securely
- [ ] Session timeout configured
- [ ] Logout destroys session
- [ ] No session fixation vulnerabilities

### File Upload Security
- [ ] File type whitelist enforced
- [ ] File size limits enforced (5MB)
- [ ] Files validated before upload
- [ ] Uploaded files not executable

### Database Security
- [ ] Parameterized queries (Supabase REST API)
- [ ] No SQL injection vulnerabilities
- [ ] RLS policies configured correctly
- [ ] Least privilege access (anon key for public)

---

## 📊 Performance Checklist

### Frontend
- [ ] Minified JavaScript (optional)
- [ ] Minified CSS (optional)
- [ ] Images compressed
- [ ] 3D model optimized (head.glb < 5MB)
- [ ] Lazy loading implemented (optional)

### Backend
- [ ] Database indexed (created in schema)
- [ ] Query optimization (SELECT only needed columns)
- [ ] Caching considered (optional: APCu, Redis)
- [ ] Connection pooling enabled (Supabase)

### Server
- [ ] Gzip compression enabled
- [ ] Browser caching enabled (1 year for images)
- [ ] HTTP/2 enabled (if available)
- [ ] CDN considered (optional: Cloudflare)

---

## 📱 Mobile Testing Checklist

- [ ] Tested on iPhone (Safari)
- [ ] Tested on Android (Chrome)
- [ ] Touch events work (3D model rotation)
- [ ] Forms easy to fill on mobile
- [ ] Buttons large enough to tap
- [ ] Text readable without zooming
- [ ] Images scale correctly
- [ ] No horizontal scrolling
- [ ] Page loads fast on 4G

---

## 🐛 Troubleshooting Checklist

If something doesn't work:

### Database Issues
- [ ] Checked PHP error log
- [ ] Verified database credentials
- [ ] Tested database connection manually
- [ ] Verified tables exist
- [ ] Checked Supabase project is active

### File Upload Issues
- [ ] Checked folder permissions
- [ ] Verified PHP upload settings (upload_max_filesize)
- [ ] Checked file size (<5MB)
- [ ] Verified file type allowed
- [ ] Checked Supabase Storage bucket exists

### Authentication Issues
- [ ] Verified admin user exists in database
- [ ] Checked password hash correct
- [ ] Verified session started
- [ ] Checked cookie settings

### 3D Model Issues
- [ ] Verified `head.glb` exists in `assets/models/`
- [ ] Checked browser console for errors
- [ ] Verified Three.js library loaded
- [ ] Tested in different browser

### API Issues
- [ ] Checked network tab for errors
- [ ] Verified endpoint URLs correct
- [ ] Verified API keys correct (no typos)
- [ ] Checked CORS settings
- [ ] Verified Supabase project not paused

---

## 📈 Optimization Checklist (Optional)

### Advanced Features
- [ ] Implement caching layer
- [ ] Add image CDN
- [ ] Enable HTTP/2 Server Push
- [ ] Implement service worker (PWA)
- [ ] Add real-time updates (Supabase Realtime)
- [ ] Implement search functionality
- [ ] Add pagination for projects
- [ ] Create admin activity logs
- [ ] Add email notifications
- [ ] Implement 2FA for admin

### SEO
- [ ] Meta tags added (title, description)
- [ ] Open Graph tags added (social sharing)
- [ ] Sitemap.xml created
- [ ] Robots.txt created
- [ ] Schema.org markup added
- [ ] Page speed optimized

---

## 🎉 Launch Checklist

Final checks before going live:

- [ ] ✅ All features tested and working
- [ ] ✅ No console errors
- [ ] ✅ Mobile responsive verified
- [ ] ✅ SSL certificate active
- [ ] ✅ Default passwords changed
- [ ] ✅ Error logging enabled
- [ ] ✅ Backups configured
- [ ] ✅ Monitoring active
- [ ] ✅ Performance acceptable (<3s load)
- [ ] ✅ Cross-browser tested
- [ ] ✅ Security hardened
- [ ] ✅ Documentation reviewed
- [ ] ✅ Team trained on admin panel
- [ ] ✅ Support plan in place

---

## 📞 Need Help?

Check these resources:

1. **[QUICKSTART.md](QUICKSTART.md)** - Fast setup guide
2. **[SUPABASE_SETUP.md](SUPABASE_SETUP.md)** - Supabase detailed setup
3. **[DEPLOYMENT.md](DEPLOYMENT.md)** - Production deployment
4. **[API_REFERENCE.md](API_REFERENCE.md)** - API documentation
5. **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** - Complete overview

---

**When all checkboxes are ✅, you're ready to launch! 🚀**
