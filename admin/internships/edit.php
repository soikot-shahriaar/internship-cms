<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/Internship.php';
require_once '../../includes/Category.php';

// Check if user is logged in
requireLogin();

$internshipModel = new Internship();
$category = new Category();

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

$errors = [];
$formData = $internship; // Pre-populate with existing data

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $formData = [
        'title' => sanitize($_POST['title'] ?? ''),
        'company_name' => sanitize($_POST['company_name'] ?? ''),
        'company_website' => sanitize($_POST['company_website'] ?? ''),
        'location' => sanitize($_POST['location'] ?? ''),
        'location_type' => sanitize($_POST['location_type'] ?? 'onsite'),
        'category_id' => (int)($_POST['category_id'] ?? 0),
        'duration' => sanitize($_POST['duration'] ?? ''),
        'stipend' => (float)($_POST['stipend'] ?? 0),
        'stipend_type' => sanitize($_POST['stipend_type'] ?? 'monthly'),
        'description' => sanitize($_POST['description'] ?? ''),
        'requirements' => sanitize($_POST['requirements'] ?? ''),
        'responsibilities' => sanitize($_POST['responsibilities'] ?? ''),
        'skills_required' => sanitize($_POST['skills_required'] ?? ''),
        'application_email' => sanitize($_POST['application_email'] ?? ''),
        'application_url' => sanitize($_POST['application_url'] ?? ''),
        'application_deadline' => $_POST['application_deadline'] ?? '',
        'start_date' => $_POST['start_date'] ?? '',
        'positions_available' => (int)($_POST['positions_available'] ?? 1),
        'status' => sanitize($_POST['status'] ?? 'active'),
        'featured' => isset($_POST['featured'])
    ];

    // Validation
    if (empty($formData['title'])) {
        $errors[] = 'Title is required.';
    }
    
    if (empty($formData['company_name'])) {
        $errors[] = 'Company name is required.';
    }
    
    if (empty($formData['location'])) {
        $errors[] = 'Location is required.';
    }
    
    if (empty($formData['duration'])) {
        $errors[] = 'Duration is required.';
    }
    
    if (empty($formData['description'])) {
        $errors[] = 'Description is required.';
    }
    
    if (empty($formData['requirements'])) {
        $errors[] = 'Requirements are required.';
    }

    if (!empty($formData['company_website']) && !isValidURL($formData['company_website'])) {
        $errors[] = 'Please enter a valid company website URL.';
    }

    if (!empty($formData['application_email']) && !isValidEmail($formData['application_email'])) {
        $errors[] = 'Please enter a valid application email.';
    }

    if (!empty($formData['application_url']) && !isValidURL($formData['application_url'])) {
        $errors[] = 'Please enter a valid application URL.';
    }

    if (empty($formData['application_email']) && empty($formData['application_url'])) {
        $errors[] = 'Either application email or application URL is required.';
    }

    // If no errors, update the internship
    if (empty($errors)) {
        if ($internshipModel->updateInternship($id, $formData)) {
            setFlashMessage('success', 'Internship updated successfully!');
            redirect('view.php?id=' . $id);
        } else {
            $errors[] = 'Failed to update internship. Please try again.';
        }
    }
}

$categories = $category->getAllCategories();

