<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<?php $validation = $validation ?? session('validation'); ?>

<style>
    .form-card{border:0;border-radius:1.5rem;box-shadow:0 1rem 2.5rem rgba(15,23,42,.1)}
    .form-icon{left:1rem;top:50%;transform:translateY(-50%);z-index:4;color:#0d6efd}
    .textarea-icon{top:1.6rem;transform:none}
    .icon-field .form-control{padding-left:2.75rem}
    .icon-field label{padding-left:2.75rem}
    .required{color:#dc3545}
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Company Profile</h2>
            <p class="text-muted mb-0">This information appears with your job posts.</p>
        </div>

        <a href="/company/dashboard" class="btn btn-outline-secondary rounded-4">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <?php if ($validation): ?>
        <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-circle"></i>
            <span>Please fix the highlighted fields and try again.</span>
        </div>
    <?php endif; ?>

    <div class="card form-card">
        <div class="card-body p-4 p-md-5">
            <form action="/company/profile" method="post" enctype="multipart/form-data" onsubmit="this.querySelector('.spinner-border').classList.remove('d-none'); this.querySelector('.submit-text').textContent='Saving...';">
                <?= csrf_field() ?>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-building form-icon position-absolute"></i>
                            <input type="text" name="company_name" id="company_name" class="form-control rounded-4 <?= $validation && $validation->hasError('company_name') ? 'is-invalid' : '' ?>" placeholder="Company Name" value="<?= esc(old('company_name', $profile['company_name'] ?? '')) ?>">
                            <label for="company_name">Company Name <span class="required">*</span></label>
                            <?php if ($validation && $validation->hasError('company_name')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('company_name')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Logo Upload</label>
                        <div class="input-group">
                            <span class="input-group-text rounded-start-4 bg-white text-primary"><i class="bi bi-image"></i></span>
                            <input type="file" name="logo" class="form-control rounded-end-4 <?= $validation && $validation->hasError('logo') ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png,.webp">
                            <?php if ($validation && $validation->hasError('logo')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('logo')) ?></div>
                            <?php endif; ?>
                        </div>
                        <?php if (! empty($profile['logo'])): ?>
                            <img src="<?= base_url($profile['logo']) ?>" alt="Company logo" class="brand-logo mt-3">
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-globe form-icon position-absolute"></i>
                            <input type="url" name="website" id="website" class="form-control rounded-4 <?= $validation && $validation->hasError('website') ? 'is-invalid' : '' ?>" placeholder="Website" value="<?= esc(old('website', $profile['website'] ?? '')) ?>">
                            <label for="website">Website</label>
                            <?php if ($validation && $validation->hasError('website')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('website')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-diagram-3 form-icon position-absolute"></i>
                            <input type="text" name="industry" id="industry" class="form-control rounded-4 <?= $validation && $validation->hasError('industry') ? 'is-invalid' : '' ?>" placeholder="Industry" value="<?= esc(old('industry', $profile['industry'] ?? '')) ?>">
                            <label for="industry">Industry</label>
                            <?php if ($validation && $validation->hasError('industry')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('industry')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-geo-alt form-icon position-absolute"></i>
                            <input type="text" name="location" id="location" class="form-control rounded-4 <?= $validation && $validation->hasError('location') ? 'is-invalid' : '' ?>" placeholder="Location" value="<?= esc(old('location', $profile['location'] ?? '')) ?>">
                            <label for="location">Location</label>
                            <?php if ($validation && $validation->hasError('location')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('location')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-floating icon-field position-relative">
                            <i class="bi bi-card-text form-icon textarea-icon position-absolute"></i>
                            <textarea name="description" id="description" rows="5" class="form-control rounded-4 <?= $validation && $validation->hasError('description') ? 'is-invalid' : '' ?>" placeholder="Description" style="height:150px"><?= esc(old('description', $profile['description'] ?? '')) ?></textarea>
                            <label for="description">Description</label>
                            <?php if ($validation && $validation->hasError('description')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('description')) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary rounded-4 px-4 py-2 fw-semibold">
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
