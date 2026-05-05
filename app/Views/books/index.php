<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row align-items-center mb-5">
    <div class="col">
        <h2 class="mb-1">Koleksi Buku</h2>
        <p class="text-muted mb-0">Kelola dan lihat semua koleksi buku yang tersedia.</p>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('books/create') ?>" class="btn btn-primary btn-pill shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>Tambah Buku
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
                        <th class="py-3 border-0">Informasi Buku</th>
                        <th class="py-3 border-0">Kategori</th>
                        <th class="py-3 border-0">Penulis</th>
                        <th class="py-3 border-0 text-center">Stok</th>
                        <th class="px-4 py-3 border-0 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (empty($books)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                                Belum ada koleksi buku terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php $no = 1;
                    foreach ($books as $book): ?>
                        <tr>
                            <td class="px-4 py-3 text-muted"><?= $no++ ?></td>
                            <td class="py-3">
                                <div class="fw-bold text-dark"><?= $book['title'] ?></div>
                                <small class="text-muted">ISBN: <?= $book['isbn'] ?: 'N/A' ?></small>
                            </td>
                            <td class="py-3">
                                <span
                                    class="badge bg-secondary-subtle text-secondary badge-modern"><?= $book['category_name'] ?></span>
                            </td>
                            <td class="py-3 text-muted"><?= $book['author'] ?></td>
                            <td class="py-3 text-center">
                                <span
                                    class="badge <?= $book['stock'] > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> badge-modern">
                                    <?= $book['stock'] ?> Tersedia
                                </span>
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" type="button"
                                        data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('books/show/' . $book['id']) ?>"><i
                                                    class="bi bi-eye me-2 text-info"></i>Detail</a></li>
                                        <li><a class="dropdown-item py-2"
                                                href="<?= base_url('books/edit/' . $book['id']) ?>"><i
                                                    class="bi bi-pencil me-2 text-warning"></i>Edit</a></li>
                                        <li>
                                            <hr class="dropdown-divider opacity-50">
                                        </li>
                                        <li><a class="dropdown-item py-2 text-danger"
                                                href="<?= base_url('books/delete/' . $book['id']) ?>"
                                                onclick="return confirm('Hapus buku ini?')"><i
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