$pageTitle = 'Edit Internship - ' . $internship['title'];
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-edit me-2"></i>
                    Edit Internship
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="view.php?id=<?php echo $id; ?>" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye me-1"></i>
                            View
                        </a>
                        <a href="index.php" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>
                            Back to List
                        </a>
                    </div>
                </div>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST" id="internshipForm">
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Basic Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Basic Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8 mb-3">
                                        <label for="title" class="form-label">Job Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="title" name="title" 
                                               value="<?php echo htmlspecialchars($formData['title'] ?? ''); ?>" 
                                               placeholder="e.g., Full Stack Developer Intern" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select class="form-select" id="category_id" name="category_id">
                                            <option value="">Select Category</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat['id']; ?>" 
                                                        <?php echo ($formData['category_id'] ?? 0) == $cat['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($cat['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="company_name" name="company_name" 
                                               value="<?php echo htmlspecialchars($formData['company_name'] ?? ''); ?>" 
                                               placeholder="e.g., TechCorp Solutions" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="company_website" class="form-label">Company Website</label>
                                        <input type="url" class="form-control" id="company_website" name="company_website" 
                                               value="<?php echo htmlspecialchars($formData['company_website'] ?? ''); ?>" 
                                               placeholder="https://company.com">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="location" name="location" 
                                               value="<?php echo htmlspecialchars($formData['location'] ?? ''); ?>" 
                                               placeholder="e.g., Bangalore, Mumbai, Remote" required>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="location_type" class="form-label">Work Type</label>
                                        <select class="form-select" id="location_type" name="location_type">
                                            <option value="onsite" <?php echo ($formData['location_type'] ?? 'onsite') == 'onsite' ? 'selected' : ''; ?>>On-site</option>
                                            <option value="remote" <?php echo ($formData['location_type'] ?? '') == 'remote' ? 'selected' : ''; ?>>Remote</option>
                                            <option value="hybrid" <?php echo ($formData['location_type'] ?? '') == 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="duration" class="form-label">Duration <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="duration" name="duration" 
                                               value="<?php echo htmlspecialchars($formData['duration'] ?? ''); ?>" 
                                               placeholder="e.g., 6 months, 3-6 months" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="stipend" class="form-label">Stipend Amount</label>
                                        <input type="number" class="form-control" id="stipend" name="stipend" 
                                               value="<?php echo $formData['stipend'] ?? 0; ?>" 
                                               placeholder="0" min="0" step="0.01">
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="stipend_type" class="form-label">Stipend Type</label>
                                        <select class="form-select" id="stipend_type" name="stipend_type">
                                            <option value="unpaid" <?php echo ($formData['stipend_type'] ?? '') == 'unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                            <option value="monthly" <?php echo ($formData['stipend_type'] ?? 'monthly') == 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                            <option value="weekly" <?php echo ($formData['stipend_type'] ?? '') == 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                            <option value="total" <?php echo ($formData['stipend_type'] ?? '') == 'total' ? 'selected' : ''; ?>>Total</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Job Details -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-file-alt me-2"></i>
                                    Job Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Job Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="5" 
                                              placeholder="Describe the internship role, what the intern will learn, and the work environment..." required><?php echo htmlspecialchars($formData['description'] ?? ''); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="requirements" class="form-label">Requirements <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="requirements" name="requirements" rows="4" 
                                              placeholder="List the educational background, skills, and qualifications required..." required><?php echo htmlspecialchars($formData['requirements'] ?? ''); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="responsibilities" class="form-label">Responsibilities</label>
                                    <textarea class="form-control" id="responsibilities" name="responsibilities" rows="4" 
                                              placeholder="Describe the day-to-day tasks and responsibilities..."><?php echo htmlspecialchars($formData['responsibilities'] ?? ''); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="skills_required" class="form-label">Skills Required</label>
                                    <input type="text" class="form-control" id="skills_required" name="skills_required" 
                                           value="<?php echo htmlspecialchars($formData['skills_required'] ?? ''); ?>" 
                                           placeholder="e.g., HTML, CSS, JavaScript, React, Node.js">
                                    <div class="form-text">Separate multiple skills with commas</div>
                                </div>
                            </div>
                        </div>

                        <!-- Application Details -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-paper-plane me-2"></i>
                                    Application Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="application_email" class="form-label">Application Email</label>
                                        <input type="email" class="form-control" id="application_email" name="application_email" 
                                               value="<?php echo htmlspecialchars($formData['application_email'] ?? ''); ?>" 
                                               placeholder="careers@company.com">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="application_url" class="form-label">Application URL</label>
                                        <input type="url" class="form-control" id="application_url" name="application_url" 
                                               value="<?php echo htmlspecialchars($formData['application_url'] ?? ''); ?>" 
                                               placeholder="https://company.com/apply">
                                    </div>
                                </div>
                                
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Provide either an application email or URL (or both) for candidates to apply.
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="application_deadline" class="form-label">Application Deadline</label>
                                        <input type="date" class="form-control" id="application_deadline" name="application_deadline" 
                                               value="<?php echo $formData['application_deadline'] ?? ''; ?>">
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="start_date" class="form-label">Start Date</label>
                                        <input type="date" class="form-control" id="start_date" name="start_date" 
                                               value="<?php echo $formData['start_date'] ?? ''; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <!-- Settings -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-cog me-2"></i>
                                    Settings
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="positions_available" class="form-label">Positions Available</label>
                                    <input type="number" class="form-control" id="positions_available" name="positions_available" 
                                           value="<?php echo $formData['positions_available'] ?? 1; ?>" 
                                           min="1" max="100">
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?php echo ($formData['status'] ?? 'active') == 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="inactive" <?php echo ($formData['status'] ?? '') == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        <option value="expired" <?php echo ($formData['status'] ?? '') == 'expired' ? 'selected' : ''; ?>>Expired</option>
                                    </select>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="featured" name="featured" 
                                           <?php echo ($formData['featured'] ?? false) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="featured">
                                        <i class="fas fa-star text-warning me-1"></i>
                                        Featured Internship
                                    </label>
                                    <div class="form-text">Featured internships appear at the top of listings</div>
                                </div>
                            </div>
                        </div>

                        <!-- Meta Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-info me-2"></i>
                                    Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-2">
                                    <small class="text-muted">Created:</small><br>
                                    <?php echo formatDate($internship['created_at']); ?>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Last Updated:</small><br>
                                    <?php echo formatDate($internship['updated_at']); ?>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Views:</small><br>
                                    <?php echo number_format($internship['views']); ?>
                                </div>
                                <div>
                                    <small class="text-muted">ID:</small><br>
                                    <code>#<?php echo $internship['id']; ?></code>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        Update Internship
                                    </button>
                                    
                                    <a href="view.php?id=<?php echo $id; ?>" class="btn btn-outline-info">
                                        <i class="fas fa-eye me-2"></i>
                                        View Internship
                                    </a>
                                    
                                    <a href="index.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    validateForm('internshipForm');
});
</script>

<?php include '../includes/footer.php'; ?>

