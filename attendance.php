<?php
// member/attendance.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('member');

// Get member ID
$stmt = $pdo->prepare("SELECT id FROM members WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$member_id = $stmt->fetchColumn();

// Fetch history
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE member_id = ? ORDER BY date DESC, check_in DESC");
$stmt->execute([$member_id]);
$attendance = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-calendar-check text-orange me-2"></i> My Attendance Log</h2>
    </div>
</div>

<div class="card border-0 shadow-sm fade-in mb-5">
    <div class="card-body p-4 p-md-5">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100 align-middle text-center">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="ps-3 text-start">Date of Visit</th>
                        <th>Time In</th>
                        <th>Time Out</th>
                        <th>Workout Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($attendance)): ?>
                    <tr><td colspan="4" class="text-center py-4 text-muted">You haven't checked in yet. Time to hit the gym! 💪</td></tr>
                    <?php else: ?>
                    <?php foreach($attendance as $a): ?>
                    <tr>
                        <td class="ps-3 text-start">
<div class="fw-bold text-dark fs-6"><i class="far fa-calendar-alt text-muted me-2"></i><?= date('l, M d, Y', strtotime($a['date'])) ?></div>
                        </td>
                        <td><span class="badge border bg-light text-dark px-3 py-2 fw-medium shadow-sm"><i class="fas fa-arrow-right text-success me-1"></i> <?= date('h:i A', strtotime($a['check_in'])) ?></span></td>
                        <td>
                            <?php if($a['check_out']): ?>
                                <span class="badge border bg-light text-dark px-3 py-2 fw-medium shadow-sm"><i class="fas fa-arrow-left text-danger me-1"></i> <?= date('h:i A', strtotime($a['check_out'])) ?></span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm heartbeat-animation text-uppercase fw-bold">Currently Active</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                                if($a['duration_minutes']) {
                                    $hrs = floor($a['duration_minutes'] / 60);
                                    $mins = $a['duration_minutes'] % 60;
                                    echo "<span class='badge bg-navy text-white px-3 py-2 fw-bold fs-6 shadow-sm'>" . ($hrs > 0 ? "{$hrs}h {$mins}m" : "{$mins}m") . "</span>";
                                } else {
                                    echo "<span class='text-muted'>-</span>";
                                }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@keyframes heartbeat {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}
.heartbeat-animation { animation: heartbeat 1.5s infinite; }
</style>

<?php include '../includes/footer.php'; ?>
