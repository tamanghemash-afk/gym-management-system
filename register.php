<?php
// register.php
require_once 'config/config.php';
require_once 'config/db.php';
require_once 'includes/auth.php';
require_once 'classes/Member.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    $email = clean($_POST['email']);
    $phone = clean($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $dob = clean($_POST['dob'] ?? null);
    $gender = clean($_POST['gender'] ?? null);

    // Validate email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $error = 'Email is already registered.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Register member
        $memberClass = new Member($pdo);
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'dob' => $dob,
            'gender' => $gender,
            'join_date' => date('Y-m-d'),
            'expiry_date' => date('Y-m-d'), // Pending payment/plan
            'status' => 'active'
        ];
        
        if ($memberClass->addMember($data)) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-bg py-5">
    <div class="container fade-in">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card auth-card border-0 p-5 bg-white shadow-lg">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-dark"><i class="fas fa-user-plus text-orange me-2"></i>Join FitLife</h2>
                        <p class="text-muted">Create your member account</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <div class="text-center mt-3">
                            <a href="<?= get_url('login.php') ?>" class="btn btn-orange rounded-pill px-5">Go to Login</a>
                        </div>
                    <?php else: ?>

                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Full Name</label>
                                <input type="text" name="name" class="form-control bg-light auth-input" required placeholder="John Doe" value="<?= clean($_POST['name'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Email Address</label>
                                <input type="email" name="email" class="form-control bg-light auth-input" required placeholder="email@example.com" value="<?= clean($_POST['email'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Phone Number</label>
                                <input type="text" name="phone" class="form-control bg-light auth-input" required placeholder="+1 234 567 8900" value="<?= clean($_POST['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Gender</label>
                                <select name="gender" class="form-select bg-light auth-input" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-medium">Date of Birth</label>
                            <input type="date" name="dob" class="form-control bg-light auth-input" required value="<?= clean($_POST['dob'] ?? '') ?>">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted fw-medium">Password</label>
                                <input type="password" name="password" class="form-control bg-light auth-input" required placeholder="••••••••" minlength="6">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted fw-medium">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control bg-light auth-input" required placeholder="••••••••">
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" required id="terms">
                            <label class="form-check-label text-muted small" for="terms">I agree to the <a href="#" class="text-orange">Terms & Conditions</a> and <a href="#" class="text-orange">Privacy Policy</a>.</label>
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-orange btn-lg fw-bold rounded-pill">Create Account</button>
                        </div>

                        <div class="text-center">
                            <span class="text-muted">Already have an account?</span> 
                            <a href="<?= get_url('login.php') ?>" class="text-orange fw-bold text-decoration-none">Login Here</a>
                        </div>
                    </form>
                    
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
