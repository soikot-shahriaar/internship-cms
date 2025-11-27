<?php
// Get the project root directory
$projectRoot = dirname(__DIR__);

require_once $projectRoot . '/includes/config.php';
require_once $projectRoot . '/includes/functions.php';
require_once $projectRoot . '/includes/Internship.php';
require_once $projectRoot . '/includes/Category.php';

$internship = new Internship();
$category = new Category();

// Get page number
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12;

// Get filters
$filters = [
    'search' => sanitize($_GET['search'] ?? ''),
    'category' => (int)($_GET['category'] ?? 0),
    'location' => sanitize($_GET['location'] ?? ''),
    'location_type' => sanitize($_GET['location_type'] ?? ''),
    'min_stipend' => (int)($_GET['min_stipend'] ?? 0),
    'max_stipend' => (int)($_GET['max_stipend'] ?? 0)
];

// Remove empty filters
$filters = array_filter($filters, function($value) {
    return $value !== '' && $value !== 0;
});

// Get internships and categories
$internships = $internship->getInternships($filters, $page, $limit);
$totalInternships = $internship->getInternshipsCount($filters);
$categories = $category->getCategoriesWithCount();
$featuredInternships = $internship->getFeaturedInternships(3);
$uniqueLocations = $internship->getUniqueLocations();

// Calculate pagination
$totalPages = ceil($totalInternships / $limit);
$pagination = getPaginationData($page, $totalInternships, $limit);

