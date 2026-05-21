#!/usr/bin/env php
<?php
/**
 * BlogSpot - Setup & Installation Guide
 * 
 * File ini berisi panduan instalasi dan setup awal
 */

echo "
╔═══════════════════════════════════════════════════════════════╗
║                                                               ║
║              🚀 SELAMAT DATANG DI BLOGSPOT 🚀                ║
║                                                               ║
║           Platform Blogging Sederhana & Cepat                ║
║                                                               ║
╚═══════════════════════════════════════════════════════════════╝

📋 PANDUAN SETUP CEPAT:
========================

Langkah 1: Setup Database
--------------------------
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Pilih tab 'SQL'
3. Copy-paste isi file 'database.sql'
4. Klik 'Go' untuk menjalankan

Atau gunakan command line:
   mysql -u root -p < database.sql

Langkah 2: Konfigurasi Database
--------------------------------
Edit file: config/database.php

Sesuaikan dengan pengaturan MySQL Anda:
   \$host = 'localhost';
   \$user = 'root';              ← Ubah sesuai username MySQL Anda
   \$password = '';              ← Ubah sesuai password MySQL Anda
   \$database = 'blogspot_db';   ← Nama database

Langkah 3: Buat Folder Uploads
-------------------------------
Buat folder 'uploads' di folder blogspot:
   blogspot/
   ├── uploads/   ← Buat folder ini
   ├── config/
   ├── posts/
   └── ...

Langkah 4: Test Aplikasi
------------------------
Buka browser Anda:
   http://localhost/Ana_Web/blogspot/

📁 STRUKTUR FOLDER:
===================
blogspot/
├── config/
│   └── database.php                    → Konfigurasi DB
├── layout/
│   ├── header.php                      → Header & Navbar
│   └── footer.php                      → Footer & Script
├── posts/
│   ├── index.php                       → Daftar Artikel
│   ├── create.php                      → Form Buat Artikel
│   ├── store.php                       → Proses Simpan
│   ├── edit.php                        → Form Edit Artikel
│   ├── update.php                      → Proses Update
│   └── delete.php                      → Proses Hapus
├── categories/
│   ├── index.php                       → Kelola Kategori
│   └── delete.php                      → Hapus Kategori
├── uploads/                            → Gambar Artikel ⭐ BUAT FOLDER INI
├── index.php                           → Halaman Utama
├── post.php                            → Detail Artikel
├── database.sql                        → Skema Database
├── README.md                           → Dokumentasi Lengkap
└── .gitignore                          → Git ignore

⚙️ PERSYARATAN SISTEM:
======================
✓ PHP 7.4 atau lebih tinggi
✓ MySQL 5.7 atau MariaDB 10.1+
✓ Apache Web Server (XAMPP)
✓ Koneksi Internet (untuk Bootstrap & Font Awesome CDN)

✨ FITUR UTAMA:
===============
✓ Buat Artikel Baru
✓ Edit Artikel
✓ Hapus Artikel  
✓ Upload Gambar
✓ Kategori Dinamis
✓ Publikasi/Draft Mode
✓ Dashboard Intuitif
✓ Mobile Responsive

🔒 KEAMANAN:
=============
✓ SQL Injection Prevention (mysqli_real_escape_string)
✓ XSS Prevention (htmlspecialchars)
✓ File Upload Validation
✓ Size Limit 2MB per gambar
✓ MIME Type Checking

❓ TROUBLESHOOTING:
==================

Q: Database connection failed?
A: - Pastikan MySQL running
   - Cek setting di config/database.php
   - Periksa username/password MySQL

Q: Gambar tidak upload?
A: - Buat folder 'uploads' di root blogspot
   - Set permission folder ke 755 atau writable
   - Pastikan format: JPG, PNG, GIF
   - Max size: 2MB

Q: Halaman blank atau error?
A: - Enable error reporting di PHP
   - Cek file log Apache/PHP
   - Verifikasi koneksi database

Q: Kategori tidak bisa dihapus?
A: - Kategori hanya bisa dihapus jika kosong
   - Pindahkan/hapus semua artikel di kategori tersebut

📚 DOKUMENTASI LENGKAP:
=======================
Baca file README.md untuk dokumentasi lengkap

🎓 CARA MENGGUNAKAN:
====================

1. MEMBUAT ARTIKEL:
   - Klik menu Artikel → Artikel Baru
   - Isi form (Judul, Kategori, Konten wajib)
   - Upload gambar (opsional)
   - Centang 'Publikasikan sekarang' jika ingin langsung terbit
   - Klik 'Simpan Artikel'

2. MENGEDIT ARTIKEL:
   - Klik menu Artikel
   - Klik tombol Edit (✏️)
   - Ubah data sesuai kebutuhan
   - Klik 'Update Artikel'

3. MENGHAPUS ARTIKEL:
   - Klik menu Artikel
   - Klik tombol Hapus (🗑️)
   - Konfirmasi penghapusan

4. KELOLA KATEGORI:
   - Klik menu Kategori
   - Isi form 'Kategori Baru' untuk membuat
   - Kategori yang ada ditampilkan di sebelah kanan
   - Klik Hapus untuk menghapus kategori kosong

5. MEMBACA ARTIKEL:
   - Di halaman utama klik 'Baca Selengkapnya'
   - Atau klik 'Lihat Semua Artikel'
   - Di halaman detail ada artikel terkait

🚀 NEXT STEPS:
==============
1. Buat folder 'uploads'
2. Import database.sql ke MySQL
3. Edit config/database.php sesuai setting Anda
4. Buka http://localhost/Ana_Web/blogspot/
5. Mulai buat artikel!

💡 TIPS:
========
- Selalu backup database secara rutin
- Review artikel sebelum publikasi
- Gunakan kategori untuk organisir artikel
- Tambahkan gambar untuk artikel lebih menarik
- Update konten secara berkala

📞 SUPPORT:
===========
Jika ada masalah, cek:
1. File README.md
2. Error log di folder uploads
3. PHP error log
4. MySQL error log

═══════════════════════════════════════════════════════════════

Selamat menikmati BlogSpot! 🎉
Happy Blogging! ✍️

═══════════════════════════════════════════════════════════════
";
?>
