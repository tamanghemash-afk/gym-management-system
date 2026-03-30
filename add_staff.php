<?php
// admin/add_staff.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Staff.php';

requireLogin();
requireRole('admin');

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staffClass = new Staff($pdo);
    
    // Check email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([clean($_POST['email'])]);
    if ($stmt->fetch()) {
        $error = "Email already exists!";
    } else {
        $data = [
            'name' => clean($_POST['name']),
            'email' => clean($_POST['email']),
            'phone' => clean($_POST['phone']),
            'password' => 'staff123',
            'role' => clean($_POST['role']),
            'designation' => clean($_POST['designation']),
            'salary' => empty($_POST['salary']) ? null : $_POST['salary'],
            'shift' => clean($_POST['shift']),
            'specialization' => clean($_POST['specialization']),
            'hire_date' => clean($_POST['hire_date'])
        ];
        
        if ($staffClass->addStaff($data)) {
            $success = "Staff added successfully. Default password is 'staff123'.";
        } else {
            $error = "Failed to add staff member.";
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0">Add Staff / Trainer</h2>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="staff.php" class="btn btn-light shadow-sm border rounded-pill px-4">Cancel</a>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm fade-in mb-5">
    <div class="card-body p-4 p-md-5">
        <form method="POST">
            <div class="row gx-4">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Full Name *</label>
                    <input type="text" name="name" class="form-control bg-light" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Email Address *</label>
                    <input type="email" name="email" class="form-control bg-light" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Phone *</label>
                    <input type="text" name="phone" class="form-control bg-light" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Role *</label>
                    <select name="role" class="form-select bg-light" required>
                        <option value="trainer">Trainer</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                
                <hr class="my-4 text-muted">
                
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Designation</label>
                    <input type="text" name="designation" class="form-control bg-light" placeholder="e.g. Senior Coach">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Specialization</label>
                    <input type="text" name="specialization" class="form-control bg-light" placeholder="e.g. Weightlifting, Yoga">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Salary / Rate ($)</label>
                    <input type="number" step="0.01" name="salary" class="form-control bg-light">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Shift Time</label>
                    <input type="text" name="shift" class="form-control bg-light" placeholder="e.g. 09:00 AM - 05:00 PM">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Hire Date *</label>
                    <input type="date" name="hire_date" class="form-control bg-light" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-orange px-5 py-2 fw-bold rounded-pill shadow-sm"><i class="fas fa-save me-2"></i> Save Staff Member</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
