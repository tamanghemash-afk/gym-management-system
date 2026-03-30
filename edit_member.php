<?php
// admin/edit_member.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Member.php';
require_once '../classes/Plan.php';
require_once '../classes/Staff.php';

requireLogin();
requireRole('admin');

if (!isset($_GET['id'])) redirect('admin/members.php');
$id = $_GET['id'];

$planClass = new Plan($pdo);
$plans = $planClass->getAllPlans();

$staffClass = new Staff($pdo);
$trainers = $staffClass->getTrainers();

$memberClass = new Member($pdo);
$member = $memberClass->getMemberById($id);

if (!$member) redirect('admin/members.php');

$error = '';$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'name' => clean($_POST['name']),
        'email' => clean($_POST['email']),
        'phone' => clean($_POST['phone']),
        'dob' => empty($_POST['dob']) ? null : clean($_POST['dob']),
        'gender' => clean($_POST['gender']),
        'address' => clean($_POST['address']),
        'emergency_contact' => clean($_POST['emergency_contact']),
        'blood_group' => clean($_POST['blood_group']),
        'plan_id' => empty($_POST['plan_id']) ? null : $_POST['plan_id'],
        'expiry_date' => $_POST['expiry_date'],
        'trainer_id' => empty($_POST['trainer_id']) ? null : $_POST['trainer_id'],
        'height' => empty($_POST['height']) ? null : $_POST['height'],
        'weight' => empty($_POST['weight']) ? null : $_POST['weight'],
        'status' => $_POST['status']
    ];
    
    if ($memberClass->updateMember($id, $data)) {
        $success = "Member Profile updated successfully.";
        $member = $memberClass->getMemberById($id); // Refresh
    } else {
        $error = "Failed to update member.";
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0">Edit Member</h2>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="members.php" class="btn btn-light shadow-sm border rounded-pill px-4">Back to List</a>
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
            <h5 class="text-orange mb-3 border-bottom pb-2 fw-bold"><i class="fas fa-user me-2"></i>Personal Information</h5>
            <div class="row gx-4">
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Full Name</label>
                    <input type="text" name="name" class="form-control bg-light" value="<?= clean($member['name']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Email Address</label>
                    <input type="email" name="email" class="form-control bg-light" value="<?= clean($member['email']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Phone</label>
                    <input type="text" name="phone" class="form-control bg-light" value="<?= clean($member['phone']) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Gender</label>
                    <select name="gender" class="form-select bg-light">
                        <option value="Male" <?= $member['gender']=='Male'?'selected':'' ?>>Male</option>
                        <option value="Female" <?= $member['gender']=='Female'?'selected':'' ?>>Female</option>
                        <option value="Other" <?= $member['gender']=='Other'?'selected':'' ?>>Other</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Date of Birth</label>
                    <input type="date" name="dob" class="form-control bg-light" value="<?= $member['dob'] ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Blood Group</label>
                    <input type="text" name="blood_group" class="form-control bg-light" value="<?= clean($member['blood_group']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Address</label>
                    <textarea name="address" class="form-control bg-light" rows="2"><?= clean($member['address']) ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-muted fw-medium">Emergency Contact Info</label>
                    <input type="text" name="emergency_contact" class="form-control bg-light mt-4" value="<?= clean($member['emergency_contact']) ?>">
                </div>
            </div>

            <h5 class="text-orange mb-3 mt-4 border-bottom pb-2 fw-bold"><i class="fas fa-id-card me-2"></i>Membership Details</h5>
            <div class="row gx-4">
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Plan</label>
                    <select name="plan_id" class="form-select bg-light">
                        <option value="">No Plan</option>
                        <?php foreach($plans as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $p['id']==$member['plan_id']?'selected':'' ?>><?= clean($p['name']) ?> ($<?= $p['price'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control bg-light" value="<?= $member['expiry_date'] ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Assigned Trainer</label>
                    <select name="trainer_id" class="form-select bg-light">
                        <option value="">None</option>
                        <?php foreach($trainers as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $t['id']==$member['trainer_id']?'selected':'' ?>><?= clean($t['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Status</label>
                    <select name="status" class="form-select bg-light">
                        <option value="active" <?= $member['status']=='active'?'selected':'' ?>>Active</option>
                        <option value="expired" <?= $member['status']=='expired'?'selected':'' ?>>Expired</option>
                        <option value="pending" <?= $member['status']=='pending'?'selected':'' ?>>Pending</option>
                    </select>
                </div>
            </div>

            <h5 class="text-orange mb-3 mt-4 border-bottom pb-2 fw-bold"><i class="fas fa-weight me-2"></i>Physical Details</h5>
            <div class="row mb-5 gx-4">
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Height (cm)</label>
                    <input type="number" step="0.01" name="height" class="form-control bg-light" value="<?= $member['height'] ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label text-muted fw-medium">Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" class="form-control bg-light" value="<?= $member['weight'] ?>">
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-orange px-5 py-2 fw-bold rounded-pill shadow-sm"><i class="fas fa-save me-2"></i> Update Member Profile</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
