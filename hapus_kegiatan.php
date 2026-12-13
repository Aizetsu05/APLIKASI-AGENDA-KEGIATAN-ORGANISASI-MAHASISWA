<?php
include 'koneksi.php';
session_start();


if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$id_kegiatan = isset($_GET['id_kegiatan'])
    ? (int) $_GET['id_kegiatan']
    : 0;

if ($id_kegiatan <= 0) {
    die("ID kegiatan tidak valid!");
}

// Hapus peserta yang terhubung dengan kegiatan
$hapus_peserta = mysqli_query($koneksi, "
    DELETE FROM peserta_kegiatan
    WHERE id_kegiatan = $id_kegiatan
");

if (!$hapus_peserta) {
    die("Gagal menghapus peserta: " . mysqli_error($koneksi));
}

// Hapus kegiatan
$result = mysqli_query($koneksi, "
    DELETE FROM kegiatan
    WHERE id_kegiatan = $id_kegiatan
");

if ($result && mysqli_affected_rows($koneksi) > 0) {
    echo "<script>
        alert('Kegiatan berhasil dihapus');
        window.location.href = 'kegiatan.php';
    </script>";
} else {
    echo "<script>
        alert('Kegiatan gagal dihapus atau tidak ditemukan');
        window.location.href = 'kegiatan.php';
    </script>";
}
?>