<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-5">
    <div class="col">
        <h2 class="mb-1">Riwayat Pembayaran</h2>
        <p class="text-muted mb-0">Catatan transaksi keuangan dan denda perpustakaan.</p>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('payments/create') ?>" class="btn btn-success btn-pill shadow-sm">
            <i class="bi bi-wallet2 me-2"></i>Pembayaran Manual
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
                        <th class="py-3 border-0">Member / Buku</th>
                        <th class="py-3 border-0">Tanggal Bayar</th>
                        <th class="py-3 border-0">Detail Transaksi</th>
                        <th class="py-3 border-0">Jumlah</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-cash-stack fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php $no = 1;
                    foreach ($payments as $p): ?>
                        <tr>
                            <td class="px-4 py-3 text-muted"><?= $no++ ?></td>
                            <td class="py-3">
                                <?php if ($p['member_name']): ?>
                                    <div class="fw-bold text-dark"><?= $p['member_name'] ?></div>
                                    <small class="text-muted"><?= $p['book_title'] ?></small>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border fw-medium px-3 rounded-3">Umum / Manual</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 text-muted"><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
                            <td class="py-3">
                                <div class="mb-1">
                                    <span class="badge bg-info-subtle text-info badge-modern text-capitalize me-1">
                                        <?= $p['payment_type'] ?>
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary badge-modern text-uppercase">
                                        <?= $p['payment_method'] ?>
                                    </span>
                                </div>
                                <small class="text-muted italic"><?= $p['description'] ?: 'Tidak ada keterangan' ?></small>
                            </td>
                            <td class="py-3">
                                <span class="fw-bold text-success fs-5">Rp
                                    <?= number_format($p['amount'], 0, ',', '.') ?></span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('payments/show/' . $p['id']) ?>"><i
                                                    class="bi bi-eye me-2 text-info"></i>Detail</a></li>
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('payments/edit/' . $p['id']) ?>"><i
                                                    class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                        <li>
                                            <hr class="dropdown-divider opacity-50">
                                        </li>
                                        <li><a class="dropdown-item py-2 text-danger"
                                                href="<?= base_url('payments/delete/' . $p['id']) ?>"
                                                onclick="return confirm('Hapus data pembayaran ini?')"><i
                                                    class="bi bi-trash me-2"></i>Hapus</a></li>
                                    </ul>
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