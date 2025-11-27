<?php
require_once '../../includes/config.php';
require_once '../../includes/functions.php';
require_once '../../includes/Internship.php';
require_once '../../includes/Category.php';

// Check if user is logged in
requireLogin();

$internship = new Internship();
$category = new Category();

// Get page number
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;

// Get filters
$filters = [
    'status' => $_GET['status'] ?? '',
    'category' => $_GET['category'] ?? '',
    'search' => $_GET['search'] ?? ''
];

// Get internships
$internships = $internship->getAllInternships($page, $limit);
$totalInternships = $internship->getAllInternshipsCount();
$categories = $category->getAllCategories();

// Calculate pagination
$totalPages = ceil($totalInternships / $limit);
$pagination = getPaginationData($page, $totalInternships, $limit);

$pageTitle = 'Manage Internships';
include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-briefcase me-2"></i>
                    Manage Internships
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <a href="create.php" class="btn btn-sm btn-primary">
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

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="<?php echo htmlspecialchars($filters['search']); ?>" 
                                   placeholder="Search by title, company, or location">
                        </div>
                        
                        <div class="col-md-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo $filters['category'] == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" <?php echo $filters['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $filters['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="expired" <?php echo $filters['status'] == 'expired' ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i>
                                    Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Internships Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Internships (<?php echo number_format($totalInternships); ?> total)
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($internships)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No internships found</h5>
                            <p class="text-muted">Start by creating your first internship listing.</p>
                            <a href="create.php" class="btn btn-primary">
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
                                        <th>Category</th>
                                        <th>Stipend</th>
                                        <th>Status</th>
                                        <th>Views</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($internships as $internshipItem): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <a href="view.php?id=<?php echo $internshipItem['id']; ?>" 
                                                           class="text-decoration-none fw-bold">
                                                            <?php echo htmlspecialchars($internshipItem['title']); ?>
                                                        </a>
                                                        <?php if ($internshipItem['featured']): ?>
                                                            <span class="badge bg-warning text-dark ms-1">Featured</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($internshipItem['company_name']); ?></td>
                                            <td>
                                                <?php echo htmlspecialchars($internshipItem['location']); ?>
                                                <small class="text-muted d-block">
                                                    <?php echo ucfirst($internshipItem['location_type']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php if ($internshipItem['category_name']): ?>
                                                    <span class="badge bg-secondary">
                                                        <?php echo htmlspecialchars($internshipItem['category_name']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo formatCurrency($internshipItem['stipend']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $internshipItem['status'] == 'active' ? 'success' : 
                                                        ($internshipItem['status'] == 'inactive' ? 'secondary' : 'danger'); 
                                                ?>">
                                                    <?php echo ucfirst($internshipItem['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-eye text-muted me-1"></i>
                                                <?php echo number_format($internshipItem['views']); ?>
                                            </td>
                                            <td>
                                                <?php echo formatDate($internshipItem['created_at']); ?>
                                                <?php if ($internshipItem['created_by_name']): ?>
                                                    <small class="text-muted d-block">
                                                        by <?php echo htmlspecialchars($internshipItem['created_by_name']); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="view.php?id=<?php echo $internshipItem['id']; ?>" 
                                                       class="btn btn-outline-info" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="edit.php?id=<?php echo $internshipItem['id']; ?>" 
                                                       class="btn btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="delete.php?id=<?php echo $internshipItem['id']; ?>" 
                                                       class="btn btn-outline-danger" title="Delete"
                                                       onclick="return confirmDelete('Are you sure you want to delete this internship?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <?php if ($totalPages > 1): ?>
                            <nav aria-label="Internships pagination" class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <?php if ($pagination['has_previous']): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query($filters); ?>">
                                                <i class="fas fa-chevron-left"></i>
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
        </main>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

