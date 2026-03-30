<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
// login.php
require_once 'config/config.php';
require_once 'config/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] !== 'active') {
            $error = 'Your account is currently inactive. Please contact administration.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['photo'] = $user['photo'];
            
            // Simple Remember Me logic (for real prod use secure tokens)
            if (isset($_POST['remember'])) {
                setcookie('remember_token', $user['id'], time() + (86400 * 30), "/"); 
            }

            redirect('index.php');
        }
    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-bg d-flex align-items-center justify-content-center">
    <div class="container fade-in">
        <div class="row w-100 m-0">
            <!-- Left Side / Branding -->
            <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-center text-white p-5 pe-lg-5" style="text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                <h1 class="display-3 fw-bold mb-4">Unleash Your<br><span class="text-orange">Potential</span></h1>
                <p class="lead mb-5">Join the best gym management system to track your progress, attend classes, and stay fit!</p>
                <div class="mt-auto">
                    <p class="mb-0 text-white-50">© <?= date('Y') ?> FitLife Gym Management System</p>
                </div>
            </div>
            
            <!-- Right Side / Form -->
            <div class="col-lg-5 col-md-8 mx-auto col-sm-10">
                <div class="card auth-card border-0 p-5 bg-white">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-dark"><i class="fas fa-dumbbell text-orange me-2"></i>FitLife</h2>
                        <p class="text-muted">Welcome Back! Please login to your account.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-medium">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 bg-light auth-input" required placeholder="you@example.com">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-medium d-flex justify-content-between">
                                Password
                                <a href="#" class="text-orange text-decoration-none small">Forgot Password?</a>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 bg-light auth-input" required placeholder="••••••••">
                                <span class="input-group-text bg-light border-start-0" style="cursor: pointer;" onclick="togglePassword('password', 'toggleIcon')">
                                    <i class="fas fa-eye-slash text-muted" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember">
                            <label class="form-check-label text-muted" for="remember">Remember me</label>
                        </div>

                        <div class="d-grid mb-4">
                            <button type="submit" class="btn btn-orange btn-lg fw-bold rounded-pill">Login Now</button>
                        </div>

                        <div class="text-center">
                            <span class="text-muted">Don't have an account?</span> 
                            <a href="<?= get_url('register.php') ?>" class="text-orange fw-bold text-decoration-none">Register Here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
