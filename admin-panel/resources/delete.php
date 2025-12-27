<?php
require_once '../../config/config.php';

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

// Delete file from server
if(file_exists(UPLOAD_DIR . $resource['file_path'])) {
    unlink(UPLOAD_DIR . $resource['file_path']);
}

// Delete from database
$stmt = $pdo->prepare("DELETE FROM resources WHERE id = ?");
if($stmt->execute([$id])) {
    setMessage("Resource '{$resource['title_en']}' deleted successfully!", 'success');
} else {
    setMessage("Error deleting resource. Please try again.", 'error');
}

redirect('/admin-panel/resources/index.php');
?>