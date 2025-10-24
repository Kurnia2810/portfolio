# 🌐 Deployment Guide

Complete guide untuk deploy 3D Portfolio ke production server.

---

## 📋 Pre-Deployment Checklist

Sebelum deploy, pastikan:

- [ ] Local testing complete dan berhasil
- [ ] Supabase project sudah setup (jika pakai Supabase)
- [ ] API keys tersimpan dengan aman
- [ ] Default password sudah diganti
- [ ] .env file dikonfigurasi untuk production
- [ ] Backup database tersedia
- [ ] Domain name sudah siap (optional)

---

## 🚀 Deployment Options

### Option 1: Traditional Hosting (cPanel/Shared Hosting)
### Option 2: VPS/Cloud Server (DigitalOcean, AWS, etc.)
### Option 3: Vercel/Netlify (Static + Serverless)

---

## 📦 Option 1: cPanel/Shared Hosting

### Step 1: Prepare Files

1. **Set Environment to Production**
   ```php
   // php/config_env.php
   define('APP_ENV', 'production');
   define('DEBUG_MODE', false);
   ```

2. **Configure Supabase Credentials**
   ```php
   // php/config_supabase.php
   define('SUPABASE_URL', 'https://your-project.supabase.co');
   define('SUPABASE_ANON_KEY', 'your_anon_key');
   define('SUPABASE_SERVICE_KEY', 'your_service_key');
   ```

3. **Create .env File** (optional but recommended)
   ```env
   APP_ENV=production
   SUPABASE_URL=https://your-project.supabase.co
   SUPABASE_ANON_KEY=your_key
   SUPABASE_SERVICE_KEY=your_secret_key
   ```

4. **Compress Project**
   ```bash
   # Exclude unnecessary files
   zip -r portfolio.zip . -x "*.git*" "node_modules/*" ".env" "*.log"
   ```

### Step 2: Upload to cPanel

1. Login ke cPanel
2. Go to **File Manager**
3. Navigate to `public_html/` folder
4. Upload `portfolio.zip`
5. Extract archive

### Step 3: Configure Database

**Option A: Use Supabase (Recommended)**
- No additional setup needed!
- Database already in cloud

**Option B: Use cPanel MySQL**
1. Go to **MySQL Databases**
2. Create new database
3. Create user and grant privileges
4. Go to **phpMyAdmin**
5. Import `database.sql`
6. Update `php/config.php` dengan credentials

### Step 4: Set Permissions

```bash
# Via File Manager atau SSH
chmod 755 assets/images/
chmod 755 admin/
chmod 644 index.html
chmod 644 php/*.php
```

### Step 5: Configure .htaccess

File `.htaccess` sudah included, tapi verify:

```apache
# Security headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>

# PHP settings
php_value upload_max_filesize 10M
php_value post_max_size 10M
php_value max_execution_time 300

# Redirect to HTTPS (if SSL enabled)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### Step 6: Test Deployment

1. Access: `https://yourdomain.com/index.html`
2. Test 3D model loads
3. Test admin login: `https://yourdomain.com/login.html`
4. Test all CRUD operations
5. Test contact form
6. Check browser console for errors

### Step 7: SSL Certificate

**Free SSL dengan Let's Encrypt:**
1. cPanel → **SSL/TLS Status**
2. Click **Run AutoSSL**
3. Wait for certificate issuance
4. Test: `https://yourdomain.com`

---

## 🖥️ Option 2: VPS/Cloud Server

### Prerequisites
- Ubuntu 20.04+ or similar
- Root/sudo access
- Domain name (optional)

### Step 1: Server Setup

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install Apache
sudo apt install apache2 -y

# Install PHP 7.4+
sudo apt install php libapache2-mod-php php-cli php-curl php-json php-mbstring -y

# Enable Apache modules
sudo a2enmod rewrite headers ssl
sudo systemctl restart apache2

# Install MySQL (if not using Supabase)
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

### Step 2: Upload Project

```bash
# Via SCP from local machine
scp -r ./projek/ user@your-server-ip:/var/www/html/

# Or via Git
cd /var/www/html/
git clone https://github.com/yourusername/portfolio.git
```

### Step 3: Configure Apache

```bash
# Create virtual host
sudo nano /etc/apache2/sites-available/portfolio.conf
```

Add configuration:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/html/projek
    
    <Directory /var/www/html/projek>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/portfolio_error.log
    CustomLog ${APACHE_LOG_DIR}/portfolio_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite portfolio.conf
sudo systemctl reload apache2
```

### Step 4: Set Permissions

```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/html/projek/

# Set permissions
sudo find /var/www/html/projek/ -type d -exec chmod 755 {} \;
sudo find /var/www/html/projek/ -type f -exec chmod 644 {} \;

