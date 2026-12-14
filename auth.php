<?php
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";
$tipe_pesan = "";

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($nama) || empty($email) || empty($password)) {
        $pesan = "Semua kolom registrasi wajib diisi!";
        $tipe_pesan = "error";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
        $tipe_pesan = "error";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);

        if (mysqli_stmt_execute($stmt)) {
            $pesan = "Registrasi berhasil! Silakan login menggunakan akun Anda.";
            $tipe_pesan = "sukses";
        } else {
            $pesan = "Registrasi gagal! Nama panitia mungkin sudah terdaftar.";
            $tipe_pesan = "error";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['login'])) {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {
        $pesan = "Nama dan password wajib diisi!";
        $tipe_pesan = "error";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nama, email, password FROM users WHERE nama = ?");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_nama'] = $row['nama'];
                $_SESSION['user_email'] = $row['email'];
                header("Location: dashboard.php");
                exit;
            } else {
                $pesan = "Password yang Anda masukkan salah!";
                $tipe_pesan = "error";
            }
        } else {
            $pesan = "Akun panitia tidak ditemukan!";
            $tipe_pesan = "error";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi Panitia - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header id="main-header">
        <div class="header-brand">
            <img src="assets/logo-event.png" alt="Logo SIM-EVENT" width="45" height="45">
            <h1><?= NAMA_EVENT; ?></h1>
        </div>
    </header>

    <main class="container auth-wrapper">
        <?php if ($pesan): ?>
            <div class="alert <?= $tipe_pesan; ?>"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>

        <section class="auth-grid">
            <article class="card">
                <form action="auth.php" method="POST">
                    <fieldset>
                        <legend>Login Panitia</legend>
                        <div class="form-group">
                            <label for="login_nama">Nama Panitia</label>
                            <input type="text" id="login_nama" name="nama" placeholder="Masukkan nama terdaftar" required>
                        </div>
                        <div class="form-group">
                            <label for="login_pass">Password</label>
                            <input type="password" id="login_pass" name="password" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary">Masuk ke Sistem</button>
                    </fieldset>
                </form>
            </article>

            <article class="card">
                <form action="auth.php" method="POST">
                    <fieldset>
                        <legend>Registrasi Panitia Baru</legend>
                        <div class="form-group">
                            <label for="reg_nama">Nama Panitia (Username)</label>
                            <input type="text" id="reg_nama" name="nama" placeholder="Masukkan nama panitia" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_email">Email Panitia</label>
                            <input type="email" id="reg_email" name="email" placeholder="panitia@unila.ac.id" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_pass">Password (Min. 6 Karakter)</label>
                            <input type="password" id="reg_pass" name="password" minlength="6" placeholder="Buat password" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-secondary">Daftar Akun</button>
                    </fieldset>
                </form>
            </article>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 HMJ Ilmu Komputer Universitas Lampung | <a href="https://www.unila.ac.id" target="_blank">Website Resmi Unila</a></p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
