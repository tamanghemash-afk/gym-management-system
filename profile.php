<?php
// 1. ALL LOGIC MUST STAY AT THE VERY TOP
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/upload_helper.php';

requireLogin();
requireRole('member');

$user_id = $_SESSION['user_id'];
$success = ''; 
$error = '';

// Fetch Profile Data
$stmt = $pdo->prepare("SELECT m.*, u.name, u.email, u.phone, u.photo 
                       FROM members m JOIN users u ON m.user_id = u.id 
                       WHERE m.user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

// =========================================================
// ALL POST LOGIC LIVES HERE — before any HTML is output
// =========================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    // --- Action 1: Update profile info and photo ---
    if ($_POST['action'] == 'update_profile') {
        $email = clean($_POST['email']);
        $phone = clean($_POST['phone']);
        $photoPath = null;
        
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploaded = uploadProfilePhoto($_FILES['photo'], '../uploads/member_photos/', 'uploads/member_photos/');
            if ($uploaded) { $photoPath = $uploaded; }
        }
        
        $updateQuery = "UPDATE users SET email = ?, phone = ?";
        $params = [$email, $phone];
        if ($photoPath) {
            $updateQuery .= ", photo = ?";
            $params[] = $photoPath;
            $_SESSION['photo'] = $photoPath;
        }
        $updateQuery .= " WHERE id = ?";
        $params[] = $user_id;
        
        $stmt = $pdo->prepare($updateQuery);
        if ($stmt->execute($params)) {
            $success = "Profile synced successfully!";
            // Refresh the local $profile variable so the page shows updated data
            $stmt = $pdo->prepare("SELECT m.*, u.name, u.email, u.phone, u.photo FROM members m JOIN users u ON m.user_id = u.id WHERE m.user_id = ?");
            $stmt->execute([$user_id]);
            $profile = $stmt->fetch();
        }
    }

    // --- Action 2: Change password ---
    // Uses elseif (not a separate if) so only ONE action runs per request.
    // The form sends: name="action" value="update_pwd"
    elseif ($_POST['action'] == 'update_pwd') {
        $current = $_POST['current_pwd'];
        $new_pwd  = $_POST['new_pwd'];
        $confirm  = $_POST['confirm_pwd'];

        // Fetch the current hashed password from the database
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $currentHash = $stmt->fetchColumn();

        // password_verify() is correct here — you never decode a hash, only check against it
        if (!password_verify($current, $currentHash)) {
            $error = "Current password is incorrect.";
        } elseif ($new_pwd !== $confirm) {
            $error = "New passwords do not match.";
        } elseif (strlen($new_pwd) < 6) {
            $error = "Password must be at least 6 characters.";
        } else {
            // Hash the new password before saving — never store plain text
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([password_hash($new_pwd, PASSWORD_DEFAULT), $user_id]);
            $success = "Password updated successfully!";
        }
    }

} // ← end of POST handler — ALL logic is above this line

// 2. INCLUDE HEADER/NAV AFTER ALL LOGIC IS DONE
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<style>
    :root {
        --neon-orange: #ff6b00;
        --neon-blue: #00d2ff;
        --glass-bg: rgba(255, 255, 255, 0.9);
    }
    .crazy-card {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        transition: transform 0.3s ease;
    }
    .profile-img-container {
        position: relative;
        padding: 5px;
        background: linear-gradient(45deg, var(--neon-orange), var(--neon-blue));
        border-radius: 50%;
        display: inline-block;
        animation: rotateGradient 4s linear infinite;
    }
    @keyframes rotateGradient {
        0% { filter: hue-rotate(0deg); }
        100% { filter: hue-rotate(360deg); }
    }
    .profile-img-container img { border: 4px solid white; background: #eee; }
    .stat-box {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 15px;
        border-left: 5px solid var(--neon-orange);
        margin-bottom: 20px;
    }
    .btn-crazy {
        background: linear-gradient(45deg, #ff6b00, #ff9e00);
        color: white; border: none; font-weight: 800; border-radius: 50px;
    }
</style>

<div class="container-fluid pb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-navy"><span class="text-orange">#</span> USER_PROFILE_V2</h2>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success border-0 rounded-pill shadow-sm mb-4"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger border-0 rounded-pill shadow-sm mb-4"><?= $error ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card crazy-card shadow-lg text-center py-5">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="profile-img-container mb-3 shadow-lg">
                        <img src="<?= get_url($profile['photo'] ?? 'assets/images/default-avatar.png') ?>" 
                             class="rounded-circle" width="130" height="130" style="object-fit: cover;">
                    </div>

                    <div class="px-4">
                        <input type="file" name="photo" class="form-control form-control-sm mb-3 rounded-pill shadow-sm">
                        <h3 class="fw-bold text-navy mb-0"><?= strtoupper(clean($profile['name'] ?? 'USER')) ?></h3>
                        <p class="text-muted small">UID: <?= clean($profile['membership_no'] ?? 'N/A') ?></p>
                        
                        <div class="badge bg-success text-white px-4 py-2 rounded-pill mb-4">
                            STATUS: <?= strtoupper(clean($profile['status'] ?? 'PENDING')) ?>
                        </div>

                        <div class="text-start">
                            <label class="small fw-bold text-muted">PRIMARY_EMAIL</label>
                            <input type="email" name="email" class="form-control rounded-pill mb-3" value="<?= clean($profile['email'] ?? '') ?>">
                            
                            <label class="small fw-bold text-muted">COMM_PHONE</label>
                            <input type="text" name="phone" class="form-control rounded-pill" value="<?= clean($profile['phone'] ?? '') ?>">
                            
                            <button type="submit" class="btn btn-crazy w-100 mt-4 py-2">SYNC_PROFILE</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card crazy-card shadow-lg p-4 mb-4">
                <h5 class="fw-bold text-navy mb-4"><i class="fas fa-bolt text-orange me-2"></i> BIOMETRIC_DATA</h5>
                <div class="row">
                    <?php 
                    $stats = [
                        ['GENDER', $profile['gender'] ?? 'N/A', 'venus-mars'],
                        ['BORN', ($profile['dob'] ?? null) ? date('M d, Y', strtotime($profile['dob'])) : 'N/A', 'calendar-alt'],
                        ['BLOOD_TYPE', $profile['blood_group'] ?? 'N/A', 'tint'],
                        ['HEIGHT', ($profile['height'] ?? '0').' CM', 'ruler-vertical'],
                        ['WEIGHT', ($profile['weight'] ?? '0').' KG', 'weight'],
                        ['ICE_CONTACT', $profile['emergency_contact'] ?? 'N/A', 'phone-alt']
                    ];
                    foreach($stats as $stat):
                    ?>
                    <div class="col-md-4 mb-3">
                        <div class="stat-box shadow-sm">
                            <label class="d-block text-muted small fw-bold"><?= $stat[0] ?></label>
                            <span class="fw-bold text-navy"><i class="fas fa-<?= $stat[2] ?> me-2"></i><?= $stat[1] ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="card crazy-card shadow-lg p-4">
                <h5 class="fw-bold text-navy mb-4"><i class="fas fa-shield-alt text-primary me-2"></i> ACCESS_ENCRYPTION</h5>
                <form method="POST">
                    <input type="hidden" name="action" value="update_pwd">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <input type="password" name="current_pwd" class="form-control rounded-pill" placeholder="Current Secret">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="password" name="new_pwd" class="form-control rounded-pill" placeholder="New Secret">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="password" name="confirm_pwd" class="form-control rounded-pill" placeholder="Verify Secret">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark rounded-pill px-5">OVERWRITE_SECURITY</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
