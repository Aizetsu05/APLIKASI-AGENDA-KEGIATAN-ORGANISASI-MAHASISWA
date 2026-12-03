<?php
include 'koneksi.php';

$id_peserta = (int) $_GET['id_peserta'];

$result = mysqli_query($koneksi, "
    DELETE FROM peserta_kegiatan
    WHERE id_peserta = $id_peserta
");

if ($result) {
    echo "<script>
        alert('Peserta Berhasil Dihapus');
        window.location.href = 'kelolapeserta.php';
    </script>";
} else {
    echo "Gagal menghapus peserta: " . mysqli_error($koneksi);
}
?>