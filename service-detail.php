<?php
require_once 'config/config.php';

// Get service by slug
$slug = $_GET['slug'] ?? '';

if(empty($slug)) {
    redirect('/services.php');
}

$stmt = $pdo->prepare("SELECT * FROM services WHERE slug = ? AND is_active = 1");
$stmt->execute([$slug]);
$service = $stmt->fetch();

if(!$service) {
    redirect('/services.php');
}

$pageTitle = $service['title_en'] . ' - ' . getSetting('site_name_en');

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/services.php" class="text-white">Services</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $service['title_en']; ?></li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold"><?php echo $service['title_en']; ?></h1>
        <p class="lead"><?php echo $service['short_desc_en']; ?></p>
    </div>
</section>

<!-- Service Details -->
<section class="service-details py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="service-icon text-center mb-4">
                            <i class="fas fa-briefcase fa-5x text-primary"></i>
                        </div>
                        
                        <h3 class="fw-bold mb-4">Service Overview</h3>
                        <div class="service-description">
                            <?php echo nl2br($service['description_en']); ?>
                        </div>
                    </div>
                </div>
                
                <!-- Call to Action -->
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold mb-3">Interested in This Service?</h4>
                        <p class="mb-4">Contact us today to discuss how we can help your business</p>
                        <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-light btn-lg">
                            <i class="fas fa-envelope"></i> Contact Us
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Contact Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">
                            <i class="fas fa-phone text-primary"></i> Contact Information
                        </h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-envelope text-primary"></i>
                                <a href="mailto:<?php echo getSetting('company_email'); ?>">
                                    <?php echo getSetting('company_email'); ?>
                                </a>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-phone text-primary"></i>
                                <?php echo getSetting('company_phone'); ?>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <?php echo getSetting('company_address_en'); ?>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Other Services -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">
                            <i class="fas fa-list text-primary"></i> Other Services
                        </h5>
                        <ul class="list-unstyled">
                            <?php
                            $stmt = $pdo->prepare("SELECT * FROM services WHERE slug != ? AND is_active = 1 ORDER BY display_order LIMIT 5");
                            $stmt->execute([$slug]);
                            $other_services = $stmt->fetchAll();
                            
                            foreach($other_services as $other):
                            ?>
                            <li class="mb-2">
                                <a href="<?php echo SITE_URL; ?>/service-detail.php?slug=<?php echo $other['slug']; ?>" class="text-decoration-none">
                                    <i class="fas fa-chevron-right text-primary"></i>
                                    <?php echo $other['title_en']; ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        <a href="<?php echo SITE_URL; ?>/services.php" class="btn btn-outline-primary w-100 mt-3">
                            View All Services
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>