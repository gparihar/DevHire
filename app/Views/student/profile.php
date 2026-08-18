<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<style>
    .profile-card{border:0;border-radius:1.5rem;box-shadow:0 1rem 2.5rem rgba(15,23,42,.1)}
    .form-icon{left:1rem;top:50%;transform:translateY(-50%);z-index:4;color:#0d6efd}
    .textarea-icon{top:1.6rem;transform:none}
    .icon-field .form-control{padding-left:2.75rem}
    .icon-field label{padding-left:2.75rem}
    .required{color:#dc3545}
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Student Profile</h2>
            <p class="text-muted mb-0">Keep your contact details, skills, and resume ready for applications.</p>
        </div>
        <a href="/student/dashboard" class="btn btn-outline-secondary rounded-4">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <?php if (session('success')): ?>
        <div class="alert alert-success rounded-4 d-flex align-items-center gap-2">
            <i class="bi bi-check-circle"></i>
            <span><?= esc(session('success')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session('error')): ?>
        <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-circle"></i>
            <span><?= esc(session('error')) ?></span>
        </div>
    <?php endif; ?>

    <div class="card profile-card">
        <div class="card-body p-4 p-md-5">
            <form action="/student/profile" method="post" enctype="multipart/form-data" onsubmit="this.querySelector('.spinner-border').classList.remove('d-none'); this.querySelector('.submit-text').textContent='Saving...';">
                <?= csrf_field() ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-person form-icon position-absolute"></i>
                            <input type="text" class="form-control rounded-4 bg-light" id="name" value="<?= esc(session('name') ?? '') ?>" readonly>
                            <label for="name">Full Name</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-envelope form-icon position-absolute"></i>
                            <input type="email" class="form-control rounded-4 bg-light" id="email" value="<?= esc(session('email') ?? '') ?>" readonly>
                            <label for="email">Email Address</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-telephone form-icon position-absolute"></i>
                            <input type="text" name="phone" id="phone" class="form-control rounded-4" placeholder="Phone" value="<?= esc($profile['phone'] ?? '') ?>">
                            <label for="phone">Phone</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-geo-alt form-icon textarea-icon position-absolute"></i>
                            <textarea name="address" id="address" rows="4" class="form-control rounded-4" placeholder="Address" style="height:120px"><?= esc($profile['address'] ?? '') ?></textarea>
                            <label for="address">Address</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-tools form-icon textarea-icon position-absolute"></i>
                            <textarea name="skills" id="skills" rows="4" class="form-control rounded-4" placeholder="Skills" style="height:120px"><?= esc($profile['skills'] ?? '') ?></textarea>
                            <label for="skills">Skills</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-card-text form-icon textarea-icon position-absolute"></i>
                            <textarea name="bio" id="bio" rows="4" class="form-control rounded-4" placeholder="Bio" style="height:140px"><?= esc($profile['bio'] ?? '') ?></textarea>
                            <label for="bio">Bio</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Upload Resume (PDF)</label>
                        <div class="input-group">
                            <span class="input-group-text rounded-start-4 bg-white text-primary"><i class="bi bi-file-earmark-pdf"></i></span>
                            <input type="file" name="resume" class="form-control rounded-end-4" accept=".pdf">
                        </div>

                        <?php if (!empty($profile['resume'])): ?>
                            <div class="mt-3">
                                <a href="<?= base_url($profile['resume']) ?>" target="_blank" class="btn btn-success btn-sm rounded-4">
                                    <i class="bi bi-eye me-1"></i> View Current Resume
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary rounded-4 px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
                        <i class="bi bi-save me-1"></i>
                        <span class="submit-text">Save Profile</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
