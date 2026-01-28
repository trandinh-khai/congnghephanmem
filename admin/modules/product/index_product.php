<?php
session_start();
require_once '../../../config/db.php';
include '../../includes/header.php';

$conn->set_charset("utf8mb4");

/* ===============================
   KIỂM TRA QUYỀN ADMIN
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../../../login.php");
    exit();
}

/* ===============================
   XỬ LÝ XÓA SẢN PHẨM
================================ */
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];

    try {
        $stmt = $conn->prepare("DELETE FROM product WHERE product_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        echo "<script>
                alert(' Đã xóa sản phẩm thành công!');
                location.href='index_product.php';
              </script>";
        exit();

    } catch (Throwable $e) {
        echo "<script>
            alert(' KHÔNG THỂ XÓA!\n\nSản phẩm này đã phát sinh đơn hàng.\nHãy đưa tồn kho về 0 để ẩn sản phẩm.');
            location.href='index_product.php';
        </script>";
        exit();
    }
}

/* ===============================
   TÌM KIẾM
================================ */
$keyword = '';
$where   = '';

if (!empty($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
    $kw = "%$keyword%";
    $where = "WHERE p.name LIKE ?";
}

/* ===============================
   LẤY DANH SÁCH SẢN PHẨM
================================ */
$sql = "
    SELECT 
        p.*, 
        c.name AS cat_name
    FROM product p
    LEFT JOIN category c ON p.category_id = c.category_id
    $where
    ORDER BY p.product_id DESC
";

$stmt = $conn->prepare($sql);

if ($where) {
    $stmt->bind_param("s", $kw);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<link rel="stylesheet" href="/QL_BanDienThoai/assets/css/admin.css">
<link rel="stylesheet" href="/QL_BanDienThoai/assets/css/admin_product_form.css">

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
        <div>
            <h3 class="fw-bold text-dark mb-1">Quản lý Sản phẩm</h3>
            <span class="text-muted small">
                Tổng: <strong><?php echo $result->num_rows; ?></strong> sản phẩm
                <?php if ($keyword): ?>
                    • Từ khóa:
                    "<span class="text-primary fw-semibold"><?php echo htmlspecialchars($keyword); ?></span>"
                <?php endif; ?>
            </span>
        </div>
        <a href="add.php" class="btn admin-btn-main">
            <i class="fa-solid fa-plus"></i> Thêm mới
        </a>
    </div>

    <!-- SEARCH -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3 bg-white rounded">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-md-10">
                    <input type="text" name="keyword"
                           class="form-control bg-light border-0"
                           placeholder="Nhập tên sản phẩm..."
                           value="<?php echo htmlspecialchars($keyword); ?>">
                </div>
                <div class="col-md-2">
                    <?php if ($keyword): ?>
                        <a href="index_product.php" class="btn admin-btn-secondary w-100">
                            <i class="fa-solid fa-xmark"></i> Hủy
                        </a>
                    <?php else: ?>
                        <button class="btn admin-btn-primary w-100">
                            <i class="fa-solid fa-search"></i> Tìm
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4">Sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="../../../assets/img/<?php echo $row['main_image']; ?>"
                                                 style="width:55px;height:55px;object-fit:cover;border-radius:10px"
                                                 class="me-3 border">
                                            <div>
                                                <div class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></div>
                                                <small class="text-muted">#<?php echo $row['product_id']; ?></small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info">
                                            <?php echo htmlspecialchars($row['cat_name'] ?? 'Chưa phân loại'); ?>
                                        </span>
                                    </td>

                                    <td class="fw-bold text-danger">
                                        <?php echo number_format($row['price'], 0, ',', '.'); ?> ₫
                                    </td>

                                    <td>
                                        <?php if ($row['stock'] > 0): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success">
                                                <?php echo $row['stock']; ?> cái
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                                Hết hàng
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-end pe-4">
                                        <a href="edit.php?id=<?php echo $row['product_id']; ?>"
                                           class="btn btn-sm btn-light text-primary border">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href="?del=<?php echo $row['product_id']; ?>"
                                           onclick="return confirm('Xóa sản phẩm này?')"
                                           class="btn btn-sm btn-light text-danger border">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Không có sản phẩm nào
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include '../../includes/footer.php'; ?>
