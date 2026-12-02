<?php
include 'koneksi.php';

$id_kegiatan = (int) $_POST['id_kegiatan'];
$id_anggota = (int) $_POST['id_anggota'];
$kehadiran = $_POST['kehadiran'];

// Validasi status kehadiran
$status_valid = ['Belum', 'Hadir', 'Tidak Hadir'];

if (
    $id_kegiatan <= 0 ||
    $id_anggota <= 0 ||
    !in_array($kehadiran, $status_valid)
) {
    die("Data tidak valid!");
}

// Cek apakah anggota sudah terdaftar
$cek = mysqli_query($koneksi, "
    SELECT id_peserta
    FROM peserta_kegiatan
    WHERE id_kegiatan = $id_kegiatan
    AND id_anggota = $id_anggota
");

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Anggota sudah terdaftar pada kegiatan ini');
        window.location.href = 'kelolapeserta.php?id_kegiatan=$id_kegiatan';
    </script>";
    exit;
}

// Tambahkan peserta
$stmt = mysqli_prepare($koneksi, "
    INSERT INTO peserta_kegiatan
    (id_kegiatan, id_anggota, kehadiran)
    VALUES (?, ?, ?)
");

mysqli_stmt_bind_param(
    $stmt,
    "iis",
    $id_kegiatan,
    $id_anggota,
    $kehadiran
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('Peserta berhasil ditambahkan');
        window.location.href = 'kelolapeserta.php?id_kegiatan=$id_kegiatan';
    </script>";
} else {
    echo "Gagal menambahkan peserta: " . mysqli_error($koneksi);
}
?>