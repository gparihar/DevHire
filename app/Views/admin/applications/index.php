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
    .search-card{border:0;border-radius:1.5rem;box-shadow:0 .75rem 1.8rem rgba(15,23,42,.06)}
    .empty-state{padding:3rem 1rem;text-align:center}
    .empty-icon{width:56px;height:56px;border-radius:18px;background:#e7f1ff;color:#0d6efd;display:inline-flex;align-items:center;justify-content:center}
</style>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Manage Applications</h2>
            <p class="text-muted mb-0">Track application activity across all companies.</p>
        </div>
    </div>

    <div class="card search-card mb-4">
        <div class="card-body p-4">
            <form action="/admin/applications" method="get" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label class="form-label fw-semibold">Filter by Status</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary rounded-start-4"><i class="bi bi-funnel"></i></span>
                        <select name="status" class="form-select rounded-end-4">
                            <option value="">All Statuses</option>
                            <?php foreach ($statuses as $option): ?>
                                <option value="<?= esc($option) ?>" <?= $status === $option ? 'selected' : '' ?>>
                                    <?= esc($option) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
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
                            <th>Student</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Job</th>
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
                                    <td><?= esc($application['company_name']) ?></td>
                                    <td><?= esc($application['title']) ?></td>
                                    <td><?= esc(date('d M Y', strtotime($application['created_at']))) ?></td>
                                    <td><span class="badge rounded-pill <?= $statusBadge($application['status']) ?>"><?= esc($application['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3"><i class="bi bi-clipboard-check fs-4"></i></div>
                                        <h5>No applications found</h5>
                                        <p class="text-muted mb-0">Applications matching this filter will appear here.</p>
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
