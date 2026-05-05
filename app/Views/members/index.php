<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-5">
    <div class="col">
        <h2 class="mb-1">Manajemen Member</h2>
        <p class="text-muted mb-0">Kelola informasi dan status keanggotaan perpustakaan.</p>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('members/create') ?>" class="btn btn-success btn-pill shadow-sm">
            <i class="bi bi-person-plus me-2"></i>Tambah Member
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
                        <th class="py-3 border-0">Kode Member</th>
                        <th class="py-3 border-0">Nama Lengkap</th>
                        <th class="py-3 border-0">Kontak</th>
                        <th class="py-3 border-0 text-center">Status</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada member terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php $no = 1;
                    foreach ($members as $m): ?>
                        <tr>
                            <td class="px-4 py-3 text-muted"><?= $no++ ?></td>
                            <td class="py-3">
                                <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-3 fw-bold">
                                    <?= $m['member_code'] ?>
                                </span>
                            </td>
                            <td class="py-3 fw-bold text-dark"><?= $m['name'] ?></td>
                            <td class="py-3">
                                <div class="small fw-medium"><?= $m['email'] ?></div>
                                <small class="text-muted"><?= $m['phone'] ?></small>
                            </td>
                            <td class="py-3 text-center">
                                <?php if ($m['status'] == 'active'): ?>
                                    <span class="badge bg-success-subtle text-success badge-modern">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger badge-modern">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('members/show/' . $m['id']) ?>"><i
                                                    class="bi bi-eye me-2 text-info"></i>Detail</a></li>
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('members/edit/' . $m['id']) ?>"><i
                                                    class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                        <li>
                                            <hr class="dropdown-divider opacity-50">
                                        </li>
                                        <li><a class="dropdown-item py-2 text-danger"
                                                href="<?= base_url('members/delete/' . $m['id']) ?>"
                                                onclick="return confirm('Hapus member ini?')"><i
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