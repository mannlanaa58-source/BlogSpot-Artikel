<?php
include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $kategori_id = isset($_POST['kategori_id']) ? intval($_POST['kategori_id']) : NULL;
    $dipublikasikan = isset($_POST['dipublikasikan']) ? 1 : 0;
    
    // Konversi tanggal dari format datetime-local ke format database
    $tanggal_dibuat = mysqli_real_escape_string($koneksi, $_POST['tanggal_dibuat']);
    $tanggal_dibuat = str_replace('T', ' ', $tanggal_dibuat) . ':00'; // Format: YYYY-MM-DD HH:ii:ss

    // Ambil data gambar lama
    $query_get = "SELECT gambar FROM posts WHERE id = $id";
    $result_get = mysqli_query($koneksi, $query_get);
    $post = mysqli_fetch_assoc($result_get);
    $gambar = $post['gambar'];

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
                // Hapus gambar lama
                if ($gambar && file_exists('../uploads/' . $gambar)) {
                    unlink('../uploads/' . $gambar);
                }
                $gambar = $new_file_name;
            }
        }
    }

    // Query update
    $query = "UPDATE posts SET 
              judul = '$judul', 
              isi = '$isi', 
              kategori_id = $kategori_id, 
              gambar = " . ($gambar ? "'$gambar'" : "NULL") . ", 
              dipublikasikan = $dipublikasikan, 
              tanggal_dibuat = '$tanggal_dibuat',
              tanggal_diubah = NOW() 
              WHERE id = $id";

    if (mysqli_query($koneksi, $query)) {
        header('Location: index.php?status=berhasil');
        exit;
    } else {
        header('Location: edit.php?id=' . $id . '&status=gagal');
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>
