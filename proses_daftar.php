
<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pendaftaran.php");
    exit();
}

$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi'] ?? '';

function kembali($pesan) {
    echo "<script>
        alert(" . json_encode($pesan) . ");
        window.location='pendaftaran.php';
    </script>";
    exit();
}

// Periksa kelengkapan data
if (
    $nama === '' || $nim === '' ||
    $username === '' || $email === '' ||
    $password === '' || $konfirmasi === ''
) {
    kembali("Semua kolom wajib diisi!");
}

// Periksa konfirmasi password
if ($password !== $konfirmasi) {
    kembali("Password dan konfirmasi password tidak sama!");
}

mysqli_begin_transaction($koneksi);

try {

    // Periksa username
    $cekUsername = mysqli_prepare(
        $koneksi,
        "SELECT id FROM user WHERE username = ?"
    );

    mysqli_stmt_bind_param($cekUsername, "s", $username);
    mysqli_stmt_execute($cekUsername);

    if (mysqli_num_rows(mysqli_stmt_get_result($cekUsername)) > 0) {
        throw new Exception("Username sudah digunakan!");
    }

    // Cari anggota berdasarkan NIM
    $cekAnggota = mysqli_prepare(
        $koneksi,
        "SELECT id_anggota, nama
         FROM anggota
         WHERE TRIM(nim) = TRIM(?)"
    );

    mysqli_stmt_bind_param($cekAnggota, "s", $nim);
    mysqli_stmt_execute($cekAnggota);

    $hasilAnggota = mysqli_stmt_get_result($cekAnggota);
    $dataAnggota = mysqli_fetch_assoc($hasilAnggota);

    if ($dataAnggota) {

        // Jika NIM sudah ada, pastikan nama sesuai
        if (strtolower(trim($dataAnggota['nama'])) !== strtolower($nama)) {
            throw new Exception("NIM sudah terdaftar dengan nama yang berbeda!");
        }

        $idAnggota = (int) $dataAnggota['id_anggota'];
        $namaAnggota = $dataAnggota['nama'];

    } else {

        // Jika belum ada, buat data anggota baru
        $jabatan = "Anggota";

        $tambahAnggota = mysqli_prepare(
            $koneksi,
            "INSERT INTO anggota (nim, nama, jabatan)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $tambahAnggota,
            "sss",
            $nim,
            $nama,
            $jabatan
        );

        if (!mysqli_stmt_execute($tambahAnggota)) {
            throw new Exception("Gagal menyimpan data anggota!");
        }

        $idAnggota = mysqli_insert_id($koneksi);
        $namaAnggota = $nama;
    }

    // Periksa apakah anggota sudah memiliki akun
    $cekAkun = mysqli_prepare(
        $koneksi,
        "SELECT id FROM user WHERE id_anggota = ?"
    );

    mysqli_stmt_bind_param($cekAkun, "i", $idAnggota);
    mysqli_stmt_execute($cekAkun);

    if (mysqli_num_rows(mysqli_stmt_get_result($cekAkun)) > 0) {
        throw new Exception("Anggota ini sudah memiliki akun!");
    }

    // Simpan akun dan hubungkan dengan anggota
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $role = "anggota";

    $tambahUser = mysqli_prepare(
        $koneksi,
        "INSERT INTO user
         (id_anggota, nama, email, username, password, role)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $tambahUser,
        "isssss",
        $idAnggota,
        $namaAnggota,
        $email,
        $username,
        $passwordHash,
        $role
    );

    if (!mysqli_stmt_execute($tambahUser)) {
        throw new Exception("Gagal menyimpan akun!");
    }

    mysqli_commit($koneksi);

    echo "<script>
        alert('Pendaftaran berhasil! Silakan login.');
        window.location='login.php';
    </script>";
    exit();

} catch (Exception $e) {

    mysqli_rollback($koneksi);
    kembali($e->getMessage());

}
?>
