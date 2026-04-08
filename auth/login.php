<?php
// auth/login.php
require_once '../config/database.php';

// Jika sudah login, lempar ke dashboard sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../user/dashboard.php");
    }
    exit;
}

$error = '';

// Jika tombol Sign In ditekan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email_or_username = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $password = $_POST['password'];

    // Pertama, cek ke tabel petugas (admin)
    $sql_admin = "SELECT * FROM petugas WHERE email_petugas = '$email_or_username' OR username_petugas = '$email_or_username'";
    $result_admin = mysqli_query($koneksi, $sql_admin);

    if (mysqli_num_rows($result_admin) > 0) {
        $row = mysqli_fetch_assoc($result_admin);
        // Verifikasi password admin
        if (password_verify($password, $row['password_petugas'])) {
            $_SESSION['user_id'] = $row['id_petugas'];
            $_SESSION['nama'] = $row['nama_petugas'];
            $_SESSION['role'] = 'admin';
            header("Location: ../admin/dashboard.php");
            exit;
        } else {
            $error = 'Password salah';
        }
    } else {
        // Jika tidak ketemu di petugas, cek ke tabel anggota (siswa)
        $sql_user = "SELECT * FROM anggota WHERE email = '$email_or_username' OR username = '$email_or_username'";
        $result_user = mysqli_query($koneksi, $sql_user);

        if (mysqli_num_rows($result_user) > 0) {
            $row = mysqli_fetch_assoc($result_user);
            // Verifikasi password anggota
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id_anggota'];
                $_SESSION['nama'] = $row['nama'];
                $_SESSION['role'] = 'user';
                header("Location: ../user/dashboard.php");
                exit;
            } else {
                $error = 'Password salah';
            }
        } else {
            $error = 'Email/Username tidak terdaftar di sistem';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Syuhada Lib</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="auth-page">

    <div class="auth-card">
        <div class="auth-logo">
            <img src="../assets/img/smpit.png" alt="Logo SMPIT">
        </div>
        <h2 class="auth-title serif">Masuk ke Syuhada Lib</h2>
        <p class="auth-subtitle">Masukkan email dan password Anda</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="text-start">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" name="email" class="form-control" placeholder="email@contoh.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>

            <div class="d-flex gap-2 mb-4">
                <button type="submit" name="login" class="btn btn-primary flex-grow-1">Masuk sebagai User</button>
                <button type="submit" name="login" class="btn btn-outline-primary flex-grow-1">Masuk sebagai Admin</button>
            </div>

            <div class="text-center small text-muted">
                Belum punya akun? <a href="register.php" class="text-decoration-none text-brown fw-bold">Daftar</a>
            </div>
        </form>
    </div>

</body>

</html>