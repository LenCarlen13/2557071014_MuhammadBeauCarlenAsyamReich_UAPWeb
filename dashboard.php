<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

$q_peserta = mysqli_query($conn, "SELECT COUNT(*) AS jml_pendaftar, SUM(jumlah_tiket) AS total_tiket FROM peserta_event");
$stat = mysqli_fetch_assoc($q_peserta);

$q_mhs = mysqli_query($conn, "SELECT COUNT(*) AS jml_mhs FROM peserta_event WHERE jenis_peserta = 'Mahasiswa'");
$stat_mhs = mysqli_fetch_assoc($q_mhs);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-event.png" alt="Banner SIM-EVENT" width="48" height="48">
            <div>
                <h1>SIM-EVENT</h1>
                <small><?= getHeaderInfo(); ?></small>
            </div>
        </div>
        <nav>
            <ul class="nav-list">
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="index.php">Data Peserta</a></li>
                <li><a href="tambah.php">Tambah Peserta</a></li>
                <li><a href="#aturan-acara">Aturan Acara</a></li>
                <li><a href="https://www.unila.ac.id" target="_blank">Portal Unila</a></li>
                <li><a href="logout.php" class="btn-logout">Logout (<?= htmlspecialchars($_SESSION['user_nama']); ?>)</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="stats-grid">
            <article class="card stat-card">
                <span class="badge-status">Aktif</span>
                <h3>Total Pendaftar</h3>
                <p class="stat-number"><?= $stat['jml_pendaftar'] ?? 0; ?> Orang</p>
            </article>
            <article class="card stat-card">
                <span class="badge-status">Terkonfirmasi</span>
                <h3>Total Tiket Terjual</h3>
                <p class="stat-number"><?= $stat['total_tiket'] ?? 0; ?> Tiket</p>
            </article>
            <article class="card stat-card">
                <span class="badge-status">Kategori</span>
                <h3>Peserta Mahasiswa</h3>
                <p class="stat-number"><?= $stat_mhs['jml_mhs'] ?? 0; ?> Orang</p>
            </article>
        </section>

        <section class="card">
            <h2>Rundown Kegiatan Tech Seminar &amp; Workshop</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th colspan="2">Sesi Pagi &amp; Sesi Siang</th>
                        <th>Lokasi</th>
                        <th>Panitia</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hari ke-1</td>
                        <td>Seminar Nasional AI</td>
                        <td>Workshop Web Modern</td>
                        <td>Aula Gedung G</td>
                        <td rowspan="2">HMJ Ilmu Komputer</td>
                    </tr>
                    <tr>
                        <td>Hari ke-2</td>
                        <td>Workshop Keamanan Siber</td>
                        <td>Kompetisi UI/UX</td>
                        <td>Lab Komputer 1 &amp; 2</td>
                    </tr>
                    <tr>
                        <td colspan="5" class="table-note">
                            <strong>Catatan:</strong> Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section id="aturan-acara" class="info-wrapper">
            <article class="card float-box">
                <h3>Alur Registrasi Ulang Peserta</h3>
                <ol class="styled-list">
                    <li>Peserta menunjukkan kode tiket (contoh: EVT-VIP-01) di meja panitia.</li>
                    <li>Panitia memverifikasi status pembayaran dan instansi peserta.</li>
                    <li>Peserta mengambil paket fasilitas (Modul &amp; ID Card).</li>
                    <li>Peserta memasuki ruangan sesuai jadwal sesi masing-masing.</li>
                </ol>
            </article>

            <aside class="card aside-box">
                <h3>Daftar Sesi Workshop</h3>
                <ul class="styled-list">
                    <?php foreach ($daftar_sesi as $sesi): ?>
                        <li><?= htmlspecialchars($sesi); ?></li>
                    <?php endforeach; ?>
                </ul>
            </aside>
            <div class="clear-fix"></div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Manajemen Event (SIM-EVENT) - HMJ Ilmu Komputer Unila</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
