<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<style>
    .resume-card{border:0;border-radius:1.5rem;box-shadow:0 1rem 2.5rem rgba(15,23,42,.1)}
    .resume-status{padding:2rem;text-align:center}
    .resume-actions{padding:2rem}
    .icon-large{font-size:3rem;color:#0d6efd}
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Resume</h2>
            <p class="text-muted mb-0">View and manage your resume for job applications.</p>
        </div>
        <a href="/student/dashboard" class="btn btn-outline-secondary rounded-4">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="card resume-card">
        <div class="card-body">
            <?php if (!empty($profile['resume'])): ?>
                <div class="resume-actions">
                    <div class="mb-4">
                        <h5 class="card-title mb-3">Current Resume</h5>
                        <p class="text-muted mb-4">Your resume is ready for job applications.</p>
                    </div>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= base_url($profile['resume']) ?>" target="_blank" class="btn btn-success rounded-4 px-4">
                            <i class="bi bi-file-earmark-pdf me-2"></i> Open Resume
                        </a>
                        <a href="/student/profile" class="btn btn-primary rounded-4 px-4">
                            <i class="bi bi-pencil me-2"></i> Update Resume
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="resume-status">
                    <div class="mb-4">
                        <i class="bi bi-file-earmark-pdf icon-large"></i>
                    </div>
                    <h5 class="mb-2">No Resume Uploaded Yet</h5>
                    <p class="text-muted mb-4">Upload your resume to start applying for jobs. Employers will be able to review your qualifications.</p>
                    <a href="/student/profile" class="btn btn-primary rounded-4 px-4">
                        <i class="bi bi-upload me-2"></i> Upload Resume
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
