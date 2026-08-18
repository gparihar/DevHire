<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<?php
$statusBadge = static function (string $status): string {
    return match ($status) {
        'Active', 'Accepted' => 'bg-success',
        'Pending' => 'bg-warning text-dark',
        'Rejected' => 'bg-danger',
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
    .empty-state{padding:3rem 1rem;text-align:center}
    .empty-icon{width:56px;height:56px;border-radius:18px;background:#e7f1ff;color:#0d6efd;display:inline-flex;align-items:center;justify-content:center}
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Manage Jobs</h2>
            <p class="text-muted mb-0">Review all posted jobs and remove inappropriate listings.</p>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($jobs)): ?>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td><div class="fw-semibold"><?= esc($job['title']) ?></div></td>
                                    <td><?= esc($job['company_name']) ?></td>
                                    <td><?= esc($job['location']) ?></td>
                                    <td><span class="badge rounded-pill bg-light text-dark border"><?= esc($job['job_type']) ?></span></td>
                                    <td><?= esc($job['deadline']) ?></td>
                                    <td><span class="badge rounded-pill <?= $statusBadge($job['status']) ?>"><?= esc($job['status']) ?></span></td>
                                    <td class="text-end">
                                        <form action="/admin/jobs/delete/<?= esc($job['id']) ?>" method="post" class="d-inline" data-confirm-delete data-confirm-message="Delete this job listing?">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-4">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3"><i class="bi bi-briefcase fs-4"></i></div>
                                        <h5>No jobs found</h5>
                                        <p class="text-muted mb-0">Posted jobs will appear here.</p>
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
