<?php
session_start();
require_once '../config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

// =======================
// KIỂM TRA QUYỀN ADMIN
// =======================
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../login.php");
    exit();
}

// =======================
// THỐNG KÊ
// =======================

// Tổng đơn hàng
$count_orders = $conn->query("
    SELECT COUNT(*) AS total FROM orders
")->fetch_assoc()['total'];

// Tổng sản phẩm
$count_products = $conn->query("
    SELECT COUNT(*) AS total FROM product
")->fetch_assoc()['total'];

// Tổng khách hàng (role = 0)
$count_users = $conn->query("
    SELECT COUNT(*) AS total FROM users WHERE role = 0
")->fetch_assoc()['total'];

// Doanh thu (chỉ đơn hoàn thành)
$revenue = $conn->query("
    SELECT SUM(final_money) AS total
    FROM orders
    WHERE status = 4
")->fetch_assoc()['total'] ?? 0;


// =======================
// 5 ĐƠN HÀNG MỚI NHẤT
// =======================
$recent_orders = $conn->query("
    SELECT order_id, fullname, phone, final_money, status, order_date
    FROM orders
    ORDER BY order_date DESC
    LIMIT 5
");
?>

<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Dashboard</h2>
            <p class="text-muted small mb-0">
                Chào mừng trở lại,
                <strong><?= htmlspecialchars($_SESSION['fullname']) ?></strong>!
            </p>
        </div>
        <div class="text-muted">
            <i class="fa-regular fa-calendar"></i> <?= date("d/m/Y") ?>
        </div>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card bg-warning text-white border-0 shadow-sm h-100 position-relative">
                <div class="card-body p-4">
                    <h6 class="text-uppercase opacity-75">Doanh thu</h6>
                    <h3 class="fw-bold">
                        <?= number_format($revenue, 0, ',', '.') ?> ₫
                    </h3>
                    <i class="fa-solid fa-sack-dollar fa-4x position-absolute"
                       style="right:15px;bottom:10px;opacity:.2;"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-primary text-white border-0 shadow-sm h-100 position-relative">
                <div class="card-body p-4">
                    <h6 class="text-uppercase opacity-75">Đơn hàng</h6>
                    <h3 class="fw-bold"><?= $count_orders ?></h3>
                    <small class="opacity-75">Tổng số đơn</small>
                    <i class="fa-solid fa-cart-shopping fa-4x position-absolute"
                       style="right:15px;bottom:10px;opacity:.2;"></i>
                </div>
                <a href="modules/order/order_index.php"
                   class="card-footer text-end text-white small bg-transparent border-0">
                    Xem chi tiết →
                </a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white border-0 shadow-sm h-100 position-relative">
                <div class="card-body p-4">
                    <h6 class="text-uppercase opacity-75">Sản phẩm</h6>
                    <h3 class="fw-bold"><?= $count_products ?></h3>
                    <small class="opacity-75">Đang kinh doanh</small>
                    <i class="fa-solid fa-mobile-screen-button fa-4x position-absolute"
                       style="right:15px;bottom:10px;opacity:.2;"></i>
                </div>
                <a href="modules/product/index_product.php"
                   class="card-footer text-end text-white small bg-transparent border-0">
                    Xem chi tiết →
                </a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100 position-relative"
                 style="background:linear-gradient(45deg,#64748b,#475569);">
                <div class="card-body p-4">
                    <h6 class="text-uppercase opacity-75">Khách hàng</h6>
                    <h3 class="fw-bold"><?= $count_users ?></h3>
                    <small class="opacity-75">Tài khoản thành viên</small>
                    <i class="fa-solid fa-users fa-4x position-absolute"
                       style="right:15px;bottom:10px;opacity:.2;"></i>
                </div>
                <a href="modules/user/user_index.php"
                   class="card-footer text-end text-white small bg-transparent border-0">
                    Xem chi tiết →
                </a>
            </div>
        </div>

    </div>

    <!-- RECENT ORDERS -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="fw-bold text-primary mb-0">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>
                Đơn hàng mới nhất
            </h5>
            <a href="modules/order/order_index.php"
               class="btn btn-sm btn-outline-primary">
                Xem tất cả
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-4">Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thời gian</th>
                        <th class="text-end pe-4">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recent_orders->num_rows > 0): ?>
                    <?php while ($row = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-primary">
                                #<?= $row['order_id'] ?>
                            </td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($row['fullname']) ?></div>
                                <small class="text-muted"><?= $row['phone'] ?></small>
                            </td>
                            <td class="fw-bold text-danger">
                                <?= number_format($row['final_money'],0,',','.') ?> ₫
                            </td>
                            <td>
                                <?php
                                echo match ((int)$row['status']) {

                                    1 => '<span class="badge bg-secondary bg-opacity-10 text-secondary">Chờ duyệt</span>',
                                    2 => '<span class="badge bg-info bg-opacity-10 text-info">Đã xác nhận</span>',
                                    3 => '<span class="badge bg-warning bg-opacity-10 text-warning">Đang giao</span>',
                                    4 => '<span class="badge bg-success bg-opacity-10 text-success">Hoàn thành</span>',
                                    5 => '<span class="badge bg-danger bg-opacity-10 text-danger">Đã huỷ</span>',
                                    default => '<span class="badge bg-dark bg-opacity-10 text-dark">Không xác định</span>',
                                };
                                ?>
                            </td>
                            <td class="text-muted small">
                                <?= date('H:i - d/m', strtotime($row['order_date'])) ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="modules/order/detail.php?id=<?= $row['order_id'] ?>"
                                   class="btn btn-sm btn-light border"
                                   title="Xem chi tiết">
                                    <i class="fa-solid fa-eye text-primary"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Chưa có đơn hàng nào.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
