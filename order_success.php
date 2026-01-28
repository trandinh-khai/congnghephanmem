<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';

// Kiểm tra tham số
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['id']);
$conn->set_charset("utf8mb4");

// =======================
// LẤY THÔNG TIN ĐƠN HÀNG
// =======================
if (isset($_SESSION['role']) && $_SESSION['role'] == 1) {
    // Admin: xem mọi đơn
    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $order_id);
} else {
    // User: chỉ xem đơn của mình
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
}

$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die("❌ Đơn hàng không tồn tại hoặc bạn không có quyền truy cập.");
}

// =======================
// CẤU HÌNH NGÂN HÀNG
// =======================
$ngan_hang = "MB";
$so_tk = "0394316963";
$chu_tk = "NGUYEN VAN NGOC HOAN";

$so_tien = $order['final_money'];
$noi_dung = "THANHTOAN DH" . $order_id;

// QR VietQR
$link_qr = "https://img.vietqr.io/image/$ngan_hang-$so_tk-compact.jpg"
         . "?amount=$so_tien&addInfo=$noi_dung&accountName=$chu_tk";
?>

<div class="container py-5 text-center">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 600px;">
        <div class="card-body p-5">

            <div class="mb-4 text-success">
                <i class="fa-solid fa-circle-check fa-5x"></i>
            </div>

            <h2 class="fw-bold text-success">ĐẶT HÀNG THÀNH CÔNG!</h2>
            <p class="lead">
                Mã đơn hàng của bạn: <strong>#<?= $order_id ?></strong>
            </p>

            <hr class="my-4">

            <?php if ($order['payment_method'] === 'BANK'): ?>
                <div class="bg-light p-3 rounded border">
                    <h5 class="fw-bold mb-3 text-primary">QUÉT MÃ ĐỂ THANH TOÁN</h5>

                    <img src="<?= $link_qr ?>" alt="QR Code"
                         class="img-fluid mb-3 border" style="width: 300px;">

                    <div class="text-start d-inline-block">
                        <p class="mb-1">
                            Số tiền:
                            <strong class="text-danger fs-5">
                                <?= number_format($so_tien, 0, ',', '.') ?> đ
                            </strong>
                        </p>
                        <p class="mb-1">Ngân hàng: <strong><?= $ngan_hang ?></strong></p>
                        <p class="mb-1">Số tài khoản: <strong><?= $so_tk ?></strong></p>
                        <p class="mb-1">Chủ tài khoản: <strong><?= $chu_tk ?></strong></p>
                        <p class="mb-0">
                            Nội dung:
                            <strong class="text-primary"><?= $noi_dung ?></strong>
                        </p>
                    </div>

                    <p class="mt-3 text-muted small fst-italic">
                        * Vui lòng chuyển khoản đúng số tiền và nội dung.<br>
                        * Đơn hàng sẽ được xử lý sau khi shop nhận được tiền.
                    </p>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    Bạn đã chọn thanh toán khi nhận hàng (COD).<br>
                    Vui lòng chuẩn bị số tiền
                    <strong><?= number_format($so_tien, 0, ',', '.') ?> đ</strong>
                    khi shipper giao tới.
                </div>
            <?php endif; ?>

            <div class="mt-4">
                <a href="index.php" class="btn btn-primary btn-lg px-5">
                    Tiếp tục mua sắm
                </a>
                <a href="profile.php" class="btn btn-outline-secondary btn-lg px-5">
                    Xem lịch sử đơn
                </a>
            </div>

        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
