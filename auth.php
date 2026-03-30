<?php
// includes/auth.php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function requireRole($role) {
    if (!hasRole($role)) {
        // Redirect to appropriate dashboard based on actual role
        if (hasRole('admin')) redirect('admin/dashboard.php');
        if (hasRole('trainer')) redirect('trainer/dashboard.php');
        if (hasRole('member')) redirect('member/dashboard.php');
        redirect('login.php');
    }
}
?>
