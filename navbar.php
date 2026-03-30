<?php
// includes/navbar.php
$avatar = (!empty($_SESSION['photo']) && $_SESSION['role'] == 'member') ? '../' . $_SESSION['photo'] : 'https://ui-avatars.com/api/?name='.urlencode($_SESSION['name'] ?? 'User').'&background=ff6b35&color=fff';
?>
<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4" style="margin-left: 260px; transition: all 0.3s ease;" id="top-navbar">
    <div class="container-fluid px-4">
        <!-- Sidebar Toggle -->
        <button type="button" id="sidebarCollapse" class="btn btn-light shadow-sm border">
            <i class="fas fa-bars text-muted"></i>
        </button>
        
        <!-- Search bar (Optional) -->
        <form class="d-none d-md-flex ms-4 w-25">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 border"><i class="fas fa-search text-muted"></i></span>
                <input class="form-control border-start-0 bg-light border" type="search" placeholder="Search..." aria-label="Search">
            </div>
        </form>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="nav navbar-nav ms-auto align-items-center">
<?php
                // Fetch unread notifications
                if (isset($_SESSION['user_id'])) {
                    $notif_stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
                    $notif_stmt->execute([$_SESSION['user_id']]);
                    $unread_count = $notif_stmt->fetchColumn();
                } else {
                    $unread_count = 0;
                }
                ?>
                <li class="nav-item me-4 dropdown">
                    <a class="nav-link text-muted position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                        <i class="fas fa-bell fs-5"></i>
                        <?php if($unread_count > 0): ?>
                        <span class="position-absolute top-10 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; padding: 0.25em 0.5em;">
                            <?= $unread_count ?>
                            <span class="visually-hidden">unread messages</span>
                        </span>
                        <?php endif; ?>
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 rounded-3" style="min-width: 250px;">
                        <li><h6 class="dropdown-header fw-bold">Notifications</h6></li>
                        <?php if($unread_count > 0): ?>
                            <li><a class="dropdown-item py-2 text-center text-primary" href="#">View all notifications</a></li>
                        <?php else: ?>
                            <li><span class="dropdown-item py-2 text-muted text-center">No new notifications</span></li>
                        <?php endif; ?>
                    </ul>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="<?= $avatar ?>" alt="User" class="rounded-circle me-2 border" width="36" height="36">
                        <span class="d-none d-md-inline text-dark fw-medium"><?= clean($_SESSION['name'] ?? 'User') ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3 rounded-3" aria-labelledby="navbarDropdown">
                        <li>
                            <div class="px-3 py-2 border-bottom mb-1">
                                <h6 class="mb-0 fw-bold"><?= clean($_SESSION['name'] ?? 'User') ?></h6>
                                <small class="text-muted text-capitalize"><?= $_SESSION['role'] ?? 'Member' ?></small>
                            </div>
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= get_url($_SESSION['role'].'/profile.php') ?>"><i class="fas fa-user fa-fw me-2 text-muted"></i> Profile</a></li>
                        <li><a class="dropdown-item py-2" href="<?= get_url($_SESSION['role'].'/settings.php') ?>"><i class="fas fa-cog fa-fw me-2 text-muted"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-danger fw-medium" href="<?= get_url('logout.php') ?>"><i class="fas fa-sign-out-alt fa-fw me-2"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Content Wrapper adjustment for fixed sidebar -->
<div id="content-wrapper" class="px-4 pb-5" style="margin-left: 260px; transition: all 0.3s ease; min-height: calc(100vh - 80px);">
