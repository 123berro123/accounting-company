<?php
// Check if user is logged in
if(!isLoggedIn()) {
    redirect('/admin-panel/login.php');
}

// Get current user
$current_user = getCurrentUser();
?>