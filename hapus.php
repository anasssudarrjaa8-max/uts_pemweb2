
<?php
require_once "config.php";
require_once "security.php";
require_once "auth_check.php";

// Penghapusan hanya boleh menggunakan POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Memeriksa CSRF Token
validasi_csrf();

// Validasi ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    die("ID mahasiswa tidak valid!");
}

// Menghapus data menggunakan Prepared Statement
$sql = "DELETE FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    error_log(mysqli_error($koneksi));
    die("Terjadi kesalahan database.");
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    // Memperbarui token setelah berhasil
    unset($_SESSION['csrf_token']);

    header("Location: index.php");
    exit;

} else {

    error_log(mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);

    die("Gagal menghapus data mahasiswa.");
}
?>
