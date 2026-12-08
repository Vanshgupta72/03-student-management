<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if (!empty($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $rawUsername = $_POST['username'] ?? '';
    $rawPassword = $_POST['password'] ?? '';

    // Reject unexpected form shapes instead of coercing arrays or objects.
    $username = is_string($rawUsername) ? trim($rawUsername) : '';
    $password = is_string($rawPassword) ? $rawPassword : '';

    // Keep login work bounded and match the database username column.
    if (
        $username === ''
        || $password === ''
        || mb_strlen($username) > 80
        || strlen($password) > 1024
    ) {
        $error = 'Invalid username or password.';
    } else {
        $stmt = $conn->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            redirect('dashboard.php');
        }
        $error = 'Invalid username or password.';
    }
}

$pageTitle = 'Login | Student Management';
require __DIR__ . '/includes/header.php';
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h1 class="h4 mb-0">Student Management System</h1>
                </div>
                <div class="card-body p-4">
                    <?php require __DIR__ . '/includes/flash.php'; ?>
                    <?php if ($error !== ''): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
                    <form method="post" action="<?= e(url('index.php')) ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input id="username" name="username" class="form-control" autocomplete="username" required maxlength="80">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input id="password" type="password" name="password" class="form-control" autocomplete="current-password" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Log in</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
