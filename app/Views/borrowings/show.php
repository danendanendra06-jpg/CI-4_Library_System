<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-5 align-items-center justify-content-center">
    <div class="col-lg-8">
        <div class="row align-items-center">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small"><a href="<?= base_url('borrowings') ?>" class="text-decoration-none">Peminjaman</a></li>
                        <li class="breadcrumb-item active small" aria-current="page">Detail Transaksi</li>
                    </ol>
                </nav>
                <h2 class="fw-bold mb-0">Detail Peminjaman</h2>
            </div>
            <div class="col-auto">
                <a href="<?= base_url('borrowings') ?>" class="btn btn-light btn-pill">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <span class="badge <?= $borrowing['status'] == 'borrowed' ? 'bg-warning-subtle text-dark' : 'bg-success-subtle text-success' ?> badge-modern mb-2">
                            <?= $borrowing['status'] == 'borrowed' ? 'Sedang Dipinjam' : 'Sudah Dikembalikan' ?>
                        </span>
                        <h3 class="fw-bold text-dark mb-1"><?= $borrowing['book_title'] ?></h3>
                        <p class="text-muted mb-0">Member: <span class="text-dark fw-bold"><?= $borrowing['member_name'] ?> (<?= $borrowing['member_code'] ?>)</span></p>
                    </div>
                </div>

                <div class="row g-4 py-4 border-top border-bottom my-4">
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Tanggal Pinjam</small>
                            <span class="text-dark fw-bold"><?= date('d M Y', strtotime($borrowing['borrow_date'])) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Batas Kembali</small>
                            <span class="text-dark fw-bold"><?= date('d M Y', strtotime($borrowing['due_date'])) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Tanggal Kembali</small>
                            <span class="text-dark fw-bold"><?= $borrowing['return_date'] ? date('d M Y', strtotime($borrowing['return_date'])) : '-' ?></span>
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <h5 class="fw-bold mb-3"><i class="bi bi-cash-coin me-2 text-primary"></i>Informasi Denda</h5>
                    <div class="p-4 bg-danger-subtle rounded-4">
                        <div class="row align-items-center">
                            <div class="col">
                                <p class="mb-0 text-danger-emphasis">Total Denda Terakumulasi Saat Ini:</p>
                                <h2 class="fw-bold text-danger mb-0">Rp <?= number_format($borrowing['fine'], 0, ',', '.') ?></h2>
                            </div>
                            <?php if ($borrowing['fine'] > 0): ?>
                            <div class="col-auto">
                                <a href="<?= base_url('payments/create/' . $borrowing['id']) ?>" class="btn btn-danger btn-pill">
                                    <i class="bi bi-wallet2 me-2"></i>Bayar Sekarang
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 border-top pt-4">
                    <?php if ($borrowing['status'] == 'borrowed'): ?>
                    <a href="<?= base_url('borrowings/return/' . $borrowing['id']) ?>" class="btn btn-success btn-pill px-4 shadow-sm" onclick="return confirm('Konfirmasi pengembalian buku?')">
                        <i class="bi bi-arrow-return-left me-2"></i>Kembalikan Buku
                    </a>
                    <?php endif; ?>
                    <a href="<?= base_url('borrowings/edit/' . $borrowing['id']) ?>" class="btn btn-warning btn-pill px-4">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data
                    </a>
                    <a href="<?= base_url('borrowings/delete/' . $borrowing['id']) ?>" class="btn btn-outline-danger btn-pill px-4" onclick="return confirm('Hapus data peminjaman ini?')">
                        <i class="bi bi-trash me-2"></i>Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
