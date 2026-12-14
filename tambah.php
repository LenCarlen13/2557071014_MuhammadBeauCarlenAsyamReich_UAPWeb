<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $kode_tiket = trim($_POST['kode_tiket']);
    $nama_peserta = trim($_POST['nama_peserta']);
    $instansi = $_POST['instansi'];
    $jumlah_tiket = (int)$_POST['jumlah_tiket'];
    $jenis_peserta = $_POST['jenis_peserta'];
    $fasilitas_arr = isset($_POST['fasilitas']) ? $_POST['fasilitas'] : ['Tidak Ada'];
    $fasilitas = implode(", ", $fasilitas_arr);
    $tanggal_daftar = $_POST['tanggal_daftar'];
    $jam_sesi = $_POST['jam_sesi'];

    $stmt = mysqli_prepare($conn, "INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssissss", $kode_tiket, $nama_peserta, $instansi, $jumlah_tiket, $jenis_peserta, $fasilitas, $tanggal_daftar, $jam_sesi);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - SIM-EVENT</title>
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
                <li><a href="index.php">Data Peserta</a></li>
                <li><a href="tambah.php" class="active">Tambah Peserta</a></li>
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h2>Pendaftaran Peserta Baru</h2>
            <?php if (isset($error)): ?>
                <div class="alert error"><?= $error; ?></div>
            <?php endif; ?>

            <form action="tambah.php" method="POST" class="form-layout">
                <fieldset>
                    <legend>Formulir Data Peserta Event</legend>

                    <input type="hidden" name="panitia_pencatat" value="<?= htmlspecialchars($_SESSION['user_nama']); ?>">

                    <div class="form-group">
                        <label for="kode_tiket">Kode Tiket</label>
                        <input type="text" id="kode_tiket" name="kode_tiket" list="saran_tiket" placeholder="Pilih atau ketik kode tiket" required>
                        <datalist id="saran_tiket">
                            <option value="EVT-VIP-01">
                            <option value="EVT-REG-02">
                            <option value="EVT-MHS-03">
                            <option value="EVT-WKS-04">
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label for="nama_peserta">Nama Lengkap Peserta</label>
                        <input type="text" id="nama_peserta" name="nama_peserta" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="form-group">
                        <label for="instansi">Instansi / Asal Kampus</label>
                        <select id="instansi" name="instansi" required>
                            <option value="">-- Pilih Instansi --</option>
                            <?php foreach ($daftar_instansi as $inst): ?>
                                <option value="<?= htmlspecialchars($inst); ?>"><?= htmlspecialchars($inst); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_tiket">Jumlah Tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="10" value="1" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Peserta</label>
                        <div class="inline-options">
                            <label><input type="radio" name="jenis_peserta" value="Mahasiswa" checked required> Mahasiswa</label>
                            <label><input type="radio" name="jenis_peserta" value="Umum" required> Umum</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fasilitas Tambahan (Minimal 3 Pilihan)</label>
                        <div class="inline-options">
                            <label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak"> Sertifikat Cetak</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Modul Workshop"> Modul Workshop</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Makan Siang"> Makan Siang</label>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_daftar">Tanggal Daftar</label>
                            <input type="date" id="tanggal_daftar" name="tanggal_daftar" required>
                        </div>

                        <div class="form-group">
                            <label for="jam_sesi">Jam Sesi</label>
                            <input type="time" id="jam_sesi" name="jam_sesi" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan Peserta</button>
                        <a href="index.php" class="btn btn-outline">Batal</a>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 SIM-EVENT HMJ Ilmu Komputer Universitas Lampung</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
