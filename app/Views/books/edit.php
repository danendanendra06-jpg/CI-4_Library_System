<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-warning py-4 px-4 text-dark">
                <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Buku</h4>
                <p class="mb-0 small opacity-75">Perbarui informasi detail koleksi buku perpustakaan.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('books/update/' . $book['id']) ?>" method="post"
                    enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Judul Utama</label>
                            <input type="text" name="title" class="form-control" value="<?= $book['title'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $book['category_id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Penulis /
                                Pengarang</label>
                            <input type="text" name="author" class="form-control" value="<?= $book['author'] ?>"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Penerbit</label>
                            <input type="text" name="publisher" class="form-control" value="<?= $book['publisher'] ?>"
                                required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tahun Terbit</label>
                            <input type="number" min="1900" max="<?= date('Y') ?>" name="year" class="form-control"
                                value="<?= $book['year'] ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Stok</label>
                            <input type="number" min="0" name="stock" class="form-control" value="<?= $book['stock'] ?>"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">ISBN</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text bg-white border-0 px-3">
                                    <i class="bi bi-upc-scan text-primary"></i>
                                </span>
                                <input type="text" name="isbn" class="form-control border-0 py-2" value="<?= $book['isbn'] ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Sampul Buku</label>
                            <div class="d-flex align-items-center gap-3">
                                <img src="<?= base_url('uploads/books/' . ($book['image'] ?? 'default.jpg')) ?>"
                                    alt="Current Cover" class="rounded-3 shadow-sm border-0"
                                    style="width: 55px; height: 75px; object-fit: cover;">
                                <div class="flex-grow-1">
                                    <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text bg-white border-0 px-3">
                                            <i class="bi bi-image text-primary"></i>
                                        </span>
                                        <input type="file" name="image" class="form-control border-0 py-2" accept="image/*">
                                    </div>
                                    <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">Opsional. JPG, PNG, WEBP.</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Sinopsis /
                                Ringkasan</label>
                            <textarea name="description" class="form-control"
                                rows="4"><?= $book['description'] ?></textarea>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-warning btn-pill px-5 shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
                        </button>
                        <a href="<?= base_url('books') ?>" class="btn btn-light btn-pill px-4">
                            Batalkan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>