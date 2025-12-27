<?php
require_once '../../config/config.php';
$pageTitle = 'Manage Resources';

// Get filter
$category_filter = $_GET['category'] ?? '';

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY display_order");
$categories = $stmt->fetchAll();

// Get resources with category filter
if($category_filter) {
    $stmt = $pdo->prepare("SELECT r.*, c.name_en as category_name 
                          FROM resources r 
                          LEFT JOIN categories c ON r.category_id = c.id 
                          WHERE r.category_id = ?
                          ORDER BY r.created_at DESC");
    $stmt->execute([$category_filter]);
} else {
    $stmt = $pdo->query("SELECT r.*, c.name_en as category_name 
                        FROM resources r 
                        LEFT JOIN categories c ON r.category_id = c.id 
                        ORDER BY r.created_at DESC");
}
$resources = $stmt->fetchAll();

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Manage Resources</h1>
        <p class="text-muted mb-0">Upload and manage downloadable files</p>
    </div>
    <a href="upload.php" class="btn btn-primary">
        <i class="fas fa-upload me-2"></i>Upload New Resource
    </a>
</div>

<?php showMessage(); ?>

<!-- Filter & Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" action="" class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label">Filter by Category</label>
                        <select name="category" class="form-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" 
                                    <?php echo $category_filter == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo $category['name_en']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <?php if($category_filter): ?>
                        <a href="index.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-times me-2"></i>Clear Filter
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow-sm bg-primary text-white">
            <div class="card-body text-center">
                <h2 class="mb-0"><?php echo count($resources); ?></h2>
                <p class="mb-0">Total Resources</p>
            </div>
        </div>
    </div>
</div>

<!-- Resources Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <?php if(count($resources) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>File Name</th>
                        <th width="150">Category</th>
                        <th width="100">Type</th>
                        <th width="100">Size</th>
                        <th width="100">Downloads</th>
                        <th width="120">Status</th>
                        <th width="180" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($resources as $index => $resource): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td>
                            <div class="d-flex align-items-center">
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
                                <i class="fas <?php echo $icon_class; ?> <?php echo $icon_color; ?> fa-2x me-3"></i>
                                <div>
                                    <strong><?php echo $resource['title_en']; ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo $resource['file_name']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info"><?php echo $resource['category_name'] ?? 'N/A'; ?></span>
                        </td>
                        <td>
                            <span class="badge bg-secondary"><?php echo strtoupper($extension); ?></span>
                        </td>
                        <td>
                            <small class="text-muted"><?php echo formatFileSize($resource['file_size']); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-primary"><?php echo $resource['downloads_count']; ?></span>
                        </td>
                        <td>
                            <?php if($resource['is_active']): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo UPLOAD_URL . 'resources/' . $resource['file_name']; ?>" 
                                   target="_blank"
                                   class="btn btn-outline-info"
                                   data-bs-toggle="tooltip" 
                                   title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="edit.php?id=<?php echo $resource['id']; ?>" 
                                   class="btn btn-outline-primary"
                                   data-bs-toggle="tooltip" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $resource['id']; ?>" 
                                   class="btn btn-outline-danger delete-btn"
                                   data-bs-toggle="tooltip" 
                                   title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>No resources found</p>
            <a href="upload.php" class="btn btn-primary mt-3">
                <i class="fas fa-upload me-2"></i>Upload Your First Resource
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>