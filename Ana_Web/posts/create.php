<?php
$judul_halaman = 'Buat Artikel Baru';
include('../config/database.php');
include('../layout/header.php');

// Ambil daftar kategori
$query_kategori = "SELECT * FROM categories ORDER BY nama_kategori";
$result_kategori = mysqli_query($koneksi, $query_kategori);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-pen"></i> Buat Artikel Baru</h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="store.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Artikel *</label>
                <input type="text" class="form-control" id="judul" name="judul" required 
                       placeholder="Masukkan judul artikel">
            </div>

            <div class="mb-3">
                <label for="kategori_id" class="form-label">Kategori *</label>
                <select class="form-select" id="kategori_id" name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($result_kategori)) {
                        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['nama_kategori']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="isi" class="form-label">Konten Artikel *</label>
                <textarea class="form-control" id="isi" name="isi" rows="8" required 
                          placeholder="Tulis konten artikel di sini..."></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar (Opsional)</label>
                <input type="file" class="form-control" id="gambar" name="gambar" 
                       accept="image/*">
                <small class="text-muted">Format: JPG, PNG, GIF (Max 2MB)</small>
            </div>

            <div class="mb-3">
                <label for="tanggal_dibuat" class="form-label">Tanggal & Waktu Publikasi *</label>
                <input type="datetime-local" class="form-control" id="tanggal_dibuat" name="tanggal_dibuat" 
                       value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                <small class="text-muted">Atur tanggal dan waktu publikasi artikel</small>
            </div>

            <div class="mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="dipublikasikan" 
                           name="dipublikasikan" value="1">
                    <label class="form-check-label" for="dipublikasikan">
                        Publikasikan sekarang
                    </label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Artikel
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include('../layout/footer.php'); ?>
