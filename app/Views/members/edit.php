<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-warning py-4 px-4 text-dark text-center">
                <h4 class="mb-0 fw-bold"><i class="bi bi-person-gear me-2"></i>Edit Profile Member</h4>
                <p class="mb-0 small opacity-75">Perbarui informasi keanggotaan perpustakaan.</p>
            </div>
            <div class="card-body p-4 p-lg-5">
                <form action="<?= base_url('members/update/' . $member['id']) ?>" method="post">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Kode Identitas</label>
                            <input type="text" name="member_code" class="form-control"
                                value="<?= $member['member_code'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Status Akun</label>
                            <select name="status" class="form-select">
                                <option value="active" <?= $member['status'] == 'active' ? 'selected' : '' ?>>Aktif /
                                    Terverifikasi</option>
                                <option value="inactive" <?= $member['status'] == 'inactive' ? 'selected' : '' ?>>Non-Aktif
                                    / Ditangguhkan</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= $member['name'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="<?= $member['email'] ?>"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted text-uppercase">Nomor Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= $member['phone'] ?>"
                                required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted text-uppercase">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3"
                                required><?= $member['address'] ?></textarea>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top d-flex justify-content-center gap-2">
                        <button type="submit" class="btn btn-warning btn-pill px-5 shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Perubahan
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