# Writable directories
sudo chmod -R 775 /var/www/html/projek/assets/images/
sudo chmod -R 775 /var/www/html/projek/logs/
```

### Step 5: Configure Firewall

```bash
# Allow HTTP and HTTPS
sudo ufw allow 'Apache Full'
sudo ufw enable
```

### Step 6: SSL with Certbot

```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Auto-renewal (check)
sudo certbot renew --dry-run
```

### Step 7: Database Setup

**Option A: Supabase (Recommended)**
- Already configured in `config_supabase.php`
- No server-side database needed!

**Option B: MySQL on Server**
```bash
# Login to MySQL
sudo mysql -u root -p

# Create database
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'portfolio_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON portfolio_db.* TO 'portfolio_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Import schema
mysql -u portfolio_user -p portfolio_db < /var/www/html/projek/database.sql
```

### Step 8: Environment Configuration

```bash
# Create .env file
cd /var/www/html/projek/
cp .env.example .env
nano .env
```

Fill with production values:
```env
APP_ENV=production
DEBUG_MODE=false
SUPABASE_URL=https://your-project.supabase.co
SUPABASE_ANON_KEY=your_anon_key
SUPABASE_SERVICE_KEY=your_service_key
```

Secure .env:
```bash
sudo chmod 600 .env
sudo chown www-data:www-data .env
```

### Step 9: Logging Setup

```bash
# Create logs directory
mkdir -p /var/www/html/projek/logs/
sudo chown www-data:www-data /var/www/html/projek/logs/
sudo chmod 755 /var/www/html/projek/logs/

# Configure log rotation
sudo nano /etc/logrotate.d/portfolio
```

Add:
```
/var/www/html/projek/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
}
```

### Step 10: Performance Optimization

**Enable Caching:**
```bash
# Enable Apache cache modules
sudo a2enmod cache
sudo a2enmod cache_disk
sudo a2enmod expires
sudo systemctl restart apache2
```

Update `.htaccess`:
```apache
# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

**Enable Gzip:**
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css
    AddOutputFilterByType DEFLATE application/javascript application/json
</IfModule>
```

### Step 11: Monitoring Setup

**Install monitoring tools:**
```bash
# Install system monitoring
sudo apt install htop iotop -y

# Apache status
sudo systemctl status apache2

# Monitor logs
sudo tail -f /var/log/apache2/portfolio_error.log
```

---

## ☁️ Option 3: Vercel/Netlify (Serverless)

### Limitations
- PHP tidak support langsung
- Perlu convert PHP ke serverless functions
- Atau gunakan Supabase untuk backend

### Alternative: Static + Supabase

1. **Deploy Static Files ke Vercel/Netlify**
   - Upload `index.html`, `assets/`, `js/`
   - Admin panel bisa di subdomain terpisah

2. **Backend via Supabase**
   - Semua CRUD via Supabase REST API
   - Auth via Supabase Auth
   - Storage via Supabase Storage

3. **Convert PHP to JavaScript**
   - Supabase JavaScript SDK
   - Frontend auth handling
   - API calls dari browser

---

## 🔒 Security Hardening

### 1. Hide Sensitive Files

```apache
# .htaccess
<FilesMatch "^\.env$">
    Order allow,deny
    Deny from all
</FilesMatch>

<FilesMatch "^(README|CHANGELOG|CONTRIBUTING)\.md$">
    Order allow,deny
    Deny from all
</FilesMatch>
```

### 2. Disable Directory Listing

```apache
Options -Indexes
```

### 3. Protect Admin Directory

```apache
<Directory "/var/www/html/projek/admin/">
    AuthType Basic
    AuthName "Admin Area"
    AuthUserFile /etc/apache2/.htpasswd
    Require valid-user
</Directory>
```

Create password file:
```bash
sudo htpasswd -c /etc/apache2/.htpasswd adminuser
```

### 4. Rate Limiting

**Apache mod_evasive:**
```bash
sudo apt install libapache2-mod-evasive -y
sudo nano /etc/apache2/mods-enabled/evasive.conf
```

Configure:
```apache
<IfModule mod_evasive20.c>
    DOSHashTableSize 3097
    DOSPageCount 5
    DOSSiteCount 50
    DOSPageInterval 1
    DOSSiteInterval 1
    DOSBlockingPeriod 60
</IfModule>
```

### 5. Update PHP Settings

```bash
sudo nano /etc/php/7.4/apache2/php.ini
```

Security settings:
```ini
expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
upload_max_filesize = 5M
post_max_size = 6M
max_execution_time = 30
memory_limit = 128M
```

### 6. CSP Headers

Add to `.htaccess`:
```apache
<IfModule mod_headers.c>
    Header set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:;"
