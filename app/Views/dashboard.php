<?= $this->extend('layouts/master') ?>

<?= $this->section('content') ?>

<h2>Welcome, <?= session('name') ?></h2>

<div class="row mt-4">

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4>👤 Profile</h4>
                <p>Complete your profile.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4>💼 Jobs</h4>
                <p>Browse available jobs.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h4>📄 Applications</h4>
                <p>Track your applications.</p>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>