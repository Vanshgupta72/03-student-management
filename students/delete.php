<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth_guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); header('Allow: POST'); exit('Method not allowed.');
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { set_flash('danger', 'Invalid student ID.'); redirect('students/view.php'); }
$stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
$stmt->bind_param('i', $id); $stmt->execute();
$deleted = $stmt->affected_rows; $stmt->close();
set_flash($deleted ? 'success' : 'warning', $deleted ? 'Student deleted successfully.' : 'Student record was not found.');
redirect('students/view.php');
