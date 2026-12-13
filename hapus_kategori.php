<?php

session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'koneksi.php';

$id_kategori = isset($_GET['id_kategori'])
    ? (int) $_GET['id_kategori']
    : 0;

if ($id_kategori <= 0) {
    die("ID kategori tidak valid!");
}

// Cek apakah kategori masih digunakan oleh kegiatan
$cek = mysqli_query($koneksi, "
    SELECT id_kegiatan
    FROM kegiatan
    WHERE id_kategori = $id_kategori
");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Kategori masih digunakan oleh kegiatan. Kategori tidak bisa dihapus!');
        window.location.href = 'kategori.php';
    </script>";
    exit;
}

// Hapus kategori
$stmt = mysqli_prepare($koneksi, "
    DELETE FROM kategori_kegiatan
    WHERE id_kategori = ?
");

mysqli_stmt_bind_param($stmt, "i", $id_kategori);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Kategori berhasil dihapus');
        window.location.href = 'kategori.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus kategori');
        window.location.href = 'kategori.php';
    </script>";
}
?>