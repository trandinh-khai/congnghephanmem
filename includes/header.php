<?php
ob_start(); // ✅ FIX LỖI "Cannot modify header information"

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/db.php';
$conn->set_charset("utf8mb4");

// Lấy danh mục
$categories = $conn->query("
    SELECT category_id, name
    FROM category
    WHERE status = 1
    ORDER BY name
");

// Đếm tổng số lượng sản phẩm trong giỏ
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile shop - Hệ thống bán điện thoại uy tín</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm" style="background:#0a1220;">
    <div class="container py-2">

        <!-- LOGO -->
        <a class="fw-bold d-flex align-items-center"
           style="color:azure;font-size:30px"
           href="index.php">
            <i class="fa-solid fa-mobile-screen-button me-2"></i> Mobile shop
        </a>

        <!-- MOBILE BUTTON -->
        <button class="navbar-toggler text-white" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">

            <!-- LEFT MENU -->
            <ul class="navbar-nav ms-3">
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold px-3" href="index.php">
                        Trang chủ
                    </a>
                </li>

                <!-- DANH MỤC -->
                <li class="nav-item dropdown">
                    <a class="nav-link text-white fw-semibold px-3 dropdown-toggle"
                       href="#" data-bs-toggle="dropdown">
                        Danh mục
                    </a>
                    <ul class="dropdown-menu shadow-sm">
                        <?php while ($c = $categories->fetch_assoc()): ?>
                            <li>
                                <a class="dropdown-item"
                                   href="category.php?cat_id=<?= $c['category_id'] ?>">
                                    <?= htmlspecialchars($c['name']) ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </li>
            </ul>

            <!-- SEARCH -->
            <form class="d-flex mx-auto" action="category.php" method="GET" style="width:30%">
                <div class="input-group">
                    <input type="search" name="keyword"
                           class="form-control search-box"
                           placeholder="Tìm điện thoại, hãng…">
                    <button class="btn btn-primary px-3">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- RIGHT MENU -->
            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item mx-2">
                    <a class="nav-link text-white" href="order_tracking.php">
                        <i class="fa-solid fa-truck-fast me-1"></i> Tra cứu
                    </a>
                </li>

                <!-- GIỎ HÀNG -->
                <li class="nav-item mx-2 position-relative">
                    <a class="nav-link text-white" href="cart.php">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <?php if ($cart_count > 0): ?>
                            <span class="cart-badge"><?= $cart_count ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <!-- USER -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link text-white fw-semibold dropdown-toggle"
                           href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-user-circle me-1"></i>
                            <?= htmlspecialchars($_SESSION['fullname']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <a class="dropdown-item" href="profile.php">
                                    <i class="fa-solid fa-clock-rotate-left me-2"></i>
                                    Lịch sử đơn
                                </a>
                            </li>

                            <?php if ($_SESSION['role'] == 1): ?>
                                <li>
                                    <a class="dropdown-item text-danger"
                                       href="admin/index_dashboard.php">
                                        <i class="fa-solid fa-screwdriver-wrench me-2"></i>
                                        Trang quản trị
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                                    Đăng xuất
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item mx-2">
                        <a class="nav-link text-white" href="login.php">Đăng nhập</a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link text-white" href="register.php">Đăng ký</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4" style="min-height:600px;">
