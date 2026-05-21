<?php
include('../config/database.php');

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Ambil data gambar untuk dihapus
$query_get = "SELECT gambar FROM posts WHERE id = $id";
$result_get = mysqli_query($koneksi, $query_get);

if (mysqli_num_rows($result_get) > 0) {
    $post = mysqli_fetch_assoc($result_get);
    
    // Hapus gambar jika ada
    if ($post['gambar'] && file_exists('../uploads/' . $post['gambar'])) {
        unlink('../uploads/' . $post['gambar']);
    }

    // Query delete
    $query_delete = "DELETE FROM posts WHERE id = $id";
    
    if (mysqli_query($koneksi, $query_delete)) {
        header('Location: index.php?status=berhasil');
    } else {
        header('Location: index.php?status=gagal');
    }
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
