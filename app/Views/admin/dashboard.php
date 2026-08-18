<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>


<style>
    .dashboard-hero{background:linear-gradient(135deg,#084298,#0d6efd);border-radius:1rem;color:#fff;padding:2rem;box-shadow:0 1rem 2.5rem rgba(13,110,253,.18)}
    .dash-card{border:0;border-radius:1rem;box-shadow:0 .75rem 1.8rem rgba(15,23,42,.08);transition:transform .2s ease,box-shadow .2s ease}
    .dash-card:hover{transform:translateY(-4px);box-shadow:0 1rem 2.5rem rgba(15,23,42,.12)}
    .icon-tile{width:48px;height:48px;border-radius:1rem;display:flex;align-items:center;justify-content:center;font-weight:700}
    .soft-blue{background:#e7f1ff;color:#0d6efd}
    .soft-green{background:#e9f8ef;color:#198754}
    .soft-amber{background:#fff3cd;color:#b58100}
    .soft-slate{background:#eef2f7;color:#495057}
</style>

<div class="container-fluid">
    <div class="dashboard-hero mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="text-white-50 mb-2">Admin Dashboard</div>
                <h1 class="h2 mb-2">Welcome, <?= esc(session('name')) ?></h1>
                <p class="mb-0">Monitor students, companies, jobs, and applications across DevHire.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="/admin/applications" class="btn btn-light text-primary fw-semibold rounded-4 px-4">View Applications</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="/admin/students" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-tile soft-blue">S</div>
                        <div>
                            <div class="text-muted small">Total Students</div>
                            <h3 class="mb-0"><?= esc($totalStudents) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="/admin/companies" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-tile soft-green">C</div>
                        <div>
                            <div class="text-muted small">Total Companies</div>
                            <h3 class="mb-0"><?= esc($totalCompanies) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="/admin/jobs" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-tile soft-amber">J</div>
                        <div>
                            <div class="text-muted small">Total Jobs</div>
                            <h3 class="mb-0"><?= esc($totalJobs) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="/admin/applications" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="icon-tile soft-slate">A</div>
                        <div>
                            <div class="text-muted small">Total Applications</div>
                            <h3 class="mb-0"><?= esc($totalApplications) ?></h3>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Students</h5>
                    <?php if (! empty($recentStudents)): ?>
                        <?php foreach ($recentStudents as $student): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($student['name']) ?></div>
                                    <div class="text-muted small"><?= esc($student['email']) ?></div>
                                </div>
                                <a href="/admin/students/<?= esc($student['id']) ?>" class="btn btn-outline-primary btn-sm rounded-4">View</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No students found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Companies</h5>
                    <?php if (! empty($recentCompanies)): ?>
                        <?php foreach ($recentCompanies as $company): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($company['company_name']) ?></div>
                                    <div class="text-muted small"><?= esc($company['industry'] ?? 'N/A') ?></div>
                                </div>
                                <a href="/admin/companies/<?= esc($company['id']) ?>" class="btn btn-outline-primary btn-sm rounded-4">View</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No companies found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Jobs</h5>
                    <?php if (! empty($recentJobs)): ?>
                        <?php foreach ($recentJobs as $job): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($job['title']) ?></div>
                                    <div class="text-muted small"><?= esc($job['company_name']) ?></div>
                                </div>
                                <span class="badge bg-secondary align-self-center"><?= esc($job['status']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No jobs found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card dash-card h-100">
                <div class="card-body">
                    <h5 class="mb-3">Recent Applications</h5>
                    <?php if (! empty($recentApplications)): ?>
                        <?php foreach ($recentApplications as $application): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($application['name']) ?></div>
                                    <div class="text-muted small"><?= esc($application['title']) ?></div>
                                </div>
                                <span class="badge bg-secondary align-self-center"><?= esc($application['status']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No applications found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
