<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-success py-4 px-4 text-white">
                <h4 class="mb-0 fw-bold"><i class="bi bi-wallet2 me-2"></i>Input Pembayaran Kas</h4>
                <p class="mb-0 small opacity-75">Proses transaksi pembayaran sewa, denda, atau perpanjangan.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('payments/store') ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tujuan Transaksi
                                (Opsional)</label>
                            <select name="borrowing_id" class="form-select tom-select">
                                <option value="">-- Tanpa Kaitan Peminjaman (Manual) --</option>
                                <?php foreach ($borrowings as $b): ?>
                                    <option value="<?= $b['id'] ?>" <?= (isset($borrowing_id) && $borrowing_id == $b['id']) ? 'selected' : '' ?>>
                                        <?= $b['name'] ?> - <?= $b['title'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text mt-1 small">Pilih jika pembayaran ini terkait dengan pengembalian buku
                                atau denda tertentu.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Transaksi</label>
                            <input type="date" name="payment_date" class="form-control" value="<?= date('Y-m-d') ?>"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Kategori
                                Pembayaran</label>
                            <select name="payment_type" class="form-select" required>
                                <option value="sewa">Sewa / Administrasi</option>
                                <option value="denda" <?= (isset($amount) && $amount > 0) ? 'selected' : '' ?>>Denda
                                    (Telat/Rusak)</option>
                                <option value="perpanjangan">Perpanjangan Durasi</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Metode Pembayaran</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="cash">Tunai / Cash</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="QRIS">QRIS / E-Wallet</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nominal Pembayaran</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">Rp</span>
                                <input type="number" name="amount" class="form-control fw-bold" placeholder="0"
                                    value="<?= $amount ?? 0 ?>" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Catatan Tambahan</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Contoh: Pembayaran denda keterlambatan 3 hari..."></textarea>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-pill px-5 shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pembayaran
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
 
 <?= $this->section('extra-js') ?>
 <script>
     document.addEventListener('DOMContentLoaded', function() {
         document.querySelectorAll('.tom-select').forEach((el) => {
             new TomSelect(el, {
                 create: false,
                 sortField: { field: "text", direction: "asc" }
             });
         });
     });
 </script>
 <?= $this->endSection() ?>