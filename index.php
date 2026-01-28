<?php
// =======================
// 1. KẾT NỐI DATABASE
// =======================
require_once 'config/db.php';

// Set charset tránh lỗi tiếng Việt
$conn->set_charset("utf8mb4");

// =======================
// 2. HEADER
// =======================
include 'includes/header.php';

// =======================
// 3. LẤY 8 SẢN PHẨM MỚI NHẤT
// =======================
$sql = "
    SELECT 
        p.product_id,
        p.name,
        p.price,
        p.main_image,
        p.created_at,
        c.name AS category_name
    FROM product p
    LEFT JOIN category c ON p.category_id = c.category_id
    ORDER BY p.created_at DESC
    LIMIT 8
";

$result = $conn->query($sql);

// Nếu lỗi SQL → dừng để debug
if (!$result) {
    die("Lỗi SQL: " . $conn->error);
}
?>

<!-- ======================= -->
<!-- HERO BANNER -->
<!-- ======================= -->
<section class="hero-section">
    <div class="hero-overlay"></div>

    <div class="container h-100 position-relative">
        <div class="row align-items-center h-100">

            <!-- TEXT -->
            <div class="col-lg-6 text-white pe-lg-5">
                <h1 class="hero-title mb-3">
                    Nâng Tầm Trải Nghiệm<br> Điện Thoại Của Bạn
                </h1>

                <p class="hero-subtitle mb-4">
                    Điện thoại Gaming – Văn phòng – iPhone chính hãng.
                    Ưu đãi đặc biệt cho sinh viên & nhân viên văn phòng.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="#products" class="btn btn-danger btn-lg px-4">
                        <i class="fa-solid fa-cart-shopping me-2"></i> Mua ngay
                    </a>
                    <a href="category.php" class="btn btn-outline-light btn-lg px-4">
                        Xem tất cả sản phẩm
                    </a>
                </div>

                <div class="hero-badges mt-4">
                    <span><i class="fa-solid fa-shield-halved me-2"></i>Bảo hành chính hãng</span>
                    <span><i class="fa-solid fa-truck-fast me-2"></i>Giao hàng toàn quốc</span>
                </div>
            </div>

            <!-- IMAGE -->
            <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                <div class="hero-image-wrapper">
                    <img src="assets/img/ip15prm.jpg"
                        alt="Điện thoại Banner"
                        class="hero-image">

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ======================= -->
<!-- LỰA CHỌN NHANH -->
<!-- ======================= -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="section-header mb-4">
            <h3 class="section-title">Lựa chọn theo nhu cầu</h3>
            <p class="section-subtitle">
                Chọn nhanh dòng điện thoại phù hợp với mục đích sử dụng của bạn.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <a href="category.php?cat_id=3" class="quick-card gaming">
                    <div class="quick-card-body">
                        <h5>Điện thoại Gaming</h5>
                        <p>Hiệu năng mạnh, màn hình tần số cao, tối ưu cho game.</p>
                        <span>Xem ngay <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="category.php?cat_id=1" class="quick-card office">
                    <div class="quick-card-body">
                        <h5>Điện thoại Android</h5>
                        <p>Pin trâu, ổn định, phù hợp học tập & làm việc.</p>
                        <span>Khám phá <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="category.php?cat_id=2" class="quick-card macbook">
                    <div class="quick-card-body">
                        <h5>iPhone</h5>
                        <p>Thiết kế cao cấp, hiệu năng ổn định, hệ sinh thái Apple.</p>
                        <span>Xem iPhone <i class="fa-solid fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ======================= -->
<!-- SẢN PHẨM MỚI -->
<!-- ======================= -->
<section class="py-5 bg-light" id="products">
    <div class="container">
        <div class="section-header mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="section-title mb-1">
                    <i class="fa-solid fa-fire text-danger me-2"></i> Sản phẩm mới
                </h3>
                <p class="section-subtitle mb-0">
                    Những mẫu điện thoại vừa cập bến tại Mobile Shop.
                </p>
            </div>
            <a href="category.php" class="section-link">
                Xem tất cả <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row row-cols-1 row-cols-md-4 g-4">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                        if (!empty($row['main_image']) && file_exists("assets/img/" . $row['main_image'])) {
                            $img_url = "assets/img/" . $row['main_image'];
                        } else {
                            $img_url = "assets/img/no-image.png";
                        }
                        $price = number_format($row['price'], 0, ',', '.');
                    ?>
                    <div class="col">
                        <div class="card product-card h-100">
                            <div class="product-badge">New</div>

                            <a href="product_detail.php?id=<?= $row['product_id'] ?>" class="product-img-wrap">
                                <img src="<?= $img_url ?>" class="card-img-top" alt="<?= htmlspecialchars($row['name']) ?>">
                            </a>

                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">
                                    <?= $row['category_name'] ?>
                                </span>

                                <h6 class="product-title">
                                    <a href="product_detail.php?id=<?= $row['product_id'] ?>">
                                        <?= htmlspecialchars($row['name']) ?>
                                    </a>
                                </h6>

                                <div class="mt-auto">
                                    <div class="product-price mb-2"><?= $price ?> ₫</div>
                                    <div class="d-flex gap-2">
                                        <a href="product_detail.php?id=<?= $row['product_id'] ?>"
                                           class="btn btn-outline-primary btn-sm flex-fill">
                                            <i class="fa-regular fa-eye me-1"></i> Xem
                                        </a>
                                        <a href="cart.php?add_quick=<?= $row['product_id'] ?>"
                                           class="btn btn-danger btn-sm flex-fill">
                                            <i class="fa-solid fa-cart-plus me-1"></i> Giỏ hàng
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Chưa có sản phẩm nào trong hệ thống.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ======================= -->
<!-- FOOTER -->
<!-- ======================= -->
<?php include 'includes/footer.php'; ?>
