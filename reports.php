<?php
// admin/reports.php
require_once '../config/config.php';
require_once '../config/db.php';
require_once '../includes/auth.php';

requireLogin();
requireRole('admin');

// Revenue by month (last 12 months)
$monthly_revenue = [];
for ($i = 11; $i >= 0; $i--) {
    $start = date('Y-m-01', strtotime("-$i months"));
    $end   = date('Y-m-t', strtotime("-$i months"));
    $stmt  = $pdo->prepare("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_date BETWEEN ? AND ? AND status='paid'");
    $stmt->execute([$start, $end]);
    $monthly_revenue[date('M Y', strtotime("-$i months"))] = (float)$stmt->fetchColumn();
}

// New members per month (last 6 months)
$monthly_members = [];
for ($i = 5; $i >= 0; $i--) {
    $start = date('Y-m-01', strtotime("-$i months"));
    $end   = date('Y-m-t', strtotime("-$i months"));
    $stmt  = $pdo->prepare("SELECT COUNT(*) FROM members WHERE join_date BETWEEN ? AND ?");
    $stmt->execute([$start, $end]);
    $monthly_members[date('M Y', strtotime("-$i months"))] = (int)$stmt->fetchColumn();
}

// Members by plan
$plan_distribution = $pdo->query("SELECT p.name, COUNT(m.id) as total FROM membership_plans p LEFT JOIN members m ON p.id = m.plan_id GROUP BY p.id")->fetchAll();

// Summary stats
$total_revenue = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status='paid'")->fetchColumn();
$total_members = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
$active_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status='active'")->fetchColumn();
$expired_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status='expired'")->fetchColumn();

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<div class="row mb-4 fade-in">
    <div class="col-12">
        <h2 class="fw-bold text-navy mb-0"><i class="fas fa-file-alt text-orange me-2"></i>Reports & Analytics</h2>
        <p class="text-muted">An overview of gym performance over time.</p>
    </div>
</div>

<!-- Summary Boxes -->
<div class="row mb-4 fade-in">
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold">₹<?= number_format($total_revenue) ?></h4>
                <p class="mb-0 small fw-bold text-white-50">Total Revenue (All Time)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold"><?= $active_members ?></h4>
                <p class="mb-0 small fw-bold text-white-50">Active Members</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold"><?= $expired_members ?></h4>
                <p class="mb-0 small fw-bold opacity-75">Expired Members</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm bg-orange text-white">
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold"><?= $total_members ?></h4>
                <p class="mb-0 small fw-bold text-white-50">Total Members Ever</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold text-navy mb-0">Monthly Revenue — Last 12 Months</h6>
            </div>
            <div class="card-body"><canvas id="revenueChart" height="100"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold text-navy mb-0">Members by Plan</h6>
            </div>
            <div class="card-body"><canvas id="planChart"></canvas></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold text-navy mb-0">New Members Per Month — Last 6 Months</h6>
    </div>
    <div class="card-body"><canvas id="membersChart" height="80"></canvas></div>
</div>

<script>
// Revenue Line Chart
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode(array_keys($monthly_revenue)) ?>,
        datasets: [{ label: 'Revenue (₹)', data: <?= json_encode(array_values($monthly_revenue)) ?>, borderColor: '#ff6b35', backgroundColor: 'rgba(255,107,53,0.1)', tension: 0.4, fill: true }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Plan Distribution Doughnut
new Chart(document.getElementById('planChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($plan_distribution, 'name')) ?>,
        datasets: [{ data: <?= json_encode(array_column($plan_distribution, 'total')) ?>, backgroundColor: ['#ff6b35','#1a1a2e','#e94560','#0d6efd','#198754'] }]
    },
    options: { responsive: true }
});

// New Members Bar Chart
new Chart(document.getElementById('membersChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys($monthly_members)) ?>,
        datasets: [{ label: 'New Members', data: <?= json_encode(array_values($monthly_members)) ?>, backgroundColor: 'rgba(26,26,46,0.7)', borderRadius: 6 }]
    },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>

<?php include '../includes/footer.php'; ?>