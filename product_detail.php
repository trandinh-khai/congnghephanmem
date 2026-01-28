<?php
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

// =======================
// 1. KIỂM TRA ID
// =======================
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die('<div class="container py-5 text-center">
            <h3>Sản phẩm không tồn tại!</h3>
            <a href="index.php" class="btn btn-primary">Về trang chủ</a>
         </div>');
}

$id = (int)$_GET['id'];

// =======================
// 2. LẤY THÔNG TIN SẢN PHẨM
// =======================
$stmt = $conn->prepare("
    SELECT 
        p.*,
        c.name AS cat_name,
        s.name AS sup_name
    FROM product p
    LEFT JOIN category c ON p.category_id = c.category_id
    LEFT JOIN suppliers s ON p.supplier_id = s.supplier_id
    WHERE p.product_id = ?
    LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die('<div class="container py-5 text-center"><h3>Sản phẩm không tồn tại!</h3></div>');
}

// =======================
// 3. LẤY ẢNH PHỤ
// =======================
$stmt_img = $conn->prepare("
    SELECT image_url 
    FROM product_images 
    WHERE product_id = ?
    ORDER BY sort_order ASC
");
$stmt_img->bind_param("i", $id);
$stmt_img->execute();
$result_img = $stmt_img->get_result();
$stmt_img->close();

// =======================
// 4. XỬ LÝ GIÁ & ẢNH
// =======================
$price = number_format($product['price'], 0, ',', '.');

$main_image = (!empty($product['main_image']) && file_exists("assets/img/".$product['main_image']))
    ? "assets/img/".$product['main_image']
    : "assets/img/no-image.png";
?>

<div class="container py-4">

    <!-- BREADCRUMB -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
            <li class="breadcrumb-item">
                <a href="category.php?cat_id=<?= $product['category_id'] ?>">
                    <?= htmlspecialchars($product['cat_name']) ?>
                </a>
            </li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <div class="row mt-3">

        <!-- HÌNH ẢNH -->
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <img src="<?= $main_image ?>" id="mainImage"
                     class="card-img-top p-3"
                     style="max-height:400px;object-fit:contain;">

                <div class="card-body d-flex overflow-auto">
                    <img src="<?= $main_image ?>" onclick="changeImage(this.src)"
                         class="img-thumbnail me-2"
                         style="width:80px;height:80px;cursor:pointer;">

                    <?php while ($img = $result_img->fetch_assoc()): ?>
                        <?php
                        $thumb = (!empty($img['image_url']) && file_exists("assets/img/".$img['image_url']))
                            ? "assets/img/".$img['image_url']
                            : "assets/img/no-image.png";
                        ?>
                        <img src="<?= $thumb ?>" onclick="changeImage(this.src)"
                             class="img-thumbnail me-2"
                             style="width:80px;height:80px;cursor:pointer;">
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

        <!-- THÔNG TIN -->
        <div class="col-md-7">
            <h2 class="fw-bold"><?= htmlspecialchars($product['name']) ?></h2>

            <div class="text-muted mb-3">
                Thương hiệu:
                <span class="fw-bold text-dark"><?= htmlspecialchars($product['sup_name']) ?></span> |
                Tình trạng:
                <?= $product['stock'] > 0
                    ? '<span class="text-success"><i class="fa-solid fa-check"></i> Còn hàng</span>'
                    : '<span class="text-danger">Hết hàng</span>' ?>
            </div>

            <h3 class="text-danger fw-bold mb-4"><?= $price ?> ₫</h3>

            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h6 class="fw-bold">
                        <i class="fa-solid fa-gift text-danger"></i> Khuyến mãi ưu đãi:
                    </h6>
                    <ul class="mb-0 small">
                        <li>Tặng ốp điện thoại.</li>
                        <li>Tặng củ sạc.</li>
                        <li>Voucher giảm giá 10% cho lần mua sau.</li>
                    </ul>
                </div>
            </div>

            <form action="cart.php" method="POST">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= $product['product_id'] ?>">

                <div class="d-flex align-items-center mb-4">
                    <label class="me-3 fw-bold">Số lượng:</label>
                    <input type="number" name="quantity" value="1"
                           min="1" max="<?= $product['stock'] ?>"
                           class="form-control w-25 text-center">
                </div>

                <?php if ($product['stock'] > 0): ?>
                    <button type="submit" class="btn btn-danger btn-lg px-5">
                        <i class="fa-solid fa-cart-plus"></i> THÊM VÀO GIỎ
                    </button>
                    <a href="cart.php?buy_now=<?= $product['product_id'] ?>"
                       class="btn btn-primary btn-lg px-4 ms-2">
                        MUA NGAY
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary btn-lg disabled">
                        TẠM HẾT HÀNG
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- MÔ TẢ / THÔNG SỐ -->
    <div class="row mt-5">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#desc">
                        Mô tả sản phẩm
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#spec">
                        Thông số kỹ thuật
                    </button>
                </li>
            </ul>

            <div class="tab-content border border-top-0 p-4 bg-white">
                <div class="tab-pane fade show active" id="desc">
                    <?= nl2br(htmlspecialchars($product['description'] ?? 'Chưa có mô tả')) ?>
                </div>
                <div class="tab-pane fade" id="spec">
                    <?= !empty($product['specifications'])
                        ? nl2br(htmlspecialchars($product['specifications']))
                        : 'Chưa có thông số kỹ thuật chi tiết.' ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
</script>

<?php include 'includes/footer.php'; ?>
