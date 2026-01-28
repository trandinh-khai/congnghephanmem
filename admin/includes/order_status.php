<?php
function renderOrderStatus($status) {
    return match ((int)$status) {
        1 => '<span class="badge bg-secondary">Chờ duyệt</span>',
        2 => '<span class="badge bg-info">Đã xác nhận</span>',
        3 => '<span class="badge bg-warning text-dark">Đang giao</span>',
        4 => '<span class="badge bg-success">Hoàn thành</span>',
        5 => '<span class="badge bg-danger">Đã huỷ</span>',
        default => '<span class="badge bg-dark">Không xác định</span>',
    };
}
echo renderOrderStatus($row['status']);
