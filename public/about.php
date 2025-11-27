<?php
$pageTitle = 'About Us';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">About InternshipPortal</h1>
                <p class="lead mb-4">We're dedicated to connecting talented students with amazing internship opportunities at top companies worldwide.</p>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-users fa-5x opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm border-0 mb-5">
                    <div class="card-body p-5">
                        <h2 class="mb-4">Our Mission</h2>
                        <p class="lead">
                            At InternshipPortal, we believe that every student deserves access to meaningful internship opportunities that can shape their career journey. Our platform bridges the gap between ambitious students and forward-thinking companies.
                        </p>
                        
                        <h3 class="mt-5 mb-3">What We Do</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="feature-item">
                                    <div class="feature-icon bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-search fa-lg"></i>
                                    </div>
                                    <h5>Easy Discovery</h5>
                                    <p class="text-muted">Find internships that match your skills, interests, and career goals with our advanced search and filtering system.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="feature-item">
                                    <div class="feature-icon bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-handshake fa-lg"></i>
                                    </div>
                                    <h5>Quality Connections</h5>
                                    <p class="text-muted">We partner with reputable companies to ensure all internship opportunities are legitimate and valuable.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="feature-item">
                                    <div class="feature-icon bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-chart-line fa-lg"></i>
                                    </div>
                                    <h5>Career Growth</h5>
                                    <p class="text-muted">Access internships that provide real learning experiences and help build your professional network.</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="feature-item">
                                    <div class="feature-icon bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="fas fa-users fa-lg"></i>
                                    </div>
                                    <h5>Community Support</h5>
                                    <p class="text-muted">Join a community of students and professionals who are passionate about career development.</p>
                                </div>
                            </div>
                        </div>

                        <h3 class="mt-5 mb-3">For Students</h3>
                        <p>
                            Whether you're looking for your first internship or seeking to gain experience in a new field, our platform makes it easy to discover opportunities that align with your goals. Browse by category, location, or company type to find the perfect match.
                        </p>

                        <h3 class="mt-4 mb-3">For Employers</h3>
                        <p>
                            Companies can easily post internship opportunities and connect with motivated students. Our platform helps you find the right talent while providing students with valuable real-world experience.
                        </p>

                        <div class="text-center mt-5">
                            <a href="index.php" class="btn btn-primary btn-lg me-3">
                                <i class="fas fa-search me-2"></i>
                                Browse Internships
                            </a>
                            <a href="contact.php" class="btn btn-outline-primary btn-lg">
                                <i class="fas fa-envelope me-2"></i>
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 text-primary fw-bold">500+</h2>
                    <p class="text-muted">Active Internships</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 text-success fw-bold">100+</h2>
                    <p class="text-muted">Partner Companies</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 text-info fw-bold">10K+</h2>
                    <p class="text-muted">Students Helped</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-item">
                    <h2 class="display-4 text-warning fw-bold">95%</h2>
                    <p class="text-muted">Success Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

