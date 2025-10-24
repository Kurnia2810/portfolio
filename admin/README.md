# Admin Dashboard - 3D Portfolio

## 📋 Overview
Admin dashboard untuk mengelola konten portfolio website dengan tampilan modern dan interaktif.

## 🚀 Fitur Utama

### 1. **Dashboard Overview**
- Statistik real-time (projects, messages, profile data)
- Profile preview dengan foto dan bio
- Quick navigation menu
- Backend status indicator

### 2. **Profile Management**
- Edit nama lengkap
- Update bio/deskripsi
- Upload foto profil
- Preview real-time sebelum save
- Validasi file (format & ukuran)

### 3. **Project Management**
- Tambah project baru
- Edit project existing
- Hapus project
- Upload gambar project
- Grid view dengan preview
- Status management (active/archived)

### 4. **Contact Messages**
- View semua pesan masuk
- Mark as read/unread
- Reply via email (mailto link)
- Delete messages
- Badge counter untuk unread messages

## 🎨 Design Features

### Visual Elements
- **Gradient Background**: Purple to blue gradient
- **Card-based Layout**: Modern card design dengan shadow
- **Smooth Animations**: Fade-in, slide-up, hover effects
- **Responsive Design**: Mobile-friendly layout
- **Loading Indicators**: Spinner overlay untuk operasi async
- **Alert System**: Success/error notifications dengan auto-hide

### Color Scheme
```css
Primary: #667eea (Purple-blue)
Secondary: #764ba2 (Deep purple)
Success: #28a745 (Green)
Warning: #ffc107 (Yellow)
Danger: #dc3545 (Red)
```

## 🔧 Technical Details

### Backend
- **Environment**: Supabase (Production) / MySQL (Development)
- **Authentication**: PHP Sessions
- **File Storage**: Supabase Storage untuk production
- **API**: RESTful endpoints via PHP

### Frontend
- **Framework**: Vanilla JavaScript
- **CSS**: Custom CSS dengan CSS Variables
- **Icons**: Emoji-based icons
- **Forms**: Fetch API untuk AJAX submissions

### Security
- CSRF protection via session validation
- Input sanitization (htmlspecialchars)
- UUID validation untuk database IDs
- File type & size validation
- Session timeout handling

## 📱 Responsive Breakpoints

```
Desktop: > 1200px
Tablet: 768px - 1200px
Mobile: < 768px
Small Mobile: < 480px
```

## 🎯 User Flow

### Login
1. Buka `/login.html`
2. Enter credentials (default: admin/admin123)
3. Redirect to dashboard

### Manage Profile
1. Click "Edit Profile" dari dashboard
2. Update fields
3. Upload foto (optional)
4. Preview changes
5. Save

### Manage Projects
1. Click "Manage Projects"
2. Add new project dengan modal form
3. Fill project details & upload image
4. Edit/delete existing projects
5. Projects displayed in grid

### View Messages
1. Click "Contact Messages"
2. View all messages (unread highlighted)
3. Mark as read
4. Reply via email
5. Delete if needed

## 🔐 Default Credentials

```
Username: admin
Password: admin123
```

**⚠️ PENTING**: Ubah password default setelah instalasi!

## 🗂️ File Structure

```
admin/
├── dashboard.php          # Main dashboard
├── edit_profile.php       # Profile editor
├── manage_projects.php    # Project management
├── view_messages.php      # Message viewer
└── admin-styles.css       # Global admin styles

php/
├── config_env.php         # Environment switcher
├── config_supabase.php    # Supabase config
├── profile_crud_supabase.php
├── project_crud_supabase.php
└── contact_crud_supabase.php

assets/images/
├── default-profile.jpg    # Default profile image
└── default-project.jpg    # Default project image
```

## 🚀 Quick Start

### 1. Login
```
URL: http://localhost/portfolio/login.html
Credentials: admin / admin123
```

### 2. Setup Profile
- Klik "Edit Profile"
- Masukkan nama & bio
- Upload foto profil
- Save changes

### 3. Add Projects
- Klik "Manage Projects"
- Klik "Tambah Project"
- Fill form (judul, deskripsi, link, gambar)
- Submit

