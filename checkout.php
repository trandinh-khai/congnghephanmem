<?php
session_start();
require_once 'config/db.php';
include 'includes/header.php';

$conn->set_charset("utf8mb4");

// =======================
// KIỂM TRA GIỎ HÀNG
// =======================
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$error = "";

// =======================
// XỬ LÝ ĐẶT HÀNG
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_order'])) {

    $fullname = trim($_POST['fullname']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $note = trim($_POST['note'] ?? '');
    $payment_method = $_POST['payment_method'];

    if ($fullname === '' || $phone === '' || $address === '') {
        $error = "Vui lòng nhập đầy đủ thông tin bắt buộc!";
    } else {

        $user_id = $_SESSION['user_id'] ?? null;

        // =======================
        // LẤY SẢN PHẨM TRONG GIỎ
        // =======================
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));

        $stmt = $conn->prepare("
            SELECT product_id, price, stock
            FROM product
            WHERE product_id IN ($placeholders)
            FOR UPDATE
        ");
        $stmt->bind_param($types, ...$ids);

        // Transaction
        $conn->begin_transaction();

        try {
            $stmt->execute();
            $products = $stmt->get_result();

            $total_money = 0;
            $cart_items = [];

            while ($p = $products->fetch_assoc()) {
                $qty = $_SESSION['cart'][$p['product_id']];

                if ($p['stock'] < $qty) {
                    throw new Exception("Sản phẩm ID {$p['product_id']} không đủ tồn kho!");
                }

                $total_money += $p['price'] * $qty;
                $cart_items[] = [
                    'id' => $p['product_id'],
                    'price' => $p['price'],
                    'qty' => $qty
                ];
            }

            // =======================
            // INSERT ORDERS
            // =======================
            $stmt_order = $conn->prepare("
                INSERT INTO orders
                (user_id, fullname, phone, address, note, payment_method,
                 total_money, discount_money, final_money, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?, 1)
            ");
            $stmt_order->bind_param(
                "isssssii",
                $user_id,
                $fullname,
                $phone,
                $address,
                $note,
                $payment_method,
                $total_money,
                $total_money
            );
            $stmt_order->execute();
            $order_id = $stmt_order->insert_id;

            // =======================
            // INSERT ORDER_DETAILS + TRỪ KHO
            // =======================
            $stmt_detail = $conn->prepare("
                INSERT INTO order_details
                (order_id, product_id, price, num, total_price)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt_stock = $conn->prepare("
                UPDATE product SET stock = stock - ?
                WHERE product_id = ?
            ");

            foreach ($cart_items as $item) {
                $total = $item['price'] * $item['qty'];

                $stmt_detail->bind_param(
                    "iiiii",
                    $order_id,
                    $item['id'],
                    $item['price'],
                    $item['qty'],
                    $total
                );
                $stmt_detail->execute();

                $stmt_stock->bind_param(
                    "ii",
                    $item['qty'],
                    $item['id']
                );
                $stmt_stock->execute();
            }

            // COMMIT
            $conn->commit();

            // XÓA GIỎ
            unset($_SESSION['cart']);

            header("Location: order_success.php?id=$order_id");
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            $error = "❌ Lỗi đặt hàng: " . $e->getMessage();
        }
    }
}
?>

<div class="container py-5">
    <h2 class="text-uppercase fw-bold mb-4 text-center">Thanh toán</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">

            <!-- ======================= -->
            <!-- THÔNG TIN GIAO HÀNG -->
            <!-- ======================= -->
            <div class="col-md-7">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">Thông tin giao hàng</div>
                    <div class="card-body">

                        <div class="mb-3">
                            <label class="fw-bold">Họ và tên (*)</label>
                            <input type="text" name="fullname" class="form-control"
                                   value="<?= $_SESSION['fullname'] ?? '' ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Số điện thoại (*)</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Địa chỉ (*)</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Ghi chú</label>
                            <textarea name="note" class="form-control" rows="2"></textarea>
                        </div>

                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">Phương thức thanh toán</div>
                    <div class="card-body">
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="payment_method" value="COD" checked>
                            <label class="form-check-label">Thanh toán khi nhận hàng (COD)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="payment_method" value="BANK">
                            <label class="form-check-label">Chuyển khoản ngân hàng</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================= -->
            <!-- ĐƠN HÀNG -->
            <!-- ======================= -->
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white">Đơn hàng của bạn</div>
                    <div class="card-body">

                        <?php
                        $total_checkout = 0;
                        foreach ($_SESSION['cart'] as $pid => $qty) {
                            $p = $conn->query("SELECT name, price FROM product WHERE product_id = $pid")->fetch_assoc();
                            $sub = $p['price'] * $qty;
                            $total_checkout += $sub;
                        ?>
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <strong><?= $p['name'] ?></strong><br>
                                    <small>x <?= $qty ?></small>
                                </div>
                                <span><?= number_format($sub,0,',','.') ?> ₫</span>
                            </div>
                        <?php } ?>

                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Tổng cộng</span>
                            <span class="text-danger"><?= number_format($total_checkout,0,',','.') ?> ₫</span>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" name="btn_order"
                                class="btn btn-success w-100 btn-lg fw-bold">
                            XÁC NHẬN ĐẶT HÀNG
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
