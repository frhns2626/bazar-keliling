# 🏪 Sistem Manajemen Bazar Keliling

> **Sistem informasi untuk mengelola bazar keliling dengan fitur lengkap manajemen lokasi, komoditas, jadwal, dan laporan.**

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.2-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## 📋 Daftar Isi

- [Tentang Sistem](#-tentang-sistem)
- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Penggunaan](#-penggunaan)
- [Struktur Database](#-struktur-database)
- [API Documentation](#-api-documentation)
- [Screenshots](#-screenshots)
- [Kontribusi](#-kontribusi)
- [Changelog](#-changelog)
- [Roadmap](#-roadmap)
- [Lisensi](#-lisensi)

## 🎯 Tentang Sistem

Sistem Manajemen Bazar Keliling adalah aplikasi web yang dirancang khusus untuk **Dinas Ketahanan Pangan Semarang** dalam mengelola kegiatan bazar keliling. Sistem ini memungkinkan pengelolaan yang efisien untuk lokasi bazar, komoditas yang dijual, jadwal pelaksanaan, dan pembuatan laporan komprehensif.

### 🎪 Latar Belakang

Bazar keliling merupakan program pemerintah untuk:
- Menyediakan akses pangan yang mudah dan terjangkau
- Memberdayakan pedagang lokal
- Meningkatkan distribusi komoditas pangan
- Mengoptimalkan pemanfaatan ruang publik

## ✨ Fitur Utama

### 🏢 **Manajemen Lokasi**
- ✅ CRUD lokasi bazar (Create, Read, Update, Delete)
- ✅ Pencarian dan filter lokasi
- ✅ Validasi data lokasi
- ✅ Pagination untuk performa optimal

### 🛒 **Manajemen Komoditas**
- ✅ CRUD komoditas dengan harga
- ✅ **Relasi komoditas dengan lokasi** (Foreign Key)
- ✅ **Dropdown lokasi cerdas** - Hanya menampilkan lokasi yang belum terpakai
- ✅ Pencarian komoditas
- ✅ Tracking harga komoditas
- ✅ **Integrasi dengan laporan** - Komoditas muncul sesuai lokasi

### 📅 **Manajemen Jadwal**
- ✅ CRUD jadwal bazar
- ✅ Tanggal mulai dan selesai
- ✅ Jam operasional
- ✅ Validasi konflik jadwal
- ✅ Kalender view (coming soon)

### 📊 **Sistem Laporan**
- ✅ **Laporan terintegrasi** - Jadwal, lokasi, dan komoditas dalam satu tabel
- ✅ **Filter tanggal canggih** - Terbaru, hari ini, minggu ini, bulan ini, rentang tanggal
- ✅ **Export mengikuti filter** - PDF dan Excel sesuai filter yang dipilih
- ✅ Export laporan ke PDF dengan info filter
- ✅ Export laporan ke Excel dengan info filter
- ✅ **Nama file dinamis** - Otomatis sesuai filter yang digunakan
- ✅ Dashboard statistik
- ✅ Scheduled reports (advanced)

### 🔐 **Keamanan & Autentikasi**
- ✅ Sistem login yang aman
- ✅ Password hashing (bcrypt)
- ✅ Session management
- ✅ SQL injection protection
- ✅ XSS protection
- ✅ Browser navigation protection

### 🎨 **User Experience**
- ✅ Responsive design (mobile-friendly)
- ✅ Modern UI dengan Bootstrap 5
- ✅ Real-time search
- ✅ Form validation
- ✅ Loading animations
- ✅ Notification system

## 🆕 Fitur Terbaru (Update 2024)

### 🔗 **Relasi Komoditas-Lokasi**
- ✅ **Foreign Key Integration** - Komoditas terhubung dengan lokasi melalui `nama_lokasi_id`
- ✅ **Smart Dropdown** - Form komoditas hanya menampilkan lokasi yang belum terpakai
- ✅ **One-to-One Relationship** - Setiap lokasi hanya bisa memiliki satu komoditas
- ✅ **Integrated Display** - Komoditas dan lokasi ditampilkan bersama di laporan

### 📅 **Advanced Date Filtering**
- ✅ **Quick Filters** - Terbaru, Hari Ini, Minggu Ini, Bulan Ini
- ✅ **Custom Date Range** - Pilih rentang tanggal sesuai kebutuhan
- ✅ **Smart Export** - Export PDF/Excel mengikuti filter yang dipilih
- ✅ **Dynamic Filenames** - Nama file otomatis sesuai filter (contoh: `laporan_bazar_bulan_ini_2024-10-02.pdf`)

### 📊 **Enhanced Reporting**
- ✅ **Unified Report** - Jadwal, lokasi, dan komoditas dalam satu tabel
- ✅ **Filter-Aware Export** - Export hanya data yang terfilter, bukan semua data
- ✅ **Complete Data Export** - Export mengambil semua data terfilter (tidak hanya 1 halaman)
- ✅ **Filter Information** - Judul dan summary menampilkan info filter yang digunakan

## 🛠 Teknologi

### **Backend**
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **MySQLi** - Database connectivity

### **Frontend**
- **HTML5** - Markup language
- **CSS3** - Styling
- **JavaScript (ES6+)** - Client-side scripting
- **Bootstrap 5.3.2** - CSS framework
- **FontAwesome 6.4.0** - Icons

### **Libraries & Tools**
- **mPDF** - PDF generation
- **PhpSpreadsheet** - Excel export
- **Composer** - Dependency management

### **Development Tools**
- **Laragon** - Local development environment
- **Git** - Version control
- **VS Code** - Code editor (recommended)

## 🚀 Instalasi

### **Prasyarat**
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx)
- Composer (untuk dependencies)

### **Langkah Instalasi**

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/bazar-keliling.git
   cd bazar-keliling
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Setup Database**
   ```sql
   CREATE DATABASE `db-bazarkeliling`;
   ```

4. **Import Database Schema**
   ```bash
   mysql -u root -p db-bazarkeliling < data_dummy.sql
   ```

5. **Konfigurasi Database**
   Edit file `config/koneksi.php`:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db = "db-bazarkeliling";
   $port = 3307; // sesuaikan dengan port MySQL Anda
   ```

6. **Setup Permissions**
   ```bash
   chmod 755 logs/
   chmod 755 uploads/ # jika ada
   ```

7. **Jalankan Aplikasi**
   - Akses melalui browser: `http://localhost/bazar-keliling`
   - Login default: `admin` / `admin123`

## ⚙️ Konfigurasi

### **Database Configuration**
File: `config/koneksi.php`
```php
$host = "localhost";     // Database host
$user = "root";          // Database username
$pass = "";              // Database password
   $db = "db-bazarkeliling";   // Database name
$port = 3307;            // Database port
```

### **Security Configuration**
File: `includes/auth_headers.php`
- Cache control headers
- XSS protection
- Frame options
- Content type options

### **Application Settings**
- **Timezone**: Asia/Jakarta
- **Language**: Indonesian (id)
- **Pagination**: 10 items per page
- **Session timeout**: 24 hours

## 📖 Penggunaan

### **1. Login ke Sistem**
- Buka browser dan akses aplikasi
- Masukkan username dan password
- Klik "Masuk" untuk login

### **2. Dashboard**
- Lihat statistik total lokasi, komoditas, dan jadwal
- Akses menu navigasi untuk fitur lainnya

### **3. Manajemen Lokasi**
- **Tambah Lokasi**: Klik "Tambah Lokasi" → isi form → simpan
- **Edit Lokasi**: Klik tombol "Edit" pada data yang ingin diubah
- **Hapus Lokasi**: Klik tombol "Hapus" → konfirmasi

### **4. Manajemen Komoditas**
- **Tambah Komoditas**: Isi nama, harga, dan pilih lokasi (opsional)
- **Dropdown Lokasi Cerdas**: Hanya menampilkan lokasi yang belum memiliki komoditas
- **Update Harga & Lokasi**: Edit komoditas untuk mengubah harga atau pindah lokasi
- **Pencarian**: Gunakan search box untuk mencari komoditas

### **5. Manajemen Jadwal**
- **Buat Jadwal**: Pilih lokasi → tentukan tanggal mulai/selesai → atur jam
- **Edit Jadwal**: Ubah tanggal atau jam sesuai kebutuhan
- **Validasi**: Sistem akan memvalidasi konflik jadwal

### **6. Laporan**
- **Lihat Laporan**: Akses menu "Laporan" - Menampilkan jadwal, lokasi, dan komoditas terintegrasi
- **Filter Tanggal**: Pilih "Terbaru", "Hari Ini", "Minggu Ini", "Bulan Ini", atau rentang tanggal custom
- **Export PDF**: Klik tombol "Export PDF" - Mengikuti filter yang dipilih
- **Export Excel**: Klik tombol "Export Excel" - Mengikuti filter yang dipilih
- **Pencarian**: Gunakan search box untuk mencari lokasi atau alamat
- **Nama File Otomatis**: File export otomatis diberi nama sesuai filter

## 🗄️ Struktur Database

### **Tabel Utama**

#### **admin**
```sql
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(255) DEFAULT NULL,
    email VARCHAR(255) DEFAULT NULL,
    telepon VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### **lokasi**
```sql
CREATE TABLE lokasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lokasi VARCHAR(255) NOT NULL,
    alamat TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### **komoditas**
```sql
CREATE TABLE komoditas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_komoditas VARCHAR(255) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    nama_lokasi_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nama_lokasi_id) REFERENCES lokasi(id) ON DELETE SET NULL
);
```

#### **jadwal**
```sql
CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lokasi_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lokasi_id) REFERENCES lokasi(id) ON DELETE CASCADE
);
```

### **Tabel Pendukung**

#### **activity_logs**
```sql
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    action VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### **scheduled_reports** (Advanced Feature)
```sql
CREATE TABLE scheduled_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    report_type ENUM('daily_summary', 'weekly_summary', 'monthly_summary', 'location_performance', 'commodity_analysis', 'schedule_overview') NOT NULL,
    schedule_type ENUM('daily', 'weekly', 'monthly', 'custom') NOT NULL,
    email_recipients TEXT NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_run DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## 📱 Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)
*Dashboard utama dengan statistik dan overview sistem*

### Manajemen Lokasi
![Lokasi](screenshots/lokasi.png)
*Interface untuk mengelola lokasi bazar*

### Manajemen Jadwal
![Jadwal](screenshots/jadwal.png)
*Sistem penjadwalan dengan tanggal mulai dan selesai*

### Laporan
![Laporan](screenshots/laporan.png)
*Sistem laporan dengan export PDF dan Excel*

## 🤝 Kontribusi

Kami menyambut kontribusi dari developer lain! Berikut cara berkontribusi:

### **Cara Berkontribusi**
1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### **Coding Standards**
- Gunakan PSR-4 autoloading
- Ikuti PSR-12 coding style
- Tulis komentar yang jelas
- Buat unit test untuk fitur baru
- Update dokumentasi jika diperlukan

### **Bug Reports**
Laporkan bug melalui [GitHub Issues](https://github.com/username/bazar-keliling/issues) dengan informasi:
- Deskripsi bug yang jelas
- Langkah untuk reproduce
- Expected vs actual behavior
- Screenshots (jika perlu)
- Environment details

## 📝 Changelog

### **v2.1.0 (Oktober 2024) - Latest**
#### 🆕 **New Features**
- ✅ **Relasi Komoditas-Lokasi**: Foreign key integration antara komoditas dan lokasi
- ✅ **Smart Dropdown**: Dropdown lokasi hanya menampilkan lokasi yang belum terpakai
- ✅ **Advanced Date Filtering**: Filter terbaru, hari ini, minggu ini, bulan ini, rentang tanggal
- ✅ **Smart Export**: Export PDF/Excel mengikuti filter yang dipilih
- ✅ **Dynamic Filenames**: Nama file export otomatis sesuai filter

#### 🔄 **Improvements**
- ✅ **Unified Reporting**: Laporan terintegrasi jadwal, lokasi, dan komoditas
- ✅ **Enhanced UI**: Filter interface yang lebih user-friendly
- ✅ **Better Data Integrity**: One-to-one relationship antara lokasi dan komoditas

#### 🗑️ **Removed**
- ❌ **Status Lokasi Page**: Dihapus untuk streamline interface

### **v2.0.0 (September 2024)**
#### 🆕 **Major Release**
- ✅ **Scheduled Reports**: Sistem laporan otomatis
- ✅ **Advanced Security**: Enhanced authentication dan authorization
- ✅ **Modern UI**: Complete redesign dengan Bootstrap 5
- ✅ **Performance Optimization**: Database indexing dan query optimization

## 🗺️ Roadmap

### **Fase 1: Core Enhancement (Q1 2024)**
- [ ] **Manajemen Pedagang/Vendor**
  - CRUD vendor
  - Profil vendor
  - Kategori usaha
- [ ] **Sistem Booking**
  - Reservasi stand
  - Konfirmasi booking
  - Status tracking
- [ ] **Multi-User System**
  - Role-based access
  - User management
  - Permission system

### **Fase 2: Business Features (Q2 2024)**
- [ ] **Payment Integration**
  - Gateway pembayaran
  - Invoice generation
  - Payment tracking
- [ ] **Advanced Analytics**
  - Revenue reports
  - Performance metrics
  - Trend analysis
- [ ] **Notification System**
  - Email notifications
  - SMS integration
  - Push notifications

### **Fase 3: Mobile & API (Q3 2024)**
- [ ] **Mobile Application**
  - Vendor mobile app
  - Customer mobile app
  - QR code integration
- [ ] **REST API**
  - API endpoints
  - API documentation
  - Rate limiting
- [ ] **Real-time Features**
  - WebSocket integration
  - Live updates
  - Chat system

### **Fase 4: Advanced Features (Q4 2024)**
- [ ] **AI/ML Integration**
  - Predictive analytics
  - Demand forecasting
  - Price optimization
- [ ] **IoT Integration**
  - Smart monitoring
  - Sensor data
  - Automated reporting
- [ ] **Enterprise Features**
  - Multi-tenant support
  - Advanced security
  - Scalability improvements

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE) - lihat file LICENSE untuk detail lengkap.

```
MIT License

Copyright (c) 2024 Dinas Ketahanan Pangan Semarang

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📞 Kontak & Support

### **Tim Pengembang**
- **Lead Developer**: [Nama Developer]
- **Email**: admin@bazarkeliling.com
- **Website**: [https://bazarkeliling.semarang.go.id](https://bazarkeliling.semarang.go.id)

### **Dinas Ketahanan Pangan Semarang**
- **Alamat**: Jl. Pemuda No. 148, Semarang
- **Telepon**: (024) 3549118
- **Email**: dkp@semarangkota.go.id

### **Support**
- **Documentation**: [Wiki](https://github.com/username/bazar-keliling/wiki)
- **Issues**: [GitHub Issues](https://github.com/username/bazar-keliling/issues)
- **Discussions**: [GitHub Discussions](https://github.com/username/bazar-keliling/discussions)

---

## 🙏 Acknowledgments

Terima kasih kepada:
- **Dinas Ketahanan Pangan Semarang** - untuk kepercayaan dan dukungan
- **Tim Developer** - untuk dedikasi dalam pengembangan
- **Community Contributors** - untuk feedback dan kontribusi
- **Open Source Libraries** - Bootstrap, mPDF, PhpSpreadsheet, dan lainnya

---

<div align="center">

**⭐ Jika proyek ini membantu Anda, berikan star di GitHub! ⭐**

Made with ❤️ for Dinas Ketahanan Pangan Semarang

</div>
1