
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$password = "";
$database = "hris_db";

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);

if (!$conn) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Koneksi database gagal. Periksa konfigurasi.");
}

mysqli_set_charset($conn, "utf8mb4");

?>
