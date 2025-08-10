<?php
require_once '../config/database.php';

session_start();

// Nếu đã đăng nhập thì chuyển về trang chủ
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nameAccount = trim($_POST['nameAccount'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($nameAccount)) {
        $errors[] = "Tên tài khoản không được để trống";
    }

    if (empty($password)) {
        $errors[] = "Mật khẩu không được để trống";
    }

    // Nếu không có lỗi thì đăng nhập
    if (empty($errors)) {
        try {
            $db = getDB();
            
            // Tìm user theo NameAccount
            $user = $db->fetchOne(
                "SELECT u.*, r.RoleName FROM User u 
                 LEFT JOIN Role r ON u.RoleID = r.RoleID 
                 WHERE u.NameAccount = ?", 
                [$nameAccount]
            );

            if ($user && password_verify($password, $user['Password'])) {
                // Đăng nhập thành công
                $_SESSION['user_id'] = $user['UserID'];
                $_SESSION['user_name'] = $user['FullName'];
                $_SESSION['user_account'] = $user['NameAccount'];
                $_SESSION['user_role'] = $user['RoleName'];
                $_SESSION['user_role_id'] = $user['RoleID'];

                // Chuyển hướng về trang chủ
                header('Location: ../index.php');
                exit();
            } else {
                $errors[] = "Tên tài khoản hoặc mật khẩu không đúng";
            }
        } catch (Exception $e) {
            $errors[] = "Lỗi đăng nhập: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-body {
            padding: 40px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h2><i class="fas fa-sign-in-alt"></i> Đăng Nhập</h2>
            <p class="mb-0">Đăng nhập để sử dụng dịch vụ</p>
        </div>
        
        <div class="login-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="nameAccount" class="form-label">Tên tài khoản</label>
                    <input type="text" class="form-control" id="nameAccount" name="nameAccount" 
                           value="<?php echo htmlspecialchars($_POST['nameAccount'] ?? ''); ?>" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" required>
                        <span class="input-group-text" onclick="togglePassword('password')">
                            <i class="fas fa-eye" id="password-icon"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                    <i class="fas fa-sign-in-alt"></i> Đăng Nhập
                </button>

                <div class="text-center">
                    <p class="mb-0">Chưa có tài khoản? 
                        <a href="register.php" class="text-decoration-none">Đăng ký ngay</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + '-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html> 