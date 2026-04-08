<?php
// user/riwayat_pinjam.php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    die("Akses ditolak!");
}

$id_user = $_SESSION['user_id'];

// Mengambil data peminjaman HANYA untuk user ini (Peminjaman Saya)
$search_query = "";
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['q']));
    $search_query = " AND (b.judul LIKE '%$keyword%' OR t.status LIKE '%$keyword%') ";
}

$query = "SELECT t.*, b.judul
          FROM peminjaman t
          JOIN buku b ON t.id_buku = b.id_buku
          WHERE t.id_anggota = $id_user $search_query
          ORDER BY t.id_peminjaman DESC";

$result = mysqli_query($koneksi, $query);

include '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title serif m-0">Peminjaman Saya</h2>
</div>

<div class="table-container">
    <div class="mb-4" style="max-width: 300px;">
        <form action="" method="GET" class="position-relative">
            <input type="text" name="q" class="form-control" placeholder="Cari riwayat..." 
                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
            <i class="fa fa-search position-absolute" style="right: 15px; top: 50%; translate: 0 -50%; color: #777;"></i>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-book-open me-3 text-primary opacity-50"></i>
                            <span class="fw-bold"><?php echo htmlspecialchars($row['judul']); ?></span>
                        </div>
                    </td>
                    <td><?php echo $row['tanggal_peminjaman']; ?></td>
                    <td><?php echo $row['tanggal_pengembalian'] ?: '-'; ?></td>
                    <td>
                        <span class="badge-status <?php echo $row['status'] == 'Dipinjam' ? 'badge-pinjam' : 'badge-kembali'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                        <?php if ($row['status'] == 'Dipinjam'): ?>
                            <div class="small mt-1 text-muted">Jatuh Tempo: <?php echo $row['tanggal_jatuh_tempo']; ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">Anda belum memiliki riwayat peminjaman.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../components/footer.php'; ?>