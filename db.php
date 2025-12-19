
    <!-- $connect = mysqli_connect('localhost','root','','flosun');
    if($connect){
        mysqli_query($connect,"SET NAMES 'UTF8'");
        echo 'Connected successfully';
    }else{
        echo 'Connection failed';
    } -->

    <?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "productdb";

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $database);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Thiết lập bảng mã
$conn->set_charset("utf8");

?>
