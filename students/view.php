<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_guard.php';

$result = $conn->query('SELECT id, name, email, phone, course, year, gender FROM students ORDER BY id DESC');
$pageTitle = 'Students';
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-4">
    <?php require __DIR__ . '/../includes/flash.php'; ?>
    <div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h2 mb-1">Students</h1><p class="text-muted mb-0">Manage registered student records</p></div><a href="<?= e(url('students/add.php')) ?>" class="btn btn-success">Add student</a></div>
    <div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Year</th><th>Gender</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($result->num_rows === 0): ?><tr><td colspan="8" class="text-center text-muted py-4">No students found. Add your first student.</td></tr><?php endif; ?>
        <?php while ($student = $result->fetch_assoc()): ?>
        <tr>
            <td><?= (int)$student['id'] ?></td><td><?= e($student['name']) ?></td><td><?= e($student['email']) ?></td>
            <td><?= e($student['phone']) ?></td><td><?= e($student['course']) ?></td><td><?= e($student['year']) ?></td><td><?= e($student['gender']) ?></td>
            <td class="text-nowrap"><a class="btn btn-sm btn-outline-warning" href="<?= e(url('students/edit.php?id=' . (int)$student['id'])) ?>">Edit</a>
                <form class="d-inline" method="post" action="<?= e(url('students/delete.php')) ?>" onsubmit="return confirm('Delete this student record?');">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$student['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table></div></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
