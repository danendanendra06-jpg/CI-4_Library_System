<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-5">
    <div class="col">
        <h2 class="mb-1">Kategori Buku</h2>
        <p class="text-muted mb-0">Kelola klasifikasi koleksi buku perpustakaan.</p>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('categories/create') ?>" class="btn btn-info btn-pill shadow-sm text-white">
            <i class="bi bi-tag-fill me-2"></i>Tambah Kategori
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
                        <th class="py-3 border-0">Nama Kategori</th>
                        <th class="py-3 border-0">Deskripsi</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-tags fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada kategori terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php $no = 1;
                    foreach ($categories as $cat): ?>
                        <tr>
                            <td class="px-4 py-3 text-muted"><?= $no++ ?></td>
                            <td class="py-3 fw-bold text-dark"><?= $cat['name'] ?></td>
                            <td class="py-3 text-muted">
                                <?= $cat['description'] ?: '<span class="opacity-50 italic">Tidak ada deskripsi</span>' ?>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('categories/edit/' . $cat['id']) ?>"><i
                                                    class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                        <li>
                                            <hr class="dropdown-divider opacity-50">
                                        </li>
                                        <li><a class="dropdown-item py-2 text-danger"
                                                href="<?= base_url('categories/delete/' . $cat['id']) ?>"
                                                onclick="return confirm('Hapus kategori ini?')"><i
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