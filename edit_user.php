<?php
session_start();
include "connect.php";
// Xử lý dữ liệu khi nhấn nút "Save Changes"
if(isset($_POST['save'])) {
    // Lấy dữ liệu từ form
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $fullname = $_POST['name'];
    $email = $_POST['email'];
    $birthday = $_POST['birthday'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $street = $_POST['street'];
    $ward = $_POST['ward'];
    $district = $_POST['district'];

    // Cập nhật thông tin của người dùng vào cơ sở dữ liệu
    $sql_update = "UPDATE tbl_user SET username = '$username', name = '$fullname', email = '$email', birthday = '$birthday', phone = '$phone', address = '$address', street = '$street', ward = '$ward', district = '$district' WHERE id = '$user_id'";
    if($conn->query($sql_update) === TRUE) {
        // Nếu cập nhật thành công, thực hiện chuyển hướng qua trang "adhome.php"
        header("Location: adhome.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adding Users</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container-fluid {
            padding: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #34425A;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }
        button[type="submit"] {
        margin-top: 20px;
        background-color: #34425A;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    /* CSS cho các form-group */
    .col-custom {
        margin-bottom: 20px; /* Khoảng cách giữa các form-group */
    }

    .single-input-item {
        margin-bottom: 15px; /* Khoảng cách giữa các input */
    }

    label {
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="date"] {
        width: 100%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    input[type="file"] {
        margin-top: 5px;
    }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2>Edit Users</h2>
        </div>
        <div class="card-body">
        <?php
// Kết nối đến cơ sở dữ liệu
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Kiểm tra xem có ID được truyền qua URL không
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Lấy ID từ URL
    $user_id = $_GET['id'];

    // Tạo truy vấn SQL để lấy thông tin của người dùng dựa trên ID
    $sql = "SELECT * FROM tbl_user WHERE id = $user_id";

    // Thực thi truy vấn
    $result = $conn->query($sql);

    // Kiểm tra xem truy vấn có thành công hay không
    if ($result->num_rows > 0) {
        // Lặp qua các hàng kết quả để lấy thông tin người dùng
        while ($row = $result->fetch_assoc()) {
            // Hiển thị form chỉnh sửa thông tin của người dùng
            ?>
            <form method="post">
                <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                <div>
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo $row['username']; ?>">
                </div>
                <div>
                    <label for="fullname">Fullname</label>
                    <input type="text" id="fullname" name="name" value="<?php echo $row['name']; ?>">
                </div>
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>">
                </div>
                <div>
                    <label for="birthday">Birthday</label>
                    <input type="date" id="birthday" name="birthday" value="<?php echo $row['birthday']; ?>">
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo $row['phone']; ?>">
                </div>
                <div>
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" value="<?php echo $row['address']; ?>">
                </div>
                <div>
                    <label for="street">Street</label>
                    <input type="text" id="street" name="street" value="<?php echo $row['street']; ?>">
                </div>
                <div>
                    <label for="ward">Ward</label>
                    <input type="text" id="ward" name="ward" value="<?php echo $row['ward']; ?>">
                </div>
                <div>
                    <label for="district">District</label>
                    <input type="text" id="district" name="district" value="<?php echo $row['district']; ?>">
                </div>
                <div>
                    <button type="submit" name="save">Save Changes</button>
                </div>
            </form>
            <?php
        }
    } else {
        echo "User not found.";
    }
} else {
    echo "Invalid request.";
}
?>


    </div>
</div>

</body>
</html>
