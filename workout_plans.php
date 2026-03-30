<?php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('member');

$user_id = $_SESSION['user_id'];

// Get the actual member_id
$stmt_member = $pdo->prepare("SELECT id FROM members WHERE user_id = ?");
$stmt_member->execute([$user_id]);
$member = $stmt_member->fetch();
$member_id = $member ? $member['id'] : 0;

if (!$member_id) {
    include '../includes/header.php';
    include '../includes/sidebar.php';
    include '../includes/navbar.php';
    echo '<div class="alert alert-warning">Member record not found. Please contact admin.</div>';
    include '../includes/footer.php';
    exit;
}

// Fetch workouts
$stmt = $pdo->prepare("SELECT * FROM workout_plans WHERE member_id = ? ORDER BY id DESC");
$stmt->execute([$member_id]);
$workouts = $stmt->fetchAll();

// Fetch today's completed logs
$stmt = $pdo->prepare("SELECT workout_id FROM workout_logs WHERE user_id = ? AND completed_at = CURDATE()");
$stmt->execute([$user_id]);
$completed_today = $stmt->fetchAll(PDO::FETCH_COLUMN);

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-md-6">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-calendar-alt text-orange me-2"></i>My Weekly Schedule</h2>
    </div>
</div>

<?php if(empty($workouts)): ?>
<div class="card border-0 shadow-sm fade-in">
    <div class="card-body text-center py-5">
        <i class="fas fa-dumbbell fa-3x text-muted mb-3 d-block"></i>
        <h5 class="text-muted">No workout plans assigned yet.</h5>
        <p class="text-muted small">Your trainer will assign a workout schedule for you soon.</p>
    </div>
</div>
<?php else: ?>
<div class="card border-0 shadow-sm fade-in mb-5">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="workoutTable">
                <thead class="bg-light text-muted">
                    <tr>
                        <th>#</th>
                        <th>Workout Plan</th>
                        <th>Today's Focus</th>
                        <th>Assigned Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($workouts as $index => $w):
                        $plan_name = $w['plan_name'] ?? $w['title'] ?? 'General Plan';
                        $is_done = in_array($w['id'], $completed_today);

                        $photo_url = "https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=500&q=80";
                        $plan_type = strtolower($plan_name);
                        if (strpos($plan_type, 'chest') !== false) $photo_url = "https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=500&q=80";
                        elseif (strpos($plan_type, 'leg') !== false) $photo_url = "https://images.unsplash.com/photo-1434608519344-49d77a699e1d?w=500&q=80";
                        elseif (strpos($plan_type, 'back') !== false) $photo_url = "https://images.unsplash.com/photo-1603287611837-333e06cf7a11?w=500&q=80";
                        elseif (strpos($plan_type, 'arm') !== false || strpos($plan_type, 'bicep') !== false) $photo_url = "https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?w=500&q=80";
                    ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?= $photo_url ?>" class="rounded shadow-sm me-3" style="width:50px;height:50px;object-fit:cover">
                                <div>
                                    <strong class="plan-title text-navy"><?= htmlspecialchars($plan_name) ?></strong>
                                    <br><small class="text-muted">
                                        <?php if(!empty($w['duration_weeks'])): ?>
                                            <?= $w['duration_weeks'] ?> Week Program
                                        <?php else: ?>
                                            Weekly Routine
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width:150px">
                                <?= htmlspecialchars(substr($w['description'] ?? '', 0, 50)) ?>...
                            </div>
                            <div class="full-schedule-data d-none"><?= htmlspecialchars($w['description'] ?? '') ?></div>
                            <div class="exercises-json d-none"><?= htmlspecialchars($w['exercises'] ?? '{}') ?></div>
                            <div class="plan-img-url d-none"><?= $photo_url ?></div>
                        </td>
                        <td><?= date('M d, Y', strtotime($w['created_at'])) ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-primary px-3 shadow-sm mb-1" onclick="viewSchedule(this)">
                                <i class="fas fa-eye me-1"></i> View
                            </button>
                            <?php if($is_done): ?>
                                <button class="btn btn-sm btn-secondary px-3 shadow-sm mb-1" disabled>
                                    <i class="fas fa-check-double me-1"></i> Finished
                                </button>
                            <?php else: ?>
                                <button class="btn btn-sm btn-success px-3 shadow-sm mb-1" onclick="doComplete(<?= $w['id'] ?>, this)">
                                    <i class="fas fa-check me-1"></i> Mark Done
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- View Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 p-0 position-relative">
                <img id="modalImg" src="" class="w-100 rounded-top" style="height:180px;object-fit:cover;filter:brightness(0.6)">
                <div class="position-absolute bottom-0 start-0 p-4 w-100 text-white">
                    <h4 id="modalTitle" class="fw-bold mb-0"></h4>
                </div>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-bordered mb-0 text-center fw-bold text-uppercase">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th style="width:40%">Day</th>
                            <th>Exercises</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleTableBody"></tbody>
                </table>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-dark rounded-pill w-100" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function doComplete(id, btn) {
    if(!confirm("Mark this workout as completed for today?")) return;
    $.post('log_workout.php', {workout_id: id}, function(res) {
        if(res.success) {
            $(btn).html('<i class="fas fa-check-double me-1"></i> Finished').removeClass('btn-success').addClass('btn-secondary').prop('disabled', true);
        } else {
            alert("Error logging workout. Please try again.");
        }
    }, 'json').fail(function(){ alert("Request failed."); });
}

function viewSchedule(btn) {
    var row = $(btn).closest('tr');
    var title = row.find('.plan-title').text().trim();
    var rawText = row.find('.full-schedule-data').text().trim();
    var jsonText = row.find('.exercises-json').text().trim();
    var img = row.find('.plan-img-url').text().trim();

    $('#modalTitle').text(title);
    $('#modalImg').attr('src', img);
    $('#scheduleTableBody').empty();

    var added = false;

    // Try JSON exercises first
    try {
        var ex = JSON.parse(jsonText);
        if (ex && Object.keys(ex).length > 0) {
            for (var key in ex) {
                if (ex[key]) {
                    $('#scheduleTableBody').append(
                        '<tr><td class="bg-light text-muted p-3">'+key.replace('day','Day ')+'</td><td class="p-3 text-navy">'+ex[key]+'</td></tr>'
                    );
                    added = true;
                }
            }
        }
    } catch(e) {}

    // Fallback to plain text description
    if (!added && rawText) {
        rawText.split('\n').forEach(function(line){
            if(line.includes(':')){
                var parts = line.split(':');
                $('#scheduleTableBody').append(
                    '<tr><td class="bg-light text-muted p-3">'+parts[0].trim()+'</td><td class="p-3 text-navy">'+parts[1].trim()+'</td></tr>'
                );
                added = true;
            }
        });
    }

    if(!added) {
        $('#scheduleTableBody').append('<tr><td colspan="2" class="text-center text-muted p-4">No schedule details available.</td></tr>');
    }

    new bootstrap.Modal(document.getElementById('scheduleModal')).show();
}

$(document).ready(function() {
    if($.fn.DataTable && !$.fn.DataTable.isDataTable('#workoutTable')) {
        $('#workoutTable').DataTable({ responsive: true, order: [[0,'asc']] });
    }
});
</script>

<?php include '../includes/footer.php'; ?>
