<?php
include('../config/database.php');

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Cek apakah kategori memiliki artikel
$check_query = "SELECT COUNT(*) as total FROM posts WHERE kategori_id = $id";
$check_result = mysqli_query($koneksi, $check_query);
$check_row = mysqli_fetch_assoc($check_result);

if ($check_row['total'] > 0) {
    // Jika ada artikel, hapus relasi dulu atau redirect
    header('Location: index.php?status=gagal&msg=Kategori memiliki artikel');
} else {
    // Hapus kategori
    $query_delete = "DELETE FROM categories WHERE id = $id";
    
    if (mysqli_query($koneksi, $query_delete)) {
        header('Location: index.php?status=berhasil');
    } else {
        header('Location: index.php?status=gagal');
    }
}
exit;
?>
