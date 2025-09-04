<?php
session_start();
require_once 'koneksi.php';

function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: surat_masuk.php");
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    die("ID tidak valid.");
}

// CSRF check
if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    die("Token tidak valid.");
}

$stmt = mysqli_prepare($conn, "DELETE FROM surat_masuk WHERE id = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Redirect dengan flag
header("Location: surat_masuk.php?deleted=1");
exit;
