<?php
// user/daftar_buku.php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    die("Akses ditolak!");
}

$id_user = $_SESSION['user_id'];
$error = '';
$success = '';

// Logika ketika tombol "PINJAM" ditekan
if (isset($_GET['pinjam'])) {
    $id_buku_pinjam = (int) $_GET['pinjam'];

    // Cek stok buku terlebih dahulu
    $cek_stok = mysqli_query($koneksi, "SELECT stok, judul FROM buku WHERE id_buku = $id_buku_pinjam");
    $buku_info = mysqli_fetch_assoc($cek_stok);

    if ($buku_info) {
        if ($buku_info['stok'] > 0) {

            // Cek apakah user sedang meminjam buku yang sama dan belum dikembalikan
            $cek_dobel = mysqli_query($koneksi, "SELECT id_peminjaman FROM peminjaman WHERE id_buku = $id_buku_pinjam AND id_anggota = $id_user AND status = 'Dipinjam'");
            if (mysqli_num_rows($cek_dobel) > 0) {
                $error = "Anda masih meminjam buku '" . htmlspecialchars($buku_info['judul']) . "'. Kembalikan terlebih dahulu sebelum meminjam judul yang sama lagi.";
            } else {
                // Hitung Tanggal Pinjam & Kembali (default +7 hari)
                $tgl_pinjam = date('Y-m-d');
                $tgl_kembali = date('Y-m-d', strtotime('+7 days'));

                // Mulai Insert Peminjaman
                $sql_pinjam = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_peminjaman, tanggal_pengembalian, tanggal_jatuh_tempo, status) 
                            VALUES ($id_user, $id_buku_pinjam, '$tgl_pinjam', NULL, '$tgl_kembali', 'Dipinjam')";

                if (mysqli_query($koneksi, $sql_pinjam)) {
                    // Update Stok Buku (-1)
                    mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku_pinjam");
                    $success = "Buku '" . htmlspecialchars($buku_info['judul']) . "' berhasil dipinjam!";
                } else {
                    $error = "Terjadi kesalahan sistem, peminjaman gagal dilakukan.";
                }
            }
        } else {
            $error = "Maaf, stok buku tersebut sedang kosong.";
        }
    } else {
        $error = "Buku tidak ditemukan di sistem.";
    }
}

$search_query = "";
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = mysqli_real_escape_string($koneksi, trim($_GET['q']));
    $search_query = "WHERE judul LIKE '%$keyword%' OR pengarang LIKE '%$keyword%' OR kategori LIKE '%$keyword%' ";
}

// Mengambil list buku (dengan fitur pencarian)
$books = mysqli_query($koneksi, "SELECT * FROM buku $search_query ORDER BY id_buku DESC");

include '../components/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-title serif m-0">Katalog Buku</h2>
</div>

<div class="mb-5" style="max-width: 400px;">
    <form action="" method="GET" class="position-relative">
        <input type="text" name="q" class="form-control" placeholder="Cari judul atau penulis..." 
               value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        <i class="fa fa-search position-absolute" style="right: 15px; top: 50%; translate: 0 -50%; color: #777;"></i>
    </form>
</div>

<?php if ($success): ?>
    <div class="alert alert-success py-2 small mb-4"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger py-2 small mb-4"><?php echo $error; ?></div>
<?php endif; ?>

<div class="book-grid">
    <?php while ($buku = mysqli_fetch_assoc($books)): ?>
    <div class="book-card">
        <div class="book-cover">
            <?php if ($buku['cover'] && file_exists("../assets/img/" . $buku['cover'])): ?>
                <img src="../assets/img/<?php echo $buku['cover']; ?>" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
            <?php else: ?>
                <!-- Colored Icon Placeholder like in screenshot -->
                <?php 
                    $colors = ['#4A81E3', '#2B9348', '#E38A4A', '#E34A4A', '#E3C54A'];
                    $rand_color = $colors[array_rand($colors)];
                ?>
                <div style="width: 60px; height: 80px; background-color: <?php echo $rand_color; ?>; border-radius: 4px; box-shadow: 2px 2px 5px rgba(0,0,0,0.1);"></div>
            <?php endif; ?>
        </div>
        <h5 class="book-title"><?php echo htmlspecialchars($buku['judul']); ?></h5>
        <p class="book-author"><?php echo htmlspecialchars($buku['pengarang']); ?></p>
        
        <div class="book-meta">
            <span class="book-category"><?php echo htmlspecialchars($buku['kategori']); ?></span>
            <span class="book-stock">Stok: <?php echo $buku['stok']; ?></span>
        </div>

        <div class="mt-4">
            <?php if ($buku['stok'] > 0): ?>
                <a href="daftar_buku.php?pinjam=<?php echo $buku['id_buku']; ?>" 
                   class="btn btn-primary w-100" 
                   onclick="return confirm('Anda yakin ingin meminjam buku ini?');">
                   Pinjam
                </a>
            <?php else: ?>
                <button class="btn btn-secondary w-100" disabled>Habis</button>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php if (mysqli_num_rows($books) == 0): ?>
    <p class="text-center py-5 text-muted">Belum ada koleksi buku.</p>
<?php endif; ?>

<?php include '../components/footer.php'; ?>