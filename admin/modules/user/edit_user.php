<?php
$hideSidebar = true;
require_once '../../../config/db.php';
include '../../includes/header.php';


$conn->set_charset("utf8mb4");

// ===============================
// KIỂM TRA ĐĂNG NHẬP & QUYỀN ADMIN
// ===============================
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../../../login.php");
    exit();
}

// ===============================
// KIỂM TRA ID
// ===============================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: user_index.php");
    exit();
}

$id = (int)$_GET['id'];

// ===============================
// LẤY THÔNG TIN USER (PREPARED)
// ===============================
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "<div class='alert alert-danger m-3'>Người dùng không tồn tại!</div>";
    include '../../includes/footer.php';
    exit();
}

// ===============================
// XỬ LÝ CẬP NHẬT
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname = trim($_POST['fullname']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $password = trim($_POST['password']);

    // Giá trị role & status gửi ngầm (khi select bị disabled)
    $role   = ($id == $_SESSION['user_id']) ? $user['role']   : (int)$_POST['role'];
    $status = ($id == $_SESSION['user_id']) ? $user['status'] : (int)$_POST['status'];

    if (!in_array($role, [0, 1]) || !in_array($status, [0, 1])) {
        echo "<script>alert('Giá trị role hoặc trạng thái không hợp lệ');</script>";
    } else {

        $sql = "UPDATE users SET fullname=?, phone=?, address=?, role=?, status=?";
        $params = [$fullname, $phone, $address, $role, $status];
        $types  = "sssii";

        // Nếu đổi mật khẩu
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql .= ", password=?";
            $params[] = $hash;
            $types .= "s";
        }

        $sql .= " WHERE user_id=?";
        $params[] = $id;
        $types .= "i";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            echo "<script>alert('Cập nhật thành công!');location.href='user_index.php';</script>";
            exit();
        } else {
            echo "<script>alert('Lỗi hệ thống!');</script>";
        }
    }
}
?>

<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
        <h3 class="fw-bold mb-0">Cập nhật thông tin người dùng</h3>
        <a href="user_index.php" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST">

                <h6 class="text-uppercase text-muted fw-bold mb-3 small">Tài khoản</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input class="form-control bg-light"
                               value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Mật khẩu mới</label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Để trống nếu không đổi">
                    </div>
                </div>

                <h6 class="text-uppercase text-muted fw-bold mb-3 small mt-3">Thông tin cá nhân</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Họ tên</label>
                        <input type="text" name="fullname"
                               class="form-control"
                               value="<?= htmlspecialchars($user['fullname']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Số điện thoại</label>
                        <input type="text" name="phone"
                               class="form-control"
                               value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Địa chỉ</label>
                        <input type="text" name="address"
                               class="form-control"
                               value="<?= htmlspecialchars($user['address']) ?>">
                    </div>
                </div>

                <h6 class="text-uppercase text-muted fw-bold mb-3 small mt-3">Phân quyền</h6>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label>Role</label>
                        <select name="role" class="form-select"
                                <?= ($id == $_SESSION['user_id']) ? 'disabled' : '' ?>>
                            <option value="0" <?= $user['role']==0?'selected':'' ?>>Khách hàng</option>
                            <option value="1" <?= $user['role']==1?'selected':'' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label>Trạng thái</label>
                        <select name="status" class="form-select"
                                <?= ($id == $_SESSION['user_id']) ? 'disabled' : '' ?>>
                            <option value="1" <?= $user['status']==1?'selected':'' ?>>Hoạt động</option>
                            <option value="0" <?= $user['status']==0?'selected':'' ?>>Khóa</option>
                        </select>
                    </div>
                </div>

                <div class="text-end border-top pt-3">
                    <a href="user_index.php" class="btn btn-light me-2">Hủy</a>
                    <button class="btn btn-warning fw-bold">
                        <i class="fa-solid fa-save me-1"></i> Cập nhật
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
