<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-5 align-items-center">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item small"><a href="<?= base_url('books') ?>"
                        class="text-decoration-none">Koleksi Buku</a></li>
                <li class="breadcrumb-item active small" aria-current="page">Detail Data</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0">Informasi Buku</h2>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('books') ?>" class="btn btn-light btn-pill">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
            <div class="card-body p-3">
                <img src="<?= base_url('uploads/books/' . ($book['image'] ?? 'default.jpg')) ?>"
                    alt="<?= $book['title'] ?>" class="w-100 rounded-3 shadow-sm mb-3">
                <div class="text-center">
                    <span class="badge bg-primary-subtle text-primary badge-modern w-100 py-3 fs-6">
                        <?= $book['stock'] ?> Buku Tersedia
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-4">
                    <span
                        class="badge bg-secondary-subtle text-secondary badge-modern mb-2"><?= $book['category_name'] ?></span>
                    <h1 class="display-6 fw-bold text-dark mb-2"><?= $book['title'] ?></h1>
                    <p class="fs-4 text-muted mb-0">Oleh <span class="text-dark fw-bold"><?= $book['author'] ?></span>
                    </p>
                </div>

                <div class="row g-4 py-4 border-top border-bottom my-5">
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.7rem;">Penerbit</small>
                            <span class="text-dark fw-bold"><?= $book['publisher'] ?></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.7rem;">Tahun Terbit</small>
                            <span class="text-dark fw-bold"><?= $book['year'] ?></span>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-light rounded-4">
                            <small class="text-muted d-block text-uppercase fw-bold mb-1"
                                style="font-size: 0.7rem;">ISBN / Identitas</small>
                            <span class="text-dark fw-bold"><?= $book['isbn'] ?: 'N/A' ?></span>
                        </div>
                    </div>
                </div>

                <div class="mb-5">
                    <h5 class="fw-bold mb-3"><i class="bi bi-justify-left me-2 text-primary"></i>Ringkasan & Detail</h5>
                    <div class="text-muted lh-lg fs-6">
                        <?= $book['description'] ?: 'Tidak ada sinopsis atau deskripsi tambahan untuk buku ini.' ?>
                    </div>
                </div>

                <div class="d-flex gap-2 border-top pt-4">
                    <a href="<?= base_url('books/edit/' . $book['id']) ?>"
                        class="btn btn-warning btn-pill px-5 shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data
                    </a>
                    <button class="btn btn-outline-danger btn-pill px-4"
                        onclick="return confirm('Hapus buku ini dari database?')">
                        <i class="bi bi-trash me-2"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>