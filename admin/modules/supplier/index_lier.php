<?php
if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: /myproject/QL_BanDienThoai/login.php");
    exit();
}

require_once '../../../config/db.php';
$conn->set_charset("utf8mb4");

include '../../includes/header.php';

/* LẤY DANH SÁCH NHÀ CUNG CẤP */
$sql = "SELECT * FROM suppliers ORDER BY supplier_id DESC";
$result = $conn->query($sql);
?>

<div class="container-fluid mt-4">
    <h4 class="mb-3">Danh sách nhà cung cấp</h4>

    <a href="add.php" class="btn btn-success mb-3">
        + Thêm nhà cung cấp
    </a>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Tên nhà cung cấp</th>
                    <th>Điện thoại</th>
                    <th>Email</th>
                    <th>Địa chỉ</th>
                    <th width="120">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['supplier_id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['address']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['supplier_id'] ?>"
                           class="btn btn-sm btn-primary">
                            Sửa
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">
            Chưa có nhà cung cấp nào.
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
