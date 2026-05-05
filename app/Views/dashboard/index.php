<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-5 align-items-center">
    <div class="col-md-6">
        <h2 class="mb-1">Dashboard</h2>
        <p class="text-muted mb-0">
            <?= session()->get('logged_in') ? 'Selamat datang kembali, <strong>' . session()->get('username') . '</strong>!' : 'Selamat datang di Sistem Informasi Perpustakaan LibraQuest.' ?>
        </p>
    </div>
    <?php if (!session()->get('logged_in')): ?>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="<?= base_url('login') ?>" class="btn btn-primary btn-pill shadow-sm">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Quick Search Section -->
<div class="card border-0 shadow-sm mb-5 overflow-hidden">
    <div class="card-body p-4 p-lg-5 bg-primary bg-opacity-10">
        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <h4 class="fw-bold mb-1">Pencarian Cepat</h4>
                <p class="text-muted small mb-0">Temukan koleksi buku atau data member secara instan.</p>
            </div>
            <div class="col-lg-8">
                <form action="<?= base_url('dashboard') ?>" method="get" class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search_book" class="form-control border-start-0" placeholder="Cari judul buku..." value="<?= esc($search_book) ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person-search text-muted"></i></span>
                            <input type="text" name="search_member" class="form-control border-start-0" placeholder="Cari nama member..." value="<?= esc($search_member) ?>">
                        </div>
                    </div>
                    <div class="col-12 mt-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-pill px-4">Terapkan Filter</button>
                        <?php if ($search_book || $search_member): ?>
                            <a href="<?= base_url('dashboard') ?>" class="btn btn-light btn-pill px-4">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Stat Cards -->
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar bg-primary-soft text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-book fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Buku</div>
                        <h3 class="mb-0 fw-bold"><?= $total_books ?></h3>
                    </div>
                </div>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('books') ?>" class="text-decoration-none small fw-semibold text-primary">
                        Lihat Koleksi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar bg-primary-soft text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Member</div>
                        <h3 class="mb-0 fw-bold"><?= $total_members ?></h3>
                    </div>
                </div>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('members') ?>" class="text-decoration-none small fw-semibold text-primary">
                        Kelola Member <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar bg-primary-soft text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-arrow-left-right fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Peminjaman Aktif</div>
                        <h3 class="mb-0 fw-bold"><?= $active_borrowings ?></h3>
                    </div>
                </div>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('borrowings') ?>" class="text-decoration-none small fw-semibold text-primary">
                        Lihat Transaksi <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar bg-primary-soft text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-tags fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Kategori</div>
                        <h3 class="mb-0 fw-bold"><?= $total_categories ?></h3>
                    </div>
                </div>
                <?php if (session()->get('logged_in')): ?>
                    <a href="<?= base_url('categories') ?>" class="text-decoration-none small fw-semibold text-primary">
                        Lihat Kategori <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Stok Buku -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Buku <?= $search_book ? '(Hasil Pencarian)' : '' ?></h5>
                <?php if ($search_book): ?>
                    <span class="badge bg-primary px-3 rounded-pill"><?= count($status_books) ?> Ditemukan</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 border-0">Judul Buku</th>
                                <th class="text-center py-3 border-0">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (empty($status_books)): ?>
                                <tr><td colspan="2" class="text-center py-4 text-muted small">Tidak ada data ditemukan.</td></tr>
                            <?php else: ?>
                                <?php foreach($status_books as $book): ?>
                                <tr>
                                    <td class="px-4 py-3 fw-medium">
                                        <?= $search_book ? str_replace(esc($search_book), '<mark class="p-0 bg-warning text-dark">'.esc($search_book).'</mark>', esc($book['title'])) : esc($book['title']) ?>
                                    </td>
                                    <td class="text-center py-3">
                                        <span class="badge <?= $book['stock'] < 5 ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' ?> badge-modern">
                                            <?= $book['stock'] ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (session()->get('logged_in')): ?>
            <div class="card-footer bg-transparent border-0 py-3 text-center">
                <a href="<?= base_url('books') ?>" class="text-decoration-none small fw-semibold">Lihat Semua Buku Koleksi</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status Member -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Member <?= $search_member ? '(Hasil Pencarian)' : '' ?></h5>
                <?php if ($search_member): ?>
                    <span class="badge bg-primary px-3 rounded-pill"><?= count($status_members) ?> Ditemukan</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 border-0">Member</th>
                                <th class="py-3 border-0 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            <?php if (empty($status_members)): ?>
                                <tr><td colspan="2" class="text-center py-4 text-muted small">Tidak ada data ditemukan.</td></tr>
                            <?php else: ?>
                                <?php foreach ($status_members as $member): ?>
                                    <tr>
                                        <td class="px-4 py-3 fw-medium">
                                            <?= $search_member ? str_replace(esc($search_member), '<mark class="p-0 bg-warning text-dark">'.esc($search_member).'</mark>', esc($member['name'])) : esc($member['name']) ?>
                                        </td>
                                        <td class="text-center py-3">
                                            <?php if ($member['status'] == 'active'): ?>
                                                <span class="badge bg-success-subtle text-success badge-modern">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger badge-modern">Non-Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (session()->get('logged_in')): ?>
            <div class="card-footer bg-transparent border-0 py-3 text-center">
                <a href="<?= base_url('members') ?>" class="text-decoration-none small fw-semibold">Kelola Member Perpustakaan</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
