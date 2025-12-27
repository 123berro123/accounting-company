<?php
require_once '../../config/config.php';

// Check if user is logged in
if(!isLoggedIn()) {
    redirect('/admin-panel/login.php');
}

// Get all subscribers
$stmt = $pdo->query("SELECT email, status, subscribed_at, unsubscribed_at FROM subscribers ORDER BY subscribed_at DESC");
$subscribers = $stmt->fetchAll();

// Set headers for CSV download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=subscribers_' . date('Y-m-d') . '.csv');

// Create output stream
$output = fopen('php://output', 'w');

// Add BOM for Excel UTF-8 compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add CSV headers
fputcsv($output, ['Email', 'Status', 'Subscribed Date', 'Unsubscribed Date']);

// Add data
foreach($subscribers as $subscriber) {
    fputcsv($output, [
        $subscriber['email'],
        ucfirst($subscriber['status']),
        date('Y-m-d H:i:s', strtotime($subscriber['subscribed_at'])),
        $subscriber['unsubscribed_at'] ? date('Y-m-d H:i:s', strtotime($subscriber['unsubscribed_at'])) : 'N/A'
    ]);
}

fclose($output);
exit;
?>