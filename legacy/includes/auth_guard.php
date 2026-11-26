<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    $scriptDirectory = str_replace("\\", "/", dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if (str_ends_with($scriptDirectory, '/students')) {
        $scriptDirectory = dirname($scriptDirectory);
    }
    header('Location: ' . rtrim($scriptDirectory, '/') . '/index.php');
    exit();
}
?>
