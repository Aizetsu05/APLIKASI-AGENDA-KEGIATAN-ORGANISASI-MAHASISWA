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
    <title>Kegiatan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        .sidebar a:hover {
            background: linear-gradient(to right, #8fdee4, #13d123);
        }
        .sidebar a.active {
            background: linear-gradient(to right, #8fdee4, #13d123);
        }
        
       
    body { background: #f3f5fa; font-family: "Segoe UI", system-ui, sans-serif; }
    .page-head { background: #2b3a8c; color: #fff; border-radius: .75rem; }
    .stat-icon { width: 46px; height: 46px; border-radius: .6rem; display: grid; place-items: center; font-size: 1.3rem; }
    .date-box { min-width: 64px; text-align: center; border-radius: .6rem; background: #eef0fa; color: #2b3a8c; padding: .5rem .25rem; line-height: 1.1; }
    .date-box .d { font-size: 1.5rem; font-weight: 700; }
    .agenda-item { border-left: 4px solid var(--c, #2b3a8c); }
    .nav-pills .nav-link { color: #2b3a8c; }
    .nav-pills .nav-link.active { background: #2b3a8c; color: #fff; }
    </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
            <a class="navbar-brand fw-bold text-black d-flex align-items-center gap-2 " href="#">
                  <div style="width:55px; height:55px; border-radius:50%; overflow:hidden;">
        <img src="WhatsApp Image 2026-10-20 at 18.41.41.jpeg"
             style="width:100%; height:100%; object-fit:cover; transform:scale(1.1);"
             alt="Logo Aizetsu">
      </div><strong> Agenda Kegiatan Organisasi Mahasiswa</strong></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                
            </button>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
              aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
            <input class="form-control" type="search" name="cari" id="cari" list="saran"
                 placeholder="Cari Kegiatan..." aria-label="Cari kegiatan" autocomplete="off">
            <div class="collapse navbar-collapse" id="navbarNav">

        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link text-white me-2" href="#"><i class="fas fa-bell"></i></a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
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

  <div class="d-flex">
    <!-- SIDEBAR -->
    
<!-- SIDEBAR -->
<div class="sidebar p-3">

    <h5 class="fw-bold mb-3">
        <i class="fas fa-bars me-2"></i>Menu
    </h5>

    <ul class="nav flex-column gap-1">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>
                Dashboard
            </a>
        </li>

        <!-- Kategori khusus Admin -->
        <?php if ($_SESSION['role'] == 'admin') { ?>
        <li class="nav-item">
            <a href="kategori.php">
                <i class="fas fa-box me-2"></i>
                Kategori
            </a>
        </li>
        <?php } ?>

        <!-- Kegiatan -->
        <li class="nav-item">
            <a class="active" href="kegiatan.php">
                <i class="fas fa-calendar-alt me-2"></i>
                Kegiatan
            </a>
        </li>

        <!-- Menu khusus Admin -->
        <?php if ($_SESSION['role'] == 'admin') { ?>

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


    <!-- KONTEN UTAMA -->
    <main class="container py-4">

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
    <h1 class="h4 fw-bold mb-0">
        <i class="fas fa-calendar-alt me-2"></i>Kegiatan
    </h1>
    <small class="text-muted">Kelola agenda kegiatan organisasi mahasiswa</small>
</div>
        <?php if ($_SESSION['role'] == 'admin') { ?>
        <button class="btn btn-primary" id="btnTambah" data-bs-toggle="modal" data-bs-target=#modalKegiatan>
          <i class="fas fa-plus me-1"></i>Tambah kegiatan
        </button>
        <?php } ?>
      </div>


      
  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col">Tanggal</th>
            <th scope="col">Jam</th>
            <th scope="col">Nama Kegiatan</th>
            <th scope="col">Lokasi</th>
            <th scope="col">PIC</th>
            <th scope="col">Status</th>
            <?php if ($_SESSION['role'] == 'admin') { ?>
            <th class="text-center" scope="col">Aksi</th>
            <?php } ?>
            </tr>
            </thead>
            <tbody>
            <?php
            require_once __DIR__ . '/koneksi.php';
$query = mysqli_query($koneksi, "
    SELECT kegiatan.*,
           anggota.nama AS nama_pic
    FROM kegiatan
    LEFT JOIN anggota
        ON kegiatan.id_pic = anggota.id_anggota
");


while ($data = mysqli_fetch_assoc($query))  {
            ?>
        
              <tr class="baris-kegiatan">
    <td>
        <?php echo date('d/m/Y', strtotime($data['tanggal'])); ?>
    </td>

    <td>
        <?php echo date('H:i', strtotime($data['jam'])); ?>
    </td>

    <td>
        <strong><?php echo htmlspecialchars($data['nama']); ?></strong>
        <br>
        <small class="text-muted">
            <?php echo htmlspecialchars($data['deskripsi']); ?>
        </small>
    </td>

    <td><?php echo htmlspecialchars($data['lokasi']); ?></td>

    <td><?php echo htmlspecialchars($data['nama_pic'] ?? '-'); ?></td>

    <td>
        <span class="badge bg-primary">
            <?php echo htmlspecialchars($data['status']); ?>
        </span>
    </td>
    
     <?php if ($_SESSION['role'] == 'admin') { ?>
    <td class="text-center">
        <button type="button"
    class="btn btn-outline-secondary btn-sm edit-button"
    data-bs-toggle="modal"
    data-bs-target="#editDataModal"
    data-id_kegiatan="<?php echo $data['id_kegiatan']; ?>"
    data-id_kategori="<?php echo $data['id_kategori']; ?>"
    data-id_pic="<?php echo $data['id_pic']; ?>"
    data-nama="<?php echo htmlspecialchars($data['nama'], ENT_QUOTES); ?>"
    data-tanggal="<?php echo $data['tanggal']; ?>"
    data-jam="<?php echo $data['jam']; ?>"
    data-lokasi="<?php echo htmlspecialchars($data['lokasi'], ENT_QUOTES); ?>"
    data-status="<?php echo $data['status']; ?>"
    data-deskripsi="<?php echo htmlspecialchars($data['deskripsi'], ENT_QUOTES); ?>">

    <i class="fas fa-edit"></i>
</button>
        <a href="hapus_kegiatan.php?id_kegiatan=<?php echo $data['id_kegiatan']; ?>"
           class="btn btn-outline-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
            <i class="fas fa-trash-alt"></i>
        </a>
    </td>
    <?php } ?>
</tr>

<?php } ?>

<?php if (mysqli_num_rows($query) == 0) { ?>
<tr id="belumAdaKegiatan">
    <td colspan="<?= $_SESSION['role'] == 'admin' ? 5 : 3; ?>">
        Belum ada kegiatan.
    </td>
</tr>
<?php } ?>

<tr id="dataTidakDitemukan" style="display: none;">
    <td colspan="<?= $_SESSION['role'] == 'admin' ? 5 : 3; ?>">
        Data tidak ditemukan
    </td>
</tr>

</tbody>

<?php if ($_SESSION['role'] == 'admin') { ?>
  <!-- MODAL TAMBAH KEGIATAN -->
  <div class="modal fade" id="modalKegiatan" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form action="tambah_kegiatan.php" method="POST">

          <div class="modal-header">
            <h5 class="modal-title" id="judulModal">Tambah kegiatan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>

          <div class="modal-body">
            <div class="row g-3">

            <div class="col-12 col-md-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" id="tanggal" class="form-control" name="tanggal" required>
              </div>

              <div class="col-12 col-md-3">
                <label for="jam" class="form-label">Jam</label>
                <input type="time" id="jam" class="form-control" name="jam" required>
              </div>

          
              <div class="col-12">
                <label for="nama" class="form-label">Nama Kegiatan</label>
                <input type="text" id="nama" class="form-control" name="nama" placeholder="Contoh: Rapat bulanan" required>
                <div class="invalid-feedback">Nama kegiatan wajib diisi.</div>
              </div>

             <!-- Pilihan Kategori -->
              <div class="col-12 col-md-6">
                <label class="form-label">Kategori</label>
              <select name="id_kategori" class="form-select" required>
              <option value="" selected disabled>Pilih Kategori</option>

      <?php
        $kategori = mysqli_query($koneksi, "SELECT * FROM kategori_kegiatan");
        while ($k = mysqli_fetch_assoc($kategori)) {
        ?>
            <option value="<?php echo $k['id_kategori']; ?>">
                <?php echo htmlspecialchars($k['nama_kategori']); ?>
            </option>
        <?php } ?>
    </select>
</div>

<div class="col-12">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" id="lokasi" class="form-control" name="lokasi" required>
                <div class="invalid-feedback">Lokasi wajib diisi.</div>
              </div>

<!-- Pilihan PIC -->
<div class="col-12 col-md-6">
    <label class="form-label">PIC</label>
    <select name="id_pic" class="form-select" required>
        <option value="" selected disabled>Pilih PIC</option>

        <?php
        $anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
        while ($a = mysqli_fetch_assoc($anggota)) {
        ?>
            <option value="<?php echo $a['id_anggota']; ?>">
                <?php echo htmlspecialchars($a['nama']); ?>
            </option>
        <?php } ?>
    </select>
</div>

              <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select" name="status" required>
              <option value="Direncanakan">Direncanakan</option>
              <option value="Berlangsung">Berlangsung</option>
              <option value="Selesai">Selesai</option>
              <option value="Batal">Batal</option>
              </select>
              </div>

              <div class="col-12">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3"></textarea>
              </div>

            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan kegiatan</button>
          </div>

        </form>
      </div>
    </div>
  </div>

<!-- MODAL EDIT KEGIATAN -->
<div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="ubah_kegiatan.php" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title" id="editDataLabel">Edit Data Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <input type="hidden" id="edit-id_kegiatan" name="id_kegiatan">

                        <div class="col-12 col-md-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" id="edit-tanggal" class="form-control" name="tanggal" required>
                        </div>

                        <div class="col-12 col-md-3">
                            <label class="form-label">Jam</label>
                            <input type="time" id="edit-jam" class="form-control" name="jam" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Nama Kegiatan</label>
                            <input type="text" id="edit-nama" class="form-control" name="nama" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">Kategori</label>
                            <select id="edit-id_kategori" name="id_kategori" class="form-select" required>
                                <?php
                                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori_kegiatan");
                                while ($k = mysqli_fetch_assoc($kategori)) {
                                ?>
                                    <option value="<?php echo $k['id_kategori']; ?>">
                                        <?php echo htmlspecialchars($k['nama_kategori']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Lokasi</label>
                            <input type="text" id="edit-lokasi" class="form-control" name="lokasi" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label">PIC</label>
                            <select id="edit-id_pic" name="id_pic" class="form-select" required>
                                <?php
                                $anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
                                while ($a = mysqli_fetch_assoc($anggota)) {
                                ?>
                                    <option value="<?php echo $a['id_anggota']; ?>">
                                        <?php echo htmlspecialchars($a['nama']); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select id="edit-status" name="status" class="form-select" required>
                                <option value="Direncanakan">Direncanakan</option>
                                <option value="Berlangsung">Berlangsung</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Batal">Batal</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea id="edit-deskripsi" class="form-control" name="deskripsi" rows="3"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Kegiatan</button>
                </div>

            </form>
        </div>
    </div>
    <?php } ?>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    
document.addEventListener("DOMContentLoaded", function() {

    const editButtons = document.querySelectorAll('.edit-button');

    editButtons.forEach(button => {

        button.addEventListener('click', function() {

            const id_kegiatan = this.getAttribute('data-id_kegiatan');
            const id_kategori = this.getAttribute('data-id_kategori');
            const id_pic = this.getAttribute('data-id_pic');
            const nama = this.getAttribute('data-nama');
            const tanggal = this.getAttribute('data-tanggal');
            const jam = this.getAttribute('data-jam');
            const lokasi = this.getAttribute('data-lokasi');
            const deskripsi = this.getAttribute('data-deskripsi');

            document.getElementById('edit-id_kegiatan').value = id_kegiatan;
            document.getElementById('edit-id_kategori').value = id_kategori;
            document.getElementById('edit-id_pic').value = id_pic;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-tanggal').value = tanggal;
            document.getElementById('edit-jam').value = jam;
            document.getElementById('edit-lokasi').value = lokasi;
            document.getElementById('edit-deskripsi').value = deskripsi;

        });

    });
        const inputCari = document.getElementById('cari');
        const barisKegiatan = document.querySelectorAll('.baris-kegiatan');
        const pesan = document.getElementById('dataTidakDitemukan');

        inputCari.addEventListener('input', function() {

        const keyword = inputCari.value.toLowerCase().trim();

        barisKegiatan.forEach(baris => {

        const isiBaris = baris.textContent.toLowerCase();

        baris.style.display = isiBaris.includes(keyword) ? "" : "none";

    });
        const adaData = Array.from(barisKegiatan).some(baris =>
        baris.style.display !== "none"
    );
        pesan.style.display = adaData ? "none" : "";
        const belumAda = document.getElementById('belumAdaKegiatan');

if (belumAda) {
    belumAda.style.display = keyword === "" ? "" : "none";
}

    });
});
    
</script>
</body>
</html>