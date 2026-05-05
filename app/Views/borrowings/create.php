<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-warning py-4 px-4 text-dark">
                <h4 class="mb-0 fw-bold"><i class="bi bi-journal-plus me-2"></i>Input Transaksi Peminjaman</h4>
                <p class="mb-0 small opacity-75">Catat aktivitas peminjaman buku oleh member perpustakaan.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('borrowings/store') ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Pilih Member</label>
                             <select name="member_id" class="form-select tom-select" required>
                                 <option value="">Cari & Pilih Member...</option>
                                 <?php foreach ($members as $m): ?>
                                     <option value="<?= $m['id'] ?>"><?= $m['name'] ?> (<?= $m['member_code'] ?>)</option>
                                 <?php endforeach; ?>
                             </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Pilih Koleksi Buku</label>
                             <select name="book_id" class="form-select tom-select" required>
                                 <option value="">Cari & Pilih Buku...</option>
                                 <?php foreach ($books as $b): ?>
                                     <option value="<?= $b['id'] ?>"><?= $b['title'] ?> (Stok: <?= $b['stock'] ?>)</option>
                                 <?php endforeach; ?>
                             </select>
                            <div class="form-text mt-1 small"><i class="bi bi-info-circle me-1"></i>Hanya buku dengan
                                stok tersedia yang dapat dipinjam.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tanggal Pinjam</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="bi bi-calendar-event text-muted"></i></span>
                                 <input type="date" name="borrow_date" id="borrow_date" class="form-control" value="<?= date('Y-m-d') ?>"
                                     required>
                             </div>
                         </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Batas Pengembalian
                                (Deadline)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i
                                        class="bi bi-calendar-check text-muted"></i></span>
                                 <input type="date" name="due_date" id="due_date" class="form-control"
                                     value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                             </div>
                            <div class="form-text mt-1 small">Default durasi: 7 hari kalender.</div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-warning btn-pill px-5 shadow-sm text-dark fw-bold">
                            <i class="bi bi-journal-check me-2"></i>Konfirmasi Peminjaman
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
         // Initialize Tom Select
         document.querySelectorAll('.tom-select').forEach((el) => {
             new TomSelect(el, {
                 create: false,
                 sortField: {
                     field: "text",
                     direction: "asc"
                 }
             });
         });
 
         // Date Validation
         const borrowDate = document.getElementById('borrow_date');
         const dueDate = document.getElementById('due_date');
 
         // Set min due date initially
         dueDate.min = borrowDate.value;
 
         borrowDate.addEventListener('change', function() {
             dueDate.min = this.value;
             if (dueDate.value < this.value) {
                 dueDate.value = this.value;
             }
         });
     });
 </script>
 <?= $this->endSection() ?>