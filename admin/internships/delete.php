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

// Get internship details for confirmation
$internship = $internshipModel->getInternshipById($id);

if (!$internship) {
    setFlashMessage('error', 'Internship not found.');
    redirect('index.php');
}

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['confirm_delete']) && $_POST['confirm_delete'] == 'yes') {
        if ($internshipModel->deleteInternship($id)) {
            setFlashMessage('success', 'Internship "' . $internship['title'] . '" has been deleted successfully.');
        } else {
            setFlashMessage('error', 'Failed to delete internship. Please try again.');
        }
    }
    redirect('index.php');
}

$pageTitle = 'Delete Internship';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-trash me-2"></i>
                    Delete Internship
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to List
                        </a>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Confirm Deletion
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-warning me-2"></i>Warning!</h6>
                                <p class="mb-0">You are about to permanently delete this internship. This action cannot be undone.</p>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Title</h6>
                                    <p class="mb-2"><?php echo htmlspecialchars($internship['title']); ?></p>
                                    
                                    <h6 class="text-muted mb-1">Company</h6>
                                    <p class="mb-2"><?php echo htmlspecialchars($internship['company_name']); ?></p>
                                    
                                    <h6 class="text-muted mb-1">Location</h6>
                                    <p class="mb-0"><?php echo htmlspecialchars($internship['location']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted mb-1">Created</h6>
                                    <p class="mb-2"><?php echo formatDate($internship['created_at']); ?></p>
                                    
                                    <h6 class="text-muted mb-1">Views</h6>
                                    <p class="mb-2"><?php echo number_format($internship['views']); ?></p>
                                    
                                    <h6 class="text-muted mb-1">Status</h6>
                                    <p class="mb-0">
                                        <span class="badge bg-<?php 
                                            echo $internship['status'] == 'active' ? 'success' : 
                                                ($internship['status'] == 'inactive' ? 'secondary' : 'danger'); 
                                        ?>">
                                            <?php echo ucfirst($internship['status']); ?>
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <form method="POST">
                                <div class="d-flex justify-content-between">
                                    <a href="index.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>
                                        Cancel
                                    </a>
                                    
                                    <button type="submit" name="confirm_delete" value="yes" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>
                                        Yes, Delete Internship
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

