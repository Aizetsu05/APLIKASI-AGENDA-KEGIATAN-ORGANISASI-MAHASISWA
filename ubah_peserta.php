
<?php
include 'koneksi.php';

$id_peserta = (int) $_POST['id_peserta'];
$id_anggota = (int) $_POST['id_anggota'];
$id_kegiatan = (int) $_POST['id_kegiatan'];
$kehadiran = $_POST['kehadiran'];

$status_valid = ['Belum', 'Hadir', 'Tidak Hadir'];

if (
    $id_peserta <= 0 ||
    $id_anggota <= 0 ||
    $id_kegiatan <= 0 ||
    !in_array($kehadiran, $status_valid, true)
) {
    die("Data tidak valid!");
}

// Cek agar anggota tidak terdaftar dua kali
$cek = mysqli_prepare($koneksi, "
    SELECT id_peserta
    FROM peserta_kegiatan
    WHERE id_anggota = ?
    AND id_kegiatan = ?
    AND id_peserta <> ?
");

mysqli_stmt_bind_param(
    $cek, "iii",
    $id_anggota, $id_kegiatan, $id_peserta
);

mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    echo "<script>
        alert('Anggota sudah terdaftar pada kegiatan ini');
        window.history.back();
    </script>";
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    UPDATE peserta_kegiatan
    SET id_anggota = ?,
        id_kegiatan = ?,
        kehadiran = ?
    WHERE id_peserta = ?
");

mysqli_stmt_bind_param(
    $stmt, "iisi",
    $id_anggota, $id_kegiatan, $kehadiran, $id_peserta
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Data peserta berhasil diupdate');
        window.location.href = 'kelolapeserta.php';
    </script>";
} else {
    echo "Gagal mengupdate peserta: " . mysqli_error($koneksi);
}
?>
