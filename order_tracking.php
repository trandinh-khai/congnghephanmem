<?php
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

$order = null;
$items = null;
$error = "";

// =======================
// XỬ LÝ TRA CỨU
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['order_id'], $_GET['phone'])) {

    $order_id = intval($_GET['order_id']);
    $phone = trim($_GET['phone']);

    if ($order_id <= 0 || $phone === '') {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } else {

        // Lấy đơn hàng (Prepared Statement)
        $stmt = $conn->prepare("
            SELECT * FROM orders 
            WHERE order_id = ? AND phone = ?
            LIMIT 1
        ");
        $stmt->bind_param("is", $order_id, $phone);
        $stmt->execute();

        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        $stmt->close();

        if ($order) {
            // Lấy chi tiết sản phẩm
            $stmt_items = $conn->prepare("
                SELECT 
                    d.price, d.num, d.total_price,
                    p.name, p.main_image
                FROM order_details d
                JOIN product p ON d.product_id = p.product_id
                WHERE d.order_id = ?
            ");
            $stmt_items->bind_param("i", $order_id);
            $stmt_items->execute();
            $items = $stmt_items->get_result();
            $stmt_items->close();
        } else {
            $error = "❌ Không tìm thấy đơn hàng! Vui lòng kiểm tra lại Mã đơn và Số điện thoại.";
        }
    }
}
?>

<div class="container py-5">
    <h2 class="text-center fw-bold text-uppercase mb-4">Tra cứu đơn hàng</h2>

    <!-- FORM TRA CỨU -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="GET">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mã đơn hàng</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">#</span>
                                <input type="number" name="order_id" class="form-control"
                                       placeholder="VD: 15" required
                                       value="<?= isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : '' ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Số điện thoại đặt hàng</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <input type="text" name="phone" class="form-control"
                                       placeholder="Nhập SĐT của bạn" required
                                       value="<?= isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : '' ?>">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-primary fw-bold">
                                <i class="fa-solid fa-magnifying-glass me-2"></i> KIỂM TRA NGAY
                            </button>
                        </div>
                    </form>

                    <?php if ($error): ?>
                        <div class="alert alert-danger mt-3 mb-0 text-center small">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- KẾT QUẢ -->
    <?php if ($order): ?>
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 d-flex justify-content-between">
                <h5 class="mb-0 fw-bold">ĐƠN HÀNG #<?= $order['order_id'] ?></h5>
                <span class="badge bg-white text-primary">
                    Ngày đặt: <?= date('d/m/Y', strtotime($order['order_date'])) ?>
                </span>
            </div>

            <div class="card-body p-4">

                <!-- TIẾN TRÌNH -->
                <?php
                $progress = match ((int)$order['status']) {
                    1 => 25,   // Chờ duyệt
                    2 => 50,   // Đã xác nhận
                    3 => 75,   // Đang giao
                    4 => 100,  // Hoàn thành
                    default => 0   // Huỷ
                };
                ?>

                <div class="progress mb-4" style="height:4px;">
                    <div class="progress-bar bg-success" style="width: <?= $progress ?>%"></div>
                </div>

                <?php if ($order['status'] == 5): ?>
                    <div class="alert alert-danger text-center fw-bold">
                        <i class="fa-solid fa-circle-xmark"></i> ĐƠN HÀNG ĐÃ BỊ HUỶ
                    </div>
                <?php endif; ?>

                <?php if ($order['status'] == 4): ?>
                    <div class="alert alert-success text-center fw-bold">
                        <i class="fa-solid fa-circle-check"></i> ĐƠN HÀNG ĐÃ HOÀN THÀNH
                    </div>
                <?php endif; ?>

                <div class="row mt-4">
                    <div class="col-md-5 border-end">
                        <h6 class="text-uppercase text-muted fw-bold small mb-3">Thông tin nhận hàng</h6>
                        <p><strong>Người nhận:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
                        <p><strong>SĐT:</strong> <?= htmlspecialchars($order['phone']) ?></p>
                        <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>
                        <p>
                            <strong>Thanh toán:</strong>
                            <span class="badge bg-info text-dark"><?= $order['payment_method'] ?></span>
                        </p>
                    </div>

                    <div class="col-md-7">
                        <h6 class="text-uppercase text-muted fw-bold small mb-3">Sản phẩm</h6>

                        <?php while ($item = $items->fetch_assoc()): ?>
                            <?php
                            $img = (!empty($item['main_image']) && file_exists("assets/img/".$item['main_image']))
                                ? "assets/img/".$item['main_image']
                                : "assets/img/no-image.png";
                            ?>
                            <div class="d-flex align-items-center mb-3">
                                <img src="<?= $img ?>" class="me-3"
                                     style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                                <div class="flex-grow-1">
                                    <div class="fw-bold"><?= htmlspecialchars($item['name']) ?></div>
                                    <small class="text-muted">
                                        <?= number_format($item['price'],0,',','.') ?> ₫ × <?= $item['num'] ?>
                                    </small>
                                </div>
                                <div class="fw-bold text-danger">
                                    <?= number_format($item['total_price'],0,',','.') ?> ₫
                                </div>
                            </div>
                        <?php endwhile; ?>

                        <div class="border-top pt-3 text-end">
                            <span class="fs-5 fw-bold">
                                Tổng cộng:
                                <span class="text-danger">
                                    <?= number_format($order['final_money'],0,',','.') ?> ₫
                                </span>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
