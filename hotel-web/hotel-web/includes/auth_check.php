<?php
// Phiên đăng nhập + kiểm tra quyền. Không có thẻ đóng PHP: ký tự thừa sau nó sẽ làm hỏng cookie và chuyển trang.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/**
 * Đường dẫn từ trang hiện tại về thư mục gốc web: trang trong admin/ hoặc auth/ phải lùi 1 cấp.
 */
function app_base() {
    return in_array(basename(dirname($_SERVER['SCRIPT_FILENAME'])), ['admin', 'auth'], true) ? '../' : '';
}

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
 * @param string|null $redirect_url URL chuyển hướng (mặc định: trang đăng nhập)
 */
function requireLogin($redirect_url = null) {
    if (!isLoggedIn()) {
        header('Location: ' . ($redirect_url ?? app_base() . 'auth/login.php'));
        exit();
    }
}

/**
 * Chuyển hướng nếu không phải admin
 * @param string|null $redirect_url URL chuyển hướng (mặc định: trang chủ)
 */
function requireAdmin($redirect_url = null) {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . ($redirect_url ?? app_base() . 'index.php'));
        exit();
    }
}