$pageTitle = 'Find Your Perfect Internship';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Find Your Perfect Internship</h1>
                <p class="lead mb-4">Discover amazing internship opportunities from top companies. Start your career journey today!</p>
                <div class="hero-stats d-flex gap-4">
                    <div class="stat-item">
                        <h3 class="h4 mb-0"><?php echo number_format($totalInternships); ?>+</h3>
                        <small>Active Internships</small>
                    </div>
                    <div class="stat-item">
                        <h3 class="h4 mb-0"><?php echo count($categories); ?>+</h3>
                        <small>Categories</small>
                    </div>
                    <div class="stat-item">
                        <h3 class="h4 mb-0"><?php echo count($uniqueLocations); ?>+</h3>
                        <small>Locations</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-search-card">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-4">
                            <h5 class="card-title text-dark mb-3">
                                <i class="fas fa-search me-2"></i>
                                Search Internships
                            </h5>
                            <form method="GET" action="">
                                <div class="mb-3">
                                    <input type="text" class="form-control form-control-lg" 
                                           name="search" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>" 
                                           placeholder="Job title, company, or keywords...">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <select class="form-select" name="category">
                                            <option value="">All Categories</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat['id']; ?>" 
                                                        <?php echo ($filters['category'] ?? 0) == $cat['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($cat['name']); ?> (<?php echo $cat['internship_count']; ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <select class="form-select" name="location">
                                            <option value="">All Locations</option>
                                            <?php foreach ($uniqueLocations as $loc): ?>
                                                <option value="<?php echo htmlspecialchars($loc['location']); ?>" 
                                                        <?php echo ($filters['location'] ?? '') == $loc['location'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($loc['location']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-search me-2"></i>
                                    Search Internships
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Internships -->
<?php if (!empty($featuredInternships)): ?>
<section class="featured-section py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-5">
                    <i class="fas fa-star text-warning me-2"></i>
                    Featured Internships
                </h2>
            </div>
        </div>
        <div class="row">
            <?php foreach ($featuredInternships as $featured): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0 featured-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-star me-1"></i>
                                    Featured
                                </span>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($featured['category_name'] ?? 'Other'); ?></span>
                            </div>
                            
                            <h5 class="card-title">
                                <a href="internship.php?id=<?php echo $featured['id']; ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($featured['title']); ?>
                                </a>
                            </h5>
                            
                            <h6 class="text-muted mb-2"><?php echo htmlspecialchars($featured['company_name']); ?></h6>
                            
                            <div class="internship-meta mb-3">
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                    <small><?php echo htmlspecialchars($featured['location']); ?></small>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-clock text-muted me-1"></i>
                                    <small><?php echo htmlspecialchars($featured['duration']); ?></small>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-money-bill-wave text-muted me-1"></i>
                                    <small><?php echo formatCurrency($featured['stipend']); ?></small>
                                </div>
                            </div>
                            
                            <p class="card-text text-muted">
                                <?php echo truncateText($featured['description'], 120); ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pt-0">
                            <a href="internship.php?id=<?php echo $featured['id']; ?>" class="btn btn-outline-primary w-100">
                                View Details
                                <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Main Content -->
<section class="main-content py-5">
    <div class="container">
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="filters-sidebar">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">
                                <i class="fas fa-filter me-2"></i>
                                Filters
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" id="filterForm">
                                <!-- Preserve search query -->
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($filters['search'] ?? ''); ?>">
                                
                                <!-- Category Filter -->
                                <div class="filter-group mb-4">
                                    <h6 class="filter-title">Category</h6>
                                    <select class="form-select" name="category" onchange="document.getElementById('filterForm').submit();">
                                        <option value="">All Categories</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>" 
                                                    <?php echo ($filters['category'] ?? 0) == $cat['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['name']); ?> (<?php echo $cat['internship_count']; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Location Filter -->
                                <div class="filter-group mb-4">
                                    <h6 class="filter-title">Location</h6>
                                    <select class="form-select" name="location" onchange="document.getElementById('filterForm').submit();">
                                        <option value="">All Locations</option>
                                        <?php foreach ($uniqueLocations as $loc): ?>
                                            <option value="<?php echo htmlspecialchars($loc['location']); ?>" 
                                                    <?php echo ($filters['location'] ?? '') == $loc['location'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($loc['location']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Work Type Filter -->
                                <div class="filter-group mb-4">
                                    <h6 class="filter-title">Work Type</h6>
                                    <select class="form-select" name="location_type" onchange="document.getElementById('filterForm').submit();">
                                        <option value="">All Types</option>
                                        <option value="onsite" <?php echo ($filters['location_type'] ?? '') == 'onsite' ? 'selected' : ''; ?>>On-site</option>
                                        <option value="remote" <?php echo ($filters['location_type'] ?? '') == 'remote' ? 'selected' : ''; ?>>Remote</option>
                                        <option value="hybrid" <?php echo ($filters['location_type'] ?? '') == 'hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                                    </select>
                                </div>

                                <!-- Stipend Filter -->
                                <div class="filter-group mb-4">
                                    <h6 class="filter-title">Stipend Range</h6>
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="number" class="form-control form-control-sm" 
                                                   name="min_stipend" value="<?php echo $filters['min_stipend'] ?? ''; ?>" 
                                                   placeholder="Min" min="0">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" class="form-control form-control-sm" 
                                                   name="max_stipend" value="<?php echo $filters['max_stipend'] ?? ''; ?>" 
                                                   placeholder="Max" min="0">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                        Apply
                                    </button>
                                </div>

                                <!-- Clear Filters -->
                                <?php if (!empty(array_filter($filters))): ?>
                                    <div class="filter-group">
                                        <a href="index.php" class="btn btn-outline-secondary w-100">
                                            <i class="fas fa-times me-1"></i>
                                            Clear All Filters
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Internships List -->
            <div class="col-lg-9">
                <!-- Results Header -->
                <div class="results-header d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1">
                            <?php if (!empty($filters['search'])): ?>
                                Search Results for "<?php echo htmlspecialchars($filters['search']); ?>"
                            <?php else: ?>
                                All Internships
                            <?php endif; ?>
                        </h4>
                        <p class="text-muted mb-0">
                            Showing <?php echo number_format(count($internships)); ?> of <?php echo number_format($totalInternships); ?> internships
                        </p>
                    </div>
                    <div class="view-toggle">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-secondary active" id="gridView">
                                <i class="fas fa-th"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="listView">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Internships Grid -->
                <div id="internshipsContainer">
                    <?php if (empty($internships)): ?>
                        <div class="no-results text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No internships found</h5>
                            <p class="text-muted">Try adjusting your search criteria or browse all internships.</p>
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-refresh me-1"></i>
                                View All Internships
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="row" id="gridContainer">
                            <?php foreach ($internships as $internshipItem): ?>
                                <div class="col-lg-6 col-md-6 mb-4">
                                    <div class="card h-100 shadow-sm border-0 internship-card">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <span class="badge bg-primary"><?php echo htmlspecialchars($internshipItem['category_name'] ?? 'Other'); ?></span>
                                                <span class="badge bg-light text-dark"><?php echo ucfirst($internshipItem['location_type']); ?></span>
                                            </div>
                                            
                                            <h5 class="card-title">
                                                <a href="internship.php?id=<?php echo $internshipItem['id']; ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($internshipItem['title']); ?>
                                                </a>
                                            </h5>
                                            
                                            <h6 class="text-muted mb-2"><?php echo htmlspecialchars($internshipItem['company_name']); ?></h6>
                                            
                                            <div class="internship-meta mb-3">
                                                <div class="meta-item">
                                                    <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                                    <small><?php echo htmlspecialchars($internshipItem['location']); ?></small>
                                                </div>
                                                <div class="meta-item">
                                                    <i class="fas fa-clock text-muted me-1"></i>
                                                    <small><?php echo htmlspecialchars($internshipItem['duration']); ?></small>
                                                </div>
                                                <div class="meta-item">
                                                    <i class="fas fa-money-bill-wave text-muted me-1"></i>
                                                    <small><?php echo formatCurrency($internshipItem['stipend']); ?></small>
                                                </div>
                                            </div>
                                            
                                            <p class="card-text text-muted">
                                                <?php echo truncateText($internshipItem['description'], 120); ?>
                                            </p>
                                        </div>
                                        <div class="card-footer bg-transparent border-0 pt-0">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-eye me-1"></i>
                                                    <?php echo number_format($internshipItem['views']); ?> views
                                                </small>
                                                <a href="internship.php?id=<?php echo $internshipItem['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                    View Details
                                                    <i class="fas fa-arrow-right ms-1"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <nav aria-label="Internships pagination" class="mt-5">
                                <ul class="pagination justify-content-center">
                                    <?php if ($pagination['has_previous']): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query($filters); ?>">
                                                <i class="fas fa-chevron-left"></i>
                                                Previous
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>&<?php echo http_build_query($filters); ?>">
                                                <?php echo $i; ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($pagination['has_next']): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query($filters); ?>">
                                                Next
                                                <i class="fas fa-chevron-right"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

