<?php
// admin/add_plan.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Plan.php';

requireLogin();
requireRole('admin');

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $planClass = new Plan($pdo);
    
    $data = [
        'name' => clean($_POST['name']),
        'duration_months' => (int)$_POST['duration_months'],
        'price' => (float)$_POST['price'],
        'description' => clean($_POST['description']),
        'features' => clean($_POST['features']),
        'status' => 'active'
    ];
    
    if ($planClass->addPlan($data)) {
        $success = "Plan added successfully.";
    } else {
        $error = "Failed to add plan.";
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0">Add Membership Plan</h2>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="plans.php" class="btn btn-light shadow-sm border rounded-pill px-4">Cancel</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card border-0 shadow-sm fade-in mb-5">
    <div class="card-body p-4 p-md-5">
        <form method="POST">
            <div class="row gx-4">
                <div class="col-md-12 mb-3">
                    <label class="form-label text-muted fw-medium">Plan Name *</label>
                    <input type="text" name="name" class="form-control bg-light" required placeholder="e.g. Premium Annual - Gold">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Duration (Months) *</label>
                    <input type="number" name="duration_months" class="form-control bg-light" required min="1" placeholder="e.g. 12">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Price (₹) *</label>
                    <input type="number" step="0.01" name="price" class="form-control bg-light" required min="0" placeholder="e.g. 299.99">
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label text-muted fw-medium">Short Description</label>
                    <textarea name="description" class="form-control bg-light" rows="2" placeholder="Brief info about the plan..."></textarea>
                </div>
                <div class="col-md-12 mb-4">
                    <label class="form-label text-muted fw-medium">Features (One per line)</label>
                    <textarea name="features" class="form-control bg-light" rows="5" placeholder="Access to all equipment&#10;Free locker&#10;1 Personal Training Session..."></textarea>
                    <div class="form-text mt-2"><i class="fas fa-info-circle me-1"></i> Press Enter to separate each feature. It will be displayed as a checklist.</div>
                </div>
            </div>

            <div class="text-end mt-2">
                <button type="submit" class="btn btn-orange px-5 py-2 fw-bold rounded-pill shadow-sm"><i class="fas fa-save me-2"></i> Save Plan</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
