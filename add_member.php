<?php
// admin/add_member.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../classes/Member.php';
require_once '../classes/Plan.php';
require_once '../classes/Staff.php';

requireLogin();
requireRole('admin');

$planClass = new Plan($pdo);
$plans = $planClass->getActivePlans();

$staffClass = new Staff($pdo);
$trainers = $staffClass->getTrainers();

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $memberClass = new Member($pdo);
    
    $join_date = $_POST['join_date'] ?? date('Y-m-d');
    $expiry_date = $join_date;
    $status = 'pending';
    
    if (!empty($_POST['plan_id'])) {
        $selectedPlan = $planClass->getPlanById($_POST['plan_id']);
        if ($selectedPlan) {
            $months = $selectedPlan['duration_months'];
            $expiry_date = date('Y-m-d', strtotime("+$months months", strtotime($join_date)));
            $status = 'active'; 
        }
    }
    
    $data = [
        'name' => clean($_POST['name']),
        'email' => clean($_POST['email']),
        'phone' => clean($_POST['phone']),
        'password' => 'gym123', 
        'dob' => empty($_POST['dob']) ? null : clean($_POST['dob']),
        'gender' => clean($_POST['gender']),
        'address' => clean($_POST['address']),
        'emergency_contact' => clean($_POST['emergency_contact']),
        'blood_group' => clean($_POST['blood_group']),
        'plan_id' => empty($_POST['plan_id']) ? null : $_POST['plan_id'],
        'join_date' => $join_date,
        'expiry_date' => $expiry_date,
        'trainer_id' => empty($_POST['trainer_id']) ? null : $_POST['trainer_id'],
        'height' => empty($_POST['height']) ? null : $_POST['height'],
        'weight' => empty($_POST['weight']) ? null : $_POST['weight'],
        'status' => $status
    ];
    
    if ($memberClass->addMember($data)) {
        $success = "Member added successfully. Default password is 'gym123'.";
    } else {
        $error = "Failed to add member. Email might already exist in the system.";
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
<?php include '../includes/navbar.php'; ?>

<style>
.step { display: none; }
.step.active { display: block; animation: fadeIn 0.5s; }
.step-indicator { 
    width: 35px; height: 35px; 
    border-radius: 50%; 
    background: #e9ecef; 
    color: #6c757d; 
    display: flex; align-items: center; justify-content: center; 
    font-weight: bold; font-size: 1.1rem;
}
.step-indicator.active { background: var(--primary-color); color: white; box-shadow: 0 0 10px rgba(255,107,53,0.3); }
.step-indicator.completed { background: #198754; color: white; }
.step-line { flex-grow: 1; height: 4px; background: #e9ecef; margin: 0 10px; border-radius: 2px; }
.step-line.active { background: var(--primary-color); }
</style>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0">Add New Member</h2>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <a href="members.php" class="btn btn-light shadow-sm border rounded-pill px-4">Cancel</a>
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
    <div class="card-body p-5">
        
        <!-- Progress Bar -->
        <div class="d-flex align-items-center mb-5 px-lg-5">
            <div class="step-indicator active" id="ind-1">1</div>
            <div class="step-line" id="line-1"></div>
            <div class="step-indicator" id="ind-2">2</div>
            <div class="step-line" id="line-2"></div>
            <div class="step-indicator" id="ind-3">3</div>
        </div>

        <form method="POST" id="addMemberForm">
            <!-- Step 1: Personal Info -->
            <div class="step active" id="step-1">
                <h4 class="mb-4 text-orange border-bottom pb-2">1. Personal Information</h4>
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
                        <label class="form-label text-muted fw-medium">Gender</label>
                        <select name="gender" class="form-select bg-light">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Date of Birth</label>
                        <input type="date" name="dob" class="form-control bg-light">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Blood Group</label>
                        <select name="blood_group" class="form-select bg-light">
                            <option value="">Select Option</option>
                            <option value="A+">A+</option><option value="A-">A-</option>
                            <option value="B+">B+</option><option value="B-">B-</option>
                            <option value="O+">O+</option><option value="O-">O-</option>
                            <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label text-muted fw-medium">Address</label>
                        <textarea name="address" class="form-control bg-light" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Emergency Contact Info</label>
                        <input type="text" name="emergency_contact" class="form-control bg-light">
                    </div>
                </div>
                <div class="text-end mt-4">
                    <button type="button" class="btn btn-orange rounded-pill px-5 fw-bold" onclick="nextStep(2)">Next Step <i class="fas fa-arrow-right ms-2"></i></button>
                </div>
            </div>

            <!-- Step 2: Plan -->
            <div class="step" id="step-2">
                <h4 class="mb-4 text-orange border-bottom pb-2">2. Membership Settings</h4>
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold mb-3">Select Membership Plan</label>
                        <div class="row">
                            <?php foreach($plans as $p): ?>
                            <div class="col-lg-4 col-md-6 mb-3">
                                <label class="w-100">
                                    <input type="radio" name="plan_id" value="<?= $p['id'] ?>" class="d-none peer">
                                    <div class="card cursor-pointer border hover-shadow" style="cursor:pointer; transition: 0.3s;" onclick="$('.plan-card').removeClass('border-orange bg-orange bg-opacity-10 shadow-sm').addClass('bg-white'); $(this).addClass('border-orange bg-orange bg-opacity-10 shadow-sm').removeClass('bg-white');">
                                        <div class="card-body plan-card rounded">
                                            <h5 class="fw-bold text-dark"><?= clean($p['name']) ?></h5>
                                            <h3 class="text-orange my-3">$<?= number_format($p['price'],2) ?></h3>
                                            <p class="text-muted small mb-0"><i class="fas fa-clock me-1"></i> <?= clean($p['duration_months']) ?> Months Duration</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Join Date *</label>
                        <input type="date" name="join_date" class="form-control bg-light" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Assign Trainer</label>
                        <select name="trainer_id" class="form-select bg-light">
                            <option value="">No Trainer Required</option>
                            <?php foreach($trainers as $t): ?>
                            <option value="<?= $t['id'] ?>"><?= clean($t['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium" onclick="prevStep(1)"><i class="fas fa-arrow-left me-2"></i> Previous</button>
                    <button type="button" class="btn btn-orange rounded-pill px-5 fw-bold" onclick="nextStep(3)">Next Step <i class="fas fa-arrow-right ms-2"></i></button>
                </div>
            </div>

            <!-- Step 3: Physical Info & Confirm -->
            <div class="step" id="step-3">
                <h4 class="mb-4 text-orange border-bottom pb-2">3. Physical Details & Confirmation</h4>
                <div class="row mb-4 gx-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Height (cm)</label>
                        <input type="number" step="0.01" name="height" class="form-control bg-light" placeholder="e.g. 175">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted fw-medium">Weight (kg)</label>
                        <input type="number" step="0.01" name="weight" class="form-control bg-light" placeholder="e.g. 70">
                    </div>
                </div>
                
                <div class="alert alert-info border-info d-flex align-items-center mb-5">
                    <i class="fas fa-info-circle fs-3 me-3 text-info"></i> 
                    <div>
                        <strong>Almost done!</strong><br>
                        Please review all information. Once saved, a default password <b>'gym123'</b> will be applied to this member account. They should change it upon their first login.
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-light border shadow-sm rounded-pill px-4 fw-medium" onclick="prevStep(2)"><i class="fas fa-arrow-left me-2"></i> Previous</button>
                    <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold btn-lg shadow"><i class="fas fa-check me-2"></i> Save Member Profile</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function nextStep(step) {
    $('.step').removeClass('active');
    $('#step-' + step).addClass('active');
    
    $('#ind-' + (step-1)).addClass('completed').removeClass('active').html('<i class="fas fa-check"></i>');
    $('#ind-' + step).addClass('active');
    $('#line-' + (step-1)).addClass('active');
}
function prevStep(step) {
    $('.step').removeClass('active');
    $('#step-' + step).addClass('active');
    
    $('#ind-' + step).addClass('active').removeClass('completed').html(step);
    $('#ind-' + (step+1)).removeClass('active');
    $('#line-' + step).removeClass('active');
}
</script>

<?php include '../includes/footer.php'; ?>
