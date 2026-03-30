<?php
// member/payments.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('member');

// Get member ID
$stmt = $pdo->prepare("SELECT id FROM members WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$member_id = $stmt->fetchColumn();

// Fetch payment history
$stmt = $pdo->prepare("SELECT p.*, pl.name as plan_name FROM payments p LEFT JOIN membership_plans pl ON p.plan_id = pl.id WHERE p.member_id = ? ORDER BY p.id DESC");
$stmt->execute([$member_id]);
$payments = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6 d-flex align-items-center">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-file-invoice-dollar text-orange me-2"></i> Payment History</h2>
    </div>
</div>

<div class="card border-0 shadow-sm fade-in mb-5">
    <div class="card-body p-4 p-md-5">
        <div class="table-responsive">
            <table class="table table-hover datatable w-100 align-middle">
                <thead class="bg-light text-muted">
                    <tr>
                        <th class="ps-3">Transaction ID</th>
                        <th>Date Confirmed</th>
                        <th>Plan Billed</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($payments)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No payment records found.</td></tr>
                    <?php else: ?>
                        <?php foreach($payments as $p): ?>
                        <tr>
                            <td class="ps-3">
                                <span class="badge border bg-light text-muted font-monospace px-2 py-1"><?= clean($p['transaction_id'] ?: 'TXN-'.str_pad($p['id'], 6, '0', STR_PAD_LEFT)) ?></span>
                            </td>
                            <td><div class="fw-bold text-dark"><i class="far fa-calendar-check text-muted me-2"></i><?= date('M d, Y', strtotime($p['payment_date'])) ?></div></td>
                            <td><span class="badge border bg-light text-navy px-3 py-2 fw-medium shadow-sm"><?= clean($p['plan_name'] ?: 'Custom/Misc') ?></span></td>
                            <td class="fw-bold text-success fs-5">₹<?= number_format($p['amount'], 0) ?></td>
                            <td><span class="text-uppercase small fw-bold text-muted"><i class="fas fa-credit-card me-2"></i><?= clean($p['payment_method']) ?></span></td>
                            <td>
                                <?php if($p['status'] == 'paid'): ?>
                                    <span class="badge badge-soft-success rounded-pill px-3 py-2 shadow-sm fw-bold">PAID</span>
                                <?php else: ?>
                                    <span class="badge badge-soft-danger rounded-pill px-3 py-2 shadow-sm font-weight-bold"><?= ucfirst($p['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm hover-bg-primary" onclick="window.print()" data-bs-toggle="tooltip" title="Print/Save Receipt"><i class="fas fa-print me-1"></i> Print</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.hover-bg-primary:hover { background-color: #0d6efd !important; color: white !important; }
@media print {
    body * { visibility: hidden; }
    .card, .card * { visibility: visible; }
    .card { position: absolute; left: 0; top: 0; width: 100%; box-shadow: none !important; border: 1px solid #ddd; padding: 20px;}
}
</style>

<?php include '../includes/footer.php'; ?>
