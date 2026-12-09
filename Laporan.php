
<?php
include 'koneksi.php';

// Ambil nilai filter
$mulai = $_GET['mulai'] ?? '';
$selesai = $_GET['selesai'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$status = $_GET['status'] ?? '';

// Validasi tanggal
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $mulai)) {
    $mulai = '';
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selesai)) {
    $selesai = '';
}

// Validasi kategori
$kategori = ctype_digit((string)$kategori) ? (int)$kategori : 0;

// Pilihan status
$daftarStatus = ['Direncanakan', 'Berlangsung', 'Selesai', 'Batal'];

if (!in_array($status, $daftarStatus, true)) {
    $status = '';
}

// Kondisi untuk rekap kategori
$kondisiJoin = "1=1";

if ($mulai != '') {
    $kondisiJoin .= " AND k.tanggal >= '$mulai'";
}

if ($selesai != '') {
    $kondisiJoin .= " AND k.tanggal <= '$selesai'";
}

if ($status != '') {
    $statusSQL = mysqli_real_escape_string($koneksi, $status);
    $kondisiJoin .= " AND k.status = '$statusSQL'";
}

// Ambil rekap kategori
$sqlKategori = "
    SELECT
        kk.nama_kategori,
        COUNT(k.id_kegiatan) AS jumlah
    FROM kategori_kegiatan kk
    LEFT JOIN kegiatan k
        ON kk.id_kategori = k.id_kategori
        AND $kondisiJoin
";

if ($kategori > 0) {
    $sqlKategori .= " WHERE kk.id_kategori = $kategori";
}

$sqlKategori .= "
    GROUP BY kk.id_kategori, kk.nama_kategori
    ORDER BY kk.nama_kategori
";

$queryKategori = mysqli_query($koneksi, $sqlKategori);

// Kondisi untuk rekap status
$kondisiStatus = "1=1";

if ($mulai != '') {
    $kondisiStatus .= " AND tanggal >= '$mulai'";
}

if ($selesai != '') {
    $kondisiStatus .= " AND tanggal <= '$selesai'";
}

if ($kategori > 0) {
    $kondisiStatus .= " AND id_kategori = $kategori";
}

// Ambil rekap status
$sqlStatus = "
    SELECT status, COUNT(id_kegiatan) AS jumlah
    FROM kegiatan
    WHERE $kondisiStatus
";

if ($status != '') {
    $statusSQL = mysqli_real_escape_string($koneksi, $status);
    $sqlStatus .= " AND status = '$statusSQL'";
}

$sqlStatus .= " GROUP BY status ORDER BY status";

$queryStatus = mysqli_query($koneksi, $sqlStatus);

// =====================================
// REKAP PESERTA PER PERIODE
// =====================================

$kondisiPeserta = "1=1";

if ($mulai != '') {
    $kondisiPeserta .= " AND k.tanggal >= '$mulai'";
}

if ($selesai != '') {
    $kondisiPeserta .= " AND k.tanggal <= '$selesai'";
}

if ($kategori > 0) {
    $kondisiPeserta .= " AND k.id_kategori = $kategori";
}

if ($status != '') {
    $statusSQL = mysqli_real_escape_string($koneksi, $status);
    $kondisiPeserta .= " AND k.status = '$statusSQL'";
}

$sqlPeserta = "
    SELECT
        MONTH(k.tanggal) AS bulan,
        YEAR(k.tanggal) AS tahun,

        COUNT(pk.id_peserta) AS jumlah_peserta,

        SUM(CASE
            WHEN pk.kehadiran = 'Hadir' THEN 1
            ELSE 0
        END) AS hadir,

        SUM(CASE
            WHEN pk.kehadiran = 'Tidak Hadir' THEN 1
            ELSE 0
        END) AS tidak_hadir,

        SUM(CASE
            WHEN pk.kehadiran = 'Belum' THEN 1
            ELSE 0
        END) AS belum_hadir

    FROM kegiatan k

    INNER JOIN peserta_kegiatan pk
        ON k.id_kegiatan = pk.id_kegiatan

    WHERE $kondisiPeserta

    GROUP BY YEAR(k.tanggal), MONTH(k.tanggal)

    ORDER BY tahun DESC, bulan DESC
";

$queryPeserta = mysqli_query($koneksi, $sqlPeserta);

