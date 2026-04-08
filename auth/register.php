<?php
// auth/register.php
require_once '../config/database.php';

// Mencegah login double
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$error = '';
$success = '';

// Proses ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    // Jadikan email prefix sebagai username default jika tidak disuruh input
    $username_parts = explode('@', $email);
    $username = $username_parts[0] . rand(100, 999); 
    $password = $_POST['password'];
    $tgl_daftar = date('Y-m-d');

    // Hash Password untuk keamanan (Wajib)
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah email sudah ada di database tabel anggota
    $cek_query = "SELECT id_anggota FROM anggota WHERE email = '$email'";
    $cek_result = mysqli_query($koneksi, $cek_query);

    if (mysqli_num_rows($cek_result) > 0) {
        $error = 'Email sudah terdaftar. Silakan gunakan email lain.';
    } else {
        // Query tambah user ke tabel anggota (nomor_telepon & alamat dibiarkan null sementara)
        $sql = "INSERT INTO anggota (nama, email, username, password, tanggal_registrasi) 
                VALUES ('$nama', '$email', '$username', '$password_hashed', '$tgl_daftar')";
        
        if (mysqli_query($koneksi, $sql)) {
            $success = 'Pendaftaran berhasil! Silakan Sign In.';
        } else {
            $error = 'Terjadi kesalahan sistem: ' . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Syuhada Lib</title>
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
        <h2 class="auth-title serif">Daftar Akun Baru</h2>
        <p class="auth-subtitle">Buat akun untuk mulai meminjam buku</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success py-2 small"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="text-start">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="********" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="********" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary w-100 mb-4">Daftar</button>

            <div class="text-center small text-muted">
                Sudah punya akun? <a href="login.php" class="text-decoration-none text-brown fw-bold">Masuk</a>
            </div>
        </form>
    </div>

</body>

</html>
