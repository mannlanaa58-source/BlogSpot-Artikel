<?php
include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $kategori_id = isset($_POST['kategori_id']) ? intval($_POST['kategori_id']) : NULL;
    $dipublikasikan = isset($_POST['dipublikasikan']) ? 1 : 0;
    
    // Konversi tanggal dari format datetime-local ke format database
    $tanggal_dibuat = mysqli_real_escape_string($koneksi, $_POST['tanggal_dibuat']);
    $tanggal_dibuat = str_replace('T', ' ', $tanggal_dibuat) . ':00'; // Format: YYYY-MM-DD HH:ii:ss
    
    $gambar = NULL;

    // Handle file upload
    if ($_FILES['gambar']['error'] == 0) {
        $file_name = $_FILES['gambar']['name'];
        $file_size = $_FILES['gambar']['size'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validasi file
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (in_array($file_ext, $allowed_ext) && $file_size <= $max_size) {
            $new_file_name = 'gambar_' . time() . '.' . $file_ext;
            $upload_path = '../uploads/' . $new_file_name;

            // Buat folder uploads jika belum ada
            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0755, true);
            }

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $gambar = $new_file_name;
            }
        }
    }

    // Query insert
    $query = "INSERT INTO posts (judul, isi, kategori_id, gambar, dipublikasikan, tanggal_dibuat, tanggal_diubah) 
              VALUES ('$judul', '$isi', $kategori_id, " . ($gambar ? "'$gambar'" : "NULL") . ", $dipublikasikan, '$tanggal_dibuat', NOW())";

    if (mysqli_query($koneksi, $query)) {
        header('Location: index.php?status=berhasil');
        exit;
    } else {
        header('Location: create.php?status=gagal');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>
