# 🌐 3D Interactive Portfolio Web Application

Portfolio web interaktif dengan Three.js yang menampilkan model 3D, animasi smooth, dan fitur admin CRUD lengkap untuk mengelola konten.

---

## � NEW HERE? START HERE!
📖 **[START_HERE.md](START_HERE.md)** - Complete getting started guide! ⭐

---

## �📚 Dokumentasi

### 🎯 Bingung Mau Mulai Dari Mana?
- **[START_HERE.md](START_HERE.md)** - 🎉 **Complete Getting Started** - Action plan!
- **[WHICH_SETUP.md](WHICH_SETUP.md)** - 🤔 Pilih setup yang tepat - Decision guide

### 💻 Untuk Local Development (XAMPP + MySQL)
- **[XAMPP_SETUP.md](XAMPP_SETUP.md)** - 🚀 **START HERE!** Setup lengkap dengan XAMPP
- **[QUICKSTART.md](QUICKSTART.md)** - ⚡ Quick start guide (10 minutes)
- **[CHECKLIST.md](CHECKLIST.md)** - ✅ Complete setup checklist

### ☁️ Untuk Production/Cloud (Advanced)
- **[SUPABASE_SETUP.md](SUPABASE_SETUP.md)** - Cloud database setup (Optional)
- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Deploy to production server

### 📖 Reference & Guides
- **[API_REFERENCE.md](API_REFERENCE.md)** - 📡 Complete API documentation
- **[PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)** - 📋 Project overview & summary
- **[INSTALLATION.md](INSTALLATION.md)** - 📦 Detailed installation guide
- **[CHANGELOG.md](CHANGELOG.md)** - 📝 Version history
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - 🤝 Contribution guidelines

## ✨ Fitur Utama

### 🎨 Frontend Features
- **Interactive 3D Model**: Model 3D head yang dapat dirotasi dan berinteraksi dengan mouse
- **360° View Mode**: Mode khusus untuk melihat model 3D dari segala sudut dengan drag & drop
- **3D Education Section**: Koleksi resources pembelajaran Three.js dan WebGL
- **Portfolio Section**: Menampilkan projects dari database secara dinamis
- **Contact Form**: Form kontak yang terintegrasi dengan database
- **Particle Animation**: Background animasi partikel yang indah
- **Smooth Transitions**: Animasi transisi menggunakan GSAP
- **Responsive Design**: Tampilan optimal di semua device

### 🔐 Admin Panel Features
- **Secure Login**: Sistem login dengan password hashing (bcrypt)
- **Dashboard**: Overview statistik dan quick access menu
- **Profile Management**: CRUD profile dengan upload foto
- **Project Management**: CRUD projects lengkap dengan upload gambar
- **Contact Messages**: View pesan dari contact form
- **Session Management**: Secure session handling

## 🛠️ Teknologi yang Digunakan

### Frontend
- **Three.js** - 3D rendering engine
- **GSAP** - Animation library
- **Vanilla JavaScript** - No framework dependencies
- **HTML5 & CSS3** - Modern web standards

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL/MariaDB** - Local development database
- **PostgreSQL (Supabase)** - Cloud production database
- **cURL** - HTTP requests for REST API
- **JSON** - Data exchange format

### Tools & Libraries
- **GLTFLoader** - Load 3D models
- **Font Awesome** (optional) - Icons

## 📁 Struktur Proyek

```
Projek/
├── index.html              # Landing page & main content
├── login.html              # Admin login page
├── database.sql            # Database structure & sample data
│
├── admin/
│   ├── dashboard.php       # Admin dashboard
│   ├── edit_profile.php    # Profile management
│   └── manage_projects.php # Project CRUD interface
│
├── php/
│   ├── config.php          # MySQL database connection
│   ├── config_supabase.php # Supabase REST API wrapper
│   ├── config_env.php      # Environment switcher (MySQL/Supabase)
│   ├── login.php           # MySQL login handler
│   ├── login_supabase.php  # Supabase login handler
│   ├── logout.php          # Logout handler
│   ├── profile_crud.php    # MySQL profile CRUD
│   ├── profile_crud_supabase.php  # Supabase profile CRUD
│   ├── project_crud.php    # MySQL project CRUD
│   ├── project_crud_supabase.php  # Supabase project CRUD
│   ├── contact_handler.php # MySQL contact form
│   ├── contact_handler_supabase.php  # Supabase contact form
│   ├── contact_crud.php    # MySQL message management
│   └── contact_crud_supabase.php  # Supabase message management
│
├── js/
│   ├── main.js             # Main JavaScript logic
│   └── three.min.js        # Three.js library
│
└── assets/
    ├── images/             # Profile & project images
    └── models/
        └── head.glb        # 3D model file

```

## 🚀 Instalasi & Setup

### Prerequisites
- **XAMPP/WAMP/LAMP** atau web server dengan PHP 7.4+
- **MySQL/MariaDB** Database
- Web browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

1. **Clone atau Download Project**
   ```bash
   git clone <repository-url>
   cd Projek
   ```

2. **Setup Database**
   - Buka phpMyAdmin atau MySQL client
   - Import file `database.sql`
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Konfigurasi Database**
   - Edit file `php/config.php`
   - Sesuaikan kredensial database:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'portfolio');
   ```

4. **Upload 3D Model**
   - Pastikan file `head.glb` ada di folder `assets/models/`
   - Atau ganti dengan model 3D Anda sendiri

5. **Setup Folder Permissions**
   - Pastikan folder `assets/images/` memiliki permission write (chmod 755)
   ```bash
   chmod 755 assets/images/
   ```

6. **Jalankan Server**
   - Start Apache & MySQL dari XAMPP/WAMP
   - Akses: `http://localhost/Projek/`

