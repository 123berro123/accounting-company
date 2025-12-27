<?php
// Database configuration
// CHANGE THESE WHEN HOSTING!

if(strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
    // Localhost settings
    $db_host = 'localhost';
    $db_name = 'accounting_company';
    $db_user = 'root';
    $db_pass = '';
} else {
    // Production settings - CHANGE THESE!
    $db_host = 'localhost'; // Usually 'localhost' on shared hosting
    $db_name = 'your_database_name';
    $db_user = 'your_database_user';
    $db_pass = 'STRONG_PASSWORD_HERE';
}

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4", 
        $db_user, 
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false, // Security: Use real prepared statements
        ]
    );
} catch(PDOException $e) {
    // Don't show database errors in production
    if(strpos($_SERVER['HTTP_HOST'], 'localhost') !== false) {
        die("Database Connection Error: " . $e->getMessage());
    } else {
        die("Database connection failed. Please contact administrator.");
    }
}
?>