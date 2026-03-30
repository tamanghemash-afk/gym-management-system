<?php
// admin/equipment.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('admin');

$success = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO equipment (name, quantity, `condition`, purchase_date, notes) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([
        clean($_POST['name']),
        (int)$_POST['quantity'],
        $_POST['condition'],
        $_POST['purchase_date'] ?: null,
        clean($_POST['notes'] ?? '')
    ])) {
        $success = "Equipment added!";
    } else {
        $error = "Failed to add equipment.";
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM equipment WHERE id = ?")->execute([(int)$_GET['delete']]);
    $success = "Equipment removed.";
}

$equipment = $pdo->query("SELECT * FROM equipment ORDER BY id DESC")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-bicycle text-orange me-2"></i>Equipment Inventory</h2>
    </div>
    <div class="col-md-6 text-md-end">
        <button class="btn btn-orange rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addEquipModal">
            <i class="fas fa-plus me-2"></i>Add Equipment
        </button>
    </div>
</div>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3">Equipment Name</th>
                        <th>Qty</th>
                        <th>Condition</th>
                        <th>Purchase Date</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($equipment as $e): ?>
                    <tr>
                        <td class="ps-3 fw-bold"><?= clean($e['name']) ?></td>
                        <td><?= $e['quantity'] ?></td>
                        <td>
                            <?php
                            $cond_badges = ['new'=>'success','good'=>'primary','fair'=>'warning','poor'=>'danger','maintenance'=>'secondary'];
                            $badge = $cond_badges[$e['condition']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?= $badge ?> text-capitalize"><?= $e['condition'] ?></span>
                        </td>
                        <td><?= $e['purchase_date'] ? date('M d, Y', strtotime($e['purchase_date'])) : '—' ?></td>
                        <td><small class="text-muted"><?= clean($e['notes'] ?? '') ?></small></td>
                        <td>
                            <a href="equipment.php?delete=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Remove this equipment?')">
                                <i class="fas fa-trash me-1"></i>Remove
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($equipment)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No equipment recorded yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Equipment Modal -->
<div class="modal fade" id="addEquipModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold text-navy">Add Equipment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Equipment Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Treadmill">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Quantity *</label>
                            <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium">Condition *</label>
                            <select name="condition" class="form-select" required>
                                <option value="new">New</option>
                                <option value="good" selected>Good</option>
                                <option value="fair">Fair</option>
                                <option value="poor">Poor</option>
                                <option value="maintenance">Under Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Purchase Date</label>
                        <input type="date" name="purchase_date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-orange rounded-pill px-5 fw-bold">Add Equipment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>