<?php
// admin/anggota_data.php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

// Logika menghapus anggota (menghapus user)
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $delete = mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota = $id_hapus");
    if ($delete) {
        header("Location: anggota_data.php?pesan=hapus_sukses");
        exit;
    }
}

// Mengambil semua data users dengan pencarian
$search_query = "";
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['q']));
    $search_query = "WHERE nama LIKE '%$keyword%' OR username LIKE '%$keyword%' OR alamat LIKE '%$keyword%' ";
}
$result = mysqli_query($koneksi, "SELECT * FROM anggota $search_query ORDER BY id_anggota DESC");

include '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title serif m-0">Kelola Anggota</h2>
    <a href="anggota_tambah.php" class="btn btn-primary">
        <i class="fa fa-plus me-1"></i> Tambah Anggota
    </a>
</div>

<div class="table-container">
    <div class="mb-4" style="max-width: 300px;">
        <form action="" method="GET" class="position-relative">
            <input type="text" name="q" class="form-control" placeholder="Cari anggota..." 
                   value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
            <i class="fa fa-search position-absolute" style="right: 15px; top: 50%; translate: 0 -50%; color: #777;"></i>
        </form>
    </div>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small mb-4">
            Anggota berhasil dihapus.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Alamat</th>
                    <th>Tgl Registrasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <i class="fa fa-user-circle me-3 text-primary opacity-50" style="font-size: 1.25rem;"></i>
                            <span class="fw-bold"><?php echo htmlspecialchars($row['nama']); ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat'] ?: '-'); ?></td>
                    <td><?php echo $row['tanggal_registrasi']; ?></td>
                    <td class="text-end">
                        <a href="anggota_edit.php?id=<?php echo $row['id_anggota']; ?>" class="btn btn-sm text-secondary">
                            <i class="fa fa-edit"></i>
                        </a>
                        <a href="anggota_data.php?hapus=<?php echo $row['id_anggota']; ?>" class="btn btn-sm text-danger ms-2" 
                           onclick="return confirm('Yakin ingin hapus anggota ini?');">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data anggota.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../components/footer.php'; ?>