<?php
require_once '../../config/config.php';

$id = $_GET['id'] ?? 0;

if(!$id) {
    redirect('/admin-panel/services/index.php');
}

// Get service name
$stmt = $pdo->prepare("SELECT title_en FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if(!$service) {
    setMessage("Service not found", 'error');
    redirect('/admin-panel/services/index.php');
}

// Delete service
$stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
if($stmt->execute([$id])) {
    setMessage("Service '{$service['title_en']}' deleted successfully!", 'success');
} else {
    setMessage("Error deleting service. Please try again.", 'error');
}

redirect('/admin-panel/services/index.php');
?>