</IfModule>
```

---

## 📊 Post-Deployment Monitoring

### 1. Setup Uptime Monitoring
- [UptimeRobot](https://uptimerobot.com) - Free
- [Pingdom](https://www.pingdom.com)
- [StatusCake](https://www.statuscake.com)

### 2. Error Tracking
- Check logs regularly
- Setup email alerts for errors
- Monitor Supabase dashboard

### 3. Performance Monitoring
- Google PageSpeed Insights
- GTmetrix
- WebPageTest

### 4. Analytics (Optional)
```html
<!-- Add to index.html -->
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-XXXXXXXXXX');
</script>
```

---

## 🔄 Continuous Deployment

### Git Deployment Hook

```bash
# On server
cd /var/www/html/projek/
nano deploy.sh
```

Create deployment script:
```bash
#!/bin/bash

# Pull latest changes
git pull origin main

# Set permissions
sudo chown -R www-data:www-data /var/www/html/projek/
sudo chmod -R 755 /var/www/html/projek/

# Restart Apache
sudo systemctl restart apache2

echo "Deployment complete!"
```

Make executable:
```bash
chmod +x deploy.sh
```

### GitHub Actions (Advanced)

Create `.github/workflows/deploy.yml`:
```yaml
name: Deploy to Production

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - name: Deploy to server
        uses: appleboy/ssh-action@master
        with:
          host: ${{ secrets.HOST }}
          username: ${{ secrets.USERNAME }}
          key: ${{ secrets.SSH_KEY }}
          script: |
            cd /var/www/html/projek/
            ./deploy.sh
```

---

## 🧪 Production Testing

### Test Checklist

- [ ] Homepage loads without errors
- [ ] 3D model renders correctly
- [ ] All tabs work (Education, Portfolio, Contact)
- [ ] Projects load from Supabase
- [ ] Contact form submits successfully
- [ ] Admin login works
- [ ] Profile edit works
- [ ] Project CRUD works
- [ ] Image upload works
- [ ] Messages display correctly
- [ ] Logout works
- [ ] HTTPS enabled
- [ ] No console errors
- [ ] Mobile responsive
- [ ] Fast page load (<3s)

### Performance Benchmarks

**Target Metrics:**
- First Contentful Paint: <1.8s
- Time to Interactive: <3.8s
- Lighthouse Score: >90

---

## 🐛 Troubleshooting Production Issues

### Issue: 500 Internal Server Error

**Check:**
```bash
# Apache error logs
sudo tail -f /var/log/apache2/error.log

# PHP errors
sudo tail -f /var/log/php_errors.log

# Check permissions
ls -la /var/www/html/projek/
```

### Issue: Database Connection Failed

**Supabase:**
- Verify API keys are correct
- Check Supabase project is not paused
- Test connection with curl

**MySQL:**
- Verify credentials in config.php
- Check MySQL is running: `sudo systemctl status mysql`
- Test connection: `mysql -u user -p -h localhost`

### Issue: Images Not Uploading

**Check:**
```bash
# Folder permissions
ls -la /var/www/html/projek/assets/images/

# PHP upload settings
php -i | grep upload

# Apache error log
sudo tail -f /var/log/apache2/portfolio_error.log
```

### Issue: Slow Performance

**Optimize:**
- Enable caching
- Compress images
- Enable Gzip
- Use CDN for assets
- Optimize database queries

---

## 📦 Backup Strategy

### Automated Backups

**Supabase:**
- Automatic daily backups (included)
- Download from Dashboard → Settings → Database

**MySQL:**
```bash
# Create backup script
nano /opt/backup_portfolio.sh
```

Script:
```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/portfolio"
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u portfolio_user -p'password' portfolio_db > $BACKUP_DIR/db_$DATE.sql

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/html/projek/

# Keep only last 7 days
find $BACKUP_DIR -mtime +7 -delete

echo "Backup completed: $DATE"
```

**Schedule with Cron:**
```bash
crontab -e

# Daily backup at 2 AM
0 2 * * * /opt/backup_portfolio.sh >> /var/log/portfolio_backup.log 2>&1
```

---

## ✅ Deployment Checklist

Final checklist before going live:

- [ ] Production environment configured
- [ ] Supabase setup complete
- [ ] Database schema imported
- [ ] API keys configured
- [ ] SSL certificate installed
- [ ] .env file configured and secured
- [ ] File permissions set correctly
- [ ] .htaccess security rules active
- [ ] Error logging enabled
- [ ] Backup system configured
- [ ] Monitoring setup (uptime, errors)
- [ ] Performance optimizations applied
- [ ] All features tested in production
- [ ] Default credentials changed
- [ ] Sensitive files hidden
- [ ] Rate limiting configured
- [ ] Firewall rules set
- [ ] Domain DNS configured
- [ ] Email notifications working
- [ ] Mobile responsiveness verified
- [ ] SEO meta tags added

---

**🎉 Congratulations! Your portfolio is now live in production!**

Remember to:
- Monitor logs regularly
- Keep backups
- Update dependencies
- Test after changes
- Monitor performance

Need help? Check the [SUPABASE_SETUP.md](SUPABASE_SETUP.md) and [QUICKSTART.md](QUICKSTART.md) guides!
