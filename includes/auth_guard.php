<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (empty($_SESSION['user_id'])) {
    set_flash('warning', 'Please log in to continue.');
    redirect('index.php');
}
