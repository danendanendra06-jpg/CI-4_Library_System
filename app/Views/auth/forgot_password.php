<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 160px);">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-light py-5 text-center">
                <div class="mb-3 mx-auto bg-primary-soft rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 80px; height: 80px;">
                    <i class="bi bi-key text-primary" style="font-size: 2.5rem;"></i>
                </div>
                <h2 class="fw-bold mb-1">Lupa Password</h2>
                <p class="mb-0 small text-muted">Kami akan mengirimkan instruksi ke email Anda.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <?php if (session()->getFlashdata('msg')): ?>
                    <div class="alert alert-info border-0 shadow-sm mb-4">
                        <?= session()->getFlashdata('msg') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('forgot-password/request') ?>" method="post">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Email Terdaftar</label>
                        <input type="email" name="email" class="form-control px-3" placeholder="Masukkan email Anda..."
                            required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-pill py-3 fw-bold shadow-sm">
                            Kirim Instruksi Reset
                        </button>
                    </div>
                </form>

                <div class="text-center mt-5">
                    <a href="<?= base_url('login') ?>" class="text-decoration-none small text-muted fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>