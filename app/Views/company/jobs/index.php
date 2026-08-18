<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<?php
$statusBadge = static function (string $status): string {
    return match ($status) {
        'Active' => 'bg-success',
        'Closed', 'Inactive' => 'bg-secondary',
        default => 'bg-secondary',
    };
};
?>

<style>
    .table-card{border:0;border-radius:1.5rem;box-shadow:0 1rem 2.5rem rgba(15,23,42,.08);overflow:hidden}
    .table-card .table{margin-bottom:0}
    .table-card thead th{background:#f1f6ff;color:#41516c;font-size:.78rem;letter-spacing:.04em;text-transform:uppercase;white-space:nowrap}
    .table-card tbody td{padding:1rem .75rem;vertical-align:middle}
    .search-card{border:0;border-radius:1.5rem;box-shadow:0 .75rem 1.8rem rgba(15,23,42,.06)}
    .empty-state{padding:3rem 1rem;text-align:center}
    .empty-icon{width:56px;height:56px;border-radius:18px;background:#e7f1ff;color:#0d6efd;display:inline-flex;align-items:center;justify-content:center}
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">My Jobs</h2>
            <p class="text-muted mb-0">Manage job listings posted by your company.</p>
        </div>

        <a href="/company/jobs/create" class="btn btn-primary rounded-4">
            <i class="bi bi-plus-circle me-1"></i> Add Job
        </a>
    </div>

    <div class="card search-card mb-4">
        <div class="card-body p-4">
            <form action="/company/jobs" method="get" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Search by Title</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary rounded-start-4"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control rounded-end-4" value="<?= esc($search) ?>" placeholder="Example: PHP Developer">
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select rounded-4">
                        <option value="">All Statuses</option>
                        <?php foreach ($statuses as $option): ?>
                            <option value="<?= esc($option) ?>" <?= $status === $option ? 'selected' : '' ?>>
                                <?= esc($option) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary rounded-4 w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Job Type</th>
                            <th>Vacancies</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($jobs)): ?>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($job['title']) ?></strong>
                                        <div class="text-muted small"><?= esc($job['category']) ?></div>
                                    </td>
                                    <td><?= esc($job['location']) ?></td>
                                    <td><span class="badge rounded-pill bg-light text-dark border"><?= esc($job['job_type']) ?></span></td>
                                    <td><?= esc($job['vacancies']) ?></td>
                                    <td><?= esc($job['deadline']) ?></td>
                                    <td><span class="badge rounded-pill <?= $statusBadge($job['status']) ?>"><?= esc($job['status']) ?></span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="/company/jobs/edit/<?= esc($job['id']) ?>" class="btn btn-sm btn-outline-primary rounded-4">
                                                <i class="bi bi-pencil-square me-1"></i> Edit
                                            </a>
                                            <form action="/company/jobs/delete/<?= esc($job['id']) ?>" method="post" class="d-inline" data-confirm-delete data-confirm-message="Delete this job listing?">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-4">
                                                    <i class="bi bi-trash me-1"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3"><i class="bi bi-briefcase fs-4"></i></div>
                                        <h5>No jobs found</h5>
                                        <p class="text-muted mb-0">Create a new job or adjust your filters.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
