<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])) {

    // TAMBAH KATEGORI
    if ($_POST['aksi'] == 'tambah') {
        $nama_kategori = trim($_POST['nama_kategori']);
        $deskripsi = trim($_POST['deskripsi']);

        $query = mysqli_prepare($koneksi,
            "INSERT INTO kategori_kegiatan (nama_kategori, deskripsi) VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($query, "ss", $nama_kategori, $deskripsi);
        mysqli_stmt_execute($query);

        header("Location: kategori.php");
        exit;
    }

    // EDIT KATEGORI
    elseif ($_POST['aksi'] == 'edit') {
        $id = (int) $_POST['id_kategori'];
        $nama_kategori = trim($_POST['nama_kategori']);
        $deskripsi = trim($_POST['deskripsi']);

        $query = mysqli_prepare($koneksi,
            "UPDATE kategori_kegiatan SET nama_kategori=?, deskripsi=? WHERE id_kategori=?"
        );
        mysqli_stmt_bind_param($query, "ssi", $nama_kategori, $deskripsi, $id);
        mysqli_stmt_execute($query);

        header("Location: kategori.php");
        exit;
    }

    // HAPUS KATEGORI
    elseif ($_POST['aksi'] == 'hapus') {
        $id = (int) $_POST['id_kategori'];

        // Cek apakah kategori masih digunakan oleh kegiatan
        $cek = mysqli_prepare($koneksi,
            "SELECT id_kegiatan FROM kegiatan WHERE id_kategori=? LIMIT 1"
        );
        mysqli_stmt_bind_param($cek, "i", $id);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            echo "<script>
                alert('Kategori masih digunakan oleh kegiatan. Kategori tidak bisa dihapus!');
                window.location='kategori.php';
            </script>";
            exit;
        }

        $hapus = mysqli_prepare($koneksi,
            "DELETE FROM kategori_kegiatan WHERE id_kategori=?"
        );
        mysqli_stmt_bind_param($hapus, "i", $id);
        mysqli_stmt_execute($hapus);

        header("Location: kategori.php");
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori Kegiatan</title>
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
            <input class="form-control" type="search" name="cari" id="cari" list="saran"
                 placeholder="Cari kategori..." aria-label="Cari kategori" autocomplete="off">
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
                    <a class="active" href="Kategori.php"><i class="fas fa-box me-2"></i> Kategori</a>
                </li>
                <li class="nav-item">
                    <a href="kegiatan.php"><i class="fas fa-calendar-alt me-2"></i> Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a href="Laporan.html"><i class="fas fa-clipboard-list me-2"></i> Laporan</a>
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



<!-- MAIN CONTENT: KATEGORI -->
<main class="container py-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <h1 class="h4 fw-bold mb-0">Kategori Kegiatan</h1>
      <small class="text-muted">Kelola kategori untuk agenda kegiatan organisasi mahasiswa</small>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKategori">
    <i class="bi bi-plus-lg me-1"></i>Tambah kategori
    </button>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col">NO</th>
            <th scope="col">NAMA KATEGORI</th>
            <th scope="col">DESKRIPSI</th>
            <th scope="col">JUMLAH KEGIATAN</th>
            <th scope="col">AKSI</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;

$query = mysqli_query($koneksi, "
    SELECT kategori_kegiatan.*,
    COUNT(kegiatan.id_kegiatan) AS jumlah_kegiatan
    FROM kategori_kegiatan
    LEFT JOIN kegiatan
    ON kategori_kegiatan.id_kategori = kegiatan.id_kategori
    GROUP BY kategori_kegiatan.id_kategori
");

while ($data = mysqli_fetch_assoc($query))  {
            ?>
            <tr class="baris-kategori">
              <td><?php echo $no++; ?></td>
              <td><?php echo $data['nama_kategori']; ?></td>
              <td><?php echo $data['deskripsi']; ?></td>
              <td class="text-center">
                <span class="badge text-bg-primary">
                <?php echo $data['jumlah_kegiatan']; ?>
                </span>
            </td>
              <td>
                 <button class="btn btn-success btn-sm me-1 edit-button"
            data-bs-toggle="modal"
            data-bs-target="#editDataModal"
            data-id_kategori="<?php echo $data['id_kategori']; ?>"
            data-nama_kategori="<?php  echo $data['nama_kategori']; ?>"
            data-deskripsi="<?php  echo $data['deskripsi']; ?>">
        <i class="fas fa-edit"></i>Edit
    </button>
   <form action="kategori.php" method="POST" class="d-inline"
      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

    <input type="hidden" name="aksi" value="hapus">
    <input type="hidden" name="id_kategori"
           value="<?php echo $data['id_kategori']; ?>">

    <button type="submit" class="btn btn-danger btn-sm">
        <i class="fas fa-trash-alt"></i> Delete
    </button>
</form>
</td>
</tr>
<?php
}
?>
                
</tbody>
</table>
</div>
</div>
</div>
<!-- MODAL TAMBAH KATEGORI -->
<div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
        <form action="kategori.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">
      <div class="modal-header">
        <h2 class="modal-title h5" id="judulModal">Tambah kategori</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="namaKategori" class="form-label">Nama kategori</label>
          <input type="text" class="form-control" id="namaKategori" name="nama_kategori" placeholder="Contoh: Keagamaan">
        </div>
        <div>
          <label for="deskripsiKategori" class="form-label">Deskripsi</label>
          <textarea class="form-control" id="deskripsiKategori" name="deskripsi" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan kategori</button>
      </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal Edit Data -->
<div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="editDataLabel">Edit Data Kategori</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<form action="kategori.php" method="POST">
<input type ="hidden" name="aksi" value="edit">
<input type="hidden" id="edit-id_kategori" name="id_kategori">
<div class="mb-3">
<label for="edit-nama_kategori" class="form-label">Nama Kategori</label>
<input type="text" class="form-control" id="edit-nama_kategori" name="nama_kategori" required>
</div>
<div class="mb-3">
<label for="edit-deskripsi" class="form-label">Deskripsi</label>
<input type="text" class="form-control" id="edit-deskripsi" name="deskripsi" required>
</div>
<button type="submit" class="btn btn-primary">Update</button>
</form>
</div>
</div>
</div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    
document.addEventListener("DOMContentLoaded", function() {

    const editButtons = document.querySelectorAll('.edit-button');

    editButtons.forEach(button => {

        button.addEventListener('click', function() {

            const id_kategori = this.getAttribute('data-id_kategori');
            const nama_kategori = this.getAttribute('data-nama_kategori');
            const deskripsi = this.getAttribute('data-deskripsi');

            document.getElementById('edit-id_kategori').value = id_kategori;
            document.getElementById('edit-nama_kategori').value = nama_kategori;
            document.getElementById('edit-deskripsi').value = deskripsi;

        });

    });

const inputCari = document.getElementById('cari');
        const barisKategori = document.querySelectorAll('.baris-kategori');

        inputCari.addEventListener('keyup', function() {
            const keyword = inputCari.value.toLowerCase();

            barisKategori.forEach(baris => {
                const namaKategori = baris.cells[1].textContent.toLowerCase();
                const deskripsi = baris.cells[2].textContent.toLowerCase();

                
                if (namaKategori.includes(keyword) || deskripsi.includes(keyword)) {
                    baris.style.display = ""; 
                } else {
                    baris.style.display = "none"; 
                }
            });
        });

    });
    
</script>
</body>
</html>



