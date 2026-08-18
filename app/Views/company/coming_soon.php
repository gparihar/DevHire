<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1"><?= esc($title) ?></h2>
            <p class="text-muted mb-0"><?= esc($message) ?></p>
        </div>

        <a href="/company/dashboard" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="alert alert-info mb-0">
        This page is reserved for the next feature slice.
    </div>
</div>

<?= $this->endSection() ?>
