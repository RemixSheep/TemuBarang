<div class="container-fluid">

    <h3 class="mb-4">Dashboard Admin</h3>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted">Total Barang</h6>
                <h2><?= esc($totalBarang) ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted">Barang Hilang</h6>
                <h2><?= esc($totalHilang) ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted">Barang Ditemukan</h6>
                <h2><?= esc($totalDitemukan) ?></h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted">Belum Dikembalikan</h6>
                <h2><?= esc($belumDikembalikan) ?></h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h6 class="text-muted">Sudah Dikembalikan</h6>
                <h2><?= esc($sudahDikembalikan) ?></h2>
            </div>
        </div>

    </div>

    <div class="card shadow-sm p-3">
        <h5 class="mb-3">Barang Terbaru</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($barangTerbaru)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($barangTerbaru as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['nama_barang']) ?></td>
                                <td><?= esc($item['jenis']) ?></td>
                                <td><?= esc($item['lokasi']) ?></td>
                                <td><?= esc($item['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data barang.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
