<?php
// includes/upload_helper.php

/**
 * Handle image uploads securely
 * @param array $fileArray $_FILES['photo']
 * @param string $uploadDir Output directory path relative to project root
 * @return string|false Relative path of the uploaded file or false on failure
 */
function uploadProfilePhoto($fileArray, $uploadDir, $dbPathPrefix) {
    if (!isset($fileArray) || $fileArray['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    if (!in_array($fileArray['type'], $allowedTypes)) {
        return false; // Invalid file type
    }
    
    if ($fileArray['size'] > $maxSize) {
        return false; // File too large
    }

    // Ensure directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $extension = pathinfo($fileArray['name'], PATHINFO_EXTENSION);
    $filename = 'profile_' . uniqid() . '.' . $extension;
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($fileArray['tmp_name'], $targetPath)) {
        // Return relative path for database storage (adjust based on where this is called from)
        return $dbPathPrefix . $filename; 
    }

    return false;
}
?>
