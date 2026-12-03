<?php
require_once 'koneksi.php';

if (isset($_GET['id_anggota'])) {
    $id = (int) $_GET['id_anggota'];

    $cek_pic = mysqli_query($koneksi, "SELECT id_kegiatan FROM kegiatan WHERE id_pic = $id LIMIT 1");
    
    if (mysqli_num_rows($cek_pic) > 0) {
        echo "<script>
            alert('Anggota tidak bisa dihapus karena masih menjadi PIC kegiatan!');
            window.location = 'anggota.php';
        </script>";
        exit;
    }


    $query = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota = $id");

    if ($query) {
        header("Location: anggota.php");
        exit;
    } else {
        die("Gagal menghapus anggota: " . mysqli_error($koneksi));
    }
}
?>