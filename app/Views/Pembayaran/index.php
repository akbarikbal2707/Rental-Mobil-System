<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-dark text-white rounded-top-4">
                    <h4 class="mb-0">
                        💳 Konfirmasi Pembayaran
                    </h4>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <label class="form-label text-muted">Total Pembayaran</label>
                        <h2 class="fw-bold text-success">
                            Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
                        </h2>
                    </div>

                    <hr>

                    <form action="<?= base_url('/pembayaran/store') ?>" method="post">

                        <input type="hidden" name="transaksi_id" 
                               value="<?= $transaksi['id']; ?>">

                        <input type="hidden" name="jumlah_bayar" 
                               value="<?= $transaksi['total_harga']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select name="metode" 
                                    class="form-select" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="cash">💵 Cash</option>
                                <option value="transfer">🏦 Transfer Bank</option>
                                <option value="qris">📱 QRIS</option>
                            </select>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" 
                                    class="btn btn-success btn-lg rounded-3 shadow-sm">
                                Bayar Sekarang
                            </button>
                        </div>

                    </form>

                </div>

                <div class="card-footer text-center text-muted small">
                    Pastikan metode pembayaran sudah benar sebelum konfirmasi.
                </div>

            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>