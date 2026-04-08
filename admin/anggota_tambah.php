<?php
// admin/anggota_tambah.php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];
    $nomor_telepon = mysqli_real_escape_string($koneksi, trim($_POST['nomor_telepon']));
    $alamat = mysqli_real_escape_string($koneksi, trim($_POST['alamat']));
    $tgl_daftar = date('Y-m-d');

    // Cek duplikasi email atau username
    $cek_query = mysqli_query($koneksi, "SELECT id_anggota FROM anggota WHERE email = '$email' OR username = '$username'");
    if (mysqli_num_rows($cek_query) > 0) {
        $error = 'Email atau Username sudah terdaftar untuk pengguna lain.';
    } else {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO anggota (nama, email, username, password, nomor_telepon, alamat, tanggal_registrasi) 
                VALUES ('$nama', '$email', '$username', '$password_hashed', '$nomor_telepon', '$alamat', '$tgl_daftar')";

        if (mysqli_query($koneksi, $sql)) {
            header("Location: anggota_data.php?pesan=tambah_sukses");
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    }
}

include '../components/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <a href="anggota_data.php" class="btn me-3"><i class="fa fa-arrow-left"></i> Kembali</a>
    <h3 class="fw-bold px-3 py-1 bg-primary rounded-pill mb-0 shadow-sm" style="font-size:16px;">
        Tambah Anggota Baru
    </h3>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger bg-danger text-white border-0"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card bg-transparent border-0">
    <div class="card-body">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required
                        value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" class="form-control"
                        value="<?php echo isset($_POST['nomor_telepon']) ? htmlspecialchars($_POST['nomor_telepon']) : ''; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control"
                        rows="2"><?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?></textarea>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary px-5 fw-bold btn-lg">
                        <i class="fa fa-save me-2"></i> Tambah Anggota
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../components/footer.php'; ?>