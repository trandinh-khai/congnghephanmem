<?php
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = trim($_POST['fullname'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // =======================
    // VALIDATE
    // =======================
    $email = strtolower(trim($_POST['email'] ?? ''));

if ($fullname === '' || $email === '' || $password === '' || $confirm_password === '') {
    $error = "Vui lòng nhập đầy đủ thông tin!";
}
elseif ($password !== $confirm_password) {
    $error = "Mật khẩu nhập lại không khớp!";
}
elseif (strlen($password) < 4) {
    $error = "Mật khẩu tối thiểu 4 ký tự!";
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Email không đúng định dạng!";
}
else {
    // ===== TÁCH EMAIL =====
    [$local, $domain] = explode('@', $email, 2);

    // ❌ local-part bắt đầu hoặc kết thúc bằng dấu .
    if ($local[0] === '.' || substr($local, -1) === '.') {
        $error = "Email không hợp lệ (không được bắt đầu/kết thúc bằng dấu chấm)";
    }
    // ❌ có 2 dấu chấm liên tiếp
    elseif (strpos($local, '..') !== false) {
        $error = "Email không hợp lệ (không được có 2 dấu chấm liên tiếp)";
    }
    // ❌ domain không đúng
    elseif (!in_array($domain, ['gmail.com', 'yahoo.com', 'outlook.com'])) {
        $error = "Email không hợp lệ";
    }
    else {
        // ===== KIỂM TRA EMAIL TRÙNG =====
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email này đã được sử dụng!";
        } else {
            // ===== INSERT USER =====
            $password_hash = password_hash($password, PASSWORD_BCRYPT);


            $stmt = $conn->prepare("
                INSERT INTO users (fullname, email, phone, password, role, status)
                VALUES (?, ?, ?, ?, 0, 1)
            ");
            $stmt->bind_param("ssss", $fullname, $email, $phone, $password_hash);
            $stmt->execute();

            $success = "Đăng ký thành công! Đang chuyển hướng...";
            echo "<script>
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 2000);
            </script>";
        }
        $stmt->close();
    }
}

}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0 fw-bold text-uppercase">Đăng Ký Tài Khoản</h4>
                </div>

                <div class="card-body p-4">

                    <?php if ($error): ?>
                        <div class="alert alert-danger text-center">
                            <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success text-center">
                            <i class="fa-solid fa-check-circle"></i> <?= $success ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input type="text" name="fullname" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Mật khẩu</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Nhập lại mật khẩu</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Đăng Ký Ngay
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light text-center py-3">
                    Bạn đã có tài khoản?
                    <a href="login.php" class="text-decoration-none fw-bold">
                        Đăng nhập tại đây
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
