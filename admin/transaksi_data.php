<?php
// admin/transaksi_data.php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// Logika Pengembalian Buku
if (isset($_GET['kembali'])) {
    $id_transaksi = (int) $_GET['kembali'];

    // Ambil id_buku dari peminjaman
    $q_trans = mysqli_query($koneksi, "SELECT id_buku, status FROM peminjaman WHERE id_peminjaman = $id_transaksi");
    $trans = mysqli_fetch_assoc($q_trans);

    if ($trans && $trans['status'] == 'Dipinjam') {
        $id_buku = $trans['id_buku'];

        // Update status peminjaman beserta tanggal pengembalian real-time
        mysqli_query($koneksi, "UPDATE peminjaman SET status = 'Dikembalikan', tanggal_pengembalian = CURDATE() WHERE id_peminjaman = $id_transaksi");

        // Kembalikan stok buku (+1)
        mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku = $id_buku");

        header("Location: transaksi_data.php?pesan=kembali_sukses");
        exit;
    }
}

// Hapus Histori
if (isset($_GET['hapus'])) {
    $id_transaksi = (int) $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman = $id_transaksi");
    header("Location: transaksi_data.php?pesan=hapus_sukses");
    exit;
}

// Query join untuk mendapatkan data peminjaman + buku + anggota
$search_query = "";
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['q']));
    $search_query = "WHERE b.judul LIKE '%$keyword%' OR u.nama LIKE '%$keyword%' OR t.status LIKE '%$keyword%' ";
}

$query = "SELECT t.*, b.judul, u.nama as peminjam 
          FROM peminjaman t 
          JOIN buku b ON t.id_buku = b.id_buku 
          JOIN anggota u ON t.id_anggota = u.id_anggota 
          $search_query
          ORDER BY t.id_peminjaman DESC";
$result = mysqli_query($koneksi, $query);

include '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title serif m-0">Transaksi Peminjaman</h2>
</div>

<div class="table-container">
    <div class="mb-4" style="max-width: 300px;">
        <form action="" method="GET" class="position-relative">
            <input type="text" name="q" class="form-control" placeholder="Cari transaksi..." 
                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
            <i class="fa fa-search position-absolute" style="right: 15px; top: 50%; translate: 0 -50%; color: #777;"></i>
        </form>
    </div>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'kembali_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small mb-4">
            Buku telah dikembalikan. Stok buku diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><span class="fw-bold"><?php echo htmlspecialchars($row['judul']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['peminjam']); ?></td>
                    <td><?php echo $row['tanggal_peminjaman']; ?></td>
                    <td><?php echo $row['tanggal_pengembalian'] ?: '-'; ?></td>
                    <td>
                        <span class="badge-status <?php echo $row['status'] == 'Dipinjam' ? 'badge-pinjam' : 'badge-kembali'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <?php if ($row['status'] == 'Dipinjam'): ?>
                            <a href="transaksi_data.php?kembali=<?php echo $row['id_peminjaman']; ?>" 
                               class="btn btn-sm btn-outline-primary py-1"
                               onclick="return confirm('Konfirmasi pengembalian buku?');">
                                Kembalikan
                            </a>
                        <?php endif; ?>
                        <a href="transaksi_data.php?hapus=<?php echo $row['id_peminjaman']; ?>" class="btn btn-sm text-danger ms-2" 
                           onclick="return confirm('Hapus histori peminjaman?');">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../components/footer.php'; ?>