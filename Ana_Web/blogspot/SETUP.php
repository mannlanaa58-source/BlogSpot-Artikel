<?php
/**
 * Script Setup Database BlogSpot - Versi Simplified
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$password = '';

// Koneksi ke MySQL
$conn = @mysqli_connect($host, $user, $password);

if (!$conn) {
    die("ERROR: Koneksi MySQL gagal. " . mysqli_connect_error());
}

// Baca file SQL
$sql_content = file_get_contents(__DIR__ . '/database.sql');

if (!$sql_content) {
    die("ERROR: File database.sql tidak ditemukan!");
}

// Split by semicolon (simple parser)
$queries = array_filter(
    array_map('trim', explode(';', $sql_content)),
    function($query) {
        return !empty($query) && strpos(trim($query), '--') !== 0;
    }
);

$success = 0;
$error = 0;
$errors_log = [];

foreach ($queries as $query) {
    $q = trim($query);
    if (!empty($q)) {
        if (@mysqli_query($conn, $q)) {
            $success++;
        } else {
            $error++;
            $errors_log[] = mysqli_error($conn);
        }
    }
}

mysqli_close($conn);

// Output HTML
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            max-width: 600px;
            width: 100%;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }
        .status-box {
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid;
        }
        .success-box {
            background: #d4edda;
            color: #155724;
            border-left-color: #28a745;
        }
        .error-box {
            background: #f8d7da;
            color: #721c24;
            border-left-color: #dc3545;
        }
        .info-box {
            background: #d1ecf1;
            color: #0c5460;
            border-left-color: #17a2b8;
        }
        .stats {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        .stat-item {
            flex: 1;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            text-align: center;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        button, a {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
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
        .next-step {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .next-step h3 {
            color: #333;
            margin-bottom: 10px;
        }
        .next-step ol {
            margin-left: 20px;
            color: #666;
        }
        .next-step li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🚀 Setup Database BlogSpot</h1>

    <?php if ($error == 0 && $success > 0): ?>
        <div class="status-box success-box">
            <strong>✅ BERHASIL!</strong><br>
            Database dan tabel sudah dibuat dengan sempurna.
        </div>
        
        <div class="stats">
            <div class="stat-item">
                <div class="stat-number"><?php echo $success; ?></div>
                <div class="stat-label">Query Berhasil</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">3</div>
                <div class="stat-label">Tabel Dibuat</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">9</div>
                <div class="stat-label">Data Sample</div>
            </div>
        </div>

        <div class="next-step">
            <h3>📋 Langkah Selanjutnya:</h3>
            <ol>
                <li>Buat folder <strong>uploads</strong> di folder blogspot</li>
                <li>Klik tombol di bawah untuk membuka aplikasi</li>
                <li>Mulai membuat artikel!</li>
            </ol>
        </div>

        <div class="buttons">
            <a href="http://localhost/Ana_Web/blogspot/" class="btn-primary">
                🚀 Buka Aplikasi
            </a>
        </div>

    <?php else: ?>
        <div class="status-box error-box">
            <strong>⚠️ ADA ERROR</strong><br>
            Berhasil: <?php echo $success; ?> | Error: <?php echo $error; ?>
        </div>

        <?php if (!empty($errors_log)): ?>
            <div class="info-box">
                <strong>Error Details:</strong><br>
                <?php foreach ($errors_log as $err): ?>
                    • <?php echo htmlspecialchars($err); ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="buttons">
            <button class="btn-secondary" onclick="location.reload()">
                🔄 Coba Lagi
            </button>
        </div>

    <?php endif; ?>

</div>
</body>
</html>
