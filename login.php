<?php
session_start();
require_once 'config/db.php';

// Set charset
$conn->set_charset("utf8mb4");

// Nếu đã đăng nhập thì chuyển hướng
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 1) {
        header("Location: admin/index_dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = '';

// XỬ LÝ ĐĂNG NHẬP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // demo: mật khẩu thường

    if ($email === '' || $password === '') {
        $error = "Vui lòng nhập đầy đủ Email và Mật khẩu!";
    } else {

        // Prepared Statement (chuẩn & an toàn)
        $stmt = $conn->prepare("
            SELECT user_id, fullname, email, password, role, status 
            FROM users 
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Kiểm tra trạng thái tài khoản
            if ($user['status'] == 0) {
                $error = "Tài khoản của bạn đã bị khóa!";
            } else {
                // Lưu session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Điều hướng theo role
                if ($user['role'] == 1) {
                    header("Location: admin/index_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            }
        } else {
            $error = "Email hoặc Mật khẩu không chính xác!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Mobile Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-card {
            width: 400px;
            padding: 30px;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center mb-4 fw-bold text-primary">ĐĂNG NHẬP</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center p-2 mb-3">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@gmail.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">Đăng nhập</button>
        </div>

        <hr>

        <div class="text-center">
            <a href="register.php" class="text-decoration-none">
                Chưa có tài khoản? Đăng ký ngay
            </a>
        </div>

        <div class="text-center mt-2">
            <a href="index.php" class="text-secondary small">
                &larr; Quay về trang chủ
            </a>
        </div>
    </form>
</div>

</body>
</html>
