<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-primary py-4 px-4 text-white">
                <h4 class="mb-0 lib-heading"><i class="bi bi-plus-circle me-2"></i>Tambah Koleksi Buku</h4>
                <p class="mb-0 small opacity-75">Lengkapi formulir di bawah ini untuk menambahkan buku baru ke sistem.
                </p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('books/store') ?>" method="post" enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Judul Utama Buku</label>
                            <input type="text" name="title" class="form-control form-control-lg"
                                placeholder="Masukkan judul buku..." required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Kategori Koleksi</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Penulis / Nama
                                Pengarang</label>
                            <input type="text" name="author" class="form-control" placeholder="Nama penulis..."
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Penerbit</label>
                            <input type="text" name="publisher" class="form-control" placeholder="Nama penerbit..."
                                required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Tahun Terbit</label>
                            <input type="number" min="1900" max="<?= date('Y') ?>" name="year"
                                class="form-control text-center" value="<?= date('Y') ?>" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Stok Awal</label>
                            <input type="number" min="0" name="stock" class="form-control text-center" value="1"
                                required>
                        </div>

                        <div class="col-md-12">
                            <div class="bg-light p-4 rounded-4 border-0">
                                <label class="form-label small fw-bold text-muted text-uppercase mb-3">Metadata Tambahan (Opsional)</label>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                            <span class="input-group-text bg-white border-0 px-3">
                                                <i class="bi bi-upc-scan text-primary"></i>
                                            </span>
                                            <input type="text" name="isbn" class="form-control border-0 py-2" 
                                                placeholder="Nomor ISBN (e.g. 978-x...)">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                            <span class="input-group-text bg-white border-0 px-3">
                                                <i class="bi bi-image text-primary"></i>
                                            </span>
                                            <input type="file" name="image" class="form-control border-0 py-2" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Sinopsis atau Deskripsi
                                Buku</label>
                            <textarea name="description" class="form-control" rows="5"
                                placeholder="Berikan ringkasan singkat mengenai isi buku ini..."></textarea>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-pill px-5 shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i>Simpan Koleksi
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