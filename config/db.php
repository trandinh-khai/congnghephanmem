<?php
// ==================================
// CẤU HÌNH DATABASE - MOBILESHOP
// ==================================
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname = "bandienthoai";


// ==================================
// THIẾT LẬP TIMEZONE
// ==================================
date_default_timezone_set('Asia/Ho_Chi_Minh');

// ==================================
// KẾT NỐI MYSQL
// ==================================
$conn = new mysqli($servername, $username, $password, $dbname);


// Kiểm tra kết nối
if ($conn->connect_error) {
    // Không hiển thị lỗi chi tiết ra màn hình (an toàn)
    die("Không thể kết nối cơ sở dữ liệu. Vui lòng thử lại sau!");
}

// ==================================
// SET CHARSET (CHUẨN TIẾNG VIỆT)
// ==================================
$conn->set_charset("utf8mb4");

// ==================================
// BẬT BÁO LỖI KHI DEV (CHỈ DÙNG KHI CODE)
// ==================================
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
