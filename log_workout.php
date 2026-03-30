<?php
// member/log_workout.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
requireLogin();
header('Content-Type: application/json');


if (isset($_POST['workout_id'])) {
    $uid = $_SESSION['user_id'];
    $wid = (int)$_POST['workout_id']; // Cast to int for safety
    
    $stmt = $pdo->prepare("INSERT IGNORE INTO workout_logs (user_id, workout_id, completed_at) VALUES (?, ?, CURDATE())");
    if ($stmt->execute([$uid, $wid])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
}
exit;