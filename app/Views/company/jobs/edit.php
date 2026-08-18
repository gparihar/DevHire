<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Edit Job</h2>
            <p class="text-muted mb-0">Update this job listing.</p>
        </div>

        <a href="/company/jobs" class="btn btn-outline-secondary rounded-4">
            <i class="bi bi-arrow-left me-1"></i> Back to Jobs
        </a>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <form action="/company/jobs/update/<?= esc($job['id']) ?>" method="post" onsubmit="this.querySelector('.spinner-border').classList.remove('d-none'); this.querySelector('.submit-text').textContent='Saving...';">
                <?= $this->include('company/jobs/_form') ?>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
