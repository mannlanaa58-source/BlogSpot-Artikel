<?php
$judul_halaman = 'Kelola Kategori';
include('../config/database.php');
include('../layout/header.php');

// Handle tambah kategori
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $nama_kategori = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');

    if (!empty($nama_kategori)) {
        $query = "INSERT INTO categories (nama_kategori, deskripsi) VALUES ('$nama_kategori', '$deskripsi')";
        if (mysqli_query($koneksi, $query)) {
            $status = 'berhasil';
        } else {
            $status = 'gagal';
        }
    } else {
        $status = 'gagal';
    }

    header('Location: index.php?status=' . $status);
    exit;
}

// Ambil data kategori
$query = "SELECT * FROM categories ORDER BY nama_kategori";
$result = mysqli_query($koneksi, $query);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-th-list"></i> Kelola Kategori</h2>
    </div>
</div>

<?php
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'berhasil') {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> Operasi berhasil!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    } elseif ($_GET['status'] == 'gagal') {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> Operasi gagal!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
}
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus"></i> Kategori Baru</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="nama_kategori" class="form-label">Nama Kategori *</label>
                        <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" 
                               required placeholder="Misal: Teknologi, Lifestyle, dll">
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  rows="3" placeholder="Deskripsi kategori (opsional)"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Tambah Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Daftar Kategori</h5>
            </div>
            <div class="card-body">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    echo '<div class="list-group">';
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Hitung jumlah post di kategori ini
                        $count_query = "SELECT COUNT(*) as total FROM posts WHERE kategori_id = " . $row['id'];
                        $count_result = mysqli_query($koneksi, $count_query);
                        $count_row = mysqli_fetch_assoc($count_result);
                        $total_posts = $count_row['total'];

                        echo '
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">' . htmlspecialchars($row['nama_kategori']) . '</h6>
                                <small class="text-muted">' . htmlspecialchars($row['deskripsi'] ?? 'Tidak ada deskripsi') . '</small>
                                <br>
                                <small class="text-info"><i class="fas fa-file-alt"></i> ' . $total_posts . ' artikel</small>
                            </div>
                            <a href="delete.php?id=' . $row['id'] . '" class="btn btn-sm btn-danger" 
                               onclick="return confirm(\'Kategori akan dihapus. Pastikan tidak ada artikel di kategori ini.\');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>';
                    }
                    echo '</div>';
                } else {
                    echo '<p class="text-center text-muted">Belum ada kategori. Buat kategori baru di sebelah kiri.</p>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>
