<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth_guard.php';

$stats = ['students' => 0, 'courses' => 0, 'male' => 0, 'female' => 0];
$result = $conn->query("SELECT COUNT(*) AS total_students,
    COUNT(DISTINCT NULLIF(TRIM(course), '')) AS total_courses,
    SUM(LOWER(gender) = 'male') AS male_students,
    SUM(LOWER(gender) = 'female') AS female_students
    FROM students");
$row = $result->fetch_assoc() ?: [];
$stats = [
    'students' => (int)($row['total_students'] ?? 0),
    'courses' => (int)($row['total_courses'] ?? 0),
    'male' => (int)($row['male_students'] ?? 0),
    'female' => (int)($row['female_students'] ?? 0),
];

$pageTitle = 'Dashboard | Student Management';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/navbar.php';
?>
<main class="container py-4">
    <?php require __DIR__ . '/includes/flash.php'; ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h1 class="h2 mb-1">Dashboard</h1><p class="text-muted mb-0">Overview of student records</p></div>
        <a href="<?= e(url('students/add.php')) ?>" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add student</a>
    </div>
    <div class="row g-3">
        <?php foreach ([
            ['Total students', $stats['students'], 'primary'],
            ['Courses', $stats['courses'], 'success'],
            ['Male students', $stats['male'], 'warning'],
            ['Female students', $stats['female'], 'danger'],
        ] as [$label, $value, $color]): ?>
        <div class="col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted"><?= e($label) ?></div><div class="display-6 fw-semibold text-<?= e($color) ?>"><?= (int)$value ?></div>
        </div></div></div>
        <?php endforeach; ?>
    </div>
    <div class="card border-0 shadow-sm mt-4"><div class="card-body">
        <h2 class="h5">Welcome</h2><p class="mb-0">Use the navigation to add, view, update, search or remove student records.</p>
    </div></div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
