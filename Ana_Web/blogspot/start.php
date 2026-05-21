<?php
// Cek apakah database sudah ada
$check = @mysqli_connect('localhost', 'root', '', 'blogspot_db');

if (!$check) {
    // Database belum ada, jalankan setup
    include 'setup.php';
    exit;
}

// Database sudah ada, tampilkan aplikasi normal
mysqli_close($check);

// Jika masuk sini, database sudah siap
$_SESSION = $_SESSION ?? [];
if (!isset($_SESSION['setup_done'])) {
    $_SESSION['setup_done'] = true;
}

// Redirect ke halaman utama aplikasi
// Tapi untuk sekarang, kita tampilkan pesan sukses

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogSpot - Selamat Datang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body text-center p-5">
                    <h1 class="display-4 mb-3">
                        <i class="fas fa-blog text-primary"></i>
                    </h1>
                    <h2 class="mb-3">BlogSpot</h2>
                    <p class="lead text-muted mb-4">
                        Platform blogging modern & sederhana
                    </p>
                    
                    <div class="alert alert-success">
                        <strong>✅ Setup Berhasil!</strong><br>
                        Database sudah siap. Mari mulai!
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <a href="index.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                        <a href="posts/index.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-file-alt"></i> Artikel
                        </a>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">📁 Langkah Terakhir:</h5>
                    <div class="alert alert-info text-start">
                        <strong>Buat folder "uploads"</strong><br>
                        <small>Letakkan folder baru dengan nama <code>uploads</code> di dalam folder blogspot untuk menyimpan gambar artikel.</small>
                    </div>

                    <small class="text-muted">
                        Atau klik tombol "Beranda" di atas untuk mulai
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