### 4. Check Messages
- Klik "Contact Messages"
- Review pesan dari contact form
- Mark as read / reply / delete

## 💡 Tips & Best Practices

### Images
- **Format**: JPG, PNG, GIF, WebP
- **Size**: Maksimal 2MB
- **Dimensions**: 
  - Profile: 500x500px (square)
  - Project: 800x600px (4:3 ratio)

### Content
- **Project Title**: Max 100 karakter
- **Description**: 200-500 karakter recommended
- **Bio**: 150-300 karakter optimal

### Performance
- Compress images sebelum upload
- Use WebP format untuk size lebih kecil
- Limit project count untuk loading speed
- Regular cleanup untuk old messages

## 🐛 Troubleshooting

### Dashboard Blank/Empty
1. Check PHP errors in browser console
2. Verify Supabase connection
3. Check session status
4. Clear browser cache

### Upload Failed
1. Check file size (< 2MB)
2. Verify file format (JPG/PNG/GIF)
3. Check Supabase storage bucket permissions
4. Verify API keys

### Can't Login
1. Check credentials
2. Verify database connection
3. Check session configuration
4. Clear cookies & retry

### Images Not Showing
1. Check Supabase storage permissions (public bucket)
2. Verify image paths
3. Check CORS settings
4. Use full Supabase Storage URL

## 🔄 Maintenance

### Regular Tasks
- [ ] Backup database weekly
- [ ] Review and delete old messages
- [ ] Update project information
- [ ] Check storage usage
- [ ] Monitor error logs

### Monthly Tasks
- [ ] Update profile information
- [ ] Archive old projects
- [ ] Review security settings
- [ ] Update dependencies
- [ ] Check API key rotation

## 📊 Dashboard Statistics

### Real-time Metrics
- **Active Projects**: Count of published projects
- **Profile Data**: Profile completion status
- **Unread Messages**: New contact form submissions
- **Today's Date**: Current date display

### Auto-refresh
Dashboard auto-refreshes every 30 seconds untuk update stats.

## 🎨 Customization

### Change Colors
Edit CSS variables di `admin-styles.css`:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    /* ... */
}
```

### Add New Stats
Edit `dashboard.php`, tambah query di bagian stats:
```php
$custom_count = supabase_query('table_name', $filters);
```

### Custom Widgets
Tambah widget baru dengan struktur card:
```html
<div class="stat-card">
    <h4>Value</h4>
    <p>Label</p>
</div>
```

## 🔗 Related Documentation

- [Supabase Setup Guide](../SUPABASE_SETUP.md)
- [Deployment Guide](../DEPLOYMENT.md)
- [API Reference](../API_REFERENCE.md)
- [Quick Start](../QUICKSTART.md)

## 📝 Changelog

### Version 1.0.0 (Current)
- ✅ Complete dashboard redesign
- ✅ Supabase integration
- ✅ Profile management
- ✅ Project CRUD
- ✅ Contact message viewer
- ✅ Responsive design
- ✅ Loading indicators
- ✅ Error handling
- ✅ Image upload to Supabase Storage

### Planned Features
- [ ] Skills management
- [ ] Analytics dashboard
- [ ] Bulk operations
- [ ] Export functionality
- [ ] Advanced filtering
- [ ] Dark mode toggle
- [ ] Multi-language support

## 📞 Support

Jika ada masalah atau pertanyaan:
1. Check documentation di folder `/docs`
2. Review error logs di `/logs`
3. Check Supabase dashboard untuk API status
4. Verify environment configuration

## ⚡ Performance Tips

1. **Optimize Images**: Compress sebelum upload
2. **Limit Queries**: Use pagination untuk large datasets
3. **Cache Data**: Implement browser caching
4. **CDN**: Use CDN untuk static assets
5. **Lazy Loading**: Implement lazy load untuk images

## 🔒 Security Checklist

- [x] Password hashing (bcrypt)
- [x] Session management
- [x] Input sanitization
- [x] SQL injection prevention (prepared statements via Supabase)
- [x] XSS protection
- [x] CSRF tokens (via session validation)
- [x] File upload validation
- [x] Secure API keys (environment variables)

---

**Made with ❤️ for 3D Portfolio Project**

Last Updated: October 2025
