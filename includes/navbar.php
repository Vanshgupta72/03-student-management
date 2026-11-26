<?php require_once __DIR__ . '/bootstrap.php'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= e(url('dashboard.php')) ?>">Student Management</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="<?= e(url('dashboard.php')) ?>">Dashboard</a>
                <a class="nav-link" href="<?= e(url('students/view.php')) ?>">Students</a>
                <a class="nav-link" href="<?= e(url('students/search.php')) ?>">Search</a>
            </div>
            <span class="navbar-text text-white me-3">Hi, <?= e($_SESSION['username'] ?? 'User') ?></span>
            <form method="post" action="<?= e(url('logout.php')) ?>" class="d-inline">
                <?= csrf_field() ?>
                <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>
