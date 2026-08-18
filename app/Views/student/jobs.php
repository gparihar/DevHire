<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1">Browse Jobs</h2>
            <p class="text-muted mb-0">Explore active openings from registered companies.</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="/student/jobs" method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search by Title</label>
                    <input type="text" name="search" class="form-control" value="<?= esc($search) ?>" placeholder="Example: Developer">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="<?= esc($location) ?>" placeholder="Example: Pune">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Job Type</label>
                    <select name="job_type" class="form-select">
                        <option value="">All Types</option>
                        <?php foreach ($jobTypes as $type): ?>
                            <option value="<?= esc($type) ?>" <?= $jobType === $type ? 'selected' : '' ?>>
                                <?= esc($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if (! empty($jobs)): ?>
            <?php foreach ($jobs as $job): ?>
                <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <h5 class="card-title mb-1"><?= esc($job['title']) ?></h5>
                                    <div class="text-muted"><?= esc($job['company_name']) ?></div>
                                </div>
                                <span class="badge bg-success align-self-start"><?= esc($job['job_type']) ?></span>
                            </div>

                            <div class="row g-2 mt-3 small">
                                <div class="col-sm-6"><strong>Location:</strong> <?= esc($job['location']) ?></div>
                                <div class="col-sm-6"><strong>Salary:</strong> <?= esc($job['salary']) ?></div>
                                <div class="col-sm-6"><strong>Deadline:</strong> <?= esc($job['deadline']) ?></div>
                                <div class="col-sm-6"><strong>Skills:</strong> <?= esc($job['skills']) ?></div>
                            </div>

                            <a href="/student/jobs/<?= esc($job['id']) ?>" class="btn btn-outline-primary btn-sm mt-3">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card border-0 rounded-4 shadow-sm">
                    <div class="card-body ui-empty-state">
                        <div class="ui-empty-icon mb-3"><i class="bi bi-briefcase fs-4"></i></div>
                        <h5>No active jobs found</h5>
                        <p class="text-muted mb-0">Try changing your search or filter options.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-4">
        <?= $pager->links() ?>
    </div>
</div>

<?= $this->endSection() ?>
