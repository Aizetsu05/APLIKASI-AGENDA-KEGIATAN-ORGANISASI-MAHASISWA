<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'koneksi.php';

$nama_kategori = $_POST['nama_kategori'];
$deskripsi = $_POST['deskripsi'];

$input = mysqli_query($koneksi, "INSERT INTO kategori_kegiatan (nama_kategori, deskripsi) 
VALUES ('$nama_kategori', '$deskripsi')") or die(mysqli_error($koneksi)
);

if ($input) {
    echo "<script>
        alert('Data kategori Berhasil Disimpan');
        window.location.href = 'kategori.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data ');kategori
        window.location.href = 'kategori.php';
    </script>";
}