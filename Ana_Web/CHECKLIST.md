# BlogSpot - Checklist Instalasi

## ✅ Checklist Setup Awal

Gunakan checklist ini untuk memastikan semua setting sudah benar.

---

### 📦 PERSIAPAN
- [ ] Download semua file BlogSpot
- [ ] Letakkan di folder: `C:\xampp\htdocs\Ana_Web\blogspot\`
- [ ] Pastikan XAMPP sudah berjalan (Apache & MySQL ON)

---

### 🗄️ DATABASE

#### A. Import Database
- [ ] Buka http://localhost/phpmyadmin
- [ ] Pilih tab "SQL"
- [ ] Buka file `database.sql`
- [ ] Copy-paste seluruh kode SQL
- [ ] Klik tombol "Go"
- [ ] Database `blogspot_db` berhasil dibuat
- [ ] Tabel `categories` dan `posts` berhasil dibuat

**atau menggunakan command line:**
```bash
mysql -u root -p < database.sql
```
- [ ] Database berhasil di-import

#### B. Verifikasi Database
- [ ] Di phpMyAdmin, pilih database `blogspot_db`
- [ ] Lihat tabel `categories` ada
- [ ] Lihat tabel `posts` ada
- [ ] Data sample ada (3 kategori + 3 artikel)

---

### ⚙️ KONFIGURASI

#### A. Edit Config Database
- [ ] Buka file: `config/database.php`
- [ ] Set `$host = 'localhost'` ✓
- [ ] Set `$user = 'root'` (sesuaikan jika berbeda)
- [ ] Set `$password = ''` (sesuaikan jika ada password)
- [ ] Set `$database = 'blogspot_db'` ✓
- [ ] Save file

#### B. Test Koneksi
- [ ] Buka browser: http://localhost/Ana_Web/blogspot/
- [ ] Halaman beranda tampil normal
- [ ] Tidak ada error "Koneksi Database Gagal"
- [ ] Data sample artikel tampil

---

### 📁 FOLDER SETUP

#### A. Buat Folder Uploads
- [ ] Di folder `blogspot/`, buat folder baru: `uploads`
- [ ] Struktur menjadi: `blogspot/uploads/`

#### B. Set Permissions (jika diperlukan)
- [ ] Klik kanan folder `uploads`
- [ ] Properties → Security
- [ ] Set write permission untuk user Anda
- [ ] atau via command: `chmod 755 uploads`

---

### 🧪 TEST SEMUA FITUR

#### A. Test Halaman Utama
- [ ] Akses: http://localhost/Ana_Web/blogspot/
- [ ] Logo & navbar tampil
- [ ] Hero section tampil
- [ ] Artikel sample tampil (6 artikel terbaru)
- [ ] Statistik tampil (jumlah artikel, kategori, dll)
- [ ] Footer tampil

#### B. Test Baca Artikel
- [ ] Klik "Baca Selengkapnya" pada salah satu artikel
- [ ] Halaman detail artikel tampil
- [ ] Konten artikel lengkap tampil
- [ ] Gambar tampil (jika ada)
- [ ] Info tanggal & kategori tampil
- [ ] Artikel terkait tampil di bawah
- [ ] Klik link artikel terkait → berjalan normal

#### C. Test Menu Artikel
- [ ] Klik menu "Artikel" atau "Lihat Semua Artikel"
- [ ] Tabel artikel tampil
- [ ] Menampilkan semua artikel (published & draft)
- [ ] Status badge tampil
- [ ] Tombol Edit & Hapus ada

#### D. Test Buat Artikel Baru
- [ ] Klik tombol "Artikel Baru"
- [ ] Form tampil dengan field:
  - [ ] Judul (required)
  - [ ] Kategori (required)
  - [ ] Konten (required)
  - [ ] Gambar (optional)
  - [ ] Publikasikan checkbox
- [ ] Isi semua field required
- [ ] Upload gambar (JPG/PNG, max 2MB)
- [ ] Centang "Publikasikan sekarang"
- [ ] Klik "Simpan Artikel"
- [ ] Muncul alert "Operasi berhasil"
- [ ] Redirect ke daftar artikel
- [ ] Artikel baru tampil di list

#### E. Test Edit Artikel
- [ ] Di daftar artikel, klik tombol Edit (✏️)
- [ ] Form edit tampil dengan data terupdate
- [ ] Ubah beberapa field
- [ ] Ubah gambar (atau kosongkan)
- [ ] Klik "Update Artikel"
- [ ] Muncul alert "Operasi berhasil"
- [ ] Perubahan tersimpan dengan benar

#### F. Test Hapus Artikel
- [ ] Di daftar artikel, klik tombol Hapus (🗑️)
- [ ] Muncul dialog konfirmasi
- [ ] Klik OK untuk konfirmasi
- [ ] Alert "Operasi berhasil" muncul
- [ ] Artikel hilang dari list
- [ ] Folder uploads tidak punya file gambar artikel itu lagi

#### G. Test Menu Kategori
- [ ] Klik menu "Kategori"
- [ ] Form "Kategori Baru" tampil di sebelah kiri
- [ ] Daftar kategori tampil di sebelah kanan
- [ ] Menampilkan jumlah artikel per kategori

#### H. Test Buat Kategori
- [ ] Isi form "Kategori Baru":
  - [ ] Nama kategori
  - [ ] Deskripsi (opsional)
- [ ] Klik "Tambah Kategori"
- [ ] Kategori baru tampil di daftar
- [ ] Jumlah artikel = 0

#### I. Test Hapus Kategori
- [ ] Klik tombol Hapus pada kategori yang kosong
- [ ] Dialog konfirmasi muncul
- [ ] Kategori berhasil dihapus
- [ ] Tidak bisa menghapus kategori yang punya artikel

---

### 🎨 VISUAL TEST

- [ ] Layout responsif di desktop
- [ ] Layout responsif di mobile (test dengan browser resize)
- [ ] Navbar collapse di mobile
- [ ] Warna & styling konsisten
- [ ] Bootstrap classes bekerja dengan baik
- [ ] Font Awesome icons tampil dengan benar
- [ ] Alert notifications tampil dengan baik
- [ ] Modal/dialog tampil dengan benar

---

### 🔒 SECURITY CHECK

- [ ] SQL Injection test → tidak bisa inject
- [ ] XSS Prevention test → script tidak jalan
- [ ] File upload validation bekerja (reject file besar/tidak valid)
- [ ] Password MySQL aman
- [ ] Folder uploads accessible tapi tidak executable

---

### 📝 DOKUMENTASI

- [ ] Baca file README.md
- [ ] Pahami struktur folder
- [ ] Pahami alur CRUD artikel
- [ ] Pahami alur kategori

---

### 🚀 SIAP DIGUNAKAN

Jika semua checklist ✅ berhasil, aplikasi BlogSpot Anda siap digunakan!

---

## ⚠️ Jika Ada Masalah

### Error: "Koneksi Database Gagal"
- [ ] Pastikan MySQL service running
- [ ] Cek konfigurasi di `config/database.php`
- [ ] Periksa username/password MySQL
- [ ] Cek apakah database `blogspot_db` ada

### Error: "Upload failed" atau gambar tidak tampil
- [ ] Buat folder `uploads` di root blogspot
- [ ] Set folder permission ke 755 atau writable
- [ ] Cek ukuran file (max 2MB)
- [ ] Cek format file (JPG, PNG, GIF)

### Halaman blank atau 500 error
- [ ] Cek PHP error log
- [ ] Cek Apache error log
- [ ] Enable error reporting di PHP (development only)
- [ ] Verifikasi syntax PHP

### Navigasi tidak berjalan
- [ ] Pastikan path URL benar
- [ ] Cek apakah file target ada
- [ ] Clear browser cache (Ctrl+F5)

---

## 📞 Support & Help

Jika masih ada masalah:
1. Baca file README.md
2. Cek dokumentasi di folder
3. Review error message yang muncul
4. Cek kembali konfigurasi database

---

**Selamat! BlogSpot Anda siap digunakan! 🎉**
