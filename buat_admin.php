
<?php
require_once "config.php";

$username = "admin";
$password = "admin123";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun admin berhasil dibuat.";
    echo "<br>Username: admin";
    echo "<br>Password: admin123";
} else {
    echo "Gagal membuat akun. Username mungkin sudah digunakan.";
}

mysqli_stmt_close($stmt);
?>
