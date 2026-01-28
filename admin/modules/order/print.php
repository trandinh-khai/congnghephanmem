<?php
session_start();
require_once '../../../config/db.php';

$conn->set_charset("utf8mb4");

/* ===============================
   KIỂM TRA QUYỀN ADMIN
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: ../../../login.php");
    exit();
}

/* ===============================
   KIỂM TRA ID ĐƠN HÀNG
================================ */
if (!isset($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Không tìm thấy đơn hàng hợp lệ");
}
$order_id = (int)$_GET['id'];

/* ===============================
   LẤY THÔNG TIN ĐƠN HÀNG
================================ */
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Đơn hàng không tồn tại");
}

/* ===============================
   LẤY CHI TIẾT SẢN PHẨM
================================ */
$stmt = $conn->prepare("
    SELECT d.*, p.name 
    FROM order_details d
    JOIN product p ON d.product_id = p.product_id
    WHERE d.order_id = ?
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result();
?>
