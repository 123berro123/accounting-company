<?php
require_once 'config/config.php';
$pageTitle = 'Our Services - ' . getSetting('site_name_en');

// Get all active services
$stmt = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY display_order");
$services = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">Our Services</h1>
        <p class="lead">Comprehensive accounting and tax solutions tailored to your needs</p>
    </div>
</section>

<!-- Services Grid -->
<section class="services-grid py-5">
    <div class="container">
        <div class="row g-4">
            <?php foreach($services as $service): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm hover-shadow transition">
                    <div class="card-body">
                        <div class="service-icon text-center mb-3">
                            <i class="fas fa-briefcase fa-4x text-primary"></i>
                        </div>
                        <h4 class="card-title fw-bold text-center mb-3">
                            <?php echo $service['title_en']; ?>
                        </h4>
                        <p class="card-text text-muted">
                            <?php echo $service['short_desc_en']; ?>
                        </p>
                        <a href="<?php echo SITE_URL; ?>/service-detail.php?slug=<?php echo $service['slug']; ?>" 
                           class="btn btn-outline-primary w-100">
                            Learn More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5 bg-light">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">Need a Custom Solution?</h3>
        <p class="lead text-muted mb-4">Contact us to discuss your specific requirements</p>
        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-primary btn-lg">
            <i class="fas fa-envelope"></i> Get in Touch
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>