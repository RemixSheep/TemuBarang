<?php
/**
 * @var array<string, mixed> $barang
 */

$isAdmin = session()->get('isLoggedIn') === true;

$jenis = strtolower($barang['jenis'] ?? '');
$status = strtolower($barang['status'] ?? '');

$badgeJenis = $jenis === 'hilang'
    ? 'danger'
    : ($jenis === 'ditemukan' ? 'success' : 'secondary');

$badgeStatus = $status === 'sudah dikembalikan'
    ? 'primary'
    : 'warning';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

    <div>
        <h4 class="fw-bold mb-1">Detail Barang</h4>
        <p class="text-secondary mb-0">
            Informasi lengkap laporan barang.
        </p>
    </div>

    <a href="<?= base_url('barang') ?>" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="row g-4">

            <!-- FOTO BARANG -->
            <div class="col-12 col-md-5">

                <?php if (!empty($barang['foto'])): ?>

                    <img
                        src="<?= base_url('uploads/barang/' . $barang['foto']) ?>"
                        alt="<?= esc($barang['nama_barang']) ?>"
                        class="img-fluid rounded w-100"
                        style="max-height: 400px; object-fit: contain;"
                    >

                <?php else: ?>

                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                         style="height: 300px;">
                        <div class="text-center text-secondary">
                            <i class="bi bi-image fs-1"></i>
                            <p class="mb-0">Foto tidak tersedia</p>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

            <!-- INFORMASI BARANG -->
            <div class="col-12 col-md-7">

                <div class="mb-3">

                    <span class="badge bg-<?= $badgeJenis ?> me-1">
                        <?= esc(ucfirst($jenis)) ?>
                    </span>

                    <span class="badge bg-<?= $badgeStatus ?>">
                        <?= esc(ucfirst($status ?: 'Belum diketahui')) ?>
                    </span>

                </div>

                <h3 class="fw-bold mb-4">
                    <?= esc($barang['nama_barang']) ?>
                </h3>

                <table class="table table-borderless">

                    <tr>
                        <th width="35%">
                            <i class="bi bi-geo-alt text-primary"></i>
                            Lokasi
                        </th>
                        <td><?= esc($barang['lokasi']) ?></td>
                    </tr>

                    <tr>
                        <th>
                            <i class="bi bi-calendar text-primary"></i>
                            Tanggal
                        </th>
                        <td>
                            <?= !empty($barang['tanggal'])
                                ? esc(date('d-m-Y', strtotime($barang['tanggal'])))
                                : '-' ?>
                        </td>
                    </tr>

                    <tr>
                        <th>
                            <i class="bi bi-tag text-primary"></i>
                            Jenis
                        </th>
                        <td><?= esc($barang['jenis']) ?></td>
                    </tr>

                    <tr>
                        <th>
                            <i class="bi bi-info-circle text-primary"></i>
                            Status
                        </th>
                        <td><?= esc($barang['status']) ?></td>
                    </tr>

                </table>

                <hr>

                <h5 class="fw-bold mb-3">Deskripsi Barang</h5>

                <p class="text-secondary">
                    <?= nl2br(esc($barang['deskripsi'] ?? 'Tidak ada deskripsi.')) ?>
                </p>

                <!-- TOMBOL KHUSUS ADMIN -->
                <?php if ($isAdmin): ?>

                    <hr>

                    <div class="d-flex gap-2 flex-wrap">

                        <a href="<?= base_url('barang/edit/' . $barang['id']) ?>"
                           class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Barang
                        </a>

                        <form action="<?= base_url('barang/hapus/' . $barang['id']) ?>"
                              method="post"
                              onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                            <?= csrf_field() ?>

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Hapus Barang
                            </button>

                        </form>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>
</div>
