<?php
session_start();
require_once 'koneksi.php';

function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit;
}

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID tidak valid.");
}

// Ambil data awal
$tanggal = $nomor_surat = $perihal = $file = '';
$stmt = mysqli_prepare($conn, "SELECT tanggal, nomor_surat, perihal, file FROM surat_keluar WHERE id = ?");
if (!$stmt) {
    die("Query gagal: " . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $tanggal, $nomor_surat, $perihal, $file);
if (!mysqli_stmt_fetch($stmt)) {
    die("Surat tidak ditemukan.");
}
mysqli_stmt_close($stmt);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = "Token tidak valid.";
    }

    // Ambil input terbaru
    $tanggal = trim($_POST['tanggal'] ?? '');
    $nomor_surat = trim($_POST['nomor_surat'] ?? '');
    $perihal = trim($_POST['perihal'] ?? '');

    // Validasi
    if ($tanggal === '') {
        $errors[] = "Tanggal harus diisi.";
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$d || $d->format('Y-m-d') !== $tanggal) {
            $errors[] = "Format tanggal tidak valid.";
        }
    }

    if ($nomor_surat === '') {
        $errors[] = "Nomor surat harus diisi.";
    } elseif (strlen($nomor_surat) > 100) {
        $errors[] = "Nomor surat terlalu panjang (maks 100 karakter).";
    }

    if ($perihal === '') {
        $errors[] = "Perihal harus diisi.";
    }

    // Upload file PDF jika ada
    if (!empty($_FILES['file']['name'])) {
        $allowed = ['application/pdf'];
        if (!in_array($_FILES['file']['type'], $allowed)) {
            $errors[] = "File harus berupa PDF.";
        } else {
            $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $newName = "surat_" . time() . "." . $ext;
            $uploadPath = "uploads/" . $newName;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
                $file = $newName;
            } else {
                $errors[] = "Gagal upload file.";
            }
        }
    }

    if (empty($errors)) {
        $u = mysqli_prepare($conn, "UPDATE surat_keluar 
            SET tanggal = ?, nomor_surat = ?, perihal = ?, file = ? 
            WHERE id = ?");
        if (!$u) {
            $errors[] = "Query update gagal: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($u, "ssssi", $tanggal, $nomor_surat, $perihal, $file, $id);
            if (mysqli_stmt_execute($u)) {
                header("Location: edit_surat_keluar.php?id=" . $id); // balik ke halaman ini
                exit;
            } else {
                $errors[] = "Gagal update: " . mysqli_stmt_error($u);
            }
            mysqli_stmt_close($u);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat Keluar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <style>
body {
    margin: 0;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f5f7fa;
    color: #2f3744;
}

header {
    background: #1f2d4a;
    padding: 14px 20px;
    color: #fff;
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

header h1 {
    margin: 0;
    font-size: 1.3rem;
    flex: 1;
}

nav a {
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none;
}

main {
    max-width: 720px;
    margin: 24px auto;
    padding: 0 16px;
}

.card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 12px 30px -10px rgba(0, 0, 0, 0.08);
}

h2 {
    margin-top: 0;
}

label {
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

input[type="date"],
input[type="text"],
input[type="file"],
textarea {
    width: 95%;
    padding: 10px 12px;
    border: 1px solid #d1d9e6;
    border-radius: 6px;
    font-size: 0.9rem;
    margin-bottom: 14px;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

button {
    background: #2563eb;
    color: #fff;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}

.alert-error {
    background: #ffe3e3;
    border: 1px solid #ffb3b3;
    color: #a33;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 14px;
}
    </style>
</head>
<body>

<header>
    <h1>Edit Surat Keluar</h1>
    <a href="surat_keluar.php" style="color:#fff;">← Kembali</a>
</header>

<main>
    <div class="card">
        <h2>Form Edit Surat Keluar</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="edit_surat_keluar.php?id=<?= urlencode($id) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required>

            <label for="nomor_surat">Nomor Surat</label>
            <input type="text" id="nomor_surat" name="nomor_surat" value="<?= e($nomor_surat) ?>" required maxlength="100">

            <label for="perihal">Perihal</label>
            <textarea id="perihal" name="perihal" required><?= e($perihal) ?></textarea>

            <label for="file">File PDF (opsional)</label>
            <input type="file" id="file" name="file" accept="application/pdf">

            <?php if ($file): ?>
                <?php $cacheBuster = time(); ?>
                <p>File saat ini: <a href="uploads/<?= e($file) ?>?v=<?= $cacheBuster ?>" target="_blank">Lihat PDF</a></p>
                <embed src="uploads/<?= e($file) ?>?v=<?= $cacheBuster ?>" type="application/pdf" width="100%" height="400px">
            <?php endif; ?>

            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>
</main>

</body>
</html>
