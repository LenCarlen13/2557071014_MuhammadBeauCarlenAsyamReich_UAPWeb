<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$filter_jenis = isset($_GET['jenis']) ? trim($_GET['jenis']) : '';
$filter_instansi = isset($_GET['instansi']) ? trim($_GET['instansi']) : '';

$sql = "SELECT * FROM peserta_event WHERE 1=1";
$params = [];
$types = "";

if ($cari !== '') {
    $sql .= " AND (nama_peserta LIKE ? OR kode_tiket LIKE ? OR instansi LIKE ?)";
    $keyword = "%" . $cari . "%";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
    $types .= "sss";
}

if ($filter_jenis !== '') {
    $sql .= " AND jenis_peserta = ?";
    $params[] = $filter_jenis;
    $types .= "s";
}

if ($filter_instansi !== '') {
    $sql .= " AND instansi = ?";
    $params[] = $filter_instansi;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-event.png" alt="Logo SIM-EVENT" width="45" height="45">
            <h1>SIM-EVENT</h1>
        </div>
        <nav>
            <ul class="nav-list">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="index.php" class="active">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank">Portal Unila</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <div class="section-header">
                <h2>Daftar Peserta Terdaftar</h2>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Peserta Baru</a>
            </div>

            <form action="index.php" method="GET" class="filter-bar">
                <input type="search" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari nama atau kode tiket...">
                
                <select name="jenis">
                    <option value="">-- Semua Jenis Peserta --</option>
                    <option value="Mahasiswa" <?= ($filter_jenis === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                    <option value="Umum" <?= ($filter_jenis === 'Umum') ? 'selected' : ''; ?>>Umum</option>
                </select>

                <select name="instansi">
                    <option value="">-- Semua Instansi --</option>
                    <?php foreach ($daftar_instansi as $inst): ?>
                        <option value="<?= htmlspecialchars($inst); ?>" <?= ($filter_instansi === $inst) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($inst); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-secondary">Cari / Filter</button>
                <a href="index.php" class="btn btn-outline">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Tiket</th>
                            <th>Nama Peserta</th>
                            <th>Instansi</th>
                            <th>Jumlah</th>
                            <th>Jenis</th>
                            <th>Fasilitas Tambahan</th>
                            <th>Jadwal Sesi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= nomorUrut(); ?></td>
                                    <td><strong><?= htmlspecialchars($row['kode_tiket']); ?></strong></td>
                                    <td><?= htmlspecialchars($row['nama_peserta']); ?></td>
                                    <td><?= htmlspecialchars($row['instansi']); ?></td>
                                    <td><?= htmlspecialchars($row['jumlah_tiket']); ?></td>
                                    <td><?= htmlspecialchars($row['jenis_peserta']); ?></td>
                                    <td><?= htmlspecialchars($row['fasilitas']); ?></td>
                                    <td><?= htmlspecialchars($row['tanggal_daftar']) . " (" . substr($row['jam_sesi'], 0, 5) . ")"; ?></td>
                                    <td class="aksi-cell">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return konfirmasiHapus('<?= htmlspecialchars($row['nama_peserta']); ?>')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" style="text-align: center;">Data peserta tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer Universitas Lampung</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
