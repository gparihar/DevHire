<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>


<style>
    .dashboard-hero{background:linear-gradient(135deg,#0d6efd,#4dabf7);border-radius:1rem;color:#fff;padding:2rem;box-shadow:0 1rem 2.5rem rgba(13,110,253,.18)}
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
                <div class="text-white-50 mb-2">Student Dashboard</div>
                <h1 class="h2 mb-2">Welcome, <?= esc(session('name')) ?></h1>
                <p class="mb-0">Browse active opportunities, keep your profile ready, and track your applications from one place.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="/student/jobs" class="btn btn-light text-primary fw-semibold rounded-4 px-4">Browse Jobs</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card dash-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-tile soft-blue">P</div>
                    <div>
                        <div class="text-muted small">Profile</div>
                        <h5 class="mb-0"><?= $profile ? 'Completed' : 'Pending' ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dash-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-tile soft-green">J</div>
                    <div>
                        <div class="text-muted small">Active Jobs</div>
                        <h5 class="mb-0"><?= esc($activeJobs) ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dash-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-tile soft-amber">A</div>
                    <div>
                        <div class="text-muted small">My Applications</div>
                        <h5 class="mb-0"><?= esc($myApplications) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="/student/profile" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body">
                        <div class="icon-tile soft-blue mb-3">P</div>
                        <h5>My Profile</h5>
                        <p class="text-muted">Manage your personal information and resume.</p>
                        <span class="btn btn-primary btn-sm rounded-4">Open</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/student/jobs" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body">
                        <div class="icon-tile soft-green mb-3">J</div>
                        <h5>Browse Jobs</h5>
                        <p class="text-muted">View available jobs from active companies.</p>
                        <span class="btn btn-success btn-sm rounded-4">Browse Jobs</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/student/applications" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body">
                        <div class="icon-tile soft-amber mb-3">A</div>
                        <h5>Applications</h5>
                        <p class="text-muted">Track applied jobs and application statuses.</p>
                        <span class="btn btn-warning btn-sm rounded-4">View Applications</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card dash-card">
                <div class="card-body">
                    <h5 class="mb-3">Recent Active Jobs</h5>
                    <?php if (! empty($recentJobs)): ?>
                        <?php foreach ($recentJobs as $job): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($job['title']) ?></div>
                                    <div class="text-muted small"><?= esc($job['company_name']) ?> · <?= esc($job['location']) ?></div>
                                </div>
                                <a href="/student/jobs/<?= esc($job['id']) ?>" class="btn btn-outline-primary btn-sm rounded-4">View</a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">No active jobs available yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card dash-card">
                <div class="card-body">
                    <h5 class="mb-3">Recent Applications</h5>
                    <?php if (! empty($recentApplications)): ?>
                        <?php foreach ($recentApplications as $application): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($application['title']) ?></div>
                                    <div class="text-muted small"><?= esc($application['company_name']) ?></div>
                                </div>
                                <span class="badge bg-secondary align-self-center"><?= esc($application['status']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">Applications you submit will appear here.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
