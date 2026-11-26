<?php
declare(strict_types=1);

/**
 * Database connection. Configure DB_HOST, DB_USER, DB_PASS and DB_NAME
 * in the PHP process environment. Local XAMPP defaults are for development only.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'student_management';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('Student Management DB connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check the database service and configuration.');
}
