<?php
// admin/members.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Member.php';
require_once '../classes/Plan.php';
require_once '../classes/Staff.php';

requireLogin();
requireRole('admin');

$memberClass = new Member($pdo);
$planClass   = new Plan($pdo);
$staffClass  = new Staff($pdo);

$success = ''; $error = '';

// Handle Add Member
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action'] ?? '') == 'add') {
    $data = [
        'name'              => clean($_POST['name']),
        'email'             => clean($_POST['email']),
        'password'          => $_POST['password'],
        'phone'             => clean($_POST['phone']),
        'dob'               => $_POST['dob'] ?? null,
        'gender'            => $_POST['gender'] ?? null,
        'address'           => clean($_POST['address'] ?? ''),
        'blood_group'       => clean($_POST['blood_group'] ?? ''),
        'emergency_contact' => clean($_POST['emergency_contact'] ?? ''),
        'plan_id'           => $_POST['plan_id'] ?? null,
        'trainer_id'        => $_POST['trainer_id'] ?? null,
        'join_date'         => $_POST['join_date'],
        'expiry_date'       => $_POST['expiry_date'],
        'height'            => $_POST['height'] ?? null,
        'weight'            => $_POST['weight'] ?? null,
        'status'            => $_POST['status'] ?? 'active',
    ];
    if ($memberClass->addMember($data)) {
        $success = "Member added successfully!";
    } else {
        $error = "Failed to add member. Email may already exist.";
    }
}

// Handle Delete Member via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action'] ?? '') == 'delete') {
    $del_id = (int)$_POST['del_id'];
    if ($memberClass->deleteMember($del_id)) {
        $success = "Member deleted successfully.";
    } else {
        $error = "Could not delete member.";
    }
}

$members  = $memberClass->getAllMembers();
$plans    = $planClass->getActivePlans();
$trainers = $staffClass->getTrainers();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-users text-orange me-2"></i>Member Management</h2>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-orange rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addMemberModal">
            <i class="fas fa-plus me-2"></i>Add New Member
        </button>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger alert-dismissible fade show"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Member</th>
                        <th>Membership No</th>
                        <th>Plan</th>
                        <th>Join Date</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($members as $m): ?>
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center">
                                <img src="<?= get_url($m['photo'] ?? 'assets/images/default-avatar.png') ?>" class="rounded-circle me-3 border" width="42" height="42" style="object-fit:cover">
                                <div>
                                    <div class="fw-bold"><?= clean($m['name']) ?></div>
                                    <small class="text-muted"><?= clean($m['email']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td><span class="font-monospace text-muted small"><?= clean($m['membership_no']) ?></span></td>
                        <td><?= clean($m['plan_name'] ?? 'No Plan') ?></td>
                        <td><?= date('M d, Y', strtotime($m['join_date'])) ?></td>
                        <td><?= date('M d, Y', strtotime($m['expiry_date'])) ?></td>
                        <td>
                            <?php if($m['status']=='active'): ?>
                                <span class="badge badge-soft-success">Active</span>
                            <?php elseif($m['status']=='expired'): ?>
                                <span class="badge badge-soft-danger">Expired</span>
                            <?php else: ?>
                                <span class="badge badge-soft-warning">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_member.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-light border text-warning" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this member? This cannot be undone.')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="del_id" value="<?= $m['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-navy"><i class="fas fa-user-plus text-orange me-2"></i>Register New Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Full Name *</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Password *</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Date of Birth</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Blood Group</label>
                            <input type="text" name="blood_group" class="form-control" placeholder="e.g. A+">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Height (cm)</label>
                            <input type="number" name="height" class="form-control" step="0.01">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Weight (kg)</label>
                            <input type="number" name="weight" class="form-control" step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Membership Plan</label>
                            <select name="plan_id" class="form-select">
                                <option value="">No Plan</option>
                                <?php foreach($plans as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= clean($p['name']) ?> — ₹<?= $p['price'] ?>/<?= $p['duration_months'] ?>mo</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Assign Trainer</label>
                            <select name="trainer_id" class="form-select">
                                <option value="">No Trainer</option>
                                <?php foreach($trainers as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= clean($t['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Join Date *</label>
                            <input type="date" name="join_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Expiry Date *</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-medium">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="expired">Expired</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium">Address</label>
                            <textarea name="address" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Emergency Contact</label>
                            <input type="text" name="emergency_contact" class="form-control">
                        </div>
                    </div>
                    <div class="text-end mt-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-orange rounded-pill px-5 fw-bold"><i class="fas fa-save me-2"></i>Save Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
