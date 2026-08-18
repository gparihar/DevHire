<?php
$role = session('role') ?: 'student';
$roleLabel = ucfirst($role);
$currentPath = trim(service('uri')->getPath(), '/');

if ($role === 'admin') {
    $menu = [
        ['label' => 'Dashboard', 'url' => '/admin/dashboard', 'icon' => 'bi-speedometer2', 'match' => ['admin/dashboard']],
        ['label' => 'Students', 'url' => '/admin/students', 'icon' => 'bi-people', 'match' => ['admin/students']],
        ['label' => 'Companies', 'url' => '/admin/companies', 'icon' => 'bi-building', 'match' => ['admin/companies']],
        ['label' => 'Jobs', 'url' => '/admin/jobs', 'icon' => 'bi-briefcase', 'match' => ['admin/jobs']],
        ['label' => 'Applications', 'url' => '/admin/applications', 'icon' => 'bi-clipboard-check', 'match' => ['admin/applications']],
    ];
} elseif ($role === 'company') {
    $menu = [
        ['label' => 'Dashboard', 'url' => '/company/dashboard', 'icon' => 'bi-speedometer2', 'match' => ['company/dashboard']],
        ['label' => 'Post Job', 'url' => '/company/jobs/new', 'icon' => 'bi-plus-square', 'match' => ['company/jobs/new', 'company/jobs/create']],
        ['label' => 'My Jobs', 'url' => '/company/jobs', 'icon' => 'bi-briefcase', 'match' => ['company/jobs', 'company/jobs/edit']],
        ['label' => 'Applications', 'url' => '/company/applications', 'icon' => 'bi-clipboard-check', 'match' => ['company/applications']],
        ['label' => 'Company Profile', 'url' => '/company/profile', 'icon' => 'bi-building', 'match' => ['company/profile']],
    ];
} else {
    $menu = [
        ['label' => 'Dashboard', 'url' => '/student/dashboard', 'icon' => 'bi-speedometer2', 'match' => ['student/dashboard']],
        ['label' => 'Profile', 'url' => '/student/profile', 'icon' => 'bi-person', 'match' => ['student/profile']],
        ['label' => 'Resume', 'url' => '/student/resume', 'icon' => 'bi-file-earmark-text', 'match' => ['student/resume']],
        ['label' => 'Browse Jobs', 'url' => '/student/jobs', 'icon' => 'bi-search', 'match' => ['student/jobs']],
        ['label' => 'Applied Jobs', 'url' => '/student/applications', 'icon' => 'bi-clipboard-check', 'match' => ['student/applications']],
    ];
}

$isActive = static function (array $item) use ($currentPath): bool {
    foreach ($item['match'] as $path) {
        if ($currentPath === $path || str_starts_with($currentPath, $path . '/')) {
            return true;
        }
    }

    return false;
};

$renderSidebar = static function (array $menu, string $roleLabel, callable $isActive): void {
?>
    <div class="p-3">
        <div class="d-flex align-items-center gap-3 px-2 py-3">
            <div class="brand-mark">D</div>
            <div>
                <h4 class="mb-0 text-white">DevHire</h4>
                <span class="badge role-badge rounded-pill"><?= esc($roleLabel) ?></span>
            </div>
        </div>
    </div>

    <div class="nav-label">Navigation</div>
    <nav class="sidebar-nav">
        <?php foreach ($menu as $item): ?>
            <a href="<?= esc($item['url']) ?>" class="sidebar-link <?= $isActive($item) ? 'active' : '' ?>">
                <i class="bi <?= esc($item['icon']) ?>"></i>
                <span><?= esc($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="mt-auto p-3">
        <a href="/logout" class="sidebar-link mb-0">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
<?php
};
?>

<div class="app-shell d-flex">
    <aside class="sidebar desktop-sidebar d-none d-lg-flex flex-column">
        <?php $renderSidebar($menu, $roleLabel, $isActive); ?>
    </aside>

    <div class="offcanvas offcanvas-start sidebar text-white" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-0">
            <h5 class="offcanvas-title" id="mobileSidebarLabel">DevHire</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-0">
            <?php $renderSidebar($menu, $roleLabel, $isActive); ?>
        </div>
    </div>

    <main class="content">
        <nav class="navbar top-navbar position-fixed px-3 px-lg-4 py-3">
            <div class="container-fluid px-0">
                <button class="btn btn-outline-primary nav-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list"></i>
                </button>

                <div class="d-none d-lg-flex align-items-center gap-2 text-muted">
                    <i class="bi bi-grid"></i>
                    <span>DevHire Job Portal</span>
                </div>

                <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">
                    <button class="btn btn-light nav-icon-btn" type="button" aria-label="Notifications">
                        <i class="bi bi-bell text-primary"></i>
                    </button>
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold lh-sm"><?= esc(session('name') ?? 'User') ?></div>
                        <span class="badge top-role-badge rounded-pill"><?= esc($roleLabel) ?></span>
                    </div>
                    <a href="/logout" class="btn btn-primary rounded-4 px-3">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        <span class="d-none d-md-inline">Logout</span>
                    </a>
                </div>
            </div>
        </nav>
