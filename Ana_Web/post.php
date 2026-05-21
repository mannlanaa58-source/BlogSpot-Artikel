<?php
$judul_halaman = 'Detail Artikel';
include('config/database.php');
include('layout/header.php');

// Validasi ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);

// Ambil data artikel
$query = "SELECT p.*, c.nama_kategori 
          FROM posts p
          LEFT JOIN categories c ON p.kategori_id = c.id
          WHERE p.id = $id AND p.dipublikasikan = 1";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit;
}

$post = mysqli_fetch_assoc($result);
?>

<div class="row mb-5">
    <div class="col-lg-8 offset-lg-2">
        <!-- Artikel Header -->
        <article>
            <header class="mb-4">
                <h1 class="display-5 fw-bold mb-3">
                    <?php echo htmlspecialchars($post['judul']); ?>
                </h1>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <span class="badge bg-primary">
                        <i class="fas fa-th-list"></i> 
                        <?php echo htmlspecialchars($post['nama_kategori'] ?? 'Uncategorized'); ?>
                    </span>
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt"></i> 
                        <?php echo format_tanggal_lengkap($post['tanggal_dibuat']); ?>
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-clock"></i> 
                        <?php echo date('H:i', strtotime($post['tanggal_dibuat'])); ?>
                    </small>
                    <?php if ($post['tanggal_diubah'] != $post['tanggal_dibuat']) { ?>
                        <small class="text-muted">
                            <i class="fas fa-edit"></i> 
                            Diperbarui: <?php echo format_tanggal_jam($post['tanggal_diubah']); ?>
                        </small>
                    <?php } ?>
                </div>
            </header>

            <!-- Gambar Artikel -->
            <?php if ($post['gambar']) { ?>
                <div class="mb-4">
                    <img src="uploads/<?php echo htmlspecialchars($post['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($post['judul']); ?>" 
                         class="img-fluid rounded" style="max-width: 100%;">
                </div>
            <?php } ?>

            <!-- Konten Artikel -->
            <div class="article-content fs-5 lh-lg mb-5">
                <?php 
                // Parse paragraph dari isi
                $paragraphs = explode("\n\n", htmlspecialchars($post['isi']));
                foreach ($paragraphs as $paragraph) {
                    if (!empty(trim($paragraph))) {
                        echo '<p>' . nl2br($paragraph) . '</p>';
                    }
                }
                ?>
            </div>

            <!-- Info Tambahan -->
            <div class="bg-light p-4 rounded mb-4">
                <p class="mb-0 text-muted">
                    <small>
                        <strong>Kategori:</strong> 
                        <a href="index.php" class="text-decoration-none">
                            <?php echo htmlspecialchars($post['nama_kategori'] ?? 'Uncategorized'); ?>
                        </a>
                    </small>
                </p>
            </div>
        </article>

        <!-- Navigasi -->
        <div class="d-flex justify-content-between mt-5 pt-4 border-top">
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
            <a href="posts/index.php" class="btn btn-outline-primary">
                <i class="fas fa-list"></i> Lihat Semua Artikel
            </a>
        </div>

        <!-- Artikel Terkait -->
        <div class="mt-5 pt-5 border-top">
            <h3 class="mb-4">
                <i class="fas fa-link"></i> Artikel Terkait
            </h3>
            <?php
            // Ambil artikel lain dari kategori yang sama
            $related_query = "SELECT id, judul, tanggal_dibuat 
                            FROM posts 
                            WHERE kategori_id = " . $post['kategori_id'] . " 
                            AND id != $id 
                            AND dipublikasikan = 1
                            ORDER BY tanggal_dibuat DESC
                            LIMIT 3";
            $related_result = mysqli_query($koneksi, $related_query);

            if (mysqli_num_rows($related_result) > 0) {
                echo '<ul class="list-group list-group-flush">';
                while ($related = mysqli_fetch_assoc($related_result)) {
                    echo '<li class="list-group-item">
                            <a href="post.php?id=' . $related['id'] . '" class="text-decoration-none text-dark">
                                ' . htmlspecialchars($related['judul']) . '
                            </a>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt"></i> 
                                ' . date('d M Y', strtotime($related['tanggal_dibuat'])) . '
                            </small>
                          </li>';
                }
                echo '</ul>';
            } else {
                echo '<p class="text-muted">Belum ada artikel terkait lainnya.</p>';
            }
            ?>
        </div>
    </div>
</div>

<?php include('layout/footer.php'); ?>
