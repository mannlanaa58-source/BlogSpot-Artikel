<?php
$judul_halaman = 'Beranda';
include('config/database.php');
include('layout/header.php');

// Ambil artikel yang dipublikasikan dengan limit
$query = "SELECT p.*, c.nama_kategori 
          FROM posts p
          LEFT JOIN categories c ON p.kategori_id = c.id
          WHERE p.dipublikasikan = 1
          ORDER BY p.tanggal_dibuat DESC
          LIMIT 6";
$result = mysqli_query($koneksi, $query);
?>

<!-- HERO SECTION -->
<section class="py-5 bg-light rounded-3 mb-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold">
                    <i class="fas fa-blog text-primary"></i> Selamat Datang di BlogSpot
                </h1>
                <p class="lead mt-3">
                    Platform blogging modern untuk berbagi cerita, ide, dan pengetahuan dengan dunia.
                </p>
                <div class="mt-4">
                    <a href="posts/index.php" class="btn btn-primary btn-lg me-2">
                        <i class="fas fa-book-open"></i> Baca Artikel
                    </a>
                    <a href="categories/index.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-th-list"></i> Jelajahi Kategori
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="display-3">
                    <i class="fas fa-pencil-alt text-primary"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ARTIKEL TERBARU -->
<section class="mb-5">
    <h2 class="mb-4">
        <i class="fas fa-star"></i> Artikel Terbaru
    </h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="row g-4">';
        while ($row = mysqli_fetch_assoc($result)) {
            $gambar_url = $row['gambar'] ? 'uploads/' . $row['gambar'] : 'https://via.placeholder.com/400x200?text=No+Image';
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card card-hover h-100">
                    <img src="<?php echo $gambar_url; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['judul']); ?>" 
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">
                            <?php echo htmlspecialchars($row['nama_kategori'] ?? 'Uncategorized'); ?>
                        </span>
                        <h5 class="card-title">
                            <a href="post.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark">
                                <?php echo htmlspecialchars($row['judul']); ?>
                            </a>
                        </h5>
                        <p class="card-text text-muted small">
                            <?php echo substr(htmlspecialchars($row['isi']), 0, 100); ?>...
                        </p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <small class="text-muted">
                            <i class="fas fa-calendar-alt"></i> 
                            <?php echo format_tanggal_lengkap($row['tanggal_dibuat']); ?>
                        </small>
                        <div class="mt-2">
                            <a href="post.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-arrow-right"></i> Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        echo '</div>';
        echo '<div class="text-center mt-5">
                <a href="posts/index.php" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-list"></i> Lihat Semua Artikel
                </a>
              </div>';
    } else {
        echo '<div class="alert alert-info text-center py-5">
                <i class="fas fa-info-circle"></i> Belum ada artikel yang dipublikasikan.
              </div>';
    }
    ?>
</section>

<!-- STATISTIK -->
<section class="py-5 bg-light rounded-3">
    <div class="container">
        <div class="row text-center">
            <?php
            $total_posts = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM posts WHERE dipublikasikan = 1"))['total'];
            $total_categories = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM categories"))['total'];
            $total_all_posts = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM posts"))['total'];
            ?>
            <div class="col-md-4 mb-3">
                <div class="p-4">
                    <h3 class="display-6 fw-bold text-primary"><?php echo $total_posts; ?></h3>
                    <p class="lead text-muted">Artikel Dipublikasikan</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-4">
                    <h3 class="display-6 fw-bold text-info"><?php echo $total_categories; ?></h3>
                    <p class="lead text-muted">Kategori</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-4">
                    <h3 class="display-6 fw-bold text-success"><?php echo $total_all_posts; ?></h3>
                    <p class="lead text-muted">Total Artikel</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('layout/footer.php'); ?>
