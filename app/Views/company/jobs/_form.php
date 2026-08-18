<?php
    $job = $job ?? [];
    $validation = $validation ?? session('validation');
?>

<style>
    .form-icon{left:1rem;top:50%;transform:translateY(-50%);z-index:4;color:#0d6efd}
    .textarea-icon{top:1.6rem;transform:none}
    .icon-field .form-control,
    .icon-field .form-select{padding-left:2.75rem}
    .icon-field label{padding-left:2.75rem}
    .required{color:#dc3545}
</style>

<?= csrf_field() ?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-briefcase form-icon position-absolute"></i>
            <input type="text" name="title" id="title" class="form-control rounded-4 <?= $validation && $validation->hasError('title') ? 'is-invalid' : '' ?>" placeholder="Title" value="<?= esc(old('title', $job['title'] ?? '')) ?>">
            <label for="title">Title <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('title')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('title')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-geo-alt form-icon position-absolute"></i>
            <input type="text" name="location" id="location" class="form-control rounded-4 <?= $validation && $validation->hasError('location') ? 'is-invalid' : '' ?>" placeholder="Location" value="<?= esc(old('location', $job['location'] ?? '')) ?>">
            <label for="location">Location <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('location')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('location')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-cash-stack form-icon position-absolute"></i>
            <input type="text" name="salary" id="salary" class="form-control rounded-4 <?= $validation && $validation->hasError('salary') ? 'is-invalid' : '' ?>" placeholder="Salary" value="<?= esc(old('salary', $job['salary'] ?? '')) ?>">
            <label for="salary">Salary <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('salary')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('salary')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-clock-history form-icon position-absolute"></i>
            <input type="text" name="experience" id="experience" class="form-control rounded-4 <?= $validation && $validation->hasError('experience') ? 'is-invalid' : '' ?>" placeholder="Experience" value="<?= esc(old('experience', $job['experience'] ?? '')) ?>">
            <label for="experience">Experience <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('experience')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('experience')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-layers form-icon position-absolute"></i>
            <select name="job_type" id="job_type" class="form-select rounded-4 <?= $validation && $validation->hasError('job_type') ? 'is-invalid' : '' ?>">
                <option value="">Select job type</option>
                <?php foreach ($jobTypes as $type): ?>
                    <option value="<?= esc($type) ?>" <?= old('job_type', $job['job_type'] ?? '') === $type ? 'selected' : '' ?>>
                        <?= esc($type) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="job_type">Job Type <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('job_type')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('job_type')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-tags form-icon position-absolute"></i>
            <input type="text" name="category" id="category" class="form-control rounded-4 <?= $validation && $validation->hasError('category') ? 'is-invalid' : '' ?>" placeholder="Category" value="<?= esc(old('category', $job['category'] ?? '')) ?>">
            <label for="category">Category <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('category')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('category')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-people form-icon position-absolute"></i>
            <input type="number" min="1" name="vacancies" id="vacancies" class="form-control rounded-4 <?= $validation && $validation->hasError('vacancies') ? 'is-invalid' : '' ?>" placeholder="Vacancies" value="<?= esc(old('vacancies', $job['vacancies'] ?? '')) ?>">
            <label for="vacancies">Vacancies <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('vacancies')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('vacancies')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-calendar-event form-icon position-absolute"></i>
            <input type="date" name="deadline" id="deadline" class="form-control rounded-4 <?= $validation && $validation->hasError('deadline') ? 'is-invalid' : '' ?>" placeholder="Deadline" value="<?= esc(old('deadline', $job['deadline'] ?? '')) ?>">
            <label for="deadline">Deadline <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('deadline')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('deadline')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-toggle-on form-icon position-absolute"></i>
            <select name="status" id="status" class="form-select rounded-4 <?= $validation && $validation->hasError('status') ? 'is-invalid' : '' ?>">
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= esc($status) ?>" <?= old('status', $job['status'] ?? 'Active') === $status ? 'selected' : '' ?>>
                        <?= esc($status) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="status">Status <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('status')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('status')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-tools form-icon textarea-icon position-absolute"></i>
            <textarea name="skills" id="skills" rows="3" class="form-control rounded-4 <?= $validation && $validation->hasError('skills') ? 'is-invalid' : '' ?>" placeholder="Skills" style="height:120px"><?= esc(old('skills', $job['skills'] ?? '')) ?></textarea>
            <label for="skills">Skills <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('skills')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('skills')) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating icon-field position-relative">
            <i class="bi bi-card-text form-icon textarea-icon position-absolute"></i>
            <textarea name="description" id="description" rows="6" class="form-control rounded-4 <?= $validation && $validation->hasError('description') ? 'is-invalid' : '' ?>" placeholder="Description" style="height:170px"><?= esc(old('description', $job['description'] ?? '')) ?></textarea>
            <label for="description">Description <span class="required">*</span></label>
            <?php if ($validation && $validation->hasError('description')): ?>
                <div class="invalid-feedback"><?= esc($validation->getError('description')) ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <button type="submit" class="btn btn-primary rounded-4 px-4 py-2 fw-semibold">
        <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
        <i class="bi bi-save me-1"></i>
        <span class="submit-text">Save Job</span>
    </button>
    <a href="/company/jobs" class="btn btn-outline-secondary rounded-4 px-4 py-2">
        <i class="bi bi-x-circle me-1"></i> Cancel
    </a>
</div>
