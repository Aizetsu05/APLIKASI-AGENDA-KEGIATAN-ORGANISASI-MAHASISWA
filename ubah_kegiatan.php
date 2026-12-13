
<?php
session_start();


if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}
include 'koneksi.php';

$id_kegiatan = $_POST['id_kegiatan'];
$id_kategori = $_POST['id_kategori'];
$id_pic = $_POST['id_pic'];
$nama = $_POST['nama'];
$tanggal = $_POST['tanggal'];
$jam = $_POST['jam'];
$lokasi = $_POST['lokasi'];
$status = $_POST['status'];
$deskripsi = $_POST['deskripsi'];

$result = mysqli_query($koneksi, "UPDATE kegiatan SET
    id_kategori='$id_kategori',
    id_pic='$id_pic',
    nama='$nama',
    tanggal='$tanggal',
    jam='$jam',
    lokasi='$lokasi',
    status='$status',
    deskripsi='$deskripsi'
    WHERE id_kegiatan='$id_kegiatan'");

if ($result) {
    echo "<script>
        alert('Data kegiatan Berhasil Diupdate');
        window.location.href = 'kegiatan.php';
    </script>";
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
?>
