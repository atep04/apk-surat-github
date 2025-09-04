<?php
session_start();

// redirect kalau belum login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit;
}

require_once 'koneksi.php';

// helper escape
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$success = '';
$tanggal = '';
$nomor_surat = '';
$perihal = '';
$file_name = null;

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// pesan sukses setelah redirect
if (isset($_GET['added']) && $_GET['added'] === '1') {
    $success = "Surat keluar berhasil ditambahkan.";
}

// proses form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // validasi CSRF
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = "Token keamanan tidak valid. Silakan muat ulang halaman.";
    }

    // ambil input
    $tanggal = trim($_POST['tanggal'] ?? '');
    $nomor_surat = trim($_POST['nomor_surat'] ?? '');
    $perihal = trim($_POST['perihal'] ?? '');

    // validasi
    if ($tanggal === '') {
        $errors[] = "Tanggal harus diisi.";
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$d || $d->format('Y-m-d') !== $tanggal) {
            $errors[] = "Format tanggal tidak valid.";
        }
    }

    if ($nomor_surat === '') {
        $errors[] = "Nomor Surat harus diisi.";
    } elseif (strlen($nomor_surat) > 100) {
        $errors[] = "Nomor Surat terlalu panjang (maks 100 karakter).";
    }

    if ($perihal === '') {
        $errors[] = "Perihal harus diisi.";
    }

    // cek file PDF
    if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['file']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['application/pdf'];
            $file_tmp = $_FILES['file']['tmp_name'];
            $file_type = mime_content_type($file_tmp);
            $file_size = $_FILES['file']['size'];

            if (!in_array($file_type, $allowed)) {
                $errors[] = "File harus berupa PDF.";
            } elseif ($file_size > 5 * 1024 * 1024) { // max 5MB
                $errors[] = "Ukuran file terlalu besar. Maksimal 5MB.";
            } else {
                $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
                $file_name = uniqid("surat_", true) . "." . $ext;
                $upload_path = __DIR__ . "/uploads/" . $file_name;
                if (!move_uploaded_file($file_tmp, $upload_path)) {
                    $errors[] = "Gagal mengupload file.";
                }
            }
        } else {
            $errors[] = "Terjadi kesalahan saat upload file.";
        }
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO surat_keluar (tanggal, nomor_surat, perihal, file) VALUES (?, ?, ?, ?)"
        );
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssss", $tanggal, $nomor_surat, $perihal, $file_name);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // regenerate
                header("Location: tambah_suratKeluar.php?added=1");
                exit;
            } else {
                $errors[] = "Gagal menyimpan: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Gagal menyiapkan query: " . mysqli_error($conn);
        }
    }
}

$data_keluar = mysqli_query($conn, "SELECT * FROM surat_keluar ORDER BY tanggal DESC LIMIT 5");
if (!$data_keluar) {
    $errors[] = "Gagal ambil ringkasan: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Surat Keluar</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
/* ===== Root Variables ===== */
:root {
    --bg: #f5f7fa;
    --card: #fff;
    --radius: 10px;
    --shadow: 0 12px 30px -10px rgba(0,0,0,0.08);
    --primary: #2563eb;
}

/* ===== Reset & Base ===== */
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--bg);
    font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
    color: #2f3744;
    min-height: 100vh;
}

/* ===== Header ===== */
header {
    background: #1f2d4a;
    padding: 14px 20px;
    color: #fff;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

header h1 {
    margin: 0;
    font-size: 1.3rem;
    flex: 1;
}

nav a {
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none;
    margin-right: 8px;
}

nav a.active {
    font-weight: 600;
    color: #fff;
}

/* ===== Main Layout ===== */
main {
    max-width: 1100px;
    margin: 20px auto;
    padding: 0 16px;
}

.grid {
    display: grid;
    gap: 16px;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
}

.card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
}

/* ===== Typography ===== */
h2 {
    margin-top: 0;
    font-size: 1.1rem;
}

