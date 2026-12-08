<?php
$isAdmin = session()->get('isLoggedIn') === true;
$namaAdmin = session()->get('admin_nama') ?? 'Administrator';
$judul = $judul ?? 'TemuBarang';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($judul) ?> - TemuBarang</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <!-- CSS Kustom TemuBarang -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body>

    <!-- HEADER UTAMA -->
    <header class="topbar">

        <div class="d-flex align-items-center gap-3">

            <?php if ($isAdmin): ?>
                <!-- Tombol Sidebar Mobile -->
                <button class="btn btn-outline-primary mobile-menu-btn"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminSidebar"
                        aria-controls="adminSidebar"
                        aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
            <?php endif; ?>

            <div class="brand">
                <a href="<?= base_url('/') ?>">
                    <i class="bi bi-search"></i> TemuBarang
                </a>
            </div>

        </div>

        <div class="topbar-info d-flex align-items-center gap-3">
            <?php if ($isAdmin): ?>

                <span>
                    <i class="bi bi-person-circle"></i>
                    Halo, <?= esc($namaAdmin) ?>
                </span>

            <?php else: ?>

                <span class="d-none d-sm-inline">
                    Selamat datang di TemuBarang
                </span>

                <a href="<?= base_url('login') ?>"
                class="btn btn-primary btn-sm">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Login Admin
                </a>

            <?php endif; ?>
        </div>

    </header>

    <!-- PEMBUNGKUS LAYOUT -->
    <div class="app-layout">
