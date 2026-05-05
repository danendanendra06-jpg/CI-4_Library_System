<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-success py-4 px-4 text-white">
                <h4 class="mb-0 lib-heading"><i class="bi bi-person-plus me-2"></i>Registrasi Member Baru</h4>
                <p class="mb-0 small opacity-75">Daftarkan anggota perpustakaan baru ke dalam sistem.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('members/store') ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold text-muted text-uppercase">Kode Identitas</label>
                            <input type="text" name="member_code" class="form-control fw-bold text-primary"
                                placeholder="MBR-XXX" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                placeholder="Nama lengkap sesuai identitas..." required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0"
                                    placeholder="example@email.com" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nomor Telepon / WA</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i
                                        class="bi bi-telephone text-muted"></i></span>
                                <input type="text" name="phone" class="form-control border-start-0"
                                    placeholder="08xxxxxxxxxx" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Alamat Tinggal</label>
                            <textarea name="address" class="form-control" rows="3"
                                placeholder="Alamat lengkap domisili..." required></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Status Awal</label>
                            <select name="status" class="form-select">
                                <option value="active">Aktif (Dapat meminjam)</option>
                                <option value="inactive">Non-Aktif (Ditangguhkan)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex gap-2">
                        <button type="submit" class="btn btn-success btn-pill px-5 shadow-sm">
                            <i class="bi bi-person-check me-2"></i>Daftarkan Member
                        </button>
                        <a href="<?= base_url('members') ?>" class="btn btn-light btn-pill px-4">
                            Batalkan
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>