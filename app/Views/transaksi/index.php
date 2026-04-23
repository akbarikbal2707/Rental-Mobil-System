<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h2 class="mb-4">Transaksi Rental</h2>

<!-- FORM RENTAL -->
<div class="card mb-4 shadow">
    <div class="card-header bg-primary text-white">
        Form Rental Mobil
    </div>
    <div class="card-body">

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="/transaksi/store" method="post">

            <div class="mb-3">
                <label class="form-label">Pilih Mobil</label>            
                <select name="mobil_id" class="form-control" required>
                    <option value="">-- Pilih Mobil --</option>
                    <?php foreach ($mobil as $m) : ?>
                            <option value="<?= $m['id']; ?>">
                                <?= $m['nama_mobil']; ?>
                                (Rp <?= number_format($m['harga_per_hari'], 0, ',', '.') ?>/hari)
                            </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Sewa</label>
                <input type="date" name="tanggal_sewa" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">
                Sewa Mobil
            </button>
        </form>
    </div>
</div>

<!-- LIST TRANSAKSI -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        Daftar Transaksi
    </div>
    <div class="card-body">

        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mobil</th>
                    <th>Tanggal Sewa</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaksi as $t) : ?>
                <tr>
                    <td><?= esc($t['nama_mobil']); ?></td>
                    <td><?= esc($t['tanggal_sewa']); ?></td>
                    <td><?= esc($t['tanggal_kembali']); ?></td>
                    <td>
                        Rp <?= number_format($t['total_harga'], 0, ',', '.') ?>
                    </td>
                    <td>
                        <?php if ($t['status'] == 'pending') : ?>
                            <span class="badge bg-warning text-dark">
                                Pending
                            </span>
                        <?php else : ?>
                            <span class="badge bg-success">
                                <?= esc(ucfirst($t['status'])); ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($t['status'] == 'pending') : ?>
                            <a href="/pembayaran/<?= $t['id']; ?>"
                               class="btn btn-primary btn-sm">
                                Bayar
                            </a>
                        <?php else : ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?= $this->endSection() ?>