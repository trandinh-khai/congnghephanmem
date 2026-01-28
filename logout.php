<?php
// =======================
// LOGOUT - MOBILESHOP
// =======================

session_start();

// Xóa toàn bộ biến session
$_SESSION = [];

// Hủy session
session_destroy();

// (Khuyến nghị) Xóa cookie session nếu có
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Chuyển về trang đăng nhập
header("Location: login.php");
exit();
