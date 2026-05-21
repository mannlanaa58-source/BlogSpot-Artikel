<?php
/**
 * Script Auto-Setup Database BlogSpot
 * Jalankan sekali untuk membuat database otomatis
 */

$host = 'localhost';
$user = 'root';
$password = '';

// Koneksi tanpa database dulu
$koneksi = mysqli_connect($host, $user, $password);

if (!$koneksi) {
    die("❌ GAGAL: Koneksi ke MySQL gagal!<br>" . mysqli_connect_error());
}

// SQL untuk membuat database dan tabel
$sql = file_get_contents('database.sql');

// Bagi SQL statements
$statements = array_filter(
    array_map('trim', explode(';', $sql)),
    fn($s) => !empty($s) && !str_starts_with($s, '--')
);

$error_count = 0;
$success_count = 0;

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Setup Database BlogSpot</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f5f5f5; }
        .container { max-width: 700px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .status { margin: 20px 0; padding: 15px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .log { background: #f8f9fa; border: 1px solid #dee2e6; padding: 15px; border-radius: 5px; margin-top: 20px; max-height: 400px; overflow-y: auto; }
        .log-item { padding: 5px 0; font-family: monospace; font-size: 12px; }
        .log-success { color: #28a745; }
        .log-error { color: #dc3545; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🚀 Setup Database BlogSpot</h1>
    <p>Script ini akan membuat database dan tabel secara otomatis...</p>
    <div class='log'>";

// Jalankan setiap SQL statement
foreach ($statements as $statement) {
    if (mysqli_multi_query($koneksi, $statement . ';')) {
        echo "<div class='log-item log-success'>✓ " . substr($statement, 0, 60) . "...</div>";
        $success_count++;
        
        // Clear result
        while (mysqli_next_result($koneksi)) {
            if ($result = mysqli_store_result($koneksi)) {
                mysqli_free_result($result);
            }
        }
    } else {
        echo "<div class='log-item log-error'>✗ Error: " . mysqli_error($koneksi) . "</div>";
        $error_count++;
    }
}

echo "</div>";

// Hasil akhir
if ($error_count == 0) {
    echo "<div class='status success'>
        ✅ <strong>BERHASIL!</strong><br>
        Database dan tabel sudah dibuat dengan sempurna.<br>
        <strong>Total operasi berhasil:</strong> $success_count
    </div>";
} else {
    echo "<div class='status error'>
        ⚠️ <strong>ADA BEBERAPA ERROR</strong><br>
        Berhasil: $success_count | Error: $error_count<br>
        Silakan cek log di atas.
    </div>";
}

// Verifikasi
echo "<div class='status info'><strong>📋 Verifikasi:</strong>";

// Cek database
$check_db = mysqli_query($koneksi, "SHOW DATABASES LIKE 'blogspot_db'");
if (mysqli_num_rows($check_db) > 0) {
    echo "<br>✓ Database 'blogspot_db' ada";
} else {
    echo "<br>✗ Database 'blogspot_db' TIDAK ADA";
}

// Cek tabel
$koneksi_db = mysqli_connect($host, $user, $password, 'blogspot_db');
if ($koneksi_db) {
    $check_tables = mysqli_query($koneksi_db, "SHOW TABLES");
    $table_count = mysqli_num_rows($check_tables);
    echo "<br>✓ Total tabel: $table_count";
    
    // Cek data
    $check_categories = mysqli_query($koneksi_db, "SELECT COUNT(*) as total FROM categories");
    $cat_row = mysqli_fetch_assoc($check_categories);
    echo "<br>✓ Total kategori: " . $cat_row['total'];
    
    $check_posts = mysqli_query($koneksi_db, "SELECT COUNT(*) as total FROM posts");
    $post_row = mysqli_fetch_assoc($check_posts);
    echo "<br>✓ Total artikel: " . $post_row['total'];
} else {
    echo "<br>✗ Tidak bisa koneksi ke database 'blogspot_db'";
}

echo "</div>";

echo "<div style='margin-top: 30px; text-align: center;'>
    <p><strong>Langkah Selanjutnya:</strong></p>
    <ol style='text-align: left; display: inline-block;'>
        <li>Buka halaman aplikasi: <a href='http://localhost/Ana_Web/blogspot/' target='_blank'>http://localhost/Ana_Web/blogspot/</a></li>
        <li>Jika halaman tampil normal, semuanya sudah OK ✅</li>
        <li>Anda bisa mulai membuat artikel</li>
    </ol>
</div>";

echo "<button onclick=\"window.location.href='http://localhost/Ana_Web/blogspot/'\">
    🚀 Buka Aplikasi BlogSpot
</button>";

echo "</div>
</body>
</html>";

mysqli_close($koneksi);
?>
