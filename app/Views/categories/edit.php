<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-warning py-4 px-4 text-dark">
                <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Kategori</h4>
                <p class="mb-0 small opacity-75">Perbarui informasi klasifikasi buku.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('categories/update/' . $category['id']) ?>" method="post">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nama Kategori</label>
                        <input type="text" name="name" class="form-control" value="<?= $category['name'] ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Deskripsi Kategori</label>
                        <textarea name="description" class="form-control"
                            rows="3"><?= $category['description'] ?></textarea>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-warning btn-pill px-5 shadow-sm">
                            <i class="bi bi-arrow-repeat me-2"></i>Update Kategori
                        </button>
                        <a href="<?= base_url('categories') ?>" class="btn btn-light btn-pill px-4">
                            Batalkan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>