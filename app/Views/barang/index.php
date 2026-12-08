<?php
$isAdmin = session()->get('isLoggedIn') === true;
?>

<!-- NOTIFIKASI -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i>
        <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('error')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- JUDUL DAN TOMBOL -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Informasi Barang</h4>
        <p class="text-secondary mb-0">
            Daftar laporan barang hilang dan ditemukan.
        </p>
    </div>

    <?php if ($isAdmin): ?>
        <a href="<?= base_url('barang/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Laporan
        </a>
    <?php endif; ?>
</div>

<!-- PENCARIAN -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="<?= base_url('barang') ?>" method="get">
            <div class="row g-2">
                <div class="col-md-7">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari nama barang atau lokasi..."
                        value="<?= esc($_GET['keyword'] ?? '') ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="Hilang"
                            <?= (($_GET['jenis'] ?? '') === 'Hilang') ? 'selected' : '' ?>>
                            Barang Hilang
                        </option>
                        <option value="Ditemukan"
                            <?= (($_GET['jenis'] ?? '') === 'Ditemukan') ? 'selected' : '' ?>>
                            Barang Ditemukan
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- DAFTAR BARANG -->
<div class="row g-3">

    <?php if (!empty($barang)): ?>

        <?php foreach ($barang as $item): ?>

            <?php
            $jenis = strtolower($item['jenis'] ?? '');
            $status = strtolower($item['status'] ?? '');

            $badgeJenis = $jenis === 'hilang'
                ? 'danger'
                : ($jenis === 'ditemukan' ? 'success' : 'secondary');

            $badgeStatus = $status === 'dikembalikan'
                ? 'primary'
                : 'warning';
            ?>

            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm">

                    <!-- FOTO BARANG -->
                    <?php if (!empty($item['foto'])): ?>
                        <img
                            src="<?= base_url('uploads/barang/' . $item['foto']) ?>"
                            class="card-img-top"
                            alt="<?= esc($item['nama_barang']) ?>"
                            style="height: 200px; object-fit: cover;"
                        >
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 200px;">
                            <div class="text-center text-secondary">
                                <i class="bi bi-image fs-1"></i>
                                <p class="mb-0">Tidak ada foto</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">

                        <div class="d-flex justify-content-between gap-2 mb-2">
                            <span class="badge bg-<?= $badgeJenis ?>">
                                <?= esc(ucfirst($jenis)) ?>
                            </span>

                            <span class="badge bg-<?= $badgeStatus ?>">
                                <?= esc(ucfirst($status ?: 'Belum diketahui')) ?>
                            </span>
                        </div>

                        <h5 class="card-title fw-bold">
                            <?= esc($item['nama_barang']) ?>
                        </h5>

                        <p class="text-secondary small mb-2">
                            <i class="bi bi-geo-alt"></i>
                            <?= esc($item['lokasi']) ?>
                        </p>

                        <p class="text-secondary small mb-3">
                            <i class="bi bi-calendar"></i>
                            <?= !empty($item['tanggal'])
                                ? esc(date('d-m-Y', strtotime($item['tanggal'])))
                                : '-' ?>
                        </p>

                        <p class="card-text">
                            <?= esc(strlen($item['deskripsi'] ?? '') > 100
                                ? substr($item['deskripsi'], 0, 100) . '...'
                                : ($item['deskripsi'] ?? 'Tidak ada deskripsi')) ?>
                        </p>

                        <a href="<?= base_url('barang/detail/' . $item['id']) ?>"
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>

                    </div>

                    <?php if ($isAdmin): ?>
                        <div class="card-footer bg-white border-0 pt-0">
                            <div class="d-flex gap-2">

                                <a href="<?= base_url('barang/edit/' . $item['id']) ?>"
                                   class="btn btn-warning btn-sm flex-fill">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="<?= base_url('barang/hapus/' . $item['id']) ?>"
                                      method="post"
                                      class="flex-fill"
                                      onsubmit="return confirm('Yakin ingin menghapus laporan barang ini?')">

                                    <?= csrf_field() ?>

                                    <button type="submit"
                                            class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>

                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                    <h5 class="mt-3">Belum Ada Data Barang</h5>
                    <p class="text-secondary mb-0">
                        Belum terdapat laporan barang yang dapat ditampilkan.
                    </p>
                </div>
            </div>
        </div>

    <?php endif; ?>

</div>