## 👤 Default Login Credentials

```
Username: admin
Password: admin123
```

**⚠️ PENTING**: Segera ganti password default setelah login pertama!

### Cara Ganti Password
Gunakan PHP untuk generate hash password baru:
```php
<?php
echo password_hash('password_baru_anda', PASSWORD_DEFAULT);
?>
```

Kemudian update di database:
```sql
UPDATE user SET password = 'hash_dari_php' WHERE username = 'admin';
```

## 📖 Cara Penggunaan

### Untuk Pengunjung

1. **Landing Page**
   - Klik "360° View" untuk mode rotasi 3D interaktif
   - Klik "3D Education" untuk melihat resources pembelajaran

2. **Navigation**
   - Gunakan tab navigation untuk berpindah section
   - Tab: 3D Education | My Projects | Contact

3. **Contact Form**
   - Isi form untuk mengirim pesan
   - Pesan akan tersimpan di database

### Untuk Admin

1. **Login**
   - Akses: `http://localhost/Projek/login.html`
   - Masukkan username & password

2. **Dashboard**
   - View statistik website
   - Quick access ke semua fitur admin

3. **Edit Profile**
   - Update nama, bio, dan foto profile
   - Klik "Simpan Perubahan"

4. **Manage Projects**
   - **Tambah**: Klik "➕ Tambah Project"
   - **Edit**: Klik "✏️ Edit" pada project card
   - **Hapus**: Klik "🗑️ Hapus" (dengan konfirmasi)
   - Upload gambar project (max 2MB)

5. **View Website**
   - Klik "View Website" untuk melihat hasil perubahan

6. **Logout**
   - Klik tombol "Logout" di dashboard

## 🎨 Kustomisasi

### Mengganti 3D Model

1. Siapkan model 3D format `.glb` atau `.gltf`
2. Upload ke folder `assets/models/`
3. Update path di `index.html` dan `js/main.js`:
   ```javascript
   loader.load('./assets/models/your-model.glb', ...)
   ```

### Mengubah Warna Theme

Edit CSS di `index.html`:
```css
/* Gradient colors */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

/* Ganti dengan warna pilihan Anda */
background: linear-gradient(135deg, #YourColor1, #YourColor2);
```

### Menambah Section Baru

1. Tambahkan tab button di navigation
2. Buat section content dengan class `.section-content`
3. Tambahkan fungsi handler di JavaScript

## 🔒 Keamanan

### Implementasi Keamanan
- ✅ Password hashing dengan bcrypt
- ✅ SQL injection protection (prepared statements)
- ✅ XSS prevention (htmlspecialchars)
- ✅ Session management
- ✅ File upload validation
- ✅ Input sanitization

### Rekomendasi Tambahan
1. Implementasi HTTPS di production
2. Rate limiting untuk login attempts
3. CSRF token protection
4. Regular database backup
5. Update PHP & MySQL secara berkala

## 🐛 Troubleshooting

### Model 3D Tidak Muncul
- Cek console browser untuk error
- Pastikan path file `.glb` benar
- Pastikan file model ada di folder `assets/models/`
- Cek permission folder

### Error Database Connection
- Cek kredensial di `php/config.php`
- Pastikan MySQL/Apache running
- Cek nama database sudah di-import

### Upload Gambar Gagal
- Cek permission folder `assets/images/` (chmod 755)
- Pastikan ukuran file < 2MB
- Cek format file (JPG, PNG, GIF)

### Session/Login Issues
- Clear browser cookies
- Cek `session_start()` di PHP files
- Pastikan `php.ini` session settings correct

## 📊 Database Schema

### Tables
- **user**: Admin user accounts
- **profile**: User profile information
- **project**: Portfolio projects
- **contact_messages**: Contact form submissions
- **settings**: Website settings (optional)
- **skills**: Skills list (optional)

Detail lengkap ada di file `database.sql`

## 🎯 Roadmap & Future Improvements

- [ ] Multiple admin users dengan role-based access
- [ ] Dark/Light mode toggle
- [ ] Blog/News section
- [ ] Advanced analytics dashboard
- [ ] Email notification untuk contact form
- [ ] Social media integration
- [ ] Multi-language support
- [ ] API untuk mobile app integration
- [ ] Advanced 3D model viewer dengan AR support

## 📝 Changelog

### Version 1.0.0 (Current)
- ✅ Initial release
- ✅ 3D interactive model dengan Three.js
- ✅ 360° view mode
- ✅ Admin panel dengan CRUD lengkap
- ✅ Secure authentication system
- ✅ Contact form dengan database storage
- ✅ Responsive design
- ✅ Particle animation background

## 🤝 Contributing

Contributions are welcome! Jika Anda ingin berkontribusi:

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Your Name**
- Website: [your-website.com](https://your-website.com)
- Email: your-email@example.com
- GitHub: [@yourusername](https://github.com/yourusername)

## 🙏 Acknowledgments

- **Three.js** - Amazing 3D library
- **GSAP** - Smooth animations
- **GLTFLoader** - 3D model loading
- **PHP Community** - Backend support
- **Open Source Community** - Inspiration & resources

## 📞 Support

Jika Anda memiliki pertanyaan atau butuh bantuan:
- 📧 Email: support@example.com
- 💬 Issues: [GitHub Issues](https://github.com/yourusername/project/issues)
- 📚 Documentation: [Wiki](https://github.com/yourusername/project/wiki)

---

**⭐ Jika project ini membantu Anda, silakan berikan star di GitHub!**

Made with ❤️ and ☕ by [Your Name]
