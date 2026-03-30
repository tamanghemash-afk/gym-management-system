<?php
// admin/settings.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('admin');

$success = ''; $error = '';

// Fetch current settings
$settings = $pdo->query("SELECT * FROM gym_settings LIMIT 1")->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE gym_settings SET gym_name=?, address=?, phone=?, email=?, currency=?, opening_time=?, closing_time=? WHERE id=?");
    if ($stmt->execute([
        clean($_POST['gym_name']),
        clean($_POST['address'] ?? ''),
        clean($_POST['phone'] ?? ''),
        clean($_POST['email'] ?? ''),
        clean($_POST['currency'] ?? 'INR'),
        $_POST['opening_time'] ?? null,
        $_POST['closing_time'] ?? null,
        $settings['id']
    ])) {
        $success = "Settings saved successfully!";
        $settings = $pdo->query("SELECT * FROM gym_settings LIMIT 1")->fetch();
    } else {
        $error = "Failed to save settings.";
    }
}

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-12">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-cog text-orange me-2"></i>Gym Settings</h2>
        <p class="text-muted">Configure your gym's basic information.</p>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-5">
        <form method="POST">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Gym Name *</label>
                    <input type="text" name="gym_name" class="form-control" value="<?= clean($settings['gym_name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Contact Email</label>
                    <input type="email" name="email" class="form-control" value="<?= clean($settings['email'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= clean($settings['phone'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Currency</label>
                    <select name="currency" class="form-select">
                        <option value="INR" <?= ($settings['currency']??'')=='INR'?'selected':'' ?>>INR (₹)</option>
                        <option value="USD" <?= ($settings['currency']??'')=='USD'?'selected':'' ?>>USD ($)</option>
                        <option value="EUR" <?= ($settings['currency']??'')=='EUR'?'selected':'' ?>>EUR (€)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Opening Time</label>
                    <input type="time" name="opening_time" class="form-control" value="<?= $settings['opening_time'] ?? '06:00' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Closing Time</label>
                    <input type="time" name="closing_time" class="form-control" value="<?= $settings['closing_time'] ?? '22:00' ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Address</label>
                    <textarea name="address" class="form-control" rows="3"><?= clean($settings['address'] ?? '') ?></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-orange rounded-pill px-5 fw-bold py-2">
                        <i class="fas fa-save me-2"></i>Save Settings
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>