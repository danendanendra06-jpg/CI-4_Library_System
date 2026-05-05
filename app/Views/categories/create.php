<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-info py-4 px-4 text-white">
                <h4 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Kategori</h4>
                <p class="mb-0 small opacity-75">Kelompokkan koleksi buku perpustakaan Anda.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('categories/store') ?>" method="post">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Nama Kategori</label>
                        <input type="text" name="name" class="form-control"
                            placeholder="Contoh: Novel, Sains, Sejarah..." required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="3"
                            placeholder="Jelaskan cakupan kategori ini..."></textarea>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-info btn-pill px-5 shadow-sm text-white">
                            <i class="bi bi-save me-2"></i>Simpan Kategori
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