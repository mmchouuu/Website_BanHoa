<?php
include "connect.php"; // Kết nối đến cơ sở dữ liệu

if (isset($_POST['dangki'])) {
    // Lấy dữ liệu từ form
    $name = $_POST["name"];
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $conpassword = $_POST["conpassword"];

    // Kiểm tra xem các trường đã được điền đầy đủ chưa
    if (!empty($name) && !empty($email) && !empty($username) && !empty($password) && !empty($conpassword)) {
        // Kiểm tra xác nhận mật khẩu
        if ($password === $conpassword) {

            // Tiến hành thêm thông tin người dùng vào cơ sở dữ liệu
            $sql = "INSERT INTO tbl_user (name, email, username, password) VALUES ('$name', '$email', '$username', '$password')";

            // Thực thi truy vấn
            if (mysqli_query($conn, $sql)) {
                $success = "Sign Up Success. Please fill in your login information";
                // Chuyển hướng đến trang create-account.php và truyền thông báo thành công
                header("Location: login.php?success=" . urlencode($success));
                exit();
            } else {
                $err = "Error: " . mysqli_error($conn);
            }
        } else {
            // Trường hợp mật khẩu và xác nhận mật khẩu không khớp
            $err = "Password and Confirm Password do not match";
        }
    } else {
        // Trường hợp có trường dữ liệu còn trống
        $err = "Please fill in all fields";
    }
}
?>
