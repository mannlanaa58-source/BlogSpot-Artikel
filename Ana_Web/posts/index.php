<?php
$judul_halaman = 'Daftar Artikel';
include('../config/database.php');
include('../layout/header.php');

// Ambil data artikel
$query = "SELECT p.*, c.nama_kategori 
          FROM posts p
          LEFT JOIN categories c ON p.kategori_id = c.id
          ORDER BY p.tanggal_dibuat DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-list"></i> Daftar Artikel</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="create.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Artikel Baru
        </a>
    </div>
</div>

<?php
// Pesan sukses/gagal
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

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) {
                        $status = $row['dipublikasikan'] ? 'Dipublikasikan' : 'Draft';
                        $status_class = $row['dipublikasikan'] ? 'success' : 'warning';
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['judul']); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo substr(htmlspecialchars($row['isi']), 0, 50); ?>...</small>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($row['nama_kategori'] ?? 'Uncategorized'); ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo format_tanggal_jam($row['tanggal_dibuat']); ?></small>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $status_class; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return konfirmasiHapus('artikel');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center text-muted py-5">Belum ada artikel. <a href="create.php">Buat artikel baru</a></td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../layout/footer.php'); ?>
