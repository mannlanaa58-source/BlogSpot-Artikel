<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($judul_halaman) ? $judul_halaman . ' - BlogSpot' : 'BlogSpot'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        main {
            min-height: calc(100vh - 200px);
            margin-top: 2rem;
        }
        footer {
            margin-top: 3rem;
            padding: 2rem 0;
            background-color: #212529;
            color: #fff;
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
        }
        .card-hover:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,.15);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }
        .btn-sm {
            margin: 0 2px;
        }
        .badge {
            padding: 0.5rem 0.75rem;
        }
        .table thead th {
            border-bottom: 2px solid #dee2e6;
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .alert {
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-blog"></i> BlogSpot
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/Ana_Web/index.php">
                            <i class="fas fa-home"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Ana_Web/posts/index.php">
                            <i class="fas fa-file-alt"></i> Artikel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/Ana_Web/categories/index.php">
                            <i class="fas fa-th-list"></i> Kategori
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
