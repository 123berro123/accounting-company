<?php
require_once 'config/config.php';
$pageTitle = 'Resources - ' . getSetting('site_name_en');

// Get filter
$category_filter = $_GET['category'] ?? '';

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY display_order");
$categories = $stmt->fetchAll();

// Get resources
if($category_filter) {
    $stmt = $pdo->prepare("SELECT r.*, c.name_en as category_name 
                          FROM resources r 
                          LEFT JOIN categories c ON r.category_id = c.id 
                          WHERE r.is_active = 1 AND c.slug = ?
                          ORDER BY r.created_at DESC");
    $stmt->execute([$category_filter]);
} else {
    $stmt = $pdo->query("SELECT r.*, c.name_en as category_name 
                        FROM resources r 
                        LEFT JOIN categories c ON r.category_id = c.id 
                        WHERE r.is_active = 1 
                        ORDER BY r.created_at DESC");
}
$resources = $stmt->fetchAll();

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header bg-primary text-white py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">
            <i class="fas fa-book"></i> Resource Library
        </h1>
        <p class="lead">Free templates, guides, and documents for download</p>
    </div>
</section>

<!-- Resources Section -->
<section class="resources-section py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar - Categories -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-filter"></i> Filter by Category
                        </h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="<?php echo SITE_URL; ?>/resources.php" 
                           class="list-group-item list-group-item-action <?php echo empty($category_filter) ? 'active' : ''; ?>">
                            <i class="fas fa-th"></i> All Resources
                        </a>
                        <?php foreach($categories as $category): ?>
                        <a href="<?php echo SITE_URL; ?>/resources.php?category=<?php echo $category['slug']; ?>" 
                           class="list-group-item list-group-item-action <?php echo $category_filter == $category['slug'] ? 'active' : ''; ?>">
                            <i class="fas fa-folder"></i> <?php echo $category['name_en']; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Resources Grid -->
            <div class="col-lg-9">
                <?php if(count($resources) > 0): ?>
                <div class="row g-4">
                    <?php foreach($resources as $resource): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm hover-shadow transition">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <?php
                                    $extension = strtolower(pathinfo($resource['file_name'], PATHINFO_EXTENSION));
                                    $icon_class = 'fa-file';
                                    $icon_color = 'text-secondary';
                                    
                                    if($extension == 'pdf') {
                                        $icon_class = 'fa-file-pdf';
                                        $icon_color = 'text-danger';
                                    } elseif(in_array($extension, ['doc', 'docx'])) {
                                        $icon_class = 'fa-file-word';
                                        $icon_color = 'text-primary';
                                    } elseif(in_array($extension, ['xls', 'xlsx'])) {
                                        $icon_class = 'fa-file-excel';
                                        $icon_color = 'text-success';
                                    }
                                    ?>
                                    <i class="fas <?php echo $icon_class; ?> fa-4x <?php echo $icon_color; ?>"></i>
                                </div>
                                
                                <h6 class="card-title fw-bold"><?php echo $resource['title_en']; ?></h6>
                                
                                <p class="card-text small text-muted">
                                    <?php echo substr($resource['description_en'], 0, 80); ?>
                                    <?php echo strlen($resource['description_en']) > 80 ? '...' : ''; ?>
                                </p>
                                
                                <div class="mb-3">
                                    <span class="badge bg-primary"><?php echo $resource['category_name']; ?></span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                                    <span><i class="fas fa-download"></i> <?php echo $resource['downloads_count']; ?></span>
                                    <span><i class="fas fa-file"></i> <?php echo formatFileSize($resource['file_size']); ?></span>
                                </div>
                                
                                <a href="<?php echo SITE_URL; ?>/download.php?id=<?php echo $resource['id']; ?>" 
                                   class="btn btn-primary w-100">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i>
                    No resources found in this category.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>