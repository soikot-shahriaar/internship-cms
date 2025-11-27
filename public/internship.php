<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/Internship.php';

$internshipModel = new Internship();

// Get internship ID
$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: index.php');
    exit();
}

// Get internship details
$internship = $internshipModel->getInternshipById($id);

if (!$internship || $internship['status'] != 'active') {
    header('Location: index.php');
    exit();
}

// Increment view count
$internshipModel->incrementViews($id);

// Get related internships
$relatedInternships = $internshipModel->getInternships([
    'category' => $internship['category_id']
], 1, 3);

// Remove current internship from related
$relatedInternships = array_filter($relatedInternships, function($item) use ($id) {
    return $item['id'] != $id;
});

$pageTitle = $internship['title'] . ' at ' . $internship['company_name'];
include 'includes/header.php';
?>

<!-- Breadcrumb -->
<section class="breadcrumb-section py-3 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-decoration-none">
                        <i class="fas fa-home me-1"></i>
                        Home
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-decoration-none">Internships</a>
                </li>
                <?php if ($internship['category_name']): ?>
                    <li class="breadcrumb-item">
                        <a href="index.php?category=<?php echo $internship['category_id']; ?>" class="text-decoration-none">
                            <?php echo htmlspecialchars($internship['category_name']); ?>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo htmlspecialchars($internship['title']); ?>
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- Main Content -->
<section class="internship-detail py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Internship Header -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h1 class="h2 mb-2"><?php echo htmlspecialchars($internship['title']); ?></h1>
                                <h3 class="h5 text-primary mb-3">
                                    <?php echo htmlspecialchars($internship['company_name']); ?>
                                    <?php if ($internship['company_website']): ?>
                                        <a href="<?php echo htmlspecialchars($internship['company_website']); ?>" 
                                           target="_blank" class="ms-2 text-muted">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    <?php endif; ?>
                                </h3>
                            </div>
                            <div class="text-end">
                                <?php if ($internship['featured']): ?>
                                    <span class="badge bg-warning text-dark mb-2 d-block">
                                        <i class="fas fa-star me-1"></i>
                                        Featured
                                    </span>
                                <?php endif; ?>
                                <span class="badge bg-primary">
                                    <?php echo htmlspecialchars($internship['category_name'] ?? 'Other'); ?>
                                </span>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <div class="info-item">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Location</small>
                                        <strong><?php echo htmlspecialchars($internship['location']); ?></strong>
                                        <span class="badge bg-light text-dark ms-1">
                                            <?php echo ucfirst($internship['location_type']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="info-item">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Duration</small>
                                        <strong><?php echo htmlspecialchars($internship['duration']); ?></strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="info-item">
                                    <i class="fas fa-money-bill-wave text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Stipend</small>
                                        <strong><?php echo formatCurrency($internship['stipend']); ?></strong>
                                        <?php if ($internship['stipend'] > 0): ?>
                                            <small class="text-muted">/ <?php echo $internship['stipend_type']; ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="info-item">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    <div>
                                        <small class="text-muted d-block">Positions</small>
                                        <strong><?php echo number_format($internship['positions_available']); ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($internship['start_date'] || $internship['application_deadline']): ?>
                            <div class="row g-3 mb-4">
                                <?php if ($internship['start_date']): ?>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-calendar-alt text-success me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Start Date</small>
                                                <strong><?php echo formatDate($internship['start_date']); ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($internship['application_deadline']): ?>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <i class="fas fa-calendar-times text-danger me-2"></i>
                                            <div>
                                                <small class="text-muted d-block">Application Deadline</small>
                                                <strong><?php echo formatDate($internship['application_deadline']); ?></strong>
                                                <?php 
                                                $deadline = strtotime($internship['application_deadline']);
                                                $today = time();
                                                $daysLeft = ceil(($deadline - $today) / (60 * 60 * 24));
                                                
                                                if ($daysLeft < 0): ?>
                                                    <span class="badge bg-danger ms-2">Expired</span>
                                                <?php elseif ($daysLeft <= 7): ?>
                                                    <span class="badge bg-warning text-dark ms-2"><?php echo $daysLeft; ?> days left</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="stats-row">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>
                                <?php echo number_format($internship['views']); ?> views
                                <span class="mx-2">•</span>
                                <i class="fas fa-calendar me-1"></i>
                                Posted <?php echo formatDate($internship['created_at']); ?>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white border-0 pb-0">
                        <h4 class="mb-0">
                            <i class="fas fa-file-alt text-primary me-2"></i>
                            Job Description
                        </h4>
                    </div>
                    <div class="card-body pt-3">
                        <div class="content-text">
                            <?php echo nl2br(htmlspecialchars($internship['description'])); ?>
                        </div>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white border-0 pb-0">
                        <h4 class="mb-0">
                            <i class="fas fa-list-check text-primary me-2"></i>
                            Requirements
                        </h4>
                    </div>
                    <div class="card-body pt-3">
                        <div class="content-text">
                            <?php echo nl2br(htmlspecialchars($internship['requirements'])); ?>
                        </div>
                    </div>
                </div>

                <?php if ($internship['responsibilities']): ?>
                    <!-- Responsibilities -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-0 pb-0">
                            <h4 class="mb-0">
                                <i class="fas fa-tasks text-primary me-2"></i>
                                Responsibilities
                            </h4>
                        </div>
                        <div class="card-body pt-3">
                            <div class="content-text">
                                <?php echo nl2br(htmlspecialchars($internship['responsibilities'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($internship['skills_required']): ?>
                    <!-- Skills Required -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-0 pb-0">
                            <h4 class="mb-0">
                                <i class="fas fa-cogs text-primary me-2"></i>
                                Skills Required
                            </h4>
                        </div>
                        <div class="card-body pt-3">
                            <div class="skills-container">
                                <?php 
                                $skills = array_map('trim', explode(',', $internship['skills_required']));
                                foreach ($skills as $skill): 
                                    if (!empty($skill)):
                                ?>
                                    <span class="badge bg-primary me-2 mb-2 p-2"><?php echo htmlspecialchars($skill); ?></span>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Apply Now Card -->
                <div class="card shadow border-0 mb-4 sticky-top" style="top: 100px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-paper-plane me-2"></i>
                            Apply for this Internship
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($internship['application_deadline'] && strtotime($internship['application_deadline']) < time()): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Application Deadline Passed</strong><br>
                                This internship is no longer accepting applications.
                            </div>
                        <?php else: ?>
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">How to Apply:</h6>
                                
                                <?php if ($internship['application_email']): ?>
                                    <div class="mb-3">
                                        <strong>Email Application:</strong><br>
                                        <a href="mailto:<?php echo htmlspecialchars($internship['application_email']); ?>?subject=Application for <?php echo urlencode($internship['title']); ?>" 
                                           class="btn btn-outline-primary w-100 mt-2">
                                            <i class="fas fa-envelope me-2"></i>
                                            Send Email Application
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($internship['application_url']): ?>
                                    <div class="mb-3">
                                        <strong>Online Application:</strong><br>
                                        <a href="<?php echo htmlspecialchars($internship['application_url']); ?>" 
                                           target="_blank" class="btn btn-primary w-100 mt-2">
                                            <i class="fas fa-external-link-alt me-2"></i>
                                            Apply Online
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if ($internship['application_deadline']): ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-clock me-2"></i>
                                    <strong>Deadline:</strong> <?php echo formatDate($internship['application_deadline']); ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="share-section mt-3">
                            <h6 class="text-muted mb-2">Share this internship:</h6>
                            <div class="d-flex gap-2">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/public/internship.php?id=' . $internship['id']); ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/public/internship.php?id=' . $internship['id']); ?>&text=<?php echo urlencode($internship['title'] . ' at ' . $internship['company_name']); ?>" 
                                   target="_blank" class="btn btn-outline-info btn-sm">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(SITE_URL . '/public/internship.php?id=' . $internship['id']); ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <button class="btn btn-outline-secondary btn-sm" onclick="copyToClipboard()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Company Info -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-building text-primary me-2"></i>
                            About the Company
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6><?php echo htmlspecialchars($internship['company_name']); ?></h6>
                        <?php if ($internship['company_website']): ?>
                            <p class="mb-2">
                                <a href="<?php echo htmlspecialchars($internship['company_website']); ?>" 
                                   target="_blank" class="text-decoration-none">
                                    <i class="fas fa-globe me-1"></i>
                                    Visit Company Website
                                    <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            </p>
                        <?php endif; ?>
                        <p class="text-muted mb-0">
                            Learn more about this company and explore other opportunities they might have available.
                        </p>
                    </div>
                </div>

                <!-- Related Internships -->
                <?php if (!empty($relatedInternships)): ?>
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-lightbulb text-primary me-2"></i>
                                Related Internships
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php foreach (array_slice($relatedInternships, 0, 3) as $related): ?>
                                <div class="related-item mb-3 pb-3 <?php echo $related !== end(array_slice($relatedInternships, 0, 3)) ? 'border-bottom' : ''; ?>">
                                    <h6 class="mb-1">
                                        <a href="internship.php?id=<?php echo $related['id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($related['title']); ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted mb-1"><?php echo htmlspecialchars($related['company_name']); ?></p>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo htmlspecialchars($related['location']); ?>
                                        <span class="mx-2">•</span>
                                        <?php echo formatCurrency($related['stipend']); ?>
                                    </small>
                                </div>
                            <?php endforeach; ?>
                            
                            <a href="index.php?category=<?php echo $internship['category_id']; ?>" 
                               class="btn btn-outline-primary btn-sm w-100">
                                View More in <?php echo htmlspecialchars($internship['category_name']); ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.info-item {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
}

.info-item i {
    margin-top: 0.25rem;
}

.content-text {
    line-height: 1.7;
    font-size: 1rem;
}

.skills-container .badge {
    font-size: 0.875rem;
}

.related-item:last-child {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
    border-bottom: none !important;
}

@media (max-width: 991.98px) {
    .sticky-top {
        position: relative !important;
        top: auto !important;
    }
}
</style>

<script>
function copyToClipboard() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(function() {
        alert('Link copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>

<?php include 'includes/footer.php'; ?>

