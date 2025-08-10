<?php
session_start();

/**
 * Kiểm tra xem user đã đăng nhập chưa
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Kiểm tra xem user có phải admin không
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['user_role_id']) && $_SESSION['user_role_id'] == 1;
}

/**
 * Lấy thông tin user hiện tại
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'account' => $_SESSION['user_account'],
        'role' => $_SESSION['user_role'],
        'role_id' => $_SESSION['user_role_id']
    ];
}

/**
 * Chuyển hướng nếu chưa đăng nhập
 * @param string $redirect_url URL chuyển hướng
 */
function requireLogin($redirect_url = 'auth/login.php') {
    if (!isLoggedIn()) {
        header('Location: ' . $redirect_url);
        exit();
    }
}

/**
 * Chuyển hướng nếu không phải admin
 * @param string $redirect_url URL chuyển hướng
 */
function requireAdmin($redirect_url = '../index.php') {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . $redirect_url);
        exit();
    }
}
?> 