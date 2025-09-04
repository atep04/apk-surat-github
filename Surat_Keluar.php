<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit;
}

// buat CSRF token sekali per sesi
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'koneksi.php';

// helper escape
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ambil keyword pencarian
$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : "";

// query data
if ($keyword !== "") {
    $stmt = $conn->prepare("SELECT * FROM surat_keluar 
                            WHERE nomor_surat LIKE ? OR perihal LIKE ? 
                            ORDER BY tanggal DESC LIMIT 50");
    $param = "%$keyword%";
    $stmt->bind_param("ss", $param, $param);
    $stmt->execute();
    $data_keluar = $stmt->get_result();
} else {
    $data_keluar = mysqli_query($conn, "SELECT * FROM surat_keluar ORDER BY tanggal DESC LIMIT 5");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keluar</title>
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
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    header h1 { margin: 0; font-size: 1.3rem; flex: 1; }
    nav ul {
        list-style: none;
        padding: 0;
        display: flex;
        gap: 10px;
        margin: 0;
    }
    nav a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
    }
    section {
        max-width: 1100px;
        margin: 20px auto;
        padding: 0 16px;
    }
    a.button {
        display: inline-block;
        padding: 8px 14px;
        background: #2563eb;
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
        font-size: 0.9rem;
    }
    th, td {
        padding: 10px;
        border-bottom: 1px solid #7889a0ff;
        text-align: left;
    }

    /* Border kiri hanya kolom pertama */
table th:first-child,
table td:first-child {
    border-left: 2px solid #ccc;
}

/* Border kanan hanya kolom terakhir */
table th:last-child,
table td:last-child {
    border-right: 2px solid #ccc;
}

    th { background: #aab2bdff; }
    /* form pencarian */
    form.cari {
        display: flex;
        gap: 6px;
    }
    form.cari input[type="text"] {
        padding: 8px 10px;
        border: 1px solid #d1d9e6;
        border-radius: 6px;
        font-size: 0.9rem;
    }
    form.cari button {
        padding: 8px 14px;
        border: none;
        border-radius: 6px;
        background: #2563eb;
        color: #fff;
        font-weight: 600;
        cursor: pointer;
    }
</style>
</head>
<body>

<header>
    <h1>📤 Surat Keluar</h1>
    <nav>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="surat_masuk.php">Surat Masuk</a></li>
            <li><a href="surat_keluar.php" style="font-weight:600; color:#fff;">Surat Keluar</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section>
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <a href="tambah_suratKeluar.php" class="button">Tambah Surat</a>

        <!-- form pencarian -->
        <form method="get" class="cari">
            <input type="text" name="cari" placeholder="Cari surat..." value="<?= e($keyword) ?>">
            <button type="submit">Cari</button>
        </form>
    </div>

    <h2>📤 Ringkasan Surat Keluar</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nomor Surat</th>
                <th>Perihal</th>
                <th>File</th>
                <th>Aksi</th>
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
                                <a href="uploads/<?= e($row['file']) ?>" target="_blank">📄 Lihat</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="actions">
                            <a href="edit_surat_keluar.php?id=<?= urlencode($row['id']) ?>" title="Edit">✏️</a>
                            <form method="post" action="delete_surat_keluar.php" style="display:inline;" 
                                  onsubmit="return confirm('Yakin ingin menghapus surat ini?');">
                                <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;" aria-label="Hapus">🗑️</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="no-data">Belum ada surat keluar.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

</body>
</html>
