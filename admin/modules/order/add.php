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
   LOAD DATA
================================ */
$users = $conn->query("SELECT * FROM users WHERE role = 0");
$products = $conn->query("SELECT * FROM product WHERE stock > 0 ORDER BY product_id DESC");

/* ===============================
   XỬ LÝ TẠO ĐƠN HÀNG
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id  = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;
    $fullname = trim($_POST['fullname']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
    $note     = trim($_POST['note']);

    $prod_ids = $_POST['product_id'] ?? [];
    $qtys     = $_POST['qty'] ?? [];

    if (empty($prod_ids)) {
        echo "<script>alert('Vui lòng chọn ít nhất 1 sản phẩm');</script>";
        return;
    }

    try {
        // === BẮT ĐẦU TRANSACTION ===
        $conn->begin_transaction();

        /* --- 1. TẠO ĐƠN --- */
        $stmt = $conn->prepare("
            INSERT INTO orders (user_id, fullname, phone, address, note, status, payment_method, order_date)
            VALUES (?, ?, ?, ?, ?, 1, 'CASH', NOW())
        ");
        $stmt->bind_param(
            "issss",
            $user_id,
            $fullname,
            $phone,
            $address,
            $note
        );
        $stmt->execute();

        $order_id = $stmt->insert_id;
        $total_money = 0;

        /* --- 2. CHI TIẾT ĐƠN --- */
        for ($i = 0; $i < count($prod_ids); $i++) {
            $pid = (int)$prod_ids[$i];
            $qty = (int)$qtys[$i];
            if ($qty <= 0) continue;

            // Kiểm tra kho
            $p = $conn->query("
                SELECT price, stock 
                FROM product 
                WHERE product_id = $pid
                FOR UPDATE
            ")->fetch_assoc();

            if (!$p || $p['stock'] < $qty) {
                throw new Exception("Sản phẩm không đủ tồn kho!");
            }

            $price = $p['price'];
            $total = $price * $qty;
            $total_money += $total;

            $stmt = $conn->prepare("
                INSERT INTO order_details (order_id, product_id, price, num, total_price)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("iiiii", $order_id, $pid, $price, $qty, $total);
            $stmt->execute();
        }

        /* --- 3. UPDATE TỔNG TIỀN --- */
        $stmt = $conn->prepare("
            UPDATE orders 
            SET total_money = ?, final_money = ? 
            WHERE order_id = ?
        ");
        $stmt->bind_param("iii", $total_money, $total_money, $order_id);
        $stmt->execute();

        // === OK ===
        $conn->commit();

        echo "<script>
            alert('Tạo đơn hàng thành công! Mã đơn: #$order_id');
            location.href='order_index.php';
        </script>";

    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Lỗi: {$e->getMessage()}');</script>";
    }
}
?>
