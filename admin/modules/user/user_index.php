<?php
session_start();
require_once '../../../config/db.php';
include '../../includes/header.php';

$conn->set_charset("utf8mb4");

// =======================
// KIỂM TRA QUYỀN ADMIN
// =======================
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../../../login.php");
    exit();
}

// =======================
// XỬ LÝ XÓA USER
// =======================
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $id = (int)$_GET['del'];

    // Không cho xóa chính mình
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('Không thể xóa tài khoản đang đăng nhập!');location.href='user_index.php';</script>";
        exit();
    }

    // Kiểm tra user có đơn hàng không
    $check = $conn->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($hasOrder);
    $check->fetch();
    $check->close();

    if ($hasOrder > 0) {
        echo "<script>alert('KHÔNG THỂ XÓA! User này đã có đơn hàng.');location.href='user_index.php';</script>";
        exit();
    }

    // Xóa user
    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Đã xóa người dùng thành công!');location.href='user_index.php';</script>";
    } else {
        echo "<script>alert('Lỗi hệ thống!');location.href='user_index.php';</script>";
    }
    exit();
}

// =======================
// TÌM KIẾM
// =======================
$keyword = trim($_GET['q'] ?? '');
$params = [];
$types = '';
$where = '';

if ($keyword !== '') {
    $where = "WHERE fullname LIKE ? OR email LIKE ?";
    $kw = "%$keyword%";
    $params = [$kw, $kw];
    $types = "ss";
}

$sql = "SELECT user_id, fullname, email, role, status, created_at FROM users $where ORDER BY user_id DESC";
$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
$total = $result->num_rows;
?>

<link rel="stylesheet" href="../assets/css/admin.css">

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
        <div>
            <h3 class="fw-bold mb-0">Quản lý Người dùng</h3>
            <span class="text-muted small">
                Tổng số: <?= $total ?> tài khoản
                <?php if ($keyword): ?>
                    (lọc theo: <strong><?= htmlspecialchars($keyword) ?></strong>)
                <?php endif; ?>
            </span>
        </div>

        <div class="d-flex align-items-center gap-2">
            <form class="d-flex" method="get">
                <input type="text" name="q"
                       class="form-control form-control-sm"
                       placeholder="Tìm theo tên hoặc email..."
                       value="<?= htmlspecialchars($keyword) ?>">
                <button class="btn btn-sm btn-outline-secondary ms-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <a href="add_user.php" class="btn btn-primary btn-sm fw-bold">
                <i class="fa-solid fa-user-plus"></i> Thêm thành viên
            </a>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Thông tin</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tham gia</th>
                        <th class="text-end pe-4">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($total == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Không tìm thấy người dùng nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?= $row['user_id'] ?></td>

                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($row['fullname']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                            </td>

                            <td>
                                <?= $row['role'] == 1
                                    ? '<span class="badge bg-danger">Admin</span>'
                                    : '<span class="badge bg-secondary">Khách</span>' ?>
                            </td>

                            <td>
                                <?= $row['status'] == 1
                                    ? '<span class="badge bg-success">Active</span>'
                                    : '<span class="badge bg-secondary">Locked</span>' ?>
                            </td>

                            <td class="text-muted small">
                                <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                            </td>

                            <td class="text-end pe-4">
                                <a href="edit_user.php?id=<?= $row['user_id'] ?>"
                                   class="btn btn-sm btn-light border text-primary me-1">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="user_index.php?del=<?= $row['user_id'] ?>"
                                   class="btn btn-sm btn-light border text-danger"
                                   onclick="return confirm('Bạn chắc chắn muốn xóa?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
