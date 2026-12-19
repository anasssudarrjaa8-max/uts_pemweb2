
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "rasimanasudarja_254242010";

$koneksi = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$koneksi) {
    error_log("Koneksi database gagal: " . mysqli_connect_error());
    die("Koneksi database gagal. Silakan periksa konfigurasi.");
}

// Mengatur karakter database
if (!mysqli_set_charset($koneksi, "utf8mb4")) {
    error_log("Gagal mengatur charset: " . mysqli_error($koneksi));
    die("Pengaturan database gagal.");
}

?>
