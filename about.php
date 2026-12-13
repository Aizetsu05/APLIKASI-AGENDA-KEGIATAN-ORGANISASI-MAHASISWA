<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (!in_array($_SESSION['role'], ['admin', 'anggota'])) {
    header("Location: dashboard.php");
    exit();
}

include 'koneksi.php';

$namaLogin = $_SESSION['nama'] ?? $_SESSION['username'];
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(to right, #06e99d, #06e99d);
        }
        .sidebar {
            min-height: calc(100vh - 56px);
            width: 240px;
            background-color: #06e99d;
            color: rgb(0, 0, 0);
        }
        .sidebar a {
            color: rgb(0, 0, 0);;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
            font-size: 16px;
            border-radius: 4px;

        }
        .sidebar a i {
        width: 22px;
        text-align: center;
        }
        .sidebar a:hover {
            background: linear-gradient(to right, #8fdee4, #13d123);
        }
        .sidebar a.active {
            background: linear-gradient(to right, #8fdee4, #13d123);
        }
        
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
       
            <div class="container-fluid">
            <a class="navbar-brand fw-bold text-black d-flex align-items-center gap-2"> 
                  <div style="width:55px; height:55px; border-radius:50%; overflow:hidden;">
        <img src="WhatsApp Image 2026-10-20 at 18.41.41.jpeg"
             style="width:100%; height:100%; object-fit:cover; transform:scale(1.1);"
             alt="Logo Aizetsu">
      </div><strong> Agenda Kegiatan Organisasi Mahasiswa</strong></a>
      </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white me-2" href="#"><i class="fas fa-bell"></i></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo htmlspecialchars($namaLogin); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                            <li><a class="dropdown-item" href="#">Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Keluar</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    
    <!-- Content Area -->
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h5 class="fw-bold mb-3"><i class="fas fa-bars me-2"></i>Menu</h5>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a  href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                </li>
        <?php if ($_SESSION['role'] == 'admin') { ?>
                <li class="nav-item">
                    <a href="Kategori.php"><i class="fas fa-box me-2"></i> Kategori</a>
                </li>
        <?php } ?>
                <li class="nav-item">
                    <a href="kegiatan.php"><i class="fas fa-calendar-alt me-2"></i> Kegiatan</a>
                </li>
        <?php if ($_SESSION['role'] == 'admin') { ?>
                <li class="nav-item">
                    <a href="Laporan.php"><i class="fas fa-clipboard-list me-2"></i> Laporan</a>
                </li>

                <li class="nav-item">
                    <a href="anggota.php"><i class="fas fa-users me-2"></i> Anggota</a>
                </li>

                <li class="nav-item">
                    <a href="kelolapeserta.php"><i class="fas fa-user-check me-2"></i> Kelola Peserta</a>
                </li>

        <?php } ?>

                <li class="nav-item">
                <a class="active" href="about.php"><i class="fas fa-store me-2"></i> About</a>
                </li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="container-fluid p-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Selamat Datang di About</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">Ini adalah halaman About Aplikasi Agenda kegiatan organisasi Mahasiswa. Anda dapat menambahkan konten sesuai kebutuhan.</p>
                            <p class="card-text">Gunakan menu di sebelah kiri untuk mengakses berbagai fitur untuk mengelola akses akses masih dalam perbaikan jadi maaf kalo ada bug .</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>