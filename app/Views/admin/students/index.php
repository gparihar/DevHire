<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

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
            <h2 class="mb-1">Manage Students</h2>
            <p class="text-muted mb-0">Search, view, and manage student accounts.</p>
        </div>
    </div>

    <div class="card search-card mb-4">
        <div class="card-body p-4">
            <form action="/admin/students" method="get" class="row g-3 align-items-end">
                <div class="col-md-10">
                    <label class="form-label fw-semibold">Search by Name or Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-primary rounded-start-4"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control rounded-end-4" value="<?= esc($search) ?>" placeholder="Search students">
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Skills</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($students)): ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><div class="fw-semibold"><?= esc($student['name']) ?></div></td>
                                    <td><?= esc($student['email']) ?></td>
                                    <td><?= esc($student['phone'] ?? 'N/A') ?></td>
                                    <td><span class="text-muted"><?= esc($student['skills'] ?? 'N/A') ?></span></td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="/admin/students/<?= esc($student['id']) ?>" class="btn btn-sm btn-outline-primary rounded-4">
                                                <i class="bi bi-eye me-1"></i> View
                                            </a>
                                            <form action="/admin/students/delete/<?= esc($student['id']) ?>" method="post" class="d-inline" data-confirm-delete data-confirm-message="Delete this student account?">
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
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-icon mb-3"><i class="bi bi-people fs-4"></i></div>
                                        <h5>No students found</h5>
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
