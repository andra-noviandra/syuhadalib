<?php
// user/dashboard.php
require_once '../config/database.php';

// Proteksi Halaman: Hanya boleh diakses oleh User (Siswa/Anggota)
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    die("Akses ditolak! Anda tidak memiliki izin untuk halaman ini.");
}

$id_user = $_SESSION['user_id'];

// Hitung statistik khusus untuk user ini
$query_buku_dipinjam = mysqli_query($koneksi, "SELECT COUNT(id_peminjaman) as total FROM peminjaman WHERE id_anggota=$id_user AND status='Dipinjam'");
$buku_dipinjam = mysqli_fetch_assoc($query_buku_dipinjam)['total'];

$query_total_riwayat = mysqli_query($koneksi, "SELECT COUNT(id_peminjaman) as total FROM peminjaman WHERE id_anggota=$id_user");
$total_riwayat = mysqli_fetch_assoc($query_total_riwayat)['total'];

include '../components/header.php';
?>

<h2 class="section-title serif">Dashboard User</h2>

<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card-custom stat-card">
            <div class="stat-info">
                <div class="stat-label">Buku Sedang Dipinjam</div>
                <div class="stat-value"><?php echo $buku_dipinjam; ?></div>
            </div>
            <div class="stat-icon blue">
                <i class="fa fa-book-reader"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-custom stat-card">
            <div class="stat-info">
                <div class="stat-label">Total Histori Pinjam</div>
                <div class="stat-value"><?php echo $total_riwayat; ?></div>
            </div>
            <div class="stat-icon orange">
                <i class="fa fa-history"></i>
            </div>
        </div>
    </div>
</div>

<div class="card-custom p-5 text-center">
    <h3 class="serif mb-3">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h3>
    <p class="text-muted mb-4">Temukan berbagai koleksi buku menarik di perpustakaan kami.</p>
    <a href="daftar_buku.php" class="btn btn-primary px-4">Jelajahi Katalog Buku</a>
</div>

<?php
// Include footer penutup
include '../components/footer.php';
?>