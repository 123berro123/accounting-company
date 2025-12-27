<?php
require_once 'config/config.php';
$pageTitle = 'Home - ' . getSetting('site_name_en');

// Get active services
$stmt = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order LIMIT 6");
$services = $stmt->fetchAll();

// Get recent resources
$stmt = $pdo->query("SELECT r.*, c.name_en as category_name 
                     FROM resources r 
                     LEFT JOIN categories c ON r.category_id = c.id 
                     WHERE r.is_active = 1 
                     ORDER BY r.created_at DESC LIMIT 4");
$recent_resources = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-primary text-white py-5" style="background: linear-gradient(135deg, #0066cc 0%, #004999 100%);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="display-4 fw-bold mb-4">
                    <?php echo getSetting('site_name_en'); ?>
                </h1>
                <p class="lead mb-4">
                    Your Trusted Partner for Accounting & Tax Services in Lebanon
                </p>
                <p class="fs-5 mb-4">
                    We provide professional accounting solutions to help your business grow and thrive
                </p>
                <div class="d-grid gap-2 d-md-flex">
                    <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-light btn-lg px-4">
                        <i class="fas fa-briefcase"></i> Our Services
                    </a>
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-envelope"></i> Contact Us
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <i class="fas fa-calculator fa-10x opacity-75"></i>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<!-- Services Section -->
<section class="services-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Our Featured Services</h2>
            <p class="text-muted fs-5">We offer a comprehensive range of accounting and tax services</p>
        </div>
        
        <?php 
        $services_count = count($services);
        
        // First row: 3 services
        $first_row = array_slice($services, 0, 3);
        // Second row: 2 services (centered)
        $second_row = array_slice($services, 3);
        ?>
        
        <!-- First Row - 3 Services -->
        <div class="row g-4 mb-4">
            <?php foreach($first_row as $service): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm hover-shadow transition">
                    <div class="card-body text-center">
                        <div class="service-icon mb-3">
                            <i class="fas fa-briefcase fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title fw-bold"><?php echo $service['title_en']; ?></h5>
                        <p class="card-text text-muted">
                            <?php echo $service['short_desc_en']; ?>
                        </p>
                        <a href="<?php echo SITE_URL; ?>/service-detail.php?slug=<?php echo $service['slug']; ?>" 
                           class="btn btn-outline-primary">
                            Learn More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Second Row - 2 Services (Centered) -->
        <?php if(count($second_row) > 0): ?>
        <div class="row g-4 justify-content-center">
            <?php foreach($second_row as $service): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm hover-shadow transition">
                    <div class="card-body text-center">
                        <div class="service-icon mb-3">
                            <i class="fas fa-briefcase fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title fw-bold"><?php echo $service['title_en']; ?></h5>
                        <p class="card-text text-muted">
                            <?php echo $service['short_desc_en']; ?>
                        </p>
                        <a href="<?php echo SITE_URL; ?>/service-detail.php?slug=<?php echo $service['slug']; ?>" 
                           class="btn btn-outline-primary">
                            Learn More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="text-center mt-5">
            <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-primary btn-lg">
                View All Services <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Resources Section -->
<section class="resources-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">
                <i class="fas fa-book text-primary"></i>
                Resource Library
            </h2>
            <p class="text-muted fs-5">Access free templates and guides</p>
        </div>
        
        <div class="row g-4">
            <?php foreach($recent_resources as $resource): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-file-pdf fa-4x text-danger"></i>
                        </div>
                        <h6 class="card-title fw-bold"><?php echo $resource['title_en']; ?></h6>
                        <p class="card-text text-muted small">
                            <i class="fas fa-tag"></i> <?php echo $resource['category_name']; ?>
                        </p>
                        <p class="card-text small text-muted">
                            <i class="fas fa-download"></i> <?php echo $resource['downloads_count']; ?> downloads
                        </p>
                        <a href="<?php echo SITE_URL; ?>/download.php?id=<?php echo $resource['id']; ?>" 
                           class="btn btn-sm btn-primary w-100">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/resources.php" class="btn btn-primary btn-lg">
                View All Resources <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-us-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Why Choose Us?</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="feature-box p-4">
                    <i class="fas fa-user-tie fa-4x text-primary mb-3"></i>
                    <h4 class="fw-bold">Expert & Professional</h4>
                    <p class="text-muted">Team of experienced professional accountants</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-box p-4">
                    <i class="fas fa-shield-alt fa-4x text-primary mb-3"></i>
                    <h4 class="fw-bold">Reliable & Secure</h4>
                    <p class="text-muted">We protect your information with highest security standards</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="feature-box p-4">
                    <i class="fas fa-clock fa-4x text-primary mb-3"></i>
                    <h4 class="fw-bold">Fast & Efficient</h4>
                    <p class="text-muted">Complete your transactions in the shortest time possible</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-3">Ready to Get Started?</h2>
        <p class="lead mb-4">Contact us today for a free consultation</p>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-light btn-lg px-5">
            <i class="fas fa-envelope"></i> Contact Us Now
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>