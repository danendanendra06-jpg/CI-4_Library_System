<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-5">
    <div class="col">
        <h2 class="mb-1">Transaksi Peminjaman</h2>
        <p class="text-muted mb-0">Monitor dan kelola sirkulasi peminjaman buku.</p>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('borrowings/create') ?>" class="btn btn-warning btn-pill shadow-sm text-dark fw-bold">
            <i class="bi bi-journal-plus me-2"></i>Pinjam Buku
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 border-0" width="80">No</th>
                        <th class="py-3 border-0">Member</th>
                        <th class="py-3 border-0">Buku</th>
                        <th class="py-3 border-0">Tanggal Pinjam</th>
                        <th class="py-3 border-0">Status / Tempo</th>
                        <th class="py-3 border-0">Denda</th>
                        <th class="px-4 py-3 border-0 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($borrowings)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada transaksi peminjaman.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php $no = 1;
                    foreach ($borrowings as $b): ?>
                        <tr>
                            <td class="px-4 py-3 text-muted"><?= $no++ ?></td>
                            <td class="py-3">
                                <div class="fw-bold text-dark"><?= $b['member_name'] ?></div>
                                <small class="text-muted"><?= $b['member_code'] ?></small>
                            </td>
                            <td class="py-3 fw-semibold text-primary"><?= $b['book_title'] ?></td>
                            <td class="py-3 text-muted"><?= date('d M Y', strtotime($b['borrow_date'])) ?></td>
                            <td class="py-3">
                                <?php if ($b['status'] == 'borrowed'): ?>
                                    <div class="badge-modern bg-warning-subtle text-dark mb-1 d-inline-block">Dipinjam</div>
                                    <div class="small text-danger fw-bold">Tempo:
                                        <?= date('d/m/y', strtotime($b['due_date'])) ?>
                                    </div>
                                <?php else: ?>
                                    <div class="badge-modern bg-success-subtle text-success mb-1 d-inline-block">Dikembalikan
                                    </div>
                                    <div class="small text-muted">Tgl: <?= date('d/m/y', strtotime($b['return_date'])) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="py-3">
                                <?php if ($b['fine'] > 0): ?>
                                    <span class="text-danger fw-bold">Rp <?= number_format($b['fine'], 0, ',', '.') ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                             <td class="px-4 py-3 text-center">
                                 <div class="d-flex justify-content-center align-items-center gap-2">
                                     <?php if ($b['status'] == 'borrowed'): ?>
                                         <a href="<?= base_url('borrowings/return/' . $b['id']) ?>"
                                             class="btn btn-sm btn-outline-success btn-pill"
                                             onclick="return confirm('Konfirmasi pengembalian buku?')">
                                             <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                                         </a>
                                     <?php else: ?>
                                         <?php if ($b['fine'] > 0): ?>
                                             <a href="<?= base_url('payments/create/' . $b['id']) ?>"
                                                 class="btn btn-sm btn-danger btn-pill">
                                                 <i class="bi bi-cash me-1"></i>Bayar Denda
                                             </a>
                                         <?php else: ?>
                                             <span class="text-muted small"><i class="bi bi-check-all me-1"></i>Selesai</span>
                                         <?php endif; ?>
                                     <?php endif; ?>

                                     <div class="dropdown">
                                         <button class="btn btn-light btn-sm rounded-circle" type="button"
                                             data-bs-toggle="dropdown">
                                             <i class="bi bi-three-dots-vertical"></i>
                                         </button>
                                         <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                             <li><a class="dropdown-item py-2"
                                                     href="<?= base_url('borrowings/show/' . $b['id']) ?>"><i
                                                         class="bi bi-eye me-2 text-info"></i>Detail</a></li>
                                             <li><a class="dropdown-item py-2"
                                                     href="<?= base_url('borrowings/edit/' . $b['id']) ?>"><i
                                                         class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                             <li>
                                                 <hr class="dropdown-divider opacity-50">
                                             </li>
                                             <li><a class="dropdown-item py-2 text-danger"
                                                     href="<?= base_url('borrowings/delete/' . $b['id']) ?>"
                                                     onclick="return confirm('Hapus data peminjaman ini?')"><i
                                                         class="bi bi-trash me-2"></i>Hapus</a></li>
                                         </ul>
                                     </div>
                                 </div>
                             </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>