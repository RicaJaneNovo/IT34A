<?php
require_once __DIR__ . '/../config/config.php';

if (isset($_SESSION['user_id'])) {
    logActivity(
        $pdo,
        $_SESSION['user_id'],
        $_SESSION['user_username'],
        'logout',
        'success'
    );
}


endUserSession($pdo);

$_SESSION = [];
session_destroy();

header('Location: /IT34A-1/auth/login.php');
exit;
