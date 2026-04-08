<?php
// admin/dashboard.php
require_once '../config/database.php';

// Proteksi Halaman: Hanya boleh diakses oleh Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak! Anda tidak memiliki izin untuk halaman ini.");
}

// Menghitung statistik untuk Dashboard
$query_buku = mysqli_query($koneksi, "SELECT COUNT(id_buku) as total FROM buku");
$total_buku = mysqli_fetch_assoc($query_buku)['total'];

$query_anggota = mysqli_query($koneksi, "SELECT COUNT(id_anggota) as total FROM anggota");
$total_anggota = mysqli_fetch_assoc($query_anggota)['total'];

$query_pinjam = mysqli_query($koneksi, "SELECT COUNT(id_peminjaman) as total FROM peminjaman WHERE status='Dipinjam'");
$total_pinjam = mysqli_fetch_assoc($query_pinjam)['total'];

$query_kembali = mysqli_query($koneksi, "SELECT COUNT(id_peminjaman) as total FROM peminjaman WHERE status='Dikembalikan'");
$total_kembali = mysqli_fetch_assoc($query_kembali)['total'];

// Recent Transactions
$query_recent = mysqli_query($koneksi, "SELECT p.*, b.judul, a.nama FROM peminjaman p 
                                       JOIN buku b ON p.id_buku = b.id_buku 
                                       JOIN anggota a ON p.id_anggota = a.id_anggota 
                                       ORDER BY p.tanggal_peminjaman DESC LIMIT 5");

// Include header layout yang memuat sidebar dll
include '../components/header.php';
?>

<h2 class="section-title serif">Dashboard Admin</h2>

<div class="row g-4 mb-5">
    <!-- Card Buku -->
    <div class="col-md-3">
        <div class="card-custom stat-card">
            <div class="stat-info">
                <div class="stat-label">Total Buku</div>
                <div class="stat-value"><?php echo $total_buku; ?></div>
            </div>
            <div class="stat-icon blue">
                <i class="fa fa-book"></i>
            </div>
        </div>
    </div>

    <!-- Card Anggota -->
    <div class="col-md-3">
        <div class="card-custom stat-card">
            <div class="stat-info">
                <div class="stat-label">Total Anggota</div>
                <div class="stat-value"><?php echo $total_anggota; ?></div>
            </div>
            <div class="stat-icon orange">
                <i class="fa fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Card Peminjaman Aktif -->
    <div class="col-md-3">
        <div class="card-custom stat-card">
            <div class="stat-info">
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value"><?php echo $total_pinjam; ?></div>
            </div>
            <div class="stat-icon gold">
                <i class="fa fa-exchange-alt"></i>
            </div>
        </div>
    </div>

    <!-- Card Dikembalikan -->
    <div class="col-md-3">
        <div class="card-custom stat-card">
            <div class="stat-info">
                <div class="stat-label">Dikembalikan</div>
                <div class="stat-value"><?php echo $total_kembali; ?></div>
            </div>
            <div class="stat-icon green">
                <i class="fa fa-check-circle"></i>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <h5 class="serif mb-4">Transaksi Terbaru</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query_recent)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['judul']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                        <td><?php echo $row['tanggal_peminjaman']; ?></td>
                        <td>
                            <span
                                class="badge-status <?php echo $row['status'] == 'Dipinjam' ? 'badge-pinjam' : 'badge-kembali'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($query_recent) == 0): ?>
                    <tr>
                        <td colspan="4" class="text-center py-4">Tidak ada transaksi terbaru</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Include footer penutup
include '../components/footer.php';
?>