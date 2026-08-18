<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<?php
$companyBadge = static function (string $status): string {
    return match ($status) {
        'Approved', 'Active' => 'bg-success',
        'Pending' => 'bg-warning text-dark',
        'Disabled', 'Inactive', 'Closed' => 'bg-secondary',
        default => 'bg-secondary',
    };
};
?>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Company Profile</h2>
            <p class="text-muted mb-0">Review details and manage company approval status.</p>
        </div>
        <a href="/admin/companies" class="btn btn-outline-secondary rounded-4">
            <i class="bi bi-arrow-left me-1"></i> Back to Companies
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div class="d-flex align-items-center gap-3">
                    <?php if (! empty($company['logo'])): ?>
                        <img src="<?= base_url($company['logo']) ?>" alt="Company logo" class="brand-logo">
                    <?php else: ?>
                        <div class="ui-empty-icon"><i class="bi bi-building fs-4"></i></div>
                    <?php endif; ?>
                    <div>
                        <h4 class="mb-1"><?= esc($company['company_name']) ?></h4>
                        <span class="badge rounded-pill <?= $companyBadge($company['status']) ?>"><?= esc($company['status']) ?></span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <?php if ($company['status'] !== 'Approved'): ?>
                        <form action="/admin/companies/status/<?= esc($company['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="Approved">
                            <button type="submit" class="btn btn-success rounded-4">
                                <i class="bi bi-check-circle me-1"></i> Approve Company
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($company['status'] !== 'Disabled'): ?>
                        <form action="/admin/companies/status/<?= esc($company['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="Disabled">
                            <button type="submit" class="btn btn-secondary rounded-4">
                                <i class="bi bi-slash-circle me-1"></i> Disable Company
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($company['status'] !== 'Pending'): ?>
                        <form action="/admin/companies/status/<?= esc($company['id']) ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="Pending">
                            <button type="submit" class="btn btn-outline-warning rounded-4 text-dark">
                                <i class="bi bi-clock-history me-1"></i> Set as Pending
                            </button>
                        </form>
                    <?php endif; ?>

                    <form action="/admin/companies/delete/<?= esc($company['id']) ?>" method="post" class="d-inline" data-confirm-delete data-confirm-message="Delete this company account?">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger rounded-4">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>

            <hr class="my-4">

            <div class="row g-3">
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Account Owner</p>
                    <p class="fw-semibold"><?= esc($company['name']) ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Email Address</p>
                    <p class="fw-semibold"><?= esc($company['email']) ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Website</p>
                    <p class="fw-semibold">
                        <?= ! empty($company['website']) ? '<a href="' . esc($company['website']) . '" target="_blank">' . esc($company['website']) . '</a>' : 'N/A' ?>
                    </p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Industry</p>
                    <p class="fw-semibold"><?= esc($company['industry'] ?? 'N/A') ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Location</p>
                    <p class="fw-semibold"><?= esc($company['location'] ?? 'N/A') ?></p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1 text-muted small">Current Status</p>
                    <p class="fw-semibold"><span class="badge rounded-pill <?= $companyBadge($company['status']) ?>"><?= esc($company['status']) ?></span></p>
                </div>
                <div class="col-12">
                    <p class="mb-1 text-muted small">Description</p>
                    <p class="mb-0"><?= nl2br(esc($company['description'] ?? 'N/A')) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
