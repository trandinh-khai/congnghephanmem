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
   KIỂM TRA ID ĐƠN HÀNG
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Thiếu hoặc sai mã đơn hàng");
}

$order_id = (int)$_GET['id'];

/* ===============================
   INCLUDE GIAO DIỆN
================================ */
include '../../includes/header.php';


/* ===============================
   LẤY THÔNG TIN ĐƠN HÀNG
================================ */
$stmt = $conn->prepare(
    "SELECT * FROM orders WHERE order_id = ?"
);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Không tìm thấy đơn hàng");
}

$order = $result->fetch_assoc();
?>

<!-- ===============================
     NỘI DUNG TRANG
================================ -->
<div class="container-fluid mt-4">

    <h4 class="mb-4">
        Chi tiết đơn hàng
        <span class="badge bg-primary">#<?= $order['order_id'] ?></span>
    </h4>

    <div class="row">
        <!-- THÔNG TIN KHÁCH HÀNG -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header fw-bold">Thông tin khách hàng</div>
                <div class="card-body">
                    <p><strong>Họ tên:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                    <p><strong>SĐT:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                    <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
                    <p><strong>Ghi chú:</strong> <?= nl2br(htmlspecialchars($order['note'])) ?></p>
                </div>
            </div>
        </div>

        <!-- THÔNG TIN ĐƠN HÀNG -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header fw-bold">Thông tin đơn hàng</div>
                <div class="card-body">
                    <p><strong>Ngày đặt:</strong> <?= $order['order_date'] ?></p>
                    <p><strong>Thanh toán:</strong> <?= $order['payment_method'] ?></p>
                    <p><strong>Trạng thái:</strong>
                        <?php
                        switch ($order['status']) {
                            case 1: echo '<span class="badge bg-secondary">Chờ xử lý</span>'; break;
                            case 2: echo '<span class="badge bg-info">Đã xác nhận</span>'; break;
                            case 3: echo '<span class="badge bg-warning text-dark">Đang giao</span>'; break;
                            case 4: echo '<span class="badge bg-success">Hoàn thành</span>'; break;
                            default: echo '<span class="badge bg-dark">Không rõ</span>';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- TỔNG TIỀN -->
    <div class="card mb-4">
        <div class="card-header fw-bold">Thanh toán</div>
        <div class="card-body">
            <p><strong>Tổng tiền:</strong>
                <?= number_format($order['total_money'], 0, ',', '.') ?> ₫
            </p>
            <p><strong>Giảm giá:</strong>
                <?= number_format($order['discount_money'], 0, ',', '.') ?> ₫
            </p>
            <p class="fs-5">
                <strong>Thành tiền:</strong>
                <span class="text-danger">
                    <?= number_format($order['final_money'], 0, ',', '.') ?> ₫
                </span>
            </p>
        </div>
    </div>

    <!-- NÚT QUAY LẠI -->
    <a href="/myproject/QL_BanDienThoai/admin/modules/order/order_index.php"
       class="btn btn-secondary">
        ← Quay lại danh sách
    </a>

</div>

<?php
/* ===============================
   FOOTER
================================ */
include '../../includes/footer.php';
?>
