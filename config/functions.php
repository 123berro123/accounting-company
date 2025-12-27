<?php
// تنظيف المدخلات
function clean($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// إعادة توجيه
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

// عرض رسالة
function setMessage($message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function showMessage() {
    if(isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'success';
        $class = $type == 'success' ? 'alert-success' : 'alert-danger';
        echo '<div class="alert ' . $class . '">' . $_SESSION['message'] . '</div>';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

// فحص تسجيل الدخول
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// الحصول على المستخدم الحالي
function getCurrentUser() {
    global $pdo;
    if(isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    }
    return null;
}

// الحصول على إعداد
function getSetting($key) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : '';
}

// تحويل حجم الملف
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>