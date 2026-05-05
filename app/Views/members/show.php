<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-5 align-items-center">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item small"><a href="<?= base_url('members') ?>"
                        class="text-decoration-none">Daftar Member</a></li>
                <li class="breadcrumb-item active small" aria-current="page">Detail Profile</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0">Profile Member</h2>
    </div>
    <div class="col-auto">
        <a href="<?= base_url('members') ?>" class="btn btn-light btn-pill">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm text-center p-4">
            <div class="mb-4 mx-auto bg-primary-soft rounded-circle d-flex align-items-center justify-content-center"
                style="width: 150px; height: 150px;">
                <i class="bi bi-person text-primary" style="font-size: 5rem;"></i>
            </div>
            <h3 class="fw-bold mb-1"><?= $member['name'] ?></h3>
            <p class="text-muted fw-bold mb-3"><?= $member['member_code'] ?></p>
            <div>
                <?php if ($member['status'] == 'active'): ?>
                    <span class="badge bg-success-subtle text-success badge-modern px-4">STATUS: AKTIF</span>
                <?php else: ?>
                    <span class="badge bg-danger-subtle text-danger badge-modern px-4">STATUS: NON-AKTIF</span>
                <?php endif; ?>
            </div>
            <div class="mt-4 border-top pt-3">
                <small class="text-muted d-block mb-1">Bergabung Sejak</small>
                <span class="fw-bold"><?= date('d F Y', strtotime($member['created_at'])) ?></span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 px-lg-5">
                <h5 class="fw-bold mb-0 text-primary">Informasi Personal</h5>
            </div>
            <div class="card-body p-4 p-lg-5">
                <div class="row g-4 mb-5">
                    <div class="col-sm-6">
                        <label class="text-muted small text-uppercase fw-bold d-block mb-1">Alamat Email</label>
                        <div class="h6 fw-bold mb-0 text-dark"><?= $member['email'] ?></div>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small text-uppercase fw-bold d-block mb-1">Nomor Telepon</label>
                        <div class="h6 fw-bold mb-0 text-dark"><?= $member['phone'] ?></div>
                    </div>
                    <div class="col-md-12">
                        <label class="text-muted small text-uppercase fw-bold d-block mb-1">Alamat Lengkap</label>
                        <div class="h6 fw-bold mb-0 text-dark lh-base"><?= $member['address'] ?></div>
                    </div>
                </div>

                <div class="d-flex gap-2 border-top pt-4">
                    <a href="<?= base_url('members/edit/' . $member['id']) ?>"
                        class="btn btn-warning btn-pill px-5 shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i>Edit Profile
                    </a>
                    <button class="btn btn-outline-danger btn-pill px-4"
                        onclick="return confirm('Hapus member ini dari database?')">
                        <i class="bi bi-trash me-2"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>