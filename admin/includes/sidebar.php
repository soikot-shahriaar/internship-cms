<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                   href="<?php echo ADMIN_URL; ?>/dashboard.php">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/internships/') !== false ? 'active' : ''; ?>" 
                   href="<?php echo ADMIN_URL; ?>/internships/">
                    <i class="fas fa-briefcase me-2"></i>
                    Internships
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/categories/') !== false ? 'active' : ''; ?>" 
                   href="<?php echo ADMIN_URL; ?>/categories/">
                    <i class="fas fa-tags me-2"></i>
                    Categories
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Reports</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo ADMIN_URL; ?>/reports.php">
                    <i class="fas fa-chart-bar me-2"></i>
                    Analytics
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
            <span>Settings</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" 
                   href="<?php echo ADMIN_URL; ?>/profile.php">
                    <i class="fas fa-user-edit me-2"></i>
                    Profile
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="<?php echo SITE_URL; ?>/public/" target="_blank">
                    <i class="fas fa-external-link-alt me-2"></i>
                    View Site
                </a>
            </li>
        </ul>

        <div class="px-3 mt-4">
            <hr class="border-secondary">
            <div class="text-center">
                <small class="text-muted">
                    <i class="fas fa-user me-1"></i>
                    <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </small>
            </div>
        </div>
    </div>
</nav>

