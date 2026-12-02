
<?php
include 'koneksi.php';

$id_peserta = isset($_GET['id_peserta'])
    ? (int) $_GET['id_peserta']
    : 0;

if ($id_peserta <= 0) {
    die("ID peserta tidak valid!");
}

$stmt = mysqli_prepare($koneksi, "
    DELETE FROM peserta_kegiatan
    WHERE id_peserta = ?
");

mysqli_stmt_bind_param($stmt, "i", $id_peserta);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Peserta berhasil dihapus');
        window.location.href = 'kelolapeserta.php';
    </script>";
} else {
    echo "Gagal menghapus peserta: " . mysqli_error($koneksi);
}
?>
