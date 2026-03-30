<?php
// config/config.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application settings
// Adjust BASE_URL if your folder is named differently or located elsewhere in htdocs
define('BASE_URL', 'http://localhost/gms/gym-management/');
define('ROOT_PATH', dirname(__DIR__) . '/');

// Helper function to get URLs safely
function get_url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

// Helper function to redirect
function redirect($path) {
    header("Location: " . get_url($path));
    exit;
}

// Function to safely output text (XSS prevention)
function clean($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>
