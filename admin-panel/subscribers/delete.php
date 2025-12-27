<?php
require_once '../../config/config.php';

$id = $_GET['id'] ?? 0;

if(!$id) {
    redirect('/admin-panel/subscribers/index.php');
}

// Get subscriber email
$stmt = $pdo->prepare("SELECT email FROM subscribers WHERE id = ?");
$stmt->execute([$id]);
$subscriber = $stmt->fetch();

if(!$subscriber) {
    setMessage("Subscriber not found", 'error');
    redirect('/admin-panel/subscribers/index.php');
}

// Delete subscriber
$stmt = $pdo->prepare("DELETE FROM subscribers WHERE id = ?");
if($stmt->execute([$id])) {
    setMessage("Subscriber '{$subscriber['email']}' deleted successfully!", 'success');
} else {
    setMessage("Error deleting subscriber. Please try again.", 'error');
}

redirect('/admin-panel/subscribers/index.php');
?>