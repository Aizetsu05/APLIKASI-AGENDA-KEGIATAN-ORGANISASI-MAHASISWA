
<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$id_kategori = $_POST['id_kategori'];
$nama_kategori = $_POST['nama_kategori'];
$deskripsi = $_POST['deskripsi'];

$result = mysqli_query($koneksi, "UPDATE kategori_kegiatan SET
    id_kategori='$id_kategori',
    nama_kategori='$nama_kategori',
    deskripsi='$deskripsi'
    WHERE id_kategori='$id_kategori'");

if ($result) {
    echo "<script>
        alert('Data kategori Berhasil Diupdate');
        window.location.href = 'kategori.php';
    </script>";
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
?>
