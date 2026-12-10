<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_guard.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('A valid student ID is required.'); }
$stmt = $conn->prepare('SELECT id, name, email, phone, course, year, gender, address FROM students WHERE id = ?');
$stmt->bind_param('i', $id); $stmt->execute();
$student = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$student) { http_response_code(404); exit('Student not found.'); }

$errors = [];
$values = $student;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['name','email','phone','course','year','gender','address'] as $key) {
        $posted = post_string($key);
        if ($posted === null) {
            $errors[] = 'Invalid form submission. Text fields must contain text values.';
            $values[$key] = '';
        } else {
            $values[$key] = $posted;
        }
    }
    if ($values['name'] === '' || mb_strlen($values['name']) > 150) $errors[] = 'Name is required and must be at most 150 characters.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 190) $errors[] = 'Enter a valid email address (maximum 190 characters).';
    if (mb_strlen($values['phone']) > 30) $errors[] = 'Phone must be at most 30 characters.';
    if (mb_strlen($values['course']) > 120) $errors[] = 'Course must be at most 120 characters.';
    if (mb_strlen($values['address']) > 2000) $errors[] = 'Address must be at most 2000 characters.';
    if (!in_array($values['year'], ['', '1st Year', '2nd Year', '3rd Year', '4th Year'], true)) $errors[] = 'Select a valid year.';
    if (!in_array($values['gender'], ['', 'Male', 'Female', 'Other'], true)) $errors[] = 'Select a valid gender.';
    if (!$errors) {
        try {
            $stmt = $conn->prepare('UPDATE students SET name=?, email=?, phone=?, course=?, year=?, gender=?, address=? WHERE id=?');
            $stmt->bind_param('sssssssi', $values['name'], $values['email'], $values['phone'], $values['course'], $values['year'], $values['gender'], $values['address'], $id);
            $stmt->execute(); $stmt->close();
            set_flash('success', 'Student details updated successfully.');
            redirect('students/view.php');
        } catch (mysqli_sql_exception $exception) {
            if ((int)$exception->getCode() === 1062) $errors[] = 'That email address belongs to another student.';
            else { error_log($exception->getMessage()); $errors[] = 'Could not update the student. Check the server log.'; }
        }
    }
}
$pageTitle = 'Edit Student';
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h2">Edit student #<?= (int)$id ?></h1><a class="btn btn-outline-secondary" href="<?= e(url('students/view.php')) ?>">Back to list</a></div>
    <div class="card border-0 shadow-sm"><div class="card-body p-4">
        <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post"><?= csrf_field() ?><div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Name *</label><input class="form-control" id="name" name="name" required maxlength="150" value="<?= e($values['name']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="email">Email *</label><input class="form-control" id="email" type="email" name="email" required maxlength="190" value="<?= e($values['email']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" maxlength="30" value="<?= e($values['phone']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="course">Course</label><input class="form-control" id="course" name="course" maxlength="120" value="<?= e($values['course']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="year">Year</label><select class="form-select" id="year" name="year"><option value="">Select year</option><?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $option): ?><option <?= $values['year'] === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label" for="gender">Gender</label><select class="form-select" id="gender" name="gender"><option value="">Select gender</option><?php foreach (['Male','Female','Other'] as $option): ?><option <?= $values['gender'] === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?></select></div>
            <div class="col-12"><label class="form-label" for="address">Address</label><textarea class="form-control" id="address" name="address" rows="3" maxlength="2000"><?= e($values['address']) ?></textarea></div>
        </div><div class="mt-4"><button class="btn btn-warning" type="submit">Update student</button></div></form>
    </div></div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
