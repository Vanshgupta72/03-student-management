<?php
// Local-development defaults; override with environment variables on deployment.
$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'student_management';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Database connection failed. Check the server configuration.');
}

mysqli_set_charset($conn, 'utf8mb4');
?>
