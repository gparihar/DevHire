<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<?php
$companyBadge = static function (string $status): string {
    return match ($status) {
        'Approved', 'Active' => 'bg-success',
        'Pending' => 'bg-warning text-dark',
        'Disabled', 'Inactive', 'Closed' => 'bg-secondary',
        'Rejected' => 'bg-danger',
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
            <h2 class="mb-1">Manage Companies</h2>
            <p class="text-muted mb-0">Review company profiles and account ownership.</p>
        </div>
    </div>

    <div class="card search-card mb-4">
        <div class="card-body p-4">
            <form action="/admin/companies" method="get" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label class="form-label fw-semibold">Search Companies</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary rounded-start-4"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control rounded-end-4" value="<?= esc($search) ?>" placeholder="Company, owner, email, or industry">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary rounded-4 w-100">
                        <i class="bi bi-search me-1"></i> Search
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
                            <th>Company</th>
                            <th>Owner</th>
                            <th>Email</th>
                            <th>Industry</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($companies)): ?>
                            <?php foreach ($companies as $company): ?>
                                <tr>
                                    <td><div class="fw-semibold"><?= esc($company['company_name']) ?></div></td>
                                    <td><?= esc($company['name']) ?></td>
                                    <td><?= esc($company['email']) ?></td>
                                    <td><?= esc($company['industry'] ?? 'N/A') ?></td>
                                    <td><span class="badge rounded-pill <?= $companyBadge($company['status']) ?>"><?= esc($company['status']) ?></span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="/admin/companies/<?= esc($company['id']) ?>" class="btn btn-sm btn-outline-primary rounded-4">
                                                <i class="bi bi-eye me-1"></i> View
                                            </a>
                                            <form action="/admin/companies/delete/<?= esc($company['id']) ?>" method="post" class="d-inline" data-confirm-delete data-confirm-message="Delete this company account?">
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
                                <td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3"><i class="bi bi-building fs-4"></i></div>
                                        <h5>No companies found</h5>
                                        <p class="text-muted mb-0">Try adjusting your search terms.</p>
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
