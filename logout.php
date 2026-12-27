<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    unset($_SESSION['uid']);
    session_regenerate_id(true);
    flash('info', 'تم تسجيل الخروج.');
}
redirect('index.php');
