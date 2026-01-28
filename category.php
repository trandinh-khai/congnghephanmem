<?php
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

$title = "Tất cả sản phẩm";
$params = [];
$types = "";
$where = "WHERE 1=1";

// =======================
// LỌC THEO DANH MỤC
// =======================
if (isset($_GET['cat_id']) && is_numeric($_GET['cat_id'])) {
    $cat_id = (int)$_GET['cat_id'];
    $where .= " AND category_id = ?";
    $params[] = $cat_id;
    $types .= "i";

    $stmt_cat = $conn->prepare("SELECT name FROM category WHERE category_id = ?");
    $stmt_cat->bind_param("i", $cat_id);
    $stmt_cat->execute();
    $cat = $stmt_cat->get_result()->fetch_assoc();
    $stmt_cat->close();

    if ($cat) {
        $title = "Danh mục: " . htmlspecialchars($cat['name']);
    }
}

// =======================
// TÌM KIẾM
// =======================
if (isset($_GET['keyword']) && trim($_GET['keyword']) !== '') {
    $keyword = '%' . trim($_GET['keyword']) . '%';
    $where .= " AND name LIKE ?";
    $params[] = $keyword;
    $types .= "s";
    $title = 'Kết quả tìm kiếm: "' . htmlspecialchars(trim($_GET['keyword'])) . '"';
}

// =======================
// QUERY SẢN PHẨM
// =======================
$sql = "
    SELECT product_id, name, price, main_image
    FROM product
    $where
    ORDER BY created_at DESC
";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container py-4">
    <h3 class="mb-4 text-uppercase border-bottom pb-2">
        <?= $title ?>
        <span class="text-muted fs-6">(<?= $result->num_rows ?> sản phẩm)</span>
    </h3>

    <?php if ($result->num_rows > 0): ?>
        <div class="row row-cols-1 row-cols-md-4 g-4">
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                $img = (!empty($row['main_image']) && file_exists("assets/img/".$row['main_image']))
                    ? "assets/img/".$row['main_image']
                    : "assets/img/no-image.png";
                ?>
                <div class="col">
                    <div class="card card-product h-100 shadow-sm">
                        <a href="product_detail.php?id=<?= $row['product_id'] ?>">
                            <img src="<?= $img ?>" class="card-img-top product-img"
                                 alt="<?= htmlspecialchars($row['name']) ?>">
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">
                                <a href="product_detail.php?id=<?= $row['product_id'] ?>"
                                   class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($row['name']) ?>
                                </a>
                            </h5>

                            <div class="mt-auto">
                                <p class="card-text text-danger fw-bold fs-5 mb-2">
                                    <?= number_format($row['price'], 0, ',', '.') ?> ₫
                                </p>

                                <div class="d-grid gap-2">
                                    <a href="product_detail.php?id=<?= $row['product_id'] ?>"
                                       class="btn btn-outline-primary btn-sm">
                                        Xem chi tiết
                                    </a>
                                    <a href="cart.php?add_quick=<?= $row['product_id'] ?>"
                                       class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center py-5">
            <i class="fa-solid fa-face-frown fa-3x mb-3"></i>
            <h4>Rất tiếc, không tìm thấy sản phẩm nào!</h4>
            <p>Vui lòng thử từ khóa khác hoặc quay lại trang chủ.</p>
            <a href="index.php" class="btn btn-dark mt-2">Về trang chủ</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
