<?php
require_once 'config/config.php';

// Get resource ID
$id = $_GET['id'] ?? 0;

if(!$id) {
    die("Invalid resource ID");
}

// Get resource
$stmt = $pdo->prepare("SELECT * FROM resources WHERE id = ? AND is_active = 1");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if(!$resource) {
    die("Resource not found or inactive");
}

// Update download count
$stmt = $pdo->prepare("UPDATE resources SET downloads_count = downloads_count + 1 WHERE id = ?");
$stmt->execute([$id]);

// Construct file path - FIX HERE
$file_path = UPLOAD_DIR . 'resources/' . $resource['file_name'];

// Debug: Show the path (REMOVE THIS AFTER TESTING)
// echo "Looking for file at: " . $file_path . "<br>";
// echo "File exists: " . (file_exists($file_path) ? 'YES' : 'NO') . "<br>";
// die();

if(!file_exists($file_path)) {
    die("File not found on server. Path: " . $file_path);
}

// Force download
header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $resource['file_name'] . '"');
header('Content-Length: ' . filesize($file_path));
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate');

// Clear output buffer
if(ob_get_level()) {
    ob_end_clean();
}

// Read file
readfile($file_path);
exit;
?>