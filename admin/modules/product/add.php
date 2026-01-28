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
   INCLUDE GIAO DIỆN
   ⚠️ CHỈ INCLUDE HEADER (KHÔNG SIDEBAR)
================================ */
include '../../includes/header.php';

/* ===============================
   LẤY DANH SÁCH CATEGORY & SUPPLIER
================================ */
$categories = $conn->query("SELECT category_id, name FROM category");
$suppliers  = $conn->query("SELECT supplier_id, name FROM suppliers");

/* ===============================
   XỬ LÝ THÊM SẢN PHẨM
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category_id = (int)($_POST['category_id'] ?? 0);
    $supplier_id = (int)($_POST['supplier_id'] ?? 0);
    $name        = trim($_POST['name'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $stock       = (int)($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $specs       = trim($_POST['specifications'] ?? '');
    $image       = trim($_POST['main_image'] ?? '');

    if ($name === '' || $price <= 0) {
        $error = "Vui lòng nhập đầy đủ thông tin bắt buộc";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO product
            (category_id, supplier_id, name, price, stock, description, specifications, main_image, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param(
            "iisdisss",
            $category_id,
            $supplier_id,
            $name,
            $price,
            $stock,
            $description,
            $specs,
            $image
        );
        $stmt->execute();

        header("Location: index_product.php");
        exit();
    }
}
?>

<div class="container-fluid mt-4">
    <h4 class="mb-4">Thêm sản phẩm mới</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4" style="max-width: 800px;">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Giá</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tồn kho</label>
                <input type="number" name="stock" class="form-control" value="0">
            </div>

            <div class="col-md-6">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select">
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?= $c['category_id'] ?>">
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nhà cung cấp</label>
                <select name="supplier_id" class="form-select">
                    <?php while ($s = $suppliers->fetch_assoc()): ?>
                        <option value="<?= $s['supplier_id'] ?>">
                            <?= htmlspecialchars($s['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Thông số kỹ thuật</label>
                <textarea name="specifications" class="form-control" rows="3"></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Ảnh chính (tên file)</label>
                <input type="text" name="main_image" class="form-control">
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-success">Thêm sản phẩm</button>
            <a href="index_product.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
