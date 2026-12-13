


<?php

session_start();

// Cek apakah pengguna sudah login dan merupakan admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

include 'koneksi.php';

$id_kategori = $_POST['id_kategori'];
$id_pic = $_POST['id_pic'];
$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$jam = $_POST['jam'];
$lokasi = $_POST['lokasi'];
$status = $_POST['status'];
$deskripsi = $_POST['deskripsi'];


$input = mysqli_query($koneksi, "INSERT INTO kegiatan (id_kategori, id_pic, nama, tanggal, jam, lokasi, status, deskripsi)
    VALUES ('$id_kategori', '$id_pic', '$nama', '$tanggal', '$jam', '$lokasi', '$status', '$deskripsi')")
or die(mysqli_error($koneksi));

if ($input) {
    echo "<script>
        alert('Data kegiatan Berhasil Disimpan');
        window.location.href = 'kegiatan.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data ');kegiatan
        window.location.href = 'kegiatan.php';
    </script>";
}

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}