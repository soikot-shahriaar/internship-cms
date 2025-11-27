<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/Internship.php';

// Check if user is logged in
requireLogin();

$internshipModel = new Internship();

// Get internship ID
$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    setFlashMessage('error', 'Invalid internship ID.');
    redirect('index.php');
}

// Get internship details
$internship = $internshipModel->getInternshipById($id);

if (!$internship) {
    setFlashMessage('error', 'Internship not found.');
    redirect('index.php');
}

$pageTitle = 'View Internship - ' . $internship['title'];
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-eye me-2"></i>
                    View Internship
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="edit.php?id=<?php echo $internship['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit me-1"></i>
                            Edit
                        </a>
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to List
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

            <div class="row">
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <?php echo htmlspecialchars($internship['title']); ?>
                            </h5>
                            <div>
                                <?php if ($internship['featured']): ?>
                                    <span class="badge bg-warning text-dark me-2">
                                        <i class="fas fa-star me-1"></i>
                                        Featured
                                    </span>
                                <?php endif; ?>
                                <span class="badge bg-<?php 
                                    echo $internship['status'] == 'active' ? 'success' : 
                                        ($internship['status'] == 'inactive' ? 'secondary' : 'danger'); 
                                ?>">
                                    <?php echo ucfirst($internship['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Company</h6>
                                    <p class="mb-0">
                                        <?php echo htmlspecialchars($internship['company_name']); ?>
                                        <?php if ($internship['company_website']): ?>
                                            <a href="<?php echo htmlspecialchars($internship['company_website']); ?>" 
                                               target="_blank" class="ms-2">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Category</h6>
                                    <p class="mb-0">
                                        <?php if ($internship['category_name']): ?>
                                            <span class="badge bg-secondary">
                                                <?php echo htmlspecialchars($internship['category_name']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">Not categorized</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Location</h6>
                                    <p class="mb-0">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo htmlspecialchars($internship['location']); ?>
                                        <span class="badge bg-light text-dark ms-2">
                                            <?php echo ucfirst($internship['location_type']); ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Duration</h6>
                                    <p class="mb-0">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo htmlspecialchars($internship['duration']); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Stipend</h6>
                                    <p class="mb-0">
                                        <i class="fas fa-money-bill-wave me-1"></i>
                                        <?php echo formatCurrency($internship['stipend']); ?>
                                        <?php if ($internship['stipend'] > 0): ?>
                                            <small class="text-muted">/ <?php echo $internship['stipend_type']; ?></small>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Positions Available</h6>
                                    <p class="mb-0">
                                        <i class="fas fa-users me-1"></i>
                                        <?php echo number_format($internship['positions_available']); ?>
                                    </p>
                                </div>
                            </div>

                            <?php if ($internship['start_date'] || $internship['application_deadline']): ?>
                                <div class="row mb-3">
                                    <?php if ($internship['start_date']): ?>
                                        <div class="col-md-6">
                                            <h6 class="text-muted mb-1">Start Date</h6>
                                            <p class="mb-0">
                                                <i class="fas fa-calendar-alt me-1"></i>
                                                <?php echo formatDate($internship['start_date']); ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($internship['application_deadline']): ?>
                                        <div class="col-md-6">
                                            <h6 class="text-muted mb-1">Application Deadline</h6>
                                            <p class="mb-0">
                                                <i class="fas fa-calendar-times me-1"></i>
                                                <?php echo formatDate($internship['application_deadline']); ?>
                                                <?php 
                                                $deadline = strtotime($internship['application_deadline']);
                                                $today = time();
                                                $daysLeft = ceil(($deadline - $today) / (60 * 60 * 24));
                                                
                                                if ($daysLeft < 0): ?>
                                                    <span class="badge bg-danger ms-2">Expired</span>
                                                <?php elseif ($daysLeft <= 7): ?>
                                                    <span class="badge bg-warning text-dark ms-2"><?php echo $daysLeft; ?> days left</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Job Description -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-file-alt me-2"></i>
                                Job Description
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($internship['description'])); ?></p>
                        </div>
                    </div>

                    <!-- Requirements -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-list-check me-2"></i>
                                Requirements
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($internship['requirements'])); ?></p>
                        </div>
                    </div>

                    <?php if ($internship['responsibilities']): ?>
                        <!-- Responsibilities -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-tasks me-2"></i>
                                    Responsibilities
                                </h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0"><?php echo nl2br(htmlspecialchars($internship['responsibilities'])); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($internship['skills_required']): ?>
                        <!-- Skills Required -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-cogs me-2"></i>
                                    Skills Required
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php 
                                $skills = array_map('trim', explode(',', $internship['skills_required']));
                                foreach ($skills as $skill): 
                                    if (!empty($skill)):
                                ?>
                                    <span class="badge bg-primary me-1 mb-1"><?php echo htmlspecialchars($skill); ?></span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Application Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-paper-plane me-2"></i>
                                How to Apply
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if ($internship['application_email']): ?>
                                <div class="mb-2">
                                    <strong>Email:</strong>
                                    <a href="mailto:<?php echo htmlspecialchars($internship['application_email']); ?>">
                                        <?php echo htmlspecialchars($internship['application_email']); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($internship['application_url']): ?>
                                <div class="mb-2">
                                    <strong>Application URL:</strong>
                                    <a href="<?php echo htmlspecialchars($internship['application_url']); ?>" target="_blank">
                                        <?php echo htmlspecialchars($internship['application_url']); ?>
                                        <i class="fas fa-external-link-alt ms-1"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Statistics -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Statistics
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h4 class="text-primary mb-1"><?php echo number_format($internship['views']); ?></h4>
                                        <small class="text-muted">Views</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-success mb-1"><?php echo number_format($internship['positions_available']); ?></h4>
                                    <small class="text-muted">Positions</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Meta Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info me-2"></i>
                                Meta Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Created</h6>
                                <p class="mb-0">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo formatDate($internship['created_at']); ?>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Last Updated</h6>
                                <p class="mb-0">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo formatDate($internship['updated_at']); ?>
                                </p>
                            </div>
                            
                            <div class="mb-0">
                                <h6 class="text-muted mb-1">ID</h6>
                                <p class="mb-0">
                                    <code>#<?php echo $internship['id']; ?></code>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-tools me-2"></i>
                                Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="edit.php?id=<?php echo $internship['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-edit me-2"></i>
                                    Edit Internship
                                </a>
                                
                                <a href="/internship-cms/public/internship.php?id=<?php echo $internship['id']; ?>" 
                                   class="btn btn-outline-info" target="_blank">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    View on Public Site
                                </a>
                                
                                <a href="delete.php?id=<?php echo $internship['id']; ?>" 
                                   class="btn btn-outline-danger"
                                   onclick="return confirmDelete('Are you sure you want to delete this internship? This action cannot be undone.')">
                                    <i class="fas fa-trash me-2"></i>
                                    Delete Internship
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

