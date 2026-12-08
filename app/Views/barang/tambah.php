<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Laporan Barang</h4>
    <p class="text-secondary mb-0">
        Masukkan informasi barang hilang atau ditemukan.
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

        <form action="<?= base_url('barang/simpan') ?>"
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
                        value="<?= esc(old('nama_barang') ?? '') ?>"
                        placeholder="Contoh: Dompet berwarna hitam"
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
                            <?= old('jenis') === 'Hilang' ? 'selected' : '' ?>>
                            Barang Hilang
                        </option>

                        <option value="Ditemukan"
                            <?= old('jenis') === 'Ditemukan' ? 'selected' : '' ?>>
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
                        value="<?= esc(old('tanggal') ?? '') ?>"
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
                        value="<?= esc(old('lokasi') ?? '') ?>"
                        placeholder="Contoh: Area parkir kampus"
                        required
                    >
                </div>

                <!-- DESKRIPSI -->
                <div class="col-12">
                    <label for="deskripsi" class="form-label fw-semibold">
                        Deskripsi Barang <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control"
                        rows="4"
                        placeholder="Jelaskan ciri-ciri barang..."
                        required
                    ><?= esc(old('deskripsi') ?? '') ?></textarea>
                </div>

                <!-- FOTO -->
                <div class="col-12">
                    <label for="foto" class="form-label fw-semibold">
                        Foto Barang
                    </label>

                    <input
                        type="file"
                        name="foto"
                        id="foto"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <div class="form-text">
                        Format yang disarankan: JPG, PNG, atau WEBP.
                    </div>
                </div>

                <!-- STATUS -->
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Dikembalikan"
                            <?= old('status') == 'Belum Dikembalikan' ? 'selected' : '' ?>>
                            Belum Dikembalikan
                        </option>
                        <option value="Sudah Dikembalikan"
                            <?= old('status') == 'Sudah Dikembalikan' ? 'selected' : '' ?>>
                            Sudah Dikembalikan
                        </option>
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2 flex-wrap">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan Laporan
                </button>

                <a href="<?= base_url('barang') ?>" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Batal
                </a>

            </div>

        </form>

    </div>
</div>
