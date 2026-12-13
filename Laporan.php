<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'koneksi.php';

$namaLogin = $_SESSION['nama'] ?? $_SESSION['username'];
?>


<?php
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

// Kondisi filter kegiatan
$kondisi = "1=1";

if ($mulai != '') {
    $kondisi .= " AND k.tanggal >= '$mulai'";
}

if ($selesai != '') {
    $kondisi .= " AND k.tanggal <= '$selesai'";
}

if ($kategori > 0) {
    $kondisi .= " AND k.id_kategori = $kategori";
}

if ($status != '') {
    $statusSQL = mysqli_real_escape_string($koneksi, $status);
    $kondisi .= " AND k.status = '$statusSQL'";
}

// =====================================
// 1. REKAP KEGIATAN PER BULAN/KATEGORI
// =====================================

$sqlKategori = "
    SELECT
        YEAR(k.tanggal) AS tahun,
        MONTH(k.tanggal) AS bulan,
        kk.nama_kategori,
        COUNT(k.id_kegiatan) AS jumlah
    FROM kegiatan k
    INNER JOIN kategori_kegiatan kk
        ON k.id_kategori = kk.id_kategori
    WHERE $kondisi
    GROUP BY
        YEAR(k.tanggal),
        MONTH(k.tanggal),
        kk.id_kategori,
        kk.nama_kategori
    ORDER BY tahun DESC, bulan DESC, kk.nama_kategori
";

$queryKategori = mysqli_query($koneksi, $sqlKategori);

// =====================================
// 2. REKAP PESERTA/KEHADIRAN PER KEGIATAN
// =====================================

$sqlPeserta = "
    SELECT
        k.id_kegiatan,
        k.nama,
        k.tanggal,
        kk.nama_kategori,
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

    INNER JOIN kategori_kegiatan kk
        ON k.id_kategori = kk.id_kategori

    LEFT JOIN peserta_kegiatan pk
        ON k.id_kegiatan = pk.id_kegiatan

    WHERE $kondisi

    GROUP BY
        k.id_kegiatan,
        k.nama,
        k.tanggal,
        kk.nama_kategori

    ORDER BY k.tanggal DESC
";

$queryPeserta = mysqli_query($koneksi, $sqlPeserta);

// =====================================
// 3. DAFTAR KEGIATAN BERDASARKAN STATUS
// =====================================

$sqlStatus = "
    SELECT
        k.nama,
        k.tanggal,
        k.jam,
        k.lokasi,
        kk.nama_kategori,
        k.status

    FROM kegiatan k

    INNER JOIN kategori_kegiatan kk
        ON k.id_kategori = kk.id_kategori

    WHERE $kondisi

    ORDER BY
        FIELD(k.status, 'Direncanakan', 'Berlangsung', 'Selesai', 'Batal'),
        k.tanggal ASC
";

$queryStatus = mysqli_query($koneksi, $sqlStatus);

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
                    <a href="about.php"><i class="fas fa-store me-2"></i> About</a>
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

    <!-- ================================= -->
    <!-- 1. REKAP KEGIATAN PER BULAN/KATEGORI -->
    <!-- ================================= -->

    <div class="col-12">
        <h2 class="h5 fw-bold">Rekap Kegiatan per Bulan/Kategori</h2>

        <div class="table-responsive">
            <table class="table table-bordered tabel-rekap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Periode</th>
                        <th>Kategori</th>
                        <th>Jumlah Kegiatan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $totalKategori = 0;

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

                    while ($data = mysqli_fetch_assoc($queryKategori)) {
                        $totalKategori += $data['jumlah'];
                    ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <?= $namaBulan[(int)$data['bulan']] ?>
                                <?= $data['tahun'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($data['nama_kategori']); ?>
                            </td>
                            <td><?= $data['jumlah']; ?></td>
                        </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($queryKategori) == 0) { ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                Tidak ada data kegiatan.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="3">Total Kegiatan</td>
                        <td><?= $totalKategori; ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>


    <!-- ================================= -->
    <!-- 2. REKAP PESERTA PER KEGIATAN -->
    <!-- ================================= -->

    <div class="col-12">
        <h2 class="h5 fw-bold">Rekap Peserta/Kehadiran per Kegiatan</h2>

        <div class="table-responsive">
            <table class="table table-bordered tabel-rekap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Jumlah Peserta</th>
                        <th>Hadir</th>
                        <th>Tidak Hadir</th>
                        <th>Belum</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $totalPeserta = 0;
                    $totalHadir = 0;
                    $totalTidakHadir = 0;
                    $totalBelum = 0;

                    while ($data = mysqli_fetch_assoc($queryPeserta)) {

                        $totalPeserta += $data['jumlah_peserta'];
                        $totalHadir += $data['hadir'];
                        $totalTidakHadir += $data['tidak_hadir'];
                        $totalBelum += $data['belum_hadir'];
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
                                <?= htmlspecialchars($data['nama_kategori']); ?>
                            </td>

                            <td><?= $data['jumlah_peserta']; ?></td>
                            <td><?= $data['hadir']; ?></td>
                            <td><?= $data['tidak_hadir']; ?></td>
                            <td><?= $data['belum_hadir']; ?></td>
                        </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($queryPeserta) == 0) { ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Tidak ada data peserta.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="4">Total</td>
                        <td><?= $totalPeserta; ?></td>
                        <td><?= $totalHadir; ?></td>
                        <td><?= $totalTidakHadir; ?></td>
                        <td><?= $totalBelum; ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>


    <!-- ================================= -->
    <!-- 3. DAFTAR KEGIATAN BERDASARKAN STATUS -->
    <!-- ================================= -->

    <div class="col-12">
        <h2 class="h5 fw-bold">Daftar Kegiatan Berdasarkan Status</h2>

        <div class="table-responsive">
            <table class="table table-bordered tabel-rekap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Lokasi</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    while ($data = mysqli_fetch_assoc($queryStatus)) {

                        $warnaStatus = [
                            'Direncanakan' => 'primary',
                            'Berlangsung' => 'warning',
                            'Selesai' => 'success',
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
                                <?= htmlspecialchars($data['jam']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['lokasi']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($data['nama_kategori']); ?>
                            </td>

                            <td>
                                <span class="badge text-bg-<?= $warna; ?>">
                                    <?= htmlspecialchars($data['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($queryStatus) == 0) { ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data kegiatan.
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>


</script>
</body>
</html>
