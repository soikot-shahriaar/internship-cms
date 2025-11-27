<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/Admin.php';
require_once '../includes/Internship.php';

// Check if user is logged in
requireLogin();

$admin = new Admin();
$internship = new Internship();

// Get dashboard statistics
$stats = $admin->getDashboardStats();
$recentActivity = $admin->getRecentActivity(5);
$recentInternships = $internship->getRecentInternships(5);

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Dashboard
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="<?php echo ADMIN_URL; ?>/internships/create.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            Add Internship
                        </a>
                    </div>
                </div>
            </div>

            <?php 
            $flashMessage = getFlashMessage();
            if ($flashMessage): 
            ?>
                <div class="alert alert-<?php echo $flashMessage['type']; ?> alert-dismissible fade show" role="alert">
                    <?php echo $flashMessage['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Internships
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo number_format($stats['total_internships']); ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-briefcase fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Active Internships
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo number_format($stats['active_internships']); ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Views
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo number_format($stats['total_views']); ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-eye fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Expiring Soon
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        <?php echo number_format($stats['expiring_soon']); ?>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Recent Internships -->
                <div class="col-lg-8 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-list me-2"></i>
                                Recent Internships
                            </h6>
                            <a href="internships/" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentInternships)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                                    <p class="text-muted">No internships found.</p>
                                    <a href="internships/create.php" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>
                                        Add First Internship
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Company</th>
                                                <th>Location</th>
                                                <th>Stipend</th>
                                                <th>Status</th>
                                                <th>Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentInternships as $internship): ?>
                                                <tr>
                                                    <td>
                                                        <a href="internships/view.php?id=<?php echo $internship['id']; ?>" 
                                                           class="text-decoration-none">
                                                            <?php echo htmlspecialchars($internship['title']); ?>
                                                        </a>
                                                        <?php if ($internship['featured']): ?>
                                                            <span class="badge bg-warning text-dark ms-1">Featured</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($internship['company_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($internship['location']); ?></td>
                                                    <td><?php echo formatCurrency($internship['stipend']); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $internship['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                                            <?php echo ucfirst($internship['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td><?php echo formatDate($internship['created_at']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-bolt me-2"></i>
                                Quick Actions
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="<?php echo ADMIN_URL; ?>/internships/create.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>
                                    Add New Internship
                                </a>
                                <a href="internships/" class="btn btn-outline-primary">
                                    <i class="fas fa-list me-2"></i>
                                    Manage Internships
                                </a>
                                <a href="categories/" class="btn btn-outline-secondary">
                                    <i class="fas fa-tags me-2"></i>
                                    Manage Categories
                                </a>
                                <a href="/internship-cms/public/" class="btn btn-outline-info" target="_blank">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    View Public Site
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card shadow mt-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-history me-2"></i>
                                Recent Activity
                            </h6>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recentActivity)): ?>
                                <p class="text-muted text-center">No recent activity.</p>
                            <?php else: ?>
                                <div class="timeline">
                                    <?php foreach ($recentActivity as $activity): ?>
                                        <div class="timeline-item mb-3">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($activity['title']); ?></h6>
                                                <p class="mb-1 text-muted small">
                                                    <?php echo htmlspecialchars($activity['company_name']); ?>
                                                </p>
                                                <small class="text-muted">
                                                    <?php echo formatDate($activity['created_at']); ?>
                                                    <?php if ($activity['created_by_name']): ?>
                                                        by <?php echo htmlspecialchars($activity['created_by_name']); ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.timeline {
    position: relative;
}
.timeline-item {
    position: relative;
    padding-left: 2rem;
}
.timeline-marker {
    position: absolute;
    left: 0;
    top: 0.25rem;
    width: 0.75rem;
    height: 0.75rem;
    border-radius: 50%;
}
.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 0.375rem;
    top: 1rem;
    width: 2px;
    height: calc(100% - 0.5rem);
    background-color: #e3e6f0;
}
</style>

<?php include 'includes/footer.php'; ?>

