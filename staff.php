<?php
// admin/staff.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Staff.php';

requireLogin();
requireRole('admin');

$staffClass = new Staff($pdo);
$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'name'           => clean($_POST['name']),
        'email'          => clean($_POST['email']),
        'password'       => $_POST['password'],
        'phone'          => clean($_POST['phone']),
        'role'           => $_POST['role'],
        'designation'    => clean($_POST['designation']),
        'salary'         => (float)$_POST['salary'],
        'shift'          => clean($_POST['shift'] ?? ''),
        'specialization' => clean($_POST['specialization'] ?? ''),
        'hire_date'      => $_POST['hire_date'],
        'status'         => 'active',
    ];
    if ($staffClass->addStaff($data)) {
        $success = "Staff member added successfully!";
    } else {
        $error = "Failed to add staff. Email may already exist.";
    }
}

$staff = $staffClass->getAllStaff();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-user-tie text-orange me-2"></i>Staff & Trainers</h2>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-orange rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="fas fa-plus me-2"></i>Add Staff Member
        </button>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Name</th>
                        <th>Role</th>
                        <th>Designation</th>
                        <th>Phone</th>
                        <th>Shift</th>
                        <th>Hire Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($staff as $s): ?>
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold"><?= clean($s['name']) ?></div>
                            <small class="text-muted"><?= clean($s['email']) ?></small>
                        </td>
                        <td><span class="badge bg-primary text-capitalize"><?= clean($s['role']) ?></span></td>
                        <td><?= clean($s['designation']) ?></td>
                        <td><?= clean($s['phone']) ?></td>
                        <td><?= clean($s['shift'] ?? '—') ?></td>
                        <td><?= date('M d, Y', strtotime($s['hire_date'])) ?></td>
                        <td>
                            <?php if($s['status']=='active'): ?>
                                <span class="badge badge-soft-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-soft-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-navy">Add Staff / Trainer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Password *</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Role *</label>
                            <select name="role" class="form-select" required>
                                <option value="trainer">Trainer</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Designation</label>
                            <input type="text" name="designation" class="form-control" placeholder="e.g. Head Trainer">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Salary (₹)</label>
                            <input type="number" name="salary" class="form-control" step="0.01">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Shift</label>
                            <input type="text" name="shift" class="form-control" placeholder="e.g. Morning">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Hire Date *</label>
                            <input type="date" name="hire_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Specialization</label>
                            <input type="text" name="specialization" class="form-control" placeholder="e.g. Weight Training, Yoga">
                        </div>
                    </div>
                    <div class="text-end mt-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-orange rounded-pill px-5 fw-bold">Add Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>