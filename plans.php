<?php
// admin/plans.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Plan.php';

requireLogin();
requireRole('admin');

$planClass = new Plan($pdo);
$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'name'             => clean($_POST['name']),
        'duration_months'  => (int)$_POST['duration_months'],
        'price'            => (float)$_POST['price'],
        'description'      => clean($_POST['description'] ?? ''),
        'features'         => clean($_POST['features'] ?? ''),
        'status'           => $_POST['status'] ?? 'active',
    ];
    if ($planClass->addPlan($data)) {
        $success = "Plan added successfully!";
    } else {
        $error = "Failed to add plan.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM membership_plans WHERE id = ?")->execute([(int)$_GET['delete']]);
    $success = "Plan deleted.";
}

// Handle toggle status
if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE membership_plans SET status = IF(status='active','inactive','active') WHERE id = ?");
    $stmt->execute([(int)$_GET['toggle']]);
    $success = "Plan status updated.";
}

$plans = $planClass->getAllPlans();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-tags text-orange me-2"></i>Membership Plans</h2>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-orange rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addPlanModal">
            <i class="fas fa-plus me-2"></i>Create New Plan
        </button>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="row fade-in">
    <?php foreach($plans as $p): ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="fw-bold text-navy mb-0"><?= clean($p['name']) ?></h5>
                    <?php if($p['status']=='active'): ?>
                        <span class="badge badge-soft-success">Active</span>
                    <?php else: ?>
                        <span class="badge badge-soft-danger">Inactive</span>
                    <?php endif; ?>
                </div>
                <div class="display-6 fw-bold text-orange mb-1">₹<?= number_format($p['price']) ?></div>
                <p class="text-muted small mb-3"><?= $p['duration_months'] ?> Month<?= $p['duration_months'] > 1 ? 's' : '' ?> Membership</p>
                <p class="text-muted small"><?= clean($p['description'] ?? '') ?></p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-4 px-4">
                <div class="d-flex gap-2">
                    <a href="plans.php?toggle=<?= $p['id'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill flex-fill">Toggle Status</a>
                    <a href="plans.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill flex-fill" onclick="return confirm('Delete this plan?')">Delete</a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Add Plan Modal -->
<div class="modal fade" id="addPlanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-navy">Create Membership Plan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Plan Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Gold Monthly">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Duration (Months) *</label>
                            <input type="number" name="duration_months" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Price (₹) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Features (one per line)</label>
                        <textarea name="features" class="form-control" rows="3" placeholder="Unlimited Access&#10;Locker Room&#10;Personal Trainer"></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-orange rounded-pill px-5 fw-bold">Save Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>