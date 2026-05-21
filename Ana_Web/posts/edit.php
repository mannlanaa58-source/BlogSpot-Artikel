<?php
$judul_halaman = 'Edit Artikel';
include('../config/database.php');
include('../layout/header.php');

// Validasi ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Ambil data artikel
$query = "SELECT * FROM posts WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit;
}

$post = mysqli_fetch_assoc($result);

// Ambil daftar kategori
$query_kategori = "SELECT * FROM categories ORDER BY nama_kategori";
$result_kategori = mysqli_query($koneksi, $query_kategori);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-edit"></i> Edit Artikel</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Artikel *</label>
                <input type="text" class="form-control" id="judul" name="judul" required 
                       value="<?php echo htmlspecialchars($post['judul']); ?>">
            </div>

            <div class="mb-3">
                <label for="kategori_id" class="form-label">Kategori *</label>
                <select class="form-select" id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    mysqli_data_seek($result_kategori, 0);
                    while ($row = mysqli_fetch_assoc($result_kategori)) {
                        $selected = ($row['id'] == $post['kategori_id']) ? 'selected' : '';
                        echo '<option value="' . $row['id'] . '" ' . $selected . '>' . htmlspecialchars($row['nama_kategori']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Konten Artikel *</label>
                <textarea class="form-control" id="isi" name="isi" rows="8" required><?php echo htmlspecialchars($post['isi']); ?></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar (Opsional)</label>
                <input type="file" class="form-control" id="gambar" name="gambar" 
                       accept="image/*">
                <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
                <?php if ($post['gambar']) { ?>
                    <div class="mt-2">
                        <img src="../uploads/<?php echo $post['gambar']; ?>" alt="Gambar Artikel" style="max-width: 200px;">
                        <br>
                        <small class="text-muted">Gambar saat ini</small>
                    </div>
                <?php } ?>
            </div>

            <div class="mb-3">
                <label for="tanggal_dibuat" class="form-label">Tanggal & Waktu Publikasi *</label>
                <input type="datetime-local" class="form-control" id="tanggal_dibuat" name="tanggal_dibuat" 
                       value="<?php echo date('Y-m-d\TH:i', strtotime($post['tanggal_dibuat'])); ?>" required>
                <small class="text-muted">Ubah tanggal dan waktu publikasi artikel</small>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="dipublikasikan" 
                           name="dipublikasikan" value="1" <?php echo $post['dipublikasikan'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="dipublikasikan">
                        Publikasikan
                    </label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Artikel
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include('../layout/footer.php'); ?>