label {
    display: block;
    font-size: 0.65rem;
    font-weight: 600;
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ===== Form ===== */
.form-row {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}

.form-group {
    flex: 1;
    min-width: 140px;
}

input[type="date"],
input[type="text"],
textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d9e6;
    border-radius: 6px;
    font-size: 0.9rem;
    resize: vertical;
}

textarea {
    min-height: 100px;
}

/* ===== Button ===== */
button {
    background: var(--primary);
    color: #fff;
    border: none;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9rem;
}

button:hover {
    filter: brightness(1.05);
}

/* ===== Alerts ===== */
.alert {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 12px;
    display: flex;
    gap: 12px;
    font-size: 0.9rem;
}

.alert-error {
    background: #ffe3e3;
    border: 1px solid #ffb3b3;
    color: #a33;
}

.alert-success {
    background: #e6f7e8;
    border: 1px solid #8ed1a6;
    color: #226b2f;
}

/* ===== Table ===== */
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
    margin-top: 6px;
}

th, td {
    padding: 10px 8px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

th {
    background: #f0f4fa;
    font-weight: 600;
}

.no-data {
    text-align: center;
    color: #666;
}

/* ===== Actions & Links ===== */
.actions a {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    background: #2563eb;
    color: #fff;
    font-size: 0.75rem;
}

.link-all {
    font-size: 0.75rem;
    text-decoration: none;
    background: #10b981;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
}

/* ===== Responsive ===== */
@media (max-width: 900px) {
    .form-row {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<header>
<h1>📤 Tambah Surat Keluar</h1>
<nav>
    <a href="dashboard.php">Dashboard</a> 
    <a href="surat_masuk.php">Surat Masuk</a> 
    <a href="surat_keluar.php" class="active">Surat Keluar</a> 
    <a href="logout.php">Logout</a>
</nav>
</header>

<main>
<?php if (!empty($errors)): ?>
    <div class="card">
        <div class="alert alert-error">
            <div>
                <strong>Kesalahan:</strong>
                <ul style="margin:6px 0 0 16px;padding:0;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="card">
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    </div>
<?php endif; ?>

<div class="grid">
    <!-- Form -->
    <div class="card">
        <h2>Tambah Surat Keluar</h2>
        <form method="post" action="tambah_suratKeluar.php" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required>
                </div>
                <div class="form-group">
                    <label for="nomor_surat">Nomor Surat</label>
                    <input type="text" id="nomor_surat" name="nomor_surat" value="<?= e($nomor_surat) ?>"
                            placeholder="Nomor Surat" required maxlength="100">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex:2;">
                    <label for="perihal">Perihal</label>
                    <textarea id="perihal" name="perihal" placeholder="Perihal surat keluar" required><?= e($perihal) ?></textarea>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="file">Lampiran (PDF, max 5MB)</label>
                    <input type="file" id="file" name="file" accept="application/pdf">
                </div>
            </div>

            <div>
                <button type="submit">Simpan Surat Keluar</button>
            </div>
        </form>
    </div>

    <!-- Ringkasan -->
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
            <h2 style="margin:0;">Ringkasan Surat Keluar Terakhir</h2>
            <a href="surat_keluar.php" class="link-all">Lihat Semua</a>
        </div>

        <table aria-label="Ringkasan 5 surat keluar terakhir">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nomor Surat</th>
                    <th>Perihal</th>
                    <th>File</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($data_keluar && mysqli_num_rows($data_keluar) > 0): ?>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data_keluar)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e(date('d-m-Y', strtotime($row['tanggal']))) ?></td>
                            <td><?= e($row['nomor_surat']) ?></td>
                            <td><?= e($row['perihal']) ?></td>
                            <td>
                                <?php if (!empty($row['file'])): ?>
                                    <a href="uploads/<?= e($row['file']) ?>" target="_blank">Lihat</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">Belum ada surat keluar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</main>

</body>
</html>
