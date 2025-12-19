<?php
// Kết nối đến cơ sở dữ liệu
$conn = mysqli_connect('localhost', 'root', '', 'Productdb');

// Kiểm tra kết nối
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST['order_id'];
    $new_date = $_POST['new_date'];

    // Cập nhật ngày giao hàng trong cơ sở dữ liệu
    $update_sql = "UPDATE tbl_order SET delivery_date = '$new_date' WHERE id = $order_id";

    if (mysqli_query($conn, $update_sql)) {
        echo "Delivery date updated successfully";
    } else {
        echo "Error updating delivery date: " . mysqli_error($conn);
    }
}

// Đóng kết nối
mysqli_close($conn);
?>
