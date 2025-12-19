<?php

session_start();
// Kiểm tra xem người dùng đã nhấp vào liên kết đăng xuất hay chưa
if(isset($_GET['logout']) && $_GET['logout'] === 'true') {
    // Xóa tất cả các biến session
    session_unset();
    
    // Hủy session
    session_destroy();
    
    // Chuyển hướng người dùng về trang header
    header('Location: home.php');
    exit; // Kết thúc kịch bản
}
?>

