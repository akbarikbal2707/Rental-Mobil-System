<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow border-0">
            <div class="card-body">

                <h4 class="mb-4 fw-bold text-center">
                    ✏️ Edit Mobil
                </h4>

                <?php if (session()->getFlashdata('errors')) : ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                <li><?= $error ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/mobil/update/<?= $mobil['id'] ?>" method="post">

                    <div class="mb-3">
                        <label class="form-label">Nama Mobil</label>
                        <input type="text" name="nama_mobil"
                               class="form-control"
                               value="<?= old('nama_mobil', $mobil['nama_mobil']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Merk</label>
                        <input type="text" name="merk"
                               class="form-control"
                               value="<?= old('merk', $mobil['merk']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Plat Nomor</label>
                        <input type="text" name="plat_nomor"
                               class="form-control"
                               value="<?= old('plat_nomor', $mobil['plat_nomor']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Per Hari</label>
                        <input type="text" name="harga_per_hari"
                               class="form-control"
                               value="<?= old('harga_per_hari', $mobil['harga_per_hari']) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Tersedia"
                                <?= $mobil['status'] == 'Tersedia' ? 'selected' : '' ?>>
                                Tersedia
                            </option>
                            <option value="Disewa"
                                <?= $mobil['status'] == 'Disewa' ? 'selected' : '' ?>>
                                Disewa
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/mobil" class="btn btn-secondary">
                            ← Kembali
                        </a>

                        <button type="submit" class="btn btn-success">
                            Update
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>