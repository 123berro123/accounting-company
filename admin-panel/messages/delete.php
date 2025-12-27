<?php
require_once '../../config/config.php';

$id = $_GET['id'] ?? 0;

if(!$id) {
    redirect('/admin-panel/messages/index.php');
}

// Get message name
$stmt = $pdo->prepare("SELECT name, email FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);
$message = $stmt->fetch();

if(!$message) {
    setMessage("Message not found", 'error');
    redirect('/admin-panel/messages/index.php');
}

// Delete message
$stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
if($stmt->execute([$id])) {
    setMessage("Message from {$message['name']} ({$message['email']}) deleted successfully!", 'success');
} else {
    setMessage("Error deleting message. Please try again.", 'error');
}

redirect('/admin-panel/messages/index.php');
?>