<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =======================
   THÊM SẢN PHẨM VÀO GIỎ
======================= */
if (isset($_GET['add_quick'])) {
    $product_id = (int)$_GET['add_quick'];

    if ($product_id > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += 1;
        } else {
            $_SESSION['cart'][$product_id] = 1;
        }
    }

    header("Location: cart.php");
    exit();
}

/* =======================
   CẬP NHẬT GIỎ HÀNG
======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantity'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        $qty = (int)$qty;
        if ($qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        }
    }
}

/* =======================
   XÓA SẢN PHẨM
======================= */
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}

/* =======================
   LẤY DANH SÁCH SP
======================= */
$products = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $sql = "SELECT product_id, name, price, main_image FROM product WHERE product_id IN ($ids)";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['product_id']];
        $row['qty'] = $qty;
        $row['subtotal'] = $qty * $row['price'];
        $total += $row['subtotal'];
        $products[] = $row;
    }
}
?>

<div class="container py-5">
    <h3 class="text-center mb-4 fw-bold">GIỎ HÀNG CỦA BẠN</h3>

    <?php if (empty($products)): ?>
        <div class="alert alert-warning text-center">
            Giỏ hàng của bạn đang trống.
        </div>
    <?php else: ?>

    <form method="post" id="cart-form">
        <div class="row">
            <div class="col-lg-8">
                <table class="table align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Hình ảnh</th>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td width="90">
                                <img src="assets/img/<?= $p['main_image'] ?>" width="70">
                            </td>
                            <td class="fw-bold"><?= htmlspecialchars($p['name']) ?></td>
                            <td><?= number_format($p['price'], 0, ',', '.') ?> đ</td>

                            <!-- SỐ LƯỢNG + / - -->
                            <td>
                                <div class="quantity-box">
                                    <button type="button" class="qty-btn minus" data-id="<?= $p['product_id'] ?>">−</button>

                                    <input type="text"
                                           name="quantity[<?= $p['product_id'] ?>]"
                                           id="qty-<?= $p['product_id'] ?>"
                                           value="<?= $p['qty'] ?>"
                                           class="qty-input"
                                           readonly>

                                    <button type="button" class="qty-btn plus" data-id="<?= $p['product_id'] ?>">+</button>
                                </div>
                            </td>

                            <td class="text-danger fw-bold">
                                <?= number_format($p['subtotal'], 0, ',', '.') ?> đ
                            </td>

                            <td>
                                <a href="cart.php?remove=<?= $p['product_id'] ?>"
                                   class="btn btn-outline-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <a href="index.php" class="btn btn-secondary">
                    ← Mua thêm
                </a>
            </div>

            <!-- TÓM TẮT -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">
                        Tóm tắt đơn hàng
                    </div>
                    <div class="card-body">
                        <p class="d-flex justify-content-between">
                            <span>Tạm tính:</span>
                            <strong><?= number_format($total, 0, ',', '.') ?> đ</strong>
                        </p>
                        <p class="d-flex justify-content-between">
                            <span>Phí vận chuyển:</span>
                            <span class="text-success">Miễn phí</span>
                        </p>
                        <hr>
                        <p class="d-flex justify-content-between fs-5 fw-bold text-danger">
                            <span>Tổng cộng:</span>
                            <span><?= number_format($total, 0, ',', '.') ?> đ</span>
                        </p>

                        <a href="checkout.php" class="btn btn-danger w-100 mt-3">
                            TIẾN HÀNH ĐẶT HÀNG
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <?php endif; ?>
</div>

<!-- =======================
     CSS SỐ LƯỢNG
======================= -->
<style>
.quantity-box {
    display: flex;
    align-items: center;
    gap: 6px;
}
.qty-btn {
    width: 32px;
    height: 32px;
    border: none;
    background: #dee2e6;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    border-radius: 4px;
}
.qty-btn:hover {
    background: #ced4da;
}
.qty-input {
    width: 45px;
    text-align: center;
    border: 1px solid #ced4da;
    border-radius: 4px;
    height: 32px;
    font-weight: bold;
}
</style>

<!-- =======================
     JS + / -
======================= -->
<script>
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        const input = document.getElementById('qty-' + id);
        let qty = parseInt(input.value);

        if (this.classList.contains('plus')) {
            qty++;
        } else {
            if (qty > 1) qty--;
        }

        input.value = qty;
        document.getElementById('cart-form').submit();
    });
});
</script>

<?php include 'includes/footer.php'; ?>
