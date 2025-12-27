<?php
require_once 'config/config.php';
$pageTitle = 'About Us - ' . getSetting('site_name_en');

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">About Us</h1>
        <p class="lead">Your trusted partner in accounting and tax services</p>
    </div>
</section>

<!-- About Content -->
<section class="about-content py-5">
    <div class="container">
  <div class="row align-items-center mb-5">
    <div class="col-lg-6 mb-4 mb-lg-0">
        <h2 class="fw-bold mb-4">Who We Are</h2>
        <p class="lead text-muted mb-4">
            ClearBooks is a leading accounting and tax services firm in Lebanon, 
            dedicated to providing professional solutions to businesses of all sizes.
        </p>
        <p class="text-muted">
            With years of experience in the field, our team of certified accountants and tax consultants 
            delivers comprehensive services ranging from tax compliance to commercial registration 
            and NSSF processing.
        </p>
        <p class="text-muted">
            We pride ourselves on our commitment to excellence, accuracy, and client satisfaction. 
            Our goal is to help your business navigate the complex Lebanese financial and tax landscape 
            with confidence and ease.
        </p>
    </div>
    <div class="col-lg-6 text-center">
        <i class="fas fa-building fa-10x text-primary opacity-75"></i>
    </div>
</div>
        
        <!-- Our Values -->
        <div class="row mt-5">
            <div class="col-12 text-center mb-5">
                <h2 class="fw-bold">Our Core Values</h2>
            </div>
            
            <div class="col-md-3 mb-4 text-center">
                <div class="p-4">
                    <i class="fas fa-star fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Excellence</h5>
                    <p class="text-muted">Striving for the highest quality in everything we do</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-4 text-center">
                <div class="p-4">
                    <i class="fas fa-handshake fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Integrity</h5>
                    <p class="text-muted">Maintaining honesty and transparency in all our dealings</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-4 text-center">
                <div class="p-4">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Client Focus</h5>
                    <p class="text-muted">Putting our clients' needs at the heart of our service</p>
                </div>
            </div>
            
            <div class="col-md-3 mb-4 text-center">
                <div class="p-4">
                    <i class="fas fa-lightbulb fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Innovation</h5>
                    <p class="text-muted">Embracing new technologies and modern solutions</p>
                </div>
            </div>
        </div>
        
        <!-- Why Choose Us -->
        <div class="row mt-5 bg-light p-5 rounded">
            <div class="col-12 text-center mb-4">
                <h2 class="fw-bold">Why Choose Us</h2>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="d-flex">
                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                    <div>
                        <h5 class="fw-bold">Experienced Professionals</h5>
                        <p class="text-muted">Certified accountants with extensive local market knowledge</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="d-flex">
                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                    <div>
                        <h5 class="fw-bold">Comprehensive Services</h5>
                        <p class="text-muted">Full range of accounting, tax, and business services</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="d-flex">
                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                    <div>
                        <h5 class="fw-bold">Personalized Approach</h5>
                        <p class="text-muted">Tailored solutions to meet your specific needs</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-3">
                <div class="d-flex">
                    <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                    <div>
                        <h5 class="fw-bold">Timely Delivery</h5>
                        <p class="text-muted">Meeting deadlines and ensuring compliance</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Ready to Work With Us?</h2>
        <p class="lead mb-4">Let's discuss how we can help your business succeed</p>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-light btn-lg">
            <i class="fas fa-envelope"></i> Contact Us Today
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>