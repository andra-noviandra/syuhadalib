<?php
// index.php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Syuhada Lib</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Landing Navigation -->
    <nav class="landing-nav">
        <a href="index.php" class="brand serif">
            <i class="fa fa-book me-2"></i> Syuhada Lib
        </a>
        <div class="nav-buttons">
            <a href="auth/login.php" class="btn-landing-masuk"><i class="fa fa-sign-in-alt me-1"></i> Masuk</a>
            <a href="auth/register.php" class="btn-landing-daftar"><i class="fa fa-user-plus me-1"></i> Daftar</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="landing-hero">
        <div class="hero-content">
            <h1 class="serif">Selamat Datang di<br><span>Syuhada Lib</span></h1>
            <p>Sistem perpustakaan digital modern untuk kemudahan peminjaman dan pengelolaan koleksi buku.</p>
            <a href="auth/login.php" class="btn-hero-cta">Mulai Sekarang</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <h2 class="serif">Fitur Unggulan</h2>
        <div class="feature-grid">
            <!-- Card 1 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i class="fa fa-book-open"></i>
                </div>
                <h4 class="serif">Koleksi Lengkap</h4>
                <p>Ribuan buku dari berbagai kategori siap untuk Anda jelajahi dan pinjam secara digital.</p>
            </div>
            <!-- Card 2 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i class="fa fa-users"></i>
                </div>
                <h4 class="serif">Kelola Anggota</h4>
                <p>Sistem keanggotaan yang terintegrasi memudahkan pendataan dan manajemen profil pengguna.</p>
            </div>
            <!-- Card 3 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i class="fa fa-exchange-alt"></i>
                </div>
                <h4 class="serif">Peminjaman Mudah</h4>
                <p>Proses peminjaman dan pengembalian buku yang cepat, transparan, dan otomatis.</p>
            </div>
            <!-- Card 4 -->
            <div class="feature-card">
                <div class="feature-icon-wrapper">
                    <i class="fa fa-search"></i>
                </div>
                <h4 class="serif">Pencarian Cepat</h4>
                <p>Temukan buku favorit Anda dalam hitungan detik dengan fitur pencarian yang akurat.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="landing-footer">
        <p>© <?php echo date('Y'); ?> Syuhada Lib. Semua hak dilindungi.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>