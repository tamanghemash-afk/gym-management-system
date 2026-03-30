<?php
// logout.php
require_once 'config/config.php';
session_unset();
session_destroy();

// Unset remember me cookie if set
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

header("Location: " . get_url('login.php'));
exit;
