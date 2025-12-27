<?php
require_once '../../config/config.php';
$pageTitle = 'Upload Resource';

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
    
    // Validation
    if(empty($title_en)) $errors[] = "English title is required";
    if(empty($title_ar)) $errors[] = "Arabic title is required";
    if($category_id == 0) $errors[] = "Please select a category";
    
    // Debug file upload
    if(!isset($_FILES['resource_file'])) {
        $errors[] = "No file was uploaded (FILES array empty)";
    } elseif($_FILES['resource_file']['error'] != 0) {
        switch($_FILES['resource_file']['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $errors[] = "File is too large";
                break;
            case UPLOAD_ERR_PARTIAL:
                $errors[] = "File was only partially uploaded";
                break;
            case UPLOAD_ERR_NO_FILE:
                $errors[] = "No file was selected";
                break;
            default:
                $errors[] = "File upload error (code: " . $_FILES['resource_file']['error'] . ")";
        }
    } else {
        // File uploaded successfully, validate it
        $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
        $file_info = pathinfo($_FILES['resource_file']['name']);
        $extension = strtolower($file_info['extension']);
        
        if(!in_array($extension, $allowed)) {
            $errors[] = "Only PDF, Word, and Excel files are allowed";
        } else {
            $max_size = 20 * 1024 * 1024; // 20MB
            if($_FILES['resource_file']['size'] > $max_size) {
                $errors[] = "File size must be less than 20MB";
            }
        }
    }
    
    if(empty($errors)) {
        // Create upload directory if it doesn't exist
        $upload_dir = UPLOAD_DIR . 'resources/';
        if(!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate unique filename
        $original_name = $file_info['filename'];
        $file_name = time() . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $original_name) . '.' . $extension;
        $file_path = $upload_dir . $file_name;
        
        if(move_uploaded_file($_FILES['resource_file']['tmp_name'], $file_path)) {
            $file_size = filesize($file_path);
            
            $stmt = $pdo->prepare("INSERT INTO resources 
                                  (title_en, title_ar, description_en, description_ar, file_name, file_path, file_type, file_size, category_id, is_active) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            if($stmt->execute([$title_en, $title_ar, $description_en, $description_ar, $file_name, 'resources/' . $file_name, $extension, $file_size, $category_id, $is_active])) {
                setMessage("Resource uploaded successfully!", 'success');
                redirect('/admin-panel/resources/index.php');
            } else {
                unlink($file_path); // Delete uploaded file
                $errors[] = "Error saving resource. Please try again.";
            }
        } else {
            $errors[] = "Error moving uploaded file. Please check folder permissions.";
        }
    }
}

include '../includes/header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Upload New Resource</h1>
        <p class="text-muted mb-0">Add a downloadable file to the resource library</p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Resources
    </a>
</div>

<?php if(!empty($errors)): ?>
<div class="alert alert-danger">
    <strong>Upload Failed:</strong>
    <ul class="mb-0">
        <?php foreach($errors as $error): ?>
        <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Form -->
<form method="POST" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- File Upload -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-cloud-upload-alt text-primary me-2"></i>
                        Upload File *
                    </h5>
                </div>
                <div class="card-body">
                    <input type="file" 
                           name="resource_file" 
                           id="resource_file"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.xls,.xlsx"
                           required>
                    <small class="text-muted d-block mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Accepted: PDF, Word, Excel | Max size: 20MB
                    </small>
                    
                    <!-- File Preview -->
                    <div id="filePreview" class="mt-3" style="display: none;">
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>File selected:</strong>
                            <span id="fileName"></span>
                            <br>
                            <small>Size: <span id="fileSize"></span></small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Resource Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Resource Information</h5>
                </div>
                <div class="card-body">
                    <!-- English Title -->
                    <div class="mb-3">
                        <label class="form-label">English Title *</label>
                        <input type="text" 
                               name="title_en" 
                               class="form-control" 
                               value="<?php echo $_POST['title_en'] ?? ''; ?>"
                               placeholder="e.g., Income Tax Guide 2024"
                               required>
                    </div>
                    
                    <!-- Arabic Title -->
                    <div class="mb-3">
                        <label class="form-label">Arabic Title *</label>
                        <input type="text" 
                               name="title_ar" 
                               class="form-control" 
                               value="<?php echo $_POST['title_ar'] ?? ''; ?>"
                               placeholder="مثلاً: دليل ضريبة الدخل 2024"
                               required>
                    </div>
                    
                    <!-- English Description -->
                    <div class="mb-3">
                        <label class="form-label">English Description</label>
                        <textarea name="description_en" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Brief description of the resource..."><?php echo $_POST['description_en'] ?? ''; ?></textarea>
                    </div>
                    
                    <!-- Arabic Description -->
                    <div class="mb-3">
                        <label class="form-label">Arabic Description</label>
                        <textarea name="description_ar" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="وصف مختصر للملف..."><?php echo $_POST['description_ar'] ?? ''; ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Category & Settings -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Category & Settings</h5>
                </div>
                <div class="card-body">
                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"
                                    <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                <?php echo $category['name_en']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Active Status -->
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_active" 
                                   id="is_active"
                                   <?php echo (isset($_POST['is_active']) || !isset($_POST['title_en'])) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                Active (visible on website)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Allowed Files Info -->
            <div class="card shadow-sm mb-4 bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        Allowed File Types
                    </h6>
                    <ul class="list-unstyled mb-0 small">
                        <li class="mb-2">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            PDF Documents (.pdf)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-file-word text-primary me-2"></i>
                            Word Documents (.doc, .docx)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-file-excel text-success me-2"></i>
                            Excel Spreadsheets (.xls, .xlsx)
                        </li>
                    </ul>
                    <hr>
                    <p class="small text-muted mb-0">
                        <strong>Maximum file size:</strong> 20 MB
                    </p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-upload me-2"></i>Upload Resource
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary w-100">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// File preview
document.getElementById('resource_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    
    if(file) {
        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
});
</script>

<?php include '../includes/footer.php'; ?>