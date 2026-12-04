<?php
// Đăng nhập bằng tên tài khoản + mật khẩu (mật khẩu lưu dạng hash).
require_once '../config/database.php';
require_once '../includes/layout.php';

if (isLoggedIn()) {
    header('Location: ../index.php');
    exit();
}

$errors = [];
$nameAccount = trim($_POST['nameAccount'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($nameAccount === '') {
        $errors['nameAccount'] = 'Nhập tên tài khoản.';
    }
    if ($password === '') {
        $errors['password'] = 'Nhập mật khẩu.';
    }

    if (!$errors) {
        $user = getDB()->fetchOne(
            "SELECT u.*, r.RoleName FROM User u LEFT JOIN Role r ON u.RoleID = r.RoleID WHERE u.NameAccount = ?",
            [$nameAccount]
        );
        if ($user && password_verify($password, $user['Password'])) {
            // Đổi mã phiên sau khi đăng nhập để chống chiếm phiên (session fixation)
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['UserID'];
            $_SESSION['user_name'] = $user['FullName'];
            $_SESSION['user_account'] = $user['NameAccount'];
            $_SESSION['user_role'] = $user['RoleName'];
            $_SESSION['user_role_id'] = $user['RoleID'];
            header('Location: ../index.php');
            exit();
        }
        $errors['form'] = 'Tên tài khoản hoặc mật khẩu không đúng.';
    }
}

layout_head('Đăng nhập');
?>
<div class="auth-wrap">
    <div class="auth-card surface surface-pad">
        <span class="eyebrow">Chào mừng trở lại</span>
        <h1>Đăng nhập</h1>
        <p class="text-muted mb-4">Đăng nhập để đặt phòng và theo dõi đơn của bạn.</p>

        <?php if (isset($_GET['registered'])): ?><?= alert_box('success', 'Tạo tài khoản thành công. Mời bạn đăng nhập.') ?><?php endif; ?>
        <?php if (isset($errors['form'])): ?><?= alert_box('danger', $errors['form']) ?><?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label for="nameAccount" class="form-label">Tên tài khoản</label>
                <input type="text" class="form-control<?= invalid($errors, 'nameAccount') ?>" id="nameAccount" name="nameAccount" value="<?= e($nameAccount) ?>" autocomplete="username" required autofocus>
                <?= field_error($errors, 'nameAccount') ?>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Mật khẩu</label>
                <div class="input-group has-validation">
                    <input type="password" class="form-control<?= invalid($errors, 'password') ?>" id="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="btn btn-toggle" data-toggle-password="password" aria-label="Hiện mật khẩu" aria-pressed="false"><i class="fa-solid fa-eye" aria-hidden="true"></i></button>
                </div>
                <?= field_error($errors, 'password') ?>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Đăng nhập</button>
        </form>
        <p class="auth-switch">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
    </div>
</div>
<?php layout_foot(); ?>
