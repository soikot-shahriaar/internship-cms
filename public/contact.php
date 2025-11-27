<?php
$pageTitle = 'Contact Us';
include 'includes/header.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // In a real application, you would process the contact form here
    // For demo purposes, we'll just show a success message
    $message = 'Thank you for your message! We\'ll get back to you soon.';
    $messageType = 'success';
}
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Get in Touch</h1>
                <p class="lead mb-4">Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-envelope fa-5x opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <h2 class="mb-4">Send us a Message</h2>
                        
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="firstName" name="firstName" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="lastName" name="lastName" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                <select class="form-select" id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="student">Student Support</option>
                                    <option value="employer">Employer Services</option>
                                    <option value="technical">Technical Issue</option>
                                    <option value="partnership">Partnership Opportunity</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-4">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="6" 
                                          placeholder="Please provide details about your inquiry..." required></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Contact Information -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="mb-4">
                            <i class="fas fa-info-circle text-primary me-2"></i>
                            Contact Information
                        </h5>
                        
                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-envelope text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="text-muted mb-0">info@internshipportal.com</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-phone text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Phone</h6>
                                    <p class="text-muted mb-0">+1 (555) 123-4567</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Address</h6>
                                    <p class="text-muted mb-0">
                                        123 Business Street<br>
                                        Suite 100<br>
                                        City, State 12345
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-clock text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">Business Hours</h6>
                                    <p class="text-muted mb-0">
                                        Monday - Friday: 9:00 AM - 6:00 PM<br>
                                        Saturday: 10:00 AM - 4:00 PM<br>
                                        Sunday: Closed
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h5 class="mb-4">
                            <i class="fas fa-question-circle text-primary me-2"></i>
                            Frequently Asked Questions
                        </h5>
                        
                        <div class="faq-item mb-3">
                            <h6 class="mb-2">How do I apply for an internship?</h6>
                            <p class="text-muted small">
                                Simply browse our listings, find an internship that interests you, and follow the application instructions provided by the company.
                            </p>
                        </div>
                        
                        <div class="faq-item mb-3">
                            <h6 class="mb-2">Is the platform free for students?</h6>
                            <p class="text-muted small">
                                Yes! Our platform is completely free for students to use. You can browse and apply to as many internships as you'd like.
                            </p>
                        </div>
                        
                        <div class="faq-item mb-3">
                            <h6 class="mb-2">How can companies post internships?</h6>
                            <p class="text-muted small">
                                Companies can contact us through our admin portal or reach out directly to discuss posting opportunities.
                            </p>
                        </div>
                        
                        <div class="faq-item">
                            <h6 class="mb-2">Do you verify all internship postings?</h6>
                            <p class="text-muted small">
                                Yes, we review all internship postings to ensure they meet our quality standards and are from legitimate companies.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="mb-4">Ready to Find Your Perfect Internship?</h2>
                <p class="lead text-muted mb-4">
                    Don't wait! Start exploring amazing internship opportunities today and take the first step towards your dream career.
                </p>
                <a href="index.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-search me-2"></i>
                    Browse Internships
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

