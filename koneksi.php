<?php
$host = "localhost";
$user = "root";
$password = "00000000";
$database = "db_surat";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
?>
