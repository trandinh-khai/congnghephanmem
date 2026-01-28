<?php
/* ===============================
   KHỞI TẠO + BẢO MẬT
================================ */
if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: /myproject/QL_BanDienThoai/login.php");
    exit();
}

require_once '../../../config/db.php';
$conn->set_charset("utf8mb4");

/* ===============================
   INCLUDE GIAO DIỆN
================================ */
include '../../includes/header.php';


/* ===============================
   XỬ LÝ THÊM NHÀ CUNG CẤP
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '') {
        $error = "Tên nhà cung cấp không được để trống";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO suppliers (name, phone, email, address)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $phone, $email, $address);
        $stmt->execute();

        header("Location: index_lier.php");
        exit();
    }
}
?>

<div class="container-fluid mt-4">
    <h4 class="mb-4">Thêm nhà cung cấp</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4" style="max-width: 600px;">
        <div class="mb-3">
            <label class="form-label">Tên nhà cung cấp</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text"
                   name="phone"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email"
                   name="email"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <textarea name="address"
                      class="form-control"
                      rows="3"></textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-success">Thêm nhà cung cấp</button>
            <a href="index_lier.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
