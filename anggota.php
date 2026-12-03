<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['aksi'])) {

    // TAMBAH ANGGOTA
    if ($_POST['aksi'] == 'tambah') {
        $nim = trim($_POST['nim']);
        $nama = trim($_POST['nama']);
        $jabatan = trim($_POST['jabatan']);

        $query = mysqli_prepare($koneksi,
            "INSERT INTO anggota (nim, nama, jabatan) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($query, "sss", $nim, $nama, $jabatan);
        mysqli_stmt_execute($query);

        header("Location: anggota.php");
        exit;
    }

    // EDIT ANGGOTA
    elseif ($_POST['aksi'] == 'edit') {
        $id = (int) $_POST['id_anggota'];
        $nim = trim($_POST['nim']);
        $nama = trim($_POST['nama']);
        $jabatan = trim($_POST['jabatan']);

        $query = mysqli_prepare($koneksi,
            "UPDATE anggota SET nim=?, nama=?, jabatan=? WHERE id_anggota=?"
        );
        mysqli_stmt_bind_param($query, "sssi", $nim, $nama, $jabatan, $id);
        mysqli_stmt_execute($query);

        header("Location: anggota.php");
        exit;
    }

    // HAPUS ANGGOTA
    elseif ($_POST['aksi'] == 'hapus') {
        $id = (int) $_POST['id_anggota'];

        // Cek apakah anggota masih menjadi PIC kegiatan
        $cek1 = mysqli_prepare($koneksi,
            "SELECT id_pic FROM kegiatan WHERE id_pic=? LIMIT 1"
        );
        mysqli_stmt_bind_param($cek1, "i", $id);
        mysqli_stmt_execute($cek1);
        $hasil1 = mysqli_stmt_get_result($cek1);

        // Cek apakah anggota masih terdaftar sebagai peserta
        $cek2 = mysqli_prepare($koneksi,
            "SELECT id_anggota FROM peserta_kegiatan WHERE id_anggota=? LIMIT 1"
        );
        mysqli_stmt_bind_param($cek2, "i", $id);
        mysqli_stmt_execute($cek2);
        $hasil2 = mysqli_stmt_get_result($cek2);

        if (mysqli_num_rows($hasil1) > 0 || mysqli_num_rows($hasil2) > 0) {
            echo "<script>
                alert('Anggota masih terhubung dengan kegiatan atau peserta.');
                window.location='anggota.php';
            </script>";
            exit;
        }

        $hapus = mysqli_prepare($koneksi,
            "DELETE FROM anggota WHERE id_anggota=?"
        );
        mysqli_stmt_bind_param($hapus, "i", $id);
        mysqli_stmt_execute($hapus);

        header("Location: anggota.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anggota</title>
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
                 placeholder="Cari anggota..." aria-label="Cari anggota" autocomplete="off">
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
                    <a  href="Kategori.php"><i class="fas fa-box me-2"></i> Kategori</a>
                </li>
                <li class="nav-item">
                    <a href="kegiatan.php"><i class="fas fa-calendar-alt me-2"></i> Kegiatan</a>
                </li>
                <li class="nav-item">
                    <a href="Laporan.html"><i class="fas fa-clipboard-list me-2"></i> Laporan</a>
                </li>
                <li class="nav-item">
                    <a class="active" href="anggota.php"><i class="fas fa-users me-2"></i> Anggota</a>
                </li>
                <li class="nav-item">
                    <a href="kelolapeserta.php"><i class="fas fa-user-check me-2"></i> Kelola Peserta</a>
                </li>
                <li class="nav-item">
                    <a href="about.htmL"><i class="fas fa-store me-2"></i> About</a>
                </li>
            </ul>
        </div>


<!-- MAIN CONTENT: ANGGOTA -->
<main class="container py-4">

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <i class="bi bi-people-fill fs-3"></i>
        <div>
            <h1 class="h4 fw-bold mb-0">Anggota</h1>
            <small class="text-muted">Data Anggota Organisasi</small>
        </div>
    </div>
    <button class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#tambahDataModal">
    <i class="bi bi-plus-lg me-1"></i>Tambah Anggota
    </button>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
           <tr>
<th scope="col">NO</th>
<th scope="col">NIM</th>
<th scope="col">NAMA</th>
<th scope="col">JABATAN</th>
<th scope="col">AKSI</th>
</tr>
</thead>
<tbody>
<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM anggota");
$no = 1;
while ($data = mysqli_fetch_assoc($query)) {
?>
<tr class="baris-anggota">
<td><?php echo $no++; ?></td>
<td><?php echo $data['nim']; ?></td>
<td><?php echo $data['nama']; ?></td>
<td><?php echo $data['jabatan']; ?></td>
<td>
    <button class="btn btn-success btn-sm me-1 edit-button"
            data-bs-toggle="modal"
            data-bs-target="#editDataModal"
            data-id_anggota="<?php echo $data['id_anggota']; ?>"
            data-nim="<?php  echo $data['nim']; ?>"
            data-nama="<?php  echo $data['nama']; ?>"
            data-jabatan="<?php  echo $data['jabatan']; ?>">
        <i class="fas fa-edit"></i>Edit
    </button>
   <form action="anggota.php" method="POST" class="d-inline"
      onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

    <input type="hidden" name="aksi" value="hapus">
    <input type="hidden" name="id_anggota"
           value="<?php echo $data['id_anggota']; ?>">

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

<!-- MODAL TAMBAH ANGGOTA -->
<div class="modal fade" id="tambahDataModal" tabindex="-1" aria-labelledby="tambahDatalabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
       <form action="anggota.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">
      <div class="modal-header">
        <h2 class="modal-title h5" id="tambahDataLabel">Tambah Anggota</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        
        <div class="mb-3">
          <label for="nim" class="form-label">NIM</label>
          <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
        </div>
        <div class="mb-3">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama anggota" required>
        </div>
        <div class="mb-3">
          <label for="jabatan" class="form-label">Jabatan</label>
          <input type="text" class="form-control" id="jabatanAnggota" name="jabatan" placeholder="Masukkan jabatan mahasiswa" required>
        </div>
          
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Anggota</button>
    </div>
    </form>
      </div>
    </div>
  </div>
</div>
</tbody>
</table>
</div> 

 
<!-- Modal Edit Data -->
<div class="modal fade" id="editDataModal" tabindex="-1" aria-labelledby="editDataLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="editDataLabel">Edit Data Anggota</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
<form action="anggota.php" method="POST">
<input type="hidden" name="aksi" value="edit">
<input type="hidden" id="edit-id_anggota" name="id_anggota">
<div class="mb-3">
<label for="edit-nim" class="form-label">NIM</label>
<input type="text" class="form-control" id="edit-nim" name="nim" required>
</div>
<div class="mb-3">
<label for="edit-nama" class="form-label">Nama</label>
<input type="text" class="form-control" id="edit-nama" name="nama" required>
</div>
<div class="mb-3">
<label for="edit-jabatan" class="form-label">Jabatan</label>
<input type="text" class="form-control" id="edit-jabatan" name="jabatan" required>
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

            const id_anggota = this.getAttribute('data-id_anggota');
            const nim = this.getAttribute('data-nim');
            const nama = this.getAttribute('data-nama');
            const jabatan = this.getAttribute('data-jabatan');

            document.getElementById('edit-id_anggota').value = id_anggota;
            document.getElementById('edit-nim').value = nim;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-jabatan').value = jabatan;

        });

    });


const inputCari = document.getElementById('cari');
        const barisAnggota = document.querySelectorAll('.baris-anggota');

        inputCari.addEventListener('keyup', function() {
            const keyword = inputCari.value.toLowerCase();

            barisAnggota.forEach(baris => {
                const nim = baris.cells[1].textContent.toLowerCase();
                const nama = baris.cells[2].textContent.toLowerCase();
                const jabatan = baris.cells[3].textContent.toLowerCase();

                // Cek apakah keyword cocok dengan NIM, Nama, atau Jabatan
                if (nim.includes(keyword) || nama.includes(keyword) || jabatan.includes(keyword)) {
                    baris.style.display = ""; // Tampilkan baris
                } else {
                    baris.style.display = "none"; // Sembunyikan baris
                }
            });
        });

    });
    
</script>
</body>
</html>