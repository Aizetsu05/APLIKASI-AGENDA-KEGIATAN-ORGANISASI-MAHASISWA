
<?php
include 'koneksi.php';

$id = $_POST['id_anggota'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];

// Cek apakah NIM sudah digunakan anggota lain
$cek = mysqli_query($koneksi, "SELECT * FROM anggota
    WHERE nim='$nim' AND id_anggota!='$id'");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('NIM sudah digunakan oleh anggota lain!');
        window.location.href = 'anggota.php';
    </script>";
    exit();
}

$result = mysqli_query($koneksi, "UPDATE anggota SET
    nim='$nim',
    nama='$nama',
    jabatan='$jabatan'
    WHERE id_anggota='$id'");

if ($result) {
    echo "<script>
        alert('Data Anggota Berhasil Diupdate');
        window.location.href = 'anggota.php';
    </script>";
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
?>
