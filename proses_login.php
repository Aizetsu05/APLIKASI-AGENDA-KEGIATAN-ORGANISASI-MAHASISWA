
<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

$query = mysqli_prepare(
    $koneksi,
    "SELECT id, id_anggota, nama, username, password, role
     FROM user
     WHERE username = ?"
);

mysqli_stmt_bind_param($query, "s", $username);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    echo "<script>
        alert('Username tidak ditemukan!');
        window.location='login.php';
    </script>";
    exit();
}

// Periksa password
if (!password_verify($password, $data['password'])) {

    // Mendukung password lama yang belum di-hash
    if ($password === $data['password']) {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $update = mysqli_prepare(
            $koneksi,
            "UPDATE user SET password = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "si",
            $passwordHash,
            $data['id']
        );

        mysqli_stmt_execute($update);

    } else {
        echo "<script>
            alert('Password salah!');
            window.location='login.php';
        </script>";
        exit();
    }
}

// Periksa role
if ($role !== $data['role']) {
    echo "<script>
        alert('Role tidak sesuai dengan akun!');
        window.location='login.php';
    </script>";
    exit();
}

// Otomatis hubungkan akun anggota lama
if ($data['role'] === 'anggota' && empty($data['id_anggota'])) {

    $cariAnggota = mysqli_prepare(
        $koneksi,
        "SELECT id_anggota
         FROM anggota
         WHERE LOWER(TRIM(nama)) = LOWER(TRIM(?))
         LIMIT 2"
    );

    mysqli_stmt_bind_param(
        $cariAnggota,
        "s",
        $data['nama']
    );

    mysqli_stmt_execute($cariAnggota);

    $hasilAnggota = mysqli_stmt_get_result($cariAnggota);

    // Pastikan hanya ada satu anggota dengan nama tersebut
    if (mysqli_num_rows($hasilAnggota) === 1) {

        $anggota = mysqli_fetch_assoc($hasilAnggota);
        $idAnggota = (int) $anggota['id_anggota'];

        $hubungkan = mysqli_prepare(
            $koneksi,
            "UPDATE user SET id_anggota = ?
             WHERE id = ? AND id_anggota IS NULL"
        );

        mysqli_stmt_bind_param(
            $hubungkan,
            "ii",
            $idAnggota,
            $data['id']
        );

        mysqli_stmt_execute($hubungkan);

        $data['id_anggota'] = $idAnggota;

    } else {

        echo "<script>
            alert('Data anggota belum dapat dihubungkan. Silakan hubungi Admin.');
            window.location='login.php';
        </script>";
        exit();

    }
}

// Login berhasil
session_regenerate_id(true);

$_SESSION['id'] = $data['id'];
$_SESSION['id_anggota'] = $data['id_anggota'];
$_SESSION['nama'] = $data['nama'];
$_SESSION['username'] = $data['username'];
$_SESSION['role'] = $data['role'];

header("Location: dashboard.php");
exit();
?>
