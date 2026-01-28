<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ===============================
   KIỂM TRA QUYỀN ADMIN
================================ */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 1) {
    header("Location: /QL_BanDienThoai/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Mobile Shop</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/QL_BanDienThoai/assets/css/admin.css">
</head>

<body>

<div class="wrapper d-flex" style="min-height:100vh">

    <!-- SIDEBAR -->
    <?php include 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="content flex-fill p-4 bg-light">
