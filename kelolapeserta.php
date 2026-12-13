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

$namaLogin = $_SESSION['nama'] ?? $_SESSION['username'];

include 'koneksi.php';

?>

<?php
include 'koneksi.php';
// Mengambil daftar kegiatan
$kegiatan = mysqli_query($koneksi, "
    SELECT id_kegiatan, nama
    FROM kegiatan
    ORDER BY tanggal ASC
");

// Mengambil ID kegiatan dari filter
$id_kegiatan = isset($_GET['id_kegiatan'])
    ? (int) $_GET['id_kegiatan']
    : 0;

// Mengambil data peserta
$query = "
    SELECT
        pk.id_peserta,
        pk.id_kegiatan,
        pk.id_anggota,
        pk.kehadiran,
        a.nama,
        a.nim,
        a.jabatan
    FROM peserta_kegiatan pk
    INNER JOIN anggota a
        ON pk.id_anggota = a.id_anggota
";

if ($id_kegiatan > 0) {
    $query .= " WHERE pk.id_kegiatan = $id_kegiatan";
}

$query .= " ORDER BY pk.id_peserta ASC";

$peserta = mysqli_query($koneksi, $query);

if (!$peserta) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Peserta - Agenda Kegiatan</title>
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
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
       <div class="container-fluid">

            <a class="navbar-brand fw-bold text-black d-flex align-items-center gap-2 ">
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
                            <i class="fas fa-user-circle me-1"></i>
                            <?= htmlspecialchars($namaLogin); ?>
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
        </div>
    </nav>

    <!-- Content Area -->
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <h5 class="fw-bold mb-3"><i class="fas fa-bars me-2"></i>Menu</h5>
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="Kategori.php"><i class="fas fa-box me-2"></i> Kategori</a>
                </li>
                <li class="nav-item">
                    <a href="kegiatan.php"><i class="fas fa-calendar-alt me-2"></i> Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a href="Laporan.php"><i class="fas fa-clipboard-list me-2"></i> Laporan</a>
                </li>
                <li class="nav-item">
                    <a href="anggota.php"><i class="fas fa-users me-2"></i> Anggota</a>
                </li>
                <li class="nav-item">
                    <a class="active" href="kelolapeserta.php"><i class="fas fa-user-check me-2"></i> Kelola Peserta</a>
                </li>
                <li class="nav-item">
                    <a href="about.php"><i class="fas fa-store me-2"></i> About</a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="container-fluid p-4">
            
            <h4 class="fw-bold mb-3"><i class="fas fa-user-check me-2"></i>Kelola Peserta & Kehadiran</h4>

            <!-- 1. Filter Kegiatan -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <label class="form-label fw-bold">Pilih Kegiatan Agenda:</label>
                    <form method="GET">
                    <select class="form-select form-select-lg"
                    name="id_kegiatan"
                    onchange="this.form.submit()">
             <option value="">-- Semua Kegiatan --</option>

        <?php while ($k = mysqli_fetch_assoc($kegiatan)) { ?>
            <option value="<?= $k['id_kegiatan']; ?>"
                <?= (isset($_GET['id_kegiatan']) && $_GET['id_kegiatan'] == $k['id_kegiatan']) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($k['nama']); ?>
            </option>
        <?php } ?>

                    </select>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    
                    
                    <div class="d-flex gap-2">
                        <input type="text" id="cariPeserta" class="form-control" placeholder="Cari nama">
                        <select class="form-select" id="filterStatus" style="width: 170px;">
                            <option value="">Semua Status</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Tidak Hadir">Tidak Hadir</option>
                            <option value="Belum">Belum</option>
                        </select>
                     <button class="btn btn-primary text-nowrap"
                     data-bs-toggle="modal" data-bs-target="#modalTambahPeserta">
                     <i class="fas fa-plus me-1"></i> Tambah Peserta
                    </button>
                </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>NIM</th>
                                    <th>Jabatan</th>
                                    <th>Status Kehadiran</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
<?php
$no = 1;
while ($data = mysqli_fetch_assoc($peserta)) {
    $warna = 'warning';
    if ($data['kehadiran'] == 'Hadir') $warna = 'success';
    elseif ($data['kehadiran'] == 'Tidak Hadir') $warna = 'danger';
?>
<tr class="baris-peserta">
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($data['nama']); ?></td>
    <td><?= htmlspecialchars($data['nim']); ?></td>
    <td><?= htmlspecialchars($data['jabatan']); ?></td>
    <td>
        <span class="badge bg-<?= $warna; ?>">
            <?= htmlspecialchars($data['kehadiran']); ?>
        </span>
    </td>
    <td class="text-center">
        <button type="button"
            class="btn btn-outline-secondary btn-sm edit-button"
            data-bs-toggle="modal"
            data-bs-target="#editPesertaModal"
            data-id_peserta="<?= $data['id_peserta']; ?>"
            data-id_anggota="<?= $data['id_anggota']; ?>"
            data-id_kegiatan="<?= $data['id_kegiatan']; ?>"
            data-kehadiran="<?= $data['kehadiran']; ?>">
            <i class="fas fa-edit"></i>
</button>
        <a href="hapus_peserta.php?id_peserta=<?php echo $data['id_peserta']; ?>"
           class="btn btn-outline-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus peserta ini?')">
            <i class="fas fa-trash-alt"></i>
        </a>
    </td>
</tr>
<?php } ?>

<?php if (mysqli_num_rows($peserta) == 0) { ?>
<tr>
    <td colspan="6" class="text-center py-3">
        Belum ada peserta.
    </td>
</tr>
<?php } ?>
<tr id="dataTidakDitemukan" style="display: none;">
    <td colspan="6" class="text-center text-muted">
        Data tidak ditemukan
    </td>
</tr>
</tbody>
                            
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    
<!-- MODAL TAMBAH PESERTA -->
<div class="modal fade" id="modalTambahPeserta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="tambah_peserta.php" method="POST">
                <input type="hidden" name="id_kegiatan" value="<?= $id_kegiatan; ?>">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Peserta</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Anggota</label>
                        <select name="id_anggota" class="form-select" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php
                            $anggotaTambah = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
                            while ($a = mysqli_fetch_assoc($anggotaTambah)) {
                            ?>
                                <option value="<?= $a['id_anggota']; ?>">
                                    <?= htmlspecialchars($a['nama']); ?> - <?= htmlspecialchars($a['nim']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="kehadiran" class="form-select" required>
                            <option value="Belum">Belum</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Tidak Hadir">Tidak Hadir</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Peserta
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
<!-- MODAL EDIT PESERTA -->
<div class="modal fade" id="editPesertaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="ubah_peserta.php" method="POST">


                <div class="modal-header">
                    <h5 class="modal-title">Edit Peserta</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="id_peserta" id="edit_id_peserta">
                    <input type="hidden" name="id_kegiatan" id="edit_id_kegiatan">

                    <div class="mb-3">
                        <label class="form-label">Nama Anggota</label>
                        <select name="id_anggota" id="edit_id_anggota" class="form-select" required>
                            <?php
                            $anggotaEdit = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama ASC");
                            while ($a = mysqli_fetch_assoc($anggotaEdit)) {
                            ?>
                                <option value="<?= $a['id_anggota']; ?>">
                                    <?= htmlspecialchars($a['nama']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                

                    <div class="mb-3">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="kehadiran" id="edit_kehadiran" class="form-select" required>
                            <option value="Belum">Belum</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Tidak Hadir">Tidak Hadir</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.edit-button').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_id_peserta').value =
                this.getAttribute('data-id_peserta');

            document.getElementById('edit_id_anggota').value =
                this.getAttribute('data-id_anggota');

            document.getElementById('edit_id_kegiatan').value =
                this.getAttribute('data-id_kegiatan');

            document.getElementById('edit_kehadiran').value =
                this.getAttribute('data-kehadiran');
        });
    });
    const inputCari = document.getElementById('cariPeserta');
const filterStatus = document.getElementById('filterStatus');
const barisPeserta = document.querySelectorAll('.baris-peserta');
const pesan = document.getElementById('dataTidakDitemukan');

function cariData() {

    const keyword = inputCari.value.toLowerCase();
    const status = filterStatus.value;

    barisPeserta.forEach(baris => {

        const nama = baris.cells[1].textContent.toLowerCase();
        const nim = baris.cells[2].textContent.toLowerCase();
        const jabatan = baris.cells[3].textContent.toLowerCase();
        const kehadiran = baris.cells[4].textContent.trim();

        if (
            (nama.includes(keyword) ||
            nim.includes(keyword) ||
            jabatan.includes(keyword)) &&
            (status === "" || kehadiran === status)
        ) {
            baris.style.display = "";
        } else {
            baris.style.display = "none";
        }

    });

    const adaData = Array.from(barisPeserta).some(baris =>
        baris.style.display !== "none"
    );

    pesan.style.display = adaData ? "none" : "";

}

inputCari.addEventListener('input', cariData);
filterStatus.addEventListener('change', cariData);
});
</script>

</body>
</html>

   