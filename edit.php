<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt_get = mysqli_prepare($conn, "SELECT * FROM peserta_event WHERE id = ?");
mysqli_stmt_bind_param($stmt_get, "i", $id);
mysqli_stmt_execute($stmt_get);
$res = mysqli_stmt_get_result($stmt_get);
$data = mysqli_fetch_assoc($res);

if (!$data) {
    header("Location: index.php");
    exit;
}

$fasilitas_lama = explode(", ", $data['fasilitas']);

if (isset($_POST['update'])) {
    $kode_tiket = trim($_POST['kode_tiket']);
    $nama_peserta = trim($_POST['nama_peserta']);
    $instansi = $_POST['instansi'];
    $jumlah_tiket = (int)$_POST['jumlah_tiket'];
    $jenis_peserta = $_POST['jenis_peserta'];
    $fasilitas_arr = isset($_POST['fasilitas']) ? $_POST['fasilitas'] : ['Tidak Ada'];
    $fasilitas = implode(", ", $fasilitas_arr);
    $tanggal_daftar = $_POST['tanggal_daftar'];
    $jam_sesi = $_POST['jam_sesi'];

    $stmt_upd = mysqli_prepare($conn, "UPDATE peserta_event SET kode_tiket=?, nama_peserta=?, instansi=?, jumlah_tiket=?, jenis_peserta=?, fasilitas=?, tanggal_daftar=?, jam_sesi=? WHERE id=?");
    mysqli_stmt_bind_param($stmt_upd, "sssissssi", $kode_tiket, $nama_peserta, $instansi, $jumlah_tiket, $jenis_peserta, $fasilitas, $tanggal_daftar, $jam_sesi, $id);

    if (mysqli_stmt_execute($stmt_upd)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal memperbarui data!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - SIM-EVENT</title>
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
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <h2>Edit Data Peserta</h2>
            <?php if (isset($error)): ?>
                <div class="alert error"><?= $error; ?></div>
            <?php endif; ?>

            <form action="edit.php?id=<?= $id; ?>" method="POST" class="form-layout">
                <fieldset>
                    <legend>Perbarui Data Peserta Event</legend>

                    <input type="hidden" name="panitia_editor" value="<?= htmlspecialchars($_SESSION['user_nama']); ?>">

                    <div class="form-group">
                        <label for="kode_tiket">Kode Tiket</label>
                        <input type="text" id="kode_tiket" name="kode_tiket" list="saran_tiket" value="<?= htmlspecialchars($data['kode_tiket']); ?>" required>
                        <datalist id="saran_tiket">
                            <option value="EVT-VIP-01">
                            <option value="EVT-REG-02">
                            <option value="EVT-MHS-03">
                            <option value="EVT-WKS-04">
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label for="nama_peserta">Nama Lengkap Peserta</label>
                        <input type="text" id="nama_peserta" name="nama_peserta" value="<?= htmlspecialchars($data['nama_peserta']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="instansi">Instansi / Asal Kampus</label>
                        <select id="instansi" name="instansi" required>
                            <?php foreach ($daftar_instansi as $inst): ?>
                                <option value="<?= htmlspecialchars($inst); ?>" <?= ($data['instansi'] === $inst) ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($inst); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_tiket">Jumlah Tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="10" value="<?= htmlspecialchars($data['jumlah_tiket']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Peserta</label>
                        <div class="inline-options">
                            <label><input type="radio" name="jenis_peserta" value="Mahasiswa" <?= ($data['jenis_peserta'] === 'Mahasiswa') ? 'checked' : ''; ?>> Mahasiswa</label>
                            <label><input type="radio" name="jenis_peserta" value="Umum" <?= ($data['jenis_peserta'] === 'Umum') ? 'checked' : ''; ?>> Umum</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Fasilitas Tambahan</label>
                        <div class="inline-options">
                            <label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak" <?= in_array('Sertifikat Cetak', $fasilitas_lama) ? 'checked' : ''; ?>> Sertifikat Cetak</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Modul Workshop" <?= in_array('Modul Workshop', $fasilitas_lama) ? 'checked' : ''; ?>> Modul Workshop</label>
                            <label><input type="checkbox" name="fasilitas[]" value="Makan Siang" <?= in_array('Makan Siang', $fasilitas_lama) ? 'checked' : ''; ?>> Makan Siang</label>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="tanggal_daftar">Tanggal Daftar</label>
                            <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?= htmlspecialchars($data['tanggal_daftar']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="jam_sesi">Jam Sesi</label>
                            <input type="time" id="jam_sesi" name="jam_sesi" value="<?= htmlspecialchars($data['jam_sesi']); ?>" required>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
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
