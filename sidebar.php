<?php
// includes/sidebar.php
if (!isLoggedIn()) return;
$role = $_SESSION['role'];
$avatar = (!empty($_SESSION['photo']) && $_SESSION['role'] == 'member') ? '../' . $_SESSION['photo'] : 'https://ui-avatars.com/api/?name='.urlencode($_SESSION['name']).'&background=ff6b35&color=fff';
?>
<nav id="sidebar" class="bg-navy text-white sidebar-nav custom-scrollbar overflow-y-auto" style="width: 260px; height: 100vh; position: fixed; left: 0; top: 0; z-index: 1000; transition: all 0.3s ease;">
    <div class="sidebar-header p-4 text-center border-bottom border-secondary">
        <h3 class="mb-0 text-orange fw-bold"><i class="fas fa-dumbbell me-2"></i>FitLife</h3>
    </div>
    
    <div class="user-info p-3 text-center border-bottom border-secondary">
        <img src="<?= $avatar ?>" class="rounded-circle mb-2 border border-2 border-orange" width="65" height="65" alt="User">
        <h6 class="mb-0 text-white fw-bold"><?= clean($_SESSION['name']) ?></h6>
        <span class="badge bg-orange text-uppercase mt-1"><small><?= $role ?></small></span>
    </div>

    <ul class="list-unstyled components p-3">
        <!-- Admin Menu -->
        <?php if ($role === 'admin'): ?>
            <li class="mb-2">
                <a href="<?= get_url('admin/dashboard.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-chart-line fa-fw me-2"></i> Dashboard</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/members.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-users fa-fw me-2"></i> Members</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/attendance.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-calendar-check fa-fw me-2"></i> Attendance</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/payments.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-money-bill-wave fa-fw me-2"></i> Payments</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/plans.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-tags fa-fw me-2"></i> Membership Plans</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/staff.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-user-tie fa-fw me-2"></i> Staff/Trainers</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/equipment.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-bicycle fa-fw me-2"></i> Equipment</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/reports.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-file-alt fa-fw me-2"></i> Reports</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('admin/settings.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-cog fa-fw me-2"></i> Settings</a>
            </li>
        <?php endif; ?>

        <!-- Trainer Menu -->
        <?php if ($role === 'trainer'): ?>
            <li class="mb-2">
                <a href="<?= get_url('trainer/dashboard.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-home fa-fw me-2"></i> Dashboard</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('trainer/my_members.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-users fa-fw me-2"></i> My Members</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('trainer/workout_plans.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-clipboard-list fa-fw me-2"></i> Workout Plans</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('trainer/diet_plans.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-utensils fa-fw me-2"></i> Diet Plans</a>
            </li>
        <?php endif; ?>

        <!-- Member Menu -->
        <?php if ($role === 'member'): ?>
            <li class="mb-2">
                <a href="<?= get_url('member/dashboard.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-home fa-fw me-2"></i> Dashboard</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('member/profile.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-user fa-fw me-2"></i> My Profile</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('member/attendance.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-clock fa-fw me-2"></i> My Attendance</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('member/payments.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-receipt fa-fw me-2"></i> My Payments</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('member/workout_plans.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-dumbbell fa-fw me-2"></i> My Workout Plans</a>
            </li>
            <li class="mb-2">
                <a href="<?= get_url('member/diet_plans.php') ?>" class="d-block p-2 text-white text-decoration-none rounded hover-orange"><i class="fas fa-utensils fa-fw me-2"></i> My Diet Plans</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
