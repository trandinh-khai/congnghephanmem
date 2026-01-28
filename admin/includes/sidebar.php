<?php
if (!isset($_SESSION)) session_start();

/* ===============================
   KIỂM TRA ĐĂNG NHẬP ADMIN
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: /myproject/QL_BanDienThoai/login.php");
    exit();
}

$current = $_SERVER['REQUEST_URI'];
?>

<div class="sidebar p-3">

    <h4 class="text-center mb-1 sidebar-title">ADMIN PANEL</h4>
    <h6 class="text-center mb-4 border-bottom pb-2 sidebar-title">
        👤 <?php echo htmlspecialchars($_SESSION['fullname']); ?>
    </h6>

    <a href="/myproject/QL_BanDienThoai/admin/index_dashboard.php"
       class="<?php echo strpos($current, 'index_dashboard.php') !== false ? 'active' : ''; ?>">
        <i class="fa-solid fa-gauge me-2"></i> Tổng quan
    </a>

    <a href="/myproject/QL_BanDienThoai/admin/modules/order/order_index.php"
       class="<?php echo strpos($current, '/order/') !== false ? 'active' : ''; ?>">
        <i class="fa-solid fa-file-invoice-dollar me-2"></i> Đơn hàng
    </a>

    <a href="/myproject/QL_BanDienThoai/admin/modules/product/index_product.php"
       class="<?php echo strpos($current, '/product/') !== false ? 'active' : ''; ?>">
        <i class="fa-solid fa-laptop me-2"></i> Sản phẩm
    </a>

    <a href="/myproject/QL_BanDienThoai/admin/modules/supplier/index_lier.php"
       class="<?php echo strpos($current, '/supplier/') !== false ? 'active' : ''; ?>">
        <i class="fa-solid fa-truck-field me-2"></i> Nhà cung cấp
    </a>

    <a href="/myproject/QL_BanDienThoai/admin/modules/user/user_index.php"
       class="<?php echo strpos($current, '/user/') !== false ? 'active' : ''; ?>">
        <i class="fa-solid fa-users me-2"></i> Người dùng
    </a>

    <hr>



    <a href="/myproject/QL_BanDienThoai/logout.php" class="text-danger">
        <i class="fa-solid fa-power-off me-2"></i> Đăng xuất
    </a>

</div>
