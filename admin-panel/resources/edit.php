<?php
require_once '../../config/config.php';
$pageTitle = 'Edit Resource';

$id = $_GET['id'] ?? 0;

if(!$id) {
    redirect('/admin-panel/resources/index.php');
}

// Get resource
$stmt = $pdo->prepare("SELECT * FROM resources WHERE id = ?");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if(!$resource) {
    setMessage("Resource not found", 'error');
    redirect('/admin-panel/resources/index.php');
}

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY display_order");
$categories = $stmt->fetchAll();

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title_en = clean($_POST['title_en']);
    $title_ar = clean($_POST['title_ar']);
    $description_en = clean($_POST['description_en']);
    $description_ar = clean($_POST['description_ar']);
    $category_id = (int)$_POST['category_id'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $file_name = $resource['file_name'];
    $file_path = $resource['file_path'];
    $file_type = $resource['file_type'];
    $file_size = $resource['file_size'];
    
    // Validation
    if(empty($title_en)) $errors[] = "English title is required";
    if(empty($title_ar)) $errors[] = "Arabic title is required";
    if($category_id == 0) $errors[] = "Please select a category";
    
    // Handle new file upload (optional when editing)
    if(isset($_FILES['resource_file']) && $_FILES['resource_file']['error'] == 0) {
        $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $file_info = pathinfo($_FILES['resource_file']['name']);
        $extension = strtolower($file_info['extension']);
        
        if(!in_array($extension, $allowed)) {
            $errors[] = "Only PDF, Word, and Excel files are allowed";
        } else {
            $max_size = 20 * 1024 * 1024; // 20MB
            if($_FILES['resource_file']['size'] > $max_size) {
                $errors[] = "File size must be less than 20MB";
            } else {
                // Delete old file
                if(file_exists(UPLOAD_DIR . $resource['file_path'])) {
                    unlink(UPLOAD_DIR . $resource['file_path']);
                }
                
                // Upload new file
                $upload_dir = UPLOAD_DIR . 'resources/';
                $original_name = $file_info['filename'];
                $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $original_name) . '.' . $extension;
                $new_file_path = $upload_dir . $file_name;
                
                if(move_uploaded_file($_FILES['resource_file']['tmp_name'], $new_file_path)) {
                    $file_path = 'resources/' . $file_name;
                    $file_type = $extension;
                    $file_size = filesize($new_file_path);
                } else {
                    $errors[] = "Error uploading new file";
                }
            }
        }
    }
    
    if(empty($errors)) {
        $stmt = $pdo->prepare("UPDATE resources SET 
                              title_en = ?, title_ar = ?, 
                              description_en = ?, description_ar = ?, 
                              file_name = ?, file_path = ?, file_type = ?, file_size = ?,
                              category_id = ?, is_active = ?
                              WHERE id = ?");
        
        if($stmt->execute([$title_en, $title_ar, $description_en, $description_ar, $file_name, $file_path, $file_type, $file_size, $category_id, $is_active, $id])) {
            setMessage("Resource updated successfully!", 'success');
            redirect('/admin-panel/resources/index.php');
        } else {
            $errors[] = "Error updating resource. Please try again.";
        }
    }
    
    // Keep form data if there are errors
    $resource = array_merge($resource, $_POST);
}

include '../includes/header.php';
?>

<!-- Same structure as upload.php but with these differences: -->

<!-- 1. Show current file info at the top of file upload card -->
<div class="alert alert-info">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-file-<?php echo $resource['file_type'] == 'pdf' ? 'pdf text-danger' : ($resource['file_type'] == 'doc' || $resource['file_type'] == 'docx' ? 'word text-primary' : 'excel text-success'); ?> me-2"></i>
            <strong>Current File:</strong> <?php echo $resource['file_name']; ?>
            <br>
            <small class="text-muted">
                Size: <?php echo formatFileSize($resource['file_size']); ?> | 
                Downloads: <?php echo $resource['downloads_count']; ?>
            </small>
        </div>
        <a href="<?php echo UPLOAD_URL . $resource['file_path']; ?>" 
           target="_blank" 
           class="btn btn-sm btn-outline-primary">
            <i class="fas fa-download me-1"></i>Download
        </a>
    </div>
</div>

<!-- 2. Make file upload optional -->
<div class="file-upload-area">
    <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
    <p class="mb-2"><strong>Upload new file (optional)</strong></p>
    <p class="text-muted small mb-0">Leave empty to keep current file</p>
    <input type="file" 
           name="resource_file" 
           accept=".pdf,.doc,.docx,.xls,.xlsx"
           style="display: none;">
</div>

<!-- 3. Change button text -->
<button type="submit" class="btn btn-primary w-100 mb-2">
    <i class="fas fa-save me-2"></i>Update Resource
</button>

<!-- Rest is same as upload.php -->

<?php include '../includes/footer.php'; ?>