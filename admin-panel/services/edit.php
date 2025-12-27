<?php
require_once '../../config/config.php';
$pageTitle = 'Edit Service';

$id = $_GET['id'] ?? 0;

if(!$id) {
    redirect('/admin-panel/services/index.php');
}

// Get service
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if(!$service) {
    setMessage("Service not found", 'error');
    redirect('/admin-panel/services/index.php');
}

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title_en = clean($_POST['title_en']);
    $title_ar = clean($_POST['title_ar']);
    $short_desc_en = clean($_POST['short_desc_en']);
    $short_desc_ar = clean($_POST['short_desc_ar']);
    $description_en = clean($_POST['description_en']);
    $description_ar = clean($_POST['description_ar']);
    $slug = clean($_POST['slug']);
    $display_order = (int)$_POST['display_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validation
    if(empty($title_en)) $errors[] = "English title is required";
    if(empty($title_ar)) $errors[] = "Arabic title is required";
    if(empty($slug)) $errors[] = "Slug is required";
    
    // Check if slug exists (except current service)
    if(empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM services WHERE slug = ? AND id != ?");
        $stmt->execute([$slug, $id]);
        if($stmt->fetch()) {
            $errors[] = "Slug already exists. Please use a different slug.";
        }
    }
    
    if(empty($errors)) {
        $stmt = $pdo->prepare("UPDATE services SET 
                              title_en = ?, title_ar = ?, 
                              short_desc_en = ?, short_desc_ar = ?, 
                              description_en = ?, description_ar = ?, 
                              slug = ?, display_order = ?, is_active = ?
                              WHERE id = ?");
        
        if($stmt->execute([$title_en, $title_ar, $short_desc_en, $short_desc_ar, $description_en, $description_ar, $slug, $display_order, $is_active, $id])) {
            setMessage("Service updated successfully!", 'success');
            redirect('/admin-panel/services/index.php');
        } else {
            $errors[] = "Error updating service. Please try again.";
        }
    }
    
    // Keep form data if there are errors
    $service = array_merge($service, $_POST);
}

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Edit Service</h1>
        <p class="text-muted mb-0">Update service information</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Services
    </a>
</div>

<?php if(!empty($errors)): ?>
<div class="alert alert-danger">
    <ul class="mb-0">
        <?php foreach($errors as $error): ?>
        <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Form -->
<form method="POST" action="" class="needs-validation" novalidate>
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Service Information</h5>
                </div>
                <div class="card-body">
                    <!-- English Title -->
                    <div class="mb-3">
                        <label class="form-label">English Title *</label>
                        <input type="text" 
                               name="title_en" 
                               class="form-control" 
                               value="<?php echo $service['title_en']; ?>"
                               required>
                    </div>
                    
                    <!-- Arabic Title -->
                    <div class="mb-3">
                        <label class="form-label">Arabic Title *</label>
                        <input type="text" 
                               name="title_ar" 
                               class="form-control" 
                               value="<?php echo $service['title_ar']; ?>"
                               required>
                    </div>
                    
                    <!-- English Short Description -->
                    <div class="mb-3">
                        <label class="form-label">English Short Description</label>
                        <textarea name="short_desc_en" 
                                  class="form-control" 
                                  rows="2"
                                  maxlength="500"><?php echo $service['short_desc_en']; ?></textarea>
                        <small class="text-muted">Maximum 500 characters</small>
                    </div>
                    
                    <!-- Arabic Short Description -->
                    <div class="mb-3">
                        <label class="form-label">Arabic Short Description</label>
                        <textarea name="short_desc_ar" 
                                  class="form-control" 
                                  rows="2"
                                  maxlength="500"><?php echo $service['short_desc_ar']; ?></textarea>
                        <small class="text-muted">Maximum 500 characters</small>
                    </div>
                    
                    <!-- English Full Description -->
                    <div class="mb-3">
                        <label class="form-label">English Full Description</label>
                        <textarea name="description_en" 
                                  class="form-control" 
                                  rows="6"><?php echo $service['description_en']; ?></textarea>
                    </div>
                    
                    <!-- Arabic Full Description -->
                    <div class="mb-3">
                        <label class="form-label">Arabic Full Description</label>
                        <textarea name="description_ar" 
                                  class="form-control" 
                                  rows="6"><?php echo $service['description_ar']; ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Publish Settings -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Settings</h5>
                </div>
                <div class="card-body">
                    <!-- Slug -->
                    <div class="mb-3">
                        <label class="form-label">Slug (URL) *</label>
                        <input type="text" 
                               name="slug" 
                               class="form-control" 
                               value="<?php echo $service['slug']; ?>"
                               required>
                        <small class="text-muted">URL-friendly identifier</small>
                    </div>
                    
                    <!-- Display Order -->
                    <div class="mb-3">
                        <label class="form-label">Display Order</label>
                        <input type="number" 
                               name="display_order" 
                               class="form-control" 
                               value="<?php echo $service['display_order']; ?>"
                               min="0">
                        <small class="text-muted">Lower numbers appear first</small>
                    </div>
                    
                    <!-- Active Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_active" 
                                   id="is_active"
                                   <?php echo $service['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                Active (visible on website)
                            </label>
                        </div>
                    </div>
                    
                    <!-- Meta Info -->
                    <hr>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Created: <?php echo date('M j, Y', strtotime($service['created_at'])); ?>
                    </small>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Update Service
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary w-100">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include '../includes/footer.php'; ?>