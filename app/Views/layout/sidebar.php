<?php
$isAdmin = session()->get('isLoggedIn') === true;
$judulHalaman = $judul ?? 'TemuBarang';
?>

<?php if ($isAdmin): ?>

    <!-- SIDEBAR ADMINISTRATOR -->
    <aside class="sidebar offcanvas-lg offcanvas-start"
           tabindex="-1"
           id="adminSidebar"
           aria-labelledby="adminSidebarLabel">

        <!-- Header Sidebar Mobile -->
        <div class="offcanvas-header sidebar-mobile-header">
            <h5 class="offcanvas-title" id="adminSidebarLabel">
                Menu Administrator
            </h5>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="offcanvas"
                    data-bs-target="#adminSidebar"
                    aria-label="Tutup">
            </button>
        </div>

        <div class="offcanvas-body sidebar-body">

            <div class="sidebar-title">
                MENU ADMIN
            </div>

            <nav class="sidebar-nav">

                <a href="<?= base_url('dashboard') ?>"
                   class="nav-link">
                    <i class="bi bi-speedometer2"></i>
                    Dashboard
                </a>

                <a href="<?= base_url('barang') ?>"
                   class="nav-link">
                    <i class="bi bi-box-seam"></i>
                    Daftar Barang
                </a>

                <a href="<?= base_url('barang/tambah') ?>"
                   class="nav-link">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Barang
                </a>

                <a href="<?= base_url('logout') ?>"
                   class="nav-link logout-link"
                   onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>

            </nav>

        </div>

    </aside>

<?php endif; ?>

<!-- AREA KONTEN UTAMA -->
<main class="main-content">

    <div class="page-heading">
        <h2><?= esc($judulHalaman) ?></h2>
    </div>

    <section class="content-area">
