<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="mb-1"><?= esc($job['title']) ?></h2>
            <p class="text-muted mb-0"><?= esc($job['company_name']) ?> · <?= esc($job['location']) ?></p>
        </div>

        <a href="/student/jobs" class="btn btn-outline-secondary">Back to Jobs</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title">Job Description</h5>
                    <p class="mb-0"><?= nl2br(esc($job['description'])) ?></p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Company Information</h5>
                    <p class="mb-2"><strong>Company:</strong> <?= esc($job['company_name']) ?></p>
                    <p class="mb-2"><strong>Industry:</strong> <?= esc($job['industry'] ?? 'N/A') ?></p>
                    <?php if (! empty($job['website'])): ?>
                        <p class="mb-2"><strong>Website:</strong> <a href="<?= esc($job['website']) ?>" target="_blank"><?= esc($job['website']) ?></a></p>
                    <?php endif; ?>
                    <p class="mb-0"><?= nl2br(esc($job['company_description'] ?? '')) ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Job Summary</h5>
                    <div class="mb-2"><strong>Job Type:</strong> <?= esc($job['job_type']) ?></div>
                    <div class="mb-2"><strong>Salary:</strong> <?= esc($job['salary']) ?></div>
                    <div class="mb-2"><strong>Experience:</strong> <?= esc($job['experience']) ?></div>
                    <div class="mb-2"><strong>Vacancies:</strong> <?= esc($job['vacancies']) ?></div>
                    <div class="mb-2"><strong>Skills:</strong> <?= esc($job['skills']) ?></div>
                    <div class="mb-2"><strong>Posted:</strong> <?= esc(date('d M Y', strtotime($job['created_at']))) ?></div>
                    <div class="mb-4"><strong>Deadline:</strong> <?= esc(date('d M Y', strtotime($job['deadline']))) ?></div>

                    <?php if ($application): ?>
                        <button class="btn btn-secondary w-100" disabled>Already Applied</button>
                    <?php else: ?>
                        <form action="/student/jobs/apply/<?= esc($job['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success w-100" <?= empty($studentProfile['resume']) ? 'disabled' : '' ?>>Apply Now</button>
                        </form>
                        <?php if (empty($studentProfile['resume'])): ?>
                            <div class="text-danger small mt-2">Upload your resume from Profile before applying.</div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
