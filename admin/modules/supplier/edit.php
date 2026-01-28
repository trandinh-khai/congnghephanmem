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
   KIỂM TRA ID NHÀ CUNG CẤP
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Thiếu hoặc sai ID nhà cung cấp");
}

$supplier_id = (int)$_GET['id'];

/* ===============================
   INCLUDE GIAO DIỆN
================================ */
include '../../includes/header.php';

/* ===============================
   LẤY THÔNG TIN NHÀ CUNG CẤP
================================ */
$stmt = $conn->prepare(
    "SELECT * FROM suppliers WHERE supplier_id = ?"
);
$stmt->bind_param("i", $supplier_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Không tìm thấy nhà cung cấp");
}

$supplier = $result->fetch_assoc();

/* ===============================
   XỬ LÝ CẬP NHẬT
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $email   = trim($_POST['email']);
    $address = trim($_POST['address']);

    if ($name === '') {
        $error = "Tên nhà cung cấp không được để trống";
    } else {
        $stmt = $conn->prepare(
            "UPDATE suppliers 
             SET name = ?, phone = ?, email = ?, address = ?
             WHERE supplier_id = ?"
        );
        $stmt->bind_param("ssssi", $name, $phone, $email, $address, $supplier_id);
        $stmt->execute();

        header("Location: index_lier.php");
        exit();
    }
}
?>

<div class="container-fluid mt-4">
    <h4 class="mb-4">Sửa nhà cung cấp</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4" style="max-width: 600px;">
        <div class="mb-3">
            <label class="form-label">Tên nhà cung cấp</label>
            <input type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($supplier['name']) ?>"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone"
                   class="form-control"
                   value="<?= htmlspecialchars($supplier['phone']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email"
                   class="form-control"
                   value="<?= htmlspecialchars($supplier['email']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <textarea name="address"
                      class="form-control"
                      rows="3"><?= htmlspecialchars($supplier['address']) ?></textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">Lưu thay đổi</button>
            <a href="index_lier.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
