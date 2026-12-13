<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$role = $_SESSION['role'];
$username = $_SESSION['username'];
$nama = $_SESSION['nama'] ?? $username;
$idAnggota = $_SESSION['id_anggota'] ?? null;


// =====================================
// 1. DASHBOARD ADMIN
// =====================================

if ($role == 'admin') {

    // Jumlah kegiatan bulan ini
    $sqlJumlah = "
        SELECT COUNT(*) AS total
        FROM kegiatan
        WHERE MONTH(tanggal) = MONTH(CURDATE())
        AND YEAR(tanggal) = YEAR(CURDATE())
    ";

    $queryJumlah = mysqli_query($koneksi, $sqlJumlah);
    $dataJumlah = mysqli_fetch_assoc($queryJumlah);

    $jumlahKegiatan = $dataJumlah['total'] ?? 0;

    // Agenda terdekat
    $sqlAgenda = "
        SELECT id_kegiatan, nama, tanggal, jam, lokasi, status
        FROM kegiatan
        WHERE tanggal >= CURDATE()
        AND status != 'Batal'
        ORDER BY tanggal ASC, jam ASC
        LIMIT 5
    ";

    $queryAgenda = mysqli_query($koneksi, $sqlAgenda);

    $judulJumlah = "Jumlah Kegiatan Bulan Ini";
    $judulAgenda = "Agenda Terdekat";

}


// =====================================
// 2. DASHBOARD ANGGOTA
// =====================================

