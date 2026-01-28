<?php
if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: /myproject/QL_BanDienThoai/login.php");
    exit();
}

require_once '../../../config/db.php';
$conn->set_charset("utf8mb4");

include '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = (int)($_POST['role'] ?? 0);

    if ($fullname === '' || $email === '' || $password === '') {
        $error = "Vui lòng nhập đầy đủ họ tên, email và mật khẩu";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email không đúng định dạng";
    }
    elseif (preg_match('/\.{2,}/', $email)) {
        // chặn 2 dấu chấm liên tiếp
        $error = "Email không hợp lệ (không được chứa 2 dấu chấm liên tiếp)";
    }
    elseif (!preg_match('/^[A-Za-z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com)$/', $email)) {
        // chỉ cho domain phổ biến (tuỳ bạn mở rộng)
        $error = "Chỉ cho phép email Gmail, Yahoo hoặc Outlook";
    }
    else {
        /* ===== KIỂM TRA EMAIL TRÙNG ===== */
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email này đã tồn tại. Vui lòng dùng email khác.";
        } else {

            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $conn->prepare(
                "INSERT INTO users (fullname, email, phone, password, role)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "ssssi",
                $fullname,
                $email,
                $phone,
                $password_hash,
                $role
            );
            $stmt->execute();

            header("Location: user_index.php");
            exit();
        }
    }
}
?>

<div class="container-fluid mt-4">
    <h4 class="mb-4">Thêm thành viên</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4" style="max-width: 600px;">

        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullname" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email (đăng nhập)</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Quyền</label>
            <select name="role" class="form-select">
                <option value="0">Người dùng</option>
                <option value="1">Admin</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-success">Thêm thành viên</button>
            <a href="user_index.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
