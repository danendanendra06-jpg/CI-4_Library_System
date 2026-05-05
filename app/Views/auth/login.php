<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center align-items-center min-vh-75">
    <div class="col-md-5">
        <div class="card border-0 shadow-lg mt-5 overflow-hidden">
            <div class="card-body p-0">
                <div class="row g-0">
                    <div class="col-12 p-5">
                        <div class="text-center mb-5">
                            <div class="avatar bg-primary-soft d-inline-flex align-items-center justify-content-center rounded-circle mb-4"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-person-lock text-primary fs-1"></i>
                            </div>
                            <h2 class="fw-bold lib-heading">Portal Perpustakaan</h2>
                            <p class="text-muted">Gunakan akun Anda untuk masuk ke sistem</p>
                        </div>

                        <?php if (session()->getFlashdata('msg')): ?>
                            <div class="alert alert-danger border-0 shadow-sm small mb-4">
                                <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('msg') ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('login/auth') ?>" method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold text-muted text-uppercase">Email
                                    Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control border-start-0" id="email"
                                        placeholder="name@example.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="password"
                                        class="form-label small fw-bold text-muted text-uppercase mb-0">Password</label>
                                    <a href="<?= base_url('forgot-password') ?>" class="text-decoration-none small">Lupa
                                        Kata Sandi?</a>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="bi bi-shield-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control border-start-0"
                                        id="password" placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg btn-pill py-3">
                                    Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-5">
                            <p class="mb-0 text-muted small">Belum terdaftar? <a href="<?= base_url('register') ?>"
                                    class="text-primary fw-bold text-decoration-none">Buat Akun </a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="<?= base_url() ?>" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>