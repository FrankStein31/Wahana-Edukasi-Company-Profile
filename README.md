# 🎓 Wahana Edukasi - Company Profile

<div align="center">
  <img src="assets/img/logo.png" alt="Wahana Edukasi Logo" width="200"/>
  
  [![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://www.php.net/)
  [![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)](https://www.mysql.com/)
  [![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple.svg)](https://getbootstrap.com/)
  [![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
</div>

## 📝 Deskripsi

**Wahana Edukasi** adalah sebuah aplikasi web company profile yang dirancang untuk lembaga pendidikan/kursus. Website ini menyediakan informasi lengkap tentang program kursus, memiliki sistem manajemen konten (CMS) melalui admin panel, dan memberikan pengalaman user yang modern dan responsif.

### ✨ Fitur Utama

#### 🌐 Frontend (Public Pages)
- **Beranda** - Hero section dengan overview layanan dan kursus populer
- **Tentang Kami** - Informasi lengkap tentang perusahaan dan testimoni pelanggan
- **Katalog Kursus** - Daftar lengkap kursus dengan filter berdasarkan kategori
- **Detail Kursus** - Informasi detail kursus, modul pembelajaran, dan ulasan siswa
- **FAQ** - Pertanyaan yang sering ditanyakan dengan accordion interaktif
- **Kontak** - Form kontak dan informasi perusahaan
- **Newsletter** - Subscription untuk mendapatkan update terbaru

#### 🔐 Backend (Admin Panel)
- **Dashboard** - Statistik dan overview data
- **Manajemen Kategori** - CRUD kategori kursus
- **Manajemen Kursus** - CRUD kursus dengan modul pembelajaran dan review
- **Manajemen Testimoni** - CRUD testimoni dengan upload gambar
- **Manajemen FAQ** - CRUD pertanyaan dan jawaban
- **Manajemen Pesan** - View dan kelola pesan dari contact form
- **Sistem Autentikasi** - Login/logout dengan session management

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **PHP 8.0+** - Server-side scripting language
- **MySQL 8.0** - Relational database management system
- **PDO** - PHP Data Objects untuk database operations yang aman

### Frontend
- **HTML5 & CSS3** - Markup dan styling
- **Bootstrap 5.3** - CSS framework untuk responsive design
- **JavaScript (ES6+)** - Client-side interactivity
- **Bootstrap Icons** - Icon library
- **AOS** - Animate On Scroll library
- **GLightbox** - Lightbox gallery
- **Swiper** - Modern slider library

### Security
- ✅ Prepared Statements (PDO) - SQL Injection prevention
- ✅ Password Hashing (bcrypt) - Secure password storage
- ✅ Session Management - Secure authentication
- ✅ Input Sanitization - XSS prevention
- ✅ CSRF Protection ready

---

## 📋 Persyaratan Sistem

- **PHP** >= 8.0
- **MySQL** >= 8.0 atau MariaDB >= 10.5
- **Apache/Nginx** Web Server dengan mod_rewrite enabled
- **Laragon/XAMPP/WAMP** (untuk development lokal)

---

## 🚀 Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/FrankStein31/Wahana-Edukasi-Company-Profile.git
cd Wahana-Edukasi-Company-Profile
```

### 2. Setup Database
```bash
# Buat database baru
CREATE DATABASE wahana_edukasi;

# Import database
mysql -u root -p wahana_edukasi < wahana_edukasi.sql
```

Atau melalui phpMyAdmin:
1. Buka phpMyAdmin
2. Buat database baru bernama `wahana_edukasi`
3. Import file `wahana_edukasi.sql`

### 3. Konfigurasi Database
Edit file `includes/config.php` dan sesuaikan dengan konfigurasi database Anda:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'wahana_edukasi');
define('DB_USER', 'root');
define('DB_PASS', ''); // Kosongkan jika tidak ada password
```

### 4. Setup Folder Permissions
```bash
# Berikan permission untuk upload folder (Linux/Mac)
chmod 755 uploads/
chmod 755 uploads/testimonials/

# Untuk Windows, pastikan folder dapat ditulis
```

### 5. Akses Aplikasi
- **Frontend**: `http://localhost/wahana_edukasi/`
- **Admin Panel**: `http://localhost/wahana_edukasi/admin/`

#### Default Admin Credentials:
- **Username**: `admin`
- **Password**: `admin123`

> ⚠️ **PENTING**: Segera ubah password default setelah login pertama kali!

---

## 📸 Screenshots

### 🏠 Beranda
Website homepage dengan hero section yang menarik dan informasi kursus populer.

<img width="1780" alt="Halaman Beranda" src="https://github.com/user-attachments/assets/d4cbb074-764e-4111-aa57-bed94c38b120" />

---

### 👥 Tentang Kami
Informasi lengkap tentang perusahaan, visi misi, dan testimoni dari pelanggan.

<img width="1780" alt="Halaman Tentang Kami" src="https://github.com/user-attachments/assets/a0a95736-343c-4ac9-bff6-67f2c27044ad" />

---

### 📚 Katalog Kursus
Daftar lengkap kursus dengan filter kategori dan sistem rating.

<img width="1780" alt="Halaman Katalog" src="https://github.com/user-attachments/assets/35ad45a8-e2ac-4a99-8894-81bd1c6004c8" />

---

### ❓ FAQ
Pertanyaan yang sering ditanyakan dengan accordion yang mudah digunakan.

<img width="1780" alt="Halaman FAQ" src="https://github.com/user-attachments/assets/eff26405-f4f3-4004-abd3-8208352064a6" />

---

### 📧 Kontak
Form kontak untuk mengirim pesan dan informasi lokasi perusahaan.

<img width="1780" alt="Halaman Kontak" src="https://github.com/user-attachments/assets/561c4afc-b65e-4e90-81f1-ffacd40d0201" />

---

### 🔐 Admin Panel
Dashboard admin untuk mengelola semua konten website.

<img width="1783" alt="Admin Panel Dashboard" src="https://github.com/user-attachments/assets/d5e38b53-64b4-4e9e-b027-9fa2ea2d6f0c" />

---

## 📁 Struktur Folder

```
wahana_edukasi/
├── admin/                      # Admin panel files
│   ├── dashboard.php          # Admin dashboard
│   ├── login.php              # Admin login page
│   ├── manage-categories.php  # Category management
│   ├── manage-courses.php     # Course management
│   ├── manage-faqs.php        # FAQ management
│   ├── manage-messages.php    # Contact message management
│   └── manage-testimonials.php # Testimonial management
├── assets/                     # Static assets
│   ├── css/                   # Stylesheets
│   ├── img/                   # Images
│   ├── js/                    # JavaScript files
│   └── vendor/                # Third-party libraries
├── forms/                      # Form handlers
│   ├── contact.php            # Contact form processor
│   └── newsletter.php         # Newsletter subscription
├── includes/                   # PHP includes
│   ├── config.php             # Database configuration
│   └── functions.php          # Helper functions
├── uploads/                    # User uploaded files
│   └── testimonials/          # Testimonial images
├── index.php                   # Homepage
├── tentang-kami.php           # About page
├── katalog.php                # Course catalog
├── course-detail.php          # Course detail page
├── faq.php                    # FAQ page
├── kontak.php                 # Contact page
├── wahana_edukasi.sql         # Database dump
└── README.md                  # This file
```

---

## 🗄️ Database Schema

### Tables
- **admin_users** - Admin user credentials
- **categories** - Course categories
- **courses** - Course information
- **course_features** - Course features/benefits
- **course_modules** - Course learning modules
- **reviews** - Course reviews/ratings
- **testimonials** - Customer testimonials
- **faqs** - Frequently asked questions
- **contact_messages** - Contact form submissions
- **newsletter_subscribers** - Newsletter email list

---

## 🔒 Keamanan

Aplikasi ini menerapkan best practices untuk keamanan:

1. **SQL Injection Prevention** - Menggunakan prepared statements dengan PDO
2. **XSS Protection** - Input sanitization dengan `htmlspecialchars()`
3. **Password Security** - Password hashing dengan `password_hash()` (bcrypt)
4. **Session Management** - Secure session handling untuk autentikasi
5. **File Upload Validation** - Validasi tipe dan ukuran file upload
6. **Access Control** - Middleware untuk proteksi halaman admin

---

## 🎨 Customization

### Mengubah Logo
Ganti file logo di `assets/img/logo.png` dengan logo Anda.

### Mengubah Warna Theme
Edit file `assets/css/main.css` pada bagian `:root` variables:
```css
:root {
  --color-primary: #your-color;
  --color-secondary: #your-color;
}
```

### Menambah Halaman Baru
1. Buat file PHP baru di root directory
2. Include header dan footer dari template
3. Tambahkan link di navigation menu

---

## 📝 To-Do / Roadmap

- [ ] Implementasi payment gateway untuk pembayaran kursus
- [ ] Fitur user registration dan login untuk siswa
- [ ] Dashboard siswa untuk tracking progress
- [ ] Email notification system
- [ ] Multi-language support
- [ ] API untuk mobile app integration
- [ ] Advanced analytics dan reporting

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan fork repository ini dan submit pull request.

1. Fork Project
2. Create Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to Branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📞 Kontak

**Developer**: FrankStein31

- GitHub: [@FrankStein31](https://github.com/FrankStein31)
- Project Link: [https://github.com/FrankStein31/Wahana-Edukasi-Company-Profile](https://github.com/FrankStein31/Wahana-Edukasi-Company-Profile)

---

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

---

## 🙏 Acknowledgments

- [Bootstrap](https://getbootstrap.com/) - Frontend framework
- [Bootstrap Icons](https://icons.getbootstrap.com/) - Icon library
- [AOS](https://michalsnik.github.io/aos/) - Animate On Scroll
- [GLightbox](https://biati-digital.github.io/glightbox/) - Lightbox
- [Swiper](https://swiperjs.com/) - Modern slider

---

<div align="center">
  <p>Made with ❤️ by FrankStein31</p>
  <p>⭐ Star this repository if you find it helpful!</p>
</div>
