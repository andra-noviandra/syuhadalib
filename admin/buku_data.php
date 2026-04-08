<?php
// admin/buku_data.php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// Logika menghapus buku
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    // Ambil info cover untuk dihapus file fisiknya
    $query_cover = mysqli_query($koneksi, "SELECT cover FROM buku WHERE id_buku = $id_hapus");
    if ($row_cover = mysqli_fetch_assoc($query_cover)) {
        if ($row_cover['cover'] && file_exists("../assets/img/" . $row_cover['cover'])) {
            unlink("../assets/img/" . $row_cover['cover']);
        }
    }

    // Hapus dari database
    $delete = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku = $id_hapus");
    if ($delete) {
        header("Location: buku_data.php?pesan=hapus_sukses");
        exit;
    }
}

$search_query = "";
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['q']));
    $search_query = " WHERE judul LIKE '%$keyword%' OR pengarang LIKE '%$keyword%' OR penerbit LIKE '%$keyword%' OR kategori LIKE '%$keyword%'";
}
$result = mysqli_query($koneksi, "SELECT * FROM buku$search_query ORDER BY id_buku DESC");

include '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title serif m-0">Data Buku</h2>
    <a href="buku_tambah.php" class="btn btn-primary">
        <i class="fa fa-plus me-1"></i> Tambah Buku
    </a>
</div>

<div class="table-container">
    <div class="mb-4" style="max-width: 300px;">
        <form action="" method="GET" class="position-relative">
            <input type="text" name="q" class="form-control" placeholder="Cari buku..." 
                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
            <i class="fa fa-search position-absolute" style="right: 15px; top: 50%; translate: 0 -50%; color: #777;"></i>
        </form>
    </div>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small mb-4">
            Buku berhasil dihapus dari sistem.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-book me-3 text-primary opacity-50"></i>
                            <span class="fw-bold"><?php echo htmlspecialchars($row['judul']); ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                    <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                    <td><?php echo $row['tahun_terbit']; ?></td>
                    <td><?php echo $row['stok']; ?></td>
                    <td class="text-end">
                        <a href="buku_tambah.php?edit=<?php echo $row['id_buku']; ?>" class="btn btn-sm text-secondary">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="buku_data.php?hapus=<?php echo $row['id_buku']; ?>" class="btn btn-sm text-danger" 
                           onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">Belum ada data buku.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../components/footer.php'; ?>