<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{background:linear-gradient(135deg,#eef5ff,#f8fbff);min-height:100vh}
        .auth-card{border:0;border-radius:1.5rem;box-shadow:0 1rem 2.5rem rgba(13,110,253,.12)}
        .form-icon{left:1rem;top:50%;transform:translateY(-50%);z-index:4;color:#0d6efd}
        .icon-field .form-control{padding-left:2.75rem}
        .icon-field label{padding-left:2.75rem}
        .password-field{position:relative}
        .password-note{display:block;margin:.5rem 0 1.5rem;padding-left:.25rem}
        .required{color:#dc3545}
    </style>
</head>
<body class="d-flex align-items-center">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card auth-card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-primary text-white mb-3" style="width:56px;height:56px;">
                            <i class="bi bi-person-plus fs-3"></i>
                        </div>
                        <h3 class="mb-1">Create Account</h3>
                        <p class="text-muted mb-0">Start your DevHire student profile.</p>
                    </div>

                    <?php $validation = $validation ?? session('validation'); ?>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success rounded-4 d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-check-circle"></i>
                            <span><?= esc(session()->getFlashdata('success')) ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($validation): ?>
                        <div class="alert alert-danger rounded-4 d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-exclamation-circle"></i>
                            <span>Please fix the highlighted fields and try again.</span>
                        </div>
                    <?php endif; ?>

                    <form action="/register" method="post" onsubmit="this.querySelector('.spinner-border').classList.remove('d-none'); this.querySelector('.submit-text').textContent='Creating account...';">
                        <?= csrf_field() ?>
                        <div class="form-floating icon-field position-relative mb-3">
                            <i class="bi bi-person form-icon position-absolute"></i>
                            <input type="text" name="name" id="name" class="form-control rounded-4 <?= $validation && $validation->hasError('name') ? 'is-invalid' : '' ?>" placeholder="Name" value="<?= esc(old('name')) ?>" required>
                            <label for="name">Name <span class="required">*</span></label>
                            <?php if ($validation && $validation->hasError('name')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('name')) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-floating icon-field position-relative mb-3">
                            <i class="bi bi-envelope form-icon position-absolute"></i>
                            <input type="email" name="email" id="email" class="form-control rounded-4 <?= $validation && $validation->hasError('email') ? 'is-invalid' : '' ?>" placeholder="Email" value="<?= esc(old('email')) ?>" required>
                            <label for="email">Email <span class="required">*</span></label>
                            <?php if ($validation && $validation->hasError('email')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('email')) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="form-floating icon-field password-field position-relative mb-2">
                            <i class="bi bi-lock form-icon position-absolute"></i>
                            <input type="password" name="password" id="password" class="form-control rounded-4 <?= $validation && $validation->hasError('password') ? 'is-invalid' : '' ?>" placeholder="Password" required>
                            <label for="password">Password <span class="required">*</span></label>
                            <?php if ($validation && $validation->hasError('password')): ?>
                                <div class="invalid-feedback"><?= esc($validation->getError('password')) ?></div>
                            <?php endif; ?>
                        </div>
                        <small class="form-text text-muted password-note">Password must be at least 8 characters and contain uppercase, lowercase, and numbers.</small>

                        <button class="btn btn-primary w-100 rounded-4 py-3 fw-semibold">
                            <span class="spinner-border spinner-border-sm me-2 d-none" aria-hidden="true"></span>
                            <i class="bi bi-person-check me-1"></i>
                            <span class="submit-text">Register</span>
                        </button>

                        <div class="text-center mt-3">
                            <p class="text-muted mb-0">Already have an account? <a href="/login" class="text-primary fw-semibold">Login here</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
