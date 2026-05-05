<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card border-0 shadow-sm overflow-hidden text-dark">
            <div class="card-header bg-warning py-4 px-4 text-dark">
                <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Transaksi Peminjaman</h4>
                <p class="mb-0 small opacity-75">Perbarui informasi sirkulasi peminjaman buku.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('borrowings/update/' . $borrowing['id']) ?>" method="post">
                    <div class="row g-4 text-dark">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Member</label>
                            <select name="member_id" class="form-select tom-select" required>
                                <?php foreach ($members as $m): ?>
                                    <option value="<?= $m['id'] ?>" <?= $m['id'] == $borrowing['member_id'] ? 'selected' : '' ?>><?= $m['name'] ?> (<?= $m['member_code'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Buku</label>
                            <select name="book_id" class="form-select tom-select" required>
                                <?php foreach ($books as $b): ?>
                                    <option value="<?= $b['id'] ?>" <?= $b['id'] == $borrowing['book_id'] ? 'selected' : '' ?>><?= $b['title'] ?> (Stok: <?= $b['stock'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Pinjam</label>
                            <input type="date" name="borrow_date" id="borrow_date" class="form-control" value="<?= date('Y-m-d', strtotime($borrowing['borrow_date'])) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Batas Kembali</label>
                            <input type="date" name="due_date" id="due_date" class="form-control" value="<?= date('Y-m-d', strtotime($borrowing['due_date'])) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Aktu Kembali</label>
                            <input type="date" name="return_date" class="form-control" value="<?= $borrowing['return_date'] ? date('Y-m-d', strtotime($borrowing['return_date'])) : '' ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="borrowed" <?= $borrowing['status'] == 'borrowed' ? 'selected' : '' ?>>Dipinjam</option>
                                <option value="returned" <?= $borrowing['status'] == 'returned' ? 'selected' : '' ?>>Dikembalikan</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Denda (Rp)</label>
                            <input type="number" name="fine" class="form-control" value="<?= $borrowing['fine'] ?>" min="0">
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-warning btn-pill px-5 shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="<?= base_url('borrowings') ?>" class="btn btn-light btn-pill px-4">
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

        // Date Validation
        const borrowDate = document.getElementById('borrow_date');
        const dueDate = document.getElementById('due_date');

        borrowDate.addEventListener('change', function() {
            dueDate.min = this.value;
            if (dueDate.value < this.value) {
                dueDate.value = this.value;
            }
        });
    });
</script>
<?= $this->endSection() ?>
