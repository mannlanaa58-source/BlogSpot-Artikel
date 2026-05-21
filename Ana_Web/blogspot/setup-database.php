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
$sql_file = __DIR__ . '/database.sql';

if (!file_exists($sql_file)) {
    die("❌ File database.sql tidak ditemukan di: $sql_file");
}

$sql = file_get_contents($sql_file);

// Bagi SQL statements
$statements = array_filter(
    array_map('trim', explode(';', $sql)),
    fn($s) => !empty($s) && !str_starts_with($s, '--') && substr(trim($s), 0, 2) != '--'
);

$error_count = 0;
$success_count = 0;
$logs = [];

// Jalankan setiap SQL statement
foreach ($statements as $statement) {
    $stmt = trim($statement);
    if (!empty($stmt)) {
        if (mysqli_query($koneksi, $stmt . ';')) {
            $logs[] = ['type' => 'success', 'msg' => substr($stmt, 0, 60) . '...'];
            $success_count++;
        } else {
            $logs[] = ['type' => 'error', 'msg' => 'Error: ' . mysqli_error($koneksi)];
            $error_count++;
        }
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Setup Database BlogSpot</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container { 
            max-width: 700px; 
            width: 100%;
            background: white; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 { 
            color: #333; 
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .status { 
            margin: 20px 0; 
            padding: 20px; 
            border-radius: 8px; 
            border-left: 4px solid;
        }
        .success { 
            background: #d4edda; 
            color: #155724; 
            border-left-color: #28a745;
        }
        .error { 
            background: #f8d7da; 
            color: #721c24; 
            border-left-color: #dc3545;
        }
        .info { 
            background: #d1ecf1; 
            color: #0c5460; 
            border-left-color: #17a2b8;
        }
        .log { 
            background: #f8f9fa; 
            border: 1px solid #dee2e6; 
            padding: 15px; 
            border-radius: 5px; 
            margin-top: 20px; 
            max-height: 300px; 
            overflow-y: auto;
            font-size: 13px;
        }
        .log-item { 
            padding: 8px 0; 
            font-family: 'Courier New', monospace;
            border-bottom: 1px solid #eee;
        }
        .log-item:last-child {
            border-bottom: none;
        }
        .log-success { 
            color: #28a745; 
        }
        .log-success::before {
            content: '✓ ';
            font-weight: bold;
        }
        .log-error { 
            color: #dc3545;
        }
        .log-error::before {
            content: '✗ ';
            font-weight: bold;
        }
        .actions { 
            display: flex; 
            gap: 10px; 
            margin-top: 30px;
        }
        button { 
            flex: 1;
            padding: 12px 20px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-primary { 
            background: #667eea; 
            color: white; 
        }
        .btn-primary:hover { 
            background: #5568d3; 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-secondary { 
            background: #6c757d; 
            color: white; 
        }
        .btn-secondary:hover { 
            background: #5a6268;
        }
        .verify-list {
            list-style: none;
            margin-top: 10px;
        }
        .verify-list li {
            padding: 8px 0;
            padding-left: 25px;
            position: relative;
        }
        .verify-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #28a745;
            font-weight: bold;
        }
        .verify-list li.error::before {
            content: '✗';
            color: #dc3545;
        }
    </style>
</head>
<body>
<div class='container'>
    <h1>🚀 Setup Database BlogSpot</h1>
    <p class='subtitle'>Script otomatis membuat database dan tabel</p>
    
    <div class='log'>
        <?php foreach ($logs as $log): ?>
            <div class='log-item log-<?php echo $log['type']; ?>'>
                <?php echo htmlspecialchars($log['msg']); ?>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($error_count == 0): ?>
        <div class='status success'>
            <strong>✅ BERHASIL!</strong><br>
            Database dan tabel sudah dibuat dengan sempurna.<br>
            <strong>Total operasi:</strong> <?php echo $success_count; ?> berhasil
        </div>
    <?php else: ?>
        <div class='status error'>
            <strong>⚠️ ADA BEBERAPA ERROR</strong><br>
            Berhasil: <?php echo $success_count; ?> | Error: <?php echo $error_count; ?><br>
            Silakan cek log di atas atau hubungi administrator.
        </div>
    <?php endif; ?>

    <div class='status info'>
        <strong>📋 Verifikasi Database:</strong>
        <ul class='verify-list'>
            <?php
            // Cek database
            $check_db = mysqli_query($koneksi, "SHOW DATABASES LIKE 'blogspot_db'");
            if ($check_db && mysqli_num_rows($check_db) > 0) {
                echo "<li>Database 'blogspot_db' ada</li>";
                
                // Cek tabel dan data
                $koneksi_db = mysqli_connect($host, $user, $password, 'blogspot_db');
                if ($koneksi_db) {
                    $check_tables = mysqli_query($koneksi_db, "SHOW TABLES");
                    $table_count = mysqli_num_rows($check_tables);
                    echo "<li>Tabel: $table_count tabel dibuat</li>";
                    
                    $check_categories = mysqli_query($koneksi_db, "SELECT COUNT(*) as total FROM categories");
                    $cat_row = mysqli_fetch_assoc($check_categories);
                    echo "<li>Kategori: " . $cat_row['total'] . " kategori</li>";
                    
                    $check_posts = mysqli_query($koneksi_db, "SELECT COUNT(*) as total FROM posts");
                    $post_row = mysqli_fetch_assoc($check_posts);
                    echo "<li>Artikel: " . $post_row['total'] . " artikel sample</li>";
                    
                    mysqli_close($koneksi_db);
                } else {
                    echo "<li class='error'>Tidak bisa koneksi ke database</li>";
                }
            } else {
                echo "<li class='error'>Database 'blogspot_db' TIDAK ADA</li>";
            }
            ?>
        </ul>
    </div>

    <div class='actions'>
        <button class='btn-primary' onclick="window.location.href='http://localhost/Ana_Web/blogspot/'">
            🚀 Buka Aplikasi
        </button>
        <button class='btn-secondary' onclick="location.reload()">
            🔄 Refresh
        </button>
    </div>
</div>
</body>
</html>
<?php
mysqli_close($koneksi);
?>
