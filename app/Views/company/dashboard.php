<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>


<style>
    .dashboard-hero{background:linear-gradient(135deg,#0b5ed7,#3bc9db);border-radius:1rem;color:#fff;padding:2rem;box-shadow:0 1rem 2.5rem rgba(13,110,253,.18)}
    .dash-card{border:0;border-radius:1rem;box-shadow:0 .75rem 1.8rem rgba(15,23,42,.08);transition:transform .2s ease,box-shadow .2s ease}
    .dash-card:hover{transform:translateY(-4px);box-shadow:0 1rem 2.5rem rgba(15,23,42,.12)}
    .icon-tile{width:48px;height:48px;border-radius:1rem;display:flex;align-items:center;justify-content:center;font-weight:700}
    .soft-blue{background:#e7f1ff;color:#0d6efd}
    .soft-green{background:#e9f8ef;color:#198754}
    .soft-amber{background:#fff3cd;color:#b58100}
</style>

<div class="container-fluid">
    <div class="dashboard-hero mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="text-white-50 mb-2">Company Dashboard</div>
                <h1 class="h2 mb-2">Welcome, <?= esc(session('name')) ?></h1>
                <p class="mb-0">Post openings, manage listings, and review applications with a clearer workspace.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="/company/jobs/new" class="btn btn-light text-primary fw-semibold rounded-4 px-4">Post Job</a>
            </div>
        </div>
    </div>

    <?php if (! $profile): ?>
        <div class="alert alert-warning rounded-4 shadow-sm">Complete your company profile before posting jobs.</div>
    <?php elseif (($profile['status'] ?? '') !== 'Approved'): ?>
        <div class="alert alert-info rounded-4 shadow-sm">Your company profile status is <strong><?= esc($profile['status']) ?></strong>.</div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card dash-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-tile soft-blue">J</div>
                    <div>
                        <div class="text-muted small">Total Jobs</div>
                        <h5 class="mb-0"><?= esc($totalJobs) ?></h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dash-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-tile soft-green">A</div>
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
                    <div class="icon-tile soft-amber">R</div>
                    <div>
                        <div class="text-muted small">Applications</div>
                        <h5 class="mb-0"><?= esc($totalApplications) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="/company/jobs/new" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body">
                        <div class="icon-tile soft-green mb-3">+</div>
                        <h5>Post Job</h5>
                        <p class="text-muted">Create a new opening for students to discover.</p>
                        <span class="btn btn-success btn-sm rounded-4">Open</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/company/jobs" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body">
                        <div class="icon-tile soft-blue mb-3">J</div>
                        <h5>My Jobs</h5>
                        <p class="text-muted">Manage job listings owned by your company.</p>
                        <span class="btn btn-primary btn-sm rounded-4">Open</span>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/company/applications" class="text-decoration-none text-dark">
                <div class="card dash-card h-100">
                    <div class="card-body">
                        <div class="icon-tile soft-amber mb-3">A</div>
                        <h5>Applications</h5>
                        <p class="text-muted">Review applicants and update their statuses.</p>
                        <span class="btn btn-warning btn-sm rounded-4">Open</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card dash-card">
                <div class="card-body">
                    <h5 class="mb-3">Recent Jobs</h5>
                    <?php if (! empty($recentJobs)): ?>
                        <?php foreach ($recentJobs as $job): ?>
                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <div class="fw-semibold"><?= esc($job['title']) ?></div>
                                    <div class="text-muted small"><?= esc($job['location']) ?> · <?= esc($job['job_type']) ?></div>
                                </div>
                                <span class="badge bg-secondary align-self-center"><?= esc($job['status']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted mb-0">Your posted jobs will appear here.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card dash-card">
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
                        <p class="text-muted mb-0">Applications for your jobs will appear here.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
