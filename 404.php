<?php
require_once 'config/config.php';
http_response_code(404);
$pageTitle = '404 - Page Not Found';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-5">
    <div class="container text-center">
        <div class="py-5">
            <i class="fas fa-exclamation-triangle fa-5x text-warning mb-4"></i>
            <h1 class="display-1 fw-bold">404</h1>
            <h2 class="mb-4">Page Not Found</h2>
            <p class="lead text-muted mb-4">
                Sorry, the page you're looking for doesn't exist.
            </p>
            <a href="<?php echo SITE_URL; ?>" class="btn btn-primary btn-lg">
                <i class="fas fa-home me-2"></i>Go Home
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>