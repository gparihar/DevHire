<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<?php
$statusBadge = static function (string $status): string {
    return match ($status) {
        'Accepted' => 'bg-success',
        'Pending' => 'bg-warning text-dark',
        'Rejected' => 'bg-danger',
        'Reviewed' => 'bg-info text-dark',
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
            <h2 class="mb-1">Applications</h2>
            <p class="text-muted mb-0">Review applicants for your company jobs.</p>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Email</th>
                            <th>Job Title</th>
                            <th>Resume</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($applications)): ?>
                            <?php foreach ($applications as $application): ?>
                                <tr>
                                    <td><div class="fw-semibold"><?= esc($application['name']) ?></div></td>
                                    <td><?= esc($application['email']) ?></td>
                                    <td><?= esc($application['title']) ?></td>
                                    <td>
                                        <?php if (! empty($application['resume'])): ?>
                                            <a href="<?= base_url($application['resume']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-4">
                                                <i class="bi bi-file-earmark-pdf me-1"></i> Open Resume
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">No resume</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc(date('d M Y', strtotime($application['created_at']))) ?></td>
                                    <td>
                                        <form action="/company/applications/status/<?= esc($application['id']) ?>" method="post" class="d-flex flex-column flex-lg-row gap-2">
                                            <?= csrf_field() ?>
                                            <select name="status" class="form-select form-select-sm rounded-4">
                                                <?php foreach ($statuses as $status): ?>
                                                    <option value="<?= esc($status) ?>" <?= $application['status'] === $status ? 'selected' : '' ?>>
                                                        <?= esc($status) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-primary rounded-4">
                                                <i class="bi bi-check2-circle me-1"></i> Update
                                            </button>
                                        </form>
                                        <span class="badge rounded-pill <?= $statusBadge($application['status']) ?> mt-2"><?= esc($application['status']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3"><i class="bi bi-clipboard-check fs-4"></i></div>
                                        <h5>No applications found</h5>
                                        <p class="text-muted mb-0">Applications for your jobs will appear here.</p>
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
