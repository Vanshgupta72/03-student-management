<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_guard.php';

$query = trim((string)($_GET['q'] ?? ''));
$students = [];
if ($query !== '') {
    $like = '%' . $query . '%';
    $stmt = $conn->prepare('SELECT id, name, email, phone, course, year FROM students WHERE name LIKE ? OR email LIKE ? OR course LIKE ? ORDER BY name LIMIT 200');
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $students[] = $row;
    $stmt->close();
}
$pageTitle = 'Search Students';
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-4">
    <h1 class="h2 mb-3">Search students</h1>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-10"><label for="q" class="visually-hidden">Search</label><input id="q" name="q" class="form-control" placeholder="Search by name, email or course" value="<?= e($query) ?>"></div>
            <div class="col-md-2"><button class="btn btn-info w-100" type="submit">Search</button></div>
        </form>
        <?php if ($query !== ''): ?><p class="text-muted">Found <?= count($students) ?> result(s) for “<?= e($query) ?>”.</p><?php endif; ?>
        <div class="table-responsive"><table class="table table-hover align-middle">
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Year</th><th></th></tr></thead>
            <tbody>
            <?php if ($query === ''): ?><tr><td colspan="7" class="text-center text-muted">Enter a search term to find students.</td></tr>
            <?php elseif (!$students): ?><tr><td colspan="7" class="text-center text-muted">No matching students found.</td></tr>
            <?php else: foreach ($students as $student): ?><tr>
                <td><?= (int)$student['id'] ?></td><td><?= e($student['name']) ?></td><td><?= e($student['email']) ?></td><td><?= e($student['phone']) ?></td><td><?= e($student['course']) ?></td><td><?= e($student['year']) ?></td>
                <td><a class="btn btn-sm btn-outline-warning" href="<?= e(url('students/edit.php?id=' . (int)$student['id'])) ?>">Edit</a></td>
            </tr><?php endforeach; endif; ?>
            </tbody>
        </table></div>
    </div></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
