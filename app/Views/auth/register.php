<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 160px);">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-primary py-5 text-center text-white">
                <div class="mb-3 mx-auto bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-person-plus text-white" style="font-size: 2.5rem;"></i>
                </div>
                <h2 class="fw-bold mb-1">Daftar Akun Baru</h2>
                <p class="mb-0 small opacity-75">Silakan isi formulir di bawah untuk bergabung.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register/store') ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Username</label>
                            <input type="text" name="username" class="form-control px-3"
                                value="<?= set_value('username') ?>" placeholder="Pilih ID pengguna..." required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Email Aktif</label>
                            <input type="email" name="email" class="form-control px-3" value="<?= set_value('email') ?>"
                                placeholder="alamat@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Password</label>
                            <input type="password" name="password" class="form-control px-3" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Konfirmasi</label>
                            <input type="password" name="confpassword" class="form-control px-3" required>
                        </div>
                    </div>

                    <div class="mt-5 d-grid">
                        <button type="submit" class="btn btn-primary btn-pill py-3 fw-bold shadow-sm">
                            Buat Akun Sekarang
                        </button>
                    </div>
                </form>

                <div class="text-center mt-5">
                    <p class="mb-0 text-muted small">Sudah memiliki akun? <a href="<?= base_url('login') ?>"
                            class="text-primary fw-bold text-decoration-none">Masuk ke Dashboard</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>