<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Member.php';

requireLogin();
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['id'], $_POST['csrf_token'])
    && $_POST['csrf_token'] === ($_SESSION['csrf_token'] ?? ''))
{
    $memberClass = new Member($pdo);
    $memberClass->deleteMember((int)$_POST['id']);
}
redirect('admin/members.php');
?>