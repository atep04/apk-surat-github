<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$hari_ini = date('Y-m-d');

$jumlah_surat_masuk_hari_ini = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_masuk WHERE tanggal = '$hari_ini'"));
$jumlah_surat_keluar_hari_ini = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_keluar WHERE tanggal = '$hari_ini'"));

$jumlah_surat_masuk_bulan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_masuk WHERE MONTH(tanggal) = MONTH(CURDATE())"));
$jumlah_surat_keluar_bulan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM surat_keluar WHERE MONTH(tanggal) = MONTH(CURDATE())"));

$data_masuk = mysqli_query($conn, "SELECT * FROM surat_masuk ORDER BY tanggal DESC LIMIT 5");
$data_keluar = mysqli_query($conn, "SELECT * FROM surat_keluar ORDER BY tanggal DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Surat</title>
    <!-- Link ke CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>📨 Dashboard Surat</h1>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="surat_masuk.php">Surat Masuk</a></li>
            <li><a href="surat_keluar.php">Surat Keluar</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="cards">
        <div class="card blue">
            <h2>📥 Surat Masuk Hari Ini</h2>
            <p><?= $jumlah_surat_masuk_hari_ini ?></p>
        </div>
        <div class="card green">
            <h2>📤 Surat Keluar Hari Ini</h2>
            <p><?= $jumlah_surat_keluar_hari_ini ?></p>
        </div>
        <div class="card purple">
            <h2>📥📦 Surat Masuk Bulan Ini</h2>
            <p><?= $jumlah_surat_masuk_bulan ?></p>
        </div>
        <div class="card orange">
            <h2>📤📦 Surat Keluar Bulan Ini</h2>
            <p><?= $jumlah_surat_keluar_bulan ?></p>
        </div>
    </section>
</main>
</body>
</html>
