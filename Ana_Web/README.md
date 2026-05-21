# BlogSpot - Aplikasi Blog Sederhana

Platform blogging modern yang memungkinkan Anda membuat, mengedit, dan menghapus artikel dengan mudah.

## 🎯 Fitur Utama

- ✅ **Manajemen Artikel** - Buat, edit, dan hapus artikel
- ✅ **Kategori Dinamis** - Organisir artikel berdasarkan kategori
- ✅ **Upload Gambar** - Tambahkan gambar untuk setiap artikel
- ✅ **Publikasi/Draft** - Kontrol kapan artikel dipublikasikan
- ✅ **Responsive Design** - Dioptimalkan untuk desktop dan mobile
- ✅ **Dashboard Intuitif** - Interface yang user-friendly

## 📁 Struktur Folder

```
blogspot/
├── config/
│   └── database.php          # Konfigurasi koneksi database
├── layout/
│   ├── header.php            # Header & Navigasi (Bootstrap 5)
│   └── footer.php            # Footer & Script
├── posts/                    # Modul Artikel
│   ├── index.php             # Daftar artikel
│   ├── create.php            # Form buat artikel
│   ├── store.php             # Simpan artikel baru
│   ├── edit.php              # Form edit artikel
│   ├── update.php            # Update artikel
│   └── delete.php            # Hapus artikel
├── categories/               # Modul Kategori
│   ├── index.php             # Kelola kategori
│   └── delete.php            # Hapus kategori
├── uploads/                  # Folder gambar artikel
├── index.php                 # Halaman utama
├── post.php                  # Detail artikel
└── database.sql              # Skema dan data contoh
```

## 🚀 Instalasi

### 1. Download File
Letakkan folder `blogspot` ke dalam folder:
```
C:\xampp\htdocs\Ana_Web\
```

### 2. Setup Database

#### Menggunakan phpMyAdmin:
1. Buka `http://localhost/phpmyadmin`
2. Klik "SQL" di menu atas
3. Buka file `database.sql` dan copy seluruh kode
4. Paste ke phpMyAdmin dan klik "Go"
5. Database akan terbuat otomatis

#### Atau menggunakan Command Line:
```bash
mysql -u root -p < database.sql
```

### 3. Konfigurasi Database

Edit file `config/database.php` sesuai dengan setting MySQL Anda:

```php
$host = 'localhost';      // Host MySQL
$user = 'root';           // Username MySQL
$password = '';           // Password MySQL (kosong untuk default)
$database = 'blogspot_db'; // Nama database
```

### 4. Akses Aplikasi

Buka browser dan akses:
- **Halaman Utama**: `http://localhost/Ana_Web/blogspot/`
- **Dashboard Artikel**: `http://localhost/Ana_Web/blogspot/posts/`
- **Kelola Kategori**: `http://localhost/Ana_Web/blogspot/categories/`

## 📖 Panduan Penggunaan

### Membuat Artikel Baru

1. Klik menu "Artikel" → "Artikel Baru"
2. Isi form dengan:
   - **Judul** - Judul artikel (wajib)
   - **Kategori** - Pilih kategori (wajib)
   - **Konten** - Tulis isi artikel (wajib)
   - **Gambar** - Upload gambar (opsional)
   - **Publikasikan** - Centang untuk langsung dipublikasikan
3. Klik "Simpan Artikel"

### Mengedit Artikel

1. Klik menu "Artikel"
2. Klik tombol Edit (✏️) pada artikel yang ingin diubah
3. Ubah data sesuai kebutuhan
4. Klik "Update Artikel"

### Menghapus Artikel

1. Klik menu "Artikel"
2. Klik tombol Hapus (🗑️) pada artikel yang ingin dihapus
3. Konfirmasi penghapusan

### Mengelola Kategori

1. Klik menu "Kategori"
2. Isi form "Kategori Baru" untuk membuat kategori baru
3. Kategori yang sudah ada akan ditampilkan di sebelah kanan
4. Klik tombol Hapus untuk menghapus kategori (hanya jika tidak ada artikel)

### Membaca Artikel

1. Di halaman utama, artikel terbaru ditampilkan
2. Klik "Baca Selengkapnya" untuk membaca artikel lengkap
3. Di halaman detail artikel, Anda bisa melihat artikel terkait

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 7+
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5
- **Icons**: Font Awesome 6
- **JavaScript**: Bootstrap Bundle & jQuery

## 📋 Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau MariaDB 10.1+
- Apache Web Server
- Minimum 2GB RAM

## 🔒 Keamanan

Aplikasi ini menggunakan:
- `mysqli_real_escape_string()` untuk mencegah SQL Injection
- `htmlspecialchars()` untuk mencegah XSS
- Validasi file upload
- Batas ukuran file upload 2MB

## ⚙️ Troubleshooting

### Error: "Koneksi Database Gagal"
- Pastikan MySQL/MariaDB sudah berjalan
- Cek konfigurasi di `config/database.php`
- Pastikan username dan password MySQL benar

### Gambar tidak tampil
- Pastikan folder `uploads/` sudah dibuat
- Cek permission folder (pastikan writable)
- Pastikan file gambar valid

### Kategori tidak bisa dihapus
- Kategori tidak bisa dihapus jika masih ada artikel yang menggunakannya
- Hapus atau ubah kategori semua artikel yang terkait terlebih dahulu

## 📝 Lisensi

Aplikasi ini adalah proyek open source dan dapat digunakan secara gratis.

## 💡 Tips & Trik

1. **Backup Database Reguler** - Backup database Anda secara rutin
2. **Update Konten** - Perbarui artikel secara berkala untuk SEO lebih baik
3. **Gunakan Kategori** - Organisir artikel dengan kategori yang tepat
4. **Tambah Gambar** - Gambar membuat artikel lebih menarik
5. **Review Sebelum Publikasi** - Selalu review artikel sebelum dipublikasikan

## 🚀 Pengembangan Lebih Lanjut

Fitur yang bisa ditambahkan di masa depan:
- [ ] Sistem komentar
- [ ] Search artikel
- [ ] Tag artikel
- [ ] Export ke PDF
- [ ] Social media sharing
- [ ] Analytics
- [ ] User authentication
- [ ] Scheduled publishing

---

**Dibuat dengan ❤️ untuk blogger Indonesia**

Semoga aplikasi ini membantu Anda dalam membuat blog yang awesome! 🎉