elseif ($role == 'anggota') {

    $jumlahKegiatan = 0;
    $jumlahPIC = 0;
    $queryAgenda = false;

    $judulJumlah = "Jumlah Kegiatan Diikuti";
    $judulAgenda = "Agenda Kegiatan Saya";

    if ($idAnggota !== null) {

        $sqlJumlah = "
    SELECT COUNT(*) AS total
    FROM peserta_kegiatan pk
    JOIN kegiatan k ON pk.id_kegiatan = k.id_kegiatan
    WHERE pk.id_anggota = ?
    AND k.status != 'Batal'
";

        $stmtJumlah = mysqli_prepare($koneksi, $sqlJumlah);
        mysqli_stmt_bind_param($stmtJumlah, "i", $idAnggota);
        mysqli_stmt_execute($stmtJumlah);

        $hasilJumlah = mysqli_stmt_get_result($stmtJumlah);
        $dataJumlah = mysqli_fetch_assoc($hasilJumlah);

        $jumlahKegiatan = $dataJumlah['total'] ?? 0;


        // Jumlah kegiatan sebagai PIC
$sqlPIC = "
    SELECT COUNT(*) AS total
    FROM kegiatan
    WHERE id_pic = ?
    AND status != 'Batal'
";

$stmtPIC = mysqli_prepare($koneksi, $sqlPIC);
mysqli_stmt_bind_param($stmtPIC, "i", $idAnggota);
mysqli_stmt_execute($stmtPIC);

$hasilPIC = mysqli_stmt_get_result($stmtPIC);
$dataPIC = mysqli_fetch_assoc($hasilPIC);

$jumlahPIC = $dataPIC['total'] ?? 0;

        // Agenda kegiatan yang diikuti
        $sqlAgenda = "
    SELECT
        k.id_kegiatan,
        k.nama,
        k.tanggal,
        k.jam,
        k.lokasi,
        k.status,
        pk.kehadiran
    FROM peserta_kegiatan pk
    INNER JOIN kegiatan k
        ON pk.id_kegiatan = k.id_kegiatan
    WHERE pk.id_anggota = ?
    AND k.status != 'Batal'
    ORDER BY k.tanggal DESC, k.jam DESC
    LIMIT 5
";

$stmtAgenda = mysqli_prepare($koneksi, $sqlAgenda);

mysqli_stmt_bind_param($stmtAgenda, "i", $idAnggota);

mysqli_stmt_execute($stmtAgenda);

$queryAgenda = mysqli_stmt_get_result($stmtAgenda);
    }

} else {

    header("Location: logout.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>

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
    color: rgb(0, 0, 0);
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

        /* Kartu jumlah kegiatan */
        .card-jumlah {
            border: none;
            border-left: 5px solid #0d6efd;
            border-radius: 8px;
        }

        .icon-jumlah {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            background: #e7f1ff;
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* Tabel agenda */
        .tabel-agenda {
            background: white;
        }

        .tabel-agenda thead th {
            background: #e9ecef;
            white-space: nowrap;
        }

        .judul-halaman {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        @media(max-width: 768px) {

            .sidebar {
                width: 180px;
                min-width: 180px;
            }

            .judul-halaman {
                font-size: 1.4rem;
            }

        }

    </style>

</head>

<body>


<!-- =====================================
     NAVBAR
===================================== -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container-fluid">

        <a class="navbar-brand fw-bold text-black d-flex align-items-center gap-2">

            <div style="width:55px; height:55px; border-radius:50%; overflow:hidden;">

                <img src="WhatsApp Image 2026-10-20 at 18.41.41.jpeg"
                     style="width:100%; height:100%; object-fit:cover; transform:scale(1.1);"
                     alt="Logo Aizetsu">

            </div>

            <strong>Agenda Kegiatan Organisasi Mahasiswa</strong>

        </a>


        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link text-white me-2" href="#">
                        <i class="fas fa-bell"></i>
                    </a>
                </li>


                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle text-white"
                       href="#"
                       data-bs-toggle="dropdown">

                        <i class="fas fa-user-circle me-1"></i>

                        <?= htmlspecialchars($nama); ?>

                    </a>


                    <ul class="dropdown-menu dropdown-menu-end">

    <li>
        <a class="dropdown-item" href="#">
            Profil Saya
        </a>
    </li>

    <li>
        <a class="dropdown-item" href="#">
            Pengaturan
        </a>
    </li>

    <li>
        <hr class="dropdown-divider">
    </li>

    <li>
        <a class="dropdown-item text-danger" href="logout.php">
            Keluar
        </a>
    </li>

</ul>
                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- =====================================
     CONTENT AREA
===================================== -->

<div class="d-flex">


    <!-- =====================================
         SIDEBAR
    ===================================== -->

   <!-- SIDEBAR -->
<div class="sidebar p-3">

    <h5 class="fw-bold mb-3">
        <i class="fas fa-bars me-2"></i>Menu
    </h5>

    <ul class="nav flex-column gap-1">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="active" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard
            </a>
        </li>

 <?php if ($role == 'admin') { ?>
<li class="nav-item">
    <a href="Kategori.php">
        <i class="fas fa-box me-2"></i>
        Kategori
    </a>
</li>
<?php } ?>

        <!-- Kegiatan -->
        <li class="nav-item">
            <a href="kegiatan.php">
                <i class="fas fa-calendar-alt me-2"></i>
                Kegiatan
            </a>
        </li>

        <!-- Menu khusus Admin -->
        <?php if ($role == 'admin') { ?>

        <li class="nav-item">
            <a href="Laporan.php">
                <i class="fas fa-clipboard-list me-2"></i>
                Laporan
            </a>
        </li>

        <li class="nav-item">
            <a href="anggota.php">
                <i class="fas fa-users me-2"></i>
                Anggota
            </a>
        </li>

        <li class="nav-item">
            <a href="kelolapeserta.php">
                <i class="fas fa-user-check me-2"></i>
                Kelola Peserta
            </a>
        </li>

        <?php } ?>

        <!-- About -->
        <li class="nav-item">
            <a href="about.php">
                <i class="fas fa-store me-2"></i>
                About
            </a>
        </li>

    </ul>

</div>
    <!-- =====================================
         MAIN CONTENT
    ===================================== -->

    <main class="container-fluid p-4">


        <!-- JUDUL -->

       <!-- KOLOM SELAMAT DATANG -->
<div class="container-fluid p-0 mb-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        Selamat Datang, <?= htmlspecialchars($nama); ?>!
                    </h5>
                </div>

                <div class="card-body">
                    <p class="card-text">
                        Selamat datang di aplikasi AgendaKita,
                        aplikasi untuk membantu mengelola dan memantau
                        kegiatan organisasi mahasiswa.
                    </p>

                    <p class="card-text mb-0">
                        Gunakan menu di sebelah kiri untuk mengakses
                        berbagai fitur yang tersedia.
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>

        <!-- =====================================
             JUMLAH KEGIATAN
        ===================================== -->

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-lg-4">

                <div class="card card-jumlah shadow-sm">

                    <div class="card-body d-flex align-items-center justify-content-between">

                        <div>

                            <p class="text-muted mb-1">
                                <?= htmlspecialchars($judulJumlah); ?>
                            </p>

                            <h2 class="fw-bold mb-0">
                                <?= $jumlahKegiatan; ?>
                            </h2>

                            <small class="text-muted">

                                <?php if ($role == 'admin') { ?>

                                    <?= date('F Y'); ?>

                                <?php } else { ?>

                                    Total kegiatan yang diikuti

                                <?php } ?>

                            </small>

                        </div>


                        <div class="icon-jumlah">

                            <i class="fas fa-calendar-check"></i>

                        </div>

                    </div>

                </div>

            </div>
            <?php if ($role == 'anggota') { ?>

    <div class="col-md-6 col-lg-4">

        <div class="card card-jumlah shadow-sm">

            <div class="card-body d-flex align-items-center justify-content-between">

                <div>

                    <p class="text-muted mb-1">
                        Jumlah Kegiatan sebagai PIC
                    </p>

                    <h2 class="fw-bold mb-0">
                        <?= $jumlahPIC; ?>
                    </h2>

                    <small class="text-muted">
                        Total kegiatan yang menjadi tanggung jawabmu
                    </small>

                </div>

                <div class="icon-jumlah">
                    <i class="fas fa-user-check"></i>
                </div>

            </div>

        </div>

    </div>

<?php } ?>

        </div>


        <!-- =====================================
             AGENDA
        ===================================== -->

        <div class="card border-0 shadow-sm">


            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <i class="fas fa-calendar-alt me-2 text-primary"></i>

                    <?= htmlspecialchars($judulAgenda); ?>

                </h5>

                <small class="text-muted">

                    <?php if ($role == 'admin') { ?>

                        Daftar kegiatan yang akan dilaksanakan.

                    <?php } else { ?>

                        Daftar kegiatan yang kamu ikuti.

                    <?php } ?>

                </small>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle tabel-agenda">

                        <thead>

                            <tr>

                                <th>No</th>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Lokasi</th>
                                <th>Status</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php

                            $no = 1;

                            if ($role == 'anggota' && $idAnggota === null) {

                            ?>

                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">

                                        <i class="fas fa-info-circle me-2"></i>

                                        Akun belum terhubung dengan data anggota.
                                        Silakan hubungi Admin.

                                    </td>
                                </tr>

                            <?php

                            } elseif ($queryAgenda && mysqli_num_rows($queryAgenda) > 0) {

                                while ($data = mysqli_fetch_assoc($queryAgenda)) {

                                    $warnaStatus = [
                                        'Direncanakan' => 'primary',
                                        'Berlangsung' => 'success',
                                        'Selesai' => 'secondary',
                                        'Batal' => 'danger'
                                    ];

                                    $warna = $warnaStatus[$data['status']] ?? 'secondary';

                            ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($data['nama']); ?>
                                    </td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                    </td>

                                    <td>
                                        <?= date('H:i', strtotime($data['jam'])); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['lokasi']); ?>
                                    </td>

                                    <td>

                                        <span class="badge text-bg-<?= $warna; ?>">

                                            <?= htmlspecialchars($data['status']); ?>

                                        </span>

                                    </td>

                                </tr>

                            <?php

                                }

                            } else {

                            ?>

                                <tr>

                                    <td colspan="6" class="text-center py-4 text-muted">

                                        <i class="fas fa-calendar-times me-2"></i>

                                        <?php if ($role == 'admin') { ?>

                                            Belum ada agenda terdekat.

                                        <?php } else { ?>

                                            Belum ada kegiatan yang kamu ikuti.

                                        <?php } ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


    </main>

</div>


<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
