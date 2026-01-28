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
   KIỂM TRA ID SẢN PHẨM
================================ */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Thiếu hoặc sai ID sản phẩm");
}

$product_id = (int)$_GET['id'];

/* ===============================
   INCLUDE GIAO DIỆN
   ⚠️ CHỈ INCLUDE HEADER (KHÔNG SIDEBAR)
================================ */
include '../../includes/header.php';

/* ===============================
   LẤY DỮ LIỆU PHỤ
================================ */
$categories = $conn->query("SELECT category_id, name FROM category");
$suppliers  = $conn->query("SELECT supplier_id, name FROM suppliers");

/* ===============================
   LẤY THÔNG TIN SẢN PHẨM
================================ */
$stmt = $conn->prepare(
    "SELECT * FROM product WHERE product_id = ?"
);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Không tìm thấy sản phẩm");
}

$product = $result->fetch_assoc();

/* ===============================
   XỬ LÝ CẬP NHẬT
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
        $error = "Tên sản phẩm và giá không hợp lệ";
    } else {
        $stmt = $conn->prepare(
            "UPDATE product
             SET category_id = ?, supplier_id = ?, name = ?, price = ?, stock = ?,
                 description = ?, specifications = ?, main_image = ?
             WHERE product_id = ?"
        );
        $stmt->bind_param(
            "iisdisssi",
            $category_id,
            $supplier_id,
            $name,
            $price,
            $stock,
            $description,
            $specs,
            $image,
            $product_id
        );
        $stmt->execute();

        header("Location: index_product.php");
        exit();
    }
}
?>

<div class="container-fluid mt-4">
    <h4 class="mb-4">Sửa sản phẩm</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4" style="max-width: 900px;">
        <div class="row g-3">

            <div class="col-md-6">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="name"
                       class="form-control"
                       value="<?= htmlspecialchars($product['name']) ?>"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Giá</label>
                <input type="number" name="price"
                       class="form-control"
                       value="<?= $product['price'] ?>"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tồn kho</label>
                <input type="number" name="stock"
                       class="form-control"
                       value="<?= $product['stock'] ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select">
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?= $c['category_id'] ?>"
                            <?= $c['category_id'] == $product['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nhà cung cấp</label>
                <select name="supplier_id" class="form-select">
                    <?php while ($s = $suppliers->fetch_assoc()): ?>
                        <option value="<?= $s['supplier_id'] ?>"
                            <?= $s['supplier_id'] == $product['supplier_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control"
                          rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Thông số kỹ thuật</label>
                <textarea name="specifications" class="form-control"
                          rows="3"><?= htmlspecialchars($product['specifications']) ?></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Ảnh chính</label>
                <input type="text" name="main_image"
                       class="form-control"
                       value="<?= htmlspecialchars($product['main_image']) ?>">
            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Lưu thay đổi</button>
            <a href="index_product.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
