<?php
// trainer/dashboard.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('trainer'); 

$trainer_id = $_SESSION['user_id'];

// 1. Get TOTAL Clients assigned to this trainer
$stmt = $pdo->prepare("SELECT COUNT(*) FROM members WHERE trainer_id = ?");
$stmt->execute([$trainer_id]);
$total_clients = $stmt->fetchColumn();

// 2. Get Count of clients who worked out TODAY
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT user_id) FROM workout_logs 
                       WHERE user_id IN (SELECT user_id FROM members WHERE trainer_id = ?) 
                       AND completed_at = CURDATE()");
$stmt->execute([$trainer_id]);
$active_today = $stmt->fetchColumn();

// 3. Fetch List of My Clients for the table
$stmt = $pdo->prepare("SELECT m.id, u.name, u.photo, p.name as plan_name, m.status 
                       FROM members m 
                       JOIN users u ON m.user_id = u.id 
                       LEFT JOIN membership_plans p ON m.plan_id = p.id
                       WHERE m.trainer_id = ? LIMIT 5");
$stmt->execute([$trainer_id]);
$my_clients = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-8">
        <h2 class="fw-bold text-navy">Coach Dashboard: <?= clean($_SESSION['name']) ?> 👋</h2>
        <p class="text-muted">Monitor your clients' progress and manage their schedules.</p>
    </div>
</div>

<div class="row fade-in mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm bg-navy text-white h-100">
            <div class="card-body text-center p-4">
                <i class="fas fa-users fa-3x mb-3 opacity-75"></i>
                <h3 class="fw-bold mb-1"><?= $total_clients ?></h3>
                <p class="mb-0 fw-medium">Total Clients</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm bg-gradient text-white h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-center p-4">
                <i class="fas fa-fire fa-3x mb-3 opacity-75"></i>
                <h3 class="fw-bold mb-1"><?= $active_today ?></h3>
                <p class="mb-0 fw-medium">Sessions Today</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body text-center p-4">
                <i class="fas fa-chart-line fa-3x mb-3 opacity-75"></i>
                <h3 class="fw-bold mb-1">92%</h3>
                <p class="mb-0 fw-medium">Engagement Rate</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <h5 class="fw-bold text-navy mb-0">My Clients</h5>

                <a href="my_members.php" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Member</th>
                                <th>Plan</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($my_clients as $c): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="../<?= $c['photo'] ?? 'assets/img/default-user.png' ?>" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                        <span class="fw-bold"><?= htmlspecialchars($c['name']) ?></span>
                                    </div>
                                </td>
                                <td><span class="badge border bg-light text-dark"><?= $c['plan_name'] ?></span></td>
                                <td>
                                    <span class="badge bg-<?= $c['status'] == 'active' ? 'success' : 'danger' ?>-soft text-<?= $c['status'] == 'active' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($c['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="my_members.php" class="btn btn-sm btn-outline-primary">View Directory</a>
                                </td>

                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($my_clients)): ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No clients assigned to you yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="fw-bold text-navy mb-0">Trainer Shortcuts</h5>
            </div>
            <div class="card-body">
                <a href="my_members.php" class="btn btn-white border w-100 mb-2 py-3 text-start shadow-sm rounded-3">
                    <i class="fas fa-user-friends text-primary me-2"></i> Client Directory
                </a>

            </div>
        </div>
    </div>
</div>

<style>
.bg-navy { background-color: #0a192f; }
.text-navy { color: #0a192f; }
.bg-orange { background-color: #ff6b00; }
.bg-success-soft { background-color: #e8fadf; color: #28a745; }
.bg-danger-soft { background-color: #fee2e2; color: #dc3545; }
.btn-white:hover { background-color: #f8f9fa; transform: translateY(-2px); transition: 0.2s; }
</style>

<?php include '../includes/footer.php'; ?>