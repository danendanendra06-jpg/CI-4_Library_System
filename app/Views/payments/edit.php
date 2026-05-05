<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-warning py-4 px-4 text-dark text-center">
                <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Pembayaran</h4>
                <p class="mb-0 small opacity-75">Perbarui informasi transaksi keuangan perpustakaan.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('payments/update/' . $payment['id']) ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tujuan Transaksi</label>
                            <select name="borrowing_id" class="form-select">
                                <option value="">-- Tanpa Kaitan Peminjaman (Manual) --</option>
                                <?php foreach ($borrowings as $b): ?>
                                    <option value="<?= $b['id'] ?>" <?= $payment['borrowing_id'] == $b['id'] ? 'selected' : '' ?>>
                                        <?= $b['name'] ?> - <?= $b['title'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Transaksi</label>
                            <input type="date" name="payment_date" class="form-control"
                                value="<?= $payment['payment_date'] ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Kategori
                                Pembayaran</label>
                            <select name="payment_type" class="form-select" required>
                                <option value="sewa" <?= $payment['payment_type'] == 'sewa' ? 'selected' : '' ?>>Sewa /
                                    Administrasi</option>
                                <option value="denda" <?= $payment['payment_type'] == 'denda' ? 'selected' : '' ?>>Denda
                                    (Telat/Rusak)</option>
                                <option value="perpanjangan" <?= $payment['payment_type'] == 'perpanjangan' ? 'selected' : '' ?>>Perpanjangan Durasi</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash" <?= $payment['payment_method'] == 'cash' ? 'selected' : '' ?>>Tunai /
                                    Cash</option>
                                <option value="transfer" <?= $payment['payment_method'] == 'transfer' ? 'selected' : '' ?>>
                                    Transfer Bank</option>
                                <option value="QRIS" <?= $payment['payment_method'] == 'QRIS' ? 'selected' : '' ?>>QRIS /
                                    E-Wallet</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nominal Pembayaran</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" name="amount" class="form-control fw-bold"
                                    value="<?= $payment['amount'] ?>" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Keterangan /
                                Catatan</label>
                            <textarea name="description" class="form-control"
                                rows="3"><?= $payment['description'] ?></textarea>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex justify-content-center gap-2">
                        <button type="submit" class="btn btn-warning btn-pill px-5 shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="<?= base_url('payments') ?>" class="btn btn-light btn-pill px-4">
                            Batalkan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>