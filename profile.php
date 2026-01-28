<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

// =======================
// KIỂM TRA ĐĂNG NHẬP
// =======================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// =======================
// LẤY THÔNG TIN USER
// =======================
$stmt = $conn->prepare("
    SELECT fullname, email, phone, address, avatar, created_at
    FROM users
    WHERE user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// =======================
// LẤY DANH SÁCH ĐƠN HÀNG
// =======================
$stmt = $conn->prepare("
    SELECT order_id, order_date, status, payment_method, final_money
    FROM orders
    WHERE user_id = ?
    ORDER BY order_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

// Hàm hiển thị trạng thái
function orderStatus($status) {
    return match ((int)$status) {
        1 => '<span class="badge bg-secondary">Chờ duyệt</span>',
        2 => '<span class="badge bg-info text-dark">Đã xác nhận</span>',
        3 => '<span class="badge bg-warning text-dark">Đang giao</span>',
        4 => '<span class="badge bg-success">Hoàn thành</span>',
        5 => '<span class="badge bg-danger">Đã huỷ</span>',
        default => '<span class="badge bg-dark">Không xác định</span>',
    };
}

?>

<div class="container py-5">
    <div class="row">

        <!-- ======================= -->
        <!-- THÔNG TIN TÀI KHOẢN -->
        <!-- ======================= -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <img src="assets/img/<?= htmlspecialchars($user['avatar']) ?>"
                         class="rounded-circle mb-3"
                         style="width:120px;height:120px;object-fit:cover;">

                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($user['fullname']) ?></h5>
                    <p class="text-muted mb-2"><?= htmlspecialchars($user['email']) ?></p>

                    <hr>

                    <p class="mb-1"><strong>SĐT:</strong> <?= htmlspecialchars($user['phone'] ?? '---') ?></p>
                    <p class="mb-1"><strong>Địa chỉ:</strong> <?= htmlspecialchars($user['address'] ?? '---') ?></p>
                    <p class="mb-0 small text-muted">
                        Ngày tham gia: <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                    </p>

                    <hr>

                    <a href="logout.php" class="btn btn-outline-danger btn-sm w-100">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- LỊCH SỬ ĐƠN HÀNG -->
        <!-- ======================= -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa-solid fa-receipt me-2"></i>LỊCH SỬ ĐƠN HÀNG
                    </h5>
                </div>

                <div class="card-body p-0">
                    <?php if ($orders->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mã đơn</th>
                                        <th>Ngày đặt</th>
                                        <th>Thanh toán</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                        <th width="120">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while ($o = $orders->fetch_assoc()): ?>
                                    <tr>
                                        <td class="fw-bold">#<?= $o['order_id'] ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($o['order_date'])) ?></td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                <?= $o['payment_method'] ?>
                                            </span>
                                        </td>
                                        <td class="text-danger fw-bold">
                                            <?= number_format($o['final_money'], 0, ',', '.') ?> ₫
                                        </td>
                                        <td><?= orderStatus($o['status']) ?></td>
                                        <td>
                                            <a href="order_success.php?id=<?= $o['order_id'] ?>"
                                               class="btn btn-sm btn-outline-primary">
                                                Xem
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-4 text-muted">
                            Bạn chưa có đơn hàng nào.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
