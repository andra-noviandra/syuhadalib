<?php
// components/header.php
// Pastikan file config sudah di-include sebelum header.php
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$role = $_SESSION['role'];
$nama_user = $_SESSION['nama'];
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SyuhadaLib</title>
    <!-- Bootstrap CSS dari CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome untuk Icon CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSS Khusus -->
    <link href="<?php echo $base_url; ?>/assets/css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Mobile Topbar -->
    <div class="mobile-topbar">
        <div class="d-flex align-items-center">
            <i class="fa fa-bars mobile-sidebar-toggle me-3" id="sidebarToggle"></i>
            <h5 class="serif m-0">Syuhada Lib</h5>
        </div>
        <img src="<?php echo $base_url; ?>/assets/img/smpit.png" height="30" alt="Logo">
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="app-wrapper">
        <!-- Sidebar Kiri -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h4 class="serif"><img src="<?php echo $base_url; ?>/assets/img/smpit.png" class="sidebar-logo-img" alt="SMPIT Logo"> Syuhada Lib</h4>
                <span
                    class="admin-panel text-uppercase"><?php echo $role == 'admin' ? 'Admin Panel' : 'User Panel'; ?></span>
            </div>

            <nav class="sidebar-nav">
                <?php if ($role == 'admin'): ?>
                    <!-- Menu Khusus Admin -->
                    <a href="<?php echo $base_url; ?>/admin/dashboard.php"
                        class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fa fa-th-large"></i> Dashboard
                    </a>
                    <a href="<?php echo $base_url; ?>/admin/buku_data.php"
                        class="<?php echo $current_page == 'buku_data.php' ? 'active' : ''; ?>">
                        <i class="fa fa-book"></i> Data Buku
                    </a>
                    <a href="<?php echo $base_url; ?>/admin/anggota_data.php"
                        class="<?php echo $current_page == 'anggota_data.php' ? 'active' : ''; ?>">
                        <i class="fa fa-users"></i> Kelola Anggota
                    </a>
                    <a href="<?php echo $base_url; ?>/admin/transaksi_data.php"
                        class="<?php echo $current_page == 'transaksi_data.php' ? 'active' : ''; ?>">
                        <i class="fa fa-exchange-alt"></i> Transaksi
                    </a>
                <?php else: ?>
                    <!-- Menu Khusus User/Siswa -->
                    <a href="<?php echo $base_url; ?>/user/dashboard.php"
                        class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fa fa-th-large"></i> Dashboard
                    </a>
                    <a href="<?php echo $base_url; ?>/user/daftar_buku.php"
                        class="<?php echo $current_page == 'daftar_buku.php' ? 'active' : ''; ?>">
                        <i class="fa fa-book-open"></i> Katalog Buku
                    </a>
                    <a href="<?php echo $base_url; ?>/user/riwayat_pinjam.php"
                        class="<?php echo $current_page == 'riwayat_pinjam.php' ? 'active' : ''; ?>">
                        <i class="fa fa-history"></i> Peminjaman Saya
                    </a>
                <?php endif; ?>
            </nav>

            <div class="sidebar-footer">
                <a href="<?php echo $base_url; ?>/auth/logout.php" class="text-danger">
                    <i class="fa fa-sign-out-alt me-2"></i> Keluar
                </a>
            </div>
        </aside>

        <!-- Mulai Main Content -->
        <main class="main-content">