<?php
// Khởi động phiên làm việc
session_start();

// Kiểm tra xem có dữ liệu được gửi từ Ajax không
if(isset($_POST['product_id']) && isset($_POST['quantity'])) {
    // Lấy product_id và quantity từ dữ liệu gửi từ Ajax
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Kiểm tra xem giỏ hàng đã được khởi tạo chưa
    if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        // Duyệt qua các sản phẩm trong giỏ hàng
        foreach($_SESSION['cart'] as $key => $value) {
            // Kiểm tra xem sản phẩm hiện tại có trùng với product_id gửi từ Ajax không
            if($value['product_id'] == $product_id) {
                // Cập nhật số lượng của sản phẩm
                $_SESSION['cart'][$key]['quantity'] = $quantity;
                
                // Tính toán lại tổng giá của sản phẩm dựa trên số lượng mới
                $new_price = $quantity * $value['price'];
                $_SESSION['cart'][$key]['subtotal'] = $new_price;
                
                // Trả về phản hồi cho Ajax để cập nhật giao diện
                echo json_encode(array('status' => 'success', 'message' => 'Cart updated successfully'));
                exit;
            }
        }
    }
}

// Trả về phản hồi nếu có lỗi xảy ra
echo json_encode(array('status' => 'error', 'message' => 'Error updating cart'));
?>