// Ambil daftar kategori untuk filter
$queryDaftarKategori = mysqli_query(
    $koneksi,
    "SELECT id_kategori, nama_kategori
     FROM kategori_kegiatan
     ORDER BY nama_kategori"
);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="bootstrap-6.0.0-alpha.1-dist/bootstrap-6.0.0-alpha.1-dist/js/bootstrap.bundle.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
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
        .sidebar 
        .sidebar a:hover {
            background: linear-gradient(to right, #8fdee4, #13d123);
        }
        .sidebar a.active {
            background: linear-gradient(to right, #8fdee4, #13d123);
        }

         :root{--hijau:#06e8a0;--hijau-tua:#0a7d58;--abu:#ececec}
  body{background:#f4f6f7}
  .topbar{background:var(--hijau);min-height:64px}
  .topbar .brand{font-weight:700;color:#000;text-decoration:none;font-size:1.15rem}
  .topbar .logo{width:40px;height:40px;border-radius:50%;background:#fff;border:2px solid var(--hijau-tua);display:inline-flex;align-items:center;justify-content:center;color:var(--hijau-tua)}
  .sidebar{background:var(--hijau);min-height:calc(100vh - 64px)}
  .sidebar .judul{font-weight:700;font-size:1.15rem;padding:1rem 1rem .5rem}
  .sidebar .nav-link{color:#000;padding:.7rem 1rem;margin:.15rem .5rem;border-radius:.4rem;display:flex;gap:.75rem;align-items:center}
  .sidebar .nav-link:hover{background:rgba(255,255,255,.35)}
  .sidebar .nav-link.active{background:var(--hijau-tua);color:#fff;font-weight:600}
  .sidebar .nav-link:focus-visible,.btn:focus-visible{outline:3px solid #f2b84b;outline-offset:2px}
  h1.judul-halaman{font-size:1.9rem;font-weight:700;margin-bottom:.25rem}
  .form-label{font-weight:600;font-size:.85rem;margin-bottom:.2rem}
  .tabel-rekap{background:#fff;font-size:.95rem}
  .tabel-rekap thead th{background:#e4e7e8}
  .tabel-rekap tfoot td{font-weight:700;background:#f1f3f4}
  .tabel-rekap td:last-child,.tabel-rekap th:last-child{width:35%}
  @media print{.topbar,.sidebar,.form-filter,.no-print{display:none!important}main{width:100%!important}}
</style>
</head>
    
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
       
            <div class="container-fluid">
            <a class="navbar-brand fw-bold text-black d-flex align-items-center gap-2">
                  <div style="width:55px; height:55px; border-radius:50%; overflow:hidden;">
        <img src="WhatsApp Image 2026-10-20 at 18.41.41.jpeg"
             style="width:100%; height:100%; object-fit:cover; transform:scale(1.1);"
             alt="Logo Aizetsu">
      </div><strong> Agenda Kegiatan Organisasi Mahasiswa</strong></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                
            </button>
            <input class="form-control" type="search" name="cari" id="cari" list="saran"
                 placeholder="Cari laporan..." aria-label="Cari kegiatan" autocomplete="off">
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white me-2" href="#"><i class="fas fa-bell"></i></a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                            <li><a class="dropdown-item" href="#">Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="login.HTML">Keluar</a></li>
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
                    <a  href="dashboard.html"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="Kategori.php"><i class="fas fa-box me-2"></i> Kategori</a>
                </li>
                <li class="nav-item">
                    <a href="kegiatan.php"><i class="fas fa-calendar-alt me-2"></i> Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a class="active" href="Laporan.php"><i class="fas fa-clipboard-list me-2"></i> Laporan</a>
                </li>
                <li class="nav-item">
                    <a href="anggota.php"><i class="fas fa-users me-2"></i> Anggota</a>
                </li>
                <li class="nav-item">
                    <a href="kelolapeserta.php"><i class="fas fa-user-check me-2"></i> Kelola Peserta</a>
                </li>
                <li class="nav-item">
                    <a href="about.htmL"><i class="fas fa-store me-2"></i> About</a>
                </li>
            </ul>
        </div>

    

<div class="container-fluid">
<div class="row">



  <!-- ============ KONTEN LAPORAN ============ -->
 <main class="col-lg-10 p-3 p-md-4">
    
    <h1 class="judul-halaman">
        <i class="fas fa-clipboard-list me-2"></i>Laporan
    </h1>
   
    <form class="form-filter row g-3 align-items-end mb-4" method="GET">
      <div class="col-sm-6 col-md-3 col-xl-2">
        <label class="form-label" for="mulai">Periode Mulai</label>
        <input type="date" class="form-control" name="mulai" id="mulai"
        value="<?= htmlspecialchars($mulai); ?>">
      </div>
      <div class="col-sm-6 col-md-3 col-xl-2">
        <label class="form-label" for="selesai">Periode Selesai</label>
        <input type="date" class="form-control" name="selesai" id="selesai"
        value="<?= htmlspecialchars($selesai); ?>">
      </div>
      <div class="col-sm-6 col-md-3 col-xl-2">
        <label class="form-label" for="kategori">Kategori</label>
        <select class="form-select" name="kategori" id="kategori">
          <option value="">Semua Kategori</option>
          <?php while ($kat = mysqli_fetch_assoc($queryDaftarKategori)) { ?>
                <option value="<?= $kat['id_kategori']; ?>"
                    <?= ($kategori == $kat['id_kategori']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($kat['nama_kategori']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
     <div class="col-sm-6 col-md-3 col-xl-2">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" name="status" id="status">
            <option value="">Semua Status</option>

            <?php foreach ($daftarStatus as $s) { ?>
                <option value="<?= $s; ?>"
                    <?= ($status == $s) ? 'selected' : ''; ?>>
                    <?= $s; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="col-sm-6 col-md-3 col-xl-2 d-flex gap-2">
        <button type="submit" class="btn btn-secondary flex-fill">
            Tampilkan
        </button>

        <a href="laporan.php" class="btn btn-outline-secondary"
           title="Atur ulang filter">
            <i class="bi bi-arrow-counterclockwise"></i>
        </a>
    </div>

</form>

<div class="row g-4">

    <!-- Rekap per Kategori -->
    <div class="col-lg-6 col-xl-4">
        <h2 class="h5 fw-bold">Rekap per Kategori</h2>

        <table class="table table-bordered tabel-rekap">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $totalKategori = 0;

                while ($data = mysqli_fetch_assoc($queryKategori)) {
                    $totalKategori += $data['jumlah'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($data['nama_kategori']); ?></td>
                        <td><?= $data['jumlah']; ?></td>
                    </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($queryKategori) == 0) { ?>
                    <tr>
                        <td colspan="2" class="text-center">
                            Tidak ada data
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

            <tfoot>
                <tr>
                    <td>Total</td>
                    <td><?= $totalKategori; ?></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Rekap per Status -->
    <div class="col-lg-6 col-xl-4">
        <h2 class="h5 fw-bold">Rekap per Status</h2>

        <table class="table table-bordered tabel-rekap">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $totalStatus = 0;

                while ($data = mysqli_fetch_assoc($queryStatus)) {
                    $totalStatus += $data['jumlah'];
                ?>
                    <tr>
                        <td><?= htmlspecialchars($data['status']); ?></td>
                        <td><?= $data['jumlah']; ?></td>
                    </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($queryStatus) == 0) { ?>
                    <tr>
                        <td colspan="2" class="text-center">
                            Tidak ada data
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

            <tfoot>
                <tr>
                    <td>Total</td>
                    <td><?= $totalStatus; ?></td>
                </tr>
            </tfoot>
        </table>
    </div>


<!-- REKAP PESERTA PER PERIODE -->

<div class="col-lg-6 col-xl-4">

    <h2 class="h5 fw-bold">Rekap Peserta per Periode</h2>

    <div class="table-responsive">

        <table class="table table-bordered tabel-rekap">

            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Jumlah Peserta</th>
                    <th>Hadir</th>
                    <th>Tidak Hadir</th>
                    <th>Belum</th>
                </tr>
            </thead>

            <tbody>

                <?php

                $namaBulan = [
                    1 => 'Januari',
                    2 => 'Februari',
                    3 => 'Maret',
                    4 => 'April',
                    5 => 'Mei',
                    6 => 'Juni',
                    7 => 'Juli',
                    8 => 'Agustus',
                    9 => 'September',
                    10 => 'Oktober',
                    11 => 'November',
                    12 => 'Desember'
                ];

                $totalPeserta = 0;
                $totalHadir = 0;
                $totalTidakHadir = 0;
                $totalBelum = 0;

                $adaDataPeserta = false;

                while ($data = mysqli_fetch_assoc($queryPeserta)) {

                    $adaDataPeserta = true;

                    $totalPeserta += $data['jumlah_peserta'];
                    $totalHadir += $data['hadir'];
                    $totalTidakHadir += $data['tidak_hadir'];
                    $totalBelum += $data['belum_hadir'];

                ?>

                    <tr>

                        <td>
                            <?= $namaBulan[(int)$data['bulan']] ?>
                            <?= $data['tahun'] ?>
                        </td>

                        <td>
                            <span class="badge text-bg-primary">
                                <?= $data['jumlah_peserta'] ?>
                            </span>
                        </td>

                        <td><?= $data['hadir'] ?></td>

                        <td><?= $data['tidak_hadir'] ?></td>

                        <td><?= $data['belum_hadir'] ?></td>

                    </tr>

                <?php } ?>

                <?php if (!$adaDataPeserta) { ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada data peserta.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

            <tfoot>

                <tr>
                    <td><strong>Total</strong></td>

                    <td>
                        <span class="badge text-bg-primary">
                            <?= $totalPeserta ?>
                        </span>
                    </td>

                    <td><?= $totalHadir ?></td>

                    <td><?= $totalTidakHadir ?></td>

                    <td><?= $totalBelum ?></td>
                </tr>

            </tfoot>

        </table>

    </div>

</div>


</div>
    
  </main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>


</script>
</body>
</html>
