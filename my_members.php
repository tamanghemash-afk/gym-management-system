<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('trainer');

$trainer_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT m.id, u.name, u.email, u.photo, p.name as plan_name, m.status 
                       FROM members m 
                       JOIN users u ON m.user_id = u.id 
                       LEFT JOIN membership_plans p ON m.plan_id = p.id 
                       WHERE m.trainer_id = ?");
$stmt->execute([$trainer_id]);
$members = $stmt->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="container-fluid py-4">
    <h2 class="fw-bold text-navy mb-4"><i class="fas fa-users me-2"></i>My Assigned Clients</h2>
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Client Name</th>
                        <th>Membership</th>
                        <th>Status</th>
                        <th class="text-center">Assign Plans</th>
                    </tr>
                </thead>
                <tbody>
<?php if (empty($members)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-3 opacity-50"></i>
                            <h5>No clients assigned yet</h5>
                            <p class="mb-0">Assign members from admin panel to manage their progress.</p>
                        </td>
                    </tr>

                    <?php else: ?>
                    <?php foreach($members as $m): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <?php 
                                $photo_path = $m['photo'] ? '../uploads/member_photos/' . $m['photo'] : 'assets/img/default.png';
                                ?>
                                <img src="<?= $photo_path ?>" class="rounded-circle me-2" style="width:35px; height:35px; object-fit:cover;" onerror="this.src='assets/img/default.png'">
                                <div><div class="fw-bold"><?= clean($m['name']) ?></div><small class="text-muted"><?= clean($m['email']) ?></small></div>
                            </div>
                        </td>
                        <td><?= clean($m['plan_name'] ?? 'No Plan') ?></td>
                        <td><span class="badge bg-<?= $m['status']=='active' ? 'success' : 'danger' ?>"><?= ucfirst($m['status']) ?></span></td>
                        <td class="text-center">
                            <a href="member_details.php?member_id=<?= $m['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View Details</a>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('.table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'asc']],
        columnDefs: [{ orderable: false, targets: 3 }]
    });
});
</script>

<?php include '../includes/footer.php'; ?>

