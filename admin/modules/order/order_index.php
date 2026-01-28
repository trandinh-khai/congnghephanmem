<?php
/* ===============================
   KHỞI TẠO + BẢO MẬT
================================ */
if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../../../login.php");
    exit();
}

require_once '../../../config/db.php';
$conn->set_charset("utf8mb4");

/* ===============================
   INCLUDE GIAO DIỆN ADMIN
================================ */
include '../../includes/header.php';

/* ===============================
   QUY ƯỚC TRẠNG THÁI
   1: Chờ duyệt
   2: Đã xác nhận
   3: Đang giao
   4: Hoàn thành
   5: Đã huỷ
================================ */

/* ===============================
   CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
================================ */
if (isset($_GET['update_status'], $_GET['id'])) {
    $order_id = (int)$_GET['id'];
    $newStatus = (int)$_GET['update_status'];

    if (in_array($newStatus, [1, 2, 3, 4, 5])) {
        $stmt = $conn->prepare(
            "UPDATE orders SET status = ? WHERE order_id = ?"
        );
        $stmt->bind_param("ii", $newStatus, $order_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: order_index.php");
    exit();
}

/* ===============================
   BỘ LỌC & TÌM KIẾM
================================ */
$keyword       = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$status_filter = isset($_GET['status_filter']) ? (int)$_GET['status_filter'] : 0;

$where  = "WHERE 1=1";
$params = [];
$types  = "";

// Tìm kiếm
if ($keyword !== '') {
    $where .= " AND (fullname LIKE ? OR phone LIKE ? OR order_id LIKE ?)";
    $kw = "%$keyword%";
    $params[] = $kw;
    $params[] = $kw;
    $params[] = $kw;
    $types .= "sss";
}

// Lọc trạng thái
if ($status_filter > 0) {
    $where .= " AND status = ?";
    $params[] = $status_filter;
    $types .= "i";
}

/* ===============================
   LẤY DANH SÁCH ĐƠN HÀNG
================================ */
$sql = "SELECT * FROM orders $where ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

/* ===============================
   ĐẾM TỔNG ĐƠN
================================ */
$total_all = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()['total'];
?>

<div class="container-fluid mt-4">

    <h4 class="mb-3">
        Danh sách đơn hàng
        <span class="badge bg-primary ms-2"><?= $total_all ?></span>
    </h4>

    <!-- FORM TÌM KIẾM -->
    <form method="get" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text"
                   name="keyword"
                   value="<?= htmlspecialchars($keyword) ?>"
                   class="form-control"
                   placeholder="Tìm theo mã đơn, tên, SĐT">
        </div>

        <div class="col-md-3">
            <select name="status_filter" class="form-select">
                <option value="0">-- Tất cả trạng thái --</option>
                <option value="1" <?= $status_filter==1?'selected':'' ?>>Chờ duyệt</option>
                <option value="2" <?= $status_filter==2?'selected':'' ?>>Đã xác nhận</option>
                <option value="3" <?= $status_filter==3?'selected':'' ?>>Đang giao</option>
                <option value="4" <?= $status_filter==4?'selected':'' ?>>Hoàn thành</option>
                <option value="5" <?= $status_filter==5?'selected':'' ?>>Đã huỷ</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">
                <i class="fa fa-search"></i> Tìm
            </button>
        </div>
    </form>

    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th width="180">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['order_id'] ?></td>
                    <td><?= htmlspecialchars($row['fullname']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td>
                        <?= number_format(
                            $row['final_money'] ?? $row['total_money'],
                            0, ',', '.'
                        ) ?> ₫
                    </td>
                    <td><?= htmlspecialchars($row['payment_method']) ?></td>
                    <td>
                        <?php
                        switch ($row['status']) {
                            case 1:
                                echo '<span class="badge bg-secondary">Chờ duyệt</span>'; break;
                            case 2:
                                echo '<span class="badge bg-info text-dark">Đã xác nhận</span>'; break;
                            case 3:
                                echo '<span class="badge bg-warning text-dark">Đang giao</span>'; break;
                            case 4:
                                echo '<span class="badge bg-success">Hoàn thành</span>'; break;
                            case 5:
                                echo '<span class="badge bg-danger">Đã huỷ</span>'; break;
                            default:
                                echo '<span class="badge bg-dark">Không rõ</span>';
                        }
                        ?>
                    </td>
                    <td><?= $row['order_date'] ?></td>

                    <!-- THAO TÁC -->
                    <td>
                        <!-- XEM -->
                        <a href="detail.php?id=<?= $row['order_id'] ?>"
                           class="btn btn-sm btn-primary">
                            Xem
                        </a>

                        <!-- DROPDOWN DUYỆT -->
                        <div class="btn-group">
                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                    data-bs-toggle="dropdown">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item"
                                       href="?update_status=1&id=<?= $row['order_id'] ?>">
                                        ⏳ Chờ duyệt
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="?update_status=2&id=<?= $row['order_id'] ?>">
                                        ✔ Đã xác nhận
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                       href="?update_status=3&id=<?= $row['order_id'] ?>">
                                        🚚 Đang giao
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item text-success"
                                       href="?update_status=4&id=<?= $row['order_id'] ?>"
                                       onclick="return confirm('Xác nhận hoàn thành đơn hàng?')">
                                        ✅ Hoàn thành
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item text-danger"
                                       href="?update_status=5&id=<?= $row['order_id'] ?>"
                                       onclick="return confirm('Bạn có chắc chắn muốn huỷ đơn?')">
                                        ❌ Huỷ đơn
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">
            Không có đơn hàng nào.
        </div>
    <?php endif; ?>

</div>

<?php include '../../includes/footer.php'; ?>
