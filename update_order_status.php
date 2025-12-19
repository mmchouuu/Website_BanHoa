<?php
// Kết nối đến cơ sở dữ liệu
$conn = mysqli_connect('localhost', 'root', '', 'Productdb');

// Kiểm tra kết nối
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$order_id = $_POST['order_id'];
$new_status = $_POST['new_status'];

// Cập nhật trạng thái mới của đơn hàng trong cơ sở dữ liệu
$sql = "UPDATE tbl_order SET status = '$new_status' WHERE id = $order_id";

if (mysqli_query($conn, $sql)) {
    echo "Status updated successfully";
} else {
    echo "Error updating status: " . mysqli_error($conn);
}

// Đóng kết nối
mysqli_close($conn);
?>
