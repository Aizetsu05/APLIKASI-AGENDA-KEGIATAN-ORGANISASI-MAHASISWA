<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];

// Cek apakah NIM sudah terdaftar
$cek = mysqli_query($koneksi, "SELECT * FROM anggota WHERE nim = '$nim'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('NIM sudah terdaftar!');
        window.location.href = 'anggota.php';
    </script>";
    exit();
}

$input = mysqli_query($koneksi, "INSERT INTO anggota (nim, nama, jabatan) 
VALUES ('$nim', '$nama', '$jabatan')") or die(mysqli_error($koneksi)
);

if ($input) {
    echo "<script>
        alert('Data anggota Berhasil Disimpan');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data ');anggota
        window.location.href = 'anggota.php';
    </script>";
}