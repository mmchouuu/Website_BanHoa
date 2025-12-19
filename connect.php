<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "productdb";

// Tạo kết nối đến cơ sở dữ liệu
$conn = new mysqli($servername, $username, $password, $database);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Xử lý đăng nhập
if(isset($_POST['dangnhap'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Truy vấn để kiểm tra thông tin đăng nhập
    $sql = "SELECT * FROM tbl_user WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Lấy thông tin người dùng
        $row = $result->fetch_assoc();
        $_SESSION['loggedIn'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['phone'] = $row['phone'];
        $_SESSION['address'] = $row['address'];
        $_SESSION['birthday'] = $row['birthday'];
        $_SESSION['street'] = $row['street'];
        $_SESSION['ward'] = $row['ward'];
        $_SESSION['district'] = $row['district'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['full_address'] = $row['full_address'];
        $_SESSION['status'] = $row['status'];
        if($_SESSION['status']=="locked"){
            $_SESSION['error_message'] = "Your account is locked.";
            header("Location: login.php");
        exit();
        }
        // Chuyển hướng đến trang tương ứng
        if($_SESSION['role'] == 1) {
            header("Location: adhome.php");
        } else {
            header("Location: my-account.php");
            exit();
        }
    } else {
        // Đăng nhập không thành công, chuyển hướng về trang đăng nhập
        $_SESSION['error_message'] = "Tài khoản hoặc mật khẩu không chính xác.";
        header("Location: login.php");
        exit();
    }
}
