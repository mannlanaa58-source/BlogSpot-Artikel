-- ============================================
-- Database BlogSpot
-- ============================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS blogspot_db;
USE blogspot_db;

-- ============================================
-- Tabel Categories (Kategori)
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    deskripsi TEXT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diubah_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabel Posts (Artikel)
-- ============================================
CREATE TABLE IF NOT EXISTS posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    isi LONGTEXT NOT NULL,
    kategori_id INT,
    gambar VARCHAR(255),
    dipublikasikan BOOLEAN DEFAULT 0,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tanggal_diubah TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Index untuk performa
-- ============================================
CREATE INDEX idx_kategori_id ON posts(kategori_id);
CREATE INDEX idx_dipublikasikan ON posts(dipublikasikan);
CREATE INDEX idx_tanggal_dibuat ON posts(tanggal_dibuat);

-- ============================================
-- Data Contoh
-- ============================================

-- Insert kategori
INSERT INTO categories (nama_kategori, deskripsi) VALUES
('Teknologi', 'Berita dan artikel tentang teknologi terkini'),
('Lifestyle', 'Tips dan tren gaya hidup modern'),
('Travel', 'Rekomendasi destinasi wisata'),
('Kuliner', 'Resep dan review makanan'),
('Pendidikan', 'Tips dan trik pendidikan'),
('Bisnis', 'Strategi dan tips bisnis');

-- Insert artikel contoh
INSERT INTO posts (judul, isi, kategori_id, dipublikasikan) VALUES
(
    'Perkembangan Kecerdasan Buatan di 2026',
    'Kecerdasan buatan terus berkembang dengan pesat. Teknologi AI sekarang sudah digunakan dalam berbagai industri mulai dari kesehatan, pendidikan, hingga bisnis. 

Perkembangan terbaru menunjukkan bahwa AI tidak hanya mampu memproses data dengan cepat tetapi juga dapat memberikan insights yang bermakna untuk pengambilan keputusan bisnis.

Beberapa perusahaan tech terkemuka seperti OpenAI, Google, dan Meta terus berinovasi dalam mengembangkan model AI yang lebih canggih dan efisien.',
    1,
    1
),
(
    '5 Tips Gaya Hidup Sehat di Era Digital',
    'Hidup di era digital membawa banyak tantangan bagi kesehatan kita. Berikut adalah 5 tips untuk menjaga gaya hidup tetap sehat:

1. Atur Waktu Layar - Batasi penggunaan perangkat elektronik, terutama sebelum tidur.

2. Olahraga Teratur - Lakukan olahraga minimal 30 menit setiap hari untuk menjaga kebugaran.

3. Makan Sehat - Konsumsi makanan bergizi dan hindari makanan cepat saji berlebihan.

4. Istirahat Cukup - Tidur 7-8 jam setiap malam untuk pemulihan tubuh optimal.

5. Mindfulness - Praktikkan meditasi dan mindfulness untuk kesehatan mental.',
    2,
    1
),
(
    'Destinasi Wisata Tersembunyi di Indonesia',
    'Indonesia memiliki banyak destinasi wisata yang masih tersembunyi dan jarang dikunjungi wisatawan. Keindahan alam yang masih perawan menjadi daya tarik utama.

Beberapa tempat yang bisa Anda kunjungi antara lain Pulau Komodo, Danau Toba, dan berbagai pantai eksotis di Nusa Tenggara.

Dengan berkunjung ke destinasi-destinasi ini, Anda tidak hanya menikmati keindahan alam tetapi juga bisa mendukung pelestarian lingkungan lokal.',
    3,
    1
);
