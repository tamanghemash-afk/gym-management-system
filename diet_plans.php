<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('member');

$user_id = $_SESSION['user_id'];

// Get the correct member_id
$stmt = $pdo->prepare("SELECT id FROM members WHERE user_id = ?");
$stmt->execute([$user_id]);
$member_id = $stmt->fetchColumn();

if (!$member_id) {
    include '../includes/header.php';
    include '../includes/sidebar.php';
    include '../includes/navbar.php';
    echo '<div class="alert alert-warning">Member record not found. Please contact admin.</div>';
    include '../includes/footer.php';
    exit;
}

// Fetch diet plans - single fetchAll (bug was calling this twice)
$stmt = $pdo->prepare("SELECT * FROM diet_plans WHERE member_id = ? ORDER BY id DESC");
$stmt->execute([$member_id]);
$diets = $stmt->fetchAll();

function usdToInr($usd) {
    return round($usd * 83.50);
}

function getDietImage($name) {
    $name = strtolower($name);
    if (strpos($name, 'bulk') !== false) return 'https://images.unsplash.com/photo-1532550907401-a500c9a57435?w=400&h=250&fit=crop';
    if (strpos($name, 'lean') !== false || strpos($name, 'cut') !== false) return 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=250&fit=crop';
    if (strpos($name, 'keto') !== false) return 'https://images.unsplash.com/photo-1552611052-33e04de081de?w=400&h=250&fit=crop';
    if (strpos($name, 'protein') !== false) return 'https://images.unsplash.com/photo-1432139555190-58524dae6a55?w=400&h=250&fit=crop';
    if (strpos($name, 'veg') !== false) return 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=400&h=250&fit=crop';
    return 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400&h=250&fit=crop';
}

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-utensils text-success me-2"></i>My Diet Schedule</h2>
    </div>
</div>

<?php if(empty($diets)): ?>
<div class="card border-0 shadow-sm fade-in">
    <div class="card-body text-center py-5">
        <i class="fas fa-utensils fa-3x text-muted mb-3 d-block"></i>
        <h5 class="text-muted">No diet plans assigned yet.</h5>
        <p class="text-muted small">Your trainer will assign a diet plan for you soon.</p>
    </div>
</div>
<?php else: ?>
<div class="card border-0 shadow-sm fade-in">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="dietTable">
                <thead class="bg-light">
                    <tr>
                        <th>#</th>
                        <th>Diet Plan</th>
                        <th>Status</th>
                        <th>Assigned Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($diets as $index => $d):
                        $individual_img = getDietImage($d['plan_name'] ?? $d['title'] ?? '');
                        $plan_name = $d['plan_name'] ?? $d['title'] ?? 'Diet Plan';
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?= $individual_img ?>" class="rounded me-3 shadow-sm" style="width:60px;height:60px;object-fit:cover" alt="Diet">
                                <div>
                                    <strong class="plan-title d-block text-navy"><?= htmlspecialchars($plan_name) ?></strong>
                                    <small class="text-muted">Nutritional Plan</small>
                                    <?php if(!empty($d['calories_target'])): ?>
                                    <br><small class="text-success fw-bold"><i class="fas fa-fire me-1"></i><?= $d['calories_target'] ?> kcal/day</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-success text-white px-3 py-2">Active</span></td>
                        <td><i class="far fa-calendar-alt me-1 text-muted"></i><?= date('M d, Y', strtotime($d['created_at'])) ?></td>
                        <td>
                            <!-- Store data for modal -->
                            <div class="full-desc d-none"><?= htmlspecialchars($d['description'] ?? '') ?></div>
                            <div class="meals-json d-none"><?= htmlspecialchars($d['meals'] ?? '{}') ?></div>
                            <div class="modal-img d-none"><?= $individual_img ?></div>
                            <button class="btn btn-sm btn-success text-white px-3 shadow-sm" onclick="viewDiet(this)">
                                <i class="fas fa-eye me-1"></i> View Menu
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Diet Detail Modal -->
<div class="modal fade" id="dietModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 overflow-hidden shadow-lg">
            <div class="position-relative">
                <img id="modalImg" src="" class="w-100" style="height:200px;object-fit:cover" alt="">
                <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background:linear-gradient(transparent,rgba(0,0,0,0.75))">
                    <h4 id="modalPlanName" class="mb-0 fw-bold text-white"></h4>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-2" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="modalDescription"></div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-success rounded-pill px-4" data-bs-dismiss="modal">Close Menu</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewDiet(btn) {
    var $row = $(btn).closest('tr');
    var title = $row.find('.plan-title').text().trim();
    var rawDesc = $row.find('.full-desc').text().trim();
    var mealsJson = $row.find('.meals-json').text().trim();
    var photoUrl = $row.find('.modal-img').text().trim();

    $('#modalPlanName').text(title);
    $('#modalImg').attr('src', photoUrl);

    var html = '';

    // Try JSON meals first (trainer-assigned plans)
    try {
        var meals = JSON.parse(mealsJson);
        if (meals && Object.keys(meals).length > 0) {
            html += '<table class="table table-bordered mb-0 text-center" style="font-size:.85rem">';
            html += '<thead class="bg-success text-white"><tr><th style="width:40%">Meal Time</th><th>Food Items</th></tr></thead><tbody>';
            var icons = {breakfast:'sun',lunch:'hamburger',dinner:'moon',snacks:'carrot'};
            for (var key in meals) {
                if (meals[key]) {
                    var icon = icons[key] || 'utensils';
                    html += '<tr><td class="bg-light text-muted p-3 text-start ps-4"><i class="fas fa-'+icon+' me-2"></i>'+key.charAt(0).toUpperCase()+key.slice(1)+'</td>';
                    html += '<td class="p-3">'+meals[key]+'</td></tr>';
                }
            }
            html += '</tbody></table>';
        }
    } catch(e) {}

    // Fallback to plain text description
    if (!html && rawDesc) {
        html += '<table class="table table-bordered mb-0 text-center" style="font-size:.85rem">';
        html += '<thead class="bg-success text-white"><tr><th style="width:40%">Meal Time</th><th>Food Items</th></tr></thead><tbody>';
        var lines = rawDesc.split('\n');
        var hasRows = false;
        lines.forEach(function(line){
            if(line.includes(':')){
                var parts = line.split(':');
                html += '<tr><td class="bg-light text-muted p-3 text-start ps-4">'+parts[0].trim()+'</td><td class="p-3">'+parts[1].trim()+'</td></tr>';
                hasRows = true;
            }
        });
        html += '</tbody></table>';
        if(!hasRows) html = '<div class="p-4 text-center text-muted">No detailed meal info available.</div>';
    }

    if(!html) html = '<div class="p-4 text-center text-muted">No meal details available.</div>';

    $('#modalDescription').html(html);
    new bootstrap.Modal(document.getElementById('dietModal')).show();
}

$(document).ready(function() {
    if($.fn.DataTable && !$.fn.DataTable.isDataTable('#dietTable')) {
        $('#dietTable').DataTable({ responsive: true, order: [[0,'asc']] });
    }
});
</script>

<?php include '../includes/footer.php'; ?>
