<?php
// index.php
require_once 'config/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    if (hasRole('admin')) redirect('admin/dashboard.php');
    else if (hasRole('trainer')) redirect('trainer/dashboard.php');
    else redirect('member/dashboard.php');
} else {
    redirect('login.php');
}
