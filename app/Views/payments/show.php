<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-5 align-items-center justify-content-center">
    <div class="col-lg-12">
        <div class="row align-items-center">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small"><a href="<?= base_url('payments') ?>" class="text-decoration-none">Riwayat Pembayaran</a></li>
                        <li class="breadcrumb-item active small" aria-current="page">Detail Transaksi</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0">Detail Pembayaran</h2>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('payments') ?>" class="btn btn-light btn-pill">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4 p-lg-5">
                <div class="text-center mb-5">
                    <div class="avatar bg-success-subtle text-success rounded-circle mx-auto p-4 d-inline-block mb-3">
                        <i class="bi bi-wallet2 fs-1"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-1">Rp <?= number_format($payment['amount'], 0, ',', '.') ?></h3>
                    <span class="badge bg-secondary-subtle text-secondary badge-modern text-uppercase">
                        Metode: <?= $payment['payment_method'] ?>
                    </span>
                </div>

                <div class="list-group list-group-flush border-top border-bottom">
                    <div class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted small fw-bold text-uppercase">Tanggal Transaksi</span>
                        <span class="fw-bold text-dark"><?= date('d F Y', strtotime($payment['payment_date'])) ?></span>
                    </div>
                    <div class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted small fw-bold text-uppercase">Kategori Pembayaran</span>
                        <span class="badge bg-info-subtle text-info badge-modern text-capitalize"><?= $payment['payment_type'] ?></span>
                    </div>
                    <div class="list-group-item px-0 py-3 border-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted small fw-bold text-uppercase">Referansi Peminjaman</span>
                        <span class="fw-bold text-dark"><?= $payment['borrowing_id'] ? 'BORROW-'.$payment['borrowing_id'] : 'Manual/Umum' ?></span>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="text-muted small fw-bold text-uppercase d-block mb-2">Catatan Keterangan</label>
                    <div class="p-3 bg-light rounded-3 text-muted">
                        <?= $payment['description'] ?: 'Tidak ada catatan tambahan untuk transaksi ini.' ?>
                    </div>
                </div>

                <div class="mt-5 d-flex gap-2">
                    <a href="<?= base_url('payments/edit/' . $payment['id']) ?>" class="btn btn-warning btn-pill px-4">
                        <i class="bi bi-pencil me-2"></i>Edit Data
                    </a>
                    <a href="<?= base_url('payments/delete/' . $payment['id']) ?>" class="btn btn-outline-danger btn-pill px-4" onclick="return confirm('Hapus data pembayaran ini?')">
                        <i class="bi bi-trash me-2"></i>Hapus Data
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php if ($payment['member_name']): ?>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0">Informasi Terkait</h5>
            </div>
            <div class="card-body p-4">
                <div class="p-4 bg-primary-soft rounded-4 mb-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <small class="text-primary fw-bold text-uppercase d-block mb-1" style="font-size: 0.7rem;">Nama Member</small>
                            <h5 class="fw-bold mb-0"><?= $payment['member_name'] ?></h5>
                            <small class="text-muted"><?= $payment['member_code'] ?></small>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-secondary-subtle rounded-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <small class="text-secondary fw-bold text-uppercase d-block mb-1" style="font-size: 0.7rem;">Judul Buku</small>
                            <h5 class="fw-bold mb-0"><?= $payment['book_title'] ?></h5>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 p-3 bg-light rounded-3 small text-muted">
                    <i class="bi bi-info-circle-fill me-2"></i> Pembayaran ini dilakukan untuk transaksi peminjaman pada tanggal <strong><?= date('d M Y', strtotime($payment['borrow_date'])) ?></strong> dengan batas kembali <strong><?= date('d M Y', strtotime($payment['due_date'])) ?></strong>.
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
