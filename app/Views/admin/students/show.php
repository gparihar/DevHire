<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Student Profile</h2>
        <a href="/admin/students" class="btn btn-outline-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Name:</strong> <?= esc($student['name']) ?></p>
            <p><strong>Email:</strong> <?= esc($student['email']) ?></p>
            <p><strong>Phone:</strong> <?= esc($student['phone'] ?? 'N/A') ?></p>
            <p><strong>Address:</strong> <?= nl2br(esc($student['address'] ?? 'N/A')) ?></p>
            <p><strong>Skills:</strong> <?= nl2br(esc($student['skills'] ?? 'N/A')) ?></p>
            <p><strong>Bio:</strong> <?= nl2br(esc($student['bio'] ?? 'N/A')) ?></p>
            <?php if (! empty($student['resume'])): ?>
                <a href="<?= base_url($student['resume']) ?>" target="_blank" class="btn btn-primary">Open Resume</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
