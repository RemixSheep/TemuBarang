<?php
/**
 * @var array<string, mixed> $barang
 */
?>

<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Laporan Barang</h4>
    <p class="text-secondary mb-0">
        Perbarui informasi laporan barang.
    </p>
</div>

<!-- NOTIFIKASI VALIDASI -->
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="<?= base_url('barang/update/' . $barang['id']) ?>"
              method="post"
              enctype="multipart/form-data">

            <?= csrf_field() ?>

            <div class="row g-3">

                <!-- NAMA BARANG -->
                <div class="col-12">

                    <label for="nama_barang" class="form-label fw-semibold">
                        Nama Barang <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_barang"
                        id="nama_barang"
                        class="form-control"
                        value="<?= esc(old('nama_barang', $barang['nama_barang'])) ?>"
                        required
                    >

                </div>

                <!-- JENIS -->
                <div class="col-md-6">

                    <label for="jenis" class="form-label fw-semibold">
                        Jenis Laporan <span class="text-danger">*</span>
                    </label>

                    <select name="jenis" id="jenis" class="form-select" required>

                        <option value="">-- Pilih Jenis --</option>

                        <option value="Hilang"
                            <?= old('jenis', $barang['jenis']) === 'Hilang' ? 'selected' : '' ?>>
                            Barang Hilang
                        </option>

                        <option value="Ditemukan"
                            <?= old('jenis', $barang['jenis']) === 'Ditemukan' ? 'selected' : '' ?>>
                            Barang Ditemukan
                        </option>

                    </select>

                </div>

                <!-- TANGGAL -->
                <div class="col-md-6">

                    <label for="tanggal" class="form-label fw-semibold">
                        Tanggal <span class="text-danger">*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        id="tanggal"
                        class="form-control"
                        value="<?= esc(old('tanggal', $barang['tanggal'])) ?>"
                        required
                    >

                </div>

                <!-- LOKASI -->
                <div class="col-12">

                    <label for="lokasi" class="form-label fw-semibold">
                        Lokasi <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="lokasi"
                        id="lokasi"
                        class="form-control"
                        value="<?= esc(old('lokasi', $barang['lokasi'])) ?>"
                        required
                    >

                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">

                    <label for="deskripsi" class="form-label fw-semibold">
                        Deskripsi Barang
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control"
                        rows="4"
                    ><?= esc(old('deskripsi', $barang['deskripsi'])) ?></textarea>

                </div>

                <!-- FOTO LAMA -->
                <div class="col-12">

                    <label class="form-label fw-semibold">
                        Foto Saat Ini
                    </label>

                    <?php if (!empty($barang['foto'])): ?>

                        <div class="mb-3">

                            <img
                                src="<?= base_url('uploads/barang/' . $barang['foto']) ?>"
                                alt="Foto barang saat ini"
                                class="img-thumbnail"
                                style="max-width: 220px; max-height: 180px; object-fit: contain;"
                            >

                        </div>

                    <?php else: ?>

                        <p class="text-secondary">
                            Belum ada foto barang.
                        </p>

                    <?php endif; ?>

                    <label for="foto" class="form-label fw-semibold">
                        Ganti Foto Barang
                    </label>

                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <div class="form-text">
                        Kosongkan jika tidak ingin mengganti foto.
                    </div>

                </div>

                <!-- STATUS -->
                <div class="col-12">

                    <label for="status" class="form-label fw-semibold">
                        Status <span class="text-danger">*</span>
                    </label>

                    <select name="status" id="status" class="form-select" required>

                        <option value="Belum Dikembalikan"
                            <?= old('status', $barang['status']) === 'Belum Dikembalikan' ? 'selected' : '' ?>>
                            Belum Dikembalikan
                        </option>

                        <option value="Sudah Dikembalikan"
                            <?= old('status', $barang['status']) === 'Sudah Dikembalikan' ? 'selected' : '' ?>>
                            Sudah Dikembalikan
                        </option>

                    </select>

                </div>

            </div>

            <hr class="my-4">

            <!-- TOMBOL AKSI -->
            <div class="d-flex gap-2 flex-wrap">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>

                <a href="<?= base_url('barang') ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

            </div>

        </form>

    </div>
</